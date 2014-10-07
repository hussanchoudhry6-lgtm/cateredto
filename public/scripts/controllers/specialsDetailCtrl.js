'use strict';

angular.module('cateredTo')
.controller('SpecialsDetailCtrl', [

        '$scope', 'slug', '$state',
function($scope,   slug,   $state)
{
    $scope.special = findSpecial($scope.specials, slug);
    $scope.details.strPromotionCode = $scope.special.coupon;
    $scope.search.results.list = $scope.special.all_properties ?
            $scope.allProperties
            : lookupProperties($scope.special);

    $scope.head.set({
        title: $scope.special.title + ' | Catered To',
        description: $scope.special.description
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

    function lookupProperties(special)
    {
        var list = [];
        for (var i = 0; i < special.property_specials.length; i++) {
            var id = special.property_specials[i].property_id;
            var prop = $scope.lookupProperty(id);
            if (prop) {
                list.push(prop);
            }
        }

        return list;
    }

}]);
