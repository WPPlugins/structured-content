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
<?php
foreach ( $atts['elements'] as $element ) {
	if ( ! isset( $element['visible'] ) || $element['visible'] == 1 ) : ?>
        <section class="<?= ( empty( $atts['css_class'] ) ) ? 'sc_fs_event sc_card' : $atts['css_class']; ?>">
			<?php
			echo $atts['headline_open_tag'];
			echo esc_attr( $element['title'] );
			echo $atts['headline_close_tag'];
			?>
			<?php if ( ! empty( $element['image_id'] ) ) : ?>
                <figure>
                    <a href="<?= $element['img_url']; ?>" title="<?= $element['img_alt']; ?>">
                        <img src="<?= $element['thumbnail_url']; ?>" alt="<?= $element['img_alt']; ?>"/>
                    </a>
                    <meta content="<?= $element['img_url'] ?>">
                    <meta content="<?= $element['img_size'][0]; ?>">
                    <meta content="<?= $element['img_size'][1]; ?>">
                </figure>
			<?php endif; ?>
            <p>
				<?= htmlspecialchars_decode( do_shortcode( $element['description'] ) ); ?>
            </p>
            <div class="sc_row w-100">
                <div class="sc_grey-box">
                    <div class="sc_box-label">
						<?= __( 'Event Meta', 'structured-content' ) ?>
                    </div>
                    <div class="sc_company">
                        <div class="sc_company-infos">
                            <div class="sc_input-group">
                                <div class="sc_input-label">
									<?= __( 'Name', 'structured-content' ) ?>
                                </div>
                                <div class="wp-block-structured-content-event__location">
									<?= $element['event_location'] ?>
                                </div>
                            </div>
                            <div class="sc_input-group">
                                <div class="sc_input-label">
									<?= __( 'Event Status', 'structured-content' ) ?>
                                </div>
                                <div class="wp-block-structured-content-event__status">
									<?php switch ( $element['status'] ) {
										case "EventScheduled":
											echo __( 'Scheduled', 'structured-content' );
											break;
										case "EventCancelled":
											echo __( 'Cancelled', 'structured-content' );
											break;
										case "EventMovedOnline":
											echo __( 'Moved Online', 'structured-content' );
											break;
										case "EventPostponed":
											echo __( 'Postponed', 'structured-content' );
											break;
										case "EventRescheduled":
											echo __( 'Rescheduled', 'structured-content' );
											break;
									} ?>
                                </div>
                            </div>
							<?php if ( $element['status'] === 'EventRescheduled' ) { ?>
                                <div class="sc_input-group">
                                    <div class="sc_input-label">
										<?= __( 'Previous Start Date', 'structured-content' ) ?>
                                    </div>
                                    <div class="wp-block-structured-content-event__prev_start_date">
										<?= date( 'd.m.Y H:i', strtotime( $element['prev_start_date'] ) ) ?>
                                    </div>
                                </div>
							<?php } ?>
                            <div class="sc_input-group">
                                <div class="sc_input-label">
									<?= __( 'Start Date', 'structured-content' ) ?>
                                </div>
                                <div class="wp-block-structured-content-event__start_date">
									<?= date( 'd.m.Y H:i', strtotime( $element['start_date'] ) ) ?>
                                </div>
                            </div>
                            <div class="sc_input-group">
                                <div class="sc_input-label">
									<?= __( 'End Date', 'structured-content' ) ?>
                                </div>
                                <div class="wp-block-structured-content-event__end_date">
									<?= date( 'd.m.Y H:i', strtotime( $element['end_date'] ) ) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sc_grey-box">
                    <div class="sc_box-label">
						<?= __( 'Event Location', 'structured-content' ) ?>
                    </div>
                    <div class="sc_input-group">
                        <div class="sc_input-label">
							<?= __( 'Attendance Mode', 'structured-content' ) ?>
                        </div>
                        <div class="wp-block-structured-content-event__event_attendance_mode">
							<?php switch ( $element['event_attendance_mode'] ) {
								case "OfflineEventAttendanceMode":
									echo __( 'Offline', 'structured-content' );
									break;
								case "OnlineEventAttendanceMode":
									echo __( 'Online', 'structured-content' );
									break;
								case "MixedEventAttendanceMode":
									echo __( 'Mixed', 'structured-content' );
									break;
							} ?>
                        </div>
                    </div>
					<?php if ( $element['event_attendance_mode'] !== 'OfflineEventAttendanceMode' ) { ?>
                        <div class="sc_input-group">
                            <div class="sc_input-label">
								<?= __( 'URL', 'structured-content' ) ?>
                            </div>
                            <div class="wp-block-structured-content-event__online_url">
								<?= $element['online_url'] ?>
                            </div>
                        </div>
					<?php } ?>
					<?php if ( $element['event_attendance_mode'] !== 'OnlineEventAttendanceMode' ) { ?>
                        <div class="sc_input-group">
                            <div class="sc_input-label">
								<?= __( 'Street', 'structured-content' ) ?>
                            </div>
                            <div class="wp-block-structured-content-event__streetAddress">
								<?= $element['street_address'] ?>
                            </div>
                        </div>
                        <div class="sc_row">
                            <div class="sc_input-group">
                                <div class="sc_input-label">
									<?= __( 'Postal Code', 'structured-content' ) ?>
                                </div>
                                <div class="wp-block-structured-content-event__postalCode">
									<?= $element['postal_code'] ?>
                                </div>
                            </div>
                            <div class="sc_input-group">
                                <div class="sc_input-label">
									<?= __( 'Locality', 'structured-content' ) ?>
                                </div>
                                <div class="wp-block-structured-content-event__addressLocality">
									<?= $element['address_locality'] ?>
                                </div>
                            </div>
                        </div>
                        <div class="sc_row">
                            <div class="sc_input-group">
                                <div class="sc_input-label">
									<?= __( 'Country ISO Code', 'structured-content' ) ?>
                                </div>
                                <div class="wp-block-structured-content-event__addressCountry">
									<?= $element['address_country'] ?>
                                </div>
                            </div>
                            <div class="sc_input-group">
                                <div class="sc_input-label">
									<?= __( 'Region ISO Code', 'structured-content' ) ?>
                                </div>
                                <div class="wp-block-structured-content-event__addressRegion">
									<?= $element['address_region'] ?>
                                </div>
                            </div>
                        </div>
					<?php } ?>
                </div>
            </div>
            <div class="sc_row w-100">
				<?php if ( $element['currency_code'] && $element['offer_valid_from'] && $element['offer_availability'] && $element['offer_url'] ) : ?>
                    <div class="sc_grey-box">
                        <div class="sc_box-label">
							<?= __( 'Performer', 'structured-content' ) ?>
                        </div>
                        <div class="sc_input-group">
                            <div class="sc_input-label">
								<?= __( 'Type', 'structured-content' ) ?>
                            </div>
                            <div class="wp-block-structured-content-event__offer_availability">
								<?php switch ( $element['performer'] ) {
									case "PerformingGroup":
										echo __( 'Performing Group', 'structured-content' );
										break;
									case "Person":
										echo __( 'Person', 'structured-content' );
										break;
								} ?>
                            </div>
                        </div>
                        <div class="sc_input-group">
                            <div class="sc_input-label">
								<?= __( 'Name', 'structured-content' ) ?>
                            </div>
                            <div class="wp-block-structured-content-event__offer_url">
								<?= $element['performer_name'] ?>
                            </div>
                        </div>
                    </div>
				<?php endif; ?>
				<?php if ( $element['currency_code'] && $element['offer_valid_from'] && $element['offer_availability'] && $element['offer_url'] ) : ?>
                    <div class="sc_grey-box">
                        <div class="sc_box-label">
							<?= __( 'Offer', 'structured-content' ) ?>
                        </div>
                        <div class="sc_row">
                            <div class="sc_input-group">
                                <div class="sc_input-label">
									<?= __( 'Availability', 'structured-content' ) ?>
                                </div>
                                <div class="wp-block-structured-content-event__offer_availability">
									<?php switch ( $element['offer_availability'] ) {
										case "InStock":
											echo __( 'In Stock', 'structured-content' );
											break;
										case "SoldOut":
											echo __( 'Sold Out', 'structured-content' );
											break;
										case "PreOrder":
											echo __( 'Pre Order', 'structured-content' );
											break;
									} ?>
                                </div>
                            </div>
                            <div class="sc_input-group">
                                <div class="sc_input-label">
									<?= __( 'Ticket Website', 'structured-content' ) ?>
                                </div>
                                <div class="wp-block-structured-content-event__offer_url">
                                    <a href="<?= $element['offer_url'] ?>"><?= $element['offer_url'] ?></a>
                                </div>
                            </div>
                        </div>

                        <div class="sc_row">
                            <div class="sc_input-group">
                                <div class="sc_input-label">
									<?= __( 'Currency ISO Code', 'structured-content' ) ?>
                                </div>
                                <div class="wp-block-structured-content-event__currency">
									<?= $element['currency_code'] ?>
                                </div>
                            </div>
                            <div class="sc_input-group">
                                <div class="sc_input-label">
									<?= __( 'Price', 'structured-content' ) ?>
                                </div>
                                <div class="wp-block-structured-content-event__price">
									<?= number_format_i18n( $element['price'], 2 ) ?>
                                </div>
                            </div>
                        </div>
                        <div class="sc_input-group">
                            <div class="sc_input-label">
								<?= __( 'Valid From', 'structured-content' ) ?>
                            </div>
                            <div class="wp-block-structured-content-event__valid_from">
								<?= date( 'd.m.Y h:i', strtotime( $element['offer_valid_from'] ) ); ?>
                            </div>
                        </div>
                    </div>
				<?php endif; ?>
            </div>
        </section>
	<?php endif;
}

foreach ( $atts['elements'] as $element ) {	?>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Event",
        "eventStatus": "https://schema.org/<?= $element['status'] ?>",
        "eventAttendanceMode": "https://schema.org/<?= $element['event_attendance_mode'] ?>",
        "name": "<?= $element['title'] ?>",
        "startDate": "<?= date_i18n( 'c', strtotime( $element['start_date'] ) ) ?>",
        "endDate": "<?= date_i18n( 'c', strtotime( $element['end_date'] ) ) ?>",
        <?php if ( $element['event_attendance_mode'] === 'EventRescheduled' ) { ?>
        "previousStartDate": "<?= date_i18n( 'c', strtotime( $element['prev_start_date'] ) ) ?>",
        <?php } ?>
        "location":
            <?= $element['event_attendance_mode'] === 'MixedEventAttendanceMode' ? '[' : '' ?>
            <?php if ( $element['event_attendance_mode'] !== 'OfflineEventAttendanceMode' ) { ?>
                {
                "@type": "VirtualLocation",
                "url": "<?= $element['online_url'] ?>"
                }
            <?php } ?>
            <?= $element['event_attendance_mode'] === 'MixedEventAttendanceMode' ? ',' : '' ?>
            <?php if ( $element['event_attendance_mode'] !== 'OnlineEventAttendanceMode' ) { ?>
            {
            "@type": "Place",
            "name": "<?= $element['event_location'] ?>",
            "address": {
                "@type": "PostalAddress",
                "streetAddress" : "<?= $element['street_address'] ?>",
				"addressLocality" : "<?= $element['address_locality'] ?>",
				"postalCode" : "<?= $element['postal_code'] ?>",
				"addressRegion" : "<?= $element['address_region'] ?>",
				"addressCountry": "<?= $element['address_country'] ?>"
                }
            }
            <?php } ?>
            <?= $element['event_attendance_mode'] === 'MixedEventAttendanceMode' ? ']' : '' ?>
        ,
      <?php if ( ! empty( $element['image_id'] ) ): ?>
            "image" : ["<?= wp_get_attachment_url( $element['image_id'] ) ?>"],
    <?php endif; ?>
    <?php if ( $element['currency_code'] && $element['offer_valid_from'] && $element['offer_availability'] && $element['offer_url'] ) : ?>
        "offers": {
            "@type": "Offer",
            "url": "<?= $element['offer_url'] ?>",
            "price": "<?= number_format( $element['price'], 2, '.', '' ) ?>",
            "priceCurrency": "<?= $element['currency_code'] ?>",
            "availability": "https://schema.org/<?= $element['offer_availability'] ?>",
            "validFrom": "<?= date_i18n( 'c', strtotime( $element['offer_valid_from'] ) ) ?>"
        },
    <?php endif; ?>
    <?php if ( $element['performer_name'] && $element['performer'] ) : ?>
        "performer": {
            "@type": "<?= $element['performer'] ?>",
            "name": "<?= $element['performer_name'] ?>"
          },
    <?php endif; ?>
        "description": "<?= str_replace( '"', '\"', $element['description'] ); ?>"
    }
    </script>
<?php } ?>