'use strict';

angular.module('cateredTo')
.factory('StartupInfo', [

        '$http', '$q',
function($http,   $q)
{
    var startupInfo = {};

    $http.get('/startup').then(function(response)
    {
        var obj = response.data;

        obj.dMinStartDate = new Date(obj.dMinStartDate);
        obj.dMaxStartDate = new Date(obj.dMaxStartDate);

        angular.extend(startupInfo, obj);
    });

    return startupInfo;
}]);
