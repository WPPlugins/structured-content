<?php
/**
 * structuredcontent
 * faq-old.php
 *
 * @author antonioleutsch
 * @package  Default
 * @date     2019-08-13 11:19
 * @version  GIT: 1.0
 *
 */

?>
<?php if ( $atts['html'] === 'true' ) : ?>
    <section class="<?= ( empty( $atts['css_class'] ) ) ? 'sc_fs_faq sc_card' : $atts['css_class']; ?>">
        <div>
				<?php
				echo $atts['headline_open_tag'];
				echo esc_attr( $atts['question'] );
				echo $atts['headline_close_tag'];
				?>
            <div>
				<?php if ( ! empty( $atts['img'] ) ) : ?>
                    <figure>
                        <a href="<?= $atts['img_url']; ?>" title="<?= $atts['img_alt']; ?>">
                            <img src="<?= $atts['thumbnail_url']; ?>" alt="<?= $atts['img_alt']; ?>"/>
                        </a>
                        <meta content="<?= $atts['img_url'] ?>">
                        <meta content="<?= $atts['img_size'][0]; ?>">
                        <meta content="<?= $atts['img_size'][1]; ?>">
                    </figure>
				<?php endif; ?>
                <p>
					<?= htmlspecialchars_decode( do_shortcode( $content ) ); ?>
                </p>
            </div>
        </div>
    </section>
<?php endif; ?>

<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "FAQPage",
        "mainEntity": [
            {
                "@type": "Question",
                "name": "<?= esc_attr( $atts['question'] ); ?>",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "<?= str_replace( '"', '\"', $content ); ?>"
                    <?php if ( ! empty( $atts['img'] ) ) : ?>
                    ,
                    "image" : {
                        "@type" : "ImageObject",
                        "contentUrl" : "<?= $atts['img_url']; ?>"
                    }
                    <?php endif; ?>
                }
            }
        ]
    }
</script>
