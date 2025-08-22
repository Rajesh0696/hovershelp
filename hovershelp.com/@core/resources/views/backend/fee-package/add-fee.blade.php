@extends('backend.admin-master')
@section('site-title')
    {{__('Add New Fee')}}
@endsection
@section('style')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{asset('assets/backend/css/bootstrap-tagsinput.css')}}">
    <x-summernote.css/>
    <x-media.css/>
    <style>
        .left-side-meta{
            /*margin-left: 100px;*/
        }
    </style>
@endsection
@section('content')
    <div class="col-lg-12 col-ml-12 padding-bottom-30">
        <div class="row">
            <div class="col-lg-12">
                <div class="margin-top-40"></div>
                <x-msg.success/>
                <x-msg.error/>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <div class="header-wrap d-flex justify-content-between">
                            <div class="left-content">
                                <h4 class="header-title">{{__('Add New Fee')}}   </h4>
                            </div>
                            <div class="right-content">
                                <a class="btn btn-info btn-sm" href="{{route('admin.all.frontend.fee.package')}}">{{__('All Fee')}}</a>
                            </div>
                        </div>
                        <form action="{{route('admin.fee.add')}}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="tab-content margin-top-40">
                                
                                <div class="form-group">
                                    <label for="name">{{__('Service Id')}}</label>
                                    <input type="text" class="form-control" name="service_id" id="name" placeholder="{{__('Id')}}">
                                </div>

                                <div class="form-group">
                                    <label for="name">{{__('Seller Id')}}</label>
                                    <input type="text" class="form-control" name="seller_id" id="name" placeholder="{{__('Id')}}">
                                </div>

                                <div class="form-group">
                                    <label for="name">{{__('Fee Title')}}</label>
                                    <input type="text" class="form-control" name="include_service_title" id="name" placeholder="{{__('Name')}}">
                                </div>

                                <div class="form-group">
                                    <label for="name">{{__('Fee')}}</label>
                                    <input type="text" class="form-control" name="include_service_price" id="name" placeholder="{{__('Fee')}}">
                                </div>
                              
                                <button type="submit" class="btn btn-primary mt-3 submit_btn">{{__('Submit')}}</button>

                              </div>
                        </form>
                   </div>
                </div>
            </div>
        </div>
    </div>
    <x-media.markup/>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>
    <script src="{{asset('assets/backend/js/bootstrap-tagsinput.js')}}"></script>
    <x-summernote.js/>
<script>
  <x-icon-picker/> 
</script>
 <x-media.js />
 <script>
    (function ($) {
        "use strict";

        $(document).ready(function () {

            //zone
            $(document).ready(function () {
                $('.zone_settings').select2();
            });

            //Permalink Code
            $('.permalink_label').hide();
            $(document).on('keyup', '#name', function (e) {
                var slug = converToSlug($(this).val());
                var url = "{{url('/service-list/category/')}}/" + slug;
                $('.permalink_label').show();
                var data = $('#slug_show').text(url).css('color', 'blue');
                $('.category_slug').val(slug);

            });
            function converToSlug(slug){
               let finalSlug = slug.replace(/[^a-zA-Z0-9]/g, ' ');
                //remove multiple space to single
                finalSlug = slug.replace(/  +/g, ' ');
                // remove all white spaces single or multiple spaces
                finalSlug = slug.replace(/\s/g, '-').toLowerCase().replace(/[^\w-]+/g, '-');
                return finalSlug;
            }
            //Slug Edit Code
            $(document).on('click', '.slug_edit_button', function (e) {
                e.preventDefault();
                $('.category_slug').show();
                $(this).hide();
                $('.slug_update_button').show();
            });

            //Slug Update Code
            $(document).on('click', '.slug_update_button', function (e) {
                e.preventDefault();
                $(this).hide();
                $('.slug_edit_button').show();
                var update_input = $('.category_slug').val();
                var slug = converToSlug(update_input);
                var url = `{{url('/service-list/category/')}}/` + slug;
                $('#slug_show').text(url);
                $('.category_slug').val(slug)
                $('.category_slug').hide();
            });

        });
    })(jQuery)
</script>
@endsection  

