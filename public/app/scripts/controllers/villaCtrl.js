'use strict';

angular.module('cateredTo')
.controller('VillaCtrl', [

        '$scope', 'ErrorHandler', '$state', 'villa', 'Booking',
function($scope,   ErrorHandler,   $state,   villa,   Booking) {

    $scope.villa = villa;
    $scope.selected = {
        picture: villa.pic_list[0],
        offset: 0
    };

    $scope.getQuote = function()
    {
        var booking = new Booking();
        booking.strProperty = $scope.villa.strPropId;

        booking.strCheckIn = $scope.details.strCheckIn;
        booking.intNights = $scope.details.intNights;

        booking.intAdults = $scope.details.intAdults;
        booking.intChildren = $scope.details.intChildren;

        $scope.loading(true);
        return booking.$create(
            function()
            {
                $scope.booking = booking;
            },
            ErrorHandler.response
        );
    }

    $scope.bookNow = function()
    {
        if ($scope.booking) {
            $state.go('booking.details', {id: $scope.booking.id});
        }
        else {
            $scope.getQuote().then(function() {
                $state.go('booking.details', {id: $scope.booking.id});
            });
        }
    }
}]);
