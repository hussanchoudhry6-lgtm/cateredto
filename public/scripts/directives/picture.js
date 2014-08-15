'use strict';

angular.module('cateredTo')
.directive('picture', [


function()
{
    function link(scope, element, attrs)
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

    function compile(element, attrs){
        if (!attrs.srcProp) { attrs.srcProp = 'thumbURL'; }

        return link;
    }

    function controller($scope)
    {
        $scope.classify = function()
        {
            return {
                'has-special': $scope.hasSpecial,
                'selected': $scope.selected
            };
        }
    }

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
        compile: compile,
        controller: controller,
        template: '<span class="thumbnail" ng-class="classify()">'
                    + '<a class="clipper">'
                        + '<img ng-src="{{info[srcProp]}}"  />'
                    + '</a>'
                    + '<span ng-if="selectable" class="selectable"></span>'
                + '</span>',
    }
}]);
