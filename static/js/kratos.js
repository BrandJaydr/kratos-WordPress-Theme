/**
 * Kratos front-end behaviour, in plain JavaScript (no jQuery, layer.js or
 * Bootstrap JS).
 *
 * Settings come from the localized `xb` object (inc/assets.php).
 * window.kratosReload() re-runs the per-page parts after a PJAX navigation.
 */
( function() {
	'use strict';

	var xb = window.xb || {};
	var doc = document;

	function $( sel, ctx ) {
		return ( ctx || doc ).querySelector( sel );
	}
	function $$( sel, ctx ) {
		return Array.prototype.slice.call( ( ctx || doc ).querySelectorAll( sel ) );
	}
	function on( target, type, selector, handler ) {
		target.addEventListener( type, function( e ) {
			var match = e.target && e.target.closest ? e.target.closest( selector ) : null;
			if ( match && ( target === doc || target.contains( match ) ) ) {
				handler.call( match, e, match );
			}
		} );
	}
	function el( tag, attrs, children ) {
		var node = doc.createElement( tag );
		Object.keys( attrs || {} ).forEach( function( key ) {
			if ( key === 'text' ) {
				node.textContent = attrs[key];
			} else {
				node.setAttribute( key, attrs[key] );
			}
		} );
		( children || [] ).forEach( function( child ) {
			node.appendChild( child );
		} );
		return node;
	}
	function post( url, body ) {
		return fetch( url, {
			method: 'POST',
			credentials: 'same-origin',
			headers: { 'X-Requested-With': 'XMLHttpRequest' },
			body: body,
		} ).then( function( res ) {
			return res.text().then( function( text ) {
				if ( ! res.ok ) {
					throw new Error( text || res.statusText );
				}
				return text;
			} );
		} );
	}

	/* Toast messages (replaces layer.msg) */
	var toastTimer;
	function toast( message ) {
		var box = $( '#kratos-toast' );
		if ( ! box ) {
			box = el( 'div', { id: 'kratos-toast', class: 'kratos-toast', role: 'status', 'aria-live': 'polite' } );
			doc.body.appendChild( box );
		}
		box.textContent = message;
		box.classList.add( 'is-visible' );
		clearTimeout( toastTimer );
		toastTimer = setTimeout( function() {
			box.classList.remove( 'is-visible' );
		}, 2500 );
	}
	window.kratosToast = toast;

	/* Dialog (replaces layer.open), using the native <dialog> element */
	function openDialog( title, body, className ) {
		var dialog = el( 'dialog', { class: 'kratos-dialog ' + ( className || '' ) } );
		var close = el( 'button', { type: 'button', class: 'kratos-dialog__close', 'aria-label': 'Close', text: '\u00d7' } );
		dialog.appendChild( el( 'div', { class: 'kratos-dialog__head' }, [ el( 'strong', { text: title } ), close ] ) );
		dialog.appendChild( body );
		close.addEventListener( 'click', function() {
			dialog.close();
		} );
		dialog.addEventListener( 'click', function( e ) {
			if ( e.target === dialog ) {
				dialog.close();
			}
		} );
		dialog.addEventListener( 'close', function() {
			dialog.remove();
		} );
		doc.body.appendChild( dialog );
		if ( typeof dialog.showModal === 'function' ) {
			dialog.showModal();
		} else {
			dialog.setAttribute( 'open', '' );
		}
		return dialog;
	}

	/* Like, share, donate */
	function initPostActions() {
		on( doc, 'click', '.Love', function( e, btn ) {
			e.preventDefault();
			if ( btn.classList.contains( 'done' ) ) {
				toast( 'You have already liked this' );
				return;
			}
			btn.classList.add( 'done' );
			toast( 'Thank you for your support' );
			var body = new URLSearchParams();
			body.append( 'action', 'love' );
			body.append( 'um_id', btn.getAttribute( 'data-id' ) );
			body.append( 'um_action', btn.getAttribute( 'data-action' ) );
			body.append( 'love', xb.love || '' );
			post( xb.ajax_url, body ).then( function( count ) {
				var holder = $( '.count', btn );
				if ( holder ) {
					holder.textContent = count;
				}
			} ).catch( function() {} );
		} );

		on( doc, 'click', '.Share', function( e ) {
			e.preventDefault();
			var wrap = $( '.share-wrap' );
			if ( wrap ) {
				var open = ! wrap.classList.contains( 'is-open' );
				wrap.classList.toggle( 'is-open', open );
				wrap.style.display = open ? 'block' : 'none';
			}
		} );

		on( doc, 'click', '.Donate', function( e ) {
			e.preventDefault();
			var codes = [];
			if ( xb.alipay ) {
				codes.push( { src: xb.alipay, icon: xb.thome + '/static/images/alipay.png', label: 'Alipay' } );
			}
			if ( xb.wechat ) {
				codes.push( { src: xb.wechat, icon: xb.thome + '/static/images/wechat.png', label: 'WeChat Pay' } );
			}
			if ( ! codes.length ) {
				return;
			}
			var qr = el( 'img', { class: 'pay-img', src: codes[0].src, alt: codes[0].label } );
			var choices = el( 'div', { class: 'choose-pay text-center' } );
			codes.forEach( function( code, i ) {
				var btn = el( 'button', { type: 'button', class: 'pay-button' + ( i === 0 ? ' is-active' : '' ), 'aria-label': code.label }, [
					el( 'img', { src: code.icon, alt: '' } ),
				] );
				btn.addEventListener( 'click', function() {
					qr.src = code.src;
					qr.alt = code.label;
					$$( '.pay-button', choices ).forEach( function( b ) {
						b.classList.toggle( 'is-active', b === btn );
					} );
				} );
				choices.appendChild( btn );
			} );
			var body = el( 'div', { class: 'donate-box' }, [
				el( 'div', { class: 'meta-pay text-center' }, [ el( 'strong', { text: 'Scan to pay' } ) ] ),
				el( 'div', { class: 'qr-pay text-center' }, [ qr ] ),
				codes.length > 1 ? choices : el( 'div' ),
			] );
			openDialog( 'Donate to the author', body, 'kratos-dialog--donate' );
		} );

		var wechatImg = $( '#wechat-img' );
		var wechatPic = $( '#wechat-pic' );
		if ( wechatImg && wechatPic ) {
			wechatImg.addEventListener( 'mouseenter', function() {
				wechatPic.style.display = 'block';
			} );
			wechatImg.addEventListener( 'mouseleave', function() {
				wechatPic.style.display = 'none';
			} );
		}
	}

	/* Image lightbox for post content (replaces layer.photos) */
	var photoSelector = '.kratos-post-content p img, .kratos-status-post p img';
	function initLightbox() {
		on( doc, 'click', photoSelector, function( e, img ) {
			if ( img.closest( 'a' ) ) {
				return; // Linked images keep their link.
			}
			e.preventDefault();
			var group = $$( photoSelector ).filter( function( i ) {
				return ! i.closest( 'a' );
			} );
			var index = group.indexOf( img );
			var big = el( 'img', { class: 'kratos-lightbox__img', alt: '' } );
			function show( i ) {
				index = ( i + group.length ) % group.length;
				big.src = group[index].getAttribute( 'data-src' ) || group[index].currentSrc || group[index].src;
				big.alt = group[index].alt || '';
			}
			var body = el( 'div', { class: 'kratos-lightbox__body' }, [ big ] );
			if ( group.length > 1 ) {
				var prev = el( 'button', { type: 'button', class: 'kratos-lightbox__nav is-prev', 'aria-label': 'Previous image', text: '\u2039' } );
				var next = el( 'button', { type: 'button', class: 'kratos-lightbox__nav is-next', 'aria-label': 'Next image', text: '\u203a' } );
				prev.addEventListener( 'click', function() {
					show( index - 1 );
				} );
				next.addEventListener( 'click', function() {
					show( index + 1 );
				} );
				body.appendChild( prev );
				body.appendChild( next );
			}
			var dialog = openDialog( img.alt || '', body, 'kratos-dialog--lightbox' );
			dialog.addEventListener( 'keydown', function( ev ) {
				if ( ev.key === 'ArrowLeft' ) {
					show( index - 1 );
				}
				if ( ev.key === 'ArrowRight' ) {
					show( index + 1 );
				}
			} );
			show( index );
		} );
	}

	/* Navigation: off-canvas menu, submenus, search, back to top */
	function initOffcanvas() {
		var wrapper = $( '#kratos-wrapper' );
		var sider = $( '#sider-bar' );
		var menuWrap = $( '#kratos-menu-wrap' );
		if ( ! wrapper || ! sider || ! menuWrap || $( '#offcanvas-menu' ) ) {
			return;
		}
		var clone = menuWrap.cloneNode( true );
		clone.id = 'offcanvas-menu';
		clone.className = '';
		var list = $( 'ul', clone );
		if ( list ) {
			list.className = 'ul-me';
			list.removeAttribute( 'id' );
		}
		sider.insertBefore( clone, sider.firstChild );

		var toggles = $$( '.nav-toggle' );
		function isOpen() {
			return toggles.some( function( t ) {
				return t.classList.contains( 'toon' );
			} );
		}
		function close() {
			toggles.forEach( function( t ) {
				t.classList.remove( 'toon' ); t.setAttribute( 'aria-expanded', 'false' );
			} );
			clone.style.left = '-240px';
			wrapper.style.left = '0px';
			wrapper.style.position = 'relative';
			sider.style.visibility = 'hidden';
		}
		function open() {
			toggles.forEach( function( t ) {
				t.classList.add( 'toon' ); t.setAttribute( 'aria-expanded', 'true' );
			} );
			clone.style.left = '0px';
			wrapper.style.left = '240px';
			sider.style.visibility = 'visible';
		}
		on( doc, 'click', '.js-kratos-nav-toggle', function( e ) {
			e.preventDefault();
			if ( isOpen() ) {
				close();
			} else {
				open();
			}
		} );
		on( clone, 'click', 'a', close );
		doc.addEventListener( 'click', function( e ) {
			if ( isOpen() && ! e.target.closest( '#sider-bar, .js-kratos-nav-toggle' ) ) {
				close();
			}
		} );
		doc.addEventListener( 'keydown', function( e ) {
			if ( e.key === 'Escape' && isOpen() ) {
				close();
			}
		} );
		function size() {
			clone.style.height = window.innerHeight + 'px';
			if ( window.innerWidth > 769 && isOpen() ) {
				close();
			}
		}
		window.addEventListener( 'resize', size );
		size();
		close();
	}

	function initSubmenus() {
		$$( '#kratos-header-section:not(.color-banner) ul > li' ).forEach( function( li ) {
			var sub = $( ':scope > ul', li );
			if ( ! sub ) {
				return;
			}
			li.addEventListener( 'mouseenter', function() {
				sub.style.display = 'block';
			} );
			li.addEventListener( 'mouseleave', function() {
				sub.style.display = '';
			} );
		} );
	}

	function initSearch() {
		var form = $( '#searchform' );
		var box = $( '.search-box' );
		if ( ! form || ! box ) {
			return;
		}
		var input = $( 'input', form );
		form.style.transition = 'width .2s ease';
		function setOpen( open ) {
			form.style.width = open ? '200px' : '0';
			if ( input ) {
				input.style.display = open ? 'block' : 'none';
				if ( open ) {
					input.focus();
				}
			}
		}
		box.addEventListener( 'click', function( e ) {
			e.stopPropagation();
			setOpen( true );
		} );
		form.addEventListener( 'click', function( e ) {
			e.stopPropagation();
		} );
		doc.addEventListener( 'click', function() {
			setOpen( false );
		} );
		window.kratosCloseSearch = function() {
			setOpen( false );
		};
	}

	function initGoTop() {
		var btn = $( '.gotop-box' );
		if ( ! btn ) {
			return;
		}
		btn.addEventListener( 'click', function( e ) {
			e.preventDefault();
			window.scrollTo( { top: 0, behavior: 'smooth' } );
		} );
		var ticking = false;
		window.addEventListener( 'scroll', function() {
			if ( ticking ) {
				return;
			}
			ticking = true;
			window.requestAnimationFrame( function() {
				btn.classList.toggle( 'active', window.pageYOffset > 200 );
				ticking = false;
			} );
		}, { passive: true } );
	}

	/* Sticky sidebar (replaces Bootstrap affix). Only when it fits on screen. */
	function initStickySidebar() {
		var aside = $( '#kratos-widget-area' );
		if ( ! aside || ! xb.site_sh ) {
			return;
		}
		var top = parseInt( xb.site_sh, 10 ) || 0;
		function update() {
			var fits = aside.offsetHeight + top < window.innerHeight && window.innerWidth >= 992;
			aside.classList.toggle( 'is-sticky', fits );
			aside.style.top = fits ? top + 'px' : '';
		}
		window.addEventListener( 'resize', update );
		window.addEventListener( 'load', update );
		update();
	}

	/* Content widgets: [collapse] shortcode, tabbed posts widget */
	function initContentWidgets() {
		on( doc, 'click', '.xHeading', function( e, heading ) {
			e.preventDefault();
			var box = heading.closest( '.xControl' );
			var content = box && $( '.xContent', box );
			if ( ! box || ! content ) {
				return;
			}
			var opening = ! box.classList.contains( 'active' );
			box.classList.toggle( 'active', opening );
			content.style.display = opening ? 'block' : 'none';
		} );

		on( doc, 'click', '[data-toggle="tab"]', function( e, tab ) {
			e.preventDefault();
			var target = tab.getAttribute( 'href' ) || tab.getAttribute( 'data-target' );
			var widget = tab.closest( '.widget' ) || doc;
			var pane = target && target.charAt( 0 ) === '#' ? $( target, widget ) : null;
			if ( ! pane ) {
				return;
			}
			$$( '[data-toggle="tab"]', widget ).forEach( function( t ) {
				var li = t.closest( 'li' );
				if ( li ) {
					li.classList.toggle( 'active', t.getAttribute( 'href' ) === target );
				}
			} );
			$$( '.tab-pane', pane.parentNode ).forEach( function( p ) {
				var active = p === pane;
				p.classList.toggle( 'active', active );
				p.classList.toggle( 'in', active );
			} );
		} );
	}

	/* Comment emoji picker */
	function initOwO() {
		var box = $( '.OwO' );
		if ( ! box || ! $( '#commentform' ) || typeof window.OwO !== 'function' || box.getAttribute( 'data-ready' ) ) {
			return;
		}
		box.setAttribute( 'data-ready', '1' );
		new window.OwO( {
			logo: 'OωO Emoji',
			container: box,
			target: box,
			api: xb.owoapi || ( xb.thome + '/inc/OwO.json' ),
			position: 'down',
			width: '90%',
			maxHeight: '250px',
		} );
	}

	/* AJAX comments. Reply links are handled by core comment-reply.js. */
	function initComments() {
		on( doc, 'submit', '#commentform', function( e, form ) {
			e.preventDefault();
			var submit = $( '[type="submit"]', form );
			if ( submit ) {
				submit.disabled = true;
			}
			var data = new FormData( form );
			data.append( 'action', 'ajax_comment' );
			var uid = $( '#uid', form );
			if ( uid && uid.value ) {
				doc.cookie = 'Buid=' + encodeURIComponent( uid.value ) + '; path=/; max-age=31536000; SameSite=Lax';
			}
			toast( 'Submitting\u2026' );
			post( xb.ajax_url, data ).then( function( html ) {
				var parentField = $( '#comment_parent', form );
				var parentId = parentField ? parentField.value : '0';
				var list = $( '.comment-list' );
				var wrap = doc.createElement( 'div' );
				wrap.innerHTML = html; // Comment markup rendered by the server.
				var items = Array.prototype.slice.call( wrap.children );
				if ( parentId && parentId !== '0' ) {
					var respond = $( '#respond' );
					var children = el( 'ol', { class: 'children' } );
					items.forEach( function( item ) {
						children.appendChild( item );
					} );
					respond.parentNode.insertBefore( children, respond );
				} else if ( list ) {
					items.forEach( function( item ) {
						if ( xb.order === 'asc' ) {
							list.appendChild( item );
						} else {
							list.insertBefore( item, list.firstChild );
						}
					} );
				} else {
					var newList = el( 'ol', { class: 'comment-list' } );
					items.forEach( function( item ) {
						newList.appendChild( item );
					} );
					var nav = $( '#comments-nav' );
					var respondEl = $( '#respond' );
					if ( nav ) {
						nav.parentNode.insertBefore( newList, nav );
					} else if ( respondEl ) {
						respondEl.parentNode.insertBefore( newList, respondEl );
					}
				}
				var textarea = $( '#comment', form );
				if ( textarea ) {
					textarea.value = '';
				}
				var cancel = $( '#cancel-comment-reply-link' );
				if ( cancel && parentId !== '0' ) {
					cancel.click(); // Core comment-reply.js moves the form back.
				}
				toast( 'Comment submitted' );
			} ).catch( function( err ) {
				toast( err && err.message ? err.message : 'Your comment could not be submitted.' );
			} ).then( function() {
				if ( submit ) {
					submit.disabled = false;
				}
			} );
		} );

		// Ctrl/Cmd + Enter submits the comment.
		on( doc, 'keydown', '#comment', function( e, textarea ) {
			if ( ( e.ctrlKey || e.metaKey ) && e.key === 'Enter' && textarea.form ) {
				e.preventDefault();
				if ( typeof textarea.form.requestSubmit === 'function' ) {
					textarea.form.requestSubmit();
				}
			}
		} );

		// The form fields animate in with WOW.js, which only reveals elements
		// in view and checks on scroll. After core moves the form under a
		// comment, bring it into view and nudge WOW.
		on( doc, 'click', '.comment-reply-link, #cancel-comment-reply-link', function() {
			setTimeout( function() {
				var respond = $( '#respond' );
				if ( respond && respond.scrollIntoView ) {
					respond.scrollIntoView( { block: 'nearest' } );
				}
				window.dispatchEvent( new Event( 'scroll' ) );
			}, 50 );
		} );
	}

	/* Footer: running time, copy notice, snow */
	var runningTimer;
	function initRunningTime() {
		var out = $( '#span_dt_dt' );
		clearInterval( runningTimer );
		if ( ! out || ! xb.ctime ) {
			return;
		}
		var start = new Date( xb.ctime );
		if ( isNaN( start.getTime() ) ) {
			return;
		}
		function pad( n ) {
			return n < 10 ? '0' + n : String( n );
		}
		function tick() {
			var s = Math.max( 0, Math.floor( ( Date.now() - start.getTime() ) / 1000 ) );
			var d = Math.floor( s / 86400 );
			s -= d * 86400;
			var h = Math.floor( s / 3600 );
			s -= h * 3600;
			var m = Math.floor( s / 60 );
			s -= m * 60;
			out.textContent = d + 'd ' + pad( h ) + 'h ' + pad( m ) + 'm ' + pad( s ) + 's';
		}
		tick();
		runningTimer = setInterval( tick, 1000 );
	}

	function initCopyNotice() {
		if ( xb.copy ) {
			doc.addEventListener( 'copy', function() {
				toast( 'Content copied. Please follow this site\u2019s terms when reusing it.' );
			} );
		}
	}

	function initSnow() {
		var canvas = $( '#Snow' );
		if ( ! canvas || ! canvas.getContext || ( window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) ) {
			return;
		}
		var ctx = canvas.getContext( '2d' );
		var d = canvas.dataset;
		var minDist = parseInt( d.dist, 10 ) || 1;
		var minDistSq = minDist * minDist;
		var colorPrefix = 'rgba(' + ( d.color || '255,255,255' ) + ',';
		var dataSize = parseInt( d.size, 10 ) || 1;
		var dataSpeed = parseInt( d.speed, 10 ) || 1;
		var dataOpacity = parseFloat( d.opacity ) || 0.5;
		var dataStep = parseInt( d.step, 10 ) || 1;
		var flakes = [];
		var mX = -100;
		var mY = -100;
		function resize() {
			canvas.width = window.innerWidth;
			canvas.height = window.innerHeight;
		}
		function reset( f ) {
			f.x = Math.floor( Math.random() * canvas.width );
			f.y = 0;
			f.size = Math.random() * 3 + dataSize;
			f.speed = Math.random() + dataSpeed;
			f.velY = f.speed;
			f.velX = 0;
			f.opacity = Math.random() * 0.5 + dataOpacity;
		}
		function frame() {
			ctx.clearRect( 0, 0, canvas.width, canvas.height );
			for ( var i = 0; i < flakes.length; i++ ) {
				var f = flakes[i];
				var dx = f.x - mX;
				var dy = f.y - mY;
				var distSq = dx * dx + dy * dy;
				if ( distSq < minDistSq ) {
					var dist = Math.sqrt( distSq );
					var deltaV = minDist / distSq / 2;
					f.velX += deltaV * ( dx / dist );
					f.velY += deltaV * ( dy / dist );
				} else {
					f.velX *= 0.98;
					if ( f.velY <= f.speed ) {
						f.velY = f.speed;
					}
					f.velX += Math.cos( f.step += 0.05 ) * f.stepSize;
				}
				ctx.fillStyle = colorPrefix + f.opacity + ')';
				f.y += f.velY;
				f.x += f.velX;
				if ( f.y >= canvas.height || f.y <= 0 || f.x >= canvas.width || f.x <= 0 ) {
					reset( f );
				}
				ctx.beginPath();
				ctx.arc( f.x, f.y, f.size, 0, Math.PI * 2 );
				ctx.fill();
			}
			window.requestAnimationFrame( frame );
		}
		resize();
		var count = parseInt( d.count, 10 ) || 0;
		for ( var i = 0; i < count; i++ ) {
			var speed = Math.random() + dataSpeed;
			flakes.push( {
				speed: speed, velY: speed, velX: 0,
				x: Math.floor( Math.random() * canvas.width ),
				y: Math.floor( Math.random() * canvas.height ),
				size: Math.random() * 3 + dataSize,
				stepSize: Math.random() / 30 * dataStep,
				step: 0,
				opacity: Math.random() * 0.5 + dataOpacity,
			} );
		}
		doc.addEventListener( 'mousemove', function( e ) {
			mX = e.clientX; mY = e.clientY;
		} );
		window.addEventListener( 'resize', resize );
		frame();
	}

	/* Boot */
	// Per-page parts, re-run after a PJAX navigation swaps #container.
	function reload() {
		initOwO();
		initRunningTime();
	}
	window.kratosReload = reload;
	// Back-compat for scripts that call jQuery(...).kratos_pjax_reload().
	if ( window.jQuery && window.jQuery.fn ) {
		window.jQuery.fn.kratos_pjax_reload = function() {
			reload();
			return this;
		};
	}

	function boot() {
		initPostActions();
		initLightbox();
		initOffcanvas();
		initSubmenus();
		initSearch();
		initGoTop();
		initStickySidebar();
		initContentWidgets();
		initComments();
		initCopyNotice();
		initSnow();
		reload();
	}
	if ( doc.readyState === 'loading' ) {
		doc.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
}() );

/**
 * Cookie helpers kept for child themes that used them.
 *
 * @param {string} name   Cookie name.
 * @param {string} value  Cookie value.
 * @param {number} [days] Lifetime in days; omit for a session cookie.
 */
function SetCookie( name, value, days ) {
	var cookie = name + '=' + encodeURIComponent( value ) + '; path=/; SameSite=Lax';
	if ( days ) {
		cookie += '; max-age=' + Math.round( days * 86400 );
	}
	document.cookie = cookie;
}
function GetCookie( name ) {
	var safe = String( name ).replace( /[.$?*|{}()[\]\\/+^]/g, '\\$&' );
	var match = document.cookie.match( new RegExp( '(?:^|; )' + safe + '=([^;]*)' ) );
	return match ? decodeURIComponent( match[1] ) : null;
}
window.SetCookie = SetCookie;
window.GetCookie = GetCookie;
