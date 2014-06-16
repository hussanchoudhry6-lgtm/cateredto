'use strict';

angular.module('cateredTo')
.controller('BookingCtrl', [

        '$scope', 'booking',
function($scope,   booking)
{
    $scope.booking = booking;
}]);
