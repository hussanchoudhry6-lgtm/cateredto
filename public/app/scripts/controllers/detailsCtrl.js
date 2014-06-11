'use strict';

angular.module('cateredTo')
.controller('DetailsCtrl', [

        '$scope', 'UsStates', 'Countries', 'Booking',
function($scope,   UsStates,   Countries,   Booking)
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

        });
    }
}]);
