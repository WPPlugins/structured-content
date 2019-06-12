/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
(function ($) {
  $.instance_StructuredContentFeaturedSnippetFAQ = false;

  $.StructuredContentFeaturedSnippetFAQ = function () {
    var that = this;
    this.shortcode = "sc_fs_faq";
    this.dialog = getDialog();
    this.file_frame;
    this.attachment;

    function getDialog() {
      var tmp = $('<div id="' + this.shortcode + '_dialog"></div>');
      tmp.append(getDialogContent());
      tmp.dialog({
        title: 'Featured Snippet FAQ Options',
        autoOpen: false,
        height: 600,
        width: 600,
        modal: true,
        dialogClass: that.shortcode + '_dialog',
        buttons: {
          "Insert shortcode": function () {
            var options = getDialogValues();
            $.structured_content.insertShortcode(that.shortcode, options);
            that.dialogClose();
          },
          Cancel: function () {
            that.dialogClose();
          }
        },
        close: function () {
          //console.log('dialog close cb for ' + shortcode);
        }
      });
      return tmp;
    }
    ;

    function getDialogContent() {
      var tmp = $('<div class="inner"></div>');
      var option_string = '<div class="option"></div>';
      var headline_tag = ($(option_string));
      headline_tag.append('<label for="headline">Headline-Tag</label>');
      var headline_tag_select = $('<select name="headline" id="headline"></select>');
      headline_tag_select.append('<option value="h2">h2</option>');
      headline_tag_select.append('<option value="h3">h3</option>');
      headline_tag_select.append('<option value="h4">h4</option>');
      headline_tag_select.append('<option value="h5">h5</option>');
      headline_tag_select.append('<option value="h6">h6</option>');
      headline_tag_select.append('<option value="p">p</option>');
      headline_tag.append(headline_tag_select);

      tmp.append(headline_tag);

      var question = ($(option_string));
      question.append('<label for"question">Question</label>');
      question.append('<textarea class="ui-corner-all" name="question" id="question" placeholder="Please enter your question here ..."/>');

      tmp.append(question);

      var answer = ($(option_string));
      answer.append('<label for"answer">Answer</label>');
      answer.append('<textarea class="ui-corner-all" name="answer" id="answer" placeholder="Please enter your answer here ..." />');

      tmp.append(answer);

      var media = ($(option_string));
      media.append('<label for"image">Image</label>');
      media.append('<button name="image" id="image" class="media" onclick="return $.instance_StructuredContentFeaturedSnippetFAQ.openMediaSelect(event);">Select image</button>');
      media.append('<img src="" id="uploaded_image" />');
      media.append('<input type="hidden" name="img" id="img" value="0"/>');

      tmp.append(media);

      var img_alt = ($(option_string));
      img_alt.append('<label>Image description</label>');
      img_alt.append('<textarea class="ui-corner-all" name="img_alt" id="img_alt" placeholder="Please enter an alternative image description ..."/>');

      tmp.append(img_alt);

      var css_class = ($(option_string));
      css_class.append('<label for="css_class">CSS classes</label>');
      css_class.append('<input type="text" name="css_class" id="css_class" />');

      tmp.append(css_class);

      return tmp;
    }
    ;
    function getDialogValues() {
      var result = new Object();
      result.headline = $('#headline', this.dialog).val();
      result.css_class = $('#css_class', this.dialog).val();
      result.img = $('#img', this.dialog).val();
      result.question = $('#question', this.dialog).val();
      result.answer = $('#answer', this.dialog).val();
      result.img_alt = $('#img_alt', this.dialog).val();
      return result;
    }
    ;
  };

  $.StructuredContentFeaturedSnippetFAQ.prototype = {

    openMediaSelect: function (event) {
      event.preventDefault();

      // If the media frame already exists, reopen it.
      if (this.file_frame) {
        this.file_frame.open();
        return;
      }

      // Create the media frame.
      this.file_frame = wp.media.frames.file_frame = wp.media({
        title: $(this).data('uploader_title'),
        button: {
          text: $(this).data('uploader_button_text'),
        },
        multiple: false  // Set to true to allow multiple files to be selected
      });
      var that = this;
      // When an image is selected, run a callback.
      this.file_frame.on('select', function () {
        // We set multiple to false so only get one image from the uploader
        that.attachment = that.file_frame.state().get('selection').first().toJSON();
        console.log(that.attachment);
        // Do something with attachment.id and/or attachment.url here
        $('.sc_fs_faq_dialog #uploaded_image').attr('src', that.attachment.sizes.thumbnail.url);
        $('.sc_fs_faq_dialog #img').attr('value', that.attachment.id);
        $('.sc_fs_faq_dialog #img_alt').attr('value', that.attachment.alt);
      });

      // Finally, open the modal
      this.file_frame.open();
    },

    getContent: function (options, orgContent) {
      var scode = '[' + this.shortcode;
      if (options.headline !== '') {
        scode += ' headline="' + options.headline + '"';
      }
      if (options.img !== '') {
        scode += ' img="' + options.img + '"';
      }
      if (options.question !== '') {
        scode += ' question="' + options.question + '"';
      }
      if (options.img_alt !== '') {
        scode += ' img_alt="' + options.img_alt + '"';
      }
      if (options.css_class !== '') {
        scode += ' css_class="' + options.css_class + '"';
      }
      scode += ']';
      if (options.answer !== '') {
        scode += options.answer;
      } else {
        scode += orgContent;
      }
      scode += '[/' + this.shortcode + ']';
      return scode;
    },

    dialogOpen: function () {
      this.dialog.dialog('open');
    },
    dialogClose: function () {
      this.dialog.dialog('close');
    }

  };

  $.StructuredContentFeaturedSnippetFAQ.defaultValues = {
    headline: structured_content_option_values["sc_fs_faq"]["headline"],
  }

})(jQuery);

