'use strict';

angular.module('cateredTo')
.controller('BookingCtrl', [

        '$scope', 'booking', 'UsStates', 'Countries', '$state', '$sce', 'terms', '$rootScope',
function($scope,   booking,   UsStates,   Countries,   $state,   $sce,   terms,   $rootScope)
{
    function init()
    {
        $scope.step = currentStep();

        if (window.ga) {
            ga = window.ga;
            ga('require', 'ecommerce');
        }
    }


    $scope.booking = booking;
    $scope.card = {};
    $scope.UsStates = UsStates;
    $scope.Countries = Countries;
    $scope.terms = $sce.trustAsHtml(terms);
    $scope.step = null;
    $rootScope.sendBooking = false;


    $scope.head.set({
        title: 'Booking | Catered To'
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
                $rootScope.sendBooking = true;
                $scope.booking = angular.extend($scope.booking, $scope.card);
                $scope.booking.$finalize(function()
                {
                    $rootScope.sendBooking = false;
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
            initialize: function()
            {
                console.log('ecommerce start');
                if (!window.ga) {
                    return;
                }

                ga = window.ga;

                ga(function()
                {
                    ga('ecommerce:addTransaction', {
                      'id': $scope.booking.id,
                      'revenue': $scope.booking.dblAmount,
                      'tax': $scope.booking.dblTax,
                      'shipping': $scope.booking.blnAcceptCSA ? $scope.booking.dblCSAAmount : 0
                    });

                    ga('ecommerce:addItem', {
                      'id': $scope.booking.id,
                      'name': $scope.booking.property.strName,
                      'sku': $scope.booking.property.strPropId,
                      'price': $scope.booking.dblAmount,
                      'quantity': '1'
                    });

                    ga('ecommerce:send');
                    console.log('ecommerce done');
                });
            }
        },
    };

    $scope.$on('$stateChangeSuccess',
    function(event, toState, toParams, fromState, fromParams)
    {
        $scope.step = currentStep();
        if ($scope.step.initialize) {
            $scope.step.initialize();
        }
    });

    $scope.requote = function()
    {
        $scope.booking.$requote();
    };

    $scope.stepName = function()
    {
        return $state.current.name;
    };

    function currentStep()
    {
        return steps[$state.current.name];
    }

    init();

}]);
