<?php
/**
 * structured-content
 * faq.php
 *
 *
 * @category Production
 * @author anl
 * @package  Default
 * @date     2019-05-27 01:19
 * @license  http://structured-content.com/license.txt structured-content License
 * @version  GIT: 1.0
 * @link     https://structured-content.com/
 */

foreach ( $atts['elements'] as $element ) {
	if ( ! isset( $element['visible'] ) || $element['visible'] == 1 ) : ?>
        <section class="<?= ( empty( $atts['css_class'] ) ) ? 'sc_fs_faq sc_card' : $atts['css_class']; ?>">
            <div>
				<?= '<' . $atts["question_tag"] . '>' . $element['question'] . '</' . $atts["question_tag"] . '>'; ?>
                <div>
					<?php if ( ! empty( $element['imageID'] ) ) : ?>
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
						<?= htmlspecialchars_decode( do_shortcode( $element['answer'] ) ); ?>
                    </p>
                </div>
            </div>
        </section>
	<?php endif;
}
?>

<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "FAQPage",
        "mainEntity": [
        <?php foreach ( $atts['elements'] as $element ) { ?>
            {
                "@type": "Question",
                "name": "<?= esc_attr( $element['question'] ); ?>",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "<?= str_replace( '"', '\"', $element['answer'] ); ?>"
                    <?php if ( ! empty( $element['imageID'] ) ) : ?>
                    ,
                    "image" : {
                        "@type" : "ImageObject",
                        "contentUrl" : "<?= $element['img_url']; ?>"
                    }
                    <?php endif; ?>
                }
            }
            <?php if ( $element !== end( $atts['elements'] ) ) {
		echo ',';
	} ?>
	<?php } ?>
        ]
    }

</script>