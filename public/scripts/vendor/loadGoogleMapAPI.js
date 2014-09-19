// Lazy loading of Google Map API
angular.module('cateredTo')
.service('loadGoogleMapAPI', [

        '$window', '$q',
function($window,   $q) {

    var deferred = $q.defer();

    // Load Google map API script
    function loadScript() {
        // Use global document since Angular's $document is weak
        var script = document.createElement('script');
        script.src = '//maps.googleapis.com/maps/api/js?sensor=false&language=en&callback=initMap';

        document.body.appendChild(script);
    }

    // Script loaded callback, send resolve
    $window.initMap = function () {
        deferred.resolve();
    }

    loadScript();

    return deferred.promise;
}])


.directive('googleMap', [

        '$rootScope', 'loadGoogleMapAPI',
function($rootScope,   loadGoogleMapAPI)
{
    return {
        restrict: 'C',
        scope: {
            mapId: '@id',
            center: '=',
            zoom: '=',
            markers: '='
        },
        link: function( $scope, elem, attrs ) {

            // We need a center!
            if (angular.isDefined($scope.center)) {

                // Initialize the map
                $scope.initialize = function()
                {
                    $scope.location = new google.maps.LatLng($scope.center.latitude, $scope.center.longitude);

                    $scope.mapOptions = {
                        zoom: $scope.zoom ? $scope.zoom : 12,
                        center: $scope.location
                    };


                    $scope.map = new google.maps.Map(document.getElementById($scope.mapId), $scope.mapOptions);

                    if (angular.isDefined($scope.markers)) {

                    }
                    // for (var i = 0; i < $scope.markers.length; i++) {

                    //     var coords = $scope.markers[i].coords;

                    //     new google.maps.Marker({
                    //         position: new google.maps.LatLng(coords.latitude, coords.longitude),
                    //         map: $scope.map,
                    //     });
                    // }
                }

                // Loads google map script
                loadGoogleMapAPI.then(function ()
                {
                    $scope.initialize();
                });
            }
        }
    };
}]);
