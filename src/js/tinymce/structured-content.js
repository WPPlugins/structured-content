/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
(function ($) {
  $.StructuredContent = function (editor) {
    this.editor = editor;
    this.shortcoder = new Array();
    this.shortcoder['sc_fs_faq'] = $.instance_StructuredContentFeaturedSnippetFAQ = new $.StructuredContentFeaturedSnippetFAQ(editor);
  };

  $.StructuredContent.prototype = {

    insertShortcode: function (shortcode, options) {
      var orgContent = this.editor.selection.getContent();
      this.editor.undoManager.beforeChange();
      var scode = this.shortcoder[shortcode].getContent(options, orgContent);
      this.editor.selection.setContent(scode);
    },
    openSettingsDialog: function (shortcode) {
      this.shortcoder[shortcode].dialogOpen();
    }
  };

  $.StructuredContent.defaultOptions = {
  };
})(jQuery);

