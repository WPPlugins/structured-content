<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @package           StructuredContent
 *
 * @wordpress-plugin
 * Plugin Name:       Structured Content
 * Plugin URI:        https://gitlab.com/webwirtschaft/structured-content
 * Description:       Pimp your content with some feature boxes, which labels the output with micro formats http://schema.org/
 * Version:           0.11.1
 * Author:            Gordon Böhme, Marcel Deutschel, Rene Reimann
 * Author URI:        https://gorbo.de/structured-content/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       structured-content
 * Domain Path:       /languages
 */

namespace StructuredContentPlugin;

use Requisite\Requisite;
use Requisite\Rule;
use Requisite\SPLAutoLoader;

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}


add_action( 'plugins_loaded', function(){

    define( 'STRUCTURED_CONTENT_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
    define( 'STRUCTURED_CONTENT_PLUGIN_URL', plugin_dir_url(__FILE__) );

    define( 'STRUCTURED_CONTENT_VERSION', get_file_data(__FILE__, ['Version' => 'Version',], 'plugin')['Version'] );
    define( 'STRUCTURED_CONTENT_NAME', get_file_data(__FILE__, ['Plugin Name' => 'Plugin Name',], 'plugin')['Plugin Name'] );

    $vendor = getVendorPath();

    /**
     * Load the Requisite library. Alternatively you can use composer's
     */
    $declared_classes = array_flip( get_declared_classes() );

    if( ! array_key_exists( 'Requisite\Requisite', $declared_classes ) ){

        require_once $vendor . 'dnaber/requisite/src/Requisite/Requisite.php';

        Requisite::init();

    }

    $autoloader = new SPLAutoLoader;

    $autoloader->addRule(
        new Rule\Psr4(
            __DIR__ . '/classes',
            __NAMESPACE__
        )
    );
    $autoloader->addRule(
        new Rule\Psr4(
            __DIR__ . '/classes/Shortcodes',
            __NAMESPACE__.'\\Shortcodes'
        )
    );

    /**
     * Begins execution of the plugin.
     *
     * Since everything within the plugin is registered via hooks,
     * then kicking off the plugin from this point in the file does
     * not affect the page life cycle.
     *
     * @since    1.0.0
     */
    StructuredContent::instance()->run();
    
}, 8 );

add_action( 'admin_init', __NAMESPACE__ . '\activate');

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-structured-content-activator.php
 */
function activate() {
    $v = explode('.', PHP_VERSION);
    $version = ($v[0]);

    if($version < 7){
        $error = new \WP_Error( 'broke', __( "You are using PHP < 7 (slowclap). Please update - PHP > 7.0 is required", "structured-content" ) );

        \deactivate_plugins( __FILE__ );
        wp_die($error->get_error_message());
    }
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-structured-content-deactivator.php
 */
function deactivate() {
	Deactivator::deactivate();
}


function getVendorPath(){
    $local_vendor = __DIR__ . '/vendor/';
    $vendor_path = (defined('VENDOR_PATH')) ? VENDOR_PATH : $local_vendor;

    if(is_readable($vendor_path)){
        return $vendor_path;
    }elseif(is_readable($local_vendor)){
        return $local_vendor;
    }else{
        wp_die('You have to run "composer install" at ' . __DIR__ );
    }
}
