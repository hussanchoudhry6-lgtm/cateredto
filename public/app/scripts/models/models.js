'use strict';

angular.module('restfulResource', ['ngResource'])
.factory('restfulResource', function($resource) {
    return function(url, params, actions) {
        var defaultActions = {
            update: {method: 'PUT', isArray: false},
            create: {method: 'POST'}
        };

        actions = angular.extend(defaultActions, actions);

        var resource = $resource(url, params, actions);
        return resource;
    };
});

angular.module('cateredTo')
.factory('Property', ['restfulResource', function($resource) {
    return $resource(
        '/properties/:id',
        {id: '@strId'}
    );
}]);

angular.module('cateredTo')
.factory('Booking', ['restfulResource', function($resource) {
    return $resource(
        '/bookings/:id',
        {id: '@id'}
    );
}]);

angular.module('cateredTo')
.factory('Payment', ['restfulResource', function($resource) {
    return $resource(
        '/payments/:id',
        {id: '@id'}
    );
}]);
