'use strict';

angular.module('cateredTo')
.directive('day', function()
{
    function link(scope, element, attrs)
    {
        element.on('click', function() {
            scope.$apply(function() {
                scope.$emit('day.click', scope.data);
            });
        });
    }

    return {
        restrict: 'E',
        scope: {
            data: '='
        },
        template: '<div class="day" ng-class="data.classes">{{ data.date.getDate() }}</div>',
        link: link
    }
});
