/**
 * BLOCK: Structured Content - Featured Snippet - FAQ
 *
 */

//  Import CSS.
import './scss/fs.faq.style.scss';
import './scss/fs.faq.editor.scss';

const {__} = wp.i18n; // Import __() from wp.i18n
const el = wp.element.createElement;

const {
  
  registerBlockType,
} = wp.blocks; // Import registerBlockType() from wp.blocks

const {
  RichText,
  PlainText,
  MediaUpload,
  InspectorControls,
} = wp.editor;


const {
  PanelBody,
  PanelRow
} = wp.components;
/**
 * Register: Gutenberg Block.
 *
 * Registers a new block provided a unique name and an object defining its
 * behavior. Once registered, the block is made editor as an option to any
 * editor interface where blocks are implemented.
 *
 * @link https://wordpress.org/gutenberg/handbook/block-api/
 * @param  {string}   name     Block name.
 * @param  {Object}   settings Block settings.
 * @return {?WPBlock}          The block, if it has been successfully
 *                             registered; otherwise `undefined`.
 */
registerBlockType('structured-content/featured-snippet-faq', {
  // Block name. Block names must be string that contains a namespace prefix. Example: my-plugin/my-custom-block.
  title: __('Featured Snippet - FAQ'), // Block title.
  icon: 'format-aside', // Block icon from Dashicons → https://developer.wordpress.org/resource/dashicons/.
  category: 'common', // Block category — Group blocks together based on common traits E.g. common, formatting, layout widgets, embed.
  keywords: [
    __('Structured Content — CGB Block'),
    __('Gutenberg Block'),
    __('create-guten-block')
  ],

  attributes: {
    question: {
      type: 'string',
      default: ''
    },
    questionTag: {
      type: 'string',
      default: 'h2'
    },
    answer: {
      type: 'string',
      default: '',
    },
    imageID: {
      type: 'string',
      default: ''
    },
    imageAlt: {
      type: 'string',
      default: ''
    },
    thumbnailImageUrl: {
      type: 'string',
      default: ''
    },
    cssClass: {
      type: 'string',
      default: ''
    }
  },

  /**
   * The edit function describes the structure of your block in the context of the editor.
   * This represents what the editor will render when the block is used.
   *
   * The "edit" property must be a valid function.
   *
   * @link https://wordpress.org/gutenberg/handbook/block-api/block-edit-save/
   */
  edit(props) {
    const {
      setAttributes,
      attributes,
      className
    } = props;

    function onImageSelect(imageObject) {
      // console.log(imageObject);
      setAttributes({
        imageID: imageObject.id,
        imageAlt: imageObject.alt,
        thumbnailImageUrl: imageObject.sizes.thumbnail.url,
      });
    }
    ;

    function setQuestionTag(event) {
      const selected = event.target.querySelector('#question-tag option:checked');
      setAttributes({questionTag: selected.value});
      event.preventDefault();
    }
    ;

    function onRemoveImage() {
      console.log("Bild wird entfernt")
      setAttributes({
        imageID: null,
        imageAlt: null,
        thumbnailImageUrl: "",
      });
    }
    ;
    return ([
      <InspectorControls>
        <div id="sc_fs_faq_inspector_controls">
          <PanelRow>
            <label>{__('Image Settings')}</label>
          </PanelRow>
          <PanelRow>
            <MediaUpload
              onSelect={onImageSelect}
              type="image"
              value={ attributes.imageID }
              render={({ open }) => (
              <button onClick={open}>
                {__('Add Image')}
              </button>
              )}
              />
              <button onClick={() => onRemoveImage()}>
                {__('Remove Image')}
              </button>
          </PanelRow>
          <PanelRow>
            <label>{__('Question tag')}
              <form onSubmit={ setQuestionTag }>
                <select id="question-tag" value={ attributes.questionTag } onChange={ setQuestionTag }>
                  <option value="h2">h2</option>
                  <option value="h3">h3</option>
                  <option value="h4">h4</option>
                  <option value="h5">h5</option>
                  <option value="h6">h6</option>
                  <option value="p">p</option>
                </select>
              </form>
            </label>
          </PanelRow>
          <PanelRow>
            <label>{__('Image description')}
              <PlainText
                id="image-alt"
                onChange={value => setAttributes({imageAlt: value})}
                value={attributes.imageAlt}
                placeholder="Enter an image description here ..."
                />
            </label>
          </PanelRow>
          <PanelRow>
            <label>{__('CSS class')}
              <PlainText
                id="css-class"
                onChange={value => setAttributes({cssClass: value})}
                value={attributes.cssClass}
                placeholder="additional css classes ..."
                />
                <span class="help">{__('Replaces the default CSS-class.')}</span>
            </label>
          </PanelRow>
        </div>
      </InspectorControls>
                  ,
          <section class={(attributes.cssClass==='') ? "sc_fs_faq " : attributes.cssClass}>
            <div>
              { wp.element.createElement(attributes.questionTag, {class: 'question'}, 
              <PlainText
                onChange={value => setAttributes({question: value })}
                value={attributes.question}
                placeholder="Enter your question here ..."
                className="question"
                />
              ) 
              }
              <div>
                <figure>
                  <a href="#" title={attributes.imageAlt}>
                    <img itemprop="image" src={attributes.thumbnailImageUrl} alt={attributes.imageAlt} />
                  </a>
                </figure>
                <p class="answer" itemprop="text">
                <RichText
                  onChange={ value => setAttributes({answer: value })}
                  value={ attributes.answer }
                  placeholder="Enter your answer here ..."
                  keepPlaceholderOnFocus="true"
                  />
                </p>
              </div>
            </div>
          </section>
              ]);
            },

            /**
             * The save function defines the way in which the different attributes should be combined
             * into the final markup, which is then serialized by Gutenberg into post_content.
             *
             * The "save" property must be specified and must be a valid function.
             *
             * @link https://wordpress.org/gutenberg/handbook/block-api/block-edit-save/
             */
            save: function (props) {
              const {attributes, className} = props;
              const {thumbnailImageUrl} = props.attributes;

              return (
                      '[sc_fs_faq headline="' + attributes.questionTag + '" ' +
                      'question="' + attributes.question + '" ' +
                      'img="' + attributes.imageID + '" ' +
                      'img_alt="' + attributes.imageAlt + '" ' +
                      'css_class="' + attributes.cssClass + '"' +
                      ']' + attributes.answer +
                      '[/sc_fs_faq]'
                      );
            }
          });
