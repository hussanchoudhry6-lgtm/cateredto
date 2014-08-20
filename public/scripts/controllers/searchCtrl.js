'use strict';

angular.module('cateredTo')
.controller('SearchCtrl', [

        '$scope', '$state', 'options', 'Search',
function($scope,   $state,   options,   Search) {

    function init()
    {
        $scope.search.updateResults();

        var state = ($state.current.name !== 'villas') ;
        mapState(state, true);
    }


    $scope.options = options;

    $scope.toggleMap = function toggleMap()
    {
        var state = ($state.current.name == 'villas') ;
        mapState(state);
    }

    function mapState (state, init) {
        if (!state) {
            $scope.mapToggle = 'Show';
            // $scope.mapToggleIcon = 'glyphicon-map-marker';
            if (!init) $state.go('villas');
        } else {
            $scope.mapToggle = 'Hide';
            // $scope.mapToggleIcon = 'glyphicon-th';
            if (!init) $state.go('villas.map');
        }
    }

    init();

}]);
