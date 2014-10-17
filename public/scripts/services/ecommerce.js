'use strict';

angular.module('cateredTo')
.factory('eCommerce', [

function()
{
    return {
        impression: function(idx, list, villa)
        {
            ga('require', 'ec');
            ga('ec:addImpression', {
                'id': villa.strPropId,
                'name': villa.strName,
                'category': 'Properties',
                'brand': 'Catered To St. John',
                'list': list,
                'position': idx,
            });

            var product = this.product(villa);
            product.position = idx;
            product.list = list;

            ga('ec:addProduct', product);
            ga('ec:setAction', 'click');
        },
        detail: function(villa, section)
        {
            ga('require', 'ec');
            var product = this.product(villa);

            product.variant = section;
            ga('ec:addProduct', product);
            ga('ec:setAction', 'detail');

            ga('send', 'event', 'UX', 'click', 'Villa Detail');
        },
        reserveNow: function(booking)
        {
            ga('require', 'ec');
            var product = this.booking(booking);

            ga('ec:addProduct', product);
            ga('ec:setAction', 'add');
            ga('send', 'event', 'UX', 'click', 'Add to cart');

            ga('ec:addProduct', product);
            ga('ec:setAction', 'checkout', {
                'step': 1
            });
        },
        step2: function(booking)
        {
            ga('require', 'ec');
            var product = this.booking(booking);

            ga('ec:addProduct', product);
            ga('ec:setAction', 'checkout', {
                'step': 2,
                'option': booking.blnAcceptCSA ? 'CSA' : 'DECLINE-CSA'
            });
        },
        finalize: function(booking)
        {
            ga('require', 'ec');
            var product = this.booking(booking);

            ga('ec:addProduct', product);
            ga('ec:setAction', 'purchase', {
                'id': booking.id,
                'revenue': parseFloat(booking.dblTotalGoods),
                'tax': parseFloat(booking.dblTotalTax),
                'coupon': booking.strPromotionCode
            });
        },


        // Helpers
        product: function(villa)
        {
            return {
                'id': villa.strPropId,
                'name': villa.strName,
                'category': 'Properties',
                'brand': 'Catered To St. John',
            };
        },
        booking: function(booking)
        {
            var product = this.product(booking.property);
            product.price = parseFloat(booking.dblTotalGoods);
            product.quantity = 1;
            product.coupon = booking.strPromotionCode;

            return product;
        }
    };
}]);
