'use strict';

angular.module('cateredTo')
.controller('SendInquiryCtrl', [

        '$scope', '$http', 'Details', 'villaName', '$filter', '$modalInstance', '$analytics',
function($scope,   $http,   Details,   villaName,   $filter,   $modalInstance,   $analytics)
{
    $scope.sent = false;
    $scope.form = {
        name: null,
        phone: null,
        email: null,
        villa: villaName,
        arrive: $filter('date')(Details.checkin, "MM/dd/yyyy"),
        depart: $filter('date')(Details.checkout, "MM/dd/yyyy"),
        adults: Details.intAdults,
        children: Details.intChildren,
        message: null,
    };

    $scope.sendEmail = function ()
    {
        $http.post('/api/inquiry', $scope.form)
        .success(function()
        {
            $modalInstance.close('done');
            $analytics.eventTrack('Completion', {
                category: 'Form',
                label: 'Villa Inquiry',
                value: 1
            });
        });
    };

}]);
