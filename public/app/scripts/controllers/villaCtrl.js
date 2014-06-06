'use strict';

angular.module('cateredTo')
.controller('VillaCtrl',

    function($scope, villa) {

        console.log(villa);

        $scope.details = {};
        $scope.villa = villa;

    }
);
