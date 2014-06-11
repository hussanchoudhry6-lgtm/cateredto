'use strict';

angular.module('cateredTo')
.controller('VillaCtrl',

    function($scope, villa) {

        console.log(villa);

        $scope.booking = {"checkin":"2014-10-14T11:00:00.951Z","checkout":"2014-10-17T11:00:00.951Z","intNights":3};
        $scope.details = {"strFName":"Julian","strLName":"Craske","strAddress1":"405 Metropolitan Wharf","strCity":"London","strZIP":"","strCountry":"GB","strHPhone":"+4420 7488 7572","strEmail":"jcraske@designwerk.co.uk","intAdults":2,"intChildren":0};
        $scope.villa = villa;

    }
);
