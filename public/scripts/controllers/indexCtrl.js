'use strict';

angular.module('cateredTo')
.controller('IndexCtrl', [

        '$rootScope', 'Loading', 'Alert', 'ErrorHandler', '$modal', 'Search', 'Page', '$window', '$timeout', 'Head', 'StartupInfo',
function($scope,   Loading,   Alert,   ErrorHandler,   $modal,   Search,   Page,   $window,   $timeout,   Head,   StartupInfo)
{
    function init()
    {
        calcIsMobile();

        if (!localStorage.getItem('cateredTo')) {
            localStorage.setItem('cateredTo', true);
            mailingList();
        }
    }

    $scope.head = Head;
    $scope.search = Search;
    $scope.loading = Loading;
    $scope.startupInfo = StartupInfo;

    $scope.isHome = false;
    $scope.navCollapsed = true;

    $scope.details = {
        checkin: $scope.search.args.checkin,
        checkout: $scope.search.args.checkout,
        intAdults: $scope.search.args.adults,
        intChildren: $scope.search.args.children,
        intNights: 0,
        strPromotionCode: null,
        missingRequired: function()
        {
            return !this.checkin || !this.checkout || !this.intAdults;
        },
        minCheckoutDate: function()
        {
            return this.checkin ? this.checkin : $scope.startupInfo.dMinStartDate;
        },
        minSearchCheckoutDate: function()
        {
            return $scope.search.args.checkin ? $scope.search.args.checkin : $scope.startupInfo.dMinStartDate;
        },
        checkoutPopulate: function()
        {
            if (!this.checkout) {
                this.checkout = this.checkin;
            }
        },
        toggleCoupon: function(coupon)
        {
            if (this.strPromotionCode == coupon) {
                this.strPromotionCode = null;
            } else {
                this.strPromotionCode = coupon;
            }
        },
        setCoupon: function(coupon)
        {
            this.strPromotionCode = coupon;
        },
        isCouponSelected: function(coupon)
        {
            return this.strPromotionCode == coupon;
        }
    };


    Page.query().$promise.then(function(data)
    {
        $scope.pages = data;
    });

    $scope.$on('$stateChangeSuccess',
    function(event, toState, toParams, fromState, fromParams)
    {
        $scope.isHome = toState.name == 'home';
        ErrorHandler.clear();

        if (fromState.name == 'villas' || fromState.name == 'villas.map') {
            $scope.details.checkin = $scope.search.args.checkin;
            $scope.details.checkout = $scope.search.args.checkout;
            $scope.details.intAdults = $scope.search.args.adults;
            $scope.details.intChildren = $scope.search.args.children;
        }
    });

    $scope.$on('$stateChangeError',
    function(event, toState, toParams, fromState, fromParams, error)
    {
        if (console) console.log('Error changing state', toState, toParams, fromState, fromParams, error);
    });

    $scope.$on('alert', function(event, msg)
    {
        Alert(msg);
    });

    $scope.$on('validation', function(event, messages)
    {
        ErrorHandler.setValidationMessages(messages);
    });

    var lastResize = null;
    var timeout = null;
    $window.onresize = function()
    {
        calcIsMobile();

        lastResize = new Date().getTime();
        if (!timeout) {
            timeout = checkLastResize();
        }
    }

    function calcIsMobile()
    {
        $scope.isMobile = getWindowWidth() < 768;
    }

    function checkLastResize()
    {
        return $timeout(function()
        {
            var time = new Date().getTime();
            if (time - lastResize >= 100) {
                timeout = null;
                $scope.$broadcast('window.resize');
            } else {
                timeout = checkLastResize();
            }
        }, 150)
    }

    function getWindowWidth()
    {
        if (window.innerWidth) {
            return self.innerWidth;
        }
        else if (document.documentElement && document.documentElement.clientHeight) {
            return document.documentElement.clientWidth;
        }
        else if (document.body) {
            return document.body.clientWidth;
        }

        throw 'Unable to get window width.';
    }

    function mailingList()
    {
        var modalInstance = $modal.open({
            templateUrl: 'views/home/mailing-list.html',
        });
    }

    $scope.prevent = function($event)
    {
        $event.preventDefault();
        $event.stopPropagation();
    };

    init();

}]);
