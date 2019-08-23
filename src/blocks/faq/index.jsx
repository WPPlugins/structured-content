/**
 * Internal dependencies
 */
import VisibleLabel from '../../components/visibleLabel'
import InfoLabel from '../../components/infolabel'
import icons from '../../utils/icons.jsx';
import { escapeQuotes } from '../../utils/helper.jsx';
import _ from 'lodash';

/**
 * WordPress dependencies
 */

const { __ } = wp.i18n; // Import __() from wp.i18n
const { Fragment } = wp.element;
const { RichText, PlainText, AlignmentToolbar, MediaUpload, InspectorControls, BlockControls } = wp.editor;
const { PanelRow, PanelBody, SelectControl, TextControl } = wp.components;
const { registerBlockType } = wp.blocks;

/**
 * Block constants
 */
const name = 'faq';

const title = __( 'FAQ', 'structured-content' );

const icon = icons.faq;

// Custom foreground icon color based on the StructuredContent branding
const iconColor = '#f03009';

const keywords = [
    __( 'faq question', 'structured-content' ),
    __( 'faq answer', 'structured-content' ),
    __( 'structured-content', 'structured-content' ),
];


const blockAttributes = {
    elements   : {
        type   : 'array',
        default: [
            {
                id               : 0,
                question         : '',
                answer           : '',
                imageID          : '',
                imageAlt         : '',
                thumbnailImageUrl: '',
                visible          : true,
            }
        ],
    },
    question_tag: {
        type   : 'string',
        default: 'h2'
    },
    css_class   : {
        type   : 'string',
        default: ''
    },
    textAlign  : {
        type: 'string',
    },
};

/**
 * Register: aa Gutenberg Block.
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
registerBlockType( `structured-content/${ name }`, {
    title   : title, // Block title.
    icon    : { src: icon, foreground: iconColor },
    category: 'structured-content',
    keywords: keywords,

    attributes: blockAttributes,

    supports: {
        align          : [ 'wide', 'full' ],
        stackedOnMobile: true,
    },

    /**
     * The edit function describes the structure of your block in the context of the editor.
     * This represents what the editor will render when the block is used.
     *
     * The "edit" property must be a valid function.
     *
     * @link https://wordpress.org/gutenberg/handbook/block-api/block-edit-save/
     */
    edit: ( {
                attributes,
                className,
                isSelected,
                setAttributes,
            } ) => {

        const {
                  elements,
                  align,
                  textAlign,
                  question_tag,
                  css_class,
              } = attributes;

        const buttonStyle = {
            backgroundColor: 'black',
            color          : 'white',
            borderRadius   : 4,
            padding        : '8px 8px 8px 24px',
            fontSize       : 12,
            border         : 'none',
            position       : 'relative',
            cursor         : 'pointer',
            width          : '100%',
            marginTop      : 15,
        }

        function onImageSelect( imageObject, index ) {
            setAttributes(
                elements[index] = {
                    ... elements[index],
                    imageID          : imageObject.id,
                    imageAlt         : imageObject.alt,
                    thumbnailImageUrl: imageObject.sizes.thumbnail.url,
                }
            );
        }

        function onRemoveImage( index ) {
            setAttributes(
                elements[index] = {
                    ... elements[index],
                    imageID          : '',
                    imageAlt         : '',
                    thumbnailImageUrl: '',
                }
            );
        }

        function findNextFreeID() {
            return Math.max( ... elements.map( user => user.id ) ) !== -Infinity ? Math.max( ... elements.map( user => user.id ) ) + 1 : 0;
        }

        function addQuestion() {
            let id = findNextFreeID();
            setAttributes( {
                elements: [
                    ... elements,
                    {
                        id               : id,
                        question         : '',
                        answer           : '',
                        imageID          : '',
                        imageAlt         : '',
                        thumbnailImageUrl: '',
                        visible          : true,
                    }
                ]
            } );
        }

        function removeQuestion( id ) {
            let c = _.filter( elements, ( f ) => {
                return f.id !== id;
            } );
            setAttributes( { elements: c } );
        }

        let questionRender =
                elements
                    .sort( function ( a, b ) {
                        return a.index - b.index;
                    } ).map( ( data, index ) => {
                    return (
                        <section
                            className={
                                className,
                                align && `align${ align }`,
                                css_class ? css_class : `sc_card`
                            }
                            style={
                                {
                                    textAlign: textAlign,
                                    margin   : '15px auto 0'
                                }
                            }
                            key={ `question-${ index }` }
                        >
                            <div
                                style={ { marginBottom: 10, overflow: 'hidden', height: 30 } }
                            >
                                <div onClick={ () => ( setAttributes( elements[index] = { ... elements[index], visible: !elements[index].visible } ) ) } style={ { float: 'left' } }>
                                    { VisibleLabel( data.visible ) }
                                </div>
                                <div onClick={ () => removeQuestion( data.id ) } style={ { float: 'right', cursor: 'pointer' } }>
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect width="24" height="24" rx="12" fill="#F0DADA"/>
                                        <path d="M17.25 7.8075L16.1925 6.75L12 10.9425L7.8075 6.75L6.75 7.8075L10.9425 12L6.75 16.1925L7.8075 17.25L12 13.0575L16.1925 17.25L17.25 16.1925L13.0575 12L17.25 7.8075Z" fill="#6A1B1B"/>
                                    </svg>
                                </div>
                            </div>
                            <div>
                                { wp.element.createElement( question_tag, { className: 'question' },
                                    <PlainText
                                        placeholder={ __( 'Enter Your Question here...', 'structured-content' ) }
                                        value={ data.question }
                                        className='wp-block-structured-content-faq__title question'
                                        tag={ question_tag }
                                        onChange={ ( value ) => ( setAttributes(
                                            elements[index] = { ... elements[index], 'question': value }
                                        ) ) }
                                        keepplaceholderonfocus="true"
                                    />
                                ) }
                                <div>
                                    { !data.thumbnailImageUrl ? (
                                        <MediaUpload
                                            onSelect={ ( media ) => onImageSelect( media, index ) }
                                            type="image"
                                            value={ data.imageID }
                                            render={ ( { open } ) => (
                                                <button style={ {
                                                    ... buttonStyle, padding: 8, marginTop: 0, width: 'auto', float: 'right', position: 'relative', zIndex: '9'
                                                } } onClick={ open }>
                                                    { __( 'Add Image', 'structured-content' ) }
                                                </button>
                                            ) }
                                        />
                                    ) : (
                                        <figure style={ { position: 'relative' } }>
                                            <a href="#" title={ data.imageAlt }>
                                                <img itemProp="image" src={ data.thumbnailImageUrl } alt={ data.imageAlt } style={ { marginRight: '-1em', marginTop: 0 } }/>
                                            </a>
                                            <button
                                                style={ {
                                                    ... buttonStyle, padding: 8, width: 35, height: 35, borderRadius: '100%', marginTop: 0, position: 'absolute', top: '-1.5em', right: '-3em'
                                                } }
                                                onClick={ () => {
                                                    onRemoveImage( index )
                                                } }
                                                title={ __( 'Remove Image', 'structured-content' ) }
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white">
                                                    <g data-name="Layer 2">
                                                        <g data-name="close">
                                                            <rect width="24" height="24" transform="rotate(180 12 12)" opacity="0"/>
                                                            <path d="M13.41 12l4.3-4.29a1 1 0 1 0-1.42-1.42L12 10.59l-4.29-4.3a1 1 0 0 0-1.42 1.42l4.3 4.29-4.3 4.29a1 1 0 0 0 0 1.42 1 1 0 0 0 1.42 0l4.29-4.3 4.29 4.3a1 1 0 0 0 1.42 0 1 1 0 0 0 0-1.42z"/>
                                                        </g>
                                                    </g>
                                                </svg>
                                            </button>
                                        </figure>
                                    ) }
                                    <div className="answer" itemProp="text">
                                        <RichText
                                            placeholder={ __( 'Enter your answer here...', 'structured-content' ) }
                                            value={ data.answer }
                                            keepplaceholderonfocus="true"
                                            className='wp-block-structured-content-faq__text'
                                            onChange={ ( value ) => ( setAttributes(
                                                elements[index] = { ... elements[index], 'answer': value }
                                            ) ) }
                                        />
                                    </div>
                                </div>
                            </div>
                        </section>
                    )
                } );


        return [
            <Fragment>
                { isSelected && (
                    <Fragment>
                        <BlockControls>
                            <AlignmentToolbar
                                value={ textAlign }
                                onChange={ ( nextTextAlign ) => setAttributes( { textAlign: nextTextAlign } ) }
                            />
                        </BlockControls>
                    </Fragment>
                ) }
                { isSelected && (
                    <Fragment>
                        <InspectorControls>
                            <PanelBody>
                                <PanelRow>
                                    <SelectControl
                                        label={ __( 'Question tag', 'structured-content' ) }
                                        value={ question_tag }
                                        className="w-100"
                                        options={ [
                                            { label: 'H2', value: 'h2' },
                                            { label: 'H3', value: 'h3' },
                                            { label: 'H4', value: 'h4' },
                                            { label: 'H5', value: 'h5' },
                                            { label: 'p', value: 'p' },
                                        ] }
                                        onChange={ ( question_tag ) => {
                                            setAttributes( { question_tag: question_tag } )
                                        } }
                                    />
                                </PanelRow>
                                <PanelRow>
                                    <TextControl
                                        label={ __( 'CSS class', 'structured-content' ) }
                                        className="w-100"
                                        value={ css_class }
                                        placeholder={ __( 'additional css classes ...', 'structured-content' ) }
                                        onChange={ ( css_class ) => setAttributes( { css_class: css_class } ) }
                                    />
                                </PanelRow>
                            </PanelBody>
                        </InspectorControls>
                    </Fragment>
                ) }
                <div style={ { background: 'whitesmoke', padding: 15, borderRadius: 4 } }>
                    <div style={ { marginBottom: 0, overflow: 'hidden' } }>
                        { InfoLabel( {
                            URL  : 'https://developers.google.com/search/docs/data-types/faqpage',
                            float: 'right'
                        } ) }
                    </div>
                    <div>{ questionRender }</div>
                    <button
                        type="button"
                        style={ buttonStyle }
                        onClick={ addQuestion }
                    >
                        <span style={ {
                            display    : 'inline',
                            marginRight: 5
                        } }>
                             <svg
                                 xmlns="http://www.w3.org/2000/svg"
                                 fill="none"
                                 viewBox="0 0 10 10"
                                 style={ {
                                     width   : 12,
                                     height  : 12,
                                     position: 'relative',
                                     top     : 1,
                                 } }
                             >
                            <circle cx="5" cy="5" r="5" fill="#fff"/>
                            <path fill="#000" d="M5.7 7.8V5.6h2V4.4h-2V2.2H4.3v2.2h-2v1.2h2v2.2h1.4z"/>
                        </svg>
                        </span>
                        { __( 'Add One', 'structured-content' ) }
                    </button>
                </div>
            </Fragment>
        ];
    },

    /**
     * The save function defines the way in which the different attributes should be combined
     * into the final markup, which is then serialized by Gutenberg into post_content.
     *
     * The "save" property must be specified and must be a valid function.
     *
     * @link https://wordpress.org/gutenberg/handbook/block-api/block-edit-save/
     */
    save: function ( props ) {
        return null;
    },
} );