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
            var imageHeight = image.naturalHeight || image.height;
            var imageWidth = image.naturalWidth || image.width;
            var imageRatio = imageWidth / imageHeight;
            var aspectRatio = clipper.offsetWidth / clipper.offsetHeight;

            if (imageRatio > aspectRatio) {
                angular.element(element).addClass('fit-height');
            } else {
                angular.element(element).removeClass('fit-height');
            }
        };

        scope.$on('window.resize', function()
        {
            image.onload();
        });
    }

    function controller($scope)
    {
        $scope.classify = function()
        {
            return {
                'has-special': $scope.hasSpecial,
                'selected': $scope.selected
            };
        };
    }

    return {
        scope: {
            src: '=',
            hasSpecial: '=',
            selectable: '@',
            selected: '=',
        },
        replace: true,
        controller: controller,
        link: link,
        template: '<span class="thumbnail" ng-class="classify()">' +
                    '<a class="clipper">' +
                        '<img ng-src="{{src}}"  />' +
                    '</a>' +
                    '<span ng-if="selectable" class="selectable"></span>' +
                '</span>',
    };

}]);
