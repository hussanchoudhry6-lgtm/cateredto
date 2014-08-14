'use strict';

angular.module('cateredTo')
.controller('DetailsCtrl', [

        '$scope', '$state', 'UsStates', 'Countries',
function($scope,   $state,   UsStates,   Countries)
{
    $scope.UsStates = UsStates;
    $scope.Countries = Countries;

    // var testData = {
    //     "strFName":     "Julian",
    //     "strLName":     "Craske",
    //     "strAddress1":  "405 Metropolitan Wharf",
    //     "strCity":      "London",
    //     "strProvince":  "London",
    //     "strZIP":       "SE1 2EJ",
    //     "strCountry":   "GB",
    //     "strHPhone":    "+4420 7488 7572",
    //     "strEmail":     "jcraske@designwerk.co.uk",
    //     "intAdults":    2,
    //     "intChildren":  0
    // };
    // angular.extend($scope.booking, testData);


    // $scope.saveDetails = function()
    // {
    //     $scope.loading(true);
    //     $scope.booking.$update(
    //         function()
    //         {
    //             $state.go('^.charges');
    //         }
    //     );
    // }
}]);
