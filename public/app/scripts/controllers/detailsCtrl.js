'use strict';

angular.module('cateredTo')
.controller('DetailsCtrl', [

        '$scope', '$state', 'UsStates', 'Countries', 'Alert',
function($scope,   $state,   UsStates,   Countries,   Alert)
{
    $scope.UsStates = UsStates;
    $scope.Countries = Countries;

    var testData = {"strFName":"Julian","strLName":"Craske","strAddress1":"405 Metropolitan Wharf","strCity":"London","strZIP":"","strCountry":"GB","strHPhone":"+4420 7488 7572","strEmail":"jcraske@designwerk.co.uk","intAdults":2,"intChildren":0};
    angular.extend($scope.booking, testData);


    $scope.submit = function()
    {
        $scope.booking.$update(function() {
            $state.go('^.charges');
        }, function() {
            Alert('Sorry, we are unable to process your booking at the moment.');
        });
    }
}]);
