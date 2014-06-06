'use strict';

angular.module('cateredTo')
.directive('monthpane', function()
{
    function controller($scope)
    {
        $scope.$on('monthpane.reclassify', function(event) {
            for (var i = 0; i < $scope.days.length; i++) {
                var obj = $scope.days[i];

                obj.classes = obj.date ? $scope.classify()(obj.date) : {empty: true}
            }
        });
    }

    function link(scope, element, attrs) {

        scope.ahead = parseInt(scope.ahead);
        scope.startDay = 0;
        scope.days = [];
        makeDates();

        function makeDates()
        {
            var current = new Date();
            current.setHours(12, 0, 0);
            current.setMonth(current.getMonth() + scope.ahead);
            current.setDate(1);

            scope.first = new Date(current);

            var n = 0;
            var nBlanks = current.getDay() - scope.startDay;
            while (n < nBlanks) {
                scope.days[n++] = createDay(null);
            }

            while (current.getMonth() == scope.first.getMonth()) {
                scope.days[n++] = createDay(new Date(current));
                current.setDate(current.getDate() + 1);
            }

            while (n < 35) {
                scope.days[n++] = createDay(null);
            }
        }

        function createDay(date)
        {
            return {
                date: date,
                classes: date ? scope.classify()(date) : {empty: true}
            }
        }
    }

    return {
        restrict: 'E',
        scope: {
            ahead: '@',
            classify: '&'
        },
        template: '<div class="monthpane"><div>{{ first.getMonth() }}</div>'
                    + '<div class="daypane"><day ng-repeat="day in days" data="day"></day></div>'
                + '</div>',
        link: link,
        controller: controller
    }
});
