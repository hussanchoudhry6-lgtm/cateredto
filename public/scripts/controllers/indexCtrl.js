'use strict';

angular.module('cateredTo')
.controller('IndexCtrl', [

        '$rootScope', 'Loading', 'Alert', 'ErrorHandler', '$modal', 'Search', 'Page', '$window', '$timeout', 'Head', 'StartupInfo',
function($rootScope,   Loading,   Alert,   ErrorHandler,   $modal,   Search,   Page,   $window,   $timeout,   Head,   StartupInfo)
{
    function init()
    {
        calcIsMobile();

        if (!localStorage.getItem('cateredTo')) {
            localStorage.setItem('cateredTo', true);
            mailingList();
        }
    }

    $rootScope.head = Head;
    $rootScope.search = Search;
    $rootScope.loading = Loading;
    $rootScope.startupInfo = StartupInfo;

    $rootScope.isHome = false;
    $rootScope.navCollapsed = true;

    $rootScope.details = {
        checkin: $rootScope.search.args.checkin,
        checkout: $rootScope.search.args.checkout,
        intAdults: $rootScope.search.args.adults,
        intChildren: $rootScope.search.args.children,
        intNights: 0,
        missingRequired: function()
        {
            return !this.checkin || !this.checkout || !this.intAdults;
        },
        minCheckoutDate: function()
        {
            return this.checkin ? this.checkin : $rootScope.startupInfo.dMinStartDate;
        },
        minSearchCheckoutDate: function()
        {
            return $rootScope.search.args.checkin ? $rootScope.search.args.checkin : $rootScope.startupInfo.dMinStartDate;
        }
    };


    Page.query().$promise.then(function(data)
    {
        $rootScope.pages = data;
    });

    $rootScope.$on('$stateChangeSuccess',
    function(event, toState, toParams, fromState, fromParams)
    {
        $rootScope.isHome = toState.name == 'home';
        ErrorHandler.clear();
    });

    $rootScope.$on('$stateChangeError',
    function(event, toState, toParams, fromState, fromParams, error)
    {
        if (console) console.log('Error changing state', toState, toParams, fromState, fromParams, error);
    });

    $rootScope.$on('alert', function(event, msg)
    {
        Alert(msg);
    });

    $rootScope.$on('validation', function(event, messages)
    {
        ErrorHandler.setValidationMessages(messages);
    });

    $rootScope.$watch('search.args.checkin', function(newValue, oldValue)
    {
        if (!$rootScope.search.args.checkout) {
            $rootScope.search.args.checkout = newValue;
        }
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
        $rootScope.isMobile = getWindowWidth() < 768;
    }

    function checkLastResize()
    {
        return $timeout(function()
        {
            var time = new Date().getTime();
            if (time - lastResize >= 100) {
                timeout = null;
                $rootScope.$broadcast('window.resize');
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

    $rootScope.prevent = function($event)
    {
        $event.preventDefault();
        $event.stopPropagation();
    };

    init();

}]);
