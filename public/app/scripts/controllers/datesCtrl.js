'use strict';

angular.module('cateredTo')
.controller('DatesCtrl', [

            '$scope',
    function($scope) {

        $scope.classifyDay = function(date)
        {
            return {
                booked: isBooked(date),
                disabled: isBeforeNow(date)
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

        function isBeforeNow(date)
        {
            return date < new Date();
        }

    }
]);
