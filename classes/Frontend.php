<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @package    StructuredContent
 * @subpackage StructuredContent/public
 */

namespace StructuredContentPlugin;

use StructuredContentPlugin\Shortcodes;

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    StructuredContent
 * @subpackage StructuredContent/public
 */
class Frontend {

  /**
   * The ID of this plugin.
   *
   * @access   private
   * @var      string    $plugin_name    The ID of this plugin.
   */
  private $plugin_name;

  /**
   * The version of this plugin.
   *
   * @access   private
   * @var      string    $version    The current version of this plugin.
   */
  private $version;

  /**
   * Initialize the class and set its properties.
   *
   * @param      string    $plugin_name       The name of the plugin.
   * @param      string    $version    The version of this plugin.
   */
  public function __construct($plugin_name, $version) {
	  global $shortcode_tags;
    $this->plugin_name = $plugin_name;
    $this->version = $version;

	 add_shortcode('sc_fs_faq', [new Shortcodes\sc_fs_faq(), 'shortcode_cb'] );
  }

  /**
   * Register the stylesheets for the public-facing side of the site.
   *
   */
  public function enqueue_styles() {

    /**
     * This function is provided for demonstration purposes only.
     *
     * An instance of this class should be passed to the run() function
     * defined in Loader as all of the hooks are defined
     * in that particular class.
     *
     * The Loader will then create the relationship
     * between the defined hooks and the functions defined in this
     * class.
     */
    wp_enqueue_style($this->plugin_name, STRUCTURED_CONTENT_PLUGIN_URL . 'dist/structured-content-public.css', array(), $this->version, 'all');
    wp_enqueue_style($this->plugin_name . '-style-css', STRUCTURED_CONTENT_PLUGIN_URL . 'dist/blocks.style.build.css', array(), $this->version, 'all');
  }

  /**
   * Register the JavaScript for the public-facing side of the site.
   *
   */
  public function enqueue_scripts() {

    /**
     * This function is provided for demonstration purposes only.
     *
     * An instance of this class should be passed to the run() function
     * defined in Loader as all of the hooks are defined
     * in that particular class.
     *
     * The Loader will then create the relationship
     * between the defined hooks and the functions defined in this
     * class.
     */
    wp_enqueue_script($this->plugin_name, STRUCTURED_CONTENT_PLUGIN_URL . 'dist/structured-content-public.js', array('jquery'), $this->version, false);
  }

}
