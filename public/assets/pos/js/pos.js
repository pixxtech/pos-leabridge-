toastr.options = {
    "debug": false,
    "positionClass": "toast-top-left",
    "onclick": null,
    "fadeIn": 300,
    "fadeOut": 1000,
    "timeOut": 5000,
    "extendedTimeOut": 1000
}
$(document).on('keypress', 'input', function(e) {
    if(e.which == 13){
        return false;
    }
});

$(document).on('click', '#registrationLink, .registrationLink', function(e) {

    var warehouse_id = $('#warehouse_id').val();
    if (!warehouse_id) {
        alert('Please select Warehouse!');
        return false;
    }
    var email = prompt('Enter email Address');
    if(email == ''){
        return false;
    }
    $.ajax({
        url: '/pos/send-registration-link',
        data: {
            warehouse: warehouse_id,
            email: email
        },
        success: function(r) {
            console.log(r);
            if (r.status == 'Error') {
                toastr.error(r.msg);
                return;
            }
            if (r.status == 'Success') {
                toastr.success(r.msg);
                return;
            }
        },
        error: function(err) {
            console.log(err)
        }
    });


});

$(document).ajaxSend(function() {
    $('#loader-area').fadeIn(100);
});
$(document).ajaxComplete(function() {
    $('#loader-area').fadeOut(100);
});

$(".modal").on("show", function() {
    $("body").addClass("modal-open");
}).on("hidden", function() {
    $("body").removeClass("modal-open")
});

$(document).on('click', '.closing-daysheet', function() {
    var url = $('.closing-daysheet').data('url');
    var w = $('#warehouse_id').val();
    let date = "today";
    if($("#datetimepicker").length){
        date = $("#datetimepicker").val();
    }
    url += `?date=${date}&w=${w}`;

    window.location.href = url;

});

$(document).on('click', '.pos-link', function() {
    var url = $(this).data('url');
    var target = $(this).data('target');
    if(target == '_blank'){
        window.open(url, '_blank');
    }else{
        window.location.href = url;
    }

});

$(document).on('click', '.refresh-customer', function() {
    var w = $('#warehouse_id').val();
    localStorage.removeItem(`all_customers_${w}_0_0`);
    get_customers(w);
});

$(document).on('click', '.load-previous', function() {
    var w = $('#warehouse_id').val();
    if(!w){
        alert('kindly select a warehouse');
        return false;
    }
    var date = $('.prevoius_date').val();
    var type = $('.previous_type').val();
    var date_end = $('.prevoius_date_end').val();
    var status = $('.previous_status').val();
    all_sale(w,date, type, date_end, status);
});
// $(document).bind('keyup', function(e) {
//     //console.log(e.which);
//     if ( e.ctrlKey && ( e.which === 116 ) ) {

//     }else{
//         if(e.which === 116) {
//             e.preventDefault();
//             reset_payment_form();
//             //console.log('F5 blocked');
//             return false;
//         }
//     }

// });


$(document).ready(function() {
    $('#loader-area').fadeOut(250);

    $('#barcode-scanner').focus();
    let autocomplete;
    let address1Field;
    let postalField;
    let timer, timeInterval = 800;
    const currency_symbol = '£';
    //General
    $("div.alert").delay(3000).slideUp(750);
    $('select').selectpicker({
        style: 'btn-link',
    });
    $("#myTable").on('click', '.plus', function() {
        rowindex = $(this).closest('tr').index();
        var qty = parseFloat($('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .qty').val()) + 1;
        var max = parseFloat($('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .available-stock').val()) + 1;
        // if (qty > max) {
        //     $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .qty').val(max);
        //     alert('Available Stock Limit approached.')
        // } else {
        //     $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .qty').val(qty);
        // }
        $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .qty').val(qty);
        checkQuantity(String(qty), true);
    });
    $("#myTable").on('click', '.minus', function() {
        rowindex = $(this).closest('tr').index();
        var qty = parseFloat($('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .qty').val()) - 1;
        if (qty > 0) {
            $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .qty').val(qty);
        } else {
            qty = 1;
        }
        checkQuantity(String(qty), true);
    });
    $("#myTable").on('input', '.qty', function() {
        var qty = $(this).val();
        if (parseInt(qty) <= 0) {
            $(this).val('1');
        }
    });
    $('button[name="order_discount_btn"]').on("click", function() {
        calculateTotal();
    });
    $('button[name="shipping_cost_btn"]').on("click", function() {
        calculateTotal();
    });
    $('button[name="order_tax_btn"]').on("click", function() {
        calculateTotal();
    });
    /*
    $(".coupon-check").on("click", function() {
        couponDiscount();
    });
    */

    //Petty Cash
    $(document).on('click', '#save_petty_cash', function() {
        var desc = $('#petty_cash_description').val();
        var amount = $('#petty_cash_amount').val();
        reset_payment_form();
        if (isNaN(amount)) {
            alert('Amount must be a number');
            return;
        }
        if (desc == '' && !isNaN(amount) && parseFloat(amount) >= 0) {
            alert('Description must be added');
            return;
        }
        if (desc == '' && !isNaN(amount) && parseFloat(amount) == 0) {
            $('input[name="sale_status"]').val('no-sale');
            $('input[name="is_sale"]').val('0');
            $('.payment-form').submit();
            console.log('No Sale');
            return;
        }
        if (desc != '' && !isNaN(amount) && parseFloat(amount) >= 0) {
            $('input[name="sale_status"]').val('Withdraw');
            addPettyCash("Petty Cash: " + desc, amount);
            calculateTotal();

            //$(".modal").modal('hide');
            console.log('Petty Cash');
            $('.payment-form').submit();
            return;
        } else {
            alert('Some Amount must be added for No sale just remove description.');
            return;
        }


    });


    $(document).on('keypress', '#refund_reference', function(e) {
        //console.log(e.which);
        if (e.which == 13) {
            $('#refund_ref_no').val('');
            var term = $('#refund_reference').val();
            $.ajax({
                url: 'pos/order-search',
                data: {
                    term: term,
                },
                success: function(r){
                    console.log(r);
                    if(r != false){
                        if(r.is_refunded != '1'){
                            $('#refund_ref_no').val(r.ref_no);
                            $('#refund_amount').val(r.grand_total);
                            $('#refund_reference').val(r.ref_no);
                            $('#customer_id').val(r.customer_id);
                            $('#warehouse_id').val(r.warehouse);
                            var data = '<li>Invoice: '+r.invoice_no+'</li>';
                            data += '<li>Items: '+r.total_items+'</li>';
                            data += '<li>Method: '+r.payment_method+'</li>';
                            data += '<li>Date: '+r.order_date+'</li>';
                            data += '<li>Total: '+r.grand_total+'</li>';
                            $('#refund_order_details').html(data);
                        }

                        if(r.is_refunded == '1'){
                            alert('Invoice has already been refunded.');
                            return false;
                        }
                    }
                },
                error: function(err){
                    console.log(err)
                }
            });
        }
    });

    $(document).on('click', '#save_refund', function() {
        var refund_ref_no = $('#refund_ref_no').val();

        if(refund_ref_no == ''){
            alert('There is no invoice loaded for refund or it has already been refunded.');
            return false;
        }
        var ref = ' Refunded: '+ $('#refund_reference').val();
        if(refund_ref_no != $('#refund_reference').val()){
            alert('You have changed the invoice reference number. Press enter on the invoice reference number.');
            return false;
        }
        var amount = $('#refund_amount').val();
        var status = $('#refund_status').val();
        reset_payment_form();
        if (isNaN(amount) && parseFloat(amount) > 0) {
            alert('Amount must be a number');
            return;
        }
        $('input[name="sale_status"]').val(status);
        $('#refund_ref_no').val(refund_ref_no);
        addPettyCash(ref, amount);
        calculateTotal();
        $('.payment-form').submit();
        return;
    });

    $(document).on('click', '.refund-invoice', function() {
        var ref = $(this).data('ref_no');
        var full_amount = $(this).data('full_amount');
        var do_refund = confirm('Do you want to refund the invoice. Ref # '+ ref);

        if(do_refund){
            reset_payment_form();
            var title = 'Refunded: '+ ref;
            $('#refund_ref_no').val(ref);
            var refund_status = confirm('Do you want to proceed with Cash Refund? \nClick cancel for Card Refund. ');
            if(refund_status){
                $('input[name="sale_status"]').val("Cash Refund");
            }else{
                $('input[name="sale_status"]').val("Card Refund");
            }
            var is_amount = 0;
            while (is_amount == 0) {
                var amount = prompt('Enter the amount to be refunded full amount is '+ currency_symbol + full_amount);
                if (isNaN(amount) && parseFloat(amount) > 0) {
                    alert('Amount must be a number');
                }else{
                    is_amount = 1;
                }
            }
            var sale_note = 'Ref #: ' + ref + ', Bill Amount: ' + full_amount + ', Refunded: ' + amount;
            addPettyCash(title, amount, sale_note);
            calculateTotal();
            $('.payment-form').submit();
            return;
        }
    });


    $(document).on('click', '.cancel-workshop', function() {
        var ref = $(this).data('ref_no');
        var job_id = $(this).data('id');
        var deposit_taken = $(this).data('deposit_taken');
        var total_bill = $(this).data('total_bill');
        var do_refund = confirm('Do you want to cancel the job this will cause the invoice to be refunded as well refund the invoice. Ref # '+ ref);

        if(do_refund){
            reset_payment_form();
            var title = 'Refunded: '+ ref;
            $('#refund_ref_no').val(ref);
            var status = confirm('Do you want to proceed with Cash Refund? \nClick cancel for Card Refund. ');
            if(status){
                $('input[name="sale_status"]').val("Cash Refund");
            }else{
                $('input[name="sale_status"]').val("Card Refund");
            }
            var is_amount = 0;
            while (is_amount == 0) {
                var amount = prompt('Enter the amount fo be refunded full amount is '+ currency_symbol + full_amount, full_amount);
                if (isNaN(amount) && parseFloat(amount) > 0 && parseFloat(amount)<= full_amount) {
                    alert('Amount must be a number and less than or equal to '+ currency_symbol + full_amount);
                }else{
                    is_amount = 1;
                }
            }
            var sale_note = 'Ref #: ' + ref + ', Bill Amount: ' + full_amount + ', Refunded: ' + amount;
            addPettyCash(title, amount, sale_note);
            calculateTotal();
            $('.payment-form').submit();
            return;
        }
    });


    $(document).on('click', '.complete-workshop', function(e) {
        e.preventDefault();
        var ref = $(this).data('ref_no');
        var job_id = $(this).data('id');
        var deposit_taken = $(this).data('deposit_taken');
        var total_bill = $(this).data('total_bill');
        var do_complete = confirm('Do you want to complete the job. Service Job # '+ job_id);

        if(do_complete){
            reset_payment_form();

            var is_amount = 0;
            while (is_amount == 0) {
                var remaining_amount = parseFloat(total_bill) - parseFloat(deposit_taken);
                var received_amount = prompt('Enter the amount received today. Remaining amount:'+ currency_symbol + remaining_amount, remaining_amount);
                if (isNaN(received_amount) || parseFloat(received_amount) < 0 || parseFloat(received_amount) > parseFloat(remaining_amount)) {
                    alert('Amount must be a number and less than or equal to remaining amount. '+ currency_symbol +remaining_amount);
                }else{
                    is_amount = 1;
                }
            }

            $.ajax({
                url: "/pos/complete-job",
                enctype: 'multipart/form-data',
                data: {
                    job_id: job_id,
                    amount: received_amount,
                },
                success: function(r) {
                    console.log(r)
                    if (r.status == 'Error') {
                        toastr.error(r.msg);
                        //reset_payment_form();
                        return;
                    }
                    if (r.status == 'Success' && r.order == "Draft") {
                        toastr.info(r.msg);
                        //reset_payment_form();
                        return;
                    }
                    if (r.status == 'Success' && r.order != "Draft") {
                        toastr.success(r.msg);
                        var sale_note = 'Service # ' + r.job_id + ', Initial Deposit: ' + deposit_taken + ', 2nd Deposit: ' + received_amount;
                        addNewService(r, sale_note);
                        calculateTotal();
                        filter_window('hide');
                    }

                    var audio = $("#mysoundclip2")[0];
                    audio.play();
                },
                error: function(err) {
                    console.log(err)
                }
            });
        }
    });

    $(document).on('click', '.employee-wages-btn', function(e) {
        //e.preventDefault();
        var is_already_paid_wages = $('#is_already_paid_wages').val();
        var warehouse = $('#warehouse_id').val();
        if(is_already_paid_wages != '1'){
            $.ajax({
                url: '/pos/employee-today-wages',
                data: {
                    warehouse: warehouse,
                },
                success: function(r) {
                    if (r.status == 'Error') {
                        toastr.error(r.msg);
                        return;
                    }
                    if (r.status == 'Success' && r.order != "Draft") {
                        toastr.success(r.msg);
                        $('#employee-wages .employee-wages-table tbody').html(r.employee_list);
                        if(r.is_already_paid_wages == '1'){
                            $('#is_already_paid_wages').val('1');
                        }else{
                            $('#is_already_paid_wages').val('0');
                        }
                    }

                },
                error: function(err){
                    console.log(err);
                }
            });
        }else{
            toastr.success('Wages are already Paid.');
            $("#employee_wages_form button").hide();
        }
    });

    $(document).on('click', '.add-cash-purchase-payment-methods', function(e) {
        var split_payments = $('.split-payments');
        var cash_purchase_payments = $('.cash_purchase_payments');
        if(parseInt(cash_purchase_payments.length) >= parseInt(split_payments.length)){
            $('.add-splits').click();
        }
        $('.cash_purchase_payment_methods .repeatable').first().clone().appendTo('.cash_purchase_payment_methods');
    });

    $(document).on('click', '.delete_cash_purchase_payment_method', function(e) {
        $(this).parents('.repeatable').remove();
    });

    $(document).on('input', '.cash_purchase_amount', function(e) {
        var cash_puchase_amount = $(this).val();
        $('.cash_purchase_payment_methods .cash_purchase_payment_amount').first().val(cash_puchase_amount);
    });

    $(document).on('click', '#save_cash_purchase', async function(e) {
        await save_cash_purchase();
        await load_cash_purchase();
        e.preventDefault();
        var cash_id = $('#cash_purchase_id').val();
        var customer = $('#cash_purchase_form .customer_id').val();
        var warehouse = $('#warehouse_id').val();
        var amount = $('#cash_purchase_form .cash_purchase_amount').val();
        var total_payment_amount = 0;
        var splits_amount = $('input[name="split_paying_amount[]"]');
        var split_comments = $('input[name="split_comments[]"]');
        var splits_methods = $('select[name="split_paid_by[]"]');
        var all_payments = $('.cash_purchase_payments');

        var desc = 'Cash Purchase # '+cash_id;
        if (isNaN(amount) || parseFloat(amount) <= 0) {
            alert('Some Amount must be added');
            $('#cash_purchase_form .cash_purchase_amount').val('0');
            return false;
        }

        if (isNaN(cash_id) || parseFloat(cash_id) <= 0) {
            alert('Cash Purchase has not been loaded yet');
            return false;
        }

        console.log(all_payments);
        if(all_payments.length > 1){
            $(all_payments).each(function(key, i){
                var k = parseInt(key) + 1;
                // console.log('before');
                // console.log($(this).find('.cash_purchase_payment_method').val());
                // console.log($(this).find('.cash_purchase_payment_amount').val());

                $(splits_methods[k]).val($(this).find('.cash_purchase_payment_method').val());
                $(splits_amount[k]).val($(this).find('.cash_purchase_payment_amount').val());
                $(split_comments[k]).val($(this).find('.cash_purchase_payment_notes').val());
                total_payment_amount += parseFloat($(this).find('.cash_purchase_payment_amount').val());

                // console.log('After');
                // console.log($(splits_methods[k]).val());
                // console.log($(splits_amount[k]).val());


            });
        }else{
            total_payment_amount += all_payments.find('.cash_purchase_payment_amount').val();
        }


        if(parseFloat(total_payment_amount) != parseFloat(amount)){
            alert('Payments in payment methods are not divided accurately.');
            return false;
        }

        if(all_payments.length > 1){
            $('input[name="split_amount"]').val(1);
        }else{
            $('input[name="split_amount"]').val(0);
            $('input[name="paid_by_id"]').val(all_payments.find('.cash_purchase_payment_method').val());
            $('select[name="paid_by_id_select"]').val(all_payments.find('.cash_purchase_payment_method').val());
        }
        $.ajax({
            url: '/pos/get-customers/' + warehouse +'?cash_purchase=1&part_ex=0',
            success: function(r) {
                $('#customer_id').html(r);
                $('#service_customer_id').html(r);
                $('.selectpicker').selectpicker('refresh');
                $('#customer_id').val(customer);
                $('#service_customer_id').val(customer);
                $('.selectpicker').selectpicker('refresh');
            }
        }).done(function(){
            addPettyCash(desc, amount);
            calculateTotal();
            $('.payment-form').submit();
        });
        return;
    });

    //Warehouse JS
    $('#warehouse_id').change(function() {
        var w = $('#warehouse_id').val();
        change_warehouse(w);
        $('#barcode-scanner').focus();
    });
    //Barcode Scanner
    $(document).on('keypress', '#barcode-scanner', function(e) {
        //console.log(e.which);
        if (e.which == 13) {
            window.clearTimeout(timer);
            var code = $('#barcode-scanner').val();
            //console.log(code);
            timer = setTimeout(function() {
                if (!isNaN(code) && code.length > 6) {
                    addProductFromCode(code);
                    calculateTotal();
                    $('#barcode-scanner').val('');
                }
            }, timeInterval);
        }
    });
    Quagga.init({
        inputStream: {
            name: "Live",
            type: "LiveStream",
            target: document.querySelector('#camera-area') // Or '#yourElement' (optional)
        },
        decoder: {
            readers: [
                "code_128_reader",
                //'ean_8_reader',
                'code_39_reader',
                'code_39_vin_reader',
                //'codabar_reader',
                'upc_reader',
                'upc_e_reader',
                // 'i2of5_reader',
                // '2of5_reader',
                'code_93_reader'
            ]
        }
    }, function(err) {
        if (err) {
            console.log(err);
            return;
        }
        //console.log("Initialization finished. Ready to start");
        Quagga.start();
    });
    Quagga.onDetected(function(r) {
        var code = r.codeResult.code;
        beep_sound()
        addProductFromCode(code);
    });
    //Workshop JS
    // $('#save_workshop_job').click(function(e) {
    //     if ($('#workshop_job').val() == '0') {
    //         e.preventDefault();
    //         var j_ref = $('#job_reference').val(),
    //             j_desc = $('#job_description').val(),
    //             j_due = $('#job_due_date').val(),
    //             j_dep_req = $('#deposit_required').val(),
    //             j_dep_tak = $('#deposit_taken').val(),
    //             job_id = $('#workshop_job_id').val(),
    //             j_status = $('#job_status').val();
    //         if ($('#dropped_items').is(':checked')) {
    //             var j_drop = 1;
    //         } else {
    //             var j_drop = 0;
    //         }
    //         if (j_desc == '') {
    //             alert('Enter Some Description for the workshop Job');
    //             return;
    //         }
    //         $.ajax({
    //             url: "/pos/save-job",
    //             data: {
    //                 id: job_id,
    //                 reference: j_ref,
    //                 description: j_desc,
    //                 due_date: j_due,
    //                 job_status: j_status,
    //                 dropped_items: j_drop,
    //                 deposit_required: j_dep_req,
    //                 deposit_taken: j_dep_tak,
    //             },
    //             success: function(r) {
    //                 if (r != false || r != '0') {
    //                     $('#workshop_job').val(1);
    //                     $('#workshop_job_id').val(r);
    //                 } else {
    //                     console.log('Job Cannot be saved');
    //                     //console.log(r);
    //                 }
    //                 filter_window('hide');
    //                 var audio = $("#mysoundclip2")[0];
    //                 audio.play();
    //             },
    //             error: function(err) {
    //                 console.log(err)
    //             }
    //         });
    //     }
    // });
    $(document).on('change', 'input.job-services-list, #other_services_price, #other_services', function() {
        var service_list = '',
            old_service;
        $('input.job-services-list').each(function() {
            old_service = '';
            if (this.checked) {
                old_service = $('.services-list').find("#job_service_" + $(this).val());
                service_list += '<li id="job_service_' + $(this).val() + '" class="product-bar">';
                service_list += '<i class="fa fa-times text-danger delete-service-product"></i>';
                service_list += '<span class="input_name">' + $(this).data('title') + '</span>';
                service_list += '<input type="hidden" name="services_name[' + $(this).val() + ']" value="' + $(this).data('title') + '" >';
                service_list += '<span class="text-right">';
                if (old_service.length == 0) {
                    service_list += currency_symbol+'<input style="width:60px;border:0px;background:#eee;" type="float" min="0" name="services_price[' + $(this).val() + ']" class="job_service job_service_' + $(this).val() + '" value="' + $(this).data('price') + '" >';
                } else {
                    service_list += currency_symbol+'<input style="width:60px;border:0px;background:#eee;" type="float" min="0" name="services_price[' + $(this).val() + ']" class="job_service job_service_' + $(this).val() + '" value="' + $(".job_service_" + $(this).val()).val() + '" >';
                }
                service_list += '<input type="hidden" name="services_quantity[' + $(this).val() + ']" value="1" >';
                service_list += '</span>';
                service_list += '</li>';
            }
        });
        var other_services = $('#other_services').val().split('\n');
        var other_services_price = $('#other_services_price').val().split('\n');
        $.each(other_services, function(index, item) {
            if ($.trim(item) != '' && parseFloat(other_services_price[index]) >= 0) {
                service_list += '<li class="product-bar">';
                service_list += '<i class="fa fa-times text-danger delete-service-product"></i>';
                service_list += '<span class="input_name">' + $.trim(item) + '</span>';
                service_list += '<span class="text-right">';
                service_list += currency_symbol+'<input style="width:60px;border:0px;background:#eee;" name="gen_services_price[]" type="float" min="0" class="job_gen_service" value="' + other_services_price[index] + '" >';
                service_list += '<input type="hidden" name="gen_services_quantity[]" value="1" >';
                service_list += '<input type="hidden" name="gen_services_title[]" value="' + $.trim(item) + '" >';
                service_list += '</span>';
                service_list += '</li>';
            }
        });
        $('.other-list ul').html(service_list);
        calculateServiceBill();
    });

    $(document).on('click', 'span.job-services-list', function() {
        var value = $(this).data('value'),
            price = $(this).data('price'),
            title = $(this).data('title');


        var service_list = '<li class="job_service_' + value + ' product-bar">';
        service_list += '<i class="fa fa-times text-danger delete-service-product" data-variation="job_service_' + value + '"></i> ';
        service_list += '<span class="input_name">' + $.trim(title) + '</span>';
        service_list += '<input type="hidden" name="services_name[' + $(this).val() + ']" value="' + $(this).data('title') + '" >';
        service_list += '<span class="text-right">';
        service_list += '<input style="width:40px;border:0px;background:#eee;" type="number" min="1" class="s_' + value + ' services_quantity" name="services_quantity[]" value="1"> x ';
        service_list += currency_symbol+'<input style="width:60px;border:0px;background:#eee;" type="float" min="0" data-id="s_' + value + '" class="job_service job_service_' + value + '" name="services_price[]" value="' + parseFloat(price) + '">';
        service_list += '<input type="hidden" name="services[]" value="' + value + '">';
        service_list += '</span>';
        service_list += '</li>';
        $('.services-list ul').append(service_list);
        calculateServiceBill();
    });

    $(document).on('change', 'input.job-general-list', function() {
        var general_list = '',
            old_gen;
        $('input.job-general-list').each(function() {
            old_gen = '';
            if (this.checked) {
                old_gen = $('.general-list').find("#job_general_" + $(this).val());
                general_list += '<li id="job_general_' + $(this).val() + '" class="product-bar">';
                general_list += '<i class="fa fa-times text-danger delete-service-product"></i> ';
                general_list += '<span class="input_name"><input type="text" name="general_title[' + $(this).val() + ']" value="' + $(this).data('title') + '"></span>';
                general_list += '<span class="text-right">';
                if (old_gen.length == 0) {
                    general_list += '<input style="width:40px;border:0px;background:#eee;" type="number" min="1" name="general_quantity[' + $(this).val() + ']" class="job_general_quan job_general_quan_' + $(this).val() + '" value="1" > x ';
                } else {
                    general_list += '<input style="width:40px;border:0px;background:#eee;" type="number" min="1" name="general_quantity[' + $(this).val() + ']" class="job_general_quan job_general_quan_' + $(this).val() + '" value="' + $(".job_general_quan_" + $(this).val()).val() + '" > x ';
                }
                if (old_gen.length == 0) {
                    general_list += currency_symbol+'<input style="width:60px;border:0px;background:#eee;" type="float" min="0" name="general_price[' + $(this).val() + ']" class="job_general_price job_general_' + $(this).val() + '" data-id="' + $(this).val() + '" value="0" >';
                } else {
                    general_list += '<input style="width:60px;border:0px;background:#eee;" type="float" min="0" name="general_price[' + $(this).val() + ']" class="job_general_price job_general_' + $(this).val() + '" data-id="' + $(this).val() + '" value="' + $(".job_general_" + $(this).val()).val() + '" >';
                }
                general_list += '</span>';
                general_list += '</li>';
            }
        });
        $('.general-list ul').html(general_list);
        calculateServiceBill();
    });

    $(document).on('click', 'span.job-general-list', function() {
        var value = $(this).data('value'),
            price = 0,
            title = $(this).data('title');

        var general_list = '<li class="job_general_' + value + ' product-bar">';
            general_list += '<i class="fa fa-times text-danger delete-service-product" data-variation="job_general_' + value + '"></i> ';
            general_list += '<span class="input_name"><input type="text" name="general_title[]" value="' + $.trim(title) + '"></span>';
            general_list += '<span class="text-right">';
            general_list += '<input style="width:40px;border:0px;background:#eee;" type="number" min="1" class="job_general_quan job_general_quan_' + value + '" name="general_quantity[]" value="1"> x ';
            general_list += currency_symbol+'<input style="width:60px;border:0px;background:#eee;" type="float" min="0" data-id="' + value + '" class="job_general_price job_general_' + value + '" name="general_price[]" value="' + parseFloat(price) + '">';
            general_list += '<input type="hidden" name="general_products[]" value="' + value + '">';
            general_list += '</span>';
            general_list += '</li>';
        $('.general-list ul').append(general_list);
        calculateServiceBill();
    });

    $(document).on('change', '.services_products_price, .job_service, .services_quantity, .job_gen_service, .services_products_quantity, .job_general_price, .job_general_quan', function() {
        calculateServiceBill();
    });
    $(document).on('change', '#services_product_search', function() {
        beep_sound()
        //var code = $(this).data('pos');
        var variation = $(this).val();
        var product_name = $('#services_product_search option[value="' + variation + '"]').data('title');
        var price = $('#services_product_search option[value="' + variation + '"]').data('price');
        var warehouse_id = $('#warehouse_id').val();
        if (!warehouse_id) {
            alert('Please select Warehouse!');
        } else {
            var product = '<li class="service_product_' + variation + ' product-bar">';
            product += '<i class="fa fa-times text-danger delete-service-product" data-variation="service_product_' + variation + '"></i>';
            product += '<span class="input_name">' + $.trim(product_name) + '</span>';
            product += '<input type="hidden" name="services_products_name[]" value="' + product_name + '">';
            product += '<span class="text-right">';
            product += '<input style="width:40px;border:0px;background:#eee;" type="number" min="1" class="s_p_' + variation + ' services_products_quantity" name="services_products_quantity[]" value="1"> x ';
            product += currency_symbol+'<input style="width:60px;border:0px;background:#eee;" type="float" min="0" data-id="s_p_' + variation + '" class="services_products_price" name="services_products_price[]" value="' + parseFloat(price) + '">';
            product += '<input type="hidden" name="services_products[]" value="' + variation + '">';
            product += '</span>';
            product += '</li>';
            $('.products-list ul').append(product);
            calculateServiceBill();
            $('#services_product_search').val('');
            $('.search-box input[aria-label="Search"]').val('');
            $('#services_product_search').selectpicker('refresh');
            $('#barcode-scanner').focus();
        }
    });
    $(document).on('click', '.delete-service-product', function() {
        var v = $(this).parent().remove();
        // var v = $(this).data('variation');
        // $('.' + v).remove();
        calculateServiceBill();
    });

    $(document).on('focusout', '.services_products_price, .job_service, .job_gen_service, .services_products_quantity, .job_general_quan, .job_general_price', function() {
        var price = $(this).val();
        if (isNaN(price) || price == '') {
            $(this).val(0)
        }
    });
    //$(document).on('submit', '#workshop_job_form', function() {
    $('#workshop_job_form').submit(function(e) {
        e.preventDefault();
        //console.log('Form start Submiting');
        var j_desc = $('#job_description').val();
        // if (j_desc == '') {
        //     alert('Enter Some Description for the workshop Job');
        //     return;
        // }
        var form = $('#workshop_job_form')[0];
        var data = new FormData(form);
        data.append('workshop_job_id', $('#workshop_job_id').val());
        data.append('warehouse', $('#warehouse_id').val());
        $.ajax({
            url: "/pos/save-job",
            type: 'POST',
            enctype: 'multipart/form-data',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function(r) {
                console.log(r)
                if (r.status == 'Error') {
                    toastr.error(r.msg);
                    //reset_payment_form();
                    if(r.already_closed){
                        window.location.reload();
                    }
                    return;
                }
                if (r.status == 'Success' && r.order == "Draft") {
                    toastr.info(r.msg);
                    //reset_payment_form();
                    return;
                }
                if (r.status == 'Success' && r.order != "Draft") {

                    toastr.success(r.msg);
                    $('input[name="sale_status"]').val('1');
                    $('input[name="is_sale"]').val('1');
                    addNewService(r, j_desc);
                    calculateTotal();
                    filter_window('hide');
                }

                var audio = $("#mysoundclip2")[0];
                audio.play();
            },
            error: function(err) {
                console.log(err)
            }
        });
    });

    $('#employee_wages_form').submit(function(e) {
        e.preventDefault();
        //console.log('Form start Submiting');
        var form = $('#employee_wages_form')[0];
        var data = new FormData(form);
        data.append('warehouse_id', $('#warehouse_id').val());
        $.ajax({
            url: "/pos/pay-employee-today-wages",
            type: 'POST',
            enctype: 'multipart/form-data',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function(r) {
                console.log(r);
                if (r.status == 'Error') {
                    toastr.error(r.msg);
                    return;
                }
                if (r.status == 'Success') {
                    toastr.success(r.msg);
                    $('.modal').modal('hide');
                }

                var audio = $("#mysoundclip2")[0];
                audio.play();
            },
            error: function(err) {
                console.log(err)
            }
        });
    });

    //Product JS
    $(document).on('keydown', '.search-box input[aria-label="Search"]', function(e) {
        window.clearTimeout(timer);
        var code = $(this).val();
        if (e.which == 13) {
            //console.log(code);
            if (!isNaN(code) && code.length > 6) {
                $('.search-box input[aria-label="Search"]').val('');
                addProductFromCode(code);
                calculateTotal();
            }
        } else {
            timer = setTimeout(function() {
                //console.log(code);
                var warehouse_id = $('#warehouse_id').val();
                var element = $('li.no-results').length;
                if (code.length < 2) {
                    return false;
                }
                if(element > 0){
                    $.ajax({
                        url: '/pos/search-products',
                        data: {
                            warehouse: warehouse_id,
                            term: code
                        },
                        success: function(r) {
                            if (r != '') {
                                $('#product_search').html(r);
                                $('#product_search').selectpicker('refresh');
                                $('#services_product_search').html(r);
                                $('#services_product_search').selectpicker('refresh');
                                //console.log(r)
                            } else {
                                console.log("No Products Found")
                            }
                        },
                        error: function(err) {
                            console.log(err)
                        }
                    });
                }


            }, timeInterval);
        }
    });
    $(document).on('click', '.product-img', function() {
        if (!$(this).hasClass('service-img')) {
            var audio = $("#mysoundclip2")[0];
            audio.play();
            //var code = $(this).data('pos');
            var variation = $(this).data('variation');
            var warehouse_id = $('#warehouse_id').val();
            if (!warehouse_id) {
                alert('Please select Warehouse!');
            } else {
                $.ajax({
                    url: '/pos/get-product',
                    data: { variation: variation, warehouse: warehouse_id },
                    success: function(data) {
                        // console.log(data);
                        if (data == 0 || data.available_stock == 0) {
                            alert('No Product Stock is available in the selected warehouse.');
                        } else {
                            var flag = 1;
                            $(".variation-id").each(function(i) {
                                if ($(this).val() == data.variation_id) {
                                    rowindex = i;
                                    var pre_qty = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .qty').val();
                                    if (pre_qty)
                                        var qty = parseFloat(pre_qty) + 1;
                                    else
                                        var qty = 1;
                                    $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ') .qty').val(qty);
                                    flag = 0;
                                    checkQuantity(String(qty), true);
                                    flag = 0;
                                }
                            });
                            if (flag) {
                                addNewProduct(data);
                                calculateTotal();
                            }
                        }
                    }
                });
            }
        }
    });
    $(document).on('change', '#product_search', function() {
        beep_sound()
        //var code = $(this).data('pos');
        var variation = $(this).val();
        var is_cash_purchase = $('#product_search option[value="'+ variation +'"]').data('is_cash_purchase');
        var is_part_ex = $('#product_search option[value="'+ variation +'"]').data('is_part_ex');
        var warehouse_id = $('#warehouse_id').val();
        if (!warehouse_id) {
            alert('Please select Warehouse!');
        } else {
            if(isNaN(is_cash_purchase) && isNaN(is_part_ex)){
                addProductFromVariation(variation);
            }
            if(!isNaN(is_cash_purchase) && (isNaN(is_part_ex) || is_part_ex == '0')){
                var title = $('#product_search option[value="'+ variation +'"]').text();
                var price = $('#product_search option[value="'+ variation +'"]').data('price');
                addCashPartProduct(title, price, variation, 0);
            }

            if(!isNaN(is_part_ex) && (isNaN(is_cash_purchase) || is_cash_purchase == '0')){
                var title = $('#product_search option[value="'+ variation +'"]').text();
                var price = $('#product_search option[value="'+ variation +'"]').data('price');
                addCashPartProduct(title, price, 0, variation);
            }
            calculateTotal();
            $('#product_search').val('');
            $('.search-box input[aria-label="Search"]').val('');
            $('#product_search').selectpicker('refresh');
            $('#barcode-scanner').focus();
        }
    });
    //Edit product
    $("table.order-list").on("click", ".edit-product", function() {
        rowindex = $(this).closest('tr').index();
        edit();
    });
    //Update product
    $('button[name="update_btn"]').on("click", function() {
        var row = $('table.order-list tbody tr:nth-child(' + (rowindex + 1) + ')');
        var edit_discount = $('input[name="edit_discount"]').val();
        var edit_qty = $('input[name="edit_qty"]').val();
        var edit_unit_price = $('input[name="edit_unit_price"]').val();
        var edit_poduct_sale_note = $('textarea[name="edit_poduct_sale_note"]').val();
        if (parseFloat(edit_discount) > parseFloat(edit_unit_price)) {
            alert('Invalid Discount Input!');
            return;
        }
        var tax_rate = $('select[name="edit_tax_rate"]').val();
        if (isNaN(tax_rate)) {
            tax_rate = 0;
        }
        var tax_name = $('select[name="edit_tax_rate"] option:selected').text();
        var net_unit_price = edit_unit_price - edit_discount;
        var tax = net_unit_price * edit_qty * (parseFloat(tax_rate) / 100);
        var sub_total = (net_unit_price * edit_qty) + tax;
        row.find('.qty').val(edit_qty);
        row.find('.product_sale_note').val(edit_poduct_sale_note);
        row.find('.unit_price').val(parseFloat(edit_unit_price).toFixed(2));
        row.find('.product-price').text(parseFloat(edit_unit_price).toFixed(2));
        row.find('.net_unit_price').val(parseFloat(net_unit_price).toFixed(2));
        row.find('.tax-value').val(parseFloat(tax).toFixed(2));
        row.find('.unit-discount').val(edit_discount);
        row.find('.discount-value').val(edit_discount * edit_qty);
        row.find('.product-discount').text(parseFloat(edit_discount * edit_qty).toFixed(2));
        row.find('.tax-rate').val(tax_rate);
        row.find('.sub-total').text(parseFloat(sub_total).toFixed(2));
        row.find('.subtotal-value').val(parseFloat(sub_total).toFixed(2));
        calculateTotal();
        $('#editModal').modal('hide');
    });
    //Delete product
    $("table.order-list tbody").on("click", ".ibtnDel", function(event) {
        beep_sound()
        rowindex = $(this).closest('tr').index();
        $(this).closest("tr").remove();
        calculateTotal();
    });
    $('.category-img').on('click', function() {
        var category_id = $(this).data('category');
        var brand_id = 0;
        $.ajax({
            url: '/pos/get-archive-product',
            data: { brand: brand_id, category: category_id },
            success: function(data) {
                if (data == '0') {
                    alert('No Product Found for this Category');
                } else {
                    $(".table-container").children().remove();
                    populateProduct(data);
                }
            }
        });
    });
    $('.type-img').on('click', function() {
        var type_id = $(this).data('type');
        $.ajax({
            url: '/pos/get-type-product',
            data: { type: type_id },
            success: function(data) {
                if (data == '0') {
                    alert('No Product Found for this type');
                } else {
                    $(".table-container").children().remove();
                    populateProduct(data);
                }
            }
        });
    });
    $('.brand-img').on('click', function() {
        var brand_id = $(this).data('brand');
        var category_id = 0;
        $.ajax({
            url: '/pos/get-archive-product',
            data: { brand: brand_id, category: category_id },
            success: function(data) {
                if (data == '0') {
                    alert('No Product Found for this Category');
                } else {
                    $(".table-container").children().remove();
                    populateProduct(data);
                }
            }
        });
    });
    //General Products
    $(document).on('click', '.general-img', function() {
        beep_sound()
        var p_id = $(this).data('id');
        var p_name = $(this).data('name');
        var p_type = $(this).data('type');
        var p_condition = $(this).data('condition');
        var negative_sale = $(this).data('withdraw');
        var warehouse_id = $('#warehouse_id').val();
        if (!warehouse_id) {
            alert('Please select Warehouse!');
        } else {
            addNewGeneralProduct(p_id, p_name, p_type, p_condition);
            if (negative_sale == '1') {
                $('input[name="sale_status"]').val('Withdraw');
                $('input[name="is_sale"]').val('0');
            } else {
                $('input[name="sale_status"]').val('1');
                $('input[name="is_sale"]').val('1');
            }
        }
    });
    //Customer JS
    $(document).on('change', '#customer_id', function(e) {
        var c = $('#customer_id').val();
        change_customer(c);
    });
    $(document).on('change', '#service_customer_id', function(e) {
        var c = $('#service_customer_id').val();
        change_customer(c);
    });
    $('#add-instant-customer').click(function(e) {
        e.preventDefault();
        var w = $('#warehouse_id').val();
        var form = $('.add-instant-customer-form')[0];
        var data = new FormData(form);
        data.append('warehouse', w);
        $.ajax({
            url: "/pos/pos-customer/add-instant-customer",
            type: 'POST',
            enctype: 'multipart/form-data',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: async function(r) {
                if (r != true) {
                    toastr.success('Customer Added');
                    localStorage.removeItem(`all_customers_${w}_0_0`);
                    await get_customers(w, r.id);
                    $('#addCustomer').modal('hide');
                    document.instant_customer_form.reset();
                    change_customer(r.id);
                }else{
                    toastr.error('Customer cannot be Added');
                }
            },
            error: function(err) {
                console.log(err);
                toastr.error(err);
            }
        });
    });
    //Filter Windows JS

    $('.close-filter').on('click', function(e) {
        filter_window('hide');
       // $('.category').hide();
        //$('.brand').hide();
        $('.services').hide();
        //$('.types').hide();
        $('.cash-puchases').hide();

        $('.previous-transactions').hide();
    });
    $('#cash-purchase-filter').on('click', function(e) {
        e.stopPropagation();
        var is_cash = $('#is_cash_purchase').val();

        if(is_cash == '0'){
            reset_payment_form();
        }
        filter_window('show');
       // $('.types').show();
        $('.cash-puchases').show();
       // $('.category').hide();
        $('.services').hide();
        $('.previous-transactions').hide();
       // $('.brand').hide();
    });
    $('#service-filter').on('click', function(e) {
        e.stopPropagation();
        beep_sound()
        filter_window('show');
        $('.services').show();
        // $('.category').hide();
        // $('.brand').hide();
        // $('.types').hide();
        $('.cash-puchases').hide();
        $('.previous-transactions').hide();
    });

    $('#previous-transaction-filter').on('click', function(e) {
        e.stopPropagation();
        beep_sound()
        filter_window('show');
        $('.services').hide();
        // $('.category').hide();
        // $('.brand').hide();
        // $('.types').hide();
        $('.cash-puchases').hide();
        $('.previous-transactions').show();
    });

    // $('#category-filter').on('click', function(e) {
    //     e.stopPropagation();
    //     filter_window('show');
    //     $('.category').show();
    //     $('.brand').hide();
    //     $('.services').hide();
    //     $('.types').hide();
    //     $('.cash-puchases').hide();
    // });
    // $('#brand-filter').on('click', function(e) {
    //     e.stopPropagation();
    //     filter_window('show');
    //     $('.brand').show();
    //     $('.category').hide();
    //     $('.services').hide();
    //     $('.types').hide();
    //     $('.cash-puchases').hide();
    // });
    // $('#type-filter').on('click', function(e) {
    //     e.stopPropagation();
    //     filter_window('show');
    //     $('.types').show();
    //     $('.cash-puchases').show();
    //     $('.category').hide();
    //     $('.services').hide();
    //     $('.brand').hide();
    // });


    // $('#featured-filter').on('click', function() {
    //     var audio = $("#mysoundclip2")[0];
    //     audio.play();
    //     var warehouse_id = $('#warehouse_id').val();
    //     $.ajax({
    //         url: '/pos/get-featured-product',
    //         data: { warehouse: warehouse_id },
    //         success: function(data) {
    //             // console.log(data);
    //             if (data == 0) {
    //                 alert('No Featured Products available for this Warehouse.');
    //             } else {
    //                 $(".table-container").children().remove();
    //                 populateProduct(data);
    //             }
    //         }
    //     });
    // });

    //Checkout and Payment
    $(".payment-btn").on("click", function() {
        beep_sound()
        $('input[name="paid_amount"]').val($("#grand-total").text());
        $('.paid_amount').text($("#grand-total").text());
        $('input[name="paying_amount"]').val($("#grand-total").text());
        $('.qc').data('initial', 1);

    });


    $("#gift-card-btn").on("click", function() {
        $('input[name="split_amount"]').val(0);
        $('select[name="paid_by_id_select"]').val(2);
        $('.selectpicker').selectpicker('refresh');
        $('div.qc').hide();
        giftCard();
    });
    $("#credit-card-btn").on("click", function() {
        $('input[name="is_sale"]').val(1);
        $('input[name="split_amount"]').val(0);
        $('select[name="paid_by_id_select"]').val(3);
        $('.selectpicker').selectpicker('refresh');
        $('div.qc').hide();
        creditCard();
    });
    $("#cheque-btn").on("click", function() {
        $('input[name="is_sale"]').val(1);
        $('input[name="split_amount"]').val(0);
        $('select[name="paid_by_id_select"]').val(4);
        $('.selectpicker').selectpicker('refresh');
        $('div.qc').hide();
        cheque();
    });
    $("#cash-btn").on("click", function() {
        $('input[name="is_sale"]').val(1);
        $('input[name="split_amount"]').val(0);
        $('select[name="paid_by_id_select"]').val('Cash');
        $('input[name="paid_by_id"]').val('Cash');
        $('.selectpicker').selectpicker('refresh');
        $('div.qc').show();
        hide();
    });
    $("#split-btn").on("click", function() {
        $('input[name="is_sale"]').val(1);
        $('.part-ex-input').hide();
        $('input[name="split_amount"]').val(1);
        var total_splits = $('.split-table .split-payments');
        $('#total-splits').val(parseInt(total_splits));
        var g_total = $('input[name="grand_total"]').val();
        $('.grand-total').text(g_total);
        $('.selectpicker').selectpicker('refresh');
        hide();
    });

    $("#partex-btn").on("click", function() {
        $('input[name="is_sale"]').val(1);
        $('.part-ex-input').show();
        $('input[name="split_amount"]').val(1);
        var total_splits = $('.split-table .split-payments');
        $('#total-splits').val(parseInt(total_splits) + 1);
        var g_total = $('input[name="grand_total"]').val();
        $('.grand-total').text(g_total);
        $('.selectpicker').selectpicker('refresh');
        hide();
    });
    $("#split-btn").on("click", function() {
        $('.part-ex-input').hide();
        $('.part-ex-input input').val('0');
        $('.selectpicker').selectpicker('refresh');
        hide();
    });
    $(document).on('input', '.split_paying_amount', function(e) {
        console.log('working');
        var paid_amount = $('input[name="paid_amount"]').val();
        var sum = 0;
        $(".split_paying_amount").each(function() {
            sum += parseFloat($(this).val());
        });
        $('input[name="paying_amount"]').val(sum.toFixed(2));
        change(sum, paid_amount);
    });


    $("select.split_by_id").on("change", function(e) {
        var id = $(this).data('id');
        var type = $(this).val();
        $('#split_' + id).val(type);
        //console.log(type)
    });
    $("#no-sale").on("click", function(e) {
        e.preventDefault();
        $('input[name="sale_status"]').val('no-sale');
        $('input[name="is_sale"]').val('0');
        $('.payment-form').submit();
    });
    $(".add-splits").on("click", function(e) {
        e.preventDefault();
        // var split_copy = $('.split-copy').html();
        // console.log(split_copy);
        // var data = '<tr>';
        //     data += split_copy;
        //     data += '</tr>';

        //$('.split-table tbody').append(data);
        //$('.selectpicker').selectpicker();

        var i = parseInt($('#total-splits').val());
        i++;
        var data = '<tr class="split-payments">';
        data += '<td><input type="text" name="split_paying_amount[]" class="form-control split_paying_amount numkey" required step="any"  value="0" min="0"></td>'
        data += '<td>'
        data += '<input type="hidden"  value="Cash" id="split_' + i + '">'
        data += '<select name="split_paid_by[]" class="form-control selectpicker split_by_id" data-id="' + i + '">'
        data += '<option value="Cash">Cash</option>'
        // data += '<option value="Card">Card</option>'

        data += '<option value="Card:Master">Master Card</option>'
        data += '<option value="Card:Visa">Visa Card</option>'
        data += '<option value="Card:Amex">Amex Card</option>'
        data += '<option value="Card:Other">Other Card</option>'

        data += '<option value="Paypal">Paypal</option>'
        data += '<option value="Deposit">Bank</option>'
        data += '</select>'
        data += '</td>'
        data += '<td>'
        data += '<input type="text" class="form-control" name="split_comments[]" >'
        data += '</td>'
        data += '</tr>'
        data += '<script>'
        data += '$("select.split_by_id").on("change", function(e) {var id = $(this).data("id");var type = $(this).val();$("#split_"+id).val(type);console.log(type)});'
        data += '<' + '/script>'
        $('#total-splits').val(i);
        $('.split-table tbody').append(data);
        $('.selectpicker').selectpicker();
    });
    $("#paypal-btn").on("click", function() {
        $('input[name="is_sale"]').val(1);
        $('input[name="split_amount"]').val(0);
        $('select[name="paid_by_id_select"]').val('Paypal');
        $('input[name="paid_by_id"]').val('Paypal');
        $('.selectpicker').selectpicker('refresh');
        $('div.qc').hide();
        hide();
    });
    $("#workshop-btn").on("click", function() {
        $('input[name="is_sale"]').val(1);
        $('input[name="split_amount"]').val(0);
        $('select[name="paid_by_id_select"]').val('Workshop');
        $('input[name="paid_by_id"]').val('Workshop');
        $('.selectpicker').selectpicker('refresh');
        $('div.qc').hide();
        hide();
    });
    $("#card-btn").on("click", function() {
        $('input[name="is_sale"]').val(1);
        $('input[name="split_amount"]').val(0);
        $('select[name="paid_by_id_select"]').val('Card:Master');
        $('input[name="paid_by_id"]').val('Card:Master');
        $('.selectpicker').selectpicker('refresh');
        $('div.qc').hide();
        hide();
    });
    $("#deposit-btn").on("click", function() {
        $('input[name="is_sale"]').val(1);
        $('input[name="split_amount"]').val(0);
        $('select[name="paid_by_id_select"]').val('Deposit');
        $('input[name="paid_by_id"]').val('Deposit');
        $('.selectpicker').selectpicker('refresh');
        $('div.qc').hide();
        hide();
        //deposits();
    });
    $(document).on("change", 'select[name="paid_by_id_select"]' ,function() {
        var id = $(this).val();
        $('input[name="paid_by_id"]').val(id);
        $(".payment-form").off("submit");
        if (id == 2) {
            $('div.qc').hide();
            giftCard();
        } else if (id == 3) {
            $('div.qc').hide();
            creditCard();
        } else if (id == 4) {
            $('div.qc').hide();
            cheque();
        } else {
            hide();
            if (id == 1)
                $('div.qc').show();
            else if (id == 6) {
                $('div.qc').hide();
                deposits();
            }
        }
    });
    $('#add-payment select[name="gift_card_id_select"]').on("change", function() {
        var balance = gift_card_amount[$(this).val()] - gift_card_expense[$(this).val()];
        $('#add-payment input[name="gift_card_id"]').val($(this).val());
        if ($('input[name="paid_amount"]').val() > balance) {
            alert('Amount exceeds card balance! Gift Card balance: ' + balance);
        }
    });
    $('#add-payment input[name="paying_amount"]').on("input", function() {
        change($(this).val(), $('input[name="paid_amount"]').val());
    });
    $('input[name="paid_amount"]').on("input", function() {
        if ($(this).val() > parseFloat($('input[name="paying_amount"]').val())) {
            alert('Paying amount cannot be bigger than recieved amount');
            $(this).val('');
        } else if ($(this).val() > parseFloat($('#grand-total').text())) {
            alert('Paying amount cannot be bigger than grand total');
            $(this).val('');
        }
        change($('input[name="paying_amount"]').val(), $(this).val());
        var id = $('select[name="paid_by_id_select"]').val();
        if (id == 2) {
            var balance = gift_card_amount[$("#gift_card_id_select").val()] - gift_card_expense[$("#gift_card_id_select").val()];
            if ($(this).val() > balance)
                alert('Amount exceeds card balance! Gift Card balance: ' + balance);
        } else if (id == 6) {
            if ($('input[name="paid_amount"]').val() > deposit[$('#customer_id').val()])
                alert('Amount exceeds customer deposit! Customer deposit : ' + deposit[$('#customer_id').val()]);
        }
    });
    $('.transaction-btn-plus').on("click", function() {
        $(this).addClass('d-none');
        $('.transaction-btn-close').removeClass('d-none');
    });
    $('.transaction-btn-close').on("click", function() {
        $(this).addClass('d-none');
        $('.transaction-btn-plus').removeClass('d-none');
    });
    $('.coupon-btn-plus').on("click", function() {
        $(this).addClass('d-none');
        $('.coupon-btn-close').removeClass('d-none');
    });
    $('.coupon-btn-close').on("click", function() {
        $(this).addClass('d-none');
        $('.coupon-btn-plus').removeClass('d-none');
    });
    $(document).on('click', '.qc-btn', function(e) {
        if ($(this).data('amount')) {
            if ($('.qc').data('initial')) {
                $('input[name="paying_amount"]').val($(this).data('amount').toFixed(2));
                $('.qc').data('initial', 0);
            } else {
                $('input[name="paying_amount"]').val((parseFloat($('input[name="paying_amount"]').val()) + $(this).data('amount')).toFixed(2));
            }
        } else
            $('input[name="paying_amount"]').val('0.00');
        change($('input[name="paying_amount"]').val(), $('input[name="paid_amount"]').val());
    });
    $(document).on('submit', '.payment-form', function(e) {
        e.preventDefault();
        window.clearTimeout(timer);
        timer = setTimeout(function() {
            var rownumber = $('table.order-list tbody tr:last').index();
            var sale_status = $('input[name="sale_status"]').val();
            var is_partial;
            if (sale_status != 'no-sale') {
                if (rownumber < 0) {
                    alert("Please insert product to order table!")
                    return;
                }

                if (parseFloat($('input[name="paying_amount"]').val()) < parseFloat($('input[name="paid_amount"]').val())) {
                    is_partial = confirm("Recieved amount is less than Bill. Invoice will be saved as Partial");
                    if(!is_partial){
                        return;
                    }

                }

                //$('input[name="paid_by_id"]').val($('select[name="paid_by_id_select"]').val());
                $('input[name="order_tax_rate"]').val(0);
                //return;
            }

            /*********************
             * Check for Change Amount
             ***********************/
            var form = $('.payment-form')[0];
            var data = new FormData(form);
            var paying = $('input[name="paying_amount"]').val();
            data.set("paying_amount", paying);

            if(is_partial){
                // console.log('Deposit');
                // return;
                $.ajax({
                    url: "/pos/js-deposit-save",
                    type: 'POST',
                    enctype: 'multipart/form-data',
                    data: data,
                    processData: false,
                    contentType: false,
                    cache: false,
                    success: function(r) {
                        console.log(r)
                        if (r.status == 'Error') {
                            toastr.error(r.msg);
                            //reset_payment_form();
                            return;
                        }
                        if (r.status == 'Success' && r.order == "Draft") {
                            toastr.info(r.msg);
                            reset_payment_form();
                            return;
                        }
                        if (r.status == 'Success' && r.order != "Draft") {
                            toastr.success(r.msg);
                            reset_payment_form();
                            var newWindow = window.open("about:blank", "_blank", "width=1000,height=1000");
                            newWindow.blur();
                            window.focus();
                            newWindow.location.href = r.url + '?do_print=1';
                            return;
                        }
                    },
                    error: function(err){
                        console.log(err);
                        return;
                    }
                });
            }else{
                $.ajax({
                    url: "/pos/js-save",
                    type: 'POST',
                    enctype: 'multipart/form-data',
                    data: data,
                    processData: false,
                    contentType: false,
                    cache: false,
                    success: function(r) {
                        console.log(r)
                        if (r.status == 'Error') {
                            toastr.error(r.msg);
                            //reset_payment_form();
                            if(r.already_closed){
                                window.location.reload();
                            }
                            return;
                        }
                        if (r.status == 'Success' && r.order == "Draft") {
                            toastr.info(r.msg);
                            reset_payment_form();
                            return;
                        }
                        if (r.status == 'Success' && r.order != "Draft") {
                            if($("#admin_open").length){
                                toastr.success(r.msg);
                                setTimeout(() => {
                                    window.location.reload();
                                }, 2000);

                                return;
                            }


                            reset_payment_form();
                            var newWindow = window.open("about:blank", "_blank", "width=1000,height=1000");
                            newWindow.blur();
                            window.focus();
                            newWindow.location.href = r.url + '?do_print=1';
                            return;
                        }
                    }
                });
            }
        }, timeInterval);
    });



    $(document).on('keypress', '.cash_purchase_id', function(e) {
        //console.log(e.which);
        if (e.which == 13) {
            e.preventDefault();
            // save_cash_purchase();
            //load_cash_purchase();
        }
    });

    $(document).on('keypress', '#part_ex_id', function(e) {
        //console.log(e.which);
        if (e.which == 13) {
            e.preventDefault();
            load_part_ex();
        }
    });



});
//Functions





$(document).on('click', '#draft-sale', function(e){
    e.preventDefault();
    var today = new Date().toLocaleDateString();
    var draft = {
        customer_id: parseInt($('#customer_id').val()),
        warehouse_id: parseInt($('#warehouse_id').val()),
        workshop_job: parseInt($('input[name="workshop_job"]').val()),
        workshop_job_id: parseInt($('input[name="workshop_job_id"]').val()),
        is_cash_purchase: parseInt($('input[name="is_cash_purchase"]').val()),
        cash_purchase_id: parseInt($('input[name="cash_purchase_id"]').val()),
        is_part_ex: parseInt($('input[name="is_part_ex"]').val()),
        part_ex_id: parseInt($('input[name="part_ex_id"]').val()),
        refund_ref_no: parseInt($('input[name="refund_ref_no"]').val()),
        complete_workshop_job: $('input[name="complete_workshop_job"]').val(),
        cancel_workshop_job: $('input[name="cancel_workshop_job"]').val(),
        sale_status: $('input[name="sale_status"]').val(),
        is_sale: parseInt($('input[name="is_sale"]').val()),
        total_qty: parseInt($('input[name="total_qty"]').val()),
        total_discount: parseFloat($('input[name="total_discount"]').val()),
        total_price: parseFloat($('input[name="total_price"]').val()),
        item: $('input[name="item"]').val(),
        grand_total: parseFloat($('input[name="grand_total"]').val()),
        all_products: $("table.order-list tbody").html()
    }

    var drafts_list = JSON.parse(localStorage.getItem('all_drafts') || JSON.stringify({all_drafts: []}));
    
    // if(all_drafts != '' && all_drafts != null){
    //     var drafts_list = JSON.parse(all_drafts);
    //     if(drafts_list.draft_date != today){
    //         drafts_list.draft_date = today;
    //         drafts_list.all_drafts = [];
    //     }
    // }else{
    //     var drafts_list = {};
    //     drafts_list.draft_date = today;
    //     drafts_list.all_drafts = [];
    // }

    drafts_list.all_drafts.push(draft);
    localStorage.setItem('all_drafts', JSON.stringify(drafts_list));
    reset_payment_form();
});

$(document).on('click', '.load-single-draft', function(e){
    e.preventDefault();
    beep_sound();
    var draft_id = $(this).data('id');
    var all_drafts = localStorage.getItem('all_drafts');
    if(all_drafts == '' || all_drafts == null){
        return false;
    }
    var drafts_list = JSON.parse(all_drafts);
    $('#customer_id').val(drafts_list.all_drafts[draft_id].customer_id);
    $('#warehouse_id').val(drafts_list.all_drafts[draft_id].warehouse_id);
    $('input[name="workshop_job"]').val(drafts_list.all_drafts[draft_id].workshop_job);
    $('input[name="workshop_job_id"]').val(drafts_list.all_drafts[draft_id].workshop_job_id);
    $('input[name="is_cash_purchase"]').val(drafts_list.all_drafts[draft_id].is_cash_purchase);
    $('input[name="cash_purchase_id"]').val(drafts_list.all_drafts[draft_id].cash_purchase_id);
    $('input[name="is_part_ex"]').val(drafts_list.all_drafts[draft_id].is_part_ex);
    $('input[name="part_ex_id"]').val(drafts_list.all_drafts[draft_id].part_ex_id);
    $('input[name="refund_ref_no"]').val(drafts_list.all_drafts[draft_id].refund_ref_no);
    $('input[name="complete_workshop_job"]').val(drafts_list.all_drafts[draft_id].complete_workshop_job);
    $('input[name="cancel_workshop_job"]').val(drafts_list.all_drafts[draft_id].cancel_workshop_job);
    $('input[name="sale_status"]').val(drafts_list.all_drafts[draft_id].sale_status);
    $('input[name="is_sale"]').val(drafts_list.all_drafts[draft_id].is_sale);
    $('input[name="total_qty"]').val(drafts_list.all_drafts[draft_id].total_qty);
    $('input[name="total_discount"]').val(drafts_list.all_drafts[draft_id].total_discount);
    $('input[name="total_price"]').val(drafts_list.all_drafts[draft_id].total_price);
    $('input[name="item"]').val(drafts_list.all_drafts[draft_id].item);
    $('input[name="grand_total"]').val(drafts_list.all_drafts[draft_id].grand_total);
    $("table.order-list tbody").html(drafts_list.all_drafts[draft_id].all_products);

    drafts_list.all_drafts.splice(draft_id, 1);
    localStorage.setItem('all_drafts', JSON.stringify(drafts_list));
    load_all_drafts();
    hide();
    calculateTotal();
});


$(document).on('click', '.delete-single-draft', function(e){
    e.preventDefault();
    var draft_id = $(this).data('id');
    var all_drafts = localStorage.getItem('all_drafts');
    if(all_drafts == '' || all_drafts == null){
        return false;
    }
    var drafts_list = JSON.parse(all_drafts);
    drafts_list.all_drafts.splice(draft_id, 1);
    localStorage.setItem('all_drafts', JSON.stringify(drafts_list));
    load_all_drafts();
});

$(document).on('click', '.load-pending-job', function(e){
    e.preventDefault();
    beep_sound();
    var j_desc = $(this).data('desc');
    var job = {
        job_id: $(this).data('id'),
        amount_taken: $(this).data('amount'),
        job_title: 'Services - Ref # ' + $(this).data('id'),
    }
    addNewService(job, j_desc);
    hide();
    calculateTotal();
});

$(document).on('click', '.delete-pending-job', function(e){
    e.preventDefault();
    var job_id = $(this).data('id');
    $.ajax({
        url: '/admin/workshop/delete-job/'+job_id,
        error: function(err) {
            console.log(err);
        }
    }).done(function(){
        toastr.error('Job Deleted');
        load_all_drafts();
    });

});
