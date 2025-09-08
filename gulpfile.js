//npm install sass --save-dev
//npm install --save-dev gulp gulp-sass gulp-postcss autoprefixer cssnano browser-sync

//scripts in package.json
// "scripts": {
//     "watch": "gulp",
//     "build": "gulp build"
//   },

//npm run watch
//npm run build
'use strict';

// Load plugins
const {
    src,
    dest,
    watch,
    series,
    parallel
} = require('gulp');
const sass = require('gulp-sass')(require('sass'));
const postcss = require('gulp-postcss');
const autoprefixer = require('autoprefixer');

const cssnano = require('cssnano')({
    preset: ['default', {
        discardComments: {
            removeAll: true,
        },
    }]
});



const browsersync = require('browser-sync').create();

// File paths
const files = {
    scssPath: 'scss/**/*.scss', // Updated to watch all SCSS files in the scss folder
    cssPath: 'assets/css/style.css',
}

//temporary files
// const files = {
//     scssPath: 'scss/temporary.scss', // Updated to watch all SCSS files in the scss folder
//     cssPath: 'assets/css/temporary.css',
// }

// Sass task
function scssTask() {
    return src(files.scssPath)
        .pipe(sass().on('error', sass.logError)) // Error handling
        .pipe(dest('./assets/css/'))
        .pipe(postcss([autoprefixer(), cssnano]))
        .pipe(dest('./assets/css/'))
        .pipe(browsersync.stream()); // Stream changes to BrowserSync
}

// BrowserSync Serve
function browserSyncServe(cb) {
    browsersync.init({
        server: {
            baseDir: './'
        }
    });
    cb();
}

// BrowserSync Reload
function browserSyncReload(cb) {
    browsersync.reload();
    cb();
}

// Watch task
function watchTask() {
    watch(files.scssPath, series(scssTask)); // Watch SCSS and compile
    watch(['*.html', '*.js'], series(browserSyncReload)); // Watch for HTML and JS changes
}

// Default Gulp task
exports.default = series(
    scssTask,
    browserSyncServe,
    watchTask
);

// Build Gulp task
exports.build = series(
    scssTask
);