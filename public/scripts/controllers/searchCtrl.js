'use strict';

angular.module('cateredTo')
.controller('SearchCtrl', [

        '$scope', '$state', 'options', 'Search', 'properties',
function($scope,   $state,   options,   Search,   properties) {

    function init()
    {
        var state = ($state.current.name !== 'villas') ;
        mapState(state, true);
    }

    Search.results.list = properties;
    $scope.options = options;

    $scope.head.set({
        title: 'Search | Catered To'
    });


    $scope.toggleMap = function toggleMap()
    {
        var state = ($state.current.name == 'villas') ;
        mapState(state);
    };

    function mapState (state, init)
    {
        if (!state) {
            $scope.mapToggle = 'Show';
            if (!init) $state.go('villas');
        } else {
            $scope.mapToggle = 'Hide';
            if (!init) $state.go('villas.map');
        }
    }

    init();

}]);
