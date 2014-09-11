'use strict';

angular.module('cateredTo')
.directive('monthpane', function()
{
    var daysOfWeek = ['Su', 'M', 'Tu', 'We', 'Th', 'Fr', 'Sa'];

    function controller($scope)
    {
        $scope.daysOfWeek = daysOfWeek;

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
            current.setDate(1);
            current.setMonth(current.getMonth() + scope.ahead);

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
        replace: true,
        scope: {
            ahead: '@',
            classify: '&'
        },
        template: '<span class="monthpane">'
                    + '<div class="month-header">'
                        + '<span class="month-name">{{ first | date: \'MMMM\' }}</span>'
                        + '<span class="year">{{ first | date: \'yyyy\' }}</span>'
                    + '</div>'
                    + '<div class="daypane">'
                        + '<span class="day day-header" ng-repeat="dayName in daysOfWeek"><span class="txt">{{ dayName }}</span></span>'
                        + '<day ng-repeat="day in days" data="day"></day>'
                    + '</div>'
                + '</span>',
        link: link,
        controller: controller
    }
});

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
        replace: true,
        scope: {
            data: '='
        },
        template: '<span class="day" ng-class="data.classes">'
                    + '<div class="bg"></div>'
                    + '<div class="txt">{{ data.date.getDate() }}</div>'
                + '</span>',
        link: link
    }
});

