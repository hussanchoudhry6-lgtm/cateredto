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


    $scope.requote = function()
    {
        $scope.booking.$requote();
    }

    $scope.currentStep = function()
    {
        return $state.current.name;
    };

    $scope.stepNext = function()
    {
        var step = $scope.currentStep();
        if (step == 'booking.details') {
            $state.go('booking.confirmation');
        }
        else if (step == 'booking.confirmation') {
            $scope.booking.$update(function()
            {

            });
        }
    };

    $scope.stepBack = function()
    {
        var step = $scope.currentStep();
        if (step == 'booking.details') {
            $state.go('villa.description', {slug: booking.property.slug});
        }
        else if (step == 'booking.confirmation') {
            $state.go('booking.details');
        }
    };

}]);
