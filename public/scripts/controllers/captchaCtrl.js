'use strict';

angular.module('cateredTo')
.factory('captchaCtrl', [

         '$scope',
function( $scope )
{
    return function () {
        $scope.captchaOptions = {
            imgPath: '/images/captcha',
            captcha: { numberOfImages: 5 },
            // use init callback to get captcha object
            init: function ( captcha ) {
                $scope.captcha = captcha;
            }
        }
    };
}]);

