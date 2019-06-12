<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace StructuredContentPlugin\Shortcodes;

/**
 * Description of sc_fs_faq
 *
 * @author post
 */
class sc_fs_faq {

	public function shortcode_cb( $atts, $content = NULL ) {

		$merged_atts = shortcode_atts(
			array(
				'css_class' => '',
				'headline'  => 'h2',
				'img'       => 0,
				'img_alt'   => '',
				'question'  => '',
				'answer'    => ''
			), $atts );

		if ( ! empty( $merged_atts[ 'img' ] ) ) {
			$image_id       = intval( $merged_atts[ 'img' ] );
			$image_url      = wp_get_attachment_url( $image_id );
			$image_thumburl = wp_get_attachment_image_url( $image_id, array( 150, 150 ) );
			$image_meta     = wp_get_attachment_metadata( $image_id );
			//var_dump($image_meta);
			if ( $image_thumburl !== FALSE && $image_meta !== FALSE && $image_url !== FALSE ) {
				$merged_atts[ 'img_url' ]       = $image_url;
				$merged_atts[ 'thumbnail_url' ] = $image_thumburl;
				$merged_atts[ 'img_size' ]      = array( $image_meta[ 'width' ], $image_meta[ 'height' ] );
				if ( empty( $merged_atts[ 'img_alt' ] ) ) {
					$merged_atts[ 'img_alt' ] = get_post_meta( $image_id, '_wp_attachment_image_alt', TRUE );
				}
			} else {
				$merged_atts[ 'img' ] = 0;
			}
		}
		$merged_atts[ 'headline_open_tag' ]  = '<' . $merged_atts[ "headline" ] . ' itemprop="name text">';
		$merged_atts[ 'headline_close_tag' ] = '</' . $merged_atts[ "headline" ] . '>';

		$atts = $merged_atts;
		ob_start();
		include STRUCTURED_CONTENT_PLUGIN_PATH . 'public/partials/sc_fs_faq.php';
		$output = ob_get_contents();
		ob_end_clean();

		return $output;
	}

}
