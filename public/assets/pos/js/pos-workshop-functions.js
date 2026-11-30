$('#workshop_job_form').submit(function(e) {
    e.preventDefault();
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
                return;
            }
            if (r.status == 'Success' && r.order == "Draft") {
                toastr.info(r.msg);
                return;
            }
            if (r.status == 'Success' && r.order != "Draft") {

                toastr.success(r.msg);
                $('input[name="sale_status"]').val('1');
                $('input[name="is_sale"]').val('1');
                //addNewService(r, j_desc);
                calculateTotal();
                filter_window('hide');
                load_pending_jobs();
            }

            var audio = $("#mysoundclip2")[0];
            audio.play();
        },
        error: function(err) {
            console.log(err)
        }
    });
});

 
$(document).on('click', '.view-job', function(e){
    e.preventDefault();
    var job = $(this).data('job');
    var newWindow = window.open("about:blank", "_blank", "width=1000,height=1000");
    newWindow.blur();
    window.focus();
    newWindow.location.href = window.location.origin + '/admin/workshop/view-job/'+job;

    //admin/workshop/delete-job/{id}
});
$(document).on('click', '.delete-job', function(e){
    e.preventDefault();
    var can_delete = confirm('Are you sure to delete the job?');
    if(can_delete){
        var job = $(this).data('job');
        $.ajax({
            url: "/admin/workshop/delete-job/"+job,
            success: function(r){
                toastr.warning('Job Deleted');
                load_pending_jobs()
            },
            error: function(err){
                console.error(err)
            }
        });
    }
    
});

$(document).on('click', '.cancel-job', function(e){
    e.preventDefault();
    var can_cancel = confirm('Are you sure to cancel the job?');
    if(can_cancel){
        var job = $(this).data('job');
        $.ajax({
            url: "/admin/workshop/cancel-job/"+job,
            success: function(r){
                if(r.status == 'success'){
                    toastr.success(r.msg)
                }
                if(r.status == 'error'){
                    toastr.error(r.msg)
                }
                load_pending_jobs()
            },
            error: function(err){
                console.error(err)
            }
        });
    }
});

function load_pending_jobs(){
    var warehouse = $('#warehouse_id').val();
    $(".pending-jobs-table").DataTable().destroy();
    $.ajax({
        url: "/api/pos/workshop/pending-jobs?warehouse="+warehouse,
        method: 'POST',
        success: function(r){
            console.warn(r)

            var data="";
            JSON.parse(r).forEach(function(item, index){
                data += '<tr>';
                data += "<th class='align-middle text-center'>"+item.job_id+"</th>"
                data += "<td class='align-middle text-center'>"+ (item.bike_make || '' ) +"</td>"
                data += "<td class='align-middle text-center'>"+ (item.bike_model || '' )+"</td>"
                data += "<td class='align-middle text-center'>"+ (item.bike_colour || '' )+"</td>"
                data += "<td class='align-middle text-center'>"+ (item.description || '' )+"</td>"
                data += "<td class='align-middle text-center'>"+item.total_bill+"</td>"
                data += "<td class='align-middle text-center'>"+item.total_paid+"</td>"
                data += "<td class='align-middle text-center'>"+item.due_date+"</td>"
                data += "<td class='align-middle text-center'>"
                data += '<button class="mr-1 btn btn-sm btn-info view-job" data-job='+item.job_id+' title="View Job"><i class="fa fa-eye"></i></button>'
                data += '<button class="mr-1 btn btn-sm btn-success complete-job" data-job='+item.job_id+' title="Complete Job"><i class="fa fa-check"></i></button>'
                data += '<button class="mr-1 btn btn-sm btn-warning cancel-job" data-job='+item.job_id+' title="Cancel Job"><i class="fa fa-times"></i></button>'
                data += '<button class="mr-1 btn btn-sm btn-danger delete-job" data-job='+item.job_id+' title="Delete Job"><i class="fa fa-trash"></i></button>'
                data += "</td>"
                data += "</tr>"
            });
            $('.pending-jobs-table tbody').html(data);
            $(".pending-jobs-table").DataTable({
                "autoWidth": false
            });
        },
        error: function(err){
            console.error(err)
        }
    });
} 