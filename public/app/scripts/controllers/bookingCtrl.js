'use strict';

angular.module('cateredTo')
.controller('BookingCtrl', [

        '$scope', 'ErrorHandler', 'Alert', 'booking', 'Card',
function($scope,   ErrorHandler,   Alert,   booking,   Card)
{
    $scope.booking = booking;
    $scope.card = new Card();

    var testData = {card: 4111111111111111};
    angular.extend($scope.card, testData);


    $scope.beginPayment = function()
    {
        $scope.loading(true);
        $scope.card.$create(
            function()
            {
                $scope.loading(false);
            },
            ErrorHandler.response
        );
    }

    $scope.finalizePayment = function()
    {
        Alert('Not implemented yet.');
    }

    $scope.resetCard = function()
    {
        $scope.card = new Card();
    }
}]);
