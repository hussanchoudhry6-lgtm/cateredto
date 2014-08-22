angular.module('cateredTo')
.directive('placehold', function() {
  return {
    restrict: 'A',
    transclude: true,
    scope: {
        placehold: '@'
    },
    template:   '<div ng-transclude></div>' +
                '<label for="{{ name }}" >{{ placehold }}</label>',
    link: function(scope, element, attr, ctrl)
    {

        var el = angular.element(element.find('input'));

        var placehold = function () {
            element.removeClass('placeheld');
        };

        var unplacehold = function () {
            element.addClass('placeheld');
        };

        el.bind('focus', function () {
            unplacehold();
        });

        el.bind('blur', check);

        function check () {
            console.log(el[0].value);
            if (el[0].value == '' ) {
                placehold();
            } else {
                unplacehold();
            }
        };

        // if ( el[0] != undefined ) check();
    }
  };
});
