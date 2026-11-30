(function($) {
    "use strict";

    $.fn.numericFlexboxSorting = function(options) {
        const settings = $.extend({
            elToSort: ".shop-product-area .product"
        }, options);

        const $select = this;
        const ascOrder = (a, b) => a - b;
        const descOrder = (a, b) => b - a;

        $select.on("change", () => {
            const selectedOption = $select.find("option:selected").attr("data-sort");
            sortColumns(settings.elToSort, selectedOption);
        });

        function sortColumns(el, opt) {
            const attr = "data-" + opt.split(":")[0];
            const sortMethod = (opt.includes("asc")) ? ascOrder : descOrder;
            const sign = (opt.includes("asc")) ? "" : "-";

            const sortArray = $(el).map((i, el) => $(el).attr(attr)).sort(sortMethod);

            for (let i = 0; i < sortArray.length; i++) {
                $(el).filter(`[${attr}="${sortArray[i]}"]`).css("order", sign + sortArray[i]);
            }
        }

        return $select;
    };
})(jQuery);

// call the plugin
$(".product-short").numericFlexboxSorting();



$('select#country').change(function() {
    var c = $('select#country').val();
    $.ajax({
        url: '/getstates/' + c,
        success: function(r) {
            $('select#state').html(r);
        }
    });
});




$('.address').focus(function() {
    $(this).animate({ height: 100 }, 200);
});

$('.address').focusout(function() {
    $(this).animate({ height: 68 }, 200);
});

$('.add-cart a').click(function(e) {
    e.preventDefault();

    var p_id = $(this).attr('data_id');

    $.ajax({
        url: '/addtocart/' + p_id,
        success: function(r) {
            if (r != false) {
                add_to_cart(r, '£');
            } else {
                var title = "Error",
                    msg = 'Product was not added in the cart';
                custom_toast(title, msg, 'e');
            }
        }
    });
});

$('.product .close').click(function(e) {
    e.preventDefault();
    var p_id = $(this).attr('data_id');
    remove_from_cart(p_id);
});


$('.single-add-to-cart .add-to-cart').click(function(e) {
    e.preventDefault();

    var p_id = $(this).val();
    var quan = $('.single-add-to-cart #single-product-quantity').val();

    $.ajax({
        url: '/singletocart/' + p_id + '/' + quan,
        success: function(r) {
            if (r != false) {
                for (let i = 0; i < quan; i++) {
                    add_to_cart(r, '£');
                }
                var title = "Success",
                    msg = 'Product added in the cart';
                custom_toast(title, msg, 's');
            } else {
                var title = "Error",
                    msg = 'Product was not added in the cart';
                custom_toast(title, msg, 'e');
            }
        }
    });
});

function custom_toast(title, msg, type) {
    toastr.options = {
        newestOnTop: true,
        progressBar: true,
        positionClass: "toast-top-right",
        onclick: null,
        newestOnTop: true,
        closeButton: true,
        showDuration: 200,
        showMethod: 'fadeIn',
        hideMethod: 'fadeOut',
    }
    if (type == 'e') {
        toastr.error(msg, title);
    }
    if (type == 's') {
        toastr.success(msg, title);
    }
    if (type == 'w') {
        toastr.warning(msg, title);
    }
    if (type == 'i') {
        toastr.info(msg, title);
    }
}



function remove_from_cart(p_id) {
    $.ajax({
        url: '/removefromcart/' + p_id,
        success: function(r) {
            //console.log(r);
            if (r != false) {
                total_amount = parseFloat($('.hm-minicart .mini-cart-amount').html());
                total_items = parseInt($('.hm-minicart .cart-items').html());
                price = parseFloat($('.product-' + p_id + ' .price').html());
                quantity = parseInt($('.product-' + p_id + ' .quantity').html());
                $('.hm-minicart .cart-items').html((total_items - quantity));
                $('.hm-minicart .mini-cart-amount').html(parseFloat((total_amount - (price * quantity))).toFixed(2));
                $('.product-' + p_id).remove();
                var title = "Alert",
                    msg = 'Product removed from the cart';
                custom_toast(title, msg, 'w');
            } else {
                var title = "Error",
                    msg = 'Product could not be deleted';
                custom_toast(title, msg, 'e');
            }
        }
    });
}


function add_to_cart(r, currency) {
    if ($('.hm-minicart .product').hasClass('product-' + r.variation_id)) {
        new_amount = parseFloat($('.hm-minicart .mini-cart-amount').html()) + parseFloat(r.sale_price);
        $('.hm-minicart .mini-cart-amount').html(parseFloat(new_amount).toFixed(2));
        items = parseInt($('.hm-minicart .cart-items').html()) + 1
        $('.hm-minicart .cart-items').html(items);
        $('.product-' + r.variation_id + ' .quantity').html(parseInt($('.product-' + r.variation_id + ' .quantity').html()) + 1);
        ////console.log(items);

    } else {
        var data = '<li class="product product-' + r.variation_id + '">';
        data += '<a href="#" class="minicart-product-image">';
        data += '<img src="/storage/' + r.product_image + '" alt="cart products">';
        data += '</a><div class="minicart-product-details">';
        data += '<h6><a href="#">' + r.product_name + '</a></h6>';
        data += '<span>' + currency + '<span class="price">' + r.sale_price + '</span> x <span class="quantity">1</span></span>';
        data += '</div><button class="close" data_id="' + r.variation_id + '"><i class="fa fa-close"></i></button></li>';
        if ($('.minicart-product-list').hasClass('empty')) {
            $('.minicart-product-list').html(data);
            $('.minicart-product-list').removeClass('empty');
        } else {
            $('.minicart-product-list').append(data);
        }


        new_amount = parseFloat($('.hm-minicart .mini-cart-amount').html()) + parseFloat(r.sale_price);
        $('.hm-minicart .mini-cart-amount').html(parseFloat(new_amount).toFixed(2));
        items = parseInt($('.hm-minicart .cart-items').html()) + 1
        $('.hm-minicart .cart-items').html(items);
        ////console.log($('.hm-minicart .mini-cart-amount').html());
    }
    var title = "Success",
        msg = 'Product added in the cart';
    custom_toast(title, msg, 's');
}


$('.li-product-remove .del').click(function(e) {
    e.preventDefault();
    var p_id = $(this).attr('data_id');
    //$('#product-'+p_id).remove();
    remove_from_cart(p_id);
    location.reload();
});

$(document).ready(function() {
    $('.select2').select2();
});

$(document).ready(function() {
    $('.customer-auto-address').select2();
});



//   $('#postcode_lookup').getAddress(
//       {
//       api_key: '7btJutsVZEm5TjAjYO7RNA32753',  
//       output_fields:{
//           line_1: '#line1',
//           line_2: '#line2',
//           line_3: '#line3',
//           post_town: '#town',
//           county: '#county',
//           postcode: '#postcode'
//       }
//   });