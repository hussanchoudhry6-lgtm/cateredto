'use strict';

angular.module('cateredTo')
.controller('SearchCtrl', [

        '$scope', 'options', 'Search',
function($scope,   options,   Search) {

    function init()
    {
        $scope.search.updateResults();
    }

    $scope.options = options;

    init();

}]);
