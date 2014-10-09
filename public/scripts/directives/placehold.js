"use strict";

angular.module('cateredTo')
.directive('placehold', [

        '$timeout',
function($timeout)
{
    return {
        restrict: 'A',
        transclude: true,
        scope: {
            placehold: '@'
        },
        template:   '<div ng-transclude></div>' +
                    '<label for="{{ name }}" >{{ placehold }}</label>',
        link: function(scope, element, attr)
        {
            var el = angular.element(element);
            el.addClass('placehold');

            var input = el.find('input');
            if (!input[0]) {
                input = el.find('select');
            }

            var placehold = function () {
                element.addClass('placeheld');
            };

            var unplacehold = function () {
                element.removeClass('placeheld');
            };

            input.bind('focus', function () {
                unplacehold();
            });

            input.bind('blur', check);

            function check() {
                if (input[0] && input[0].value === '') {
                    placehold();
                } else {
                    unplacehold();
                }
            }

            $timeout(function()
            {
                check();
            });
        }
    };
}]);
