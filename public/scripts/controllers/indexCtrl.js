'use strict';

angular.module('cateredTo')
.controller('IndexCtrl', [

        '$rootScope', 'Loading', 'Alert', 'ErrorHandler', '$modal', 'Search', 'Page',
        '$window', '$timeout', 'Head', 'Details', 'MailingList', 'StartupInfo',
        '$location', '$state', 'DwHttpInterceptor', 'eCommerce', '$transitions',

function($scope,       Loading,   alertModal,   ErrorHandler,   $modal,   Search,   Page,
         $window,   $timeout,   Head,   Details,   MailingList,   StartupInfo,
         $location,   $state,   DwHttpInterceptor,   eCommerce, $transitions)
{
    function doRedirect()
    {
        if(window.location.href === 'https://cateredto.com/#!/le-virage') {
            window.location.replace("https://cateredto.com/#!/southern-breeze");
        }
    }

    function init()
    {
        doRedirect();
        calcIsMobile();
        DwHttpInterceptor.setLoadingDelay(3000);
    }

    $scope.head = Head;
    $scope.search = Search;
    $scope.loading = Loading;
    $scope.details = Details;
    $scope.mailingList = MailingList;
    $scope.startupInfo = StartupInfo;
    $scope.eCommerce = eCommerce;

    $scope.isHome = false;
    $scope.nav = {
        collapsed: true
    };
    $scope.backToResults = 'villas';

    var backToResultsStates = [
        'home',
        'villas',
        'villas.map',
        'favorites',
        'specials.detail'
    ];


    Page.query().$promise.then(function(data)
    {
        $scope.pages = data;
    });

    // $scope.$on('$stateChangeSuccess',
    // function(event, toState, toParams, fromState, fromParams)
    // {
    //     window.console.log('toState.name: ', toState.name);
    //     $scope.isHome = toState.name == 'home';
    //     $scope.nav.collapsed = true;

    //     // Decide whether to show the mailing list popup
    //     MailingList.decideToPopup();

    //     // Clear any validation errors from previous form submits
    //     ErrorHandler.clear();

    //     // If we transition from a search state to villa detail, copy some search critera over to details
    //     if (fromState.name == 'villas' || fromState.name == 'villas.map') {
    //         $scope.details.checkin = $scope.search.args.checkin;
    //         $scope.details.checkout = $scope.search.args.checkout;
    //         $scope.details.intAdults = $scope.search.args.adults;
    //         $scope.details.intChildren = $scope.search.args.children;
    //     }

    //     if (backToResultsStates.indexOf(toState.name) != -1) {
    //         $scope.search.results.backState = toState.name == 'home' ? 'villas' : toState.name;
    //         $scope.search.results.backStateParams = toParams;
    //     }
    // });

    $transitions.onSuccess({},
    function(transition)
    {
        $scope.isHome = transition.to().name == 'home';
        $scope.nav.collapsed = true;

        // Decide whether to show the mailing list popup
        MailingList.decideToPopup();

        // Clear any validation errors from previous form submits
        ErrorHandler.clear();

        // If we transition from a search state to villa detail, copy some search critera over to details
        if (transition.from().name == 'villas' || transition.from().name == 'villas.map') {
            $scope.details.checkin = $scope.search.args.checkin;
            $scope.details.checkout = $scope.search.args.checkout;
            $scope.details.intAdults = $scope.search.args.adults;
            $scope.details.intChildren = $scope.search.args.children;
        }

        if (backToResultsStates.indexOf(transition.to().name) != -1) {
            $scope.search.results.backState = transition.to().name == 'home' ? 'villas' : transition.to().name;
            // $scope.search.results.backStateParams = toParams;
        }
    });

    $scope.$on('$stateChangeError',
    function(event, toState, toParams, fromState, fromParams, error)
    {
        if (window.console) {
            window.console.log('State change error', toState, toParams, fromState, fromParams, error);
        }
    });

    $scope.$on('alert', function(event, msg)
    {
        alertModal(msg);
    });

    $scope.$on('validation', function(event, messages)
    {
        ErrorHandler.setValidationMessages(messages);
    });

    $scope.$on('404', function(event, url)
    {
        doRedirect();
        $state.go('404');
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
    };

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
        }, 150);
    }

    function getWindowWidth()
    {
        if (window.innerWidth) {
            return window.innerWidth;
        }
        else if (document.documentElement && document.documentElement.clientHeight) {
            return document.documentElement.clientWidth;
        }
        else if (document.body) {
            return document.body.clientWidth;
        }

        throw 'Unable to get window width.';
    }


    $scope.prevent = function($event)
    {
        $event.preventDefault();
        $event.stopPropagation();
    };

    init();

}]);
