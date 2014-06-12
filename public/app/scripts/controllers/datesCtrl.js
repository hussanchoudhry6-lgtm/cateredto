'use strict';

angular.module('cateredTo')
.controller('DatesCtrl', [

        '$scope', '$filter',
function($scope,   $filter)
{
    $scope.today = new Date();
    $scope.today.setHours(12, 0, 0);


    $scope.$on('day.click', function(event, data)
    {
        if (data.classes.disabled) {
            return;
        }

        var d = $scope.booking;
        var date = new Date(data.date);

        if (!d.checkin) {
            d.checkin = date;
        }
        else if (!d.checkout) {
            if (date < d.checkin) {
                d.checkout = d.checkin;
                d.checkin = date;
            }
            else {
                d.checkout = date;
            }
            d.strCheckIn = $filter('date')(d.checkin, "MM/dd/yyyy");
            d.intNights = daysBetween(d.checkin, d.checkout);
        }
        else {
            d.checkin = date;
            d.checkout = null;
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

    $scope.isValidBooking = function()
    {
        var d = $scope.booking;
        if (!d.checkin || ! d.checkout) {
            return false;
        }
        return !isBeforeNow(d.checkin) && !$scope.isClashedBooking();
    }

    $scope.isBookingClashed = function()
    {
        var d = $scope.booking;
    }

    function isBooked(date)
    {
        var booked = $scope.villa.non_avail_dates;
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
        var d = $scope.booking;
        if (!d.checkin) {
            return false;
        } else if (!d.checkout) {
            return date.getFullYear() == d.checkin.getFullYear()
                && date.getMonth() == d.checkin.getMonth()
                && date.getDate() == d.checkin.getDate();
        }
        return date >= d.checkin && date <= d.checkout;
    }

    function isBeforeNow(date)
    {
        return date < $scope.today;
    }

    function daysBetween(checkin, checkout)
    {
        var one = new Date(checkin.getFullYear(), checkin.getMonth(), checkin.getDate());
        var two = new Date(checkout.getFullYear(), checkout.getMonth(), checkout.getDate());

        var millisecondsPerDay = 1000 * 60 * 60 * 24;
        var millisBetween = two.getTime() - one.getTime();
        var days = millisBetween / millisecondsPerDay;

        return Math.floor(days);
    }

    $scope.isClashedBooking = function()
    {
        var d = $scope.booking;
        if (!d.checkin || !d.checkout) {
            return false;
        }

        var booked = $scope.villa.non_avail_dates;
        for (var idx = 0; idx < booked.length; idx++) {

            var booking = booked[idx];
            if (new Date(booking.dtFromDate) >= d.checkin && new Date(booking.dtFromDate) <= d.checkout) {
                return true;
            }

            if (new Date(booking.dtToDate) >= d.checkin && new Date(booking.dtToDate) <= d.checkout) {
                return true;
            }
        }
        return false;
    }

}]);
