'use strict';

angular.module('cateredTo')
.directive('day', function()
{
    function link(scope, element, attrs)
    {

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
