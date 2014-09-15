'use strict';

angular.module('cateredTo')
.factory('MailingList', [

        '$modal',
function($modal)
{
    var lastTime;

    return {
        storageKey: 'subscribe',
        decideToPopup: function()
        {
            if (lastTime) {
                return;
            }

            lastTime = localStorage.getItem(this.storageKey);

            $scope.lastSubscribeTime = lastTime;
            if (lastTime == 'subscribed') {
                return;
            }

            var now = (new Date()).getTime();

            // If they have never seen the popup or
            // If a week has passed since they last saw the popup
            // Show the popup
            if (!lastTime || lastTime < now - 604800) {
                localStorage.setItem(this.storageKey, now);
                this.subscribeModal();
            }
        },
        popup: function()
        {
            var modalInstance = $modal.open({
                templateUrl: 'views/home/mailing-list.html',
            });
        }
    };

}]);
