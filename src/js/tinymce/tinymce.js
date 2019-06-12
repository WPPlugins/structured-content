/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
(function ($) {
  $.structured_content;
  tinymce.PluginManager.add('structured-content', function (editor, url) {
    $.structured_content = new $.StructuredContent(editor);
    console.log(url);
    editor.addButton('structured-content', {
      title: 'Structured Content',
      image: url + '/../assets/icon.png',
      type: 'menubutton',
      menu: [
        {
          icon: 'sc_fs_faq',
          text: 'Insert Featured Snippet FAQ',
          onclick: function () {
            $.structured_content.openSettingsDialog('sc_fs_faq');
          }
        },
      ]
    });
  });
})(jQuery);


