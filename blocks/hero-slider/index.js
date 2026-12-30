(function ( wp ) {
	'use strict';

	var registerBlockType = wp.blocks.registerBlockType;
	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var __ = wp.i18n.__;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InnerBlocks = wp.blockEditor.InnerBlocks;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var ToggleControl = wp.components.ToggleControl;
	var RangeControl = wp.components.RangeControl;

	var ALLOWED_BLOCKS = [ 'core/cover' ];

	var DEFAULT_TEMPLATE = [
		[
			'core/cover',
			{
				customGradient: 'linear-gradient(0deg,rgba(0,0,0,0.85) 0%,rgba(0,0,0,0.45) 32%,rgba(0,0,0,0) 62%)',
				dimRatio: 100,
				minHeight: 84,
				minHeightUnit: 'vh',
				contentPosition: 'bottom left',
				align: 'full'
			},
			[
				[
					'core/group',
					{
						className: 'moc-hero-headline-wrap',
						layout: { type: 'constrained', contentSize: '46rem' }
					},
					[
						[
							'core/heading',
							{
								level: 1,
								className: 'moc-hero-headline',
								content: 'BUILDING NIGERIA\u2019S NEXT GENERATION OF CHAMPIONS.',
								textColor: 'base'
							}
						],
						[
							'core/buttons',
							{ className: 'moc-hero-cta' },
							[
								[
									'core/button',
									{
										text: 'DISCOVER OUR MISSION',
										url: '/about-us/',
										className: 'is-style-outline'
									}
								]
							]
						]
					]
				]
			]
		]
	];

	registerBlockType( 'moc/hero-slider', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps( {
				className: 'moc-hero-slider-editor alignfull'
			} );

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{
							title: __( 'Slider Settings', 'making-of-champions' ),
							initialOpen: true
						},
						el( ToggleControl, {
							label: __( 'Autoplay slides', 'making-of-champions' ),
							checked: !! attributes.autoplay,
							onChange: function ( value ) {
								setAttributes( { autoplay: value } );
							}
						} ),
						attributes.autoplay &&
							el( RangeControl, {
								label: __( 'Autoplay interval (ms)', 'making-of-champions' ),
								value: attributes.autoplayInterval,
								min: 3000,
								max: 12000,
								step: 500,
								onChange: function ( value ) {
									setAttributes( { autoplayInterval: value } );
								}
							} ),
						el( ToggleControl, {
							label: __( 'Show previous/next arrows', 'making-of-champions' ),
							checked: !! attributes.showArrows,
							onChange: function ( value ) {
								setAttributes( { showArrows: value } );
							}
						} ),
						el( ToggleControl, {
							label: __( 'Show slide indicator dots', 'making-of-champions' ),
							checked: !! attributes.showIndicators,
							onChange: function ( value ) {
								setAttributes( { showIndicators: value } );
							}
						} )
					)
				),
				el(
					'div',
					blockProps,
					el(
						'div',
						{ className: 'moc-hero-slider-editor__bar' },
						__( 'Hero Image Slider \u2014 Edit each Cover block below to update slide image, headline, and slide order.', 'making-of-champions' )
					),
					el( InnerBlocks, {
						allowedBlocks: ALLOWED_BLOCKS,
						template: DEFAULT_TEMPLATE,
						orientation: 'vertical'
					} )
				)
			);
		},

		save: function () {
			return el( InnerBlocks.Content );
		}
	} );
} )( window.wp );
