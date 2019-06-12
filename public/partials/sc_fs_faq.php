<?php
/**
 * Provide a public-facing view for the plugin
 *
 * This file is used to markup the public-facing aspects of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    StructuredContent
 * @subpackage StructuredContent/public/partials
 */
?>
<section itemscope itemtype="http://schema.org/FAQPage" class="<?php echo (empty($atts['css_class'])) ? 'sc_fs_faq' : $atts['css_class']; ?>">
  <div itemscope itemtype="http://schema.org/Question">
    <?php
    echo $atts['headline_open_tag'];
    echo esc_attr($atts['question']);
    echo $atts['headline_close_tag'];
    ?>
    <div itemprop="suggestedAnswer" itemscope itemtype="http://schema.org/Answer">
      <?php if (!empty($atts['img'])) : ?>
        <figure itemscope itemtype="https://schema.org/ImageObject">
          <a href="<?php echo $atts['img_url']; ?>" title="<?php echo $atts['img_alt']; ?>">
            <img itemprop="image" src="<?php echo $atts['thumbnail_url']; ?>" alt="<?php echo $atts['img_alt']; ?>" />
          </a>
          <meta itemprop="url" content="<?php echo $atts['img_url']?>">
          <meta itemprop="width" content="<?php echo $atts['img_size'][0];?>">
          <meta itemprop="height" content="<?php echo $atts['img_size'][1];?>">
        </figure>
      <?php endif; ?>
      <p itemprop="text">
        <?php echo do_shortcode($content);?>
      </p>
    </div>
  </div>
</section>
