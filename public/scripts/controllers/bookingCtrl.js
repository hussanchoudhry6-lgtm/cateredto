'use strict';

angular.module('cateredTo')
.controller('BookingCtrl', [

        '$scope', 'booking', 'UsStates', 'Countries', '$state', '$sce', 'terms',
function($scope,   booking,   UsStates,   Countries,   $state,   $sce,   terms)
{
    function init()
    {
        $scope.step = currentStep();
    }


    $scope.booking = booking;
    $scope.card = {};
    $scope.UsStates = UsStates;
    $scope.Countries = Countries;
    $scope.terms = $sce.trustAsHtml(terms);
    $scope.step = null;

    $scope.head.set({
        title: 'Catered To - Booking'
    });

    var steps = {
        'booking.details': {
            name: 'details',
            nextButton: 'Next',
            backButton: 'Edit Booking',
            next: function()
            {
                $scope.booking = angular.extend($scope.booking, $scope.card);
                $scope.booking.$update(function()
                {
                    $state.go('booking.summary');
                });
            },
            back: function()
            {
                $state.go('villa.description', {slug: booking.property.slug});
            }
        },
        'booking.summary': {
            name: 'summary',
            nextButton: 'Finalize',
            backButton: 'Edit Details',
            next: function()
            {
                $scope.booking = angular.extend($scope.booking, $scope.card);
                $scope.booking.$finalize(function()
                {
                    $state.go('booking.confirmation');
                });
            },
            back: function()
            {
                $state.go('booking.details', {slug: booking.property.slug});
            }
        },
        'booking.confirmation': {
            name: 'confirmation',
            printButton: true,
        },
    };

    $scope.$on('$stateChangeSuccess',
    function(event, toState, toParams, fromState, fromParams)
    {
        $scope.step = currentStep();
    });

    $scope.requote = function()
    {
        $scope.booking.$requote();
    }

    $scope.stepName = function()
    {
        return $state.current.name;
    };

    function currentStep()
    {
        return steps[$state.current.name];
    }

}]);
