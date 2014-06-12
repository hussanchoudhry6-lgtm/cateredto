'use strict';

angular.module('cateredTo')
.controller('DetailsCtrl', [

        '$scope', 'UsStates', 'Countries', 'Booking', 'Alert',
function($scope,   UsStates,   Countries,   Booking,   Alert)
{
    $scope.UsStates = UsStates;
    $scope.Countries = Countries;

    $scope.submit = function()
    {
        var info = angular.extend({}, $scope.details);
        info.strCheckIn = $scope.booking.strCheckIn;
        info.intNights = $scope.booking.intNights;
        info.strProperty = $scope.villa.strId;
        var booking = new Booking(info);

        console.log(info);
        console.log(booking);

        booking.$create(function() {

        }, function() {
            Alert('Sorry, we are unable to process your booking online at this time.');
        });
    }
}]);
