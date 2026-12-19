(()=>{"use strict";let e=window.scrollY,t=!1;function r(){return t}function a(e,t){Array.from(e.childNodes).forEach(r=>{if(r.nodeType===Node.TEXT_NODE){const a=document.createDocumentFragment();r.textContent.split(/(\s+)/).forEach(e=>{if(!e)return;if(!e.trim())return void a.appendChild(document.createTextNode(e));const r=document.createElement("span");r.className="title-reveal__word",r.style.setProperty("--word-delay",t.i*t.step+"ms"),r.textContent=e,a.appendChild(r),t.i+=1}),e.replaceChild(a,r)}else r.nodeType===Node.ELEMENT_NODE&&a(r,t)})}function o(e){const t=e.textContent.replace(/\s+/g," ").trim(),r=document.createElement("span");for(r.className="title-reveal__inner",r.setAttribute("aria-hidden","true");e.firstChild;)r.appendChild(e.firstChild);e.appendChild(r),e.setAttribute("aria-label",t),e.classList.add("title-reveal");const o="soft"===e.getAttribute("data-title-reveal");e.classList.toggle("title-reveal--soft",o),a(r,{i:0,step:o?45:90})}function n(e,t=!1){const r=Array.from(e.querySelectorAll("[data-motion]"));t&&r.forEach(e=>{(e.matches("h1, h2")||e.querySelector("h1, h2"))&&e.setAttribute("data-motion-instant","")}),e.classList.add("is-in");const a=function(e){let t=0;return e.forEach(e=>{const r=window.getComputedStyle(e),a=r.transitionDuration.split(",").map(parseFloat),o=r.transitionDelay.split(",").map(parseFloat);a.forEach((e,r)=>{const a=void 0!==o[r]?o[r]:o[0];t=Math.max(t,1e3*(e+a))})}),t}(r)+80;window.setTimeout(()=>{r.forEach(e=>{e.hasAttribute("data-motion-keep")||e.removeAttribute("data-motion")})},a)}window.addEventListener("scroll",()=>{const r=window.scrollY;r!==e&&(t=r<e,e=r)},{passive:!0});const s={card:{stagger:120,duration:900},step:{stagger:190,duration:800},point:{stagger:170,duration:650}},i=window.matchMedia("(prefers-reduced-motion: reduce)"),l=new WeakMap,c=new Map;let d=null;function u(e){for(let t=e;t;t=t.parentElement)if(t.parentElement&&t.parentElement.hasAttribute("data-reveal-group"))return t;return null}function h(e){Array.from(e.children).forEach(e=>d.observe(e))}function g(e){const t=c.get(e);t&&(c.delete(e),t.forEach(h))}function m(e){e.classList.add("is-revealed","reveal-done"),g(e)}const f=['[data-reveal-group="card"]:not([data-reveal-outline="off"]):not([data-reveal-outline="face"]) > *','[data-reveal-group]:not([data-reveal-group="card"])[data-reveal-outline="on"] > *',"[data-card-outline]"].join(",");function p(e){if("off"===e.getAttribute("data-card-outline"))return;const t=window.getComputedStyle(e);if("none"!==window.getComputedStyle(e,"::after").content)return;"static"===t.position&&(e.style.position="relative");const r="visible"!==t.overflowX||"visible"!==t.overflowY,a=parseFloat(t.borderTopWidth)||0;e.style.setProperty("--outline-inset",r?"0px":-a+"px");const o=e.getAttribute("data-card-outline");if(o){const t=e.getAttribute("data-card-outline-mid")||`color-mix(in srgb, ${o} 65%, black)`;e.style.setProperty("--outline-color",o),e.style.setProperty("--outline-color-mid",t)}e.classList.add("card-outline")}const y="http://www.w3.org/2000/svg",v=[[0,1],[.55,.62],[1,.28]];let w=0;const b=/\.(mp4|webm|ogv|ogg|mov|m4v)$/i;function E(e){let t;try{t=new URL(e,window.location.href)}catch(e){return null}if(!/^https?:$/.test(t.protocol))return null;const r=t.hostname.replace(/^(www|m)\./,""),a=t.pathname.split("/").filter(Boolean);let o=null;if("youtu.be"===r?o=a[0]:"youtube.com"!==r&&"youtube-nocookie.com"!==r||("watch"===a[0]?o=t.searchParams.get("v"):["embed","shorts","live","v"].includes(a[0])&&(o=a[1])),o&&/^[\w-]{6,}$/.test(o))return"file:"===window.location.protocol?null:{kind:"youtube",id:o};if("vimeo.com"===r||"player.vimeo.com"===r){const e=t.pathname.match(/(\d{5,})(?:\/([a-z0-9]+))?/i);if(e)return{kind:"vimeo",id:e[1],hash:e[2]||t.searchParams.get("h")||""}}return b.test(t.pathname)?{kind:"file",src:t.href}:null}function L(e,{muted:t=!1,title:r="",poster:a=""}={}){let o;if("file"===e.kind)o=document.createElement("video"),o.controls=!0,o.playsInline=!0,o.muted=t,o.setAttribute("autoplay",""),o.setAttribute("aria-label",r),a&&(o.poster=a),o.src=e.src,o.addEventListener("loadeddata",()=>o.classList.add("is-ready"),{once:!0});else{const a=new URLSearchParams({autoplay:"1",playsinline:"1"});let n;"youtube"===e.kind?(a.set("rel","0"),a.set("modestbranding","1"),"null"!==window.location.origin&&a.set("origin",window.location.origin),t&&a.set("mute","1"),n=`https://www.youtube.com/embed/${e.id}?${a}`):(t&&a.set("muted","1"),e.hash&&a.set("h",e.hash),n=`https://player.vimeo.com/video/${e.id}?${a}`),o=document.createElement("iframe"),o.src=n,o.title=r,o.referrerPolicy="strict-origin-when-cross-origin",o.allow="autoplay; encrypted-media; picture-in-picture; fullscreen",o.allowFullscreen=!0,o.addEventListener("load",()=>o.classList.add("is-ready"),{once:!0})}return o.classList.add("vh-player"),window.setTimeout(()=>o.classList.add("is-ready"),2500),o}const A=window.matchMedia("(prefers-reduced-motion: reduce)");function S(e){const t=e.querySelector("[data-video-stage]");if(!t)return;const r=t.querySelector("[data-video-poster]"),a=e.querySelector("[data-video-status]"),o=Array.from(e.querySelectorAll("[data-video-item]")).map(e=>({element:e,video:E(e.getAttribute("href")),title:e.getAttribute("data-video-title")||"",poster:e.getAttribute("data-video-poster")||""})),n=o.filter(e=>e.video);if(!n.length)return;const s=t.querySelector("[data-video-play]"),i=s?E(s.getAttribute("href")):null;let l=(i?{element:null,video:i,title:"",poster:r?r.getAttribute("src"):""}:null)||n[0];const c=e=>{o.forEach(t=>{t===e?t.element.setAttribute("aria-current","true"):t.element.removeAttribute("aria-current")})},d=(e,o)=>{l=e,t.querySelectorAll(".vh-player").forEach(e=>e.remove()),r&&e.poster&&(r.src=e.poster),t.appendChild(L(e.video,{muted:o,title:e.title,poster:e.poster})),t.classList.add("is-playing"),c(e),a&&e.title&&(a.textContent=`Now playing: ${e.title}`)};r&&l.poster&&(r.src=l.poster),c(l),s&&s.addEventListener("click",e=>{e.preventDefault(),d(l,!1)}),o.forEach(e=>{e.element.addEventListener("click",r=>{const a=r.metaKey||r.ctrlKey||r.shiftKey||r.altKey||0!==r.button;e.video&&!a&&(r.preventDefault(),e===l&&t.classList.contains("is-playing")||d(e,!1),(()=>{const e=t.getBoundingClientRect();(e.top<100||e.bottom>window.innerHeight-20)&&t.scrollIntoView({behavior:A.matches?"auto":"smooth",block:"center"})})())})})}const q=e=>e.metaKey||e.ctrlKey||e.shiftKey||e.altKey||0!==e.button;function x(e){const t=e.querySelector("[data-video-play]"),r=t?E(t.getAttribute("href")):null;r&&t.addEventListener("click",t=>{q(t)||(t.preventDefault(),e.querySelectorAll(".vh-player").forEach(e=>e.remove()),e.appendChild(L(r,{title:e.getAttribute("data-video-title")||""})),e.classList.add("is-playing"))})}let k=null,M=null,C=null;function D(){M&&M.replaceChildren(),document.documentElement.classList.remove("vs-lock"),C&&C.focus()}function I(){k.close(),D()}function F(e){const t=E(e.getAttribute("href"));t&&"function"==typeof window.HTMLDialogElement&&e.addEventListener("click",r=>{if(q(r))return;r.preventDefault();const a=k||(k=document.createElement("dialog"),k.className="vs-dialog",k.innerHTML='\n\t\t<button type="button" class="vs-dialog__close" aria-label="Close video">\n\t\t\t<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>\n\t\t</button>\n\t\t<div class="vs-dialog__stage"></div>',M=k.querySelector(".vs-dialog__stage"),k.querySelector(".vs-dialog__close").addEventListener("click",I),k.addEventListener("click",e=>{e.target===k&&I()}),k.addEventListener("cancel",D),k.addEventListener("close",D),document.body.appendChild(k),k),o=e.getAttribute("data-video-title")||"";C=e,a.setAttribute("aria-label",o),M.replaceChildren(L(t,{title:o})),document.documentElement.classList.add("vs-lock"),a.showModal()})}const P=()=>window.matchMedia("(prefers-reduced-motion: reduce)").matches,T=()=>window.matchMedia("(min-width: 768px)").matches;function B(e,t,r=.2){if(!("IntersectionObserver"in window))return void e.forEach(t);const a=new IntersectionObserver(e=>{e.forEach(e=>{e.isIntersecting&&(a.unobserve(e.target),t(e.target))})},{threshold:r,rootMargin:"0px 0px -8% 0px"});e.forEach(e=>a.observe(e))}function $(e){const t=parseInt(e.dataset.count,10)||0,r=e.dataset.hfFrames,a=e.closest(".hf-about__stage")||e.closest(".hf-section")||e;if(!t||!r||P())return;const o=e.getContext("2d"),n=new Array(t);let s=0,i=-1,l=!1;const c=e=>{if(n[e])return n[e];const t=new Image;t.decoding="async";const a=window.threeddxFrames&&window.threeddxFrames[r];return t.src=a?a[e]:`${r}f${String(e).padStart(3,"0")}.webp`,n[e]=t,t},d=e=>n[e]&&n[e].complete&&n[e].naturalWidth>0,u=r=>{let a=-1;for(let e=0;e<t&&a<0;e++)d(r-e)?a=r-e:d(r+e)&&(a=r+e);a<0||a===i||(o.drawImage(n[a],0,0,e.width,e.height),i=a,e.classList.add("is-ready"))},h=()=>{const e=a.getBoundingClientRect(),r=window.innerHeight;return Math.min(1,Math.max(0,(r-e.top)/(r+e.height)))*(t-1)},g=()=>{const e=h();s+=.18*(e-s),Math.abs(e-s)<.05&&(s=e),u(Math.round(s)),l&&requestAnimationFrame(g)};s=h(),c(Math.round(s)).addEventListener("load",()=>u(Math.round(s)));let m=!1;const f=()=>{if(!m){m=!0;for(let e=0;e<t;e++)c(e).addEventListener("load",()=>{l||u(Math.round(s))})}};if(!("IntersectionObserver"in window))return f(),l=!0,void requestAnimationFrame(g);new IntersectionObserver(e=>{e.forEach(e=>{e.isIntersecting?(f(),l||(l=!0,requestAnimationFrame(g))):l=!1})},{rootMargin:"50% 0px"}).observe(a)}function R(e){const t=e.querySelector("[data-hf-track]"),r=[...e.querySelectorAll("[data-hf-item]")];if(!t||r.length<2)return;const a=t.parentElement;let o=0;const n=(e,o=e)=>{const n=parseFloat(getComputedStyle(t).columnGap)||0,s=r.find((t,r)=>r!==e&&r!==o).getBoundingClientRect().width,i=s*(652/448)+(r.length-1)*(s+n),l=Math.max(0,i-a.clientWidth);return Math.min(e*(s+n),l)},s=e=>{const s=o;o=(e+r.length)%r.length,T()?(r.forEach((e,t)=>{e.classList.toggle("is-active",t===o);const r=e.querySelector("[data-hf-select]");r&&r.toggleAttribute("aria-current",t===o)}),t.style.transform=`translateX(${-n(o,s)}px)`):a.scrollTo({left:r[o].offsetLeft-16,behavior:P()?"auto":"smooth"})};e.querySelector("[data-hf-prev]")?.addEventListener("click",()=>s(o-1)),e.querySelector("[data-hf-next]")?.addEventListener("click",()=>s(o+1)),r.forEach((e,t)=>{e.addEventListener("click",e=>{T()&&t!==o&&!e.target.closest("a")&&s(t)})}),a.addEventListener("scroll",()=>{if(T())return;const e=a.scrollLeft;let t=0;r.forEach((a,o)=>{Math.abs(a.offsetLeft-16-e)<Math.abs(r[t].offsetLeft-16-e)&&(t=o)}),o=t},{passive:!0}),window.addEventListener("resize",()=>{t.style.transform=T()?`translateX(${-n(o)}px)`:""})}function N(e){const t=[...e.querySelectorAll("[data-hf-item]")];if(!t.length)return;let r=t.length>1?1:0;const a=()=>{const e=t.length;t.forEach((t,a)=>{let o=a-r;o>e/2?o-=e:o<-e/2&&(o+=e);const n=Math.max(-2,Math.min(2,o));t.style.setProperty("--pos",n),t.classList.toggle("is-center",0===o),t.classList.toggle("is-side",1===Math.abs(o)),t.classList.toggle("is-hidden",Math.abs(o)>1),t.setAttribute("aria-hidden",0===o?"false":"true"),t.style.zIndex=String(10-Math.abs(n))})},o=e=>{r=(r+e+t.length)%t.length,a()};e.querySelector("[data-hf-prev]")?.addEventListener("click",()=>o(-1)),e.querySelector("[data-hf-next]")?.addEventListener("click",()=>o(1)),t.forEach((e,t)=>{e.addEventListener("click",()=>{e.classList.contains("is-side")&&(r=t,a())})});let n=null;const s=e.querySelector("[data-hf-track]");s?.addEventListener("touchstart",e=>{n=e.touches[0].clientX},{passive:!0}),s?.addEventListener("touchend",e=>{if(null===n)return;const t=e.changedTouches[0].clientX-n;Math.abs(t)>40&&o(t<0?1:-1),n=null}),a()}function O(e){const t=[...e.querySelectorAll("[data-hf-item]")],r=e=>{t.forEach(t=>{const r=t===e;t.classList.toggle("is-active",r),t.setAttribute("aria-expanded",r?"true":"false")})};t.forEach(e=>{e.addEventListener("mouseenter",()=>{T()&&r(e)}),e.addEventListener("focusin",()=>r(e)),e.addEventListener("click",t=>{t.target.closest("a")||r(e)}),e.addEventListener("keydown",t=>{"Enter"!==t.key&&" "!==t.key||t.target===e&&(t.preventDefault(),r(e))})})}function _(e){const t=[...e.querySelectorAll(".hf-faq__item")];t.forEach(e=>{const r=e.querySelector("button");r?.addEventListener("click",()=>{const r=!e.classList.contains("is-open");t.forEach(t=>{const a=t===e&&r;t.classList.toggle("is-open",a),t.querySelector("button")?.setAttribute("aria-expanded",a?"true":"false")})})})}let H=null,W=null;const Y=()=>{if(!H)return;H.classList.remove("is-open"),document.documentElement.classList.remove("vg-modal-open");const e=H.querySelector("[data-vg-stage]");window.setTimeout(()=>e.replaceChildren(),250),W&&W.focus({preventScroll:!0})};const U=e=>String(e).padStart(2,"0"),z=e=>`${e.getFullYear()}-${U(e.getMonth()+1)}-${U(e.getDate())}`;const K=[166,225,243],X=[10,111,148],j=e=>`rgb(${K.map((t,r)=>Math.round(t+(X[r]-t)*e)).join(",")})`,V=e=>Array.from(e.children).filter(e=>e.classList.contains("route-step"));function G(e,t=!1,r=2){const a=[];return e.forEach(e=>{const o=a[a.length-1],n=e.classList.contains("route-step--finale");!o||o.length>=r||n&&!t||o[0].classList.contains("route-step--finale")?a.push([e]):o.push(e)}),a}function J(e){const t=document.createElement("div");t.className="route-pin-track";const r=document.createElement("div");return r.className="route-pin-window",e.parentNode.insertBefore(t,e),t.appendChild(r),r.appendChild(e),{track:t,win:r}}function Q(e){const t=V(e);if(!t.length)return null;const r=e.closest(".route-steps"),a=G(t),o=G(t,!0),n=G(t,!0,1);let s=o;const i=Array.from(e.querySelectorAll(".route-line")).map(e=>({el:e,row:e.closest(".route-step"),out:/^M\s*640\s+200/.test(e.getAttribute("d")||""),g:0,lastInGroup:!1})),l=t.map(e=>({el:e.querySelector(".route-dot"),row:e,g:0})).filter(e=>e.el),c=e=>{s=e;const r=new Map;s.forEach((e,t)=>e.forEach(e=>r.set(e,t))),i.forEach(e=>{const t=s[r.get(e.row)]||[];e.g=r.get(e.row),e.lastInGroup=t[t.length-1]===e.row}),l.forEach(e=>{e.g=r.get(e.row)}),t.forEach(e=>e.classList.remove("route-step--pair-second")),s.forEach(e=>e[1]&&e[1].classList.add("route-step--pair-second"))};c(a),e.classList.add("route-draw-ready");const d={...J(e),on:!1,offsets:[],per:0,top:0,k:-1},u=(t,r)=>{const a=t.map(t=>function(e,t){let r=1/0,a=-1/0;return e.forEach(e=>{e.querySelectorAll(".route-card, .route-phase").forEach(e=>{if(e.offsetParent){const o=function(e,t){let r=0,a=e;for(;a&&a!==t;)r+=a.offsetTop,a=a.offsetParent;return a===t?r:e.getBoundingClientRect().top-t.getBoundingClientRect().top}(e,t);r=Math.min(r,o),a=Math.max(a,o+e.offsetHeight)}})}),[r,a]}(t,e)),o=Math.max(...a.map(([e,t])=>t-e)),n=Math.ceil(o+20+44),s=n<=r?1:(r-32)/n,i=t.length>1&&Number.isFinite(o)&&s>=.95;return{set:t,ext:a,tallest:o,scale:s,winH:Math.ceil(n*s),ok:i}};return{layout:()=>{const t=window.innerHeight;let i=null;window.innerWidth>=1024&&(e.style.removeProperty("--pin-scale"),i=[u(o,t),u(n,t)].find(e=>e.ok)||null);const l=!!i,h=l&&i.set===n;if(r.classList.toggle("is-pinned",l),r.classList.toggle("is-pinned-single",h),c(l?i.set:a),d.k=-1,!l)return d.on=!1,d.track.style.height="",d.win.style.top="",d.win.style.height="",e.style.removeProperty("--pin-y"),e.style.removeProperty("--pin-scale"),!1;const{ext:g,tallest:m,scale:f,winH:p}=i,y=document.querySelector(".site-header-wrapper"),v=y?y.offsetHeight:0;d.top=Math.round(p+v<=t?v+(t-v-p)/2:(t-p)/2),d.per=Math.round(t*(h?.28:.4)),d.on=!0;const w=parseFloat(getComputedStyle(e).marginTop)||0,b=m;return d.offsets=g.map(([e,t])=>Math.round(f*(20+(b-(t-e))/2-e)-w)),e.style.setProperty("--pin-scale",f.toFixed(4)),d.track.style.height=p+d.per*(s.length-1)+"px",d.win.style.top=d.top+"px",d.win.style.height=p+"px",!0},update:()=>d.on?(()=>{const t=window.innerHeight,r=d.per*(s.length-1),a=d.track.getBoundingClientRect().top,o=a<=.85*t,n=Math.min(r,Math.max(0,d.top-a)),c=o?Math.min(s.length-1,Math.round(n/d.per)):-1;if(c===d.k)return;const u=c>d.k;d.k=c,e.style.setProperty("--pin-y",(d.offsets[Math.max(0,c)]||0)+"px"),s.forEach((e,t)=>e.forEach(e=>e.classList.toggle("is-shown",t===c)));let h=0,g=0;i.forEach(e=>{const t=e.g<c||e.g===c&&!(e.out&&e.lastInGroup),r="1"===e.el.style.getPropertyValue("--route-p");t&&h++;let a=0;t&&!r&&u&&(a=g,g+=.3),e.el.style.transitionDelay=a+"s",e.el.style.setProperty("--route-p",t?"1":"0")}),e.style.setProperty("--route-color",j(i.length?h/i.length:0)),l.forEach(e=>e.el.classList.toggle("is-on",e.g<=c&&c>=0))})():(()=>{const t=.6*window.innerHeight;let r=0,o=0;const n=i.map(({el:e})=>{const a=e.getBoundingClientRect(),n=a.height?(s=(t-a.top)/a.height,Math.min(1,Math.max(0,s))):t>=a.top?1:0;var s;return r+=n*a.height,o+=a.height,n});e.style.setProperty("--route-color",j(o?r/o:0)),i.forEach(({el:e},t)=>{e.style.transitionDelay="",e.style.setProperty("--route-p",n[t].toFixed(4))}),l.forEach(({el:e})=>{const r=e.getBoundingClientRect();e.classList.toggle("is-on",r.top+r.height/2<=t)}),a.forEach((r,a)=>{const o=r[0];let n;if(0===a)n=e.getBoundingClientRect().top<=.85*window.innerHeight;else if(o.classList.contains("route-step--finale"))n=o.getBoundingClientRect().top<=t;else{const e=o.querySelector(".route-dot"),r=e&&e.offsetParent?e.getBoundingClientRect():o.getBoundingClientRect();n=r.top+r.height/2<=t+(e&&e.offsetParent?0:.25*window.innerHeight)}r.forEach(e=>e.classList.toggle("is-shown",n))})})()}}const Z=32;function ee(e){const t=e.closest(".route-steps"),r=V(e).filter(e=>!e.classList.contains("route-step--finale")),a=e.querySelector(".route-step--finale"),o=parseFloat(getComputedStyle(t).getPropertyValue("--row-h"))||400,n=()=>window.innerWidth>=1024&&r.length>=2;return{tighten:()=>{if(e.style.removeProperty("--row-h"),e.style.paddingTop="",e.style.paddingBottom="",!n())return;const t=r.map(e=>e.querySelector(".route-card").offsetHeight),s=r.map(e=>e.querySelector(".route-phase").offsetHeight);let i=240;for(let e=0;e<r.length-1;e++)i=Math.max(i,s[e]/2+t[e+1]/2+Z,t[e]/2+s[e+1]/2+Z),e<r.length-2&&(i=Math.max(i,(t[e]/2+t[e+2]/2+Z)/2));if(a){const e=parseFloat(getComputedStyle(a).paddingTop)||40;i=Math.max(i,t[r.length-1]-2*Math.max(0,e-Z))}i=Math.round(Math.min(o,i)),e.style.setProperty("--row-h",i+"px")},clear:()=>{if(!n())return;const t=e=>{const t=r[e].querySelector(".route-card").getBoundingClientRect(),a=r[e].querySelector(".route-phase").getBoundingClientRect();return{top:Math.min(t.top,a.top),bottom:Math.max(t.bottom,a.bottom)}},o=e.closest(".route-pin-track")||e,s=o.previousElementSibling;if(s){const r=s.getBoundingClientRect().bottom+Z-t(0).top;r>0&&(e.style.paddingTop=Math.ceil(r)+"px")}const i=o.nextElementSibling;if(i&&!a){const a=t(r.length-1).bottom+Z-i.getBoundingClientRect().top;a>0&&(e.style.paddingBottom=Math.ceil(a)+"px")}}}}document.addEventListener("DOMContentLoaded",()=>{!function(){const e=document.getElementById("site-navigation");if(!e)return;const t=e.getElementsByTagName("button")[0];if(void 0===t)return;const r=e.getElementsByTagName("ul")[0];if(void 0===r)return void(t.style.display="none");r.classList.contains("nav-menu")||r.classList.add("nav-menu"),t.addEventListener("click",function(){e.classList.toggle("toggled"),t.setAttribute("aria-expanded","true"===t.getAttribute("aria-expanded")?"false":"true")}),document.addEventListener("click",function(r){e.contains(r.target)||(e.classList.remove("toggled"),t.setAttribute("aria-expanded","false"))});const a=r.getElementsByTagName("a"),o=r.querySelectorAll(".menu-item-has-children > a, .page_item_has_children > a");function n(e){if("focus"===e.type||"blur"===e.type){let e=this;for(;!e.classList.contains("nav-menu");)"li"===e.tagName.toLowerCase()&&e.classList.toggle("focus"),e=e.parentNode}if("touchstart"===e.type){const t=this.parentNode;e.preventDefault();for(const e of t.parentNode.children)t!==e&&e.classList.remove("focus");t.classList.toggle("focus")}}for(const e of a)e.addEventListener("focus",n,!0),e.addEventListener("blur",n,!0);for(const e of o)e.addEventListener("touchstart",n,!1)}(),document.querySelectorAll("[data-carousel-controls]").forEach(e=>{const t=e.closest("section"),r=t?t.querySelector("[data-carousel-track]"):null;if(!r)return;const a=e=>{const t=r.querySelector(":scope > *"),a=t?t.getBoundingClientRect().width+24:.8*r.clientWidth;r.scrollBy({left:e*a,behavior:"smooth"})},o=e.querySelector("[data-carousel-prev]"),n=e.querySelector("[data-carousel-next]");o&&o.addEventListener("click",()=>a(-1)),n&&n.addEventListener("click",()=>a(1))}),document.querySelectorAll("[data-accordion]").forEach(e=>{const t=e.querySelectorAll("[data-accordion-item]"),r=(e,t)=>{const r=e.querySelector("[data-accordion-panel]"),a=e.querySelector("[data-icon-plus]"),o=e.querySelector("[data-icon-minus]");e.setAttribute("data-open",t?"true":"false"),e.classList.toggle("bg-neutral-700",t),e.classList.toggle("bg-neutral-800",!t),r&&(r.style.gridTemplateRows=t?"1fr":"0fr"),a&&a.classList.toggle("hidden",t),o&&o.classList.toggle("hidden",!t)};t.forEach(e=>{const a=e.querySelector("[data-accordion-trigger]");a&&a.addEventListener("click",()=>{const a="true"===e.getAttribute("data-open");t.forEach(e=>r(e,!1)),a||r(e,!0)})})}),document.querySelectorAll("[data-post-carousel]").forEach(e=>{const t=e.querySelector("[data-post-carousel-track]"),r=e.querySelectorAll("[data-post-carousel-dot]"),a=e.querySelectorAll("[data-post-carousel-item]");if(t&&r.length&&a.length&&(r.forEach((e,r)=>{e.addEventListener("click",()=>{const e=a[r];e&&t.scrollTo({left:e.offsetLeft,behavior:"smooth"})})}),"IntersectionObserver"in window)){const e=new IntersectionObserver(e=>{e.forEach(e=>{var t;e.isIntersecting&&(t=Array.prototype.indexOf.call(a,e.target),r.forEach((e,r)=>{const a=r===t;e.classList.toggle("w-6",a),e.classList.toggle("bg-primary-500",a),e.classList.toggle("w-2",!a),e.classList.toggle("bg-primary-100",!a)}))})},{root:t,threshold:.6});a.forEach(t=>e.observe(t))}}),document.querySelectorAll("[data-video-trigger]").forEach(e=>{e.addEventListener("click",()=>{const t=e.closest("[data-video-wrapper]"),r=t?t.querySelector("[data-video-player]"):null;if(e.classList.add("hidden"),r){r.classList.remove("hidden");const e=r.querySelector("video");e&&e.play()}})}),function(){const e=document.getElementById("masthead"),t=document.querySelectorAll("[data-mega-item]"),r=Array.from(t).map(e=>e.querySelector("[data-mega-panel]")).filter(Boolean),a=()=>{if(!e)return;const t=r.some(e=>!e.classList.contains("hidden"));e.classList.toggle("bg-primary-950",t),e.classList.toggle("bg-black",!t),e.closest(".site-header-wrapper")?.classList.toggle("is-mega-open",t)};t.forEach(e=>{const t=e.querySelector("[data-mega-trigger]"),r=e.querySelector("[data-mega-panel]");if(!t||!r)return;let o=null;const n=()=>{clearTimeout(o),r.classList.remove("hidden"),t.classList.add("is-active"),t.setAttribute("aria-expanded","true"),a()},s=()=>{r.classList.add("hidden"),t.classList.remove("is-active"),t.setAttribute("aria-expanded","false"),a()},i=()=>{o=setTimeout(s,150)};e.addEventListener("keydown",e=>{"Escape"!==e.key||r.classList.contains("hidden")||(clearTimeout(o),s(),t.focus())}),e.addEventListener("mouseenter",n),e.addEventListener("mouseleave",i),t.addEventListener("click",e=>{e.preventDefault(),r.classList.contains("hidden")?n():i()});const l=r.querySelectorAll("[data-mega-category]"),c=r.querySelectorAll("[data-mega-category-panel]"),d=e=>{l.forEach(t=>{t.classList.toggle("is-active",t.dataset.index===e)}),c.forEach(t=>{t.classList.toggle("hidden",t.dataset.index!==e)})};l.forEach(e=>{e.addEventListener("mouseenter",()=>d(e.dataset.index)),e.addEventListener("focus",()=>d(e.dataset.index)),"BUTTON"===e.tagName&&e.addEventListener("click",()=>d(e.dataset.index))})})}(),function(){const e=document.querySelector("[data-search-toggle]"),t=document.querySelector("[data-search-panel]");e&&t&&(e.addEventListener("click",()=>{t.classList.toggle("hidden")}),document.addEventListener("click",r=>{t.contains(r.target)||e.contains(r.target)||t.classList.add("hidden")}))}(),document.querySelectorAll("[data-expandable-group]").forEach(e=>{const t=e.querySelectorAll("[data-expandable-card]");t.forEach(e=>{e.addEventListener("mouseenter",()=>{t.forEach(t=>{t.setAttribute("data-active",t===e?"true":"false")})})})}),document.querySelectorAll("[data-systems-accordion]").forEach(e=>{const t=e.querySelectorAll("[data-systems-item]"),r=e.querySelectorAll("[data-systems-image]"),a=!!e.closest(".sa--b2"),o=(e,t)=>{const a=e.querySelector("[data-systems-panel]"),o=e.querySelector("[data-systems-trigger]");if(e.setAttribute("data-open",t?"true":"false"),o&&o.setAttribute("aria-expanded",t?"true":"false"),a&&(a.style.gridTemplateRows=t?"1fr":"0fr"),t){const t=e.getAttribute("data-image-index");null!==t&&r.forEach(e=>{const r=e.getAttribute("data-image-index")===t;e.classList.toggle("opacity-100",r),e.classList.toggle("opacity-0",!r)})}};t.forEach(e=>{const r=e.querySelector("[data-systems-trigger]");r&&r.addEventListener("click",()=>{const r="true"===e.getAttribute("data-open");r&&a||(t.forEach(e=>o(e,!1)),r||o(e,!0))})})}),document.querySelectorAll("[data-compare-slider]").forEach(e=>{const t=e.querySelector("[data-compare-handle]");if(!t)return;const r=r=>{const a=Math.min(100,Math.max(0,r));e.style.setProperty("--split",a+"%"),t.setAttribute("aria-valuenow",Math.round(a))},a=()=>{const t=parseFloat(e.style.getPropertyValue("--split")||getComputedStyle(e).getPropertyValue("--split"));return Number.isFinite(t)?t:50};r(a());const o=t=>{const r=e.getBoundingClientRect();return(t-r.left)/r.width*100};let n=!1;t.addEventListener("pointerdown",a=>{n=!0,e.classList.add("is-dragging"),t.setPointerCapture(a.pointerId),r(o(a.clientX))}),t.addEventListener("pointermove",e=>{n&&r(o(e.clientX))});const s=r=>{n&&(n=!1,e.classList.remove("is-dragging"),t.releasePointerCapture(r.pointerId))};t.addEventListener("pointerup",s),t.addEventListener("pointercancel",s),e.addEventListener("pointerdown",e=>{e.target===t||t.contains(e.target)||r(o(e.clientX))}),t.addEventListener("keydown",e=>{"ArrowLeft"===e.key?(e.preventDefault(),r(a()-5)):"ArrowRight"===e.key&&(e.preventDefault(),r(a()+5))})}),document.querySelectorAll("[data-hover-accordion]").forEach(e=>{const t=e.querySelectorAll("[data-hover-item]");t.forEach(e=>{const r=()=>{t.forEach(t=>((e,t)=>{e.setAttribute("data-active",t?"true":"false"),e.classList.toggle("md:col-span-2",t),e.classList.toggle("md:col-span-1",!t),e.classList.toggle("shadow-lg",t);const r=e.querySelector("[data-hover-collapsed]"),a=e.querySelector("[data-hover-expanded]");r&&(r.classList.toggle("opacity-0",t),r.classList.toggle("pointer-events-none",t),r.classList.toggle("opacity-100",!t)),a&&(a.classList.toggle("opacity-100",t),a.classList.toggle("opacity-0",!t),a.classList.toggle("pointer-events-none",!t))})(t,t===e))};e.addEventListener("mouseenter",r),e.addEventListener("focus",r)})}),function(){const e=document.querySelector(".site-header-wrapper");if(!e)return;let t=window.scrollY,r=!1;e.classList.toggle("is-scrolled",window.scrollY>8);const a=()=>{const a=window.scrollY,o=e.querySelector('[data-mobile-nav-toggle][aria-expanded="true"]');e.classList.toggle("is-scrolled",a>8),!o&&a>t&&a>80?e.classList.add("is-header-hidden"):e.classList.remove("is-header-hidden"),t=a,r=!1};window.addEventListener("scroll",()=>{r||(window.requestAnimationFrame(a),r=!0)},{passive:!0})}(),function(){const e=document.querySelector(".scroll-progress-bar__fill");if(!e)return;let t=!1;const r=()=>{const r=document.documentElement.scrollHeight-window.innerHeight,a=r>0?window.scrollY/r*100:0;e.style.width=`${Math.min(100,Math.max(0,a))}%`,t=!1};window.addEventListener("scroll",()=>{t||(window.requestAnimationFrame(r),t=!0)},{passive:!0}),window.addEventListener("resize",r),r()}(),function(){if(!("IntersectionObserver"in window))return;const e=Array.from(document.querySelectorAll(".site-main h1:not(.entry-title):not(.page-title), .site-main h2:not(.entry-title):not(.page-title)")).filter(e=>!e.closest("[data-motion-section], .home-v2, .mx, .hf-section"));if(!e.length)return;e.forEach(o);const t=new IntersectionObserver(e=>{const t=r();e.forEach(e=>{e.target.classList.toggle("title-reveal--instant",t),e.target.classList.toggle("title-reveal--in-view",e.isIntersecting)})},{threshold:.3,rootMargin:"0px 0px -10% 0px"});e.forEach(e=>t.observe(e))}(),function(){const e=document.querySelector("[data-mobile-nav-toggle]"),t=document.getElementById("mobile-menu"),r=document.getElementById("masthead");if(!e||!t)return;const a=e.querySelector("[data-icon-open]"),o=e.querySelector("[data-icon-close]"),n=Array.from(t.querySelectorAll("[data-mobile-disclosure]")),s=(e,t)=>{const r=document.getElementById(e.getAttribute("aria-controls")),a=e.querySelector("[data-mobile-chevron]");e.setAttribute("aria-expanded",String(t)),r&&r.classList.toggle("hidden",!t),a&&a.classList.toggle("rotate-180",t)},i=i=>{e.setAttribute("aria-expanded",String(i)),e.setAttribute("aria-label",i?e.dataset.labelClose:e.dataset.labelOpen),t.classList.toggle("hidden",!i),a&&o&&(a.classList.toggle("hidden",i),o.classList.toggle("hidden",!i)),r&&(r.classList.toggle("bg-primary-950",i),r.classList.toggle("bg-black",!i)),i||n.forEach(e=>s(e,!1))};e.addEventListener("click",()=>{i("true"!==e.getAttribute("aria-expanded"))}),n.forEach(e=>{e.addEventListener("click",()=>{const t="true"!==e.getAttribute("aria-expanded");n.forEach(r=>s(r,r===e&&t))})}),t.addEventListener("click",e=>{e.target.closest("a")&&i(!1)}),document.addEventListener("keydown",t=>{"Escape"===t.key&&"true"===e.getAttribute("aria-expanded")&&(i(!1),e.focus())}),document.addEventListener("click",r=>{"true"!==e.getAttribute("aria-expanded")||t.contains(r.target)||e.contains(r.target)||i(!1)}),window.matchMedia("(min-width: 1100px)").addEventListener("change",e=>{e.matches&&i(!1)})}(),window.__threeddxMotion=!0,Array.from(document.querySelectorAll("[data-motion-section]")).forEach(e=>{const t=e.getAttribute("data-motion-section");"load"!==t?"IntersectionObserver"in window?e.getBoundingClientRect().bottom<0?n(e):function(e,t){const a=e.getBoundingClientRect().height||1,o=Math.max(.01,Math.min(t,.9*window.innerHeight/a)),s=new window.IntersectionObserver(e=>{e.forEach(e=>{e.isIntersecting&&(s.unobserve(e.target),n(e.target,r()))})},{threshold:o});s.observe(e)}(e,parseFloat(t)||.15):n(e):window.requestAnimationFrame(()=>window.requestAnimationFrame(()=>n(e)))}),document.querySelectorAll("[data-explorer]").forEach(e=>{const t=[...e.querySelectorAll("[data-explorer-tab]")],r=[...e.querySelectorAll("[data-explorer-panel]")],a=(e,a=!1)=>{t.forEach((t,r)=>{const o=r===e;t.setAttribute("aria-selected",o?"true":"false"),t.tabIndex=o?0:-1,t.dataset.active=o?"true":"false",o&&a&&t.focus()}),r.forEach((t,r)=>{const a=r===e;t.dataset.active=a?"true":"false",t.toggleAttribute("hidden",!1),t.setAttribute("aria-hidden",a?"false":"true")})};t.forEach((e,r)=>{e.addEventListener("click",()=>a(r)),e.addEventListener("keydown",e=>{const o={ArrowDown:1,ArrowRight:1,ArrowUp:-1,ArrowLeft:-1}[e.key];o&&(e.preventDefault(),a((r+o+t.length)%t.length,!0))})})}),(function(){
/**
 * Brand Catalog (Cards: Brand Catalog). The arrow on a product row moves the
 * row by one card. A row wider than the screen scrolls (and wraps back to the
 * start at the end); a row whose cards all fit rotates them like a carousel:
 * the cards glide one card over and the first one comes round to the end
 * ("prev" goes the other way). Reduced motion swaps the glide for a jump.
 */
const DURATION = 550;
const EASE = 'cubic-bezier(0.22, 1, 0.36, 1)';

function initBrandCatalog() {
	const reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' );

	document.querySelectorAll( '[data-catalog]' ).forEach( ( root ) => {
		const track = root.querySelector( '[data-catalog-track]' );
		const arrows = root.querySelectorAll( '[data-catalog-arrow]' );
		if ( ! track || ! arrows.length ) {
			return;
		}
		// Paired controls navigate a finite list. Single overlay arrows retain carousel behavior.
		const controls = root.querySelector( '[data-catalog-controls]' );
		if ( controls ) {
			const sync = () => {
				const end = track.scrollWidth - track.clientWidth;
				controls.style.display = end <= 1 ? 'none' : '';
				arrows.forEach( ( arrow ) => {
					arrow.disabled = 'prev' === arrow.dataset.catalogArrow
						? track.scrollLeft <= 1
						: track.scrollLeft >= end - 1;
				} );
			};
			arrows.forEach( ( arrow ) => arrow.addEventListener( 'click', () => {
				const direction = 'prev' === arrow.dataset.catalogArrow ? -1 : 1;
				const gap = parseFloat( getComputedStyle( track ).columnGap ) || 0;
				track.scrollBy( {
					left: direction * ( track.firstElementChild.getBoundingClientRect().width + gap ),
					behavior: reduce.matches ? 'instant' : 'smooth',
				} );
			} ) );
			track.addEventListener( 'scroll', sync, { passive: true } );
			window.addEventListener( 'resize', sync );
			if ( window.ResizeObserver ) {
				const observer = new ResizeObserver( sync );
				observer.observe( track );
				observer.observe( track.firstElementChild );
			}
			sync();
			return;
		}

		let busy = false;

		const stepSize = () => {
			const card = track.firstElementChild;
			return card ? card.getBoundingClientRect().width + parseFloat( getComputedStyle( track ).columnGap || 0 ) : track.clientWidth;
		};

		const glide = ( from, to ) =>
			new Promise( ( resolve ) => {
				const cards = [ ...track.children ];
				if ( reduce.matches ) {
					resolve();
					return;
				}
				cards.forEach( ( c ) => {
					c.style.transition = 'none';
					c.style.transform = `translateX(${ from }px)`;
				} );
				// Force the start position, then animate to the end one.
				void track.offsetWidth; // eslint-disable-line no-void
				cards.forEach( ( c ) => {
					c.style.transition = `transform ${ DURATION }ms ${ EASE }`;
					c.style.transform = `translateX(${ to }px)`;
				} );
				window.setTimeout( resolve, DURATION );
			} );

		const reset = () =>
			[ ...track.children ].forEach( ( c ) => {
				c.style.transition = '';
				c.style.transform = '';
			} );

		arrows.forEach( ( arrow ) => arrow.addEventListener( 'click', async () => {
			if ( busy ) {
				return;
			}
			const back = 'prev' === arrow.dataset.catalogArrow;
			const step = stepSize();
			const overflows = track.scrollWidth > track.clientWidth + 2;

			if ( overflows ) {
				const atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
				const atStart = track.scrollLeft <= 2;
				let left = back ? track.scrollLeft - step : track.scrollLeft + step;
				if ( ! back && atEnd ) {
					left = 0;
				} else if ( back && atStart ) {
					left = track.scrollWidth;
				}
				track.scrollTo( { left, behavior: reduce.matches ? 'auto' : 'smooth' } );
				return;
			}

			// Everything fits: rotate the cards.
			busy = true;
			// A copy of the card coming round fills the gap while the row glides,
			// then the original leaves from the other end.
			if ( back ) {
				const last = track.lastElementChild;
				track.prepend( last.cloneNode( true ) );
				await glide( -step, 0 );
				last.remove();
			} else {
				const first = track.firstElementChild;
				track.append( first.cloneNode( true ) );
				await glide( 0, -step );
				first.remove();
			}
			reset();
			busy = false;
		} ) );
	} );
}
initBrandCatalog();
})(),document.querySelectorAll("[data-brand-video]").forEach(e=>{const t=e.querySelector("video");if(!t)return;const r=e.querySelector("[data-bv-play]"),a=e.querySelector("[data-bv-mute]"),o=e.querySelector("[data-bv-progress]"),n=(e,t)=>e&&e.classList.toggle("hidden",!t),s=()=>{const a=t.paused;n(e.querySelector("[data-bv-icon-pause]"),!a),n(e.querySelector("[data-bv-icon-play]"),a),r?.setAttribute("aria-label",a?"Play video":"Pause video")},i=()=>{n(e.querySelector("[data-bv-icon-muted]"),t.muted),n(e.querySelector("[data-bv-icon-sound]"),!t.muted),a?.setAttribute("aria-label",t.muted?"Turn sound on":"Turn sound off")};window.matchMedia("(prefers-reduced-motion: reduce)").matches&&(t.removeAttribute("autoplay"),t.pause()),r?.addEventListener("click",()=>t.paused?t.play():t.pause()),a?.addEventListener("click",()=>{t.muted=!t.muted}),t.addEventListener("play",s),t.addEventListener("pause",s),t.addEventListener("volumechange",i),t.addEventListener("timeupdate",()=>{o&&t.duration&&(o.style.width=t.currentTime/t.duration*100+"%")}),s(),i()}),document.querySelectorAll("[data-vg-video]").forEach(e=>{e.addEventListener("click",t=>{const r=E(e.getAttribute("href"));if(!r)return;t.preventDefault(),W=e;const a=H||(H=document.createElement("div"),H.className="vg-modal",H.setAttribute("role","dialog"),H.setAttribute("aria-modal","true"),H.innerHTML='\n\t\t<button type="button" class="vg-modal__backdrop" data-vg-close tabindex="-1" aria-hidden="true"></button>\n\t\t<div class="vg-modal__card"><div class="vg-modal__stage" data-vg-stage></div></div>\n\t\t<button type="button" class="vg-modal__close" data-vg-close aria-label="Close video">\n\t\t\t<svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><path d="M17 17l7 7m0 0 7 7m-7-7 7-7m-7 7-7 7" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg>\n\t\t</button>',H.querySelectorAll("[data-vg-close]").forEach(e=>e.addEventListener("click",Y)),document.addEventListener("keydown",e=>{if(H.classList.contains("is-open"))if("Escape"===e.key)Y();else if("Tab"===e.key){const t=[...H.querySelectorAll(".vg-modal__close, iframe, video")],r=t[0],a=t[t.length-1];e.shiftKey&&document.activeElement===r?(e.preventDefault(),a.focus()):e.shiftKey||document.activeElement!==a||(e.preventDefault(),r.focus())}}),document.body.appendChild(H),H),o=e.getAttribute("aria-label")||"";a.setAttribute("aria-label",o),a.querySelector("[data-vg-stage]").replaceChildren(L(r,{title:o})),document.documentElement.classList.add("vg-modal-open"),window.requestAnimationFrame(()=>{a.classList.add("is-open"),a.querySelector(".vg-modal__close").focus({preventScroll:!0})})})}),document.querySelectorAll("[data-webinar-library]").forEach(e=>{const t=parseInt(e.dataset.perPage,10)||6,r=[...e.querySelectorAll("[data-wl-item]")],a=[...e.querySelectorAll("[data-wl-topic]")],o=e.querySelector("[data-wl-pager]"),n=e.querySelector("[data-wl-pages]"),s=e.querySelector("[data-wl-prev]"),i=e.querySelector("[data-wl-next]"),l=n?n.querySelector("[data-wl-page]"):null;let c="",d=1;const u=a=>{const o=r.filter(e=>!c||(e.dataset.topics||"").split(" ").includes(c)),u=Math.max(1,Math.ceil(o.length/t));if(d=Math.min(Math.max(1,d),u),r.forEach(e=>{const r=o.indexOf(e);e.hidden=r<0||r<(d-1)*t||r>=d*t}),n&&l&&n.replaceChildren(...Array.from({length:u},(e,t)=>{const r=l.cloneNode(!1);return r.dataset.wlPage=String(t+1),r.textContent=String(t+1),t+1===d?r.setAttribute("aria-current","page"):r.removeAttribute("aria-current"),r})),s&&(s.disabled=d<=1),i&&(i.disabled=d>=u),a){const t=e.getBoundingClientRect().top+window.scrollY-120;window.scrollY>t&&window.scrollTo({top:t,behavior:"smooth"})}};a.forEach(e=>e.addEventListener("click",()=>{c=e.dataset.wlTopic||"",d=1,a.forEach(t=>t.setAttribute("aria-pressed",t===e?"true":"false")),u(!1)})),o&&o.addEventListener("click",e=>{const t=e.target.closest("button");t&&!t.disabled&&(t.hasAttribute("data-wl-prev")?d-=1:t.hasAttribute("data-wl-next")?d+=1:t.dataset.wlPage&&(d=parseInt(t.dataset.wlPage,10)),u(!0))})}),document.querySelectorAll("[data-article-body]").forEach(e=>{const t=[...e.querySelectorAll("[data-ab-toc]")],r=t.map(t=>e.querySelector(t.getAttribute("href"))).filter(Boolean);if(t.length&&r.length){const a=e.querySelector("[data-ab-marker]"),o=window.matchMedia("(prefers-reduced-motion: reduce)").matches;let n=!1,s=0,i=-1;const l=e=>{e!==i&&(i=e,t.forEach((t,r)=>{r===e?t.setAttribute("aria-current","true"):t.removeAttribute("aria-current")}),a&&t[e]&&(a.style.transform=`translateY(${t[e].offsetTop}px)`,a.style.height=`${t[e].offsetHeight}px`))},c=()=>{if(n=!1,Date.now()<s)return;const e=Math.min(200,window.innerHeight/3);let t=0;r.forEach((r,a)=>{r.getBoundingClientRect().top<=e&&(t=a)}),window.innerHeight+window.scrollY>=document.documentElement.scrollHeight-4&&(t=r.length-1),l(t)};window.addEventListener("scroll",()=>{n||(n=!0,window.requestAnimationFrame(c))},{passive:!0}),window.addEventListener("scrollend",()=>{s=0,c()}),window.addEventListener("resize",()=>{const e=i;i=-1,l(Math.max(0,e))}),t.forEach((e,t)=>{e.addEventListener("click",a=>{const n=r[t];n&&(a.preventDefault(),l(t),s=Date.now()+1200,n.scrollIntoView({behavior:o?"auto":"smooth",block:"start"}),window.history.replaceState(null,"",e.getAttribute("href")))})}),l(0),c(),a&&window.requestAnimationFrame(()=>a.classList.add("is-ready"))}e.querySelectorAll("[data-ab-copy]").forEach(e=>{e.addEventListener("click",t=>{t.preventDefault();const r=e.getAttribute("href")||window.location.href;navigator.clipboard&&window.isSecureContext?navigator.clipboard.writeText(r).then(()=>{const t=e.getAttribute("aria-label");e.setAttribute("aria-label",e.dataset.copied||"Link copied"),e.classList.add("border-primary-500","text-primary-500"),window.setTimeout(()=>{e.setAttribute("aria-label",t),e.classList.remove("border-primary-500","text-primary-500")},2e3)}).catch(()=>window.prompt("",r)):window.prompt("",r)})})}),document.querySelectorAll("[data-faq-hub]").forEach(e=>{const t=[...e.querySelectorAll("[data-faq-tab]")],r=[...e.querySelectorAll("[data-faq-panel]")],a=(e,t)=>{e.dataset.open=t?"true":"false";const r=e.querySelector("[data-faq-toggle]");r&&r.setAttribute("aria-expanded",t?"true":"false")},o=(e,o)=>{t.forEach((t,r)=>{t.setAttribute("aria-selected",r===e?"true":"false"),t.tabIndex=r===e?0:-1}),r.forEach((t,r)=>{t.hidden=r!==e,r===e&&t.querySelectorAll("[data-faq-item]").forEach((e,t)=>a(e,0===t))}),o&&t[e]&&t[e].focus()};t.forEach((e,r)=>{e.addEventListener("click",()=>o(r,!1)),e.addEventListener("keydown",e=>{const a={ArrowDown:1,ArrowRight:1,ArrowUp:-1,ArrowLeft:-1};a[e.key]?(e.preventDefault(),o((r+a[e.key]+t.length)%t.length,!0)):"Home"!==e.key&&"End"!==e.key||(e.preventDefault(),o("Home"===e.key?0:t.length-1,!0))})}),e.querySelectorAll("[data-faq-toggle]").forEach(e=>{e.addEventListener("click",()=>{const t=e.closest("[data-faq-item]"),r="true"!==t.dataset.open;t.parentElement.querySelectorAll("[data-faq-item]").forEach(e=>a(e,!1)),a(t,r)})}),t.length&&o(0,!1)}),document.querySelectorAll("[data-promo-filters]").forEach(e=>{const t=[...e.querySelectorAll("[data-promo-filter]")],r=[...document.querySelectorAll("[data-offer-groups]")],a=e.closest("section");t.forEach(e=>{e.addEventListener("click",()=>{const o=e.dataset.promoFilter;t.forEach(t=>t.setAttribute("aria-pressed",t===e?"true":"false")),r.forEach(e=>{const t=e.dataset.offerGroups.split(" ");e.hidden=!!o&&!t.includes(o)}),a&&a.getBoundingClientRect().top<0&&a.scrollIntoView({behavior:"smooth",block:"start"})})})}),document.querySelectorAll("[data-pm-tabs]").forEach(e=>{const t=[...e.querySelectorAll('[role="tab"]')],r=(e,r)=>{t.forEach(t=>{const r=t===e;t.setAttribute("aria-selected",r?"true":"false"),t.tabIndex=r?0:-1;const a=document.getElementById(t.getAttribute("aria-controls"));a&&(a.hidden=!r,r&&a.querySelectorAll('[style*="opacity"]').forEach(e=>{e.style.opacity="",e.style.transform=""}))}),r&&e.focus()};t.forEach((e,a)=>{e.addEventListener("click",()=>r(e,!1)),e.addEventListener("keydown",e=>{const o={ArrowRight:1,ArrowDown:1,ArrowLeft:-1,ArrowUp:-1}[e.key];o&&(e.preventDefault(),r(t[(a+o+t.length)%t.length],!0))})})}),(function(){
/**
 * Demo Booking (Cards: Demo Booking). Draws the month grid from today in the
 * Calendly style: weekdays from today on are bookable (bold cyan), weekends and
 * past days are grey, the chosen day is a cyan circle. Picking a day updates the
 * slot column's date; picking a slot marks it and fills the hidden day/time
 * fields, the summary line and enables Submit. The form posts to the contact
 * handler; with a Calendly link set, Submit opens Calendly for that day
 * (?month=YYYY-MM&date=YYYY-MM-DD, plus the name and email typed here) and
 * still sends the request to the form recipients in the background.
 * With a Calendly link, the days and times come from Calendly itself (through
 * the theme's threeddx/v1/calendly-slots endpoint), so Submit can open Calendly
 * straight on that slot's details step with the name, email and practice filled
 * in. If those times cannot be loaded, the card keeps its own time list.
 */
const pad = ( n ) => String( n ).padStart( 2, '0' );
const iso = ( d ) => `${ d.getFullYear() }-${ pad( d.getMonth() + 1 ) }-${ pad( d.getDate() ) }`;

function initDemoBooking() {
	document.querySelectorAll( '[data-demo-booking]' ).forEach( ( root ) => {
		const grid = root.querySelector( '[data-db-grid]' );
		const monthLabel = root.querySelector( '[data-db-month]' );
		const dayLabel = root.querySelector( '[data-db-day]' );
		const prev = root.querySelector( '[data-db-prev]' );
		const next = root.querySelector( '[data-db-next]' );
		let slots = [ ...root.querySelectorAll( '[data-db-slot]' ) ];
		const slotBox = root.querySelector( '[data-db-slots]' );
		const pillClass = slots[ 0 ] ? slots[ 0 ].className : '';
		const base = ( root.dataset.calendly || '' ).replace( /\/+$/, '' );
		const api = root.dataset.slotsApi || '';
		let live = null; // { 'YYYY-MM-DD': [ ISO start, ... ] } from Calendly, once loaded.
		const loaded = new Set(); // months already asked for, 'YYYY-MM'.
		let slotIso = '';
		const dateInput = root.querySelector( '[data-db-date-input]' );
		const timeInput = root.querySelector( '[data-db-time-input]' );
		const summary = root.querySelector( '[data-db-summary]' );
		const submit = root.querySelector( '[data-db-submit]' );
		const nextStep = root.querySelector( '[data-db-next-step]' );
		const prompt = summary?.textContent;
		const defaultSlots = slots;
		const clearStep = () => {
			if ( nextStep ) {
				nextStep.hidden = true;
			}
		};
		root.addEventListener( 'input', clearStep );
		let time = '';
		let lastRequest = '';
		const today = new Date();
		today.setHours( 0, 0, 0, 0 );
		const bookable = ( d ) => {
			if ( d < today ) {
				return false;
			}
			if ( live && loaded.has( iso( d ).slice( 0, 7 ) ) ) {
				return !! live[ iso( d ) ]?.length;
			}
			return d.getDay() !== 0 && d.getDay() !== 6;
		};
		// "2026-12-18T14:30:00-05:00" -> "2:30pm" (Calendly answers in Eastern Time, the card's zone).
		const label = ( s ) => {
			const h = +s.slice( 11, 13 );
			return `${ h % 12 || 12 }:${ s.slice( 14, 16 ) }${ h < 12 ? 'am' : 'pm' }`;
		};
		const pick = ( slot ) => {
			time = slot.dataset.dbSlot;
			slotIso = slot.dataset.dbIso || '';
			updateSlots();
		};
		const drawLiveSlots = () => {
			const list = live[ iso( selected ) ] || [];
			if ( ! list.some( ( s ) => s === slotIso ) ) {
				time = '';
				slotIso = '';
			}
			slotBox.innerHTML = '';
			slots = list.map( ( s ) => {
				const btn = document.createElement( 'button' );
				btn.type = 'button';
				btn.className = pillClass;
				btn.dataset.dbSlot = label( s );
				btn.dataset.dbIso = s;
				btn.textContent = label( s );
				btn.addEventListener( 'click', () => pick( btn ) );
				slotBox.appendChild( btn );
				return btn;
			} );
		};

		let selected = new Date( today );
		while ( ! bookable( selected ) ) {
			selected.setDate( selected.getDate() + 1 );
		}
		let view = new Date( selected.getFullYear(), selected.getMonth(), 1 );

		const longDay = ( d ) => d.toLocaleDateString( 'en-US', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' } );

		const updateSlots = () => {
			if ( live && loaded.has( iso( selected ).slice( 0, 7 ) ) ) {
				if ( ! slotIso || ! live[ iso( selected ) ]?.includes( slotIso ) ) {
					drawLiveSlots();
				}
			} else if ( slots !== defaultSlots ) {
				slots = defaultSlots;
				slotBox.replaceChildren( ...slots );
			}
			clearStep();
			dayLabel.textContent = selected.toLocaleDateString( 'en-US', { weekday: 'long', month: 'long', day: 'numeric' } );
			slots.forEach( ( slot ) => slot.setAttribute( 'aria-pressed', slot.dataset.dbSlot === time ? 'true' : 'false' ) );
			if ( dateInput ) {
				dateInput.value = longDay( selected );
				timeInput.value = time;
			}
			if ( summary && ! time ) {
				summary.textContent = slots.length ? prompt : summary.dataset.empty;
			} else if ( summary ) {
				summary.textContent = `${ longDay( selected ) } at ${ time }`;
			}
			if ( submit ) {
				submit.disabled = ! time;
			}
		};

		slots.forEach( ( slot ) => slot.addEventListener( 'click', () => pick( slot ) ) );

		root.addEventListener( 'submit', ( event ) => {
			if ( ! time ) {
				event.preventDefault();
				return;
			}
			if ( base ) {
				event.preventDefault();
				// A real Calendly slot opens straight on its details step; otherwise the day's times.
				const url = new URL( slotIso ? `${ base }/${ slotIso }` : base );
				url.searchParams.set( 'month', iso( selected ).slice( 0, 7 ) );
				url.searchParams.set( 'date', iso( selected ) );
				// Calendly fills its own form from these, so the visitor types them once
				// (a1 is the event's first question, "Practice/Company Name").
				[ [ 'name', 'name' ], [ 'email', 'email' ], [ 'practice', 'a1' ] ].forEach( ( [ key, param ] ) => {
					const field = root.elements.namedItem( key );
					if ( field && field.value ) {
						url.searchParams.set( param, field.value.trim() );
					}
				} );
				if ( nextStep ) {
					nextStep.hidden = false;
				}
				window.open( url.toString(), '_blank', 'noopener' );
				// Reopening Calendly for the same request must not send another email.
				if ( lastRequest === url.toString() + time ) {
					return;
				}
				lastRequest = url.toString() + time;
				fetch( root.getAttribute( 'action' ), { method: 'POST', body: new FormData( root ), credentials: 'same-origin', keepalive: true } )
					.then( ( response ) => {
						if ( ! response.ok || new URL( response.url ).searchParams.get( 'contact' ) === 'error' ) {
							lastRequest = '';
						}
					} )
					.catch( () => { lastRequest = ''; } );
			}
		} );

		const cell = 'flex h-11 w-11 items-center justify-center rounded-[22px] text-[15px] leading-[1.4] tracking-[-0.15px]';

		const render = () => {
			monthLabel.textContent = view.toLocaleDateString( 'en-US', { month: 'long', year: 'numeric' } );
			prev.disabled = view <= new Date( today.getFullYear(), today.getMonth(), 1 );
			grid.innerHTML = '';
			const head = document.createElement( 'div' );
			head.className = 'flex';
			head.setAttribute( 'role', 'row' );
			[ 'SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT' ].forEach( ( name ) => {
				head.insertAdjacentHTML( 'beforeend', `<span role="columnheader" class="flex flex-1 justify-center"><span class="flex h-6 w-11 items-center justify-center text-[11px] font-medium leading-[1.4] tracking-[-0.11px] text-[rgba(82,82,82,0.8)]">${ name }</span></span>` );
			} );
			grid.appendChild( head );

			const first = view.getDay();
			const days = new Date( view.getFullYear(), view.getMonth() + 1, 0 ).getDate();
			let row;
			// Always six weeks, as Calendly draws it, so the card keeps one height.
			for ( let i = 0; i < 42; i++ ) {
				if ( i % 7 === 0 ) {
					row = document.createElement( 'div' );
					row.className = 'flex';
					row.setAttribute( 'role', 'row' );
					grid.appendChild( row );
				}
				const col = document.createElement( 'span' );
				col.className = 'flex flex-1 justify-center';
				col.setAttribute( 'role', 'gridcell' );
				const n = i - first + 1;
				if ( n >= 1 && n <= days ) {
					const date = new Date( view.getFullYear(), view.getMonth(), n );
					if ( bookable( date ) ) {
						const btn = document.createElement( 'button' );
						btn.type = 'button';
						const on = iso( date ) === iso( selected );
						btn.className = `${ cell } font-bold ${ on ? 'bg-primary-500 text-white' : 'text-primary-500 hover:bg-[rgba(0,161,213,0.08)]' }`;
						btn.textContent = n;
						btn.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
						btn.setAttribute( 'aria-label', date.toLocaleDateString( 'en-US', { weekday: 'long', month: 'long', day: 'numeric' } ) );
						btn.addEventListener( 'click', () => {
							time = '';
							slotIso = '';
							selected = date;
							render();
							updateSlots();
						} );
						col.appendChild( btn );
					} else {
						col.innerHTML = `<span class="${ cell } font-light text-[rgba(102,107,115,0.45)]">${ n }</span>`;
					}
				} else {
					col.innerHTML = `<span class="${ cell }"></span>`;
				}
				row.appendChild( col );
			}
		};

		// Asks the theme for Calendly's open times in the shown month (once per month).
		const loadMonth = () => {
			const month = iso( view ).slice( 0, 7 );
			if ( ! base || ! api || loaded.has( month ) ) {
				return;
			}
			const first = view < today ? today : view;
			const last = new Date( view.getFullYear(), view.getMonth() + 1, 0 );
			const q = new URLSearchParams( { url: base, start: iso( first ), end: iso( last ) } );
			fetch( `${ api }${ api.includes( '?' ) ? '&' : '?' }${ q }` )
				.then( ( r ) => ( r.ok ? r.json() : Promise.reject() ) )
				.then( ( data ) => {
					live = Object.assign( live || {}, data.days || {} );
					loaded.add( month );
					slotBox.classList.add( 'max-h-[284px]', 'overflow-y-auto', 'pr-1' );
					// Move the chosen day onto the first day Calendly has open, if it is not.
					if ( month !== iso( view ).slice( 0, 7 ) ) {
						if ( month === iso( selected ).slice( 0, 7 ) ) {
							updateSlots();
						}
						return;
					}
					if ( month === iso( selected ).slice( 0, 7 ) && ! bookable( selected ) ) {
						const open = Object.keys( live ).filter( ( d ) => d.startsWith( month ) && live[ d ]?.length ).sort()[ 0 ];
						if ( open ) {
							const [ y, m, dd ] = open.split( '-' ).map( Number );
							selected = new Date( y, m - 1, dd );
						}
					}
					render();
					updateSlots();
				} )
				.catch( () => {} );
		};

		prev.addEventListener( 'click', () => {
			view = new Date( view.getFullYear(), view.getMonth() - 1, 1 );
			render();
			loadMonth();
		} );
		next.addEventListener( 'click', () => {
			view = new Date( view.getFullYear(), view.getMonth() + 1, 1 );
			render();
			loadMonth();
		} );

		render();
		updateSlots();
		loadMonth();
	} );
}
initDemoBooking();
})(),function(){const e=Array.from(document.querySelectorAll("[data-route-draw]"));if(!e.length)return;const t=!window.matchMedia("(prefers-reduced-motion: reduce)").matches,r=e.map(ee),a=t?e.map(Q):e.map(()=>null);let o=!1;const n=()=>{o=!1,a.forEach(e=>e&&e.update())},s=()=>{e.forEach((e,t)=>{e.style.transition="none",r[t].tighten(),a[t]&&a[t].layout()||r[t].clear()}),n(),document.body.offsetHeight,e.forEach(e=>{e.style.transition=""})};s(),window.addEventListener("resize",s),window.addEventListener("load",s),document.fonts&&document.fonts.ready.then(s),t&&window.addEventListener("scroll",()=>{o||(o=!0,window.requestAnimationFrame(n))},{passive:!0})}(),function(){const e=Array.from(document.querySelectorAll("[data-reveal-group]"));if(!e.length)return;const t=()=>e.flatMap(e=>Array.from(e.children));"IntersectionObserver"in window?(d=new window.IntersectionObserver(e=>{try{const t=new Map;e.forEach(e=>{const r=e.target;if(!e.isIntersecting)return void(e.boundingClientRect.bottom<0&&(d.unobserve(r),m(r)));d.unobserve(r);const a=r.parentElement;t.has(a)||t.set(a,[]),t.get(a).push(r)}),t.forEach((e,t)=>function(e,t){const r=s[e.getAttribute("data-reveal-group")]||s.card,a=Array.from(e.children),o=window.performance.now(),n=u(e);t.sort((e,t)=>a.indexOf(e)-a.indexOf(t));const c=n&&!i.matches?Math.max(0,(l.get(n)||0)+380-o):0,d=parseInt(e.getAttribute("data-reveal-stagger"),10)||r.stagger,h=t.length>1?Math.min(d,960/(t.length-1)):0;t.forEach((e,t)=>{const a=i.matches?0:Math.round(c+t*h);l.set(e,o+a),e.style.setProperty("--r-delay",a+"ms"),e.classList.add("is-revealed"),function(e,t,r){window.setTimeout(()=>{e.classList.add("reveal-done"),e.style.removeProperty("--r-delay")},t+r+80)}(e,a,r.duration)}),t.forEach(g)}(t,e))}catch(e){t().forEach(m)}},{rootMargin:"0px 0px -8% 0px",threshold:0}),e.forEach(e=>{const t=u(e);t?(c.has(t)||c.set(t,[]),c.get(t).push(e)):h(e)})):t().forEach(m)}(),document.querySelectorAll(f).forEach(p),document.querySelectorAll('[data-reveal-group][data-reveal-outline="face"] > *').forEach(e=>{const t=e.querySelector("[data-outline-face]");t&&(e.classList.add("card-outline-host"),p(t))}),document.querySelectorAll("[data-service-hub]").forEach(e=>{const t=e.querySelector("[data-sh-canvas]"),r=t?function(e){const t={masks:new Map,gradients:new Map},r=e.querySelector(".sh-lines");if(!r)return t;const a=w++,o=r.viewBox.baseVal,n=document.createElementNS(y,"defs");return r.insertBefore(n,r.firstChild),r.querySelectorAll("[data-sh-line]").forEach(e=>{const r=e.dataset.shLine,s=document.createElementNS(y,"mask");s.setAttribute("id",`sh-mask-${a}-${r}`),s.setAttribute("maskUnits","userSpaceOnUse"),s.setAttribute("x",o.x-20),s.setAttribute("y",o.y-20),s.setAttribute("width",o.width+40),s.setAttribute("height",o.height+40);const i=document.createElementNS(y,"line");i.setAttribute("class","sh-line-mask"),s.appendChild(i),n.appendChild(s),e.setAttribute("mask",`url(#sh-mask-${a}-${r})`),t.masks.set(r,i);const l=document.createElementNS(y,"linearGradient");l.setAttribute("id",`sh-grad-${a}-${r}`),l.setAttribute("gradientUnits","userSpaceOnUse"),v.forEach(([e,t])=>{const r=document.createElementNS(y,"stop");r.setAttribute("offset",e),r.setAttribute("stop-color","#8fe3ff"),r.setAttribute("stop-opacity",t),l.appendChild(r)}),n.appendChild(l),e.style.setProperty("--sh-stroke",`url(#sh-grad-${a}-${r})`),t.gradients.set(r,l)}),t}(t):{masks:new Map,gradients:new Map},a=()=>function(e,t){const r=e.querySelector("[data-sh-canvas]"),a=e.querySelector("[data-sh-hub]"),o=parseFloat(e.dataset.designWidth)||806;if(!r||!a)return;const n=r.querySelectorAll("[data-sh-line]");if(!n.length||"none"===window.getComputedStyle(n[0].ownerSVGElement).display)return void r.querySelectorAll("[data-sh-node]").forEach((e,t)=>{e.style.setProperty("--sh-order",t)});const s=r.getBoundingClientRect(),i=s.width/o,l=a.getBoundingClientRect(),c=(l.left+l.width/2-s.left)/i,d=(l.top+l.height/2-s.top)/i,u=a.offsetWidth/2/i,h=[];n.forEach(e=>{const a=r.querySelector(`[data-sh-node="${e.dataset.shLine}"]`);if(!a)return;const o=a.getBoundingClientRect(),n=(o.left-s.left)/i,l=(o.right-s.left)/i,g=(o.top-s.top)/i,m=(o.bottom-s.top)/i,f=(n+l)/2,p=(g+m)/2,y=Math.abs(p-d)<8?p:d,v=f-c,w=p-y;let b=0;[[v,c,n,l],[w,y,g,m]].forEach(([e,t,r,a])=>{if(Math.abs(e)<1e-6)return;const o=Math.min((r-t)/e,(a-t)/e);b=Math.max(b,o)});const E=c+v*b,L=y+w*b;e.setAttribute("x1",c.toFixed(2)),e.setAttribute("y1",y.toFixed(2)),e.setAttribute("x2",E.toFixed(2)),e.setAttribute("y2",L.toFixed(2));const A=t.masks.get(e.dataset.shLine);A&&(A.setAttribute("x1",c.toFixed(2)),A.setAttribute("y1",y.toFixed(2)),A.setAttribute("x2",E.toFixed(2)),A.setAttribute("y2",L.toFixed(2)),A.style.setProperty("--len",Math.ceil(A.getTotalLength())+2));const S=t.gradients.get(e.dataset.shLine);if(S){const e=Math.hypot(E-c,L-y)||1;S.setAttribute("x1",(c+(E-c)/e*u).toFixed(2)),S.setAttribute("y1",(y+(L-y)/e*u).toFixed(2)),S.setAttribute("x2",E.toFixed(2)),S.setAttribute("y2",L.toFixed(2))}const q=(180*Math.atan2(f-c,-(p-d))/Math.PI+360)%360;h.push({line:e,node:a,mask:A,turn:(q-300+360)%360})}),h.sort((e,t)=>e.turn-t.turn).forEach(({line:e,node:t,mask:r},a)=>{[e,t,r].forEach(e=>{e&&e.style.setProperty("--sh-order",a)})})}(e,r);a(),"ResizeObserver"in window&&new window.ResizeObserver(a).observe(e),document.fonts&&document.fonts.ready&&document.fonts.ready.then(a);try{!function(e){if(!window.matchMedia("(hover: hover)").matches)return;const t=e.querySelector("[data-sh-canvas]");t&&t.querySelectorAll("[data-sh-node]").forEach(r=>{const a=t.querySelector(`[data-sh-line="${r.dataset.shNode}"]`);r.addEventListener("pointerenter",()=>{e.classList.contains("is-sh-ready")&&(t.classList.add("has-active"),r.classList.add("is-active"),a&&a.classList.add("is-lit"))}),r.addEventListener("pointerleave",()=>{t.classList.remove("has-active"),r.classList.remove("is-active"),a&&a.classList.remove("is-lit")})})}(e),function(e,t,r){let a=!1,o=!1,n=!1;const s=()=>e.classList.toggle("is-sh-live",a&&o&&n),i=n=>{if(a)return;if(a=!0,e.classList.add("is-sh-in"),n)return e.classList.add("is-sh-instant","is-sh-ready"),o=!0,window.setTimeout(()=>e.classList.remove("is-sh-instant"),100),s(),void r();const i=900+120*(Math.max(t,1)-1)+650+350+150;window.setTimeout(()=>{e.classList.add("is-sh-ready"),o=!0,s(),r()},i)};if(!("IntersectionObserver"in window))return i(!0),n=!0,void s();e.getBoundingClientRect().bottom<0&&i(!0),new window.IntersectionObserver(e=>{e.forEach(e=>{n=e.intersectionRatio>.05,!a&&e.intersectionRatio>=.35&&i(!1),s()})},{threshold:[0,.05,.35]}).observe(e)}(e,e.querySelectorAll("[data-sh-node]").length,a)}catch(t){e.classList.add("is-sh-in","is-sh-ready")}}),document.querySelectorAll("[data-video-hub]").forEach(S),document.querySelectorAll("[data-video-inline]").forEach(x),document.querySelectorAll("[data-video-showcase]").forEach(e=>{e.querySelectorAll("[data-video-stage]").forEach(x),e.querySelectorAll("[data-video-modal]").forEach(F)}),document.querySelectorAll(".agency-card").forEach(e=>{const t=e.querySelector(".agency-card__action");t&&e.addEventListener("click",e=>{e.target.closest("a")||e.metaKey||e.ctrlKey||e.shiftKey||e.altKey||0!==e.button||t.click()})}),function(){const e=document.querySelector(".home-v2");if(!e)return;document.documentElement.classList.add("home-v2-js");const t=document.querySelector(".home-v2-footer"),r=r=>[e,t].filter(Boolean).flatMap(e=>[...e.querySelectorAll(r)]),a=window.matchMedia("(prefers-reduced-motion: reduce)"),o=window.matchMedia("(min-width: 1101px)"),n=(e,t,r)=>Math.min(Math.max(e,t),r),s=e.querySelector(".hero-video"),i=()=>{if(s){if(a.matches)return s.pause(),void(s.hidden=!0);s.hidden=!1,s.play().catch(()=>{})}};a.addEventListener("change",i),i(),e.querySelectorAll("[data-scroll-heading]").forEach(e=>{let t=0;[...e.childNodes].forEach(e=>{if(e.nodeType!==Node.TEXT_NODE)return;const r=document.createDocumentFragment();e.textContent.split(/(\s+)/).forEach(e=>{if(!e)return;if(/^\s+$/.test(e))return void r.append(document.createTextNode(e));const a=document.createElement("span");a.className="heading-word",a.style.setProperty("--word-delay",90*t+"ms"),a.textContent=e,r.append(a),t+=1}),e.replaceWith(r)})}),r("[data-fade-delay]").forEach(e=>{const t=e.dataset.fadeDelay;t&&e.style.setProperty("--fade-delay",/^\d+$/.test(t)?`${t}ms`:t)}),r("[data-fade-stagger], .fade-stagger").forEach(e=>{const t=Number(e.dataset.staggerStep)||120;[...e.children].forEach((e,r)=>{e.style.setProperty("--delay",r*t+"ms"),e.style.setProperty("--fade-delay",r*t+"ms")})});const l="[data-scroll-heading], [data-stagger-list], [data-fade-up], .fade-up, [data-fade-stagger], .fade-stagger";if("IntersectionObserver"in window){const e=new IntersectionObserver(t=>{t.forEach(t=>{t.isIntersecting&&(t.target.classList.add("is-visible"),t.target.matches("[data-scroll-heading]")&&t.target.classList.add("is-sharp"),e.unobserve(t.target))})},{rootMargin:"0px 0px -10% 0px",threshold:.1});r(l).forEach(t=>e.observe(t))}else r(l).forEach(e=>e.classList.add("is-visible","is-sharp"));e.querySelectorAll("[data-stagger-list] > *").forEach((e,t)=>e.style.setProperty("--delay",220*t+"ms"));const c=e=>{const t=Number(e.dataset.countUp);if(!Number.isFinite(t)||"true"===e.dataset.counted)return;if(e.dataset.counted="true",a.matches)return void(e.textContent=String(t));const r=performance.now();e.textContent="0";const o=a=>{const s=n((a-r)/1500,0,1),i=1-Math.pow(1-s,3);e.textContent=String(Math.round(t*i)),s<1&&window.requestAnimationFrame(o)};window.requestAnimationFrame(o)},d=[...e.querySelectorAll(".stat")];if("IntersectionObserver"in window){const e=new IntersectionObserver(t=>{t.forEach(t=>{t.isIntersecting&&(t.target.querySelectorAll("[data-count-up]").forEach(c),e.unobserve(t.target))})},{rootMargin:"0px 0px -8% 0px",threshold:.2});d.forEach(t=>e.observe(t))}else d.forEach(e=>e.querySelectorAll("[data-count-up]").forEach(c));const u=e.querySelector("[data-horizontal-story]"),h=u?.querySelector("[data-horizontal-track]"),g=u?.querySelector(".solution-viewport"),m=u?.querySelector("[data-horizontal-progress]");let f=!1;const p=()=>{if(f=!1,!u||!h||!g)return;if(!o.matches||a.matches)return h.style.transform="",void(m&&(m.style.width=""));const e=u.getBoundingClientRect(),t=m?.getBoundingClientRect(),r=!t||t.top<window.innerHeight&&t.bottom>0,s=Math.max(1,u.offsetHeight-window.innerHeight),i=r?n(-e.top/s,0,1):0,l=Math.max(0,h.scrollWidth-g.clientWidth+24);h.style.transform=`translate3d(${-l*i}px, 0, 0)`,m&&(m.style.width=100*i+"%")},y=()=>{f||(f=!0,window.requestAnimationFrame(p))};window.addEventListener("scroll",y,{passive:!0}),window.addEventListener("resize",y),o.addEventListener("change",y),a.addEventListener("change",y),y();const v=e.querySelector("#resources"),w=()=>{if(!v)return;if(!o.matches||a.matches)return void v.style.removeProperty("--resources-sticky-top");const e=Math.min(0,window.innerHeight-v.offsetHeight);v.style.setProperty("--resources-sticky-top",`${e}px`)};v&&(new ResizeObserver(w).observe(v),window.addEventListener("resize",w),o.addEventListener("change",w),a.addEventListener("change",w),w());class b{constructor(e){this.root=e,this.track=e.querySelector("[data-v2-carousel-track]"),this.window=e.querySelector(".carousel-window"),this.prev=e.querySelector("[data-v2-carousel-prev]"),this.next=e.querySelector("[data-v2-carousel-next]"),this.dots=e.querySelector("[data-v2-carousel-dots]"),this.loop="true"===e.dataset.loop,this.index=0,this.dragStart=null,this.resizeObserver=new ResizeObserver(()=>this.refresh(!1)),this.prev?.addEventListener("click",()=>this.go(this.index-1)),this.next?.addEventListener("click",()=>this.go(this.index+1)),e.addEventListener("keydown",e=>{"ArrowLeft"===e.key&&this.go(this.index-1),"ArrowRight"===e.key&&this.go(this.index+1)}),this.window?.addEventListener("pointerdown",e=>{this.dragStart=e.clientX}),this.window?.addEventListener("pointerup",e=>{if(null===this.dragStart)return;const t=e.clientX-this.dragStart;this.dragStart=null,Math.abs(t)>45&&this.go(this.index+(t<0?1:-1))}),this.window?.addEventListener("pointercancel",()=>{this.dragStart=null}),this.root.addEventListener("carousel:refresh",()=>this.refresh(!0)),this.resizeObserver.observe(e),this.refresh(!0)}get slides(){return[...this.root.querySelectorAll("[data-v2-carousel-slide]")].filter(e=>!e.hidden)}get maxIndex(){const e=this.slides;if(!e.length||!this.window)return 0;if(this.root.classList.contains("testimonial-carousel"))return e.length-1;const t=e[0].getBoundingClientRect().width||1,r=Math.max(1,Math.floor((this.window.clientWidth+1)/t));return Math.max(0,e.length-r)}refresh(e=!1){e&&this.buildDots(),this.index=n(this.index,0,this.maxIndex),this.render()}buildDots(){if(!this.dots)return;this.dots.replaceChildren();const e=this.maxIndex+1;for(let t=0;t<e;t+=1){const e=document.createElement("button");e.type="button",e.setAttribute("aria-label",`Go to item ${t+1}`),e.addEventListener("click",()=>this.go(t)),this.dots.append(e)}}go(e){const t=this.maxIndex;this.loop?this.index=e<0?t:e>t?0:e:this.index=n(e,0,t),this.render()}render(){const e=this.slides;if(!this.track||!e.length)return;const t=e[this.index]||e[0];this.track.style.transform=`translate3d(${-t.offsetLeft}px, 0, 0)`,this.prev?.toggleAttribute("disabled",!this.loop&&0===this.index),this.next?.toggleAttribute("disabled",!this.loop&&this.index===this.maxIndex),[...this.dots?.children||[]].forEach((e,t)=>e.setAttribute("aria-current",String(t===this.index))),e.forEach((e,t)=>e.setAttribute("aria-hidden",String(t<this.index||t>this.index+2)))}}const E=[...e.querySelectorAll("[data-v2-carousel]")].map(e=>new b(e));e.querySelectorAll("[data-tabs]").forEach(e=>{const t=[...e.querySelectorAll("[data-tab]")],r=e.querySelector("[data-v2-carousel]"),a=a=>{const o=a.dataset.tab;t.forEach(e=>e.setAttribute("aria-selected",String(e===a))),e.querySelectorAll("[data-category]").forEach(e=>{e.hidden="all"!==o&&e.dataset.category!==o}),r?.dispatchEvent(new CustomEvent("carousel:refresh"))};t.forEach((e,r)=>{e.addEventListener("click",()=>a(e)),e.addEventListener("keydown",e=>{if(!["ArrowLeft","ArrowRight","Home","End"].includes(e.key))return;e.preventDefault();let o=r;"ArrowRight"===e.key&&(o=(r+1)%t.length),"ArrowLeft"===e.key&&(o=(r-1+t.length)%t.length),"Home"===e.key&&(o=0),"End"===e.key&&(o=t.length-1),t[o].focus(),a(t[o])})})}),e.querySelectorAll("[data-v2-accordion] button[aria-controls]").forEach(e=>{const t=document.getElementById(e.getAttribute("aria-controls"));t?.removeAttribute("hidden"),t?.setAttribute("aria-hidden",String("true"!==e.getAttribute("aria-expanded"))),e.addEventListener("click",()=>{const t=e.closest(".accordion-item"),r=document.getElementById(e.getAttribute("aria-controls")),a="true"===e.getAttribute("aria-expanded");e.setAttribute("aria-expanded",String(!a)),r?.setAttribute("aria-hidden",String(a)),t?.classList.toggle("is-open",!a)})});const L=document.querySelector("[data-contact-menu]"),A=L?.querySelector(".contact-toggle"),S=e.querySelector("#about");let q=!1;const x=()=>{L?.classList.remove("is-open"),A?.setAttribute("aria-expanded","false"),A?.setAttribute("aria-label","Open contact menu")},k=()=>{if(q=!1,!L||!S)return;const e=S.getBoundingClientRect().top+window.scrollY,t=window.scrollY>=e-4;L.hidden=!t,L.classList.toggle("is-visible",t),t||x()};window.addEventListener("scroll",()=>{q||(q=!0,window.requestAnimationFrame(k))},{passive:!0}),A?.addEventListener("click",()=>{const e=L.classList.toggle("is-open");A.setAttribute("aria-expanded",String(e)),A.setAttribute("aria-label",e?"Close contact menu":"Open contact menu")}),document.addEventListener("click",e=>{L?.classList.contains("is-open")&&!L.contains(e.target)&&x()}),document.addEventListener("keydown",e=>{"Escape"===e.key&&x()}),k(),document.addEventListener("click",e=>{const r=e.target.closest?.('a[href="#colophon"]'),o=document.getElementById("colophon");r&&t&&o&&null===o.offsetParent&&(e.preventDefault(),t.scrollIntoView({behavior:a.matches?"auto":"smooth"}))}),t?.querySelector("[data-newsletter]")?.addEventListener("submit",e=>{e.preventDefault();const t=e.currentTarget,r=t.querySelector('input[type="email"]'),a=t.querySelector(".form-status");if(!r.checkValidity())return a.textContent="Please enter a valid email address.",void r.focus();a.textContent="Subscription will be connected in WordPress."}),window.addEventListener("load",()=>{E.forEach(e=>e.refresh(!0)),y()})}(),function(){const e=[...document.querySelectorAll("[data-hf-reveal]")];e.length&&!P()&&(document.documentElement.classList.add("hf-motion"),B(e,e=>e.classList.add("is-revealed"),.15))}(),function(){const e=[...document.querySelectorAll("[data-hf-count]")];e.length&&!P()&&(e.forEach(e=>{e.textContent="0"}),B(e,e=>{const t=parseFloat(e.dataset.hfCount)||0,r=performance.now(),a=o=>{const n=Math.min(1,(o-r)/1600),s=1-Math.pow(1-n,3);e.textContent=String(Math.round(t*s)),n<1&&requestAnimationFrame(a)};requestAnimationFrame(a)},.6))}(),document.querySelectorAll("[data-hf-video]").forEach(e=>{const t=()=>{P()?e.pause():e.play().catch(()=>{})};t(),window.matchMedia("(prefers-reduced-motion: reduce)").addEventListener?.("change",t)}),document.querySelectorAll("[data-hf-frames]").forEach($),document.querySelectorAll("[data-hf-expanding]").forEach(R),document.querySelectorAll("[data-hf-spotlight]").forEach(N),document.querySelectorAll("[data-hf-panels]").forEach(O),document.querySelectorAll("[data-hf-faq]").forEach(_)})})();