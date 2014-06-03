'use strict';

angular.module('cateredTo')
.controller('DatesCtrl', [

            '$scope',
    function($scope) {

        $scope.today = new Date();
        $scope.today.setHours(12);
        $scope.dates = {};

        $scope.$on('day.click', function(event, data) {
            if (!$scope.dates.checkin) {
                $scope.dates.checkin = data.date;
            } else if (!$scope.dates.checkout) {
                $scope.dates.checkout = data.date;
            } else {
                $scope.dates.checkin = data.date;
                $scope.dates.checkout = null;
            }
            $scope.$broadcast('monthpane.reclassify');
        });

        $scope.classifyDay = function(date)
        {
            return {
                booked: isBooked(date),
                disabled: isBeforeNow(date),
                selected: isWithinSelection(date)
            }
        }

        function isBooked(date)
        {
            var booked = $scope.villa.arrNonAvailDates.clsNonAvailDates;
            for (var idx = 0; idx < booked.length; idx++) {

                var booking = booked[idx];
                if (date >= new Date(booking.dtFromDate) && date <= new Date(booking.dtToDate)) {
                    return true;
                }
            }
            return false
        }

        function isWithinSelection(date)
        {
            if (!$scope.dates.checkin) {
                return false;
            } else if (!$scope.dates.checkout) {
                return date == $scope.dates.checkin;
            }
            return date >= $scope.dates.checkin && date <= $scope.dates.checkout;
        }

        function isBeforeNow(date)
        {
            return date < $scope.today;
        }

    }
]);
