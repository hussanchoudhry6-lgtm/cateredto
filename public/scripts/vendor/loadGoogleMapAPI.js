"use strict";

// Lazy loading of Google Map API
angular.module('cateredTo')
.service('loadGoogleMapAPI', [

        '$window', '$q',
function($window,   $q)
{
    var deferred = $q.defer();

    function loadScript() {
        var script = document.createElement('script');
        script.src = '//maps.googleapis.com/maps/api/js?key=AIzaSyAMO8VftIbAb6eI2eUhjBE5KZUzxejwmEs&sensor=false&language=en&callback=initMap';
        document.body.appendChild(script);
    }

    $window.initMap = function () {
        deferred.resolve();
    };

    loadScript();

    return deferred.promise;
}])


.directive('googleMap', [

        'loadGoogleMapAPI',
function(loadGoogleMapAPI)
{
    var markerList = {};

    function buildMarkers(map, models, makeInfoWindows)
    {
        for (var i = 0; i < models.length; i++) {
            buildMarker(map, models[i], makeInfoWindows);
        }
    }

    function buildMarker(map, model, makeInfoWindows)
    {
        var coords = model.coords;

        var marker = new google.maps.Marker({
            position: new google.maps.LatLng(coords.latitude, coords.longitude),
            map: map
        });

        markerList[model.strPropId] = marker;

        if (makeInfoWindows) {
            google.maps.event.addListener(marker, 'click', function() {
                var infoWindow = buildInfoWindow(model);
                infoWindow.open(map, marker);
            });
        }
    }

    function updateMarkers(map, models, makeInfoWindows)
    {
        var newMarkerList = {};
        var strPropId;
        for (var i = 0; i < models.length; i++) {
            strPropId = models[i].strPropId;
            if (markerList[strPropId]) {
                markerList[strPropId].setMap(map);
            }
            else {
                buildMarker(map, models[i], makeInfoWindows);
            }

            newMarkerList[models[i].strPropId] = true;
        }

        for (strPropId in markerList) {
            if (!newMarkerList[strPropId]) {
                markerList[strPropId].setMap(null);
            }
        }
    }

    function link(scope, elem, attrs)
    {
        // We need a center!
        if (!angular.isDefined(scope.center)) {
            return;
        }

        // Initialize the map
        scope.initialize = function()
        {
            scope.location = new google.maps.LatLng(scope.center.latitude, scope.center.longitude);

            scope.mapOptions = {
                zoom: scope.zoom ? scope.zoom : 12,
                center: scope.location,
                mapTypeId: google.maps.MapTypeId.HYBRID
            };

            scope.map = new google.maps.Map(document.getElementById(scope.mapId), scope.mapOptions);

            if (angular.isDefined(scope.markers)) {
                buildMarkers(scope.map, scope.markers, scope.makeInfoWindows);

                scope.$watchCollection('markers', function(models)
                {
                    updateMarkers(scope.map, models, scope.makeInfoWindows);
                });
            }
        };

        // Loads google map script
        loadGoogleMapAPI.then(function()
        {
            scope.initialize();
        });
    }

    function buildInfoWindow(model)
    {
        return new google.maps.InfoWindow({
            content: buildInfoWindowHtml(model)
        });
    }

    function buildInfoWindowHtml(model)
    {
        return '<div class="thumbnail-villa">' +
            '<a href="#!/' + model.slug + '"><img class="thumbnail" src="' + model.first_pic.thumbURL + '" has-special="' + model.specials_count + '"></a>' +
            '<h3>' +
                '<a title="' + model.strName + '" href="#!/' + model.slug + '">' + model.strName + '</a>' +
            '</h3>' +
            '<p>' + model.dblBeds + ' bed | ' + model.dblBaths + ' bath | sleeps ' + model.intOccu + '</p>' +
        '</div>';
    }

    return {
        restrict: 'EA',
        scope: {
            mapId: '@id',
            center: '=',
            zoom: '=',
            markers: '=',
            makeInfoWindows: '@'
        },
        link: link
    };
}]);
