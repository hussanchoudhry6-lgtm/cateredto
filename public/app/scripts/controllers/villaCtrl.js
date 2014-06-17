'use strict';

angular.module('cateredTo')
.controller('VillaCtrl', [

        '$scope', 'ErrorHandler', '$state', 'villa', 'Booking',
function($scope,   ErrorHandler,   $state,   villa,   Booking) {

    $scope.dates = {};
    $scope.villa = villa;


    $scope.bookNow = function()
    {
        var booking = new Booking();
        booking.strProperty = $scope.villa.strPropId;
        booking.strCheckIn = $scope.dates.strCheckIn;
        booking.intNights = $scope.dates.intNights;

        booking.$create(
            function() {
                $state.go('booking.details', {id: booking.id});
            },
            ErrorHandler.response
        );
    }
}]);
