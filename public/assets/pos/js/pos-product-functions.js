function addProductFromCode(barcode) {
    var warehouse_id = $('#warehouse_id').val();
    if (!warehouse_id) {
        alert('Please select Warehouse!');
    } else {
        $.ajax({
            url: '/pos/get-product-from-barcode',
            data: { barcode: barcode, warehouse: warehouse_id },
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

function addProductFromVariation(variation) {
    var warehouse_id = $('#warehouse_id').val();
    if (!warehouse_id) {
        alert('Please select Warehouse!');
    } else {
        $.ajax({
            url: '/pos/get-product',
            data: { variation: variation, warehouse: warehouse_id },
            success: function(data) {
                console.log(data);
                //if (data == 0 || data.available_stock == 0) {
                if (data == 0) {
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
function addCashPartProduct(title, price, cash_id = 0, part_id = 0) {
    if(cash_id == '0'){
        var id = part_id;
    }
    if(part_id == '0'){
        var id = cash_id;
    }

    if(isNaN(price) || price <= 0){
        price = 1;
    }

    if(id > 0){
        var newRow = $("<tr class='product-'>");
        var cols = '';
        cols += '<td class="col-5 product-title"><button type="button" class="edit-product btn btn-link" data-toggle="modal" data-target="#editModal"><strong>' + title + '</strong></button></td>';
        cols += '<td class="col-1 avail-stock">-</td>';
        //cols += '<td class="col-1 db_number"><input type="hidden" name="db_number[]" >-</td>';
        cols += '<td class="col-1 product-price">'+ price +'</td>';
        cols += '<td class="col-2">-<input type="hidden" name="qty[]" class="form-control qty numkey input-number" value="1" required></td>';
        cols += '<td class="col-1 product-discount">0</td>';
        cols += '<td class="col-1 sub-total">0</td>';
        cols += '<td class="col-1"><button type="button" class="ibtnDel btn btn-danger btn-sm"><i class="dripicons-cross"></i></button></td>';
        cols += '<input type="hidden" class="product-code" name="product_code[]" value=""/>';
        cols += '<input type="hidden" class="variation-id" name="variation_id[]" value=""/>';
        cols += '<input type="hidden" class="service-code" name="service_code[]" value=""/>';
        cols += '<input type="hidden" class="product-id" name="product_id[]" value="0"/>';
        cols += '<input type="hidden" class="service-id" name="service_id[]" value="0"/>';
        cols += '<input type="hidden" class="product-code" name="gen_product_id[]" value="0"/>';
        cols += '<input type="hidden" class="unit_price" name="unit_price[]" value="'+ price +'" />';
        cols += '<input type="hidden" class="net_unit_price" name="net_unit_price[]" value="'+ price +'" />';
        cols += '<input type="hidden" class="unit-discount" name="unit_discount[]" value="0" />';
        cols += '<input type="hidden" class="discount-value" name="discount[]" value="0" />';
        cols += '<input type="hidden" class="tax-rate" name="tax_rate[]" value="0"/>';
        cols += '<input type="hidden" class="tax-rate" name="is_general[]" value="1"/>';
        cols += '<input type="hidden" class="tax-rate" name="is_general_title[]" value="'+ title +'"/>';
        cols += '<input type="hidden" class="tax-value" name="tax[]" />';
        cols += '<input type="hidden" class="subtotal-value" name="subtotal[]" value="'+ price +'" />';
        cols += '<input type="hidden" class="available-stock" name="available[]" value="-1" />';
        cols += '<input type="hidden" class="" name="type[]" value="1" />';
        cols += '<input type="hidden" class="" name="condition[]" value="2" />';
        cols += '<input type="hidden" class="" name="product_workshop_job_id[]" value="0" />';
        cols += '<input type="hidden" class="" name="product_cash_purchase_id[]" value="' + cash_id + '" />';
        cols += '<input type="hidden" class="" name="product_part_ex_id[]" value="' + part_id + '" />';
        if(part_id == '0'){
            cols += '<input type="hidden" class="" name="item_type[]" value="Cash Purchase" />';
        }
        if(cash_id == '0'){
            cols += '<input type="hidden" class="" name="item_type[]" value="Part Ex" />';
        }
        cols += '<input type="hidden" class="" name="item_type_id[]" value="' + id + '" />';
        cols += '<input type="hidden" class="product_sale_note" name="product_sale_note[]" value="'+title+'">';
        newRow.append(cols);
        $("table.order-list tbody").append(newRow);
    }

}


function addNewProduct(data) {
    var newRow = $("<tr class='product-'>");
    var cols = '';
    cols += '<td class="col-5 product-title"><button type="button" class="edit-product btn btn-link" data-toggle="modal" data-target="#editModal"><strong>' + data.variation_name + '</strong></button> [' + data.pos_code + '] </td>';
    cols += '<td class="col-1 avail-stock">' + data.available_stock + '</td>';
    // if (data.product_type == '1') {
    //     cols += '<td class="col-1 db_number"><input type="text" name="db_number[]" class="form-control" placeholder="DB #" ></td>';
    // } else {
    //     cols += '<td class="col-1 db_number"><input type="hidden" name="db_number[]" >-</td>';
    // }
    cols += '<td class="col-1 product-price">' + data.sale_price + '</td>';
    cols += '<td class="col-2"><div class="input-group"><span class="input-group-btn"><button type="button" class="btn btn-default minus"><span class="dripicons-minus"></span></button></span><input type="text" name="qty[]" class="form-control qty numkey input-number" value="1" step="any" required><span class="input-group-btn"><button type="button" class="btn btn-default plus"><span class="dripicons-plus"></span></button></span></div></td>';
    cols += '<td class="col-1 product-discount">' + data.discount + '</td>';
    cols += '<td class="col-1 sub-total">' + data.price + '</td>';
    cols += '<td class="col-1"><button type="button" class="ibtnDel btn btn-danger btn-sm"><i class="dripicons-cross"></i></button></td>';
    cols += '<input type="hidden" class="product-code" name="product_code[]" value="' + data.pos_code + '"/>';
    cols += '<input type="hidden" class="variation-id" name="variation_id[]" value="' + data.variation_id + '"/>';
    cols += '<input type="hidden" class="service-code" name="service_code[]" value=""/>';
    cols += '<input type="hidden" class="product-id" name="product_id[]" value="' + data.p_id + '"/>';
    cols += '<input type="hidden" class="service-id" name="service_id[]" value="0"/>';
    cols += '<input type="hidden" class="service-id" name="gen_product_id[]" value="0"/>';
    cols += '<input type="hidden" class="unit_price" name="unit_price[]" value="' + data.sale_price + '" />';
    cols += '<input type="hidden" class="net_unit_price" name="net_unit_price[]" value="' + data.price + '" />';
    cols += '<input type="hidden" class="unit-discount" name="unit_discount[]" value="' + data.discount + '" />';
    cols += '<input type="hidden" class="discount-value" name="discount[]" value="' + data.discount + '" />';
    cols += '<input type="hidden" class="tax-rate" name="tax_rate[]" value="0"/>';
    cols += '<input type="hidden" class="tax-rate" name="is_general[]" value="0"/>';
    cols += '<input type="hidden" class="tax-rate" name="is_general_title[]" value=""/>';



    cols += '<input type="hidden" class="tax-value" name="tax[]" />';
    cols += '<input type="hidden" class="subtotal-value" name="subtotal[]" value="' + data.price + '" />';
    cols += '<input type="hidden" class="available-stock" name="available[]" value="' + data.available_stock + '" />';
    cols += '<input type="hidden" class="" name="type[]" value="' + data.product_type + '" />';
    cols += '<input type="hidden" class="" name="condition[]" value="' + data.product_condition + '" />';
    cols += '<input type="hidden" class="" name="product_workshop_job_id[]" value="" />';
    cols += '<input type="hidden" class="" name="product_cash_purchase_id[]" value="" />';
    cols += '<input type="hidden" class="" name="product_part_ex_id[]" value="" />';
    cols += '<input type="hidden" class="product_sale_note" name="product_sale_note[]" value="' + data.variation_name + '">';
    if(data.product_type == '1'){
        cols += '<input type="hidden" class="" name="item_type[]" value="Bike" />';
        cols += '<input type="hidden" class="" name="item_type_id[]" value="' + data.p_id  + '" />';
    }else{
        cols += '<input type="hidden" class="" name="item_type[]" value="Product" />';
        cols += '<input type="hidden" class="" name="item_type_id[]" value="' + data.variation_id  + '" />';
    }
    
    newRow.append(cols);
    $("table.order-list tbody").append(newRow);
}

function addNewGeneralProduct(id, name, type='', condition='') {
    var newRow = $("<tr class='product-'>");
    var cols = '';
    cols += '<td class="col-5 product-title"><button type="button" class="edit-product btn btn-link" data-toggle="modal" data-target="#editModal"><strong>' + name + '</strong></button></td>';
    cols += '<td class="col-1 avail-stock">-</td>';
    // if (type == '1') {
    //     cols += '<td class="col-1 db_number"><input type="text" name="db_number[]" class="form-control" placeholder="DB #" ></td>';
    // } else {
    //     cols += '<td class="col-1 db_number"><input type="hidden" name="db_number[]" >-</td>';
    // }
    cols += '<td class="col-1 product-price">0</td>';
    cols += '<td class="col-2">-<input type="hidden" name="qty[]" class="form-control qty numkey input-number" value="1" required></td>';
    cols += '<td class="col-1 product-discount">0</td>';
    cols += '<td class="col-1 sub-total">0</td>';
    cols += '<td class="col-1"><button type="button" class="ibtnDel btn btn-danger btn-sm"><i class="dripicons-cross"></i></button></td>';
    cols += '<input type="hidden" class="product-code" name="product_code[]" value=""/>';
    cols += '<input type="hidden" class="variation-id" name="variation_id[]" value=""/>';
    cols += '<input type="hidden" class="service-code" name="service_code[]" value=""/>';
    cols += '<input type="hidden" class="product-id" name="product_id[]" value="0"/>';
    cols += '<input type="hidden" class="service-id" name="service_id[]" value="0"/>';
    cols += '<input type="hidden" class="product-code" name="gen_product_id[]" value="' + id + '"/>';
    cols += '<input type="hidden" class="unit_price" name="unit_price[]" value="0" />';
    cols += '<input type="hidden" class="net_unit_price" name="net_unit_price[]" value="0" />';
    cols += '<input type="hidden" class="unit-discount" name="unit_discount[]" value="0" />';
    cols += '<input type="hidden" class="discount-value" name="discount[]" value="0" />';
    cols += '<input type="hidden" class="tax-rate" name="tax_rate[]" value="0"/>';
    cols += '<input type="hidden" class="tax-rate" name="is_general[]" value="0"/>';
    cols += '<input type="hidden" class="tax-rate" name="is_general_title[]" value=""/>';



    cols += '<input type="hidden" class="tax-value" name="tax[]" />';
    cols += '<input type="hidden" class="subtotal-value" name="subtotal[]" value="0" />';
    cols += '<input type="hidden" class="available-stock" name="available[]" value="-1" />';
    cols += '<input type="hidden" class="" name="type[]" value="' + type + '" />';
    cols += '<input type="hidden" class="" name="condition[]" value="' + condition + '" />';
    cols += '<input type="hidden" class="" name="product_workshop_job_id[]" value="" />';
    cols += '<input type="hidden" class="" name="product_cash_purchase_id[]" value="" />';
    cols += '<input type="hidden" class="" name="product_part_ex_id[]" value="" />';

    cols += '<input type="hidden" class="product_sale_note" name="product_sale_note[]" value="'+name+'">';
    cols += '<input type="hidden" class="" name="item_type[]" value="General Product" />';
    cols += '<input type="hidden" class="" name="item_type_id[]" value="' + id  + '" />';
    newRow.append(cols);
    $("table.order-list tbody").append(newRow);
}

function addNewService(data, sale_note='') {
    if (data.job_id > 0) {
        var old_job_id = $('#workshop_job_id').val();
        if (old_job_id != data.job_id) {
            $('#workshop_job').val(1);
            $('#workshop_job_id').val(data.job_id);
            var newRow = $("<tr class='service-" + data.job_id + "'>");
            var cols = '';
            cols += '<td class="col-5 product-title"><button type="button" class="edit-product btn btn-link"><strong class="general-title-' + data.job_id + '">' + data.job_title + '</strong></button></td>';
            cols += '<td class="col-1 avail-stock">-</td>';
            //cols += '<td class="col-1 db_number"><input type="hidden" name="db_number[]">-</td>';
            cols += '<td class="col-1 product-price">-</td>';
            cols += '<td class="col-2"><input type="hidden" name="qty[]" class="form-control qty numkey input-number" value="1" step="any" required>-</td>';
            cols += '<td class="col-1 product-discount">0</td>';
            cols += '<td class="col-1 sub-total">' + data.amount_taken + '</td>';
            //cols += '<td class="col-1"><button type="button" class="ibtnDel btn btn-danger btn-sm"><i class="dripicons-cross"></i></button></td>';
            cols += '<td class="col-1"></td>';
            cols += '<input type="hidden" class="service-code" name="service_code[]" value="0"/>';
            cols += '<input type="hidden" class="product-code" name="product_code[]" value="0"/>';
            cols += '<input type="hidden" class="product-id" name="product_id[]" value="0"/>';
            cols += '<input type="hidden" class="product-id" name="gen_product_id[]" value="0"/>';
            cols += '<input type="hidden" class="product-id" name="variation_id[]" value="0"/>';
            cols += '<input type="hidden" class="service-id" name="service_id[]" value="0"/>';
            cols += '<input type="hidden" class="unit_price" name="unit_price[]" value="' + data.amount_taken + '" />';
            cols += '<input type="hidden" class="net_unit_price" name="net_unit_price[]" value="' + data.amount_taken + '" />';
            cols += '<input type="hidden" class="unit-discount" name="unit_discount[]" value="0" />';
            cols += '<input type="hidden" class="discount-value" name="discount[]" value="0" />';
            cols += '<input type="hidden" class="tax-rate" name="tax_rate[]" value="0"/>';
            cols += '<input type="hidden" class="is_general" name="is_general[]" value="1"/>';
            cols += '<input type="hidden" class="general-title-' + data.job_id + '" name="is_general_title[]" value="' + data.job_title + '"/>';



            cols += '<input type="hidden" class="tax-value" name="tax[]" />';
            cols += '<input type="hidden" class="subtotal-value" name="subtotal[]" value="' + data.amount_taken + '" />';
            cols += '<input type="hidden" class="available-stock" name="available[]" value="" />';
            cols += '<input type="hidden" class="" name="type[]" value="" />';
            cols += '<input type="hidden" class="" name="condition[]" value="" />';
            cols += '<input type="hidden" class="" name="product_workshop_job_id[]" value="'+data.job_id+'" />';
            cols += '<input type="hidden" class="" name="product_cash_purchase_id[]" value="" />';
            cols += '<input type="hidden" class="" name="product_part_ex_id[]" value="" />';
            cols += '<input type="hidden" class="product_sale_note" name="product_sale_note[]" value="'+data.job_title+'">';
            
            cols += '<input type="hidden" class="" name="item_type[]" value="Workshop" />';
            cols += '<input type="hidden" class="" name="item_type_id[]" value="' + data.job_id  + '" />';
            newRow.append(cols);
            $("table.order-list tbody").append(newRow);
        } else {
            console.log('Job Updated');
            $('.general-title-' + data.job_id).val(data.job_title);
            $('.general-title-' + data.job_id).text(data.job_title);
            $('tr.service-' + data.job_id).find('.unit_price').val(data.amount_taken);
            $('tr.service-' + data.job_id).find('.net_unit_price').val(data.amount_taken);
            $('tr.service-' + data.job_id).find('.subtotal-value').val(data.amount_taken);
            $('tr.service-' + data.job_id).find('.sub-total').text(data.amount_taken);

        }
    }
}

function addPettyCash(desc, amount, sale_note='') {
    if(sale_note == ''){
        sale_note = desc;
    }
    $('input[name="is_sale"]').val('0');
    amount = Math.abs(amount);
    var newRow = $("<tr class='product- petty-cash'>");
    var cols = '';
    cols += '<td class="col-5 product-title"><button type="button" class="edit-product btn btn-link"><strong class="general-title">' + desc + '</strong></button></td>';
    cols += '<td class="col-1 avail-stock">-</td>';
    //cols += '<td class="col-1 db_number"><input type="hidden" name="db_number[]">-</td>';
    cols += '<td class="col-1 product-price">-</td>';
    cols += '<td class="col-2"><input type="hidden" name="qty[]" class="form-control qty numkey input-number" value="1" step="any" required>-</td>';
    cols += '<td class="col-1 product-discount">-</td>';
    cols += '<td class="col-1 sub-total">' + amount + '</td>';
    //cols += '<td class="col-1"><button type="button" class="ibtnDel btn btn-danger btn-sm"><i class="dripicons-cross"></i></button></td>';
    cols += '<td class="col-1"></td>';
    cols += '<input type="hidden" class="service-code" name="service_code[]" value="0"/>';
    cols += '<input type="hidden" class="product-code" name="product_code[]" value="0"/>';
    cols += '<input type="hidden" class="product-id" name="product_id[]" value="0"/>';
    cols += '<input type="hidden" class="product-id" name="gen_product_id[]" value="0"/>';
    cols += '<input type="hidden" class="product-id" name="variation_id[]" value="0"/>';
    cols += '<input type="hidden" class="service-id" name="service_id[]" value="0"/>';
    cols += '<input type="hidden" class="unit_price" name="unit_price[]" value="' + amount + '" />';
    cols += '<input type="hidden" class="net_unit_price" name="net_unit_price[]" value="' + amount + '" />';
    cols += '<input type="hidden" class="unit-discount" name="unit_discount[]" value="0" />';
    cols += '<input type="hidden" class="discount-value" name="discount[]" value="0" />';
    cols += '<input type="hidden" class="tax-rate" name="tax_rate[]" value="0"/>';
    cols += '<input type="hidden" class="is_general" name="is_general[]" value="1"/>';
    cols += '<input type="hidden" class="general-title" name="is_general_title[]" value="' + desc + '"/>';



    cols += '<input type="hidden" class="tax-value" name="tax[]" />';
    cols += '<input type="hidden" class="subtotal-value" name="subtotal[]" value="' + amount + '" />';
    cols += '<input type="hidden" class="available-stock" name="available[]" value="-1" />';
    cols += '<input type="hidden" class="" name="type[]" value="" />';
    cols += '<input type="hidden" class="" name="condition[]" value="" />';
    cols += '<input type="hidden" class="" name="product_workshop_job_id[]" value="" />';
    cols += '<input type="hidden" class="" name="product_cash_purchase_id[]" value="" />';
    cols += '<input type="hidden" class="" name="product_part_ex_id[]" value="" />';
    cols += '<input type="hidden" class="product_sale_note" name="product_sale_note[]" value="'+sale_note+'">';
    cols += '<input type="hidden" class="" name="item_type[]" value="Withdraw" />';
    cols += '<input type="hidden" class="" name="item_type_id[]" value="" />';
    newRow.append(cols);
    $("table.order-list tbody").append(newRow);
}