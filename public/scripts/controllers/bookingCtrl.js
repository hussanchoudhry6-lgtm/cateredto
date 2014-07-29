'use strict';

angular.module('cateredTo')
.controller('BookingCtrl', [

        '$scope', 'booking', 'Card',
function($scope,   booking,   Card)
{
    $scope.booking = booking;
    $scope.card = new Card();
    $scope.sameBillingAddress = true;

    var testData = {
        card: 4111111111111111,
        strName: "Mr Digital AT Designwerk",
        intExpMonth: "9",
        intExpYear: "2015",
        strEmail: "digital@designwerk.co.uk"
    };
    angular.extend($scope.card, testData);


    $scope.pay = function()
    {
        $scope.loading(true);
        $scope.card.$create();
    }

    $scope.resetCard = function()
    {
        $scope.card = new Card();
    }
}]);
