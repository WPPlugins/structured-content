<?php

/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @package    StructuredContent
 * @subpackage StructuredContent/includes
 */

namespace StructuredContentPlugin;

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @package    StructuredContent
 * @subpackage StructuredContent/includes
 */
class StructuredContent {

  /**
   * The loader that's responsible for maintaining and registering all hooks that power
   * the plugin.
   *
   * @access   protected
   * @var      Loader    $loader    Maintains and registers all hooks for the plugin.
   */
  protected $loader;

  /**
   * The unique identifier of this plugin.
   *
   * @access   protected
   * @var      string    $plugin_name    The string used to uniquely identify this plugin.
   */
  protected $plugin_name;

  /**
   * The current version of the plugin.
   *
   * @access   protected
   * @var      string    $version    The current version of the plugin.
   */
  protected $version;
  protected static $_instance = null;

  public static function instance(): StructuredContent {
    if (null === self::$_instance) {
      self::$_instance = new self;
    }
    return self::$_instance;
  }

  /**
   * Define the core functionality of the plugin.
   *
   * Set the plugin name and the plugin version that can be used throughout the plugin.
   * Load the dependencies, define the locale, and set the hooks for the admin area and
   * the public-facing side of the site.
   *
   */
  protected function __construct() {
    if (defined('STRUCTURED_CONTENT_VERSION')) {
      $this->version = STRUCTURED_CONTENT_VERSION;
    } else {
      $this->version = '1.0.0';
    }


    $this->plugin_name = STRUCTURED_CONTENT_NAME;

    $this->load_dependencies();
    $this->set_locale();
    $this->define_admin_hooks();
    $this->define_public_hooks();
  }

  /**
   * Load the required dependencies for this plugin.
   *
   * Include the following files that make up the plugin:
   *
   * - Loader. Orchestrates the hooks of the plugin.
   * - I18n. Defines internationalization functionality.
   * - Admin. Defines all hooks for the admin area.
   * - Frontend. Defines all hooks for the public side of the site.
   *
   * Create an instance of the loader which will be used to register the hooks
   * with WordPress.
   *
   * @access   private
   */
  private function load_dependencies() {
    $this->loader = new Loader();
  }

  /**
   * Define the locale for this plugin for internationalization.
   *
   * Uses the I18n class in order to set the domain and to register the hook
   * with WordPress.
   *
   * @access   private
   */
  private function set_locale() {

    $plugin_i18n = new I18n();

    $this->loader->add_action('plugins_loaded', $plugin_i18n, 'load_plugin_textdomain');
  }

  /**
   * Register all of the hooks related to the admin area functionality
   * of the plugin.
   *
   * @access   private
   */
  private function define_admin_hooks() {

    $plugin_admin = new Admin($this->get_plugin_name(), $this->get_version());

    $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_styles');
    $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts');
    $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts');

    // check if WYSIWYG is enabled
    if ('true' == get_user_option('rich_editing')) {
      $this->loader->add_filter('mce_external_plugins', $plugin_admin, 'enqueue_mce_plugin_scripts', 10, 1);
      $this->loader->add_filter('mce_buttons', $plugin_admin, 'register_mce_buttons', 10, 1);
    }

    $this->loader->add_filter('enqueue_block_assets', $plugin_admin, 'gutenberg_block_assets', 10, 1);
    $this->loader->add_filter('enqueue_block_editor_assets', $plugin_admin, 'gutenberg_editor_assets', 10, 1);
  }

  /**
   * Register all of the hooks related to the public-facing functionality
   * of the plugin.
   *
   * @access   private
   */
  private function define_public_hooks() {

    $plugin_public = new Frontend($this->get_plugin_name(), $this->get_version());

    $this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_styles');
    $this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_scripts');
  }

  /**
   * Run the loader to execute all of the hooks with WordPress.
   */
  public function run() {
    $this->loader->run();
  }

  /**
   * The name of the plugin used to uniquely identify it within the context of
   * WordPress and to define internationalization functionality.
   *
   * @return    string    The name of the plugin.
   */
  public function get_plugin_name() {
    return $this->plugin_name;
  }

  /**
   * The reference to the class that orchestrates the hooks with the plugin.
   *
   * @return    Loader    Orchestrates the hooks of the plugin.
   */
  public function get_loader() {
    return $this->loader;
  }

  /**
   * Retrieve the version number of the plugin.
   *
   * @return    string    The version number of the plugin.
   */
  public function get_version() {
    return $this->version;
  }

}
