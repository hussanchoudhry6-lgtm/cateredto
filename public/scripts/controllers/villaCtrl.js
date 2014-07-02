'use strict';

angular.module('cateredTo')
.controller('VillaCtrl', [

        '$scope', 'ErrorHandler', '$state', 'villa', 'Booking',
function($scope,   ErrorHandler,   $state,   villa,   Booking) {

    console.log(villa);

    $scope.villa = villa;
    $scope.selected = {
        picture: villa.pic_list[0],
        offset: 0
    };

    $scope.getQuote = function()
    {
        var booking = new Booking();
        booking.strProperty = $scope.villa.strPropId;

        booking.strCheckIn  = $scope.details.strCheckIn;
        booking.intNights   = $scope.details.intNights;
        booking.intAdults   = $scope.details.intAdults;
        booking.intChildren = $scope.details.intChildren;
        booking.strPromotionCode = $scope.details.strPromotionCode;

        $scope.loading(true);
        return booking.$create(
            function()
            {
                $scope.loading(false);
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

    $scope.feedStyle = function(index)
    {
        return {
            left: (index * 164 - $scope.selected.offset * 164) + 'px'
        }
    }

    $scope.next = function()
    {
        $scope.selected.offset += 4;
        if ($scope.selected.offset >= $scope.villa.pic_list.length) {
            $scope.selected.offset = $scope.villa.pic_list.length - 1;
        }
    }

    $scope.previous = function()
    {
        $scope.selected.offset -= 4;
        if ($scope.selected.offset < 0) {
            $scope.selected.offset = 0;
        }
    }

    $scope.strToDate = function(str)
    {
        return new Date(str);
    }
}]);
