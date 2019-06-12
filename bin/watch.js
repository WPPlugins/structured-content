/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
var cp = require('child_process');
var chokidar = require('chokidar');

run();
var log = console.log.bind(console);

chokidar.watch('src/js/**/*.js', {
  ignored: /[\/\\]\./,
  persistent: true
})
        .on('change', path => {
          log('file ' + path + ' changed ...');
          run();
        })
        .on('add', path => {
          log('file ' + path + ' added ...');
          run();
        })
        .on('error', error => log('Watcher error: ${error}'));

function run() {
  cp.spawn('npm.cmd', ['run', 'build-js', 'no-compress'], {stdio: 'inherit'});
}

