'use strict';

angular.module('cateredTo')
.controller('BookingCtrl', [

        '$scope', 'booking', 'Payment',
function($scope,   booking,   Payment)
{
    $scope.booking = booking;
    $scope.payment = new Payment();

    var testData = {card: 4111111111111111};
    angular.extend($scope.payment, testData);

    $scope.beginPayment = function()
    {

    }
}]);
