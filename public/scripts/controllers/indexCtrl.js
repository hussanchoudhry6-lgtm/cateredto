'use strict';

angular.module('cateredTo')
.controller('IndexCtrl', [

        '$rootScope', 'Loading', 'Alert', 'ErrorHandler', '$modal', 'Search', 'Page', '$window', '$timeout', '$state',
function($rootScope,   Loading,   Alert,   ErrorHandler,   $modal,   Search,   Page,   $window,   $timeout,   $state)
{
    function init()
    {
        if (!localStorage.getItem('cateredTo')) {
            localStorage.setItem('cateredTo', true);
            mailingList();
        }
    }

    $rootScope.isHome = false;
    $rootScope.loading = Loading;
    $rootScope.search = Search;
    $rootScope.navCollapsed = true;


    Page.query().$promise.then(function(data)
    {
        $rootScope.pages = data;
    });

    $rootScope.$on('$stateChangeSuccess',
    function(event, toState, toParams, fromState, fromParams)
    {
        $rootScope.isHome = toState.name == 'home';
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
        lastResize = new Date().getTime();
        if (!timeout) {
            timeout = checkLastResize();
        }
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

    function mailingList()
    {
        var modalInstance = $modal.open({
            templateUrl: 'views/modals/mailing-list.html',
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
