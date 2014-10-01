'use strict';

angular.module('cateredTo')
.controller('feedCtrl', [

        '$scope', '$timeout', '$interval',
function($scope,   $timeout,   $interval)
{
    var slides = [],
        cycleBackward = false,
        interval,
        paused;

    $scope.offset = $scope.initialSlide ? $scope.initialSlide : 0;
    $scope.nSlides = 1;


    $scope.canNext = function()
    {
        return $scope.offset < slides.length - $scope.nSlides;
    }

    $scope.canPrevious = function()
    {
        return $scope.offset > 0;
    }

    $scope.next = function(num)
    {
        num = num || $scope.nSlides;
        if (!$scope.canNext()) {
            return;
        }

        $scope.offset += num;
        capOffset();
    }

    $scope.previous = function(num)
    {
        num = num || $scope.nSlides;
        if (!$scope.canPrevious()) {
            return;
        }

        $scope.offset -= num;
        if (!$scope.canPrevious()) {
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

    this.slidesLength = function() { return slides.length; }

    function capOffset()
    {
        if (!$scope.canNext()) {
            $scope.offset = slides.length - $scope.nSlides;
            if ($scope.offset < 0) {
                $scope.offset = 0;
            }
        }
    }

    this.capOffset = capOffset;

    function cycle()
    {
        if (paused) {
            return;
        }

        if (cycleBackward) {
            $scope.previous(1);
            if (!$scope.canPrevious()) {
                cycleBackward = false;
            }
        }
        else {
            $scope.next(1);
            if (!$scope.canNext()) {
                cycleBackward = true;
            }
        }
    }

    $scope.play = function()
    {
        paused = false;
        if (!interval && $scope.interval) {
            interval = $interval(cycle, $scope.interval);
        }
    }

    $scope.pause = function()
    {
        paused = true;
    }

    $scope.stop = function()
    {
        if (interval) {
            $interval.cancel(interval);
            interval = null;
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
    function link(scope, element, attrs, feedCtrl)
    {
        function calcBestFit()
        {
            var width = element[0].offsetWidth;
            var slideWidth = scope.slideWidth;
            scope.nSlides = Math.floor(width / slideWidth);
            scope.percent = 100 / scope.nSlides;
        }

        scope.$on('window.resize', calcBestFit);

        element.on('mouseover', function()
        {
            scope.pause();
        });

        element.on('mouseout', function()
        {
            scope.play();
        });

        element.on('$destroy', function()
        {
            scope.stop();
        });

        calcBestFit();
        scope.play();
        console.log('post link');
    }

    return {
        replace: true,
        transclude: true,
        scope: {
            interval: '=',
            slideWidth: '@',
            initialSlide: '='
        },
        compile: function()
        {
            return {pre: function() { console.log('pre-link'); }, post: link};
        },
        controller: 'feedCtrl',
        template:
  '<div class="feed-component">'
+ '    <div class="left-nav" ng-click="stop(); previous()" ng-class="{disabled: !canPrevious()}">'
+ '        <a class="icon-previous-arrow"></a></div>'
+ '    <div class="right-nav" ng-click="stop(); next()" ng-class="{disabled: !canNext()}">'
+ '        <a class="icon-next-arrow"></a></div>'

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
        transclude: true,
        replace: true,
        link: function (scope, element, attrs, feedCtrl)
        {
            console.log('adding slide');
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


