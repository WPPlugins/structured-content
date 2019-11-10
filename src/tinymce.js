import faq from './tinymce/faq';
import job from './tinymce/job';
import multiFaq from './tinymce/multiFaq';
import event from './tinymce/event';
import person from './tinymce/person';
import course from './tinymce/course';

( function () {
    if ( typeof tinymce !== 'undefined' ) {
        tinymce.PluginManager.add( 'structured_content_dropdown', function (
            editor,
            url
        ) {
            editor.addButton( 'structured_content_dropdown', {
                icon: 'structured-content',
                type: 'menubutton',
                menu: [
                    faq( editor ),
                    multiFaq( editor ),
                    job( editor ),
                    event( editor ),
                    person( editor ),
                    course( editor )
                ],
            } );
        } );
    }

} )();

jQuery( document ).ready( function ( $ ) {
    $( document ).on( 'click', '.mce-select_image', upload_image_tinymce );

    function upload_image_tinymce( e ) {
        e.preventDefault();
        let idTarget;
        let val = true;
        if ( typeof e.target.dataset.target === 'undefined' ) {
            idTarget = $( '.mce-image' );
        } else {
            idTarget = $( `#${ e.target.dataset.target }` );
            val = !val;
        }
        const customUploader = (
            wp.media.frames.file_frame = wp.media(
                {
                    title   : 'Add Image',
                    button  : {
                        text: 'Add Image',
                    },
                    multiple: false,
                }
            )
        );
        customUploader.on( 'select', () => {
            const attachment = customUploader
                .state()
                .get( 'selection' )
                .first()
                .toJSON();

            val ? idTarget.val( attachment.id ) : idTarget.html( attachment.id );
        } );
        customUploader.open();
    }
} );
window.datetimeLocalSupported = function () {
    let input = document.createElement( 'input' );
    input.setAttribute( 'type', 'datetime-local' );
    return input.type === 'datetime-local';
};
