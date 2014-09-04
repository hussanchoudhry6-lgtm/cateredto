'use strict';

angular.module('cateredTo')
.controller('ContactCtrl', [

        '$scope', '$http',
function($scope,   $http)
{
    $scope.sent = false;
    $scope.form = {
        name: null,
        phone: null,
        email: null,
        comment: null,
    };

    $scope.sendEmail = function ()
    {
        $http.post('/contact', $scope.form)
        .success(function()
        {
            $scope.sent = true;
        });
    }

}]);
