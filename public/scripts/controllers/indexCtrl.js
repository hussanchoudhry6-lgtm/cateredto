'use strict';

angular.module('cateredTo')
.controller('IndexCtrl', [

        '$rootScope', 'Loading', 'Alert', 'ErrorHandler', '$modal', 'Search', 'Page', '$window', '$timeout', '$state',
function($rootScope,   Loading,   Alert,   ErrorHandler,   $modal,   Search,   Page,   $window,   $timeout,   $state)
{
    function init()
    {
        calcIsMobile();

        if (!localStorage.getItem('cateredTo')) {
            localStorage.setItem('cateredTo', true);
            mailingList();
        }
    }

    $rootScope.isHome = false;
    $rootScope.loading = Loading;
    $rootScope.search = Search;
    $rootScope.navCollapsed = true;
    $rootScope.head = {
        set: function(obj)
        {
            var head = angular.copy(this._default);
            angular.extend(head, obj);
            angular.extend(this, head);
        },
        _default: {
            title: 'Catered To Vaction Homes',
            description: 'Holiday rental villas on the Caribbean island of St. John',
            keywords: 'St. John, Caribbean, Virgin Islands, British Virgin Islands, Holiday, Rent, Rental, Villa, Villas, Vacation, Island, Sun, Sea, Beach, Sand, Turquoise, Water',
            ogUrl: window.location.href,
            ogImage: '',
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

    $rootScope.$watch('search.checkin', function(newValue, oldValue)
    {
        if (newValue !== oldValue && !$scope.search.checkout) {
            $scope.search.checkout = newValue;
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

    $rootScope.searchOrGo = function()
    {
        if ($rootScope.search.specific) {
            $state.go('villa.description', {slug: $rootScope.search.specific.slug});
        }
        else {
            $state.go('villas');
        }
    }

    init();

}]);
