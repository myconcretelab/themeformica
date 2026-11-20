<?php
/**
 * Thème Formica functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_Five
 * @since Thème Formica 1.0
 */

if ( ! function_exists( 'themeformica_post_format_setup' ) ) :
	/**
	 * Adds theme support for post formats.
	 *
	 * @since Thème Formica 1.0
	 *
	 * @return void
	 */
	function themeformica_post_format_setup() {
		add_theme_support( 'post-formats', array( 'aside', 'audio', 'chat', 'gallery', 'image', 'link', 'quote', 'status', 'video' ) );
	}
endif;
add_action( 'after_setup_theme', 'themeformica_post_format_setup' );

if ( ! function_exists( 'themeformica_editor_style' ) ) :
	/**
	 * Enqueues editor-style.css in the editors.
	 *
	 * @since Thème Formica 1.0
	 *
	 * @return void
	 */
	function themeformica_editor_style() {
		add_editor_style( 'assets/css/editor-style.css' );
	}
endif;
add_action( 'after_setup_theme', 'themeformica_editor_style' );

if ( ! function_exists( 'themeformica_enqueue_styles' ) ) :
	/**
	 * Enqueues the theme stylesheet on the front.
	 *
	 * @since Thème Formica 1.0
	 *
	 * @return void
	 */
	function themeformica_enqueue_styles() {
		$suffix = SCRIPT_DEBUG ? '' : '.min';
		$src    = 'style' . $suffix . '.css';

		wp_enqueue_style(
			'themeformica-style',
			get_parent_theme_file_uri( $src ),
			array(),
			wp_get_theme()->get( 'Version' )
		);
		wp_style_add_data(
			'themeformica-style',
			'path',
			get_parent_theme_file_path( $src )
		);

		wp_enqueue_style(
			'themeformica-formica',
			get_theme_file_uri( 'assets/css/formica.css' ),
			array( 'themeformica-style' ),
			wp_get_theme()->get( 'Version' )
		);
	}
endif;
add_action( 'wp_enqueue_scripts', 'themeformica_enqueue_styles' );

if ( ! function_exists( 'themeformica_enqueue_block_style_assets' ) ) :
	/**
	 * Loads the reusable Formica block styles in both the editor and the front end.
	 *
	 * @since Thème Formica 2.0
	 *
	 * @return void
	 */
	function themeformica_enqueue_block_style_assets() {
		wp_enqueue_style(
			'themeformica-block-styles',
			get_theme_file_uri( 'assets/css/block-styles.css' ),
			array(),
			wp_get_theme()->get( 'Version' )
		);
	}
endif;
add_action( 'enqueue_block_assets', 'themeformica_enqueue_block_style_assets' );

if ( ! function_exists( 'themeformica_enqueue_inline_formats' ) ) :
	/**
	 * Registers the Formica inline text formats in the block editor.
	 *
	 * @since Thème Formica 2.1
	 *
	 * @return void
	 */
	function themeformica_enqueue_inline_formats() {
		$script_path = get_theme_file_path( 'assets/js/inline-formats.js' );

		wp_enqueue_script(
			'themeformica-inline-formats',
			get_theme_file_uri( 'assets/js/inline-formats.js' ),
			array( 'wp-block-editor', 'wp-element', 'wp-i18n', 'wp-rich-text' ),
			file_exists( $script_path ) ? filemtime( $script_path ) : wp_get_theme()->get( 'Version' ),
			true
		);
	}
endif;
add_action( 'enqueue_block_editor_assets', 'themeformica_enqueue_inline_formats' );

if ( ! function_exists( 'themeformica_block_styles' ) ) :
	/**
	 * Registers custom block styles.
	 *
	 * @since Thème Formica 1.0
	 *
	 * @return void
	 */
	function themeformica_block_styles() {
		$block_styles = array(
			'core/heading'   => array(
				'formica-display'          => __( 'Formica - Affiche', 'themeformica' ),
				'formica-section-title'    => __( 'Formica - Titre de section', 'themeformica' ),
				'formica-editorial'        => __( 'Formica - Éditorial', 'themeformica' ),
				'formica-card-title'       => __( 'Formica - Titre de carte', 'themeformica' ),
				'formica-workshop-title'   => __( 'Formica - Titre atelier', 'themeformica' ),
				'formica-footer-title'     => __( 'Formica - Titre de pied de page', 'themeformica' ),
			),
			'core/paragraph' => array(
				'formica-kicker'      => __( 'Formica - Surtitre', 'themeformica' ),
				'formica-lead-light'  => __( 'Formica - Introduction claire', 'themeformica' ),
				'formica-body-large'  => __( 'Formica - Texte large', 'themeformica' ),
				'formica-handwritten' => __( 'Formica - Note manuscrite', 'themeformica' ),
				'formica-number'      => __( 'Formica - Numéro', 'themeformica' ),
				'formica-small-caps'  => __( 'Formica - Petites capitales', 'themeformica' ),
				'formica-date'        => __( 'Formica - Date spectacle', 'themeformica' ),
				'formica-location'    => __( 'Formica - Lieu', 'themeformica' ),
			),
			'core/group'     => array(
				'formica-box-orange'  => __( 'Formica - Boîte · Accent 1', 'themeformica' ),
				'formica-box-mustard' => __( 'Formica - Boîte · Accent 2', 'themeformica' ),
				'formica-box-green'   => __( 'Formica - Boîte · Accent 3', 'themeformica' ),
				'formica-box-paper'   => __( 'Formica - Boîte · Accent 5', 'themeformica' ),
				'formica-box-plum'    => __( 'Formica - Boîte · Accent 4', 'themeformica' ),
				'formica-box-vichy'   => __( 'Formica - Boîte vichy', 'themeformica' ),
				'formica-poster-box'  => __( 'Formica - Affiche encadrée', 'themeformica' ),
				'formica-row-orange'  => __( 'Formica - Bandeau · Accent 1', 'themeformica' ),
				'formica-row-paper'   => __( 'Formica - Bandeau · Accent 5', 'themeformica' ),
				'formica-row-green'   => __( 'Formica - Bandeau · Accent 3', 'themeformica' ),
			),
			'core/column'    => array(
				'formica-box-orange'  => __( 'Formica - Boîte · Accent 1', 'themeformica' ),
				'formica-box-mustard' => __( 'Formica - Boîte · Accent 2', 'themeformica' ),
				'formica-box-green'   => __( 'Formica - Boîte · Accent 3', 'themeformica' ),
				'formica-box-paper'   => __( 'Formica - Boîte · Accent 5', 'themeformica' ),
				'formica-box-plum'    => __( 'Formica - Boîte · Accent 4', 'themeformica' ),
				'formica-box-vichy'   => __( 'Formica - Boîte vichy', 'themeformica' ),
			),
			'core/button'    => array(
				'formica-primary'       => __( 'Formica - Principal', 'themeformica' ),
				'formica-outline-light' => __( 'Formica - Contour clair', 'themeformica' ),
				'formica-dark'          => __( 'Formica - Contraste', 'themeformica' ),
				'formica-round'         => __( 'Formica - Rond', 'themeformica' ),
			),
			'core/image'     => array(
				'formica-vichy-frame' => __( 'Formica - Cadre vichy', 'themeformica' ),
			),
			'core/quote'     => array(
				'formica-poster-quote' => __( 'Formica - Citation affiche', 'themeformica' ),
			),
		);

		foreach ( $block_styles as $block_name => $styles ) {
			foreach ( $styles as $style_name => $style_label ) {
				register_block_style(
					$block_name,
					array(
						'name'  => $style_name,
						'label' => $style_label,
					)
				);
			}
		}

		register_block_style(
			'core/list',
			array(
				'name'         => 'checkmark-list',
				'label'        => __( 'Checkmark', 'themeformica' ),
				'inline_style' => '
				ul.is-style-checkmark-list {
					list-style-type: "\2713";
				}

				ul.is-style-checkmark-list li {
					padding-inline-start: 1ch;
				}',
			)
		);
	}
endif;
add_action( 'init', 'themeformica_block_styles' );

if ( ! function_exists( 'themeformica_pattern_categories' ) ) :
	/**
	 * Registers pattern categories.
	 *
	 * @since Thème Formica 1.0
	 *
	 * @return void
	 */
	function themeformica_pattern_categories() {

		register_block_pattern_category(
			'themeformica_page',
			array(
				'label'       => __( 'Pages', 'themeformica' ),
				'description' => __( 'A collection of full page layouts.', 'themeformica' ),
			)
		);

		register_block_pattern_category(
			'themeformica_post-format',
			array(
				'label'       => __( 'Post formats', 'themeformica' ),
				'description' => __( 'A collection of post format patterns.', 'themeformica' ),
			)
		);
	}
endif;
add_action( 'init', 'themeformica_pattern_categories' );

if ( ! function_exists( 'themeformica_register_block_bindings' ) ) :
	/**
	 * Registers the post format block binding source.
	 *
	 * @since Thème Formica 1.0
	 *
	 * @return void
	 */
	function themeformica_register_block_bindings() {
		register_block_bindings_source(
			'themeformica/format',
			array(
				'label'              => _x( 'Post format name', 'Label for the block binding placeholder in the editor', 'themeformica' ),
				'get_value_callback' => 'themeformica_format_binding',
			)
		);
	}
endif;
add_action( 'init', 'themeformica_register_block_bindings' );

if ( ! function_exists( 'themeformica_format_binding' ) ) :
	/**
	 * Callback function for the post format name block binding source.
	 *
	 * @since Thème Formica 1.0
	 *
	 * @return string|void Post format name, or nothing if the format is 'standard'.
	 */
	function themeformica_format_binding() {
		$post_format_slug = get_post_format();

		if ( $post_format_slug && 'standard' !== $post_format_slug ) {
			return get_post_format_string( $post_format_slug );
		}
	}
endif;
