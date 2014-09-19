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
        '/properties/:id',
        {id: '@strId'}
    );

    model.prototype.templateUrl = 'views/search/mapWindow.html';

    model.prototype.onClicked = function()
    {
        this.showWindow = true;
    }

    model.prototype.closeClick = function()
    {
        this.showWindow = false;
    }

    return model;
}]);

angular.module('cateredTo')
.factory('Booking', ['restfulResource', function($resource) {
    return $resource(
        '/bookings/:id',
        {id: '@id'},
        {
            requote: {
                method: 'PUT',
                url: 'bookings/:id/requote',
                isArray: false
            },
            finalize: {
                method: 'PUT',
                url: 'bookings/:id/finalize',
                isArray: false
            }
        }
    );
}]);

angular.module('cateredTo')
.factory('Special', ['restfulResource', function($resource) {
    return $resource(
        '/specials/:id',
        {id: '@id'}
    );
}]);

angular.module('cateredTo')
.factory('Favorite', ['restfulResource', function($resource) {
    return $resource(
        '/favorites/:id',
        {id: '@id'}
    );
}]);

angular.module('cateredTo')
.factory('Post', ['restfulResource', function($resource) {
    return $resource(
        '/posts/:id',
        {id: '@id'},
        {
            firstSticky: {
                method: 'GET',
                url: 'post-first',
                isArray: false
            },
        }
    );
}]);

angular.module('cateredTo')
.factory('Page', ['restfulResource', function($resource) {
    return $resource(
        '/pages/:id',
        {id: '@id'}
    );
}]);

angular.module('cateredTo')
.factory('Review', ['restfulResource', function($resource) {
    return $resource(
        '/reviews/:id',
        {id: '@id'}
    );
}]);
