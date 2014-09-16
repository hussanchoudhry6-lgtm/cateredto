'use strict';

angular.module('cateredTo')
.factory('MailingList', [

        '$modal',
function($modal)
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
            if (!lastTime || lastTime < now - 604800) {
                localStorage.setItem(storageKey, now);
                this.popup();
            }
        },
        popup: function()
        {
            var now = (new Date()).getTime();
            localStorage.setItem(storageKey, now);
            var modalInstance = $modal.open({
                windowClass: 'cto-modal',
                templateUrl: 'views/home/mailing-list.html',
                controller: 'MailingListModalCtrl'
            });
        },
        markAsSubscribed: function()
        {
            localStorage.setItem(storageKey, 'subscribed');
        }
    };

}]);

angular.module('cateredTo')
.controller('MailingListModalCtrl', [

        '$scope', '$modalInstance',
function($scope,   $modalInstance)
{
    $scope.cancel = function() {
        $modalInstance.dismiss('cancel');
    };
}]);
