'use strict';

angular.module('cateredTo')
.controller('VillaCtrl',

    function($scope, $state, villa, Booking, Alert) {

        console.log(villa);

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
                function() {
                    Alert('Sorry, we are unable to take your booking at the moment.');
                }
            );
        }
    }
);
