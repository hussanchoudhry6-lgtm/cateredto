'use strict';

angular.module('cateredTo')
.controller('feedCtrl', [

        '$scope', '$timeout',
function($scope,   $timeout)
{
    var slides = [];

    $scope.offset = 0;
    $scope.nSlides = 1;

    $scope.next = function()
    {
        $scope.offset += $scope.nSlides;
        if ($scope.offset >= slides.length) {
            $scope.offset = slides.length - $scope.nSlides;
        }
    }

    $scope.previous = function()
    {
        $scope.offset -= $scope.nSlides;
        if ($scope.offset < 0) {
            $scope.offset = 0;
        }
    }

    this.feedStyle = function(index)
    {
        return {
            left: (index * $scope.percent - $scope.offset * $scope.percent) + '%',
            width: ($scope.percent) + '%'
        }
    }

    this.addSlide = function(slide, element)
    {
        slide.$element = element;
        slides.push(slide);
    }

    this.removeSlide = function(slide)
    {
        var index = slides.indexOf(slide);
        slides.splice(index, 1);
    }

    this.cycle = function()
    {
        if (!this.interval) {
            this.interval = $interval(function() { $scope.next() }, $scope.interval);
        }
    }

    this.pause = function()
    {
        if (this.interval) {
            this.interval.cancel();
            this.interval = null;
        }
    }

    $scope.$watch('nSlides', function()
    {
        $timeout(function()
        {
            $scope.$broadcast('window.resize');
        }, 2000);
    });

}]);

angular.module('cateredTo')
.directive('feed', function()
{
    function link(scope, element, attrs)
    {
        function calcBestFit()
        {
            var width = element[0].offsetWidth;
            var slideWidth = scope.slideWidth;
            scope.nSlides = Math.floor(width / slideWidth);
            scope.percent = 100 / scope.nSlides;
        }

        scope.$on('window.resize', calcBestFit);

        calcBestFit();
    }

    return {
        restrict: 'E',
        replace: true,
        transclude: true,
        scope: {
            interval: '=',
            slideWidth: '@'
        },
        link: link,
        controller: 'feedCtrl',
        template:
  '<div class="feed-component">'
+ '    <div class="left-nav" ng-click="previous()"><a class="icon-previous-arrow"></a></div>'
+ '    <div class="right-nav" ng-click="next()"><a class="icon-next-arrow"></a></div>'

+ '    <div class="feed-items-container">'
+ '        <div ng-transclude>'
+ '    </div>'
+ '</div>'
    }
});

angular.module('cateredTo')
.directive('item', function()
{
    return {
        require: '^feed',
        restrict: 'EA',
        transclude: true,
        replace: true,
        link: function (scope, element, attrs, feedCtrl)
        {
            feedCtrl.addSlide(scope, element);

            scope.feedStyle = feedCtrl.feedStyle;

            scope.$on('$destroy', function() {
                feedCtrl.removeSlide(scope);
            });
        },
        template:
  '<div class="feed-item" ng-style="feedStyle($index)">'
+ '    <div ng-transclude>'
+ '</div>'
    };
});


