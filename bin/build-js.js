/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
var compressor = require('node-minify');

function build(comp) {
  console.log("running build() ... ");
  minifyJS(comp);
}

function minifyJS(comp) {
  console.log("minify js scripts ... ");
  compressor.minify({
    compressor: comp,
    input: 'src/js/*.js',
    output: 'dist/$1.js'
  }).then(function (min) {
    //console.log(min);
  });
  compressor.minify({
    compressor: comp,
    input: 'src/js/tinymce/*.js',
    output: 'dist/tinymce-plugin.js'
  });
}
(function () {
  var comp = 'babel-minify';
  if (process.argv.length === 3) {
    comp = process.argv[2];
  }
  build(comp);
}());
