<?php

ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../lib/CateredTo.php';


$cto = new CateredTo();


$index = $cto->properties;
$page = array_splice($index, 0, 100);
// echo "<pre>"; $cto->debug(true);
$properties = $cto->propertyDesc($page);

// var_dump($properties);
// exit;

$fields = array(
    'strAddress1',
    'strAddress2',
    'strCity',
    'strState',
    'strLocation',
    'strCountry',
    'strZip',
    'arrPicList',
    'strDesc',
    'arrStayUSAAttributes',
);
$search = array(
    'strAddress2',
    'strLocation',
    'strZip',
);


$locations = array();
foreach ($properties as $p) {
    $info = array(
        'search' => '',
    );

    foreach ($fields as $f) {
        $info[$f] = $p->$f;
    }

    $sep = '';
    foreach ($search as $f) {
        $info['search'] .= $sep . $p->$f;
        $sep = ', ';
    }

    $locations[] = $info;
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
    <link rel="stylesheet" type="text/css" href="map.css"></style>
    <link rel="stylesheet" type="text/css" href="../components/bootstrap/dist/css/bootstrap.min.css"></style>
    <script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?libraries=geometry,places&key=AIzaSyBOxBhgiMV6eiu4XyH7v26q83GH9KbaBvM&sensor=false"></script>
    <script type="text/javascript" src="map.js"></script>
    <script type="text/javascript">
        var properties = <?php echo json_encode($locations) ?>;
    </script>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-xs-9">
                <div class="row map-panel">
                    <div class="col-xs-12">
                        <div id="map-canvas"></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12">
                        <div id="property-title"></div>
                    </div>
                </div>
                <div class="row property-panel">
                    <div class="col-xs-3">
                        <div id="property-summary"></div>
                    </div>
                    <div class="col-xs-9">
                        <div id="property-description"></div>
                    </div>
                </div>
            </div>
            <div class="col-xs-3 image-panel">
                <div class="row">
                    <div class="col-xs-12 map-aside">
                        <img class="property-image" />
                    </div>
                    <div class="col-xs-12 map-aside">
                        <img class="property-image" />
                    </div>
                    <div class="col-xs-12 map-aside">
                        <img class="property-image" />
                    </div>
                    <div class="col-xs-12 map-aside">
                        <img class="property-image" />
                    </div>
                    <div class="col-xs-12 map-aside">
                        <img class="property-image" />
                    </div>
                    <div class="col-xs-12 map-aside">
                        <img class="property-image" />
                    </div>
                    <div class="col-xs-12 map-aside">
                        <img class="property-image" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
