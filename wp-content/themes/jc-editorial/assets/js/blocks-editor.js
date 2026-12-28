/**
 * Editor previews for the theme's dynamic blocks.
 *
 * Plain JavaScript (no build step). block.json supplies each block's metadata; this file
 * only adds an `edit` function. The blocks render in PHP, so there's no `save`.
 */
( ( wp ) => {
	const { registerBlockType } = wp.blocks;
	const { createElement: el, Fragment } = wp.element;
	const { useBlockProps, InspectorControls } = wp.blockEditor;
	const { PanelBody, ToggleControl, TextControl, SelectControl, Placeholder, Disabled } = wp.components;
	const ServerSideRender = wp.serverSideRender;
	const { __ } = wp.i18n;

	const preview = ( name, attributes ) =>
		el( Disabled, null, el( ServerSideRender, { block: name, attributes, skipBlockSupportAttributes: true } ) );

	registerBlockType( 'editorial/brand-mark', {
		edit: ( { attributes, setAttributes } ) =>
			el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Settings', 'editorial' ) },
						el( ToggleControl, {
							label: __( 'Show name', 'editorial' ),
							checked: attributes.showLabel,
							onChange: ( showLabel ) => setAttributes( { showLabel } ),
							__nextHasNoMarginBottom: true,
						} ),
						el( TextControl, {
							label: __( 'Name', 'editorial' ),
							value: attributes.label,
							onChange: ( label ) => setAttributes( { label } ),
							__next40pxDefaultSize: true,
							__nextHasNoMarginBottom: true,
						} ),
						el( SelectControl, {
							label: __( 'Size', 'editorial' ),
							value: attributes.size,
							options: [
								{ label: __( 'Default', 'editorial' ), value: 'default' },
								{ label: __( 'Small', 'editorial' ), value: 'small' },
							],
							onChange: ( size ) => setAttributes( { size } ),
							__next40pxDefaultSize: true,
							__nextHasNoMarginBottom: true,
						} ),
						el( ToggleControl, {
							label: __( 'Link to home page', 'editorial' ),
							checked: attributes.isLink,
							onChange: ( isLink ) => setAttributes( { isLink } ),
							__nextHasNoMarginBottom: true,
						} )
					)
				),
				el( 'div', useBlockProps(), preview( 'editorial/brand-mark', attributes ) )
			),
	} );

	registerBlockType( 'editorial/card-image', {
		edit: ( { attributes, setAttributes } ) =>
			el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Settings', 'editorial' ) },
						el( SelectControl, {
							label: __( 'Variant', 'editorial' ),
							value: attributes.variant,
							options: [
								{ label: __( 'Card (linked thumbnail)', 'editorial' ), value: 'card' },
								{ label: __( 'Hero (large figure)', 'editorial' ), value: 'hero' },
							],
							onChange: ( variant ) => setAttributes( { variant } ),
							__next40pxDefaultSize: true,
							__nextHasNoMarginBottom: true,
						} )
					)
				),
				// The image depends on the post in context, which ServerSideRender can't pass.
				el(
					'div',
					useBlockProps( {
						className: `editorial-card-image editorial-card-image--${ attributes.variant } is-placeholder`,
					} ),
					el( Placeholder, {
						icon: 'format-image',
						label: __( 'Card Image', 'editorial' ),
						instructions: __( 'Client teaser image or post category art.', 'editorial' ),
					} )
				)
			),
	} );

	registerBlockType( 'editorial/references', {
		edit: () => el( 'div', useBlockProps(), preview( 'editorial/references', {} ) ),
	} );

	registerBlockType( 'editorial/adjacent-posts', {
		edit: () =>
			el(
				'div',
				useBlockProps(),
				el( Placeholder, {
					icon: 'leftright',
					label: __( 'Previous / Next Cards', 'editorial' ),
					instructions: __( 'Shows the previous and next post on the front end.', 'editorial' ),
				} )
			),
	} );
} )( window.wp );
