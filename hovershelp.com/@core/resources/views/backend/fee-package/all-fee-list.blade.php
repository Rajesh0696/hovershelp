@extends('backend.admin-master')
@section('site-title')
    {{__('All Fee')}}
@endsection

@section('style')
<x-media.css/>

 <style>
     .attachment-preview{
         width: 95px;
         height: 95px;
     }
     .media_upload_section_image{
         margin-left: 18px;
     }
     .new_meta_section{
         margin-top: -44px;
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
            <div class="col-lg-12 mt-5">
                <div class="card">
                    <div class="card-body">
                        <div class="header-wrap d-flex justify-content-between">
                            <div class="left-content">
                                <h4 class="header-title">{{__('All Fee Package')}}  </h4>
                                @can('Package-list')
                                  <x-bulk-action/>
                                @endcan
                            </div>
                            @can('subcategory-create')
                            <div class="right-content">
                                <a href="{{ route('admin.fee.add')}}" class="btn btn-primary">{{__('Add Fee Package')}}</a>
                            </div>
                             @endcan
                        </div>
                        <div class="table-wrap table-responsive">

                            <!-- Search form -->
                            <div class="d-flex justify-content-end mb-3">
                                <form  method="get" action="{{ route('admin.all.frontend.fee.package') }}" class="form-inline">
                                    <div class="input-group">
                                        <input type="text" id="search_title" name="search_title" value="{{ old('search-input') }}" class="form-control" placeholder="{{ __('Search...') }}">
                                        <div class="input-group-append">
                                            <button type="submit" class="btn btn-primary">{{ __('Search') }}</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <table class="table table-default">
                                @if(!empty($package) && $package->count())
                                <thead>
                                <th class="no-sort">
                                    <div class="mark-all-checkbox">
                                        <input type="checkbox" class="all-checkbox">
                                    </div>
                                </th>
                                    <th>{{__('ID')}}</th>
                                    <th>{{__('Service Id')}}</th>
                                    <th>{{__('Seller Id')}}</th>
                                    <th>{{__('Service Title')}}</th>
                                    <th>{{__('Service Price')}}</th>
                                    <th>{{__('Action')}}</th>
                                </thead>
                                <tbody>
                                    @foreach($package as $data)
                                        <tr>
                                            <td>
                                                <x-bulk-delete-checkbox :id="$data->id"/>
                                            </td>
                                            <td>{{$data->id}}</td>
                                            <td>{{$data->service_id}}</td>
                                            <td>{{$data->seller_id}}</td>
                                            <td>{{$data->include_service_title}}</td>
                                            <td>{{$data->include_service_price}}</td>
                                            <td>
                                                
                                                  <x-delete-popover :url="route('admin.fee.delete',$data->id)"/>
                                              
                                                    <x-edit-icon :url="route('admin.fee.edit',$data->id)"/>
                                             
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @else
                                <div class="mt-4">
                                    <span>{{ __('Fee Pacakage No Found') }}</span>
                                </div>

                            @endif

                            <div class="pagination justify-content-end">
                                <span>{!! $package->links() !!} </span>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-media.markup/>
@endsection
@section('script')
    <x-datatable.js nojs="true"/>
    <script src="{{asset('assets/backend/js/summernote-bs4.js')}}"></script>
    <script>
        (function($){
        "use strict";
        $(document).ready(function() {

            $(document).on('click','#bulk_delete_btn',function (e) {
                e.preventDefault();
                var bulkOption = $('#bulk_option').val();
                var allCheckbox =  $('.bulk-checkbox:checked');
                var allIds = [];
                allCheckbox.each(function(index,value){
                    allIds.push($(this).val());
                });
                if(allIds != '' && bulkOption == 'delete'){
                    $(this).text('{{__('Deleting...')}}');
                    $.ajax({
                        'type' : "POST",
                        'url' : "{{route('admin.fee.bulk.action')}}",
                        'data' : {
                            _token: "{{csrf_token()}}",
                            ids: allIds
                        },
                        success:function (data) {
                            location.reload();
                        }
                    });
                }

            });

          
            

            $('.all-checkbox').on('change',function (e) {
                e.preventDefault();
                var value = $('.all-checkbox').is(':checked');
                var allChek = $(this).parent().parent().parent().parent().parent().find('.bulk-checkbox');
                //have write code here fr
                if( value == true){
                    allChek.prop('checked',true);
                }else{
                    allChek.prop('checked',false);
                }
            });

        });
        <x-btn.update/>
    })(jQuery);
        
    </script>
    <x-media.js/>
@endsection