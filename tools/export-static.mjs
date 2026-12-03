#!/usr/bin/env node
/**
 * Static HTML export of the local WordPress site, for sharing.
 *
 * Crawls every published page from the running site (docker, localhost:8080),
 * saves each as <slug>.html (the front page as index.html), downloads every
 * local asset it references -- theme CSS/JS/fonts, uploads and all their
 * srcset sizes, anything url()'d from a stylesheet -- and rewrites every link
 * to a relative path, so the folder opens anywhere with no server.
 *
 * Usage: node tools/export-static.mjs [outDir]   (default: html-export)
 */
import { mkdir, writeFile, rm } from 'node:fs/promises';
import path from 'node:path';

const SITE = process.env.SITE || 'http://localhost:8080';
const OUT = path.resolve( process.argv[ 2 ] || 'html-export' );
const ASSETS = 'assets';

const origin = new URL( SITE ).origin;
const hostPattern = origin.replace( /[.*+?^${}()|[\]\\]/g, '\\$&' ).replace( /\//g, '(?:\\\\?/)' );
// Absolute local URLs, including the JSON-escaped form (http:\/\/localhost:8080\/...).
const LOCAL_URL = new RegExp( `${ hostPattern }[^"'\\s)<>,]*`, 'g' );
const ASSET_EXT = /\.(css|js|mjs|map|json|png|jpe?g|gif|webp|avif|svg|ico|bmp|mp4|webm|ogv|ogg|mov|m4v|mp3|wav|woff2?|ttf|otf|eot|pdf|glb|gltf|lottie)$/i;

const downloaded = new Map(); // absolute asset URL -> local relative path (or null on failure)
const failures = [];

function localPath( url ) {
	return path.posix.join( ASSETS, decodeURIComponent( url.pathname ).replace( /^\/+/, '' ) );
}

async function download( absUrl ) {
	const url = new URL( absUrl );
	url.hash = '';
	const key = url.origin + url.pathname;

	if ( downloaded.has( key ) ) {
		return downloaded.get( key );
	}

	const rel = localPath( url );
	downloaded.set( key, rel );

	const res = await fetch( url.href );

	if ( ! res.ok ) {
		failures.push( `${ res.status } ${ url.href }` );
		downloaded.set( key, null );
		return null;
	}

	const file = path.join( OUT, rel );
	await mkdir( path.dirname( file ), { recursive: true } );

	if ( /\.css$/i.test( url.pathname ) ) {
		const css = await rewriteCss( await res.text(), url );
		await writeFile( file, css );
	} else {
		await writeFile( file, Buffer.from( await res.arrayBuffer() ) );
	}

	return rel;
}

// Pulls in everything a stylesheet url()s / @imports; paths inside it stay
// relative to the CSS file, which works because the folder tree is mirrored.
async function rewriteCss( css, base ) {
	const refs = new Set();

	for ( const m of css.matchAll( /url\(\s*(['"]?)([^'")]+)\1\s*\)|@import\s+(['"])([^'"]+)\3/g ) ) {
		const ref = ( m[ 2 ] || m[ 4 ] || '' ).trim();

		if ( ref && ! /^(data:|#|about:)/i.test( ref ) ) {
			refs.add( ref );
		}
	}

	for ( const ref of refs ) {
		const abs = new URL( ref, base );

		if ( abs.origin !== origin ) {
			continue;
		}

		const rel = await download( abs.href );

		if ( rel ) {
			const fromDir = path.posix.dirname( localPath( base ) );
			const relative = path.posix.relative( fromDir, rel ) + abs.search;
			css = css.split( ref ).join( relative );
		}
	}

	return css;
}

async function main() {
	const pages = await ( await fetch( `${ origin }/wp-json/wp/v2/pages?per_page=100&status=publish&_fields=id,slug,link` ) ).json();

	// Permalink path -> exported filename.
	const pageFiles = new Map();
	for ( const page of pages ) {
		const p = new URL( page.link ).pathname;
		pageFiles.set( p, '/' === p ? 'index.html' : `${ page.slug }.html` );
	}

	await rm( OUT, { recursive: true, force: true } );
	await mkdir( OUT, { recursive: true } );

	for ( const [ pagePath, file ] of pageFiles ) {
		let html = await ( await fetch( origin + pagePath ) ).text();

		// WordPress plumbing that only means something on a live server.
		html = html
			.replace( /<link[^>]+rel=["'](?:EditURI|alternate|https:\/\/api\.w\.org\/|shortlink|pingback|canonical)["'][^>]*>\s*/gi, '' )
			.replace( /<meta[^>]+name=["']generator["'][^>]*>\s*/gi, '' );

		html = html.replace( /<script[^>]+type=["']speculationrules["'][\s\S]*?<\/script>\s*/gi, '' );

		// Cut each match at an entity-encoded quote (style="background:url(&quot;...&quot;)").
		const urls = new Set( ( html.match( LOCAL_URL ) || [] ).map( ( u ) => u.split( /&(?:quot|#0?39|#x27|apos);/ )[ 0 ] ) );

		// Longest first, so a URL is never partially replaced by a shorter prefix of it.
		for ( const raw of [ ...urls ].sort( ( a, b ) => b.length - a.length ) ) {
			const escaped = raw.includes( '\\/' );
			const plain = raw.replace( /\\\//g, '/' ).replace( /&#0?38;|&amp;/g, '&' );
			let url;

			try {
				url = new URL( plain );
			} catch {
				continue;
			}

			let replacement;

			if ( ASSET_EXT.test( url.pathname ) || url.pathname.startsWith( '/wp-content/' ) || url.pathname.startsWith( '/wp-includes/' ) ) {
				// Point at where it would live even if the download failed (reported
				// at the end), rather than leaving an absolute URL that the shorter
				// front-page URL would later mangle.
				const rel = ( await download( url.href ) ) || localPath( url );
				replacement = rel + url.search + url.hash;
			} else if ( pageFiles.has( url.pathname ) ) {
				replacement = pageFiles.get( url.pathname ) + url.hash;
			} else if ( '/' === url.pathname || '' === url.pathname ) {
				replacement = 'index.html' + url.hash;
			} else {
				// A page that isn't part of the export (draft, post, wp-json...).
				replacement = '#';
			}

			if ( null === replacement ) {
				continue;
			}

			if ( escaped ) {
				replacement = replacement.replace( /\//g, '\\/' );
			}

			html = html.split( raw ).join( replacement );
		}

		// Root-relative asset references (src="/wp-content/...").
		for ( const m of [ ...html.matchAll( /(["'(\s])(\/wp-(?:content|includes)\/[^"'\s)<>,]+)/g ) ] ) {
			const rel = await download( origin + m[ 2 ] );
			if ( rel ) {
				html = html.split( m[ 1 ] + m[ 2 ] ).join( m[ 1 ] + rel );
			}
		}

		await writeFile( path.join( OUT, file ), html );
		console.log( `page  ${ file }` );
	}

	console.log( `\n${ pageFiles.size } pages, ${ [ ...downloaded.values() ].filter( Boolean ).length } assets -> ${ OUT }` );

	if ( failures.length ) {
		console.log( `\nFailed downloads:\n  ${ failures.join( '\n  ' ) }` );
		process.exitCode = 1;
	}
}

main().catch( ( error ) => {
	console.error( error );
	process.exit( 1 );
} );
