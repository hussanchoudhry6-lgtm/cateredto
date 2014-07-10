'use strict';

angular.module('cateredTo')
.controller('DetailsCtrl', [

        '$scope', 'ErrorHandler', '$state', 'UsStates', 'Countries', 'Alert',
function($scope,   ErrorHandler,   $state,   UsStates,   Countries,   Alert)
{
    $scope.UsStates = UsStates;
    $scope.Countries = Countries;

    // var testData = {
    //     "strFName":     "Julian",
    //     "strLName":     "Craske",
    //     "strAddress1":  "405 Metropolitan Wharf",
    //     "strCity":      "London",
    //     "strProvince":  "Guest",
    //     "strZIP":       "SE1 2EJ",
    //     "strCountry":   "GB",
    //     "strHPhone":    "+4420 7488 7572",
    //     "strEmail":     "jcraske@designwerk.co.uk",
    //     "intAdults":    2,
    //     "intChildren":  0
    // };
    // angular.extend($scope.booking, testData);


    $scope.saveDetails = function()
    {
        $scope.loading(true);
        $scope.booking.$update(
            function()
            {
                $scope.loading(false);
                $state.go('^.charges');
            },
            ErrorHandler.response
        );
    }
}]);
