<html ng-app="cateredTo">
    <head>
        <title>Catered To</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta charset="UTF-8">

        <link rel="stylesheet" type="text/css" href="../components/bootstrap/dist/css/bootstrap.css">
        <link rel="stylesheet" type="text/css" href="../components/angular-ui/build/angular-ui.css">
        <link rel="stylesheet" type="text/css" href="style/style.css">

        <script type="text/javascript" src="../components/angular/angular.js"></script>
        <script type="text/javascript" src="../components/angular-ui-router/release/angular-ui-router.js"></script>
        <script type="text/javascript" src="../components/angular-ui/build/angular-ui.js"></script>
        <script type="text/javascript" src="../components/angular-bootstrap/ui-bootstrap-tpls.js"></script>
        <script type="text/javascript" src="../components/angular-resource/angular-resource.js"></script>
        <script type="text/javascript" src="../components/dw-ng-commons/src/app.js"></script>
        <script type="text/javascript" src="../components/dw-ng-commons/src/services/alert.js"></script>
        <script type="text/javascript" src="../components/dw-ng-commons/src/services/confirm.js"></script>
    </head>
    <body>

        <div ng-include="'views/header.html'"></div>

        <div class="container" ui-view>

        </div>

        <script type="text/javascript" src="scripts/app.js"></script>

        <script type="text/javascript" src="scripts/controllers/searchCtrl.js"></script>
        <script type="text/javascript" src="scripts/controllers/villaCtrl.js"></script>
        <script type="text/javascript" src="scripts/controllers/datesCtrl.js"></script>
        <script type="text/javascript" src="scripts/controllers/detailsCtrl.js"></script>

        <script type="text/javascript" src="scripts/filters/range.js"></script>

        <script type="text/javascript" src="scripts/directives/monthpane.js"></script>
        <script type="text/javascript" src="scripts/directives/day.js"></script>

        <script type="text/javascript" src="scripts/services/usStates.js"></script>
        <script type="text/javascript" src="scripts/services/countries.js"></script>

        <script type="text/javascript" src="scripts/models/models.js"></script>
    </body>
</html>
