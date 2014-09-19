'use strict';

angular.module('cateredTo')
.controller('SpecialsDetailCtrl', [

        '$scope', 'slug', '$state',
function($scope,   slug,   $state)
{
    $scope.special = findSpecial($scope.specials, slug);
    $scope.details.strPromotionCode = $scope.special.coupon;
    $scope.properties = $scope.special.all_properties ? $scope.search.results.list : $scope.special.properties;

    $scope.head.set({
        title: 'Catered To - Specials'
    });

    function findSpecial(specials, slug)
    {
        for (var i = 0; i < specials.length; i++) {
            if (specials[i].slug == slug) {
                return specials[i];
            }
        }

        $state.go('specials');
    }

}]);
