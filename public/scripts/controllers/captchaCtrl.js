'use strict';

angular.module('cateredTo')
.controller('CaptchaCtrl', [

         '$scope',
function( $scope )
{
    $scope.captchaOptions = {
        imgPath: '/images/captcha',
        captcha: { numberOfImages: 5 },
        // use init callback to get captcha object
        init: function ( captcha ) {
            $scope.captcha = captcha;
        }
    };
}]);
