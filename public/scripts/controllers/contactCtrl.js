'use strict';

angular.module('cateredTo')
.controller('ContactCtrl', [

        '$scope', '$http', '$location', 'Alert',
function($scope,   $http,   $location,   alertModal)
{
    $scope.sent = false;
    $scope.form = {
        name: null,
        phone: null,
        email: null,
        comment: null,
        captcha: null
    };

    $scope.head.set({
        title: 'Contact Us | Catered To',
        description: 'Inquire about our holiday villas on St. John, USVI.'
    });

    $scope.sendEmail = function ()
    {
        // if !isVisualCaptchaFilled
        //    show error
        //    return

        var captcha = $scope.captcha.getCaptchaData();
        if ( !captcha.valid ) {
            alertModal('Please perform the captcha below.');
            return;
        }

        $scope.form[captcha.name] = captcha.value;

        $http.post('/api/contact', $scope.form)
        .success(function()
        {
            $scope.sent = true;
        });
    };

    $scope.captchaOptions = {
        imgPath: '/images/captcha/',
        captcha: {
            numberOfImages: 5,
            url: $location.protocol() + '://' + $location.host() + ':' + $location.port(),
            routes: {
                start:'/captcha/start',
                image:'/captcha/image',
                audio:'/captcha/audio'
            }
        },
        // use init callback to get captcha object
        init: function ( captcha ) {
            $scope.captcha = captcha;
        }
    };
}]);
