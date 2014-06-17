'use strict';

angular.module('cateredTo')
.factory('ErrorHandler', [

        'Alert',
function(Alert)
{
    return {
        response: function(response)
        {
            var data = response.data;
            if (data.alert) {
                Alert(data.alert);
            }

            if (data.validation) {
                this.validation = data.validation;
            }
        }
    };
}]);
