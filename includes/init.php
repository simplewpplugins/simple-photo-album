<?php
/**
 * Plugin bootstrap: main class, autoloader and simple_photo_album() accessor.
 *
 * File name and layout kept from 1.2.x for backward compatibility.
 *
 * @package simpa
 */

// phpcs:disable Universal.Files.SeparateFunctionsFromOO.Mixed -- kept from 1.2.x; splitting would change the public bootstrap.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Simple_Photo_Album' ) ) {

	/**
	 * Main plugin class.
	 */
	class Simple_Photo_Album {

		/**
		 * Main instance.
		 *
		 * @var Simple_Photo_Album|null
		 */
		protected static $instance = null;

		/**
		 * Component instances, keyed by name.
		 *
		 * @var array
		 */
		public $classes = array();

		/**
		 * Resolved template file paths, keyed by template name.
		 *
		 * @var array
		 */
		protected $template_paths = array();

		/**
		 * Autoload plugin classes (simpa\Foo => includes/class-foo.php).
		 *
		 * @param string $class_name Fully qualified class name.
		 */
		public static function autoload( $class_name ) {

			$class_name                   = str_replace( 'simpa', 'includes', $class_name );
			$class_name                   = str_replace( '\\', '/', $class_name );
			$array                        = explode( '/', strtolower( $class_name ) );
			$class_file_name              = 'class-' . end( $array ) . '.php';
			$array[ count( $array ) - 1 ] = strtolower( $class_file_name );
			$class_name                   = implode( '/', $array );

			if ( file_exists( SIMPLE_PHOTO_ALBUM_PATH . $class_name ) ) {
				require SIMPLE_PHOTO_ALBUM_PATH . $class_name;
			}
		}

		/**
		 * Main instance (singleton).
		 *
		 * @return Simple_Photo_Album
		 */
		public static function instance() {

			if ( is_null( self::$instance ) ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Constructor. Registers hooks.
		 */
		public function __construct() {
			$this->includes();
		}

		/**
		 * Instantiate the plugin components.
		 */
		public function includes() {

			$this->enqueue();
			$this->shortcode();
			$this->action();
			$this->helper();
			$this->admin();
			$this->customizer();
			$this->block();
		}

		/**
		 * Get the Enqueue component.
		 *
		 * @return simpa\Enqueue
		 */
		public function enqueue() {

			if ( empty( $this->classes['enqueue'] ) ) {

				$this->classes['enqueue'] = new simpa\Enqueue();

			}

			return $this->classes['enqueue'];
		}

		/**
		 * Get the Shortcode component.
		 *
		 * @return simpa\Shortcode
		 */
		public function shortcode() {

			if ( empty( $this->classes['shortcode'] ) ) {

				$this->classes['shortcode'] = new simpa\Shortcode();
			}

			return $this->classes['shortcode'];
		}

		/**
		 * Get the Action component.
		 *
		 * @return simpa\Action
		 */
		public function action() {

			if ( empty( $this->classes['action'] ) ) {

				$this->classes['action'] = new simpa\Action();

			}

			return $this->classes['action'];
		}

		/**
		 * Get the Helper component.
		 *
		 * @return simpa\Helper
		 */
		public function helper() {

			if ( empty( $this->classes['helper'] ) ) {

				$this->classes['helper'] = new simpa\Helper();

			}

			return $this->classes['helper'];
		}

		/**
		 * Get the Admin component.
		 *
		 * @return simpa\admin\Admin
		 */
		public function admin() {

			if ( empty( $this->classes['admin'] ) ) {

				$this->classes['admin'] = new simpa\admin\Admin();

			}

			return $this->classes['admin'];
		}

		/**
		 * Get the Block component.
		 *
		 * @return simpa\Block
		 */
		public function block() {

			if ( empty( $this->classes['block'] ) ) {

				$this->classes['block'] = new simpa\Block();

			}

			return $this->classes['block'];
		}

		/**
		 * Get the Customizer component.
		 *
		 * @return simpa\admin\Customizer
		 */
		public function customizer() {

			if ( empty( $this->classes['customizer'] ) ) {

				$this->classes['customizer'] = new simpa\admin\Customizer();

			}

			return $this->classes['customizer'];
		}

		/**
		 * Include a template. Looks in the child theme, then the parent theme (yourtheme/simple-photo-album/{$template}.php), then the plugin.
		 *
		 * @param string $template Template name, e.g. 'album' or 'admin/metabox/gallery'.
		 * @param array  $args     Variables made available to the template.
		 */
		public function get_template_part( $template, $args = array() ) {

			if ( ! empty( $args ) ) {
				/*
				 * Templates (including theme overrides made for 1.2.x) expect plain
				 * variables like $data, $photos and $id. EXTR_SKIP prevents args from
				 * overwriting $template / $path.
				 */
				extract( $args, EXTR_SKIP ); // phpcs:ignore WordPress.PHP.DontExtract.extract_extract
			}

			/* Resolved once per template and request (photo-item.php runs once per photo). */
			if ( isset( $this->template_paths[ $template ] ) ) {
				$path = $this->template_paths[ $template ];
			} else {
				$path = trailingslashit( get_stylesheet_directory() ) . 'simple-photo-album/' . $template . '.php';

				/* 1.3.0: also look in the parent theme */
				if ( ! file_exists( $path ) ) {
					$path = trailingslashit( get_template_directory() ) . 'simple-photo-album/' . $template . '.php';
				}

				if ( ! file_exists( $path ) ) {
					$path = SIMPLE_PHOTO_ALBUM_PATH . 'templates/' . $template . '.php';
				}

				$this->template_paths[ $template ] = $path;
			}

			$path = apply_filters( 'simple_photo_album_template', $path, $template );

			if ( $path && file_exists( $path ) ) {
				include $path;
			}
		}
	}

}


/*
	 * @calls Simple_Photo_Album::autoload()
	* Autoload class files
 */

spl_autoload_register( array( 'Simple_Photo_Album', 'autoload' ) );


	/*
	 *@return Simple_Photo_Album instance
 */

if ( ! function_exists( 'simple_photo_album' ) ) {

	/**
	 * Access the plugin, e.g. simple_photo_album()->helper().
	 *
	 * @return Simple_Photo_Album
	 */
	function simple_photo_album() {

		return Simple_Photo_Album::instance();
	}

}

simple_photo_album();
