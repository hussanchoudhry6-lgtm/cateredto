module.exports = function(grunt) {

    grunt.initConfig({
        pkg: grunt.file.readJSON('package.json'),
        sass: {
            dist: {
                options: {
                    style: 'expanded',
                    debugInfo: false
                },
                files: {
                    'public/styles/main.css' : 'public/styles/main.scss',
                    'public/styles/main.ie.css' : 'public/styles/main.ie.scss'
                }
            }
        },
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
                    "public/components/angular/angular.min.js",
                    "public/components/angular-ui-router/release/angular-ui-router.min.js",
                    "public/components/angular-ui/build/angular-ui.min.js",
                    "public/components/angular-bootstrap/ui-bootstrap-tpls.min.js",
                    "public/components/angular-resource/angular-resource.min.js",
                    "public/components/angular-touch/angular-touch.min.js",
                    "public/components/angulartics/dist/angulartics.min.js",
                    "public/components/angulartics/dist/angulartics-ga.min.js",
                    "public/components/angular-sanitize/angular-sanitize.min.js",
                    "public/components/lodash/dist/lodash.underscore.min.js",
                    "public/components/angular-seo/angular-seo.js",
                    "public/components/visualcaptcha.angular/visualcaptcha.angular.js"
                ]
            },
            compat: {
                dest: 'public/compat.js',
                src: [
                    "public/compat/*.js",
                ]
            }
        },
        ngAnnotate: {
            options: {
                singleQuotes: true,
            },
            dist: {
                files: {
                    '<%= concat.dist.dest %>': ['<%= concat.dist.dest %>']
                }
            }
        },
        uglify: {
            options: {
                // the banner is inserted at the top of the output
                banner: '/*! <%= pkg.name %> <%= grunt.template.today("dd-mm-yyyy") %> */\n'
            },
            dist: {
                files: {
                    'public/<%= pkg.name %>.min.js': ['<%= concat.dist.dest %>']
                }
            },
            vendor: {
                files: {
                    'public/vendor.min.js': ['<%= concat.vendor.dest %>']
                }
            },
            compat: {
                files: {
                    'public/compat.min.js': ['<%= concat.compat.dest %>']
                }
            }
        },
        watch: {
            scripts: {
                files: ['public/scripts/**/*.js'],
                tasks: ['dist']
            },
            vendor: {
                files: ['public/components/**/*.js'],
                tasks: ['vendor']
            },
            compat: {
                files: ['public/compat/**/*.js'],
                tasks: ['compat']
            },
            sass: {
                files: ['public/**/*.scss'],
                tasks: ['sass']
            }
        },
        jshint: {
            options: {
                predef: ["angular", "window", "document", "localStorage", "addthis"],
                globalstrict: true
            },
            files: ['Gruntfile.js', 'public/scripts/**/*.js']
        }
    });

    grunt.loadNpmTasks('grunt-contrib-sass');
    grunt.loadNpmTasks('grunt-contrib-concat');
    grunt.loadNpmTasks('grunt-ng-annotate');
    grunt.loadNpmTasks('grunt-contrib-uglify');
    grunt.loadNpmTasks('grunt-contrib-watch');
    grunt.loadNpmTasks('grunt-contrib-jshint');

    grunt.registerTask('default', ['dist', 'vendor', 'compat', 'sass']);
    grunt.registerTask('dist',   ['concat:dist', 'ngAnnotate:dist', 'uglify:dist']);
    grunt.registerTask('vendor', ['concat:vendor', 'uglify:vendor']);
    grunt.registerTask('compat', ['concat:compat', 'uglify:compat']);
};
