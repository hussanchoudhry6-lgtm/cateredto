<?php

require '../lib/CateredTo.php';

?>
<html ng-app="cateredTo">
    <head>
        <title>Dates</title>

        <link rel="stylesheet" type="text/css" href="/bower_components/bootstrap/dist/css/bootstrap.css">
        <link rel="stylesheet" type="text/css" href="/bower_components/angular-ui/build/angular-ui.css">

        <script type="text/javascript" src="/bower_components/angular/angular.js"></script>
        <script type="text/javascript" src="/bower_components/angular-ui/build/angular-ui.js"></script>
        <script type="text/javascript" src="/bower_components/angular-bootstrap/ui-bootstrap.js"></script>
        <script type="text/javascript" src="/bower_components/angular-bootstrap/ui-bootstrap-tpls.js"></script>
    </head>
    <body ng-controller="indexCtrl">

        <pre>Selected date is: <em>{{startDate | date:'fullDate' }}</em></pre>

        <h4>Inline</h4>
        <div style="display:inline-block; min-height:290px;">
            <datepicker ng-model="startDate" min-date="todayDate" show-weeks="true" class="well well-sm"></datepicker>
        </div>

        <script type="text/javascript" src="scripts/app.js"></script>
        <script type="text/javascript" src="scripts/controllers/indexCtrl.js"></script>
    </body>
</html>
