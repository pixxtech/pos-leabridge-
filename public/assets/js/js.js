$('.print-page').click(function(){
    window.print();
});
function readFile(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var htmlPreview =
                '<img width="200" src="' + e.target.result + '" />' +
                '<p>' + input.files[0].name + '</p>';
            var wrapperZone = $(input).parent();
            var previewZone = $(input).parent().parent().find('.preview-zone');
            var boxZone = $(input).parent().parent().find('.preview-zone').find('.box').find('.box-body');
            wrapperZone.removeClass('dragover');
            previewZone.removeClass('hidden');
            boxZone.empty();
            boxZone.append(htmlPreview);
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function reset(e) {
    e.wrap('<form>').closest('form').get(0).reset();
    e.unwrap();
}
$(".dropzone").change(function() {
    readFile(this);
});
$('.dropzone-wrapper').on('dragover', function(e) {
    e.preventDefault();
    e.stopPropagation();
    $(this).addClass('dragover');
});
$('.dropzone-wrapper').on('dragleave', function(e) {
    e.preventDefault();
    e.stopPropagation();
    $(this).removeClass('dragover');
});
$('.remove-preview').on('click', function() {
    var boxZone = $(this).parents('.preview-zone').find('.box-body');
    var previewZone = $(this).parents('.preview-zone');
    var dropzone = $(this).parents('.form-group').find('.dropzone');
    boxZone.empty();
    previewZone.addClass('hidden');
    reset(dropzone);
});

$(document).on('change', '.calculate', function() {
    calculate_all_stock();
});
$(document).on('.keyup', '.calculate', function() {
    calculate_all_stock();
});

$(document).on('change', '.variation', function() {
    //e.preventDefault();
    var p_id = $(this).attr('product');
    var new_var_id = $(this).val();
    var old_var_id = $(this).attr('var');
    // console.log(old_var_id);
    // console.log('working');
    // return;
    /* Remove Old Available Variation */
    if (confirm('Changing a Variation will delete the already available product.')) {
        $('#product_' + p_id + "_" + new_var_id).remove();
    } else {
        return;
    }
    /* Remove Old Available Variation */
    /* Cahnge Old Variation data */
    var old_all_vars = $('#product_' + p_id + '_' + old_var_id).attr('variation');
    var old_all_vars_arr = old_all_vars.split(",");
    var new_all_vars_arr = jQuery.grep(old_all_vars_arr, function(value) {
        return value != old_var_id;
    });
    new_all_vars_arr.push(new_var_id);
    var new_all_vars = new_all_vars_arr.toString();


    $(this).attr('var', new_var_id);
    $.ajax({
        url: '/get-product-variation',
        data: { variation_id: new_var_id },
        success: function(r) {
            $('#cost_' + p_id + '_' + new_var_id).val(r.cost_price);
            console.log(r.cost_price);
        },
        error: function(err) {
            console.log(err);
        }
    })
    $('#quantity_' + p_id + '_' + old_var_id).attr('id', 'quantity_' + p_id + '_' + new_var_id);
    $('#cost_' + p_id + '_' + old_var_id).attr('id', 'cost_' + p_id + '_' + new_var_id);
    $('#discount_' + p_id + '_' + old_var_id).attr('id', 'discount_' + p_id + '_' + new_var_id);
    $('#tax_' + p_id + '_' + old_var_id).attr('id', 'tax_' + p_id + '_' + new_var_id);
    $('.sub_total_' + p_id + '_' + old_var_id).attr('class', 'sub_total_' + p_id + '_' + new_var_id);
    $('#product_' + p_id + '_' + old_var_id + ' .delete').attr('variation', new_var_id);
    $('#product_' + p_id + '_' + old_var_id).attr('variation', new_all_vars);
    $('#product_' + p_id + '_' + old_var_id).attr('var', new_var_id);
    $('#product_' + p_id + '_' + old_var_id).attr('id', 'product_' + p_id + '_' + new_var_id);

    calculate_all_stock()
});
function calculate_all_stock() {
    var quan = 0;
    var cost = 0;
    var discount = 0;
    var tax = 0;
    var sub_total = 0;
    var total_cost = 0;

    $('.product').each(function() {
        var quan_s = 0;
        var cost_s = 0;
        var discount_s = 0;
        var tax_s = 0;
        var sub_total_s = 0;
        var id_s = 0;
        var var_id = 0;
        id_s = $(this).attr('product');
        var_id = $(this).attr('variation');
        quan_s = parseInt($("#quantity_" + id_s + "_" + var_id).val());
        cost_s = parseFloat($("#cost_" + id_s + "_" + var_id).val());
        discount_s = parseFloat($("#discount_" + id_s + "_" + var_id).val());
        old_tax = parseFloat($("#tax_" + id_s + "_" + var_id).val());
        if (old_tax != 0) {
            tax_s = cost_s * quan_s * 0.2;
        }
        quan += quan_s;
        cost += cost_s;
        discount += discount_s;
        total_cost += (cost_s * quan_s);
        tax += tax_s;
        sub_total_s = (quan_s * cost_s) + tax_s - discount_s;
        sub_total += sub_total_s;
        $("#sub_total_" + id_s + "_" + var_id).html(parseFloat(sub_total_s).toFixed(3));
        $(".sub_total_" + id_s + "_" + var_id).val(parseFloat(sub_total_s).toFixed(3));
        $("#tax_" + id_s + "_" + var_id).val(parseFloat(tax_s).toFixed(3));
        $("#product_total_price_" + id_s + "_" + var_id).html(parseFloat((quan_s * cost_s)).toFixed(3));
        $("#product_total_discount_" + id_s + "_" + var_id).html(parseFloat(discount_s).toFixed(3));
    });
    $("#total-qty").html(parseInt(quan));
    $("#total-discount").html(parseFloat(discount).toFixed(3));
    $("#total-tax").html(parseFloat(tax).toFixed(3));
    $("#total").html(parseFloat(sub_total).toFixed(3));
    $("#total-cost").html(parseFloat(total_cost).toFixed(3));
    $(".total-qty").val(parseInt(quan));
    $(".total-discount").val(parseFloat(discount).toFixed(3));
    $(".total-tax").val(parseFloat(tax).toFixed(3));
    $(".total").val(parseFloat(sub_total).toFixed(3));
    $(".sub_total").val(parseFloat(total_cost).toFixed(3));
}
$(document).ready(function() {
    var summer_not_area = $('body').find(".summernote-area");
    if (summer_not_area.length != 0) {
        $(".summernote-area").summernote({
            placeholder: 'Page Description',
            tabsize: 2,
            height: 500,
            // placeholder: 'Write here ...',
            // focus: false,
            // airMode: false,
            // fontNames: ['Roboto', 'Calibri', 'Times New Roman', 'Arial'],
            // fontNamesIgnoreCheck: ['Roboto', 'Calibri'],
            // dialogsInBody: true,
            // dialogsFade: true,
            // disableDragAndDrop: false,
            // toolbar: [
            //     // [groupName, [list of button]]
            //     ['para', ['style', 'ul', 'ol', 'paragraph']],
            //     ['fontsize', ['fontsize']],
            //     ['style', ['bold', 'italic', 'underline', 'clear']],
            //     ['font', ['strikethrough', 'superscript', 'subscript']],
            //     ['height', ['height']],
            //     ['misc', ['undo', 'redo', 'print', 'help', 'fullscreen']]
            // ],
            // popover: {
            //     air: [
            //     ['color', ['color']],
            //     ['font', ['bold', 'underline', 'clear']]
            //     ]
            // } 
        });
    }
    $('.note-btn.dropdown-toggle').click(function() {
        var data = $(this).attr('aria-label');
        //data = data.toLowerCase();
        if (data == 'Font Family') {
            data = 'fontname';
        }
        if (data == 'Paragraph') {
            data = 'para';
        }
        console.log(data.toLowerCase().replace(' ', ''));
        $('.note-' + data.toLowerCase().replace(' ', '') + ' .dropdown-menu').toggleClass('open');
        if (data == 'More Color') {
            $('.note-color .dropdown-menu').toggleClass('open');
        }
    })
    $('.dropdown-menu').click(function() {
        $(this).removeClass('open');
    })
    $('.summernote-area').click(function() {
        $('.dropdown-menu').removeClass('open');
    })
    // on first focus (bubbles up to document), open the menu
    $(document).on('focus', '.select2-selection.select2-selection--single', function(e) {
        $(this).closest(".select2-container").siblings('select:enabled').select2('open');
    });
    // steal focus during close - only capture once and stop propogation
    $('select.select2').on('select2:closing', function(e) {
        $(e.target).data("select2").$selection.one('focus focusin', function(e) {
            e.stopPropagation();
        });
    });

});
$("#add_gallery").click(function(e) {
    e.preventDefault();
    //console.log(e);
    var data = '<div class="gallery-image col-sm-4 col-md-2 mb-2">';
    data += '<div class="preview-zone hidden">';
    data += '<div class="box box-solid">';
    data += '<div class="box-body"></div>';
    data += '</div>';
    data += '</div>';
    data += '<div class="dropzone-wrapper">';
    data += '<div class="dropzone-desc">';
    data += '<i class="glyphicon glyphicon-download-alt"></i>';
    data += '<p>Gallery Image</p>';
    data += '</div>';
    data += '<input type="file" name="gallery_image[]" class="dropzone">';
    data += '</div>';
    data += '</div>';
    data += '<script src="/assets/js/js.js">';
    $(".gallery-add-area .row").append(data);
});
$("#product_name").focusout(function() {
    var title = $("#product_name").val();
    $.ajax({
        url: '/admin/product/createSlug',
        data: { title: title },
        success: function(result) {
            console.log(result);
            if (result != false) {
                $("#product_slug").html("Slug: " + result);
                $("#slug").val(result);
                $("#product_slug").removeClass('hidden');
            }
        }
    });
});
$("#product_name").keyup(function() {
    $("#meta_title").val($("#product_name").val());
    $("#variation_name").val($("#product_name").val());
});
$('#cost_price').keyup(function() {
    $('.cost_price').val($('#cost_price').val());
});
$('#sale_price').keyup(function() {
    $('.sale_price').val($('#sale_price').val());
});
$('#prefered_code').keyup(function() {
    setTimeout(function() {
        $.ajax({
            url: "/admin/product/check-prefered-code",
            data: { code: $('#prefered_code').val() },
            success: function(r) {
                if (r == 'false') {
                    $('#prefered_code').addClass('border border-danger');
                    $('#prefered_code').removeClass('border border-success');
                    $('.prefered-code-err').removeClass('text-sucess');
                    $('.prefered-code-err').addClass('text-danger');
                    $('.prefered-code-err').text('This Code is already in use!');
                } else {
                    $('#prefered_code').removeClass('border border-danger');
                    $('#prefered_code').addClass('border border-success');
                    $('.prefered-code-err').removeClass('text-danger');
                    $('.prefered-code-err').addClass('text-success');
                    $('.prefered-code-err').text('This Code elligible for use!');
                }
            },
            error: function(err) {
                console.log(err)
            }
        });
    }, 800);
});
function daysheetCalculate() {
    var g_total = 0;
    var cashInHand = $('#cash-in-hand').val();
    var openingCash = parseFloat($('#opening-amount').val());
    $('.cash-notes').each(function(){
        var total = 0;
        // if(parseFloat($(this).val()) < 0){
        //     $(this).val(0);
        // }
        total = parseFloat($(this).val()) * parseFloat($(this).data('amount'));
        g_total += total;
        $('.note-'+$(this).data('amount')).text(total);
    });
    var today_cash = g_total - openingCash;
    var difference = (cashInHand - (g_total - openingCash));
    var envelope = parseFloat($('#cash_in_envelope').val());
    var remaining = g_total - envelope;
    $('.cash-total').text(g_total.toFixed(2));
    $('#cash-total').val(g_total);
    
    $('.today-cash').text(today_cash.toFixed(2));
    $('#today-cash').val(today_cash);
    $('.adjustment_amount').text(difference.toFixed(2));
    $('#adjustment_amount').val(difference);
    if(parseFloat(difference) > 0){
        $('.adjustment_amount_text').text(Math.abs(difference.toFixed(2))+' is less in the till');
    }
    if(parseFloat(difference) < 0){
        $('.adjustment_amount_text').text('There are '+Math.abs(difference.toFixed(2))+' extra in the till');
    }
    if(parseFloat(difference) == 0){
        $('.adjustment_amount_text').text('Till is balanced');
    }
    
    $('.cash_in_envelope').text(envelope);
    $('.closing_amount').text(remaining.toFixed(2));
    $('#closing_amount').val(remaining);
    
}
function display_response(status = 'error', msg='Technical error'){
    if (status == 'success') {
        toastr.success(msg);
    }
    if (status == 'warning') {
        toastr.warning(msg);
    }
    if (status == 'error') {
        toastr.error(msg);
    }
    if (status == 'info') {
        toastr.info(msg);
    }
}
function display_laravel_errors(err){
    $.each(err.responseJSON.errors, function(key,value) {
        toastr.error(value);
    });
}
// $(document).on('click', '.bootstrap-select .dropdown-toggle', function(e) {
//     console.log('working');
//     var parent = $(this).parents('.bootstrap-select');
//     bootstrapSelectToggle(parent);
// });

// $(document).on('click', '.bootstrap-select .dropdown-item', function(e) {
//     var parent = $(this).parents('.bootstrap-select');
//         parent.find('.dropdown-item').removeClass('active');
//         $(this).addClass('active');
//         bootstrapSelectToggle(parent);
// });
// function bootstrapSelectToggle(parent){
//     var expanded = parent.find('.dropdown-toggle').attr('aria-expanded');
//     //var parent = $(this).parents('.bootstrap-select');
//     var new_expand;
//     if(expanded == 'true'){
//         new_expand =  'false';
//         parent.removeClass('show');
//         parent.find('.dropdown-menu.open').removeClass('show');
//     }else{
//         new_expand =  'true';
//         parent.addClass('show');
//         parent.find('.dropdown-menu.open').addClass('show');
//     }
//     parent.find('.dropdown-toggle').attr('aria-expanded', new_expand);
//     parent.find('.dropdown-menu.inner').attr('aria-expanded', new_expand);
// }