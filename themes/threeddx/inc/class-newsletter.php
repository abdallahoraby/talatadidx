<?php
/**
 * Newsletter subscribers (Aia, 2026-12-16): the footer "Subscribe" form and the Promotions
 * "Get new promotions first" banner (when its Form Action URL is empty) post to admin-post.php
 * with action "threeddx_subscribe". Emails are saved in the {prefix}threeddx_subscribers table
 * (one row per email; signing up again keeps the first row and still says thanks).
 *
 * WP admin > Subscribers lists them, newest first, with a "Download CSV" button and a delete link.
 * The visitor returns to the page with ?subscribed=1 (or =0 on a bad email) and the form's anchor.
 *
 * @package threeddx
 */

const THREEDDX_SUBSCRIBERS_DB_VERSION = '1';

/**
 * The subscribers table name.
 *
 * @return string
 */
function threeddx_subscribers_table() {
	global $wpdb;
	return $wpdb->prefix . 'threeddx_subscribers';
}

/**
 * Creates (or updates) the table once per schema version.
 */
function threeddx_subscribers_install() {
	if ( get_option( 'threeddx_subscribers_db' ) === THREEDDX_SUBSCRIBERS_DB_VERSION ) {
		return;
	}
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$table   = threeddx_subscribers_table();
	$charset = $wpdb->get_charset_collate();
	dbDelta(
		"CREATE TABLE $table (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			email varchar(190) NOT NULL,
			source varchar(40) NOT NULL DEFAULT '',
			page_url varchar(255) NOT NULL DEFAULT '',
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY email (email)
		) $charset;"
	);
	update_option( 'threeddx_subscribers_db', THREEDDX_SUBSCRIBERS_DB_VERSION );
}
add_action( 'init', 'threeddx_subscribers_install' );

/**
 * The hidden fields every subscribe form needs.
 *
 * @param string $source Where the form is ("footer", "promotions").
 * @param string $anchor The id the visitor returns to.
 */
function threeddx_subscribe_fields( $source, $anchor ) {
	global $wp;
	$here = home_url( add_query_arg( array(), $wp->request ? trailingslashit( $wp->request ) : '/' ) );
	echo '<input type="hidden" name="action" value="threeddx_subscribe">';
	echo '<input type="hidden" name="source" value="' . esc_attr( $source ) . '">';
	echo '<input type="hidden" name="anchor" value="' . esc_attr( $anchor ) . '">';
	echo '<input type="hidden" name="return" value="' . esc_url( $here ) . '">';
	echo '<input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">';
	wp_nonce_field( 'threeddx_subscribe', 'threeddx_subscribe_nonce', false );
}

/**
 * The thank-you / error line under a form, after a sign-up from that form.
 *
 * @param string $source The form's source.
 * @param string $class  Extra classes for the line.
 */
function threeddx_subscribe_notice( $source, $class = '' ) {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- display only.
	if ( ! isset( $_GET['subscribed'], $_GET['via'] ) || sanitize_key( $_GET['via'] ) !== $source ) {
		return;
	}
	$ok = '1' === $_GET['subscribed'];
	// phpcs:enable
	printf(
		'<p class="%s" role="status">%s</p>',
		esc_attr( trim( 'text-sm leading-[1.4] ' . $class ) ),
		esc_html( $ok ? __( 'Thanks! You are subscribed.', 'threeddx' ) : __( 'Please enter a valid email address.', 'threeddx' ) )
	);
}

/**
 * Saves a sign-up.
 */
function threeddx_handle_subscribe() {
	$back   = isset( $_POST['return'] ) ? esc_url_raw( wp_unslash( $_POST['return'] ) ) : home_url( '/' );
	$back   = wp_validate_redirect( $back, home_url( '/' ) );
	$source = isset( $_POST['source'] ) ? sanitize_key( wp_unslash( $_POST['source'] ) ) : 'footer';
	$anchor = isset( $_POST['anchor'] ) ? sanitize_html_class( wp_unslash( $_POST['anchor'] ) ) : '';
	$go     = function ( $ok ) use ( $back, $source, $anchor ) {
		if ( ! empty( $_POST['ajax'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- the nonce is checked below.
			wp_send_json( array( 'ok' => (bool) $ok ) );
		}
		wp_safe_redirect( add_query_arg( array( 'subscribed' => $ok ? '1' : '0', 'via' => $source ), $back ) . ( $anchor ? '#' . $anchor : '' ) );
		exit;
	};

	if ( ! isset( $_POST['threeddx_subscribe_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['threeddx_subscribe_nonce'] ) ), 'threeddx_subscribe' ) ) {
		$go( false );
	}
	if ( ! empty( $_POST['website'] ) ) { // Bots fill the hidden field.
		$go( true );
	}
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		$go( false );
	}

	global $wpdb;
	threeddx_subscribers_install();
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$wpdb->query(
		$wpdb->prepare(
			'INSERT IGNORE INTO ' . threeddx_subscribers_table() . ' (email, source, page_url, created_at) VALUES (%s, %s, %s, %s)', // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			strtolower( $email ),
			$source,
			substr( $back, 0, 255 ),
			current_time( 'mysql' )
		)
	);
	$go( true );
}
add_action( 'admin_post_threeddx_subscribe', 'threeddx_handle_subscribe' );
add_action( 'admin_post_nopriv_threeddx_subscribe', 'threeddx_handle_subscribe' );

/**
 * Subscribes without leaving the page (Aia, 2026-12-16): the pill turns into
 * "Thanks for subscribing!" with a green "Subscribed" button, same size and shape.
 * Without JavaScript the form still posts and the line under it says thanks.
 */
function threeddx_subscribe_script() {
	?>
	<script>
	( function () {
		var check = '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true" style="width:20px;height:20px;flex:none"><circle cx="12" cy="12" r="9.25" stroke="currentColor" stroke-width="1.5"/><path d="m8 12.2 2.7 2.8L16 9.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
		function done( form ) {
			var input = form.querySelector( 'input[type=email]' );
			var button = form.querySelector( 'button[type=submit]' );
			var icon = form.querySelector( ':scope > svg, :scope > img' );
			var msg = document.createElement( 'span' );
			msg.setAttribute( 'role', 'status' );
			msg.className = input.className.replace( /placeholder:\S+/g, '' );
			msg.style.cssText = 'display:flex;align-items:center;white-space:nowrap;overflow:hidden;text-overflow:ellipsis';
			msg.textContent = <?php echo wp_json_encode( __( 'Thanks for subscribing!', 'threeddx' ) ); ?>;
			if ( icon ) {
				var ok = document.createElement( 'span' );
				ok.innerHTML = check;
				ok.style.cssText = 'display:flex;color:#00A1D5;flex:none';
				icon.replaceWith( ok );
			}
			input.replaceWith( msg );
			button.disabled = true;
			button.style.cssText = 'background:#22C55E;cursor:default;display:inline-flex;align-items:center;gap:8px';
			button.innerHTML = check + '<span>' + <?php echo wp_json_encode( __( 'Subscribed', 'threeddx' ) ); ?> + '</span>';
			var note = form.nextElementSibling;
			if ( note && 'status' === note.getAttribute( 'role' ) ) {
				note.remove();
			}
		}
		document.querySelectorAll( 'form input[name=action][value=threeddx_subscribe]' ).forEach( function ( field ) {
			var form = field.form;
			var via = new URLSearchParams( location.search );
			if ( '1' === via.get( 'subscribed' ) && form.querySelector( 'input[name=source]' ).value === via.get( 'via' ) ) {
				done( form );
			}
			form.addEventListener( 'submit', function ( e ) {
				e.preventDefault();
				var button = form.querySelector( 'button[type=submit]' );
				if ( button.disabled ) {
					return;
				}
				button.disabled = true;
				var data = new FormData( form );
				data.append( 'ajax', '1' );
				// form.action is the hidden "action" field here, so read the attribute.
				fetch( form.getAttribute( 'action' ), { method: 'POST', body: data, credentials: 'same-origin' } )
					.then( function ( r ) { return r.json(); } )
					.then( function ( r ) {
						if ( r && r.ok ) {
							done( form );
						} else {
							button.disabled = false;
							var input = form.querySelector( 'input[type=email]' );
							input.setCustomValidity( <?php echo wp_json_encode( __( 'Please enter a valid email address.', 'threeddx' ) ); ?> );
							input.reportValidity();
							input.addEventListener( 'input', function () { input.setCustomValidity( '' ); }, { once: true } );
						}
					} )
					.catch( function () { button.disabled = false; form.submit(); } );
			} );
		} );
	}() );
	</script>
	<?php
}
add_action( 'wp_footer', 'threeddx_subscribe_script', 30 );

/**
 * WP admin > Subscribers.
 */
function threeddx_subscribers_menu() {
	add_menu_page( __( 'Subscribers', 'threeddx' ), __( 'Subscribers', 'threeddx' ), 'manage_options', 'threeddx-subscribers', 'threeddx_subscribers_page', 'dashicons-email-alt', 26 );
}
add_action( 'admin_menu', 'threeddx_subscribers_menu' );

/**
 * The Subscribers screen.
 */
function threeddx_subscribers_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	global $wpdb;
	$table = threeddx_subscribers_table();
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$rows = $wpdb->get_results( "SELECT * FROM $table ORDER BY created_at DESC, id DESC" );
	$csv  = wp_nonce_url( admin_url( 'admin-post.php?action=threeddx_subscribers_csv' ), 'threeddx_subscribers_csv' );
	?>
	<div class="wrap">
		<h1 class="wp-heading-inline"><?php esc_html_e( 'Newsletter Subscribers', 'threeddx' ); ?></h1>
		<a href="<?php echo esc_url( $csv ); ?>" class="page-title-action"><?php esc_html_e( 'Download CSV', 'threeddx' ); ?></a>
		<hr class="wp-header-end">
		<?php // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
		<?php if ( isset( $_GET['deleted'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Subscriber deleted.', 'threeddx' ); ?></p></div>
		<?php endif; ?>
		<p>
			<?php
			/* translators: %d: number of subscribers. */
			echo esc_html( sprintf( _n( '%d subscriber, from the footer form and the Promotions banner.', '%d subscribers, from the footer form and the Promotions banner.', count( $rows ), 'threeddx' ), count( $rows ) ) );
			?>
		</p>
		<table class="widefat striped">
			<thead><tr><th><?php esc_html_e( 'Email', 'threeddx' ); ?></th><th><?php esc_html_e( 'Form', 'threeddx' ); ?></th><th><?php esc_html_e( 'Page', 'threeddx' ); ?></th><th><?php esc_html_e( 'Date', 'threeddx' ); ?></th><th></th></tr></thead>
			<tbody>
				<?php if ( ! $rows ) : ?>
					<tr><td colspan="5"><?php esc_html_e( 'No subscribers yet.', 'threeddx' ); ?></td></tr>
				<?php endif; ?>
				<?php foreach ( $rows as $r ) : ?>
					<tr>
						<td><a href="mailto:<?php echo esc_attr( $r->email ); ?>"><?php echo esc_html( $r->email ); ?></a></td>
						<td><?php echo esc_html( ucfirst( $r->source ) ); ?></td>
						<td><?php echo esc_html( wp_make_link_relative( $r->page_url ) ); ?></td>
						<td><?php echo esc_html( mysql2date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $r->created_at ) ); ?></td>
						<td><a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=threeddx_subscriber_delete&id=' . (int) $r->id ), 'threeddx_subscriber_delete_' . (int) $r->id ) ); ?>" class="submitdelete" onclick="return confirm('<?php echo esc_js( __( 'Delete this subscriber?', 'threeddx' ) ); ?>');"><?php esc_html_e( 'Delete', 'threeddx' ); ?></a></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
}

/**
 * Download CSV.
 */
function threeddx_subscribers_csv() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'threeddx' ) );
	}
	check_admin_referer( 'threeddx_subscribers_csv' );
	global $wpdb;
	$table = threeddx_subscribers_table();
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$rows = $wpdb->get_results( "SELECT email, source, page_url, created_at FROM $table ORDER BY created_at DESC, id DESC", ARRAY_N );
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=subscribers-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	fwrite( $out, "\xEF\xBB\xBF" ); // Excel reads UTF-8 with a BOM.
	fputcsv( $out, array( 'Email', 'Form', 'Page', 'Date' ) );
	foreach ( $rows as $row ) {
		fputcsv( $out, $row );
	}
	fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
	exit;
}
add_action( 'admin_post_threeddx_subscribers_csv', 'threeddx_subscribers_csv' );

/**
 * Delete one subscriber.
 */
function threeddx_subscriber_delete() {
	$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'threeddx' ) );
	}
	check_admin_referer( 'threeddx_subscriber_delete_' . $id );
	global $wpdb;
	$wpdb->delete( threeddx_subscribers_table(), array( 'id' => $id ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	wp_safe_redirect( admin_url( 'admin.php?page=threeddx-subscribers&deleted=1' ) );
	exit;
}
add_action( 'admin_post_threeddx_subscriber_delete', 'threeddx_subscriber_delete' );
