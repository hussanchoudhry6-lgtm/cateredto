'use strict';

angular.module('cateredTo')
.controller('BookingCtrl', [

        '$scope', 'ErrorHandler', 'booking', 'Payment',
function($scope,   ErrorHandler,   booking,   Payment)
{
    $scope.booking = booking;
    $scope.payment = new Payment();

    var testData = {card: 4111111111111111};
    angular.extend($scope.payment, testData);


    $scope.beginPayment = function()
    {
        var payment = new Payment($scope.payment);
        payment.$create(
            function()
            {

            },
            ErrorHandler.response
        );
    }
}]);
