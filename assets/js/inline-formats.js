( function ( blockEditor, element, i18n, richText ) {
	'use strict';

	const { RichTextToolbarButton } = blockEditor;
	const { createElement } = element;
	const { __ } = i18n;
	const { registerFormatType, toggleFormat } = richText;

	const formats = [
		{
			name: 'themeformica/inline-orange',
			title: __( 'Formica - Surlignage · Accent 1', 'themeformica' ),
			className: 'formica-inline-orange',
			label: 'O',
		},
		{
			name: 'themeformica/inline-mustard',
			title: __( 'Formica - Surlignage · Accent 2', 'themeformica' ),
			className: 'formica-inline-mustard',
			label: 'M',
		},
		{
			name: 'themeformica/inline-handwritten',
			title: __( 'Formica - Manuscrit', 'themeformica' ),
			className: 'formica-inline-handwritten',
			label: 'Aa',
		},
		{
			name: 'themeformica/inline-small-caps',
			title: __( 'Formica - Petites capitales', 'themeformica' ),
			className: 'formica-inline-small-caps',
			label: 'ABC',
		},
		{
			name: 'themeformica/inline-orange-text',
			title: __( 'Formica - Texte · Accent 1', 'themeformica' ),
			className: 'formica-inline-orange-text',
			label: 'A',
		},
		{
			name: 'themeformica/inline-light-text',
			title: __( 'Formica - Texte clair', 'themeformica' ),
			className: 'formica-inline-light-text',
			label: 'A',
		},
	];

	function FormatIcon( props ) {
		return createElement(
			'span',
			{
				className: 'formica-format-icon ' + props.className,
				'aria-hidden': true,
			},
			props.label
		);
	}

	formats.forEach( function ( format ) {
		registerFormatType( format.name, {
			title: format.title,
			tagName: 'span',
			className: format.className,
			edit: function ( props ) {
				return createElement( RichTextToolbarButton, {
					icon: createElement( FormatIcon, {
						className: format.className,
						label: format.label,
					} ),
					title: format.title,
					isActive: props.isActive,
					onClick: function () {
						props.onChange(
							toggleFormat( props.value, {
								type: format.name,
							} )
						);
					},
				} );
			},
		} );
	} );
} )(
	window.wp.blockEditor,
	window.wp.element,
	window.wp.i18n,
	window.wp.richText
);
