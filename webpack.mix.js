let mix = require( 'laravel-mix' );
/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for your application, as well as bundling up your JS files.
 |
 */

/*
mix.webpackConfig({
	externals: {
		'@wordpress/i18n': { this: [ 'wp', 'i18n' ] }
	}
});
*/

mix
	.sass( 'src/styles/app.scss', 'dist/blocks.style.css' )
	.sass( 'src/styles/editor.scss', 'dist/blocks.editor.css' )
	.js( 'src/tinymce.js', 'dist/tinymce.js' );
