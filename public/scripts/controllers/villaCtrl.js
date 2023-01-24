'use strict';

angular.module('cateredTo')
.controller('VillaCtrl', [

        '$scope', '$state',  '$modal', 'villa', 'Booking', '$filter', 'Favorite',
        '$interval', 'Loading', '$location', '$window', '$analytics', '$sce',
function($scope,   $state,    $modal,   villa,   Booking,   $filter,   Favorite,
        $interval,   loading,   $location,   $window,    $analytics,   $sce)
{
    function init()
    {
        overrideRatesDates();
        recalcDetails();
        $scope.cycle.play();
        setHead();
        checkWhetherToAddBeachFrontBanner();
        villa.strDesc = villa.strDesc.replace(
            /((http|https|ftp|ftps)\:\/\/[a-zA-Z0-9\-\.]+\.[a-zA-Z]{2,3}(\/\S*)?)/g,
            '<a target="_blank" href="$1">$1</a>'
        );
        villa.strDesc = $sce.trustAsHtml(villa.strDesc);
    }

    function overrideRatesDates()
    {
        for (var i = 0; i < villa.pricing.length; i++) {
            // if(villa.pricing[i].type === "Thanksgiving") {
            //     villa.pricing[i].dates = "Nov 21st 2020 to Nov 27th 2020";
            // }
            if(villa.pricing[i].type === "Presidents Day") {
                villa.pricing[i].dates = "Feb 17th 2018 to Feb 24th 2018";
            }
            if((villa.pricing[i].year === 2020) && villa.pricing[i].type === "Summer") {
                villa.pricing[i].dates = "Apr 18th 2020 to Dec 17th 2020";
            }
            if((villa.pricing[i].year === 2020) && villa.pricing[i].type === "Winter") {
                villa.pricing[i].dates = "Jan 4th 2020 to Apr 17th 2020";
            }
            if((villa.pricing[i].year === 2021) && villa.pricing[i].type === "Summer") {
                villa.pricing[i].dates = "Apr 17th 2021 to Dec 16th 2021";
            }
            if((villa.pricing[i].year === 2021) && villa.pricing[i].type === "Winter") {
                villa.pricing[i].dates = "Jan 4th 2021 to Apr 16th 2021";
            }
        }
    }

    function checkWhetherToAddBeachFrontBanner()
    {
        $scope.showBeachFrontBanner = (villa.id === 8) ? true : false;
    }

    function setHead()
    {
        if ($state.includes('*.reviews') && $scope.villa.reviews[0]) {
            $scope.head.set({
                title: villa.strName + ' Reviews',
                description: $scope.villa.reviews[0].strReview,
                ogImage: window.location.protocol + '//' + window.location.host + $scope.villa.pictures[0].largeURL
            });
        }
        else {
            $scope.head.set({
                title: $scope.villa.strName,
                description: $scope.villa.strDesc,
                ogImage: window.location.protocol + '//' + window.location.host + $scope.villa.pictures[0].largeURL
            });
        }
    }

    $scope.$on('$stateChangeSuccess', function($event, toState)
    {
        if (/^villa\./.test(toState.name)) {
            setHead();
        }
    });

    $scope.villa = villa;

    //hack specials not to show for
    //https://cateredto.com/#!/2b-at-peter-bay
    $scope.overrideHideSpecials = ($scope.villa.slug === '2b-at-peter-bay');

    $scope.markers = [villa];

    $scope.saved = false;
    $scope.inquirySent = false;

    $scope.monthOffset = 0;
    $scope.months = createMonthsList();
    $scope.today = new Date();
    $scope.today.setHours(12, 0, 0);


    $scope.cycle = {
        idx: 0,
        selected: villa.pictures[0],
        interval: null,
        delay: 4200,
        play: function()
        {
            if (!this.interval) {
                this.interval = $interval(function()
                {
                    $scope.cycle.cycle();
                }, this.delay);
            }
        },
        stop: function()
        {
            if (this.interval) {
                $interval.cancel(this.interval);
                this.interval = null;
            }
        },
        isPlaying: function()
        {
            return !!this.interval;
        },
        cycle: function()
        {
            if (++this.idx >= villa.pictures.length) {
                this.idx = 0;
            }
            this.selected = villa.pictures[this.idx];
        },
        select: function(idx)
        {
            this.idx = idx;
            this.selected = villa.pictures[idx];
        }
    };

    $scope.$on('$destroy', function()
    {
        $scope.cycle.stop();
    });


    var maxOffset = 12;
    $scope.canNextQuarter = function()
    {
        return $scope.monthOffset < maxOffset;
    };

    $scope.canLastQuarter = function()
    {
        return $scope.monthOffset > 0;
    };

    $scope.nextQuarter = function()
    {
        if ($scope.canNextQuarter()) {
            $scope.monthOffset = $scope.monthOffset + 3;
            $scope.months.splice(0, 3);
            $scope.months.push($scope.monthOffset + 3, $scope.monthOffset + 4, $scope.monthOffset + 5);
        }
    };

    $scope.lastQuarter = function()
    {
        if ($scope.canLastQuarter()) {
            $scope.monthOffset = $scope.monthOffset - 3;
            $scope.months.splice(3, 3);
            $scope.months.splice(0, 0, $scope.monthOffset, $scope.monthOffset + 1, $scope.monthOffset + 2);
        }
    };

    $scope.openFloorplan = function (argument) {
        var modalInstance = $modal.open({
            templateUrl: 'views/villa/floorplan.html',
            scope: $scope
        });
    };

    $scope.openInquiryForm = function (argument) {
        var modalInstance = $modal.open({
            windowClass: 'cto-modal',
            templateUrl: 'views/villa/send-inquiry.html',
            controller: 'SendInquiryCtrl',
            resolve: {
                villaName: function()
                {
                    return $scope.villa.strName;
                }
            }
        });

        modalInstance.result.then(function()
        {
            $scope.inquirySent = true;
        });
    };

    $scope.saveFavorite = function() {
        var favorite = new Favorite();
        favorite.property_id = $scope.villa.id;
        favorite.$save(function()
        {
            $scope.villa.favorite = favorite;
            $analytics.eventTrack('Saved', {
                category: 'Selection',
                label: 'Properties'
            });
        });
    };

    $scope.deleteFavorite = function() {
        var favorite = new Favorite($scope.villa.favorite);
        favorite.$delete(function()
        {
            $scope.villa.favorite = null;
        });
    };

    $scope.getQuote = function()
    {
        var booking = new Booking();
        booking.strProperty = $scope.villa.strPropId;

        booking.strCheckIn  = $scope.details.strCheckIn;
        booking.intNights   = $scope.details.intNights;
        booking.intAdults   = $scope.details.intAdults;
        booking.intChildren = $scope.details.intChildren;
        booking.strPromotionCode = $scope.details.strPromotionCode;

        loading(true);
        return booking.$create(function()
        {
            $scope.booking = booking;
        });
    };

    $scope.bookNow = function()
    {
        var id = $scope.villa.strEscapiaId;
        id = id.split('-');
        id = id[1];

        var arrive = $scope.details.strCheckIn;
        var dept = formatDate(addDays(new Date(arrive), $scope.details.intNights));

        var adults = $scope.details.intAdults;

        var children = $scope.details.intChildren;

        if(children === undefined) {
            children = 0;
        }

        var promoCode = $scope.details.strPromotionCode;

        var params = 'arrive=' + arrive + '&depart=' + dept + '&adults=' + adults + '&children=' + children;
        params = replaceAll(params, '/', '%2F');
        var url = 'https://bookings-cateredto.escapia.com/Booking/RateDetails/' + id + '?' + params;

        if(promoCode !== null) {
            url = url + "&promo=" + promoCode;
        }
        $window.location.href = url;
        
        // $scope.getQuote().then(function()
        // {
        //     var live = ['cateredto.com', 'www.cateredto.com', '165.227.12.145'];
        //     if (live.indexOf($location.host()) !== -1 && $location.protocol() == 'http') {
        //         if($location.host() === '165.227.12.145') {
        //             $window.location.href = 'http://165.227.12.145/#!/booking/details';
        //         } else {
        //             $window.location.href = 'https://' + $location.host() + '/#!/booking/details';
        //         }
        //     }
        //     else {
        //         $scope.eCommerce.reserveNow($scope.booking);
        //         $state.go('booking.details', {id: $scope.booking.id});
        //     }
        // });
    };

    $scope.strToDate = function(str)
    {
        return date_create(str);
    };

    // Date stuff
    // @TODO refactor into a model
    $scope.$watch('details.checkin', watchClassify);
    $scope.$watch('details.checkout', watchClassify);

    function watchClassify(newValue, oldValue)
    {
        recalcDetails();
        if (newValue != oldValue) {
            $scope.$broadcast('monthpane.reclassify');
        }
    }

    function recalcDetails()
    {
        var d = $scope.details;
        d.strCheckIn = $filter('date')(d.checkin, "MM/dd/yyyy");
        d.intNights = daysBetween(d.checkin, d.checkout);

        removeUnavailablePromotionCode();
    }

    function removeUnavailablePromotionCode()
    {
        var d = $scope.details;
        if (!d.strPromotionCode) {
            return;
        }

        var specials = villa.specials.concat(villa.global_specials);
        for (var i = 0; i < specials.length; i++) {
            if (d.strPromotionCode == specials[i].coupon) {
                return;
            }
        }

        d.strPromotionCode = null;
    }

    $scope.$on('day.click', function(event, data)
    {
        if (data.classes.reserved || !data.date ) {
            return;
        }

        var d = $scope.details;
        var date = new Date(data.date);

        if (!d.checkin) {
            d.checkin = date;
        }
        else if (!d.checkout) {
            if (date < d.checkin) {
                d.checkout = d.checkin;
                d.checkin = date;
            }
            else {
                d.checkout = date;
            }
        }
        else {
            d.checkin = date;
            d.checkout = null;
        }
    });

    $scope.classifyDay = function(date)
    {
        var cls = bookedType(date);
        var classes = {
            disabled: isOutOfRange(date),
            selected: isWithinSelection(date)
        };
        if (cls) {
            classes[cls] = true;
        }
        return classes;
    };

    function isToday (someDate) {
        const today = new Date()
        return someDate.getDate() == today.getDate() &&
            someDate.getMonth() == today.getMonth() &&
            someDate.getFullYear() == today.getFullYear()
    }

    function bookedType(date)
    {
        var booked = $scope.villa.non_avail_dates;
        for (var idx = 0; idx < booked.length; idx++) {

            var booking = booked[idx];
            var inDiff = dateCmp(date, date_create(booking.dtFromDate));
            var outDiff = dateCmp(date, date_create(booking.dtToDate));
            var nxtBooking = booked[idx+1];
            if (outDiff === 0 && nxtBooking) {
                var nxtInDiff = dateCmp(date, date_create(nxtBooking.dtFromDate));
            }
            
            if (inDiff < 0) {
                continue;
            }

            if (inDiff === 0) {
                const istoday = isToday(date)
                if (istoday && (nxtInDiff != 0)) {
                    return false;
                }

                return 'checkout';
            }

            if (outDiff > 0) {
                continue;
            }
            
            if (outDiff === 0 && nxtBooking) {
                if (nxtInDiff === 0) {
                    return 'checkinout';
                }
            }

            if (outDiff === 0) {
                return 'checkin';
            }

            return 'reserved';
        }
        return false;
    }

    $scope.dateDisabled = function(date, mode)
    {
        if (mode != 'day') {
            return false;
        }

        return ['reserved', 'checkinout'].indexOf(bookedType(date)) !== -1;
    };

    function isWithinSelection(date)
    {
        var d = $scope.details;
        if (!d.checkin) {
            return false;
        } else if (!d.checkout) {
            return dateCmp(date, d.checkin) === 0;
        }
        return dateCmp(date, d.checkin) >= 0 && dateCmp(date, d.checkout) <= 0;
    }

    function isOutOfRange(date)
    {
        return date < date_create($scope.startupInfo.dMinStartDate) ||
                date > date_create($scope.startupInfo.dMaxStartDate);
    }

    function daysBetween(checkin, checkout)
    {
        if (!checkin || !checkout) {
            return 0;
        }

        var one = new Date(checkin.getFullYear(), checkin.getMonth(), checkin.getDate() );
        var two = new Date(checkout.getFullYear(), checkout.getMonth(), checkout.getDate() );

        var millisecondsPerDay = 1000 * 60 * 60 * 24;
        var millisBetween = two.getTime() - one.getTime();
        var days = millisBetween / millisecondsPerDay;

        return Math.floor(days);
    }

    function dateCmp(a, b)
    {
        var diff = a.getFullYear() - b.getFullYear();
        if (diff) {
            return diff;
        }

        diff = a.getMonth() - b.getMonth();
        if (diff) {
            return diff;
        }
        return a.getDate() - b.getDate();
    }

    function createMonthsList()
    {
        var list = [];
        for (var i = 0; i < 6; i++){
            list.push($scope.monthOffset + i);
        }

        return list;
    }

    function date_create(str)
    {
        str = str.substr(0, 10).split('-');
        var d = new Date();
        d.setFullYear(str[0], str[1] - 1, str[2]);
        d.setHours(12, 0, 0);

        return d;
    }

    function addDays(date, days) {
        var result = new Date(date);
        result.setDate(date.getDate() + days);
        return result;
    }

    function formatDate(date) {
        return (date.getMonth() + 1) + '/' + date.getDate() + '/' + date.getFullYear();
    }

    function replaceAll(str, find, replace) {
      return str.replace(new RegExp(escapeRegExp(find), 'g'), replace);
    }

    function escapeRegExp(string) {
      return string.replace(/[.*+\-?^${}()|[\]\\]/g, '\\$&'); // $& means the whole matched string
    }

    init();

}]);
