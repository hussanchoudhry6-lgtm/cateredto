'use strict';

angular.module('dw-ng-commons')
.directive('formGroup', [

function()
{
    return {
        restrict: 'A',
        transclude: true,
        scope: {
            name: '@formGroup'
        },
        template: '<div class="form-group" ng-class="classes()">'
                    + '<div ng-transclude></div>'
                    + '<span class="help-block" ng-repeat="msg in messages()">{{msg}}</span>'
                + '</div>',
        controller: ['$scope', 'ErrorHandler', function($scope, ErrorHandler)
        {
            $scope.classes = function()
            {
                return ErrorHandler.classify($scope.name);
            }

            $scope.messages = function()
            {
                return ErrorHandler.messages($scope.name);
            }
        }]
    }
}]);
