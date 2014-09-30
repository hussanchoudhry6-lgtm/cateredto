'use strict';

angular.module('cateredTo')
.factory('CookieStrip', [

        '$rootScope',
function($scope)
{
    var storageKey = 'cookieStatement';
    var lastTime;

    $scope.cookieHide = true;

    return {
        decideToPopup: function()
        {
            // If we already got the last time value from storage
            if (lastTime) {
                return;
            }

            // Fetch it from storage
            lastTime = localStorage.getItem(storageKey);

            // If they have never seen the popup or
            // If a week has passed since they last saw the popup
            // Show the popup
            var now = (new Date()).getTime();

            //                                  ms     s    m    h   d
            if (!lastTime || lastTime < now - (1000 * 60 * 60 * 24 * 7)) {
                this.show();
            }
        },
        hide: function()
        {
            var now = (new Date()).getTime();
            localStorage.setItem(storageKey, now);
            $scope.cookieHide = true;
        },
        show: function ()
        {
            $scope.cookieHide = false;
        }
    };

}]);

