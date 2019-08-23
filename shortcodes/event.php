<?php
/**
 * structuredcontent
 * event.php
 *
 *
 * @category Production
 * @author anl
 * @package  Default
 * @date     2019-06-26 22:10
 * @license  http://structuredcontent.com/license.txt structuredcontent License
 * @version  GIT: 1.0
 * @link     https://structuredcontent.com/
 */ ?>

<?php if ( ! isset( $atts['html'] ) || $atts['html'] === 'true' ) : ?>
    <section class="<?php echo ( empty( $atts['css_class'] ) ) ? 'sc_fs_event sc_card' : $atts['css_class']; ?>">
		<?php
		echo $atts['headline_open_tag'];
		echo esc_attr( $atts['title'] );
		echo $atts['headline_close_tag'];
		?>
		<?php if ( ! empty( $atts['image_id'] ) ) : ?>
            <figure>
                <a href="<?php echo $atts['img_url']; ?>" title="<?php echo $atts['img_alt']; ?>">
                    <img src="<?php echo $atts['thumbnail_url']; ?>" alt="<?php echo $atts['img_alt']; ?>"/>
                </a>
                <meta content="<?php echo $atts['img_url'] ?>">
                <meta content="<?php echo $atts['img_size'][0]; ?>">
                <meta content="<?php echo $atts['img_size'][1]; ?>">
            </figure>
		<?php endif; ?>
        <p>
			<?php echo htmlspecialchars_decode( do_shortcode( $content ) ); ?>
        </p>
        <div class="sc-row">
            <div class="sc-grey-box">
                <div class="sc-box-label">
					<?php echo __( 'Event Meta', 'structured-content' ) ?>
                </div>
                <div class="sc-company">
                    <div class="sc-company-infos">
                        <div class="sc-input-group">
                            <div class="sc-input-label">
								<?php echo __( 'Name', 'structured-content' ) ?>
                            </div>
                            <div class="wp-block-structured-content-event__location">
								<?php echo $atts['event_location'] ?>
                            </div>
                        </div>
                        <div class="sc-input-group">
                            <div class="sc-input-label">
								<?php echo __( 'Start Date', 'structured-content' ) ?>
                            </div>
                            <div class="wp-block-structured-content-event__sameAs">
								<?php echo date( 'd.m.Y H:i', strtotime( $atts['start_date'] ) ) ?>
                            </div>
                        </div>
                        <div class="sc-input-group">
                            <div class="sc-input-label">
								<?php echo __( 'End Date', 'structured-content' ) ?>
                            </div>
                            <div class="wp-block-structured-content-event__sameAs">
								<?php echo date( 'd.m.Y H:i', strtotime( $atts['end_date'] ) ) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="sc-grey-box">
                <div class="sc-box-label">
					<?php echo __( 'EVENT Location', 'structured-content' ) ?>
                </div>
                <div class="sc-input-group">
                    <div class="sc-input-label">
						<?php echo __( 'Street', 'structured-content' ) ?>
                    </div>
                    <div class="wp-block-structured-content-event__streetAddress">
						<?php echo $atts['street_address'] ?>
                    </div>
                </div>
                <div class="sc-row">
                    <div class="sc-input-group">
                        <div class="sc-input-label">
							<?php echo __( 'Postal Code', 'structured-content' ) ?>
                        </div>
                        <div class="wp-block-structured-content-event__postalCode">
							<?php echo $atts['postal_code'] ?>
                        </div>
                    </div>
                    <div class="sc-input-group">
                        <div class="sc-input-label">
							<?php echo __( 'Locality', 'structured-content' ) ?>
                        </div>
                        <div class="wp-block-structured-content-event__addressLocality">
							<?php echo $atts['address_locality'] ?>
                        </div>
                    </div>
                </div>
                <div class="sc-row">
                    <div class="sc-input-group">
                        <div class="sc-input-label">
							<?php echo __( 'Country ISO Code', 'structured-content' ) ?>
                        </div>
                        <div class="wp-block-structured-content-event__addressCountry">
							<?php echo $atts['address_country'] ?>
                        </div>
                    </div>
                    <div class="sc-input-group">
                        <div class="sc-input-label">
							<?php echo __( 'Region ISO Code', 'structured-content' ) ?>
                        </div>
                        <div class="wp-block-structured-content-event__addressRegion">
							<?php echo $atts['address_region'] ?>
                        </div>
                    </div>
                </div>
	            <?php if ( $atts['currency_code'] && $atts['price'] ) : ?>
                    <div class="sc-row">
                        <div class="sc-input-group">
                            <div class="sc-input-label">
                                <?php echo __( 'Currency ISO Code', 'structured-content' ) ?>
                            </div>
                            <div class="wp-block-structured-content-event__currency">
                                <?php echo $atts['currency_code'] ?>
                            </div>
                        </div>
                        <div class="sc-input-group">
                            <div class="sc-input-label">
                                <?php echo __( 'Price', 'structured-content' ) ?>
                            </div>
                            <div class="wp-block-structured-content-event__price">
                                <?php echo number_format_i18n( $atts['price'], 2) ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Event",
        "name": "<?php echo $atts['title'] ?>",
        "startDate": "<?php echo $atts['start_date'] ?>",
        "endDate": "<?php echo $atts['end_date'] ?>",
        "location": {
            "@type": "Place",
            "name": "<?php echo $atts['event_location'] ?>",
            "address": {
                "@type": "PostalAddress",
                "streetAddress" : "<?php echo $atts['street_address'] ?>",
				"addressLocality" : "<?php echo $atts['address_locality'] ?>",
				"postalCode" : "<?php echo $atts['postal_code'] ?>",
				"addressRegion" : "<?php echo $atts['address_region'] ?>",
				"addressCountry": "<?php echo $atts['address_country'] ?>"
            }
        },
      <?php if ( $atts['image_id'] ) : ?>
            "image" : ["<?php echo wp_get_attachment_url( $atts['image_id'] ) ?>"],
    <?php endif; ?>
    <?php if ( $atts['currency_code'] && $atts['price'] ) : ?>
        "offers": {
            "@type": "Offer",
            "price": "<?php echo number_format( $atts['price'], 2, '.', '' ) ?>",
            "priceCurrency": "<?php echo $atts['currency_code'] ?>"
        },
    <?php endif; ?>
        "description": "<?php echo str_replace( '"', '\"', $content ); ?>"
    }
</script>
