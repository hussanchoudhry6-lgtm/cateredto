'use strict';

angular.module('cateredTo')
.controller('DatesCtrl', [

            '$scope',
    function($scope) {

        $scope.reservations =
{"clsNonAvailDates":[{"dtFromDate":"2014-05-31T00:00:00","dtToDate":"2014-06-08T00:00:00","strStayType":"G","intQuoteNum":30170},{"dtFromDate":"2014-06-10T00:00:00","dtToDate":"2014-06-20T00:00:00","strStayType":"G","intQuoteNum":30084},{"dtFromDate":"2014-06-20T00:00:00","dtToDate":"2014-06-28T00:00:00","strStayType":"G","intQuoteNum":29535},{"dtFromDate":"2014-06-28T00:00:00","dtToDate":"2014-07-12T00:00:00","strStayType":"G","intQuoteNum":30138},{"dtFromDate":"2014-07-12T00:00:00","dtToDate":"2014-07-19T00:00:00","strStayType":"G","intQuoteNum":30139},{"dtFromDate":"2014-07-27T00:00:00","dtToDate":"2014-08-03T00:00:00","strStayType":"G","intQuoteNum":30288},{"dtFromDate":"2014-08-30T00:00:00","dtToDate":"2014-09-06T00:00:00","strStayType":"G","intQuoteNum":30330},{"dtFromDate":"2014-11-01T00:00:00","dtToDate":"2014-11-08T00:00:00","strStayType":"G","intQuoteNum":30307},{"dtFromDate":"2014-11-28T00:00:00","dtToDate":"2014-12-05T00:00:00","strStayType":"G","intQuoteNum":30357},{"dtFromDate":"2014-12-27T00:00:00","dtToDate":"2015-01-04T00:00:00","strStayType":"G","intQuoteNum":30083},{"dtFromDate":"2015-04-11T00:00:00","dtToDate":"2015-04-18T00:00:00","strStayType":"R","intQuoteNum":30381},{"dtFromDate":"2015-11-28T00:00:00","dtToDate":"2015-12-05T00:00:00","strStayType":"G","intQuoteNum":30082}]};

        $scope.classifyDay = function(date)
        {
            return {
                booked: isBooked(date),
                disabled: isBeforeNow(date)
            }
        }

        function isBooked(date)
        {
            var booked = $scope.reservations.clsNonAvailDates;
            for (var idx = 0; idx < booked.length; idx++) {

                var booking = booked[idx];
                if (date >= new Date(booking.dtFromDate) && date <= new Date(booking.dtToDate)) {
                    return true;
                }
            }
            return false
        }

        function isBeforeNow(date)
        {
            return date < new Date();
        }

    }
]);
