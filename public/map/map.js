'use strict';

var first;
var map;
var places;
var resultList;
var stJohn = new google.maps.LatLng(18.339367, -64.740817);

function initialize()
{
    var mapOptions = {
        center: stJohn,
        zoom: 13
    };

    map = new google.maps.Map(document.getElementById("map-canvas"), mapOptions);
    places = new google.maps.places.PlacesService(map);

    for (var i = 0; i < properties.length; i++) {
        var prop = properties[i];

        searchAndPlot(prop);
    }
}

function searchAndPlot(prop)
{
    var request = {
        location: stJohn,
        radius: 20000,
        keyword: prop.search
    }
    places.nearbySearch(request, function(results, status, pagination)
    {
        if (status != google.maps.places.PlacesServiceStatus.OK) {
            return;
        }

        for (var i = 0; i < results.length; i++) {
            var res = results[i];
            var loc = res.geometry.location;

            var marker = new google.maps.Marker({
                position: loc,
                map: map,
                title: prop.strAddress1
            });

            google.maps.event.addListener(marker, 'mouseover', function() {

                document.getElementById('property-title').innerHTML = prop.strAddress1;
                document.getElementById('property-description').innerHTML = prop.strDesc;

                var picList = prop.arrPicList.clsPictureInfo;
                var elems = document.getElementsByClassName('property-image');
                var i;
                for (i = 0; i < picList.length; i++) {
                    if (!elems[i]) {
                        break;
                    }
                    elems[i].setAttribute('src', picList[i].strURL);
                }

                var attrList = prop.arrStayUSAAttributes.clsPropertyAttribute;
                var html = "<ul>";
                for (i = 0; i < attrList.length; i++) {
                    var attr = attrList[i];
                    html += "<li>" + attr.strAttributeName + "</li>";
                }
                html += "</ul>";
                document.getElementById('property-summary').innerHTML = html;
            });

            if (!first) {
                google.maps.event.trigger(marker, 'mouseover');
                first = marker;
            }
        }
    });
}

google.maps.event.addDomListener(window, 'load', initialize);
