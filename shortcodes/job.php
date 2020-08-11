<?php
/**
 * structured-content
 * job.php
 *
 *
 * @category Production
 * @author anl
 * @package  Default
 * @date     2019-05-27 01:49
 * @license  http://structured-content.com/license.txt structured-content License
 * @version  GIT: 1.0
 * @link     https://structured-content.com/
 */
?>
<?php if ( ! isset( $atts['html'] ) || $atts['html'] === 'true' ) : ?>
    <section class="<?= ( empty( $atts['css_class'] ) ) ? 'sc_fs_job sc_card' : $atts['css_class']; ?>">
		<?php
		echo $atts['headline_open_tag'];
		echo esc_attr( $atts['title'] );
		echo $atts['headline_close_tag'];
		?>
        <p>
			<?= htmlspecialchars_decode( do_shortcode( $content ) ); ?>
        </p>
        <div class="sc_row">
            <div class="sc_grey-box">
                <div class="sc_box-label">
					<?= __( 'Company', 'structured-content' ) ?>
                </div>
                <div class="sc_company">
                    <div class="sc_company-infos">
                        <div class="sc_input-group">
                            <div class="sc_input-label">
								<?= __( 'Name', 'structured-content' ) ?>
                            </div>
                            <div class="wp-block-structured-content-job__companyName">
								<?= $atts['company_name'] ?>
                            </div>
                        </div>
                        <div class="sc_input-group">
                            <div class="sc_input-label">
								<?= __( 'Same as (Website / Social Media)', 'structured-content' ) ?>
                            </div>
                            <div class="wp-block-structured-content-job__sameAs">
                                <a href="<?= $atts['same_as'] ?>"><?= $atts['same_as'] ?></a>
                            </div>
                        </div>
                    </div>
					<?php if ( ! empty( $atts['logo_id'] ) ) : ?>
                        <div class="sc_company-logo">
                            <div class="sc_input-group">
                                <div class="sc_input-label">
									<?= __( 'Logo', 'structured-content' ) ?>
                                </div>
                                <div>
                                    <figure class="sc_company-logo-wrapper">
                                        <a href="<?= $atts['logo_url']; ?>" title="<?= $atts['logo_alt']; ?>">
                                            <img src="<?= $atts['thumbnail_url']; ?>" alt="<?= $atts['logo_alt']; ?>"/>
                                        </a>
                                        <meta content="<?= $atts['logo_url'] ?>">
                                        <meta content="<?= $atts['logo_size'][0]; ?>">
                                        <meta content="<?= $atts['logo_size'][1]; ?>">
                                    </figure>
                                </div>
                            </div>
                        </div>
					<?php endif; ?>
                </div>
            </div>
            <div class="sc_grey-box">
                <div class="sc_box-label">
					<?= __( 'Job Location', 'structured-content' ) ?>
                </div>
                <div class="sc_input-group">
                    <div class="sc_input-label">
						<?= __( 'Street', 'structured-content' ) ?>
                    </div>
                    <div class="wp-block-structured-content-job__streetAddress">
						<?= $atts['street_address'] ?>
                    </div>
                </div>
                <div class="sc_row">
                    <div class="sc_input-group">
                        <div class="sc_input-label">
							<?= __( 'Postal Code', 'structured-content' ) ?>
                        </div>
                        <div class="wp-block-structured-content-job__postalCode">
							<?= $atts['postal_code'] ?>
                        </div>
                    </div>
                    <div class="sc_input-group">
                        <div class="sc_input-label">
							<?= __( 'Locality', 'structured-content' ) ?>
                        </div>
                        <div class="wp-block-structured-content-job__addressLocality">
							<?= $atts['address_locality'] ?>
                        </div>
                    </div>
                </div>
                <div class="sc_row">
                    <div class="sc_input-group">
                        <div class="sc_input-label">
							<?= __( 'Country ISO Code', 'structured-content' ) ?>
                        </div>
                        <div class="wp-block-structured-content-job__addressCountry">
							<?= $atts['address_country'] ?>
                        </div>
                    </div>
                    <div class="sc_input-group">
                        <div class="sc_input-label">
							<?= __( 'Region ISO Code', 'structured-content' ) ?>
                        </div>
                        <div class="wp-block-structured-content-job__addressRegion">
							<?= $atts['address_region'] ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="sc_row">
            <div class="sc_grey-box">
                <div class="sc_box-label">
					<?= __( 'Salary', 'structured-content' ) ?>
                </div>
                <div class="sc_input-group">
                    <div class="sc_input-label">
						<?= __( 'Unit', 'structured-content' ); ?>
                    </div>
                    <div class="wp-block-structured-content-job__baseSalary">
						<?php
						switch ( $atts['base_salary'] ) :
							case 'HOUR' :
								echo __( 'Hourly', 'structured-content' );
								break;
							case 'DAY' :
								echo __( 'Daily', 'structured-content' );
								break;
							case 'WEEK' :
								echo __( 'Weekly', 'structured-content' );
								break;
							case 'MONTH' :
								echo __( 'Monthly', 'structured-content' );
								break;
							case 'YEAR' :
								echo __( 'Yearly', 'structured-content' );
								break;
						endswitch;
						?>
                    </div>
                </div>
                <div class="sc_row">
                    <div class="sc_input-group">
                        <div class="sc_input-label">
							<?= __( 'Currency ISO Code', 'structured-content' ) ?>
                        </div>
                        <div class="wp-block-structured-content-job__currency">
							<?= $atts['currency_code'] ?>
                        </div>
                    </div>
                    <div class="sc_input-group">
                        <div class="sc_input-label">
							<?= __( 'Value', 'structured-content' ) ?>
                        </div>
                        <div class="wp-block-structured-content-job__currency">
							<?= number_format_i18n( $atts['quantitative_value'] ?: 0, 2 ); ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="sc_grey-box">
                <div class="sc_box-label">
					<?= __( 'Job Meta', 'structured-content' ) ?>
                </div>
                <div class="sc_input-group">
                    <div class="sc_input-label">
						<?= __( 'Employment Type', 'structured-content' ) ?>
                    </div>
                    <div class="wp-block-structured-content-job__employmentType">
						<?php
						switch ( $atts['employment_type'] ) :
							case 'FULL_TIME' :
								echo __( 'Full Time', 'structured-content' );
								break;
							case 'PART_TIME' :
								echo __( 'Part Time', 'structured-content' );
								break;
							case 'CONTRACTOR' :
								echo __( 'Contractor', 'structured-content' );
								break;
							case 'TEMPORARY' :
								echo __( 'Temporary', 'structured-content' );
								break;
							case 'INTERN' :
								echo __( 'Intern', 'structured-content' );
								break;
							case 'VOLUNTEER' :
								echo __( 'Volunteer', 'structured-content' );
								break;
							case 'PER_DIEM' :
								echo __( 'Per Diem', 'structured-content' );
								break;
							case 'OTHER' :
								echo __( 'Other', 'structured-content' );
								break;
						endswitch;
						?>
                    </div>
                </div>
                <div class="sc_input-group">
                    <div class="sc_input-label">
						<?= __( 'Valid Through', 'structured-content' ) ?>
                    </div>
                    <div class="wp-block-structured-content-job__validThrough">
						<?= date( 'd.m.Y', strtotime( $atts['valid_through'] ) ); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>
<script type="application/ld+json">
  {
		"@context" : "http://schema.org/",
		"@type" : "JobPosting",
		"title" : "<?= $atts['title'] ?>",
		"description" : "<?= str_replace( '"', '\"', $content ); ?>",
		"datePosted" : "<?= get_the_date( 'c', get_the_ID() ); ?>",
		"validThrough" : "<?= date_i18n( 'c', strtotime( $atts['valid_through'] ) ) ?>",
		"employmentType" : "<?= $atts['employment_type'] ?>",
		"hiringOrganization" : {
			"@type" : "Organization",
			"name" : "<?= $atts['company_name'] ?>",
			"sameAs" : "<?= $atts['same_as'] ?>"
            <?php if ( $atts['logo_id'] ) : ?>
            ,"logo" : "<?= wp_get_attachment_url( $atts['logo_id'] ) ?>"
            <?php endif; ?>
		},
		"jobLocation" : { "@type" : "Place",
			"address" : {
				"@type" : "PostalAddress",
				"streetAddress" : "<?= $atts['street_address'] ?>",
				"addressLocality" : "<?= $atts['address_locality'] ?>",
				"addressRegion" : "<?= $atts['address_region'] ?>",
				"postalCode" : "<?= $atts['postal_code'] ?>",
				"addressCountry": "<?= $atts['address_country'] ?>"
			}
		}
        <?php if ( $atts['currency_code'] && $atts['quantitative_value'] && $atts['base_salary'] ) : ?>
		,"baseSalary": {
			"@type": "MonetaryAmount",
			"currency": "<?= $atts['currency_code'] ?>",
			"value": {
				"@type": "QuantitativeValue",
				"value": <?= number_format( $atts['quantitative_value'], 2, '.', '' ) ?>,
				"unitText": "<?= $atts['base_salary'] ?>"
			}
		}
        <?php endif; ?>
	}

</script>
