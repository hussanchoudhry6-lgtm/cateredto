'use strict';

angular.module('cateredTo')
.directive('picture', [


function()
{
    return {
        restrict: 'E',
        scope: {
            info: '=',
            hasSpecial: '=',
            selectable: '@',
            selected: '=',
            srcProp: '@'
        },
        replace: true,
        template: '<span class="thumbnail" ng-class="classify()">'
                    + '<a class="clipper">'
                        + '<img ng-src="{{info[srcProp]}}"  />'
                    + '</a>'
                    + '<span ng-if="selectable" class="selectable"></span>'
                + '</span>',
        compile: function(element, attrs){
            if (!attrs.srcProp) { attrs.srcProp = 'thumbURL'; }
        },
        controller: function($scope)
        {
            $scope.classify = function()
            {
                return {
                    'has-special': $scope.hasSpecial,
                    'selected': $scope.selected
                };
            }
        },
        link: function(scope, element, attrs)
        {
            var clipper = element.children()[0];
            var image = angular.element(clipper).children()[0];

            image.onload = function()
            {
                var imageRatio = image.naturalWidth / image.naturalHeight;
                var aspectRatio = clipper.offsetWidth / clipper.offsetHeight;

                if (imageRatio > aspectRatio) {
                    angular.element(element).addClass('fit-height');
                } else {
                    angular.element(element).removeClass('fit-height');
                }
            }

            scope.$on('window.resize', function()
            {
                image.onload();
            });
        }
    }
}]);
