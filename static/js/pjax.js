/**
 * PJAX navigation for Kratos, in plain JavaScript.
 *
 * Same-origin links, comment pagination and the search form load the next
 * page with fetch() and swap #container, with an NProgress bar. A full page
 * load is used instead when the next page needs scripts or styles that are
 * not on the current page, when its layout differs (e.g. Bibo), or on error.
 */
( function() {
	'use strict';

	var IGNORE = [ 'data:', '/wp-', '/rss', '/feed', '/sitemap', '#respond', 'javascript:', '.pdf', '.zip', '.rar', '.7z', '.jpg', '.jpeg', '.png', '.gif', '.webp', '.bmp', 'style=' ];
	var xb = window.xb || {};
	var busy = false;

	function container() {
		return document.getElementById( 'container' );
	}

	function shouldHandle( link, e ) {
		if ( ! link || ! container() || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey ) {
			return false;
		}
		if ( link.target && link.target !== '_self' ) {
			return false;
		}
		if ( link.hasAttribute( 'download' ) || link.getAttribute( 'rel' ) === 'external' ) {
			return false;
		}
		var href = link.getAttribute( 'href' ) || '';
		if ( ! href || href.charAt( 0 ) === '#' ) {
			return false;
		}
		if ( link.origin !== window.location.origin ) {
			return false;
		}
		// Same page, different hash: let the browser scroll.
		if ( link.pathname === window.location.pathname && link.search === window.location.search && link.hash ) {
			return false;
		}
		for ( var i = 0; i < IGNORE.length; i++ ) {
			if ( href.indexOf( IGNORE[i] ) !== -1 ) {
				return false;
			}
		}
		return ! link.closest( '#wpadminbar, .comment-reply-link, [data-no-pjax]' );
	}

	function assetSet( root ) {
		var set = {};
		root.querySelectorAll( 'script[src], link[rel="stylesheet"][href]' ).forEach( function( node ) {
			var url = node.getAttribute( 'src' ) || node.getAttribute( 'href' );
			set[url.split( '?' )[0]] = true;
		} );
		return set;
	}

	function needsFullLoad( next ) {
		if ( ! next.getElementById( 'container' ) ) {
			return true;
		}
		var bodyClass = function( body ) {
			return /\bkratos-bibo-body\b/.test( body.className ) ? 'bibo' : 'standard';
		};
		if ( bodyClass( next.body ) !== bodyClass( document.body ) ) {
			return true;
		}
		var have = assetSet( document );
		var want = assetSet( next );
		return Object.keys( want ).some( function( url ) {
			return ! have[url];
		} );
	}

	function scrollToContent( url, kind ) {
		var target;
		if ( kind === 'comments' ) {
			target = document.querySelector( '.comment-list' );
		} else if ( url.indexOf( '#' ) === -1 ) {
			target = document.getElementById( 'kratos-blog-post' );
		}
		if ( target ) {
			var header = document.getElementById( 'kratos-header-section' );
			var offset = kind === 'comments' ? ( xb.site_sh || 0 ) : ( header ? header.offsetHeight : 0 );
			window.scrollTo( { top: target.getBoundingClientRect().top + window.pageYOffset - offset, behavior: 'smooth' } );
		}
	}

	function load( url, kind, push ) {
		if ( busy ) {
			return;
		}
		busy = true;
		var box = container();
		window.NProgress.start();
		box.style.transition = 'opacity .2s';
		box.style.opacity = '0.7';
		fetch( url, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } } )
			.then( function( res ) {
				if ( ! res.ok || ( res.headers.get( 'content-type' ) || '' ).indexOf( 'text/html' ) === -1 ) {
					throw new Error( 'Not an HTML page' );
				}
				return res.text().then( function( html ) {
					return { html: html, url: res.url || url };
				} );
			} )
			.then( function( page ) {
				var next = new DOMParser().parseFromString( page.html, 'text/html' );
				if ( needsFullLoad( next ) ) {
					window.location.href = page.url;
					return;
				}
				box.innerHTML = next.getElementById( 'container' ).innerHTML;
				document.title = next.title;
				var nav = document.getElementById( 'comments-nav' );
				var nextNav = next.getElementById( 'comments-nav' );
				if ( nav && nextNav ) {
					nav.innerHTML = nextNav.innerHTML;
				}
				if ( push ) {
					window.history.pushState( { kratos: true }, next.title, page.url );
				}
				if ( kind === 'search' && window.kratosCloseSearch ) {
					window.kratosCloseSearch();
				}
				var hash = page.url.split( '#' )[1];
				var anchor = hash ? document.getElementById( decodeURIComponent( hash ) ) : null;
				if ( anchor ) {
					anchor.scrollIntoView( { behavior: 'smooth' } );
				} else if ( push ) {
					scrollToContent( page.url, kind );
				}
				// kratos-extras.js re-initialises on the pjax:complete event below.
				if ( window.kratosReload ) {
					window.kratosReload();
				}
				document.dispatchEvent( new CustomEvent( 'pjax:complete', { detail: { url: page.url } } ) );
			} )
			.catch( function() {
				window.location.href = url;
			} )
			.then( function() {
				box.style.opacity = '1';
				window.NProgress.done();
				busy = false;
			} );
	}

	document.addEventListener( 'click', function( e ) {
		var link = e.target.closest ? e.target.closest( 'a[href]' ) : null;
		if ( ! shouldHandle( link, e ) ) {
			return;
		}
		e.preventDefault();
		load( link.href, link.closest( '#comments-nav' ) ? 'comments' : 'page', true );
	} );

	document.addEventListener( 'submit', function( e ) {
		var form = e.target;
		if ( form.id !== 'searchform' || ! container() ) {
			return;
		}
		e.preventDefault();
		var url = new URL( form.action || window.location.origin, window.location.href );
		new FormData( form ).forEach( function( value, key ) {
			url.searchParams.set( key, value );
		} );
		load( url.toString(), 'search', true );
	} );

	window.history.replaceState( { kratos: true }, document.title, window.location.href );
	window.addEventListener( 'popstate', function( e ) {
		if ( e.state && e.state.kratos ) {
			load( window.location.href, 'page', false );
		}
	} );
}() );

( function( root, factory ) {
	/* global define, module */
	if ( typeof define === 'function' && define.amd ) {
		define( factory );
	} else if ( typeof exports === 'object' ) {
		module.exports = factory();
	} else {
		root.NProgress = factory();
	}
}( this, function() {
	var NProgress = {};
	NProgress.version = '0.2.0';
	var Settings = NProgress.settings = {
		minimum: 0.08,
		easing: 'linear',
		positionUsing: '',
		speed: 200,
		trickle: true,
		trickleSpeed: 200,
		showSpinner: true,
		barSelector: '[role="bar"]',
		spinnerSelector: '[role="spinner"]',
		parent: 'body',
		template: '<div class="bar" role="bar"><div class="peg"></div></div><div class="spinner" role="spinner"><div class="spinner-icon"></div></div>',
	};
	NProgress.configure = function( options ) {
		var key, value;
		for ( key in options ) {
			value = options[key];
			if ( value !== undefined && options.hasOwnProperty( key ) ) {
				Settings[key] = value;
			}
		}
		return this;
	};
	NProgress.status = null;
	NProgress.set = function( n ) {
		var started = NProgress.isStarted();
		n = clamp( n, Settings.minimum, 1 );
		NProgress.status = ( n === 1 ? null : n );
		var progress = NProgress.render( ! started ),
			bar = progress.querySelector( Settings.barSelector ),
			speed = Settings.speed,
			ease = Settings.easing;
		progress.offsetWidth;
		queue( function( next ) {
			if ( Settings.positionUsing === '' ) {
				Settings.positionUsing = NProgress.getPositioningCSS();
			}
			css( bar, barPositionCSS( n, speed, ease ) );
			if ( n === 1 ) {
				css( progress, { transition: 'none', opacity: 1 } );
				progress.offsetWidth;
				setTimeout( function() {
					css( progress, { transition: 'all ' + speed + 'ms linear', opacity: 0 } );
					setTimeout( function() {
						NProgress.remove();
						next();
					}, speed );
				}, speed );
			} else {
				setTimeout( next, speed );
			}
		} );
		return this;
	};
	NProgress.isStarted = function() {
		return typeof NProgress.status === 'number';
	};
	NProgress.start = function() {
		if ( ! NProgress.status ) {
			NProgress.set( 0 );
		}
		var work = function() {
			setTimeout( function() {
				if ( ! NProgress.status ) {
					return;
				}
				NProgress.trickle();
				work();
			}, Settings.trickleSpeed );
		};
		if ( Settings.trickle ) {
			work();
		}
		return this;
	};
	NProgress.done = function( force ) {
		if ( ! force && ! NProgress.status ) {
			return this;
		}
		return NProgress.inc( 0.3 + 0.5 * Math.random() ).set( 1 );
	};
	NProgress.inc = function( amount ) {
		var n = NProgress.status;
		if ( ! n ) {
			return NProgress.start();
		}
		if ( n > 1 ) {

		} else {
			if ( typeof amount !== 'number' ) {
				if ( n >= 0 && n < 0.2 ) {
					amount = 0.1;
				} else if ( n >= 0.2 && n < 0.5 ) {
					amount = 0.04;
				} else if ( n >= 0.5 && n < 0.8 ) {
					amount = 0.02;
				} else if ( n >= 0.8 && n < 0.99 ) {
					amount = 0.005;
				} else {
					amount = 0;
				}
			}
			n = clamp( n + amount, 0, 0.994 );
			return NProgress.set( n );
		}
	};
	NProgress.trickle = function() {
		return NProgress.inc();
	};
	( function() {
		var initial = 0,
			current = 0;
		NProgress.promise = function( $promise ) {
			if ( ! $promise || $promise.state() === 'resolved' ) {
				return this;
			}
			if ( current === 0 ) {
				NProgress.start();
			}
			initial++;
			current++;
			$promise.always( function() {
				current--;
				if ( current === 0 ) {
					initial = 0;
					NProgress.done();
				} else {
					NProgress.set( ( initial - current ) / initial );
				}
			} );
			return this;
		};
	}() );
	NProgress.render = function( fromStart ) {
		if ( NProgress.isRendered() ) {
			return document.getElementById( 'nprogress' );
		}
		addClass( document.documentElement, 'nprogress-busy' );
		var progress = document.createElement( 'div' );
		progress.id = 'nprogress';
		progress.innerHTML = Settings.template;
		var bar = progress.querySelector( Settings.barSelector ),
			perc = fromStart ? '-100' : toBarPerc( NProgress.status || 0 ),
			parent = document.querySelector( Settings.parent ),
			spinner;
		css( bar, { transition: 'all 0 linear', transform: 'translate3d(' + perc + '%,0,0)' } );
		if ( ! Settings.showSpinner ) {
			spinner = progress.querySelector( Settings.spinnerSelector );
			spinner && removeElement( spinner );
		}
		if ( parent !== document.body ) {
			addClass( parent, 'nprogress-custom-parent' );
		}
		parent.appendChild( progress );
		return progress;
	};
	NProgress.remove = function() {
		removeClass( document.documentElement, 'nprogress-busy' );
		removeClass( document.querySelector( Settings.parent ), 'nprogress-custom-parent' );
		var progress = document.getElementById( 'nprogress' );
		progress && removeElement( progress );
	};
	NProgress.isRendered = function() {
		return !! document.getElementById( 'nprogress' );
	};
	NProgress.getPositioningCSS = function() {
		var bodyStyle = document.body.style;
		var vendorPrefix = ( 'WebkitTransform' in bodyStyle ) ? 'Webkit' : ( 'MozTransform' in bodyStyle ) ? 'Moz' : ( 'msTransform' in bodyStyle ) ? 'ms' : ( 'OTransform' in bodyStyle ) ? 'O' : '';
		if ( vendorPrefix + 'Perspective' in bodyStyle ) {
			return 'translate3d';
		}
		if ( vendorPrefix + 'Transform' in bodyStyle ) {
			return 'translate';
		}
		return 'margin';
	};
	function clamp( n, min, max ) {
		if ( n < min ) {
			return min;
		}
		if ( n > max ) {
			return max;
		}
		return n;
	}
	function toBarPerc( n ) {
		return ( -1 + n ) * 100;
	}
	function barPositionCSS( n, speed, ease ) {
		var barCSS;
		if ( Settings.positionUsing === 'translate3d' ) {
			barCSS = { transform: 'translate3d(' + toBarPerc( n ) + '%,0,0)' };
		} else if ( Settings.positionUsing === 'translate' ) {
			barCSS = { transform: 'translate(' + toBarPerc( n ) + '%,0)' };
		} else {
			barCSS = { 'margin-left': toBarPerc( n ) + '%' };
		}
		barCSS.transition = 'all ' + speed + 'ms ' + ease;
		return barCSS;
	}
	var queue = ( function() {
		var pending = [];
		function next() {
			var fn = pending.shift();
			if ( fn ) {
				fn( next );
			}
		}
		return function( fn ) {
			pending.push( fn );
			if ( pending.length === 1 ) {
				next();
			}
		};
	}() );
	var css = ( function() {
		var cssPrefixes = [ 'Webkit', 'O', 'Moz', 'ms' ],
			cssProps = {};
		function camelCase( string ) {
			return string.replace( /^-ms-/, 'ms-' ).replace( /-([\da-z])/gi, function( match, letter ) {
				return letter.toUpperCase();
			} );
		}
		function getVendorProp( name ) {
			var style = document.body.style;
			if ( name in style ) {
				return name;
			}
			var i = cssPrefixes.length,
				capName = name.charAt( 0 ).toUpperCase() + name.slice( 1 ),
				vendorName;
			while ( i-- ) {
				vendorName = cssPrefixes[i] + capName;
				if ( vendorName in style ) {
					return vendorName;
				}
			}
			return name;
		}
		function getStyleProp( name ) {
			name = camelCase( name );
			return cssProps[name] || ( cssProps[name] = getVendorProp( name ) );
		}
		function applyCss( element, prop, value ) {
			prop = getStyleProp( prop );
			element.style[prop] = value;
		}
		return function( element, properties ) {
			var args = arguments,
				prop, value;
			if ( args.length === 2 ) {
				for ( prop in properties ) {
					value = properties[prop];
					if ( value !== undefined && properties.hasOwnProperty( prop ) ) {
						applyCss( element, prop, value );
					}
				}
			} else {
				applyCss( element, args[1], args[2] );
			}
		};
	}() );
	function hasClass( element, name ) {
		var list = typeof element === 'string' ? element : classList( element );
		return list.indexOf( ' ' + name + ' ' ) >= 0;
	}
	function addClass( element, name ) {
		var oldList = classList( element ),
			newList = oldList + name;
		if ( hasClass( oldList, name ) ) {
			return;
		}
		element.className = newList.substring( 1 );
	}
	function removeClass( element, name ) {
		var oldList = classList( element ),
			newList;
		if ( ! hasClass( element, name ) ) {
			return;
		}
		newList = oldList.replace( ' ' + name + ' ', ' ' );
		element.className = newList.substring( 1, newList.length - 1 );
	}
	function classList( element ) {
		return ( ' ' + ( element && element.className || '' ) + ' ' ).replace( /\s+/gi, ' ' );
	}
	function removeElement( element ) {
		element && element.parentNode && element.parentNode.removeChild( element );
	}
	return NProgress;
} ) );
