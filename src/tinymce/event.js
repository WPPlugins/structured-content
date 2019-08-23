export default function ( editor ) {
    let postfixDateLabel;
    let minWidth = 500;
    if ( !datetimeLocalSupported() ) {
         postfixDateLabel = '(Format: 2019-08-22T10:25)';
         minWidth = 800;
    }
    return {
        text   : 'Event',
        tooltip: 'Adds a Event block to the page.',
        onclick: () => {
            editor.windowManager.open( {
                title     : 'Featured Snippet Event',
                minWidth  : minWidth,
                height    : 500,
                autoScroll: true,
                classes   : 'sc-panel',
                body      : [
                    {
                        type   : 'checkbox',
                        name   : 'giveHTML',
                        label  : 'Render HTML',
                        checked: true
                    },
                    {
                        type  : 'listbox',
                        name  : 'titleTag',
                        label : 'Headline-Tag',
                        values: [
                            { text: 'h2', value: 'h2' },
                            { text: 'h3', value: 'h3' },
                            { text: 'h4', value: 'h4' },
                            { text: 'h5', value: 'h5' },
                            { text: 'h6', value: 'h6' },
                            { text: 'p', value: 'p' },
                        ],
                        value : 'h2', // Sets the default
                    },
                    {
                        label      : 'Title',
                        type       : 'textbox',
                        name       : 'title',
                        value      : '',
                        placeholder: 'Enter Your Event Title...',
                        multiline  : true,
                    },
                    {
                        type       : 'textbox',
                        name       : 'description',
                        label      : 'Description',
                        value      : '',
                        placeholder: 'Enter your Event Description here...',
                        multiline  : true,
                        minHeight  : 100,
                    },
                    {
                        type : 'container',
                        name : 'container',
                        label: '',
                        html : '<h1 style="font-weight: bold;">Company</h1>'
                    },
                    {
                        type       : 'textbox',
                        name       : 'eventLocation',
                        label      : 'Name',
                        value      : '',
                        placeholder: 'Event Location Name',
                        multiline  : true,
                    },
                    {
                        type   : 'textbox',
                        name   : 'startDate',
                        label  : `Start Date ${postfixDateLabel}`,
                        classes: 'sc_start_date',
                    },
                    {
                        type   : 'textbox',
                        name   : 'endDate',
                        label  : `End Date ${postfixDateLabel}`,
                        classes: 'sc_end_date',
                    },
                    {
                        type : 'container',
                        name : 'container',
                        label: '',
                        html : '<h1 style="font-weight: bold;">Event Location</h1>'
                    },
                    {
                        type       : 'textbox',
                        name       : 'streetAddress',
                        label      : 'Street',
                        value      : '',
                        placeholder: 'Any Street 3A',
                    },
                    {
                        type       : 'textbox',
                        name       : 'postalCode',
                        label      : 'Postal Code',
                        value      : '',
                        placeholder: 'Any Postal Code',
                    },
                    {
                        type       : 'textbox',
                        name       : 'addressLocality',
                        label      : 'Locality',
                        value      : '',
                        placeholder: 'Any City',
                    },
                    {
                        type       : 'textbox',
                        name       : 'addressCountry',
                        label      : 'Country ISO Code',
                        value      : '',
                        placeholder: 'US',
                    },
                    {
                        type       : 'textbox',
                        name       : 'addressRegion',
                        label      : 'Region ISO Code',
                        value      : '',
                        placeholder: 'CA',
                    },
                    {
                        type : 'textbox',
                        name : 'cssClass',
                        label: 'CSS classes',
                        value: '',
                    },
                ],
                onsubmit  : e => {
                    editor.insertContent(
                        `[sc_fs_event 
                html="${ e.data.giveHTML }" 
                title="${ e.data.title }" 
                title_tag="${ e.data.titleTag }"
                event_location="${ e.data.eventLocation }"
                start_date="${ e.data.startDate }"
                end_date="${ e.data.endDate }"
                street_address="${ e.data.streetAddress }"
                address_locality="${ e.data.addressLocality }"
                address_region="${ e.data.addressRegion }"
                postal_code="${ e.data.postalCode }"
                address_country="${ e.data.addressCountry }"
                css_class="${ e.data.cssClass }"
                ]
                ${ e.data.description }
                [/sc_fs_event]`
                    );
                },
            } );
            if ( datetimeLocalSupported() ) {
                $( '.mce-sc_start_date' ).prop( 'type', 'datetime-local' );
                $( '.mce-sc_end_date' ).prop( 'type', 'datetime-local' );
            }
        },
    }
};
window.datetimeLocalSupported = function () {
    let input = document.createElement( 'input' );
    input.setAttribute( 'type', 'datetime-local' );
    return input.type === 'datetime-local';
};