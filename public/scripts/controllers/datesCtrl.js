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

        var d = $scope.details;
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
        var cls = bookedType(date);
        var classes = {
            disabled: isBeforeNow(date),
            selected: isWithinSelection(date)
        }
        if (cls) {
            classes[cls] = true;
        }
        return classes;
    }

    $scope.isValidBooking = function()
    {
        var d = $scope.details;
        if (!d.checkin || ! d.checkout) {
            return false;
        }
        return !isBeforeNow(d.checkin) && !$scope.isClashedBooking();
    }

    function bookedType(date)
    {
        var booked = $scope.villa.non_avail_dates;
        for (var idx = 0; idx < booked.length; idx++) {

            var booking = booked[idx];
            var inDiff = dateCmp(date, new Date(booking.dtFromDate));
            if (inDiff < 0) {
                continue;
            }

            var outDiff = dateCmp(date, new Date(booking.dtToDate));
            if (outDiff > 0) {
                continue;
            }

            if (inDiff == 0) {
                return 'checkin';
            }
            if (outDiff == 0) {
                return 'checkout';
            }

            return 'reserved';
        }
        return false;
    }

    function isWithinSelection(date)
    {
        var d = $scope.details;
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
        var d = $scope.details;
        if (!d.checkin || !d.checkout) {
            return false;
        }

        var booked = $scope.villa.non_avail_dates;
        for (var idx = 0; idx < booked.length; idx++) {

            var booking = booked[idx];
            var from = new Date(booking.dtFromDate);
            var to = new Date(booking.dtToDate);
            if (from >= d.checkin && from < d.checkout) {
                return true;
            }

            if (to > d.checkin && to <= d.checkout) {
                return true;
            }
        }
        return false;
    }

    function dateCmp(a, b)
    {
        var diff = a.getFullYear() - b.getFullYear();
        if (diff) {
            return diff;
        }
        diff = a.getMonth() - b.getMonth();
        if (diff) {
            return diff;
        }
        return a.getDate() - b.getDate();
    }

}]);
