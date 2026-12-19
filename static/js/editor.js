/**
 * Block editor extensions for the Kratos theme.
 *
 * - Adds a "Language" and "Line numbers" setting to the core Code block.
 *   inc/blocks.php turns these into Prism classes on the front end.
 * - Adds Bilibili and NetEase Cloud Music variations to the Embed block.
 *
 * Plain ES5 with wp.element so it runs without a build step.
 * @param wp
 * @param settings
 */
( function( wp, settings ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var addFilter = wp.hooks.addFilter;
	var be = wp.blockEditor;
	var c = wp.components;
	var languages = ( settings && settings.languages ) || {};

	addFilter( 'blocks.registerBlockType', 'kratos/code-language-attribute', function( blockSettings, name ) {
		if ( name !== 'core/code' ) {
			return blockSettings;
		}
		blockSettings.attributes = Object.assign( {}, blockSettings.attributes, {
			kratosLanguage: { type: 'string', default: '' },
			kratosLineNumbers: { type: 'boolean', default: true },
		} );
		return blockSettings;
	} );

	var withLanguageControl = wp.compose.createHigherOrderComponent( function( BlockEdit ) {
		return function( props ) {
			if ( props.name !== 'core/code' ) {
				return el( BlockEdit, props );
			}
			var options = [ { label: __( 'Plain text', 'kratos' ), value: '' } ];
			Object.keys( languages ).forEach( function( id ) {
				options.push( { label: languages[ id ], value: id } );
			} );
			return el(
				wp.element.Fragment,
				null,
				el( BlockEdit, props ),
				el(
					be.InspectorControls,
					null,
					el(
						c.PanelBody,
						{ title: __( 'Syntax highlighting', 'kratos' ) },
						el( c.SelectControl, {
							label: __( 'Language', 'kratos' ),
							value: props.attributes.kratosLanguage,
							options: options,
							onChange: function( value ) {
								props.setAttributes( { kratosLanguage: value } );
							},
						} ),
						props.attributes.kratosLanguage
							? el( c.ToggleControl, {
								label: __( 'Line numbers', 'kratos' ),
								checked: props.attributes.kratosLineNumbers,
								onChange: function( value ) {
									props.setAttributes( { kratosLineNumbers: value } );
								},
							} )
							: null,
					),
				),
			);
		};
	}, 'withKratosLanguageControl' );
	addFilter( 'editor.BlockEdit', 'kratos/code-language-control', withLanguageControl );

	wp.domReady( function() {
		if ( ! wp.blocks.getBlockType( 'core/embed' ) ) {
			return;
		}
		wp.blocks.registerBlockVariation( 'core/embed', {
			name: 'kratos-bilibili',
			title: 'Bilibili',
			icon: 'video-alt3',
			keywords: [ __( 'video', 'kratos' ), 'bilibili' ],
			description: __( 'Embed a Bilibili video.', 'kratos' ),
			patterns: [ /^https?:\/\/(www\.|m\.)?bilibili\.com\/video\/.+/i ],
			attributes: { providerNameSlug: 'bilibili', responsive: true },
			isActive: function( attrs ) {
				return attrs.providerNameSlug === 'bilibili';
			},
		} );
		wp.blocks.registerBlockVariation( 'core/embed', {
			name: 'kratos-netease-music',
			title: __( 'NetEase Cloud Music', 'kratos' ),
			icon: 'format-audio',
			keywords: [ __( 'music', 'kratos' ), '163' ],
			description: __( 'Embed a NetEase Cloud Music song.', 'kratos' ),
			patterns: [ /^https?:\/\/(y\.)?music\.163\.com\/.*song\?.*id=\d+/i ],
			attributes: { providerNameSlug: 'netease-music', responsive: false },
			isActive: function( attrs ) {
				return attrs.providerNameSlug === 'netease-music';
			},
		} );
	} );
}( window.wp, window.kratosEditor ) );
