'use strict';

angular.module('restfulResource', ['ngResource'])
.factory('restfulResource', [

        '$resource',
function($resource) {
    return function(url, params, actions) {
        var defaultActions = {
            update: {method: 'PUT', isArray: false},
            create: {method: 'POST'}
        };

        actions = angular.extend(defaultActions, actions);

        var resource = $resource(url, params, actions);
        return resource;
    };
}]);

angular.module('cateredTo')
.factory('Property', ['restfulResource', function($resource) {
    var model = $resource(
        '/api/properties/:id',
        {id: '@strId'}
    );

    return model;
}]);

angular.module('cateredTo')
.factory('Booking', ['restfulResource', function($resource) {
    return $resource(
        '/api/bookings/:id',
        {id: '@id'},
        {
            requote: {
                method: 'PUT',
                url: '/api/bookings/:id/requote',
                isArray: false
            },
            finalize: {
                method: 'PUT',
                url: '/api/bookings/:id/finalize',
                isArray: false
            }
        }
    );
}]);

angular.module('cateredTo')
.factory('Special', ['restfulResource', function($resource) {
    return $resource(
        '/api/specials/:id',
        {id: '@id'}
    );
}]);

angular.module('cateredTo')
.factory('Favorite', ['restfulResource', function($resource) {
    return $resource(
        '/api/favorites/:id',
        {id: '@id'}
    );
}]);

angular.module('cateredTo')
.factory('Post', ['restfulResource', function($resource) {
    return $resource(
        '/api/posts/:id',
        {id: '@id'},
        {
            firstSticky: {
                method: 'GET',
                url: '/api/post-first',
                isArray: false
            },
        }
    );
}]);

angular.module('cateredTo')
.factory('Page', ['restfulResource', function($resource) {
    return $resource(
        '/api/pages/:id',
        {id: '@id'}
    );
}]);

angular.module('cateredTo')
.factory('Review', ['restfulResource', function($resource) {
    return $resource(
        '/api/reviews/:id',
        {id: '@id'}
    );
}]);
