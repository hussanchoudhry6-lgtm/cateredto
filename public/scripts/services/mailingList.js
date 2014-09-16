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
            var modalInstance = $modal.open({
                windowClass: 'cto-modal',
                templateUrl: 'views/home/mailing-list.html',
                controller: 'MailingListModalCtrl'
            });
        }
    };

}]);

angular.module('cateredTo')
.controller('MailingListModalCtrl', [

        '$scope', '$modalInstance', '$http',
function($scope,   $modalInstance,   $http)
{
    $scope.subscribe = {
        email: null,
        name: null,
        error: null,
        msg: null,
    };

    $scope.submit = function()
    {
        $http({
            method: 'get',
            url: '//cateredto.us7.list-manage.com/subscribe/post-json?u=03a5e3610315fb2970623f2f1&id=da7c4073a2&c=',
            responseType: 'json',
            cache: false,
            params: {
                EMAIL: $scope.subscribe.email,
                MMERGE3: $scope.subscribe.name,
                subscribe: 'Subscribe',
                b_03a5e3610315fb2970623f2f1_da7c4073a2: $scope.subscribe.bot
            },
            headers: {
                contentType: "application/json; charset=utf-8",
                "Access-Control-Allow-Origin": '*'
            }
        })
        .success(function(data)
        {
            $scope.subscribe.error = data.result != "success";
            $scope.subscribe.msg = data.msg;
        })
        .error(function()
        {
            $scope.subscribe.error = true;
            $scope.subscribe.msg = "Could not connect to the registration server. Please try again later.";
        });
    }

    $scope.cancel = function() {
        $modalInstance.dismiss('cancel');
    };
}]);
