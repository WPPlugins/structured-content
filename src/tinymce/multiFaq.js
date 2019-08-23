import '../styles/tinymce.scss';

export default function (editor) {
    return {
        text   : 'Multi FAQ',
        tooltip: 'Adds a FAQ block to the page.',
        onclick: () => {
            editor.windowManager.open({
                title     : 'Featured Snippet FAQ',
                minWidth  : 500,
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
                        type : 'textbox',
                        name : 'sc_css_classes',
                        label: 'CSS classes',
                        value: '',
                    },
                    {
                        type : 'container',
                        name : 'container',
                        label: '',
                        html : ` 
                                    <form id="sc-start-point">
                                    <div id="fields">
                                        <fieldset id="fieldset-0" data-key="0">
                                            <hr class="sc-hr">
                                            <div>
                                                <label>Headline-Tag</label>
                                                <select name="headlineTag" id="headlineTag-0">
                                                    <option value="h2">h2</option>
                                                    <option value="h3">h3</option>
                                                    <option value="h4">h4</option>
                                                    <option value="h5">h5</option>
                                                    <option value="h6">h6</option>
                                                    <option value="p">p</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label>Frage</label>
                                                <input type="text" id="question-0" name="question">
                                            </div>
                                            <div>
                                                <label>Antwort</label>
                                                <textarea id="answer-0" rows="5" name="answer"></textarea>
                                            </div>
                                            <div>
                                                <div type="text" id="imageID-0" name="imageID"></div>
                                                <div class="mce-btn">
                                                    <button type="button" class="mce-select_image" data-target="imageID-0">Select Image</button>
                                                </div>
                                            </div> 
                                        </fieldset>
                                    </div>
                                    <div class="mce-btn long">
                                        <button id="addOne" type="button">+ Add One</button>
                                    </div>
                                </form>`
                    },
                ],
                onsubmit  : e => {
                    editor.insertContent(createShortcode(e));
                },
            });
            $('<div id="sc-faq-start"></div>').insertAfter('.mce-sc_elements');
            $('#addOne').click(() => {
                const id = $('#fields fieldset').length;
                let height = $(`#fields #fieldset-${id - 1}`).outerHeight();
                height = id === 1 ? height + 30 : height - 30;
                const template = `
                <fieldset id="fieldset-${id}" data-key="${id}">
                    <hr class="sc-hr">
                    <div>
                        <label>Headline-Tag</label>
                        <select name="headlineTag" id="headlineTag-${id}">
                            <option value="h2">h2</option>
                            <option value="h3">h3</option>
                            <option value="h4">h4</option>
                            <option value="h5">h5</option>
                            <option value="h6">h6</option>
                            <option value="p">p</option>
                        </select>
                    </div>
                    <div>
                        <label>Frage</label>
                        <input type="text" id="question-${id}" name="question">
                    </div>
                    <div>
                        <label>Antwort</label>
                        <textarea id="answer-${id}" rows="5" name="answer"></textarea>
                    </div>
                    <div>
                        <div type="text" id="imageID-${id}" name="imageID"></div>
                        <div class="mce-btn">
                            <button type="button"  class="mce-select_image" data-target="imageID-${id}">Select Image</button>
                        </div>
                    </div>
                    <div class="mce-btn removeLast">
                        <button type="button" onclick="removeLast()" data-target="bild-${id}">- Remove Last One</button>
                    </div>
                </fieldset>
                `;
                $('.mce-container > .mce-container-body.mce-abs-layout')
                    .height($('.mce-container > .mce-container-body.mce-abs-layout').outerHeight() + height);
                $(template).insertAfter(`#fields #fieldset-${id - 1}`);
            })
        },
    }
};


window.createShortcode = function (e) {
    let shortcode = `[sc_fs_multi_faq `;
    let count = 0;
    $('#sc-start-point fieldset').each(function () {
        const key = this.dataset.key;
        shortcode += `headline-${key}="${$('#headlineTag-' + key).val()}" question-${key}="${$('#question-' + key).val()}" answer-${key}="${$('#answer-' + key).val()}" image-${key}="${$('#imageID-' + key).val()}" `;
        count++;
    });
    shortcode += ` count="${count}" html="${e.data.giveHTML}" css_class="${e.data.sc_css_classes}"]`;
    return shortcode;
};

window.removeLast = function () {
    $('#sc-start-point fieldset:last-of-type').remove();
};