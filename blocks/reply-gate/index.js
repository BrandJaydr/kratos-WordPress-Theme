( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var be = wp.blockEditor;
	var SelectControl = wp.components.SelectControl;
	var PanelBody = wp.components.PanelBody;

	wp.blocks.registerBlockType( 'kratos/reply-gate', {
		edit: function ( props ) {
			var blockProps = be.useBlockProps( { className: 'kratos-reply-gate is-editing' } );
			var scope = props.attributes.scope;
			return el(
				'div',
				blockProps,
				el(
					be.InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Who can see this', 'kratos' ) },
						el( SelectControl, {
							label: __( 'Reader must have commented on', 'kratos' ),
							value: scope,
							options: [
								{ label: __( 'This post', 'kratos' ), value: 'post' },
								{ label: __( 'Any post on this site', 'kratos' ), value: 'site' },
							],
							onChange: function ( value ) {
								props.setAttributes( { scope: value } );
							},
						} )
					)
				),
				el(
					'div',
					{ className: 'kratos-reply-gate__label' },
					scope === 'site'
						? __( 'Hidden until the reader comments on any post', 'kratos' )
						: __( 'Hidden until the reader comments on this post', 'kratos' )
				),
				el( be.InnerBlocks, { template: [ [ 'core/paragraph', { placeholder: __( 'Hidden content…', 'kratos' ) } ] ] } )
			);
		},
		save: function () {
			return el( be.InnerBlocks.Content );
		},
	} );
} )( window.wp );
