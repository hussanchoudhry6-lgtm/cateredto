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

    $scope.captchaOptions = {
        imgPath: '/images/captcha/',
        captcha: {
            numberOfImages: 2,
            routes: {
                start:'/captcha/start',
                image:'/captcha/image',
                audio:'/captcha/audio',
            }
        },
        // use init callback to get captcha object
        init: function ( captcha ) { 
            $scope.captcha = captcha;
        }
    }

}]);
