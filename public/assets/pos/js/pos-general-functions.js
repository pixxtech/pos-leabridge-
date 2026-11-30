function myFunction() {
    setTimeout(showPage, 150);
}

function showPage() {
    document.getElementById("loader").style.display = "none";
    document.getElementById("content").style.display = "block";
}

function initAutocomplete() {
    //console.log($('#customer_address').val());
    address1Field = document.querySelector("#customer_address");
    postalField = document.querySelector("#customer_postcode");
    autocomplete = new google.maps.places.Autocomplete(address1Field, {
        componentRestrictions: { country: ["uk"] },
        fields: ["address_components", "geometry"],
        types: ["address"],
    });
    address1Field.focus();
    autocomplete.addListener("place_changed", fillInAddress);
}

function fillInAddress() {
    const place = autocomplete.getPlace();
    //console.log(place.address_components);
    let address1 = "";
    let postcode = "";
    let state = '';
    let state2 = '';
    for (const component of place.address_components) {
        const componentType = component.types[0];
        console.log(componentType);
        switch (componentType) {
            case "street_number":
                {
                    address1 = `${component.long_name} ${address1}`;
                    break;
                }
            case "route":
                {
                    address1 += component.short_name;
                    break;
                }
            case "locality":
                address1 += ', ' + component.long_name;
                break;
            case "postal_town":
                {
                    address1 += ', ' + component.long_name;
                    break;
                }
            case "administrative_area_level_2":
                {
                    address1 += ', ' + component.long_name;
                    state = component.long_name;
                    break;
                }
            case "administrative_area_level_1":
                {
                    state2 = component.long_name;
                    break;
                }
            case "country":
                address1 += ', ' + component.long_name;
                break;
            case "postal_code":
                {
                    postcode = `${component.long_name}${postcode}`;
                    $('#customer_postcode').val(postcode)
                    break;
                }
            case "postal_code_suffix":
                {
                    postcode = `${postcode}-${component.long_name}`;
                    $('#customer_postcode').val(postcode)
                    break;
                }
            case "postal_code_prefix":
                {
                    postcode = component.long_name;
                    $('#customer_postcode').val(postcode)
                    break;
                }
        }
    }
    address1Field.value = address1;
    postalField.value = postcode;
}

function checkQuantity(sale_qty, flag) {
    if(sale_qty < 1){
        sale_qty = 1;
    }
    var row = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')');
    var price = row.find('.net_unit_price').val();
    var total_discount = parseFloat(row.find('.unit-discount').val()) * sale_qty;
    var tax_rate = row.find('.tax-rate').val();
    var max = parseInt(row.find('.available-stock').val());
    // if (sale_qty > max) {
    //     row.find('.qty').val(max);
    //     sale_qty = max;
    // }
    var tax = sale_qty * price * (tax_rate / 100);
    var new_total = price * sale_qty + tax;
    row.find('.sub-total').text(parseFloat(new_total).toFixed(2));
    row.find('.subtotal-value').val(parseFloat(new_total).toFixed(2));
    row.find('.tax-value').val(parseFloat(tax).toFixed(2));
    row.find('.product-discount').text(parseFloat(total_discount).toFixed(2));
    row.find('.discount-value').val(parseFloat(total_discount).toFixed(2));
    calculateTotal();
}
//Product Edit Function
function edit() {
    var row = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')');
    var row_product_name_code = row.find('td:nth-child(1)').text();
    // console.log(row_product_name_code);
    $('#modal_header').text(row_product_name_code);
    var qty = row.find('.qty').val();
    $('input[name="edit_qty"]').val(qty);
    $('input[name="edit_discount"]').val(parseFloat(row.find('.unit-discount').val()).toFixed(2));
    $('textarea[name="edit_poduct_sale_note"]').val(row.find('.product_sale_note').val());
    var row_product_code = row.find('.product-code').val();
    $('input[name="edit_unit_price"]').val(parseFloat(row.find('.unit_price').val()).toFixed(2));
    $('select[name="edit_tax_rate"]').val(row.find('.tax-rate').val());
    $('input[name="row_no"]').val((rowindex + 1));
    $('.selectpicker').selectpicker('refresh');
}

async function get_customers(w, c_id = 0, cash_purchase = 0, part_ex = 0) {
    var all_customers = JSON.parse(localStorage.getItem(`all_customers_${w}_${cash_purchase}_${part_ex}`) || JSON.stringify(null));
    if(all_customers){
        let r = all_customers
        $('#customer_id').html(r);
        $('#service_customer_id').html(r);
        $('.selectpicker').selectpicker('refresh');
        if (c_id != '0') {
            $('#customer_id').val(c_id);
            $('#service_customer_id').val(c_id);
            $('.selectpicker').selectpicker('refresh');
        }
        
        return
    }
    
    await $.ajax({
        url: '/pos/get-customers/' + w +'?cash_purchase=' + cash_purchase + '&part_ex=' + part_ex,
        success: function(r) {
            //console.log(r);
            //$('.pos-customer').html(r);
            $('#customer_id').html(r);
            $('#service_customer_id').html(r);
            $('.selectpicker').selectpicker('refresh');
            if (c_id != '0') {
                $('#customer_id').val(c_id);
                $('#service_customer_id').val(c_id);
                $('.selectpicker').selectpicker('refresh');
            }
            localStorage.setItem(`all_customers_${w}_${cash_purchase}_${part_ex}`, JSON.stringify(r));
        }
    });
}

function get_services(w) {
    $.ajax({
        url: '/pos/get-services/' + w,
        success: function(r) {
            $('.pos-services').html(r);
            $('#service_id').selectpicker();
        }
    });
}

function calculateTotal() {
    //Sum of quantity
    var total_qty = 0;
    $("table.order-list tbody .qty").each(function(index) {
        if ($(this).val() == '' || isNaN($(this).val())) {
            total_qty += 0;
        } else {
            total_qty += parseFloat($(this).val());
        }
    });
    $('input[name="total_qty"]').val(total_qty);
    //Sum of discount
    var total_discount = parseFloat(0);
    $("table.order-list tbody .discount-value").each(function() {
        if ($(this).val() == '' || isNaN($(this).val())) {
            total_discount += parseFloat(0);
        } else {
            total_discount += parseFloat($(this).val());
        }

    });
    $('input[name="total_discount"]').val(total_discount.toFixed(2));
    //Sum of tax
    var total_tax = 0;
    $("table.order-list tbody .tax-value").each(function() {
        if ($(this).val() == '' || isNaN($(this).val())) {
            total_tax += parseFloat(0);
        } else {
            total_tax += parseFloat($(this).val());
        }

    });
    $('input[name="total_tax"]').val(total_tax.toFixed(2));
    //Sum of subtotal
    var total = 0;
    $("table.order-list tbody .subtotal-value").each(function() {
        if ($(this).val() == '' || isNaN($(this).val())) {
            total += parseFloat(0);
        } else {
            total += parseFloat($(this).val());
        }

    });
    $('input[name="total_price"]').val(total.toFixed(2));
    $('#barcode-scanner').focus();

    // console.log('total_qty: ' + total_qty);
    // console.log('total_discount: ' + total_discount);
    // console.log('total_tax: ' + total_tax);
    // console.log('total: ' + total);
    // console.log('Calculate Total End');
    calculateGrandTotal();
}

function calculateGrandTotal() {
    var item = $('table.order-list tbody tr:last').index();
    var total_qty = parseFloat($('input[name="total_qty"]').val());
    var subtotal = parseFloat($('input[name="total_price"]').val());
    var order_tax = 0;
    var order_discount = parseFloat($('input[name="order_discount"]').val());
    if (!order_discount)
        order_discount = 0.00;
    if (order_discount > subtotal && subtotal > 0) {
        alert('Discount Quantity is greater than the actual price.');
    } else {
        $("#discount").text(order_discount.toFixed(2));
    }
    var shipping_cost = parseFloat($('input[name="shipping_cost"]').val());
    if (isNaN(shipping_cost) || shipping_cost == '') {
        shipping_cost = 0;
    }
    if (!shipping_cost)
        shipping_cost = 0.00;
    item = ++item + '(' + total_qty + ')';
    order_tax = (subtotal - order_discount) * (order_tax / 100);

    var grand_total = (subtotal + order_tax + shipping_cost) - order_discount;


    // console.log('item: ' + item);
    // console.log('total_qty: ' + total_qty);
    // console.log('subtotal: ' + subtotal);
    // console.log('order_tax: ' + order_tax);
    // console.log('order_discount: ' + order_discount);
    // console.log('shipping_cost: ' + shipping_cost);
    // console.log('grand_total: ' + grand_total);

    $('input[name="grand_total"]').val(grand_total.toFixed(2));
    $('#item').text(item);
    $('input[name="item"]').val($('table.order-list tbody tr:last').index() + 1);
    $('#subtotal').text(subtotal.toFixed(2));
    $('#tax').text(order_tax.toFixed(2));
    $('input[name="order_tax"]').val(order_tax.toFixed(2));
    $('#shipping-cost').text(shipping_cost.toFixed(2));
    $('#grand-total').text(grand_total.toFixed(2));
    $('input[name="grand_total"]').val(grand_total.toFixed(2));
    $('#barcode-scanner').focus();

    $('input[name="paid_amount"]').val($("#grand-total").text());
    $('.paid_amount').text($("#grand-total").text());
    $('input[name="paying_amount"]').val($("#grand-total").text());

}

function populateProduct(data) {
    const currency_symbol = '£';
    var tableData = '<table id="product-table" class="table no-shadow product-list"> <thead class="d-none"> <tr> <th></th> <th></th> <th></th> <th></th> <th></th> </tr></thead> <tbody><tr>';
    // console.log(Object.keys(data).length);
    if (Object.keys(data).length != 0) {
        $.each(data, function(index, product) {
            var product_info = product['pos_code'];
            if (index % 5 == 0 && index != 0) {
                if (product['product_image'] == '' || product['product_image'] == 'product/no-image.jpg' || product['product_image'] == null) {
                    tableData += '</tr><tr><td class="product-img sound-btn" title="' + product['variation_name'] + '" data-pos = "' + product_info + '" data-variation = "' + product['variation_id'] + '"><img  src="/storage/product/thumb-.webp" width="100%" /><p>' + product['variation_name'] + '</p><span>' + product['pos_code'] + '</span><br><span class="text-danger">' + currency_symbol + product['sale_price'] + '</span></td>';
                } else {
                    tableData += '</tr><tr><td class="product-img sound-btn" title="' + product['variation_name'] + '" data-pos = "' + product_info + '" data-variation = "' + product['variation_id'] + '"><img  src="/storage/product/thumb-' + product['product_slug'] + '.webp" width="100%" /><p>' + product['variation_name'] + '</p><span>' + product['pos_code'] + '</span><br><span class="text-danger">' + currency_symbol + product['sale_price'] + '</span></td>';
                }
            } else {
                if (product['product_image'] == '' || product['product_image'] == 'product/no-image.jpg' || product['product_image'] == null) {
                    tableData += '<td class="product-img sound-btn" title="' + product['variation_name'] + '" data-pos = "' + product_info + '" data-variation = "' + product['variation_id'] + '"><img  src="/storage/product/thumb-.webp" width="100%" /><p>' + product['variation_name'] + '</p><span>' + product['pos_code'] + '</span><br><span class="text-danger">' + currency_symbol + product['sale_price'] + '</span></td>';
                } else {
                    tableData += '<td class="product-img sound-btn" title="' + product['variation_name'] + '" data-pos = "' + product_info + '" data-variation = "' + product['variation_id'] + '"><img  src="/storage/product/thumb-' + product['product_slug'] + '.webp" width="100%" /><p>' + product['variation_name'] + '</p><span>' + product['pos_code'] + '</span><br><span class="text-danger">' + currency_symbol + product['sale_price'] + '</span></td>';
                }
            }
        });
        tableData += '</tr></tbody></table>';
        $(".table-container").html(tableData);
        $('table.product-list').hide();
        $('table.product-list').show(500);
        filter_window('hide');
    } else {
        tableData += '<td class="text-center">No data avaialable</td></tr></tbody></table>'
        $(".table-container").html(tableData);
    }
}

function change(paying_amount, paid_amount) {
    $("#change").text(parseFloat(paying_amount - paid_amount).toFixed(2));
    $("#change_amount").val(parseFloat(paying_amount - paid_amount).toFixed(2));
    $(".split-change").text(parseFloat(paying_amount - paid_amount).toFixed(2));
}

function confirmDelete() {
    if (confirm("Are you sure want to delete?")) {
        return true;
    }
    return false;
}

function couponDiscount() {
    var rownumber = $('table.order-list tbody tr:last').index();
    if (rownumber < 0) {
        alert("Please insert product to order table!")
    } else if ($("#coupon-code").val() != '') {
        valid = 0;
        $.each(coupon_list, function(key, value) {
            if ($("#coupon-code").val() == value['code']) {
                valid = 1;
                todyDate = "2021-08-12";
                if (parseFloat(value['quantity']) <= parseFloat(value['used']))
                    alert('This Coupon is no longer available');
                else if (todyDate > value['expired_date'])
                    alert('This Coupon has expired!');
                else if (value['type'] == 'fixed') {
                    if (parseFloat($('input[name="grand_total"]').val()) >= value['minimum_amount']) {
                        $('input[name="grand_total"]').val($('input[name="grand_total"]').val() - value['amount']);
                        $('#grand-total').text(parseFloat($('input[name="grand_total"]').val()).toFixed(2));
                        if (!$('input[name="coupon_active"]').val())
                            alert('Congratulation! You got ' + value['amount'] + ' ' + currency + ' discount');
                        $(".coupon-check").prop("disabled", true);
                        $("#coupon-code").prop("disabled", true);
                        $('input[name="coupon_active"]').val(1);
                        $("#coupon-modal").modal('hide');
                        $('input[name="coupon_id"]').val(value['id']);
                        $('input[name="coupon_discount"]').val(value['amount']);
                        $('#coupon-text').text(parseFloat(value['amount']).toFixed(2));
                    } else
                        alert('Grand Total is not sufficient for discount! Required ' + value['minimum_amount'] + ' ' + currency);
                } else {
                    var grand_total = $('input[name="grand_total"]').val();
                    var coupon_discount = grand_total * (value['amount'] / 100);
                    grand_total = grand_total - coupon_discount;
                    $('input[name="grand_total"]').val(grand_total);
                    $('#grand-total').text(parseFloat(grand_total).toFixed(2));
                    if (!$('input[name="coupon_active"]').val())
                        alert('Congratulation! You got ' + value['amount'] + '% discount');
                    $(".coupon-check").prop("disabled", true);
                    $("#coupon-code").prop("disabled", true);
                    $('input[name="coupon_active"]').val(1);
                    $("#coupon-modal").modal('hide');
                    $('input[name="coupon_id"]').val(value['id']);
                    $('input[name="coupon_discount"]').val(coupon_discount);
                    $('#coupon-text').text(parseFloat(coupon_discount).toFixed(2));
                }
            }
        });
        if (!valid)
            alert('Invalid coupon code!');
    }
}

function hide() {
    $(".card-element").hide();
    $(".card-errors").hide();
    $(".cheque").hide();
    $(".gift-card").hide();
    $('input[name="cheque_no"]').attr('required', false);
    $(".modal").modal('hide');
}

function giftCard() {
    $(".gift-card").show();
    $.ajax({
        url: 'sales/get_gift_card',
        type: "GET",
        dataType: "json",
        success: function(data) {
            $('#add-payment select[name="gift_card_id_select"]').empty();
            $.each(data, function(index) {
                gift_card_amount[data[index]['id']] = data[index]['amount'];
                gift_card_expense[data[index]['id']] = data[index]['expense'];
                $('#add-payment select[name="gift_card_id_select"]').append('<option value="' + data[index]['id'] + '">' + data[index]['card_no'] + '</option>');
            });
            $('.selectpicker').selectpicker('refresh');
            $('.selectpicker').selectpicker();
        }
    });
    $(".card-element").hide();
    $(".card-errors").hide();
    $(".cheque").hide();
    $('input[name="cheque_no"]').attr('required', false);
}

function cheque() {
    $(".cheque").show();
    $('input[name="cheque_no"]').attr('required', true);
    $(".card-element").hide();
    $(".card-errors").hide();
    $(".gift-card").hide();
}

function creditCard() {
    $.getScript("public/vendor/stripe/checkout.js");
    $(".card-element").show();
    $(".card-errors").show();
    $(".cheque").hide();
    $(".gift-card").hide();
    $('input[name="cheque_no"]').attr('required', false);
}

function deposits() {
    if ($('input[name="paid_amount"]').val() > deposit[$('#customer_id').val()]) {
        alert('Amount exceeds customer deposit! Customer deposit : ' + deposit[$('#customer_id').val()]);
    }
    $('input[name="cheque_no"]').attr('required', false);
    $('#add-payment select[name="gift_card_id_select"]').attr('required', false);
}

function cancel(rownumber) {
    reset_payment_form();
}

function confirmCancel() {
    var audio = $("#mysoundclip2")[0];
    audio.play();
    if (confirm("Are you sure want to cancel?")) {
        cancel($('table.order-list tbody tr:last').index());
    }
    return false;
}

async function reset_payment_form() {
    document.workshop_job_form.reset();
    document.pos_main_form.reset();
    document.instant_customer_form.reset();
    $('#product_search').html('');
    //$('select[name="customer_id"]').val("0");
    $('input[name="workshop_job"]').val("0");
    $('input[name="workshop_job_id"]').val("0");
    $('#is_cash_purchase').val('0');
    $('#cash_purchase_id').val('0');
    $('#is_part_ex').val('0');
    $('#part_ex_id').val('0');
    $('#refund_ref_no').val('');

    $('#complete_workshop_job').val('');
    $('#cancel_workshop_job').val('');

    // $('#search_product').val("0");
    // $('.search-box input[aria-label="Search"]').val('');
    $('input[name="total_qty"]').val("0");
    $('input[name="total_discount"]').val("0.00");
    $('input[name="total_tax"]').val("0.00");
    $('input[name="total_price"]').val("0");
    $('input[name="item"]').val("0");
    $('input[name="order_tax"]').val("0");
    $('input[name="grand_total"]').val("0");
    $('input[name="coupon_discount"]').val("0");
    $('input[name="sale_status"]').val("1");
    $('input[name="is_sale"]').val("1");
    $('input[name="split_amount"]').val("0");
    $('input[name="coupon_active"]').val("");
    $('input[name="coupon_id"]').val("");
    $('input[name="pos"]').val("1");
    $('input[name="draft"]').val("0");
    $('input[name="paying_amount"]').val("0.00");
    $('input[name="change_amount"]').val("0.00");
    $('input[name="paid_amount"]').val("0.00");
    $('input[name="paid_by_id"]').val("");
    $('input[name="sale_note"]').val("");
    $('.split_paying_amount').val("0");
    $('input[name="split_comments"]').val("");
    $('input[name="order_discount"]').val("0");
    $('input[name="order_tax_rate"]').val("0");
    $('input[name="shipping_cost"]').val("0");

    $('#job_status').val("0");
    $('.button-group-pills label').removeClass('active');
    $('.services-list ul').html("");
    $('.other-list ul').html("");
    $('.products-list ul').html("");
    $('.general-list ul').html("");

    $('table.order-list tbody tr').remove();
    $('table.order-list tbody tr').remove();

    $('input[name="shipping_cost"]').val('0');
    $('input[name="order_discount"]').val('0');
    $('select[name="order_tax_rate_select"]').val(0);

    $('#petty_cash_description').val('');
    $('#petty_cash_amount').val(0);

    $('#refund_reference').val('');
    $('#refund_amount').val(0);
    $('#refund_status').val("Cash Refund");
    $('#refund_order_details').html("");

    $('#cash_purchase_form .cash-purchase-details .customer_name').text('');
    $('#cash_purchase_form .cash-purchase-details .customer_phone').text('');
    $('#cash_purchase_form .cash-purchase-details .cash_purchase_description').text('');

    $('#cash_purchase_form .cash-purchase-details tbody').html('');

    $('#cash_purchase_form .cash_id').val('');
    $('#cash_purchase_form .cash_purchase_id').val('');
    $('#cash_purchase_form .cash_purchase_amount').val('0');
    $('#cash_purchase_form .customer_id').val('');
    $('#customer_id').attr('val', '');
    $('#cash_purchase_form .warehouse_id').val('');

    change(0, 0);
    calculateTotal();
    calculateServiceBill();
    $('.modal').modal('hide');
    filter_window('hide');
    $('.selectpicker').selectpicker('refresh');
    var w = $('#warehouse_id').val();
    recent_sale(w);
    recent_draft(w);
    till_sale_data(w);
    load_all_drafts();
    await get_customers(w,0,0,0);
    get_services(w);
    var audio = $("#mysoundclip2")[0];
    audio.play();
    console.log('Form reset');
}

function all_sale(w, date, type, date_end='', status='') {
    $(".previous-transaction-table").DataTable().destroy();
    if (!w) {
        alert('Please select Warehouse!');
    } else {
        $.ajax({
            url: '/pos/all-sales',
            data: { warehouse: w, type:type, date:date, date_end:date_end, status:status },
            success: function(r) {
                console.log(r);
                if (r != '0') {
                    //$(".previous-transaction-table").DataTable().clear();
                    $('.previous-transaction-table tbody').html(r);
                }
            },
            error: function(err) {
                console.error(err);
            }
        }).done(function(){
            $(".previous-transaction-table").DataTable({lengthChange:!1});
        });
    }
}

function recent_sale(w) {
    if (!w) {
        alert('Please select Warehouse!');
    } else {
        $.ajax({
            url: '/pos/recent-sales',
            data: { warehouse: w },
            success: function(r) {
                if (r != '0') {
                    $('#sale-latest table tbody').html(r);
                }
            },
            error: function(err) {
                console.error(err);
            }
        });

        $.ajax({
            url: '/pos/recent-workshop',
            data: { warehouse: w },
            success: function(r) {
                if (r != '0') {
                    $('#recent-workshop table tbody').html(r);
                }
            },
            error: function(err) {
                console.error(err);
            }
        });
    }
}

function recent_draft(w) {
    if (!w) {
        alert('Please select Warehouse!');
    } else {
        $.ajax({
            url: '/pos/recent-draft',
            data: { warehouse: w },
            success: function(r) {
                if (r != '0') {
                    $('#draft-latest table tbody').html(r);
                }
            },
            error: function(err) {
                console.error(err);
            }
        });
    }
}

function till_sale_data(w) {
    if (!w) {
        alert('Please select Warehouse!');
    } else {
        $.ajax({
            url: '/pos/till-sale-data',
            data: { warehouse: w },
            success: function(r) {
                if (r.status == 'error') {
                    toastr.error(r.msg);
                    return false;
                }
                if (r.status == 'success') {
                    $('.till-amount').text(parseFloat(r.cash_in_till).toFixed(2));
                    $('.till-cash-amount').text(parseFloat(r.cash_sale).toFixed(2));
                    $('.till-card-amount').text(parseFloat(r.card_sale).toFixed(2));
                    $('.till-total-amount').text(parseFloat(r.total_sale).toFixed(2));
                    return false;
                }else{
                    toastr.error('Technical Error While loading Sales.');
                }
            },
            error: function(err) {
                console.error(err);
            }
        });
    }
}

function load_all_drafts() {
    var today = new Date().toLocaleDateString();
    var all_drafts = localStorage.getItem('all_drafts');
    var warehouse = $('#warehouse_id').val();
    var jobs;
    var data = '';
    var i = 1;

    if(all_drafts != '' && all_drafts != null){
        var drafts_list = JSON.parse(all_drafts);
        // if(drafts_list.draft_date != today){
        //     return false;
        // }
        
        drafts_list.all_drafts.forEach(function(item, index){
            console.log(item, index)
            let customer = "Walk-in";
            if(item.customer_id){
                customer = $(`#customer_id option[value=${item.customer_id}]`).text();
            }      
            console.log(customer)
            data += `<tr>
            <td>${i}</td>
            <td>${customer} - ${item.workshop_job == '1' ? `Ref: ${item.workshop_job_id}` : `---`}</td>
            <td>${item.grand_total}</td>
            <td>
            ${item.workshop_job == '1' ? `<a href="/admin/sales/workshop-slip/${item.workshop_job_id}" target="_blank">
                    <span class="ml-2 btn btn-info"><i class="fa fa-print"></i></span>
                </a>` : ``}
                
                <span class="btn btn-success load-single-draft" data-id="${index}" title="Load Draft">
                    <i class="fa fa-recycle"></i>
                </span>
                <span class="ml-2 btn btn-danger delete-single-draft" data-id="${index}" title="Delete Draft">
                    <i class="fa fa-times"></i>
                </span>
            </td>
        </tr>`;
        i++;

        });
    }
    $.ajax({
        url: '/pos/get-unpaid-jobs',
        data:{
            warehouse: warehouse,
        },
        success: function(r){
            jobs = r;
            if(jobs != false && jobs != null){
                jobs.forEach(function(item, index){
                    console.log(item, index)
                    let customer = "Walk-in";
                    
                    data += `<tr>
                    <td>${i}</td>
                    <td>
                    Ref: ${item.job_id}
                    </td>
                    <td>Deposit: ${item.deposit_taken}, Total: ${item.total_bill}</td>
                    <td>
                    <a href="/admin/sales/workshop-slip/${item.job_id}" target="_blank"><span class="ml-2 btn btn-info"><i class="fa fa-print"></i></span></a>
                    <span class="btn btn-success load-pending-job" data-id="${item.job_id}"  data-amount="${item.deposit_taken}" data-desc="${item.description}" title="Load Pending Job"><i class="fa fa-recycle"></i>
                    </span>
                    
                    <span class="ml-2 btn btn-danger delete-pending-job" data-id="${item.job_id}" title="Delete Job"><i class="fa fa-times"></i></span></td>
                    </tr>`;
                    i++;
                });
            }
            console.log("latest", data);
            $('#all-drafts table tbody').html(data);
        },
        error: function(err){
            console.error(err);
        }
    });
    //console.log(data);

}

function change_customer(c) {
    $('#customer_id').val(c);
    $("#service_customer_id").val(c);
    var customer_name = $("#customer_id option[value='" + c + "']").text();
    $('.customer_name').text(customer_name);
    $('.selectpicker').selectpicker('refresh');
}

async function change_warehouse(w) {
    var is_cash = $('#is_cash_purchase').val();
    var is_part = $('#is_part_ex').val();
    if(is_cash == '1' || is_part == '1'){
        var customer = $('#customer_id').attr('val');
    }else{
        var customer = 0;
    }
    await get_customers(w, customer, is_cash, is_part);
    get_services(w);
    recent_sale(w);
    recent_draft(w);
    $('.selectpicker').selectpicker('refresh');
}

function calculateServiceBill() {
    var services_bill = 0;
    var row = '';
    var id = '';
    var price = '';
    $('.job_service').each(function() {
        row = $(this).parent();
        id = '.' + $(this).data('id');
        price = $(this).val();

        if (!isNaN(price) && price != '' && $(row).find(id).val() != '') {
            services_bill += parseFloat(price) * parseInt($(row).find(id).val());
        } else {
            services_bill += 0;
        }
    });
    $('.job_gen_service').each(function() {
        if (!isNaN($(this).val()) && $(this).val() != '') {
            services_bill += parseFloat($(this).val());
        } else {
            services_bill += 0;
        }
    });
    $('.services_products_price').each(function() {
        row = $(this).parent();
        id = '.' + $(this).data('id');
        price = $(this).val();
        if (!isNaN(price) && price != '' && $(row).find(id).val() != '') {
            services_bill += parseFloat(price) * parseInt($(row).find(id).val());
        } else {
            services_bill += 0;
        }
    });

    $('.job_general_price').each(function() {
        row = $(this).parent();
        id = '.job_general_quan_' + $(this).data('id');
        price = $(this).val();
        if (!isNaN(price) && price != '' && $(row).find(id).val() != '') {
            services_bill += parseFloat(price) * parseInt($(row).find(id).val());
        } else {
            services_bill += 0;
        }
    });

    $('#services_bill').val(services_bill.toFixed(2));
    $('.services_bill').text(services_bill.toFixed(2));
    $('#deposit_taken').val(services_bill.toFixed(2));
}

function filter_window(state = '') {
    if (state == 'hide') {
        $('.filter-window').hide('slide', {
            direction: 'right'
        }, 'fast');
        $(window).scrollTop();
        $('body').removeClass('modal-open');

    }
    if (state == 'show') {
        $('.filter-window').show('slide', {
            direction: 'right'
        }, 'fast');
        $(window).scrollTop();
        $('body').addClass('modal-open');
    }
}

async function save_cash_purchase() {
    var form = $('#customer_interface_form')[0];
    var data = new FormData();

    data.append('_token', $('input[name="_token"]').val());
    data.append('form_type', 'cash-purchase');
    data.append('warehouse', $('#warehouse_id').val());
    data.append('already_customer', '0');
    data.append('customer_id', '0');
    data.append('customer_name', 'Walk-in');
    data.append('customer_email', '');
    data.append('is_bike', '1');

    $(".cash_purchase_question").each(function(){
        data.append($(this).attr("name"), $(this).val());
    });



    await $.ajax({
        url: '/pos/pos-customer/submit-load-form',
        type: 'POST',
        enctype: 'multipart/form-data',
        data: data,
        processData: false,
        contentType: false,
        cache: false,
        success: async function(r) {
            $('.cash_purchase_id').val(r.token);
        },
        error: function(err) {
            console.log(err)
        }
    });
}


async function load_cash_purchase() {
    var cash_purchase_id = $('.cash_purchase_id').val();
    await $.ajax({
        url: '/pos/get-cash-purchase-details-from-id',
        data:{
            cash_purchase_id: cash_purchase_id,
        },
        success: function(r){
            //console.log(r);
            if(r == false || r == ''){
                alert('No cash Purchase found');
                return false;
            }

            if(r.is_paid == '1'){
                alert('Cash Purchase has already been paid to '+ r.customer_name);
                return false;
            }

            $('#cash_purchase_form .cash_purchase_amount').removeAttr('disabled');

            $('#cash_purchase_form .cash-purchase-details .customer_name').text(r.customer_name);
            $('#cash_purchase_form .cash-purchase-details .customer_phone').text(r.customer_phone);
            $('#cash_purchase_form .cash-purchase-details .cash_purchase_description').text(r.cash_purchase_description);

            $('#cash_purchase_form .cash-purchase-details tbody').html(r.purchase_details);

            $('input[name="sale_status"]').val('Cash Purchase');
            $('input[name="is_sale"]').val('0');
            $('#is_cash_purchase').val('1');
            $('#cash_purchase_id').val(r.cash_purchase_id);
            $('#warehouse_id').val(r.warehouse_id);

            $('#cash_purchase_form .cash_id').val(r.cash_purchase_id);
            $('#cash_purchase_form .customer_id').val(r.customer_id);
            //$('#customer_id').attr('val', r.customer_id);
            $('#cash_purchase_form .warehouse_id').val(r.warehouse_id);

            $('.selectpicker').selectpicker('refresh');


        },
        error: function(err){
            console.error(err);
        }
    });
}

function load_part_ex() {
    var part_ex_id = $('#part_ex_id').val();
    $.ajax({
        url: '/pos/get-part-ex-details-from-id',
        data:{
            part_ex_id: part_ex_id,
        },
        success: function(r){
            //console.log(r);
            if(r == false || r == ''){
                alert('No Part Ex found');
                return false;
            }else{
                var do_load = confirm('Part Ex found: \nName: '+r.customer_name+'\nDo you want to start the part ex transaction?');
                if(do_load == false){
                    return false;
                }
            }

            if(r.is_paid == '1'){
                alert('Part Ex has already been done in name of '+ r.customer_name);
                return false;
            }

            //$('#cash_purchase_form .cash_purchase_amount').removeAttr('disabled');

            //$('#cash_purchase_form .cash-purchase-details .customer_name').text(r.customer_name);
            //$('#cash_purchase_form .cash-purchase-details .customer_phone').text(r.customer_phone);
            //$('#cash_purchase_form .cash-purchase-details .cash_purchase_description').text(r.cash_purchase_description);

            //$('#cash_purchase_form .cash-purchase-details tbody').html(r.purchase_details);

            $('input[name="sale_status"]').val('Part Ex');
            $('input[name="is_sale"]').val('1');
            $('#is_cash_purchase').val('0');
            $('#cash_purchase_id').val('0');

            $('#is_part_ex').val('1');
            //$('#part_ex_id').val(r.part_ex_id);
            $('#warehouse_id').val(r.warehouse_id);
            $('.selectpicker').selectpicker('refresh');

            $.ajax({
                url: '/pos/get-customers/' + r.warehouse_id +'?cash_purchase=0&part_ex=1',
                success: function(res) {
                    //console.log(r);
                    //$('.pos-customer').html(r);
                    $('#customer_id').html(res);
                    $('#service_customer_id').html(res);
                    $('.selectpicker').selectpicker('refresh');

                    $('#customer_id').val(r.customer_id);
                    $('#service_customer_id').val(r.customer_id);
                    $('.selectpicker').selectpicker('refresh');

                }
            });


        },
        error: function(err){
            console.error(err);
        }
    });
}

setInterval("checkUserLogin()",300000);

function checkUserLogin(){
    $.ajax({
        url: '/pos/check-user-login',
        success: function(r){
            console.log(r);
            if(r == 'login'){

            }
            if(r == 'not-login'){
                window.location.href = '/admin/login';
            }
        }
    });
}

function beep_sound(){
    var audio = $("#mysoundclip2")[0];
        audio.play();
}
