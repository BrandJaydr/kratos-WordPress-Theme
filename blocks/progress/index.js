( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var be = wp.blockEditor;
	var c = wp.components;

	wp.blocks.registerBlockType( 'kratos/progress', {
		edit: function ( props ) {
			var a = props.attributes;
			var value = Math.max( 0, Math.min( 100, Number( a.value ) || 0 ) );
			var blockProps = be.useBlockProps( { className: 'kratos-progress' + ( a.animated ? ' is-animated' : '' ) } );
			var set = function ( key ) {
				return function ( v ) {
					var next = {};
					next[ key ] = v;
					props.setAttributes( next );
				};
			};
			return el(
				'div',
				blockProps,
				el(
					be.InspectorControls,
					null,
					el(
						c.PanelBody,
						{ title: __( 'Progress', 'kratos' ) },
						el( c.RangeControl, { label: __( 'Value (%)', 'kratos' ), min: 0, max: 100, value: value, onChange: set( 'value' ) } ),
						el( c.ToggleControl, { label: __( 'Show percentage', 'kratos' ), checked: a.showValue, onChange: set( 'showValue' ) } ),
						el( c.ToggleControl, { label: __( 'Animated stripes', 'kratos' ), checked: a.animated, onChange: set( 'animated' ) } )
					)
				),
				el(
					'div',
					{ className: 'kratos-progress__head' },
					el( be.RichText, {
						tagName: 'span',
						className: 'kratos-progress__label',
						value: a.label,
						allowedFormats: [ 'core/bold', 'core/italic' ],
						placeholder: __( 'Label (optional)', 'kratos' ),
						onChange: set( 'label' ),
					} ),
					a.showValue ? el( 'span', { className: 'kratos-progress__value' }, value + '%' ) : null
				),
				el( 'div', { className: 'kratos-progress__track' }, el( 'div', { className: 'kratos-progress__bar', style: { width: value + '%' } } ) )
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
