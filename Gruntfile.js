module.exports = function(grunt) {

    grunt.initConfig({
        pkg: grunt.file.readJSON('package.json'),
        concat: {
            options: {
                // define a string to put between each file in the concatenated output
                separator: ';'
            },
            dist: {
                dest: 'public/<%= pkg.name %>.js',
                src: [
                    "public/components/dw-ng-commons/src/app.js",
                    "public/components/dw-ng-commons/src/services/alert.js",
                    "public/components/dw-ng-commons/src/services/confirm.js",
                    "public/components/dw-ng-commons/src/services/errorHandler.js",
                    "public/components/dw-ng-commons/src/services/loading.js",
                    "public/components/dw-ng-commons/src/services/dwHttpInterceptor.js",
                    "public/components/dw-ng-commons/src/directives/formGroup.js",
                    "public/scripts/**/*.js"
                ]
            },
            vendor: {
                dest: 'public/vendor.js',
                src: [
                    "public/components/angular/angular.js",
                    "public/components/angular-ui-router/release/angular-ui-router.js",
                    "public/components/angular-ui/build/angular-ui.js",
                    "public/components/angular-bootstrap/ui-bootstrap-tpls.js",
                    "public/components/angular-resource/angular-resource.js",
                    "public/components/angular-touch/angular-touch.min.js",
                    "public/components/angulartics/dist/angulartics.min.js",
                    "public/components/angulartics/dist/angulartics-ga.min.js",
                    "public/components/angular-sanitize/angular-sanitize.min.js",
                    "public/components/lodash/dist/lodash.underscore.min.js",
                    "public/components/angular-google-maps/dist/angular-google-maps.js",
                    "public/components/angular-seo/angular-seo.js"
                ]
            }
        },
        uglify: {
            options: {
                // the banner is inserted at the top of the output
                banner: '/*! <%= pkg.name %> <%= grunt.template.today("dd-mm-yyyy") %> */\n'
            },
            dist: {
                files: {
                    'public/<%= pkg.name %>.min.js': ['public/<%= pkg.name %>.js']
                }
            }
        }
    });

    grunt.loadNpmTasks('grunt-contrib-concat');
    grunt.loadNpmTasks('grunt-contrib-uglify');

    grunt.registerTask('default', ['concat:dist', 'uglify:dist']);
    grunt.registerTask('all', ['concat', 'uglify']);
}
