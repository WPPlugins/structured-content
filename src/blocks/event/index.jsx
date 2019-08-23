/**
 * Internal dependencies
 */
import InfoLabel from '../../components/infolabel'
import VisibleLabel from '../../components/visibleLabel'
import icons from '../../utils/icons.jsx';
import { escapeQuotes } from '../../utils/helper.jsx';

/**
 * WordPress dependencies
 */

const { __ } = wp.i18n; // Import __() from wp.i18n
const { Fragment } = wp.element;
const { RichText, PlainText, AlignmentToolbar, MediaUpload, InspectorControls, BlockControls } = wp.editor;
const { PanelRow, PanelBody, SelectControl, TextControl, TimePicker } = wp.components;
const { registerBlockType } = wp.blocks;
const { __experimentalGetSettings } = wp.date;

/**
 * Block constants
 */
const name = 'event';

const title = __( 'Event', 'structured-content' );

const icon = icons.event;

// Custom foreground icon color based on the StructuredContent branding
const iconColor = '#f03009';

const keywords = [
    __( 'event', 'structured-content' ),
    __( 'structured-content', 'structured-content' ),
];


const blockAttributes = {
    title            : {
        type    : 'string',
        selector: '.wp-block-structured-content-event__title',
    },
    title_tag        : {
        type   : 'string',
        default: 'h2'
    },
    description      : {
        type    : 'string',
        selector: '.wp-block-structured-content-event__description',
        default : '',
    },
    event_location   : {
        type    : 'string',
        selector: '.wp-block-structured-content-event__location',
    },
    start_date       : {
        type   : 'string',
        default: '',
    },
    end_date         : {
        type   : 'string',
        default: '',
    },
    street_address   : {
        type    : 'string',
        selector: '.wp-block-structured-content-job__street_address',
        default : '',
    },
    address_locality : {
        type    : 'string',
        selector: '.wp-block-structured-content-job__address_locality',
        default : '',
    },
    postal_code      : {
        type    : 'string',
        selector: '.wp-block-structured-content-job__postal_code',
        default : '',
    },
    address_region   : {
        type    : 'string',
        selector: '.wp-block-structured-content-job__address_region',
        default : '',
    },
    address_country  : {
        type    : 'string',
        selector: '.wp-block-structured-content-job__address_country',
        default : '',
    },
    css_class        : {
        type   : 'string',
        default: ''
    },
    image_id          : {
        type   : 'number',
        default: ''
    },
    image_alt         : {
        type   : 'string',
        default: ''
    },
    thumbnail_url: {
        type   : 'string',
        default: ''
    },
    currency_code    : {
        type   : 'string',
        default: '',
    },
    price            : {
        type   : 'string',
        default: '',
    },
    textAlign        : {
        type: 'string',
    },
    html             : {
        type   : 'bool',
        default: true,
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
                  align,
                  textAlign,
                  title,
                  title_tag,
                  description,
                  css_class,
                  html,
                  event_location,
                  start_date,
                  end_date,
                  street_address,
                  address_locality,
                  postal_code,
                  address_region,
                  address_country,
                  image_id,
                  image_alt,
                  thumbnail_url,
                  currency_code,
                  price
              } = attributes;

        const settings = __experimentalGetSettings();

        // To know if the current timezone is a 12 hour time with look for an "a" in the time format.
        // We also make sure this a is not escaped by a "/".
        const is12HourTime = /a(?!\\)/i.test(
            settings.formats.time
                    .toLowerCase() // Test only the lower case a
                    .replace( /\\\\/g, '' ) // Replace "//" with empty strings
                    .split( '' ).reverse().join( '' ) // Reverse the string and test for "a" not followed by a slash
        );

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

        function onImageSelect( imageObject ) {
            setAttributes( {
                    image_id          : imageObject.id,
                    image_alt         : imageObject.alt,
                    thumbnail_url: imageObject.sizes.thumbnail.url,
                }
            );
        }

        function onRemoveImage() {
            setAttributes( {
                    image_id          : '',
                    image_alt         : '',
                    thumbnail_url: '',
                }
            );
        }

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
                                        label={ __( 'Title tag', 'structured-content' ) }
                                        value={ title_tag }
                                        className="w-100"
                                        options={ [
                                            { label: 'H2', value: 'h2' },
                                            { label: 'H3', value: 'h3' },
                                            { label: 'H4', value: 'h4' },
                                            { label: 'H5', value: 'h5' },
                                            { label: 'p', value: 'p' },
                                        ] }
                                        onChange={ ( title_tag ) => {
                                            setAttributes( { title_tag: title_tag } )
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
                <section
                    className={
                        className,
                        align && `align${ align }`,
                        css_class ? css_class : `sc_card`
                    }
                    style={ {
                        textAlign: textAlign,
                    } }>
                    <div style={ { marginBottom: 5, overflow: 'hidden' } }>
                        <div onClick={ () => {
                            setAttributes( { html: !html } )
                        } }>{ VisibleLabel( html ) }</div>
                        { InfoLabel( {
                            URL  : 'https://developers.google.com/search/docs/data-types/event',
                            float: 'right'
                        } ) }
                    </div>
                    <div>
                        { wp.element.createElement( title_tag, { class: 'title' },
                            <PlainText
                                placeholder={ __( 'Enter Your Event Title...', 'structured-content' ) }
                                value={ title }
                                className='wp-block-structured-content-event__title title'
                                tag={ title_tag }
                                onChange={ ( value ) => setAttributes( { title: value } ) }
                                keepPlaceholderOnFocus
                            />
                        ) }
                        { !thumbnail_url ? (
                            <MediaUpload
                                onSelect={ ( media ) => onImageSelect( media ) }
                                type="image"
                                value={ image_id }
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
                                <a href="#" title={ image_alt }>
                                    <img itemProp="image" src={ thumbnail_url } alt={ image_alt } style={ { marginRight: '-1em', marginTop: 0 } }/>
                                </a>
                                <button
                                    style={ {
                                        ... buttonStyle, padding: 8, width: 35, height: 35, borderRadius: '100%', marginTop: 0, position: 'absolute', top: '-1.5em', right: '-3em'
                                    } }
                                    onClick={ () => {
                                        onRemoveImage()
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
                        <div>
                            <div className="description" itemProp="text">
                                <RichText
                                    placeholder={ __( 'Enter your Event Description here...', 'structured-content' ) }
                                    value={ description }
                                    className='wp-block-structured-content-event__text'
                                    onChange={ ( value ) => setAttributes( { description: value } ) }
                                    keepPlaceholderOnFocus
                                />
                            </div>
                        </div>
                        <div className="sc-row" style={ { marginTop: 15 } }>
                            <div className="sc-grey-box">
                                <div className="sc-box-label">
                                    { __( 'Event Meta', 'structured-content' ) }
                                </div>
                                <div className="sc-input-group">
                                    <div className="sc-input-label">
                                        { __( 'Name', 'structured-content' ) }
                                    </div>
                                    <TextControl
                                        placeholder={ __( 'Event Location Name', 'structured-content' ) }
                                        value={ event_location }
                                        type="text"
                                        className='wp-block-structured-content-event__location'
                                        onChange={ ( event_location ) => setAttributes( { event_location: event_location } ) }
                                    />
                                </div>

                                <div className="sc-input-group">
                                    <div className="sc-input-label">
                                        { __( 'Start Date', 'structured-content' ) }
                                    </div>
                                    <TimePicker
                                        currentTime={ start_date }
                                        onChange={ ( start_date ) => setAttributes( { start_date: start_date } ) }
                                        is12Hour={ is12HourTime }
                                    />
                                </div>
                                <div className="sc-input-group">
                                    <div className="sc-input-label">
                                        { __( 'End Date', 'structured-content' ) }
                                    </div>
                                    <TimePicker
                                        currentTime={ end_date }
                                        onChange={ ( end_date ) => setAttributes( { end_date: end_date } ) }
                                        is12Hour={ is12HourTime }
                                    />
                                </div>
                            </div>
                            <div className="sc-grey-box">
                                <div className="sc-box-label">
                                    { __( 'Event Location', 'structured-content' ) }
                                </div>
                                <div className="sc-input-group">
                                    <div className="sc-input-label">
                                        { __( 'Street', 'structured-content' ) }
                                    </div>
                                    <TextControl
                                        placeholder={ __( 'Any Street 3A', 'structured-content' ) }
                                        type="text"
                                        value={ street_address }
                                        className="wp-block-structured-content-job__street_address"
                                        onChange={ ( street_address ) => setAttributes( { street_address: street_address } ) }
                                    />
                                </div>
                                <div className="sc-row">
                                    <div className="sc-input-group">
                                        <div className="sc-input-label">
                                            { __( 'Postal Code', 'structured-content' ) }
                                        </div>
                                        <TextControl
                                            placeholder={ __( 'Any Postal Code', 'structured-content' ) }
                                            type="text"
                                            value={ postal_code }
                                            className="wp-block-structured-content-job__postal_code"
                                            onChange={ ( postal_code ) => setAttributes( { postal_code: postal_code } ) }
                                        />
                                    </div>
                                    <div className="sc-input-group">
                                        <div className="sc-input-label">
                                            { __( 'Locality', 'structured-content' ) }
                                        </div>
                                        <TextControl
                                            placeholder={ __( 'Any City', 'structured-content' ) }
                                            type="text"
                                            value={ address_locality }
                                            className="wp-block-structured-content-job__address_locality"
                                            onChange={ ( address_locality ) => setAttributes( { address_locality: address_locality } ) }
                                        />
                                    </div>
                                </div>
                                <div className="sc-row">
                                    <div className="sc-input-group">
                                        <div className="sc-input-label">
                                            { __( 'Country ISO Code', 'structured-content' ) }
                                        </div>
                                        <TextControl
                                            placeholder={ __( 'US', 'structured-content' ) }
                                            type="text"
                                            value={ address_country }
                                            className="wp-block-structured-content-job__address_country"
                                            onChange={ ( address_country ) => setAttributes( { address_country: address_country } ) }
                                        />
                                    </div>
                                    <div className="sc-input-group">
                                        <div className="sc-input-label">
                                            { __( 'Region ISO Code', 'structured-content' ) }
                                        </div>
                                        <TextControl
                                            placeholder={ __( 'CA', 'structured-content' ) }
                                            type="text"
                                            value={ address_region }
                                            className="wp-block-structured-content-job__address_region"
                                            onChange={ ( address_region ) => setAttributes( { address_region: address_region } ) }
                                        />
                                    </div>
                                </div>
                                <div className="sc-row">
                                    <div className="sc-input-group">
                                        <div className="sc-input-label">
                                            { __( 'Currency ISO Code', 'structured-content' ) }
                                        </div>
                                        <TextControl
                                            placeholder={ __( 'USD', 'structured-content' ) }
                                            value={ currency_code }
                                            type="text"
                                            className='wp-block-structured-content-job__currency'
                                            onChange={ ( currency_code ) => setAttributes( { currency_code: currency_code } ) }
                                        />
                                    </div>
                                    <div className="sc-input-group">
                                        <div className="sc-input-label">
                                            { __( 'Price', 'structured-content' ) }
                                        </div>
                                        <TextControl
                                            placeholder="40"
                                            type="number"
                                            value={ price }
                                            className="wp-block-structured-content-job__price"
                                            onChange={ ( price ) => setAttributes( { price: price } ) }
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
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

        const { attributes } = props;
        attributes.description = escapeQuotes( attributes.description );
        return null;
    },
} );