'use strict';

angular.module('cateredTo')
.controller('BookingCtrl', [

        '$scope', 'booking', 'UsStates', 'Countries', '$state', '$sce', 'terms',
function($scope,   booking,   UsStates,   Countries,   $state,   $sce,   terms)
{
    $scope.booking = booking;
    $scope.UsStates = UsStates;
    $scope.Countries = Countries;
    $scope.terms = $sce.trustAsHtml(terms);

    $scope.currentStep = function()
    {
        return $state.current.name;
    };

}]);
