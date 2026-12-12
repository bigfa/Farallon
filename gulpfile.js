'use strict';

const gulp = require('gulp');
const uglify = require('gulp-uglify');
const plumber = require('gulp-plumber');
const postcss = require('gulp-postcss');
const autoprefixer = require('autoprefixer');
const cssnano = require('cssnano');
const sass = require('gulp-sass')(require('sass'));
const rename = require('gulp-rename');
const ts = require('gulp-typescript');

function fonts() {
    return gulp.src('./fonts/*').pipe(gulp.dest('./build/fonts/'));
}

function images() {
    return gulp.src('./images/*.{png,jpg,jpeg,gif,svg}').pipe(gulp.dest('./build/images/'));
}

function css() {
    return gulp
        .src('./scss/app.scss')
        .pipe(sass({ outputStyle: 'compressed' }).on('error', sass.logError))
        .pipe(rename({ suffix: '.min' }))
        .pipe(postcss([autoprefixer(), cssnano()]))
        .pipe(gulp.dest('./build/css/'));
}

function settingCss() {
    return gulp
        .src('./scss/setting.scss')
        .pipe(sass({ outputStyle: 'compressed' }).on('error', sass.logError))
        .pipe(rename({ suffix: '.min' }))
        .pipe(postcss([autoprefixer(), cssnano()]))
        .pipe(gulp.dest('./build/css/'));
}

function setting() {
    return gulp
        .src(['./js/setting.ts'])
        .pipe(
            ts({
                noImplicitAny: true,
                strictNullChecks: true,
                outFile: 'setting.js',
                target: 'es5',
                lib: ['dom', 'dom.iterable', 'es2015'],
            })
        )
        .pipe(uglify())
        .pipe(rename({ suffix: '.min' }))
        .pipe(gulp.dest('./build/js/'));
}

// Transpile, concatenate and minify scripts
function scripts() {
    return gulp
        .src(['./js/app.ts', './js/extensions/*.ts', './js/modules/*.ts'])
        .pipe(
            ts({
                noImplicitAny: true,
                strictNullChecks: true,
                outFile: 'app.js',
                target: 'es5',
                lib: ['dom', 'dom.iterable', 'es2015'],
            })
        )
        .pipe(uglify())
        .pipe(rename({ suffix: '.min' }))
        .pipe(gulp.dest('./build/js/'));
}

function watchTaskWrapper(task) {
    return function wrappedTask() {
        return task().pipe(plumber());
    };
}

// Watch files
function watchFiles() {
    gulp.watch(['./js/modules/*.ts', './js/extensions/*.ts', './js/app.ts'], gulp.series(watchTaskWrapper(scripts)));
    gulp.watch(
        [
            './scss/app.scss',
            './scss/modules/*.scss',
            './scss/templates/*.scss',
            './scss/base/*.scss',
            './scss/components/*.scss',
            './scss/layout/*.scss',
            './scss/utilities/*.scss',
        ],
        gulp.series(watchTaskWrapper(css))
    );
    gulp.watch(['./scss/setting.scss'], gulp.series(watchTaskWrapper(settingCss)));
    gulp.watch(['./js/setting.ts'], gulp.series(watchTaskWrapper(setting)));
}

const js = gulp.series(scripts);
const build = gulp.parallel(css, fonts, js, images, settingCss, setting);
const watch = gulp.series(build, watchFiles);

exports.css = css;
exports.js = js;
exports.build = build;
exports.watch = watch;
exports.default = build;
