@extends('admin.app')
@section('title', 'Send Email')

@section('navbar')
 @include('components.admin-nav')
@endsection


@section('content')
<div class="main-content">

        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                            <h4 class="mb-0">Send Email</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Customer Center</a></li>
                                    <li class="breadcrumb-item active">Send Email</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-xl-12">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                @foreach ( $errors->all() as $i )
                                    <li> {{$i}}</li>
                                @endforeach
                            </div>
                        @endif
                        @if(session()->has('error'))
                            <div class="alert alert-danger">
                                {{session('error')}}
                            </div>
                        @endif
                        @if(session()->has('success'))
                            <div class="alert alert-success">
                                {{session('success')}}
                            </div>
                        @endif
                        <form class="needs-validation" novalidate action="{{route('customer.send.email')}}" method="post" enctype="multipart/form-data">
                            @csrf
                                <div class="card">
                                    <div class="p-4">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <h5 class="font-size-16 mb-1">Email Composer</h5>
                                            </div>

                                        </div>
                                    </div>


                                    <div class="p-4 border-top">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="subject">Subject</label>
                                                        <input id="subject" name="subject" value="{{old('subject')}}" type="text" class="form-control" required>

                                                    </div>
                                                </div>
                                                <div class="col-sm-5 col-md-4">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="warehouse">Warehouse <small class="text-danger">(Select all for customers of all warehouses)</small></label>
                                                        <select class="form-control select2" name="warehouse" id="warehouse">
                                                            <option value="0">All</option>
                                                            @foreach ($warehouses as $warehouse)
                                                                <option value="{{$warehouse['id']}}">{{$warehouse['warehouse_name']}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-sm-7 col-md-8">
                                                    <strong>Send to</strong>
                                                    <div class="mb-3">
                                                        <input id="send_to_all" name="send_to" type="radio" value="all">
                                                        <label class="form-label" for="send_to_all">All</label>&ensp;
                                                        <input id="send_to_subscribers" name="send_to" type="radio" value="subscribers" checked>
                                                        <label class="form-label" for="send_to_subscribers">Subscribers</label>&ensp;
                                                        <input id="send_to_individual" name="send_to" type="radio" value="individual">
                                                        <label class="form-label" for="send_to_individual">Individual</label>&ensp;
                                                    </div>
                                                </div>
                                                <div class="col-12 emails_list" style="display:none;">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="emails_list">Email List <small class="text-danger">(Write emails separated by comma for individuals)</small></label>
                                                        <textarea class="form-control" id="emails_list" name="emails_list" required disabled>{{old('emails_list')}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-12 mb-2">
                                                    <strong>Load Template <small class="text-danger">(Some templates are only for warehouses)</small></strong>
                                                </div>
                                                <div class="col-12 mb-3">
                                                    <span class="btn btn-block btn-primary mr-1 load-template for-warehouse disabled" data-template="holiday">Holiday</span>
                                                    <span class="btn btn-block btn-primary mr-1 load-template for-warehouse disabled" data-template="holiday2">Holiday 2</span>
                                                    <span class="btn btn-block btn-primary mr-1 load-template" data-template="automotive">Automotive</span>
                                                    <span class="btn btn-block btn-primary mr-1 load-template" data-template="automotive2">Automotive</span>
                                                </div>
                                                <div class="col-12">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="message">Message</label>
                                                        <textarea class="form-control tinymce" id="message" name="message" required>{{old('message')}}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                    </div>

                                </div>

                                <div class="row mb-4">
                                    <div class="col text-end">
                                        <button class="btn btn-success form-control"> Send Email </button>
                                    </div>
                                    <!-- end col -->
                                </div>

                        </form>
                        <!-- end card -->
                    </div> <!-- end col -->


                </div>


                <div class="row">
                    <div class="col-lg-12">

                    </div>
                </div>
                <!-- end row -->



            </div> <!-- container-fluid -->
        </div>

    </div>
@endsection



@section('extra-scripts')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script src="https://cdn.tiny.cloud/1/blswgpvsuslina0y26twmpc97nr09ase42k9pghesv10s3g0/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>

<script>
    $(document).ready(function(){

        tinymce.init({
            selector:'.tinymce',
            height : "900",
            plugins: 'print preview importcss tinydrive searchreplace autolink autosave save directionality visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
            tinydrive_google_drive_key: '',
            tinydrive_google_drive_client_id: '',
            menubar: 'file edit view insert format tools table tc help',
            toolbar: 'undo redo | bold italic underline strikethrough | image media  link codesample | ltr rtl | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor | pagebreak charmap |  preview print ',

        });

        $('input[name="send_to"]').change(function(){
            if($(this).val() == 'individual'){
                $('.emails_list').show();
                $('.emails_list textarea').prop( "disabled", false );
            }else{
                $('.emails_list').hide();
                $('.emails_list textarea').prop( "disabled", true );
            }
        });

        $('.load-template').click(function(){
            var template = $(this).data('template');
            var warehouse = parseInt($('#warehouse').val());

            if(template == ""){
                toastr.error('Template is not valid');
                return false;
            }

            if($(this).hasClass('for-warehouse')){
                if(warehouse < 1){
                    toastr.error('Warehouse is not valid');
                    return false;
                }
            }
            $.ajax({
                url: '{{ route("get.email.template") }}',
                data:{
                    warehouse: warehouse,
                    template: template
                },
                success: function(r){
                    if (r.status == 'Error') {
                        toastr.error(r.msg);
                        return;
                    }
                    if (r.status == 'Success') {
                        toastr.success(r.msg);
                        tinyMCE.activeEditor.setContent(r.template_data.trim());
                        //$('#message').summernote('code', r.template_data);
                        return;
                    }
                    toastr.info(r);
                },
                error: function(err){
                    console.log(err);
                }
            });


        });

        $('#warehouse').change(function(){
            if($('#warehouse').val() == '0'){
                $('.for-warehouse').addClass('disabled');
            }else{
                $('.for-warehouse').removeClass('disabled');
            }
        });

    });
</script>
@endsection

