<?php
/**
 * structuredcontent
 * person.php
 *
 *
 * @category Production
 * @author anl
 * @package  Default
 * @date     2019-07-13 00:49
 * @license  http://structuredcontent.com/license.txt structuredcontent License
 * @version  GIT: 1.0
 * @link     https://structuredcontent.com/
 */
?>
<?php if ( ! isset( $atts['html'] ) || $atts['html'] === 'true' ) : ?>
    <section class="<?= ( empty( $atts['css_class'] ) ) ? 'sc_fs_person sc_card' : $atts['css_class']; ?>">
        <div class="sc_row">
            <div class="sc_grey-box">
                <div class="sc_box-label">
					<?= __( 'Personal', 'structured-content' ) ?>
                </div>
                <div class="sc_company">
                    <div class="sc_person-infos">
                        <div class="sc_input-group">
                            <div class="sc_input-label">
								<?= __( 'Name', 'structured-content' ) ?>
                            </div>
                            <div class="wp-block-structured-content-person__personName">
								<?= $atts['person_name'] ?>
                            </div>
                        </div>
                        <div class="sc_input-group">
                            <div class="sc_input-label">
								<?= __( 'Job Title', 'structured-content' ) ?>
                            </div>
                            <div class="wp-block-structured-content-person__jobTitle">
								<?= $atts['job_title'] ?>
                            </div>
                        </div>
                    </div>
					<?php if ( ! empty( $atts['image_url'] ) ) : ?>
                        <div class="sc_person-image">
                            <div class="sc_input-group">
                                <div class="sc_input-label">
									<?= __( 'Image', 'structured-content' ) ?>
                                </div>
                                <div>
                                    <figure class="sc_person-image-wrapper">
                                        <a href="<?= $atts['image_url']; ?>" title="<?= $atts['image_alt']; ?>">
                                            <img src="<?= $atts['thumbnail_url']; ?>" alt="<?= $atts['image_alt']; ?>"/>
                                        </a>
                                        <meta content="<?= $atts['image_url'] ?>">
                                        <meta content="<?= $atts['image_size'][0]; ?>">
                                        <meta content="<?= $atts['image_size'][1]; ?>">
                                    </figure>
                                </div>
                            </div>
                        </div>
					<?php endif; ?>
                </div>
            </div>
            <div class="sc_grey-box">
                <div class="sc_box-label">
					<?= __( 'Contact', 'structured-content' ) ?>
                </div>
                <div class="sc_input-group">
                    <div class="sc_input-label">
						<?= __( 'E-Mail', 'structured-content' ) ?>
                    </div>
                    <div class="wp-block-structured-content-person__email">
                        <a href="mailto:<?= $atts['email'] ?>"><?= $atts['email'] ?></a>
                    </div>
                </div>
                <div class="sc_input-group">
                    <div class="sc_input-label">
						<?= __( 'URL', 'structured-content' ) ?>
                    </div>
                    <div class="wp-block-structured-content-person__url">
                        <a href="<?= $atts['url'] ?>"><?= $atts['url'] ?></a>
                    </div>
                </div>
                <div class="sc_input-group">
                    <div class="sc_input-label">
						<?= __( 'Telephone', 'structured-content' ) ?>
                    </div>
                    <div class="wp-block-structured-content-person__telephone">
                        <a href="tel:<?= $atts['telephone'] ?>"><?= $atts['telephone'] ?></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="sc_row">
            <div class="sc_grey-box">
                <div class="sc_box-label">
					<?= __( 'Address', 'structured-content' ) ?>
                </div>
                <div class="sc_input-group">
                    <div class="sc_input-label">
						<?= __( 'Street', 'structured-content' ) ?>
                    </div>
                    <div class="wp-block-structured-content-person__streetAddress">
						<?= $atts['street_address'] ?>
                    </div>
                </div>
                <div class="sc_row">
                    <div class="sc_input-group">
                        <div class="sc_input-label">
							<?= __( 'Postal Code', 'structured-content' ) ?>
                        </div>
                        <div class="wp-block-structured-content-person__postalCode">
							<?= $atts['postal_code'] ?>
                        </div>
                    </div>
                    <div class="sc_input-group">
                        <div class="sc_input-label">
							<?= __( 'Locality', 'structured-content' ) ?>
                        </div>
                        <div class="wp-block-structured-content-person__addressLocality">
							<?= $atts['address_locality'] ?>
                        </div>
                    </div>
                </div>
                <div class="sc_row">
                    <div class="sc_input-group">
                        <div class="sc_input-label">
							<?= __( 'Country ISO Code', 'structured-content' ) ?>
                        </div>
                        <div class="wp-block-structured-content-person__addressCountry">
							<?= $atts['address_country'] ?>
                        </div>
                    </div>
                    <div class="sc_input-group">
                        <div class="sc_input-label">
							<?= __( 'Region ISO Code', 'structured-content' ) ?>
                        </div>
                        <div class="wp-block-structured-content-person__addressRegion">
							<?= $atts['address_region'] ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="sc_grey-box">
                <div class="sc_box-label">
					<?= __( 'Colleague', 'structured-content' ) ?>
                </div>
                <div class="sc_input-group">
                    <div class="sc_input-label">
						<?= __( 'URL', 'structured-content' ) ?>
                    </div>
                    <div class="wp-block-structured-content-person__colleague_url">
                        <ul>
							<?php if ( isset( $atts['links'] ) && ! empty( $atts['links'] ) ) {
								foreach ( $atts['links'] as $url ) { ?>
                                    <li><a href="<?= $url ?>"><?= $url ?></a></li>
								<?php }
							} ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="sc_row">
			<?php if ( isset( $atts['works_for_name'] ) ) { ?>
                <div class="sc_grey-box">
                    <div class="sc_box-label">
						<?= __( 'Work', 'structured-content' ) ?>
                    </div>
                    <div class="sc_input-group">
                        <div class="sc_input-label">
							<?= __( 'Organisation Name', 'structured-content' ) ?>
                        </div>
                        <div class="wp-block-structured-content-person__workName">
							<?= $atts['works_for_name'] ?>
                        </div>
                    </div>
					<?php if ( isset( $atts['works_for_alt'] ) ) { ?>
                        <div class="sc_input-group">
                            <div class="sc_input-label">
								<?= __( 'Alternate Name', 'structured-content' ) ?>
                            </div>
                            <div class="wp-block-structured-content-person__workAlt">
								<?= $atts['works_for_alt'] ?>
                            </div>
                        </div>
					<?php } ?>
					<?php if ( isset( $atts['works_for_url'] ) || $atts['works_for_logo'] ) { ?>
                        <div class="sc_row">
							<?php if ( isset( $atts['works_for_url'] ) ) { ?>
                                <div class="sc_input-group">
                                    <div class="sc_input-label">
										<?= __( 'Url', 'structured-content' ) ?>
                                    </div>
                                    <div class="wp-block-structured-content-person__workURL">
                                        <a href="<?= $atts['works_for_url'] ?>"><?= $atts['works_for_url'] ?></a>
                                    </div>
                                </div>
							<?php } ?>
							<?php if ( isset( $atts['works_for_logo'] ) ) { ?>
                                <div class="sc_input-group">
                                    <div class="sc_input-label">
										<?= __( 'Logo', 'structured-content' ) ?>
                                    </div>
                                    <div class="wp-block-structured-content-person__workLogo">
                                        <figure class="sc_person-image-wrapper">
                                            <a href="<?= $atts['works_for_logo']; ?>" title="<?= $atts['works_for_name']; ?>">
                                                <img src="<?= $atts['works_for_logo'] ?>" alt="<?= $atts['works_for_name'] ?>">
                                            </a>
                                        </figure>

                                    </div>
                                </div>
							<?php } ?>
                        </div>
					<?php } ?>
                </div>
			<?php } ?>
            <div class="sc_grey-box">
                <div class="sc_box-label">
					<?= __( 'Same as', 'structured-content' ) ?>
                </div>
                <div class="sc_input-group">
                    <div class="sc_input-label">
						<?= __( 'URL', 'structured-content' ) ?>
                    </div>
                    <div class="wp-block-structured-content-person__samAs_url">
                        <ul>
							<?php if ( isset( $atts['same_as'] ) && ! empty( $atts['same_as'] ) ) {
								foreach ( $atts['same_as'] as $url ) { ?>
                                    <li><a href="<?= $url ?>"><?= $url ?></a></li>
								<?php }
							} ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>
<script type="application/ld+json">
    {
        "@context": "http://schema.org",
        "@type": "Person",
        "address" : {
            "@type" : "PostalAddress",
            "streetAddress" : "<?= $atts['street_address'] ?>",
            "addressLocality" : "<?= $atts['address_locality'] ?>",
            "addressRegion" : "<?= $atts['address_region'] ?>",
            "postalCode" : "<?= $atts['postal_code'] ?>",
            "addressCountry": "<?= $atts['address_country'] ?>"
        },
        "colleague": [
            <?php if ( isset( $atts['links'] ) && ! empty( $atts['links'] ) ) {
		foreach ( $atts['links'] as $link => $url ) :
			echo '"' . $url . '"';
			echo $link !== count( $atts['links'] ) - 1 ? ", \n" : " \n";
		endforeach;
	} ?>
        ],
        "email": "mailto:<?= $atts['email']; ?>",
        "image": "<?= wp_get_attachment_url( $atts['image_id'] ) ?>",
        "jobTitle": "<?= $atts['job_title']; ?>",
        "name": "<?= $atts['person_name']; ?>",
        "telephone": "<?= $atts['telephone']; ?>",
        "url": "<?= $atts['url']; ?>"
        <?php if ( isset( $atts['same_as'] ) && ! empty( $atts['same_as'] ) ) { ?>
        ,"sameAs" : [
            <?php foreach ( $atts['same_as'] as $link => $url ) :
		echo '"' . $url . '"';
		echo $link !== count( $atts['same_as'] ) - 1 ? ", \n" : " \n";
	endforeach; ?>
        ]
        <?php } ?>
        <?php if ( isset( $atts['works_for_name'] ) ) { ?>
        ,"worksFor": {
            "@type": "Organization",
            "name": "<?= $atts['works_for_name'] ?>"
            <?php if ( isset( $atts['works_for_alt'] ) ) { ?>,"alternateName": "<?= $atts['works_for_alt'] ?>"<?php } ?>
		<?php if ( isset( $atts['works_for_url'] ) ) { ?>,"url": "<?= $atts['works_for_url'] ?>"<?php } ?>
		<?php if ( isset( $atts['works_for_logo'] ) ) { ?>,"logo": "<?= $atts['works_for_logo'] ?>"<?php } ?>
          }
        <?php } ?>
    }




</script>
