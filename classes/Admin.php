<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @package    StructuredContent
 * @subpackage StructuredContent/admin
 */

namespace StructuredContentPlugin;

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    StructuredContent
 * @subpackage StructuredContent/admin
 */
class Admin {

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
  private $default_values;
  private $default_values_setting_name;

  /**
   * Initialize the class and set its properties.
   *
   * @param      string    $plugin_name       The name of this plugin.
   * @param      string    $version    The version of this plugin.
   */
  public function __construct($plugin_name, $version) {

    $this->plugin_name = $plugin_name;
    $this->version = $version;
    $this->default_values_setting_name = $this->plugin_name . "_defaults";
    $this->default_values = array(
        'sc_fs_faq' => array(
            'headline' => 'h2'
        )
    );
  }

  /**
   * Register the stylesheets for the admin area.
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
    wp_enqueue_style('jquery-ui', 'https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css', array(), '1.12.1', 'all');
    wp_enqueue_style($this->plugin_name, STRUCTURED_CONTENT_PLUGIN_URL . '/dist/structured-content-admin.css', array(), $this->version, 'all');
    wp_enqueue_style($this->plugin_name . '-editor-css', STRUCTURED_CONTENT_PLUGIN_URL . '/dist/blocks.editor.build.css', array(), $this->version, 'all');
    wp_enqueue_style($this->plugin_name . '-style-css', STRUCTURED_CONTENT_PLUGIN_URL . '/dist/blocks.style.build.css', array(), $this->version, 'all');
  }

  /**
   * Register the JavaScript for the admin area.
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
    wp_register_script($this->plugin_name, STRUCTURED_CONTENT_PLUGIN_URL . '/dist/structured-content-admin.js', array('jquery'), $this->version, false);
    wp_enqueue_script('jquery-ui-dialog');
    // transfer the default values to javascript using the localize method
    wp_localize_script($this->plugin_name, 'structured_content_option_values', $this->default_values);
    wp_enqueue_script($this->plugin_name);
  }

  /**
   * 
   * @param array $plugin_array
   * @return array
   */
  public function enqueue_mce_plugin_scripts($plugin_array) {
    $plugin_array['structured-content'] = STRUCTURED_CONTENT_PLUGIN_URL . '/dist/tinymce-plugin.js';
    return $plugin_array;
  }

  public function register_mce_buttons($buttons) {
    array_push($buttons, 'separator', 'structured-content');
    return $buttons;
  }

  function getDefault_values_setting_name() {
    return $this->default_values_setting_name;
  }

  /**
   * Getter for access to the default values for the shortcode attributes.
   * @return array
   */
  public function getDefault_values() {
    return $this->default_values;
  }

  function gutenberg_block_assets() {
    
  }

  function gutenberg_editor_assets() {
    // Scripts.
    wp_enqueue_script(
            'structured-content-cgb-block-js', // Handle.
            plugins_url('/dist/blocks.build.js', dirname(__FILE__)), // Block.build.js: We register the block here. Built with Webpack.
            array('wp-blocks', 'wp-i18n', 'wp-element'), // Dependencies, defined above.
            // filemtime( plugin_dir_path( __DIR__ ) . 'dist/blocks.build.js' ), // Version: filemtime — Gets file modification time.
            true // Enqueue the script in the footer.
    );
  }

}
