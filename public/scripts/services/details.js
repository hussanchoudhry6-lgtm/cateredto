'use strict';

angular.module('cateredTo')
.factory('Details', [

        'Search', 'StartupInfo',
function(Search,   StartupInfo)
{
    var obj = {
        checkin: Search.args.checkin,
        checkout: Search.args.checkout,
        intAdults: Search.args.adults,
        intChildren: Search.args.children,
        intNights: 0,
        strPromotionCode: null,
        missingRequired: function()
        {
            return !this.checkin || !this.checkout || !this.intAdults || (this.intNights < 5);
        },
        minCheckoutDate: function()
        {
            return this.checkin ? this.checkin : StartupInfo.dMinStartDate;
        },
        minSearchCheckoutDate: function()
        {
            return Search.args.checkin ? Search.args.checkin : StartupInfo.dMinStartDate;
        },
        checkoutPopulate: function()
        {
            if (!this.checkout) {
                this.checkout = this.checkin;
            }
        },
        toggleCoupon: function(coupon)
        {
            if (this.strPromotionCode == coupon) {
                this.strPromotionCode = null;
            } else {
                this.strPromotionCode = coupon;
            }
        },
        setCoupon: function(coupon)
        {
            this.strPromotionCode = coupon;
        },
        isCouponSelected: function(coupon)
        {
            return this.strPromotionCode == coupon;
        }
    };

    return obj;

}]);
