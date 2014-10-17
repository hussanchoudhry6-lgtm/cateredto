'use strict';

angular.module('cateredTo')
.controller('BookingCtrl', [

        '$scope', 'booking', 'UsStates', 'Countries', '$state', '$sce', 'terms', '$rootScope', 'Loading',
function($scope,   booking,   UsStates,   Countries,   $state,   $sce,   terms,   $rootScope,   loading)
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
    $rootScope.sendBooking = false;


    $scope.head.set({
        title: 'Booking'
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
                    $scope.eCommerce.step2($scope.booking);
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

                loading(true);
                $scope.booking.$finalize(function()
                {
                    $rootScope.sendBooking = false;
                    $scope.eCommerce.finalize($scope.booking);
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
                if (!window.ga) {
                    return;
                }

                var ga = window.ga;
                ga(function()
                {
                    ga('require', 'ecommerce');

                    var trans = {
                        'id': $scope.booking.id,
                        'affiliation': '',
                        'revenue': parseFloat($scope.booking.dblTotalGoods),
                        'shipping': 0,
                        'tax': parseFloat($scope.booking.dblTotalTax),
                        'currency': 'USD'
                    };

                    var item = {
                        'id': $scope.booking.id,
                        'name': $scope.booking.property.strName,
                        'sku': $scope.booking.property.strPropId,
                        'category': 'Villa Reservation',
                        'price': parseFloat($scope.booking.dblTotalGoods),
                        'quantity': '1',
                        'currency': 'USD'
                    };

                    // if (window.console) {
                    //     window.console.log($scope.booking);
                    //     window.console.log(trans);
                    //     window.console.log(item);
                    // }

                    ga('ecommerce:addTransaction', trans);
                    ga('ecommerce:addItem', item);
                    ga('ecommerce:send');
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
