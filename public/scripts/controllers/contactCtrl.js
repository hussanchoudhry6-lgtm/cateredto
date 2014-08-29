'use strict';

angular.module('cateredTo')
.controller('ContactCtrl', [

        '$scope', '$http',
function($scope,   $http)
{
    $scope.form = {};

    $scope.sendForm = function () {

        var now = new Date();
        var subject = 'Contact form [' + now.format("m/dd/yy") + ']' ;
        var from = $scope.form.strName;
        var message = $scope.form.strComment;
        var email = $scope.form.strEmail;

        // var data = { form: from, email: email, subject: subject, message: message };

        // $http.post('url', data).success(function () {
        //     $scope.sent = true;
        // })
    }


}]);
