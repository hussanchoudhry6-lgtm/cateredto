'use strict';

angular.module('cateredTo')
.factory('MailingList', [

        '$modal', '$timeout',
function($modal,   $timeout)
{
    var storageKey = 'subscribe';
    var lastTime;

    return {
        decideToPopup: function()
        {
            // If we already got the last time value from storage
            if (lastTime) {
                return;
            }

            // Fetch it from storage
            lastTime = localStorage.getItem(storageKey);

            // Check they didnt already subscribe on previous visit
            if (lastTime == 'subscribed') {
                return;
            }

            // If they have never seen the popup or
            // If a week has passed since they last saw the popup
            // Show the popup
            var now = (new Date()).getTime();

            //                                  ms     s    m    h   d
            if (!lastTime || lastTime < now - (1000 * 60 * 60 * 24 * 7)) {
                localStorage.setItem(storageKey, now);
                // Delay for 30sec on first visit
                $timeout( this.popup ,30000);
            }
        },
        popup: function()
        {
            var now = (new Date()).getTime();
            localStorage.setItem(storageKey, now);
            var modalInstance = $modal.open({
                windowClass: 'cto-modal',
                templateUrl: 'views/home/mailing-list.html',
                controller: 'MailchimpSubscriptionCtrl'
            });
        },
        markAsSubscribed: function()
        {
            localStorage.setItem(storageKey, 'subscribed');
        }
    };

}]);

