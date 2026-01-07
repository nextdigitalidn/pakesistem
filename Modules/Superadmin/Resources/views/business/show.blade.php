@extends('layouts.app')
@section('title', __('superadmin::lang.superadmin') . ' | Business')

@section('content')
@include('superadmin::layouts.nav')
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang( 'superadmin::lang.view_business' )
        <small> {{$business->name}}</small>
    </h1>
    <!-- <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-light fa-dashboard"></i> Level</a></li>
        <li class="active">Here</li>
    </ol> -->
</section>

<!-- Main content -->
<section class="content">
	<div class="box box-solid">
        <div class="box-header">
                <h3 class="box-title">
                        <strong><i class="fa fa-light fa-briefcase margin-r-5"></i> 
                        {{ $business->name }}</strong>
                </h3>
        </div>

        <div class="box-body">
            <div class="row">
                    <div class="col-sm-3">
                        <div class="well well-sm">
                            <strong><i class="fa fa-light fa-briefcase margin-r-5"></i> 
                            @lang('business.business_name')</strong>
                            <p class="text-muted">
                                {{ $business->name }}
                            </p>

                            <strong><i class="fa fa-light fa-money margin-r-5"></i> 
                            @lang('business.currency')</strong>
                            <p class="text-muted">
                                {{ $business->currency->currency }}
                            </p>

                            <strong><i class="fa fa-light fa-file-text-o margin-r-5"></i> 
                            @lang('business.tax_number1')</strong>
                            <p class="text-muted">
                                @if(!empty($business->tax_number_1))
                                    {{ $business->tax_label_1 }}: {{ $business->tax_number_1 }}
                                @endif
                            </p>

                            <strong><i class="fa fa-light fa-file-text-o margin-r-5"></i> 
                            @lang('business.tax_number2')</strong>
                            <p class="text-muted">
                                @if(!empty($business->tax_number_2))
                                {{ $business->tax_label_2 }}: {{ $business->tax_number_2 }}
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="well well-sm">
                            <strong><i class="fa fa-light fa-location-arrow margin-r-5"></i> 
                            @lang('business.time_zone')</strong>
                            <p class="text-muted">
                            {{ $business->time_zone }}
                            </p>

                            <strong><i class="fa fa-light fa-toggle-on margin-r-5"></i> 
                            @lang('business.is_active')</strong>
                            @if($business->is_active == 0)
                                <p class="text-muted">
                                    Inactive
                                </p>
                            @else
                                <p class="text-muted">
                                    Active
                                </p>
                            @endif

                            <strong><i class="fa fa-light fa-user-circle-o margin-r-5"></i> 
                            @lang('business.created_by')</strong>
                            @if(!empty($created_by))
                            <p class="text-muted">
                            {{$created_by->surname}} {{$created_by->first_name}} {{$created_by->last_name}}
                            </p>
                            @endif
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="well well-sm">
                            <strong><i class="fa fa-light fa-user-circle-o margin-r-5"></i> 
                            @lang('business.owner')</strong>
                            @if(!empty($business->owner))
                            <p class="text-muted">
                            {{$business->owner->surname}} {{$business->owner->first_name}} {{$business->owner->last_name}}
                            </p>
                            @endif

                            <strong><i class="fa fa-light fa-envelope margin-r-5"></i> 
                            @lang('business.email')</strong>
                            <p class="text-muted">
                            {{$business->owner->email}}
                            </p>

                            <strong><i class="fa fa-light fa-address-book-o margin-r-5"></i> 
                            @lang('business.mobile')</strong>
                            <p class="text-muted">
                            {{$business->owner->contact_no}}
                            </p>

                            <strong><i class="fa fa-light fa-map-marker margin-r-5"></i> 
                            @lang('business.address')</strong>
                            <p class="text-muted">
                            {{$business->owner->address}}
                            </p>
                        </div>
                    </div>

                    <div class="col-sm-3">
                            <div>
                                @if(!empty($business->logo))
                                    <img class="img-responsive" src="{{ url( 'uploads/business_logos/' . $business->logo ) }}" alt="Business Logo">
                                @endif
                            </div>
                    </div> 
                </div> 
    </div>
    </div>

    <div class="box">
        <div class="box-header">
                <h3 class="box-title">
                    <strong><i class="fa fa-light fa-map-marker margin-r-5"></i> 
                    @lang( 'superadmin::lang.business_location' )</strong>
                </h3>
        </div>
        <div class="box-body">
                <div class="row">
                    <div class ="col-xs-12">
                    <!-- location table-->
                            <table class="table table-bordered table-hover">
                                <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Location ID</th>
                                    <th>Landmark</th>
                                    <th>city</th>
                                    <th>Zip Code</th>
                                    <th>State</th>
                                    <th>Country</th>
                                </tr>
                                </thead>
                                
                                <tbody>
                                    @foreach($business->locations as $location)
                                    <tr>
                                    <td>{{ $location->name }}</td>
                                    <td>{{ $location->location_id }}</td>
                                    <td>{{ $location->landmark }}</td>
                                    <td>{{ $location->city }}</td>
                                    <td>{{ $location->zip_code }}</td>
                                    <td>{{ $location->state }}</td>
                                    <td>{{ $location->country }}</td>
                                    </tr>
                                    @endforeach
                               
                                </tbody>
                            </table>
                    </div>
                </div>
        </div>
    </div>

    <div class="box">
        <div class="box-header">
                <h3 class="box-title">
                    <strong><i class="fa fa-light fa-refresh margin-r-5"></i> 
                    @lang( 'superadmin::lang.package_subscription' )</strong>
                </h3>
        </div>
        <div class="box-body">
                <div class="row">
                    <div class ="col-xs-12">
                    <!-- location table-->
                            <table class="table table-bordered table-hover">
                                <thead>
                                <tr>
                                    <th>Package Name</th>
                                    <th>Start Date</th>
                                    <th>Trail End Date</th>
                                    <th>End Date</th>
                                    <th>Paid Via</th>
                                    <th>Payment Transaction ID</th>
                                    <th>Created At</th>
                                    <th>Created By</th>
                                </tr>
                                </thead>
                                
                                <tbody>
                                    @foreach($business->subscriptions as $subscription)
                                    <tr>
                                    <td>{{ $subscription->package_details['name'] }}</td>
                                    <td>@if(!empty($subscription->start_date)){{@format_date($subscription->start_date)}}@endif</td>
                                    <td>@if(!empty($subscription->trial_end_date)){{@format_date($subscription->trial_end_date)}}@endif</td>
                                    <td>@if(!empty($subscription->end_date)){{@format_date($subscription->end_date)}}@endif</td>
                                    <td>{{ $subscription->paid_via }}</td>
                                    <td>{{ $subscription->payment_transaction_id }}</td>
                                    <td>{{ $subscription->created_at }}</td>
                                    <td>@if(!empty($subscription->created_user)) {{$subscription->created_user->user_full_name}} @endif</td>
                                    </tr>
                                    @endforeach
                               
                                </tbody>
                            </table>
                    </div>
                </div>
        </div>
    </div>

    <div class="box">
        <div class="box-header">
            <h3 class="box-title">
                <strong><i class="fa fa-light fa-cubes margin-r-5"></i> 
                @lang( 'lang_v1.enabled_modules' )</strong>
            </h3>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-sm-12">
                    <p class="text-muted">
                        <small>@lang('lang_v1.manage_enabled_modules_for_business')</small>
                    </p>
                    
                    @php
                        $default_modules = ['purchases', 'add_sale', 'pos_sale', 'stock_transfers', 'stock_adjustment', 'expenses'];
                        $purchased_module_names = $purchased_modules->pluck('module_name')->map(function($name) {
                            return strtolower($name);
                        })->toArray();
                    @endphp
                    
                    {!! Form::open(['url' => route('superadmin.business.update-enabled-modules', [$business->id]), 'method' => 'post', 'id' => 'enabled_modules_form']) !!}
                    
                    @if(!empty($purchased_modules) && $purchased_modules->count() > 0)
                        <div class="col-sm-12">
                            <h5 style="margin-top: 10px; margin-bottom: 15px;">
                                <i class="fa fa-shopping-cart"></i> @lang('lang_v1.purchased_modules')
                            </h5>
                        </div>
                        @foreach($purchased_modules as $purchased_module)
                            @php
                                $module_key = strtolower($purchased_module->module_name);
                                $module_display_name = $purchased_module->modulePrice->module_display_name ?? ucfirst($purchased_module->module_name);
                            @endphp
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <div class="checkbox">
                                        <label>
                                            {!! Form::checkbox('enabled_modules[]', $module_key, in_array($module_key, $enabled_modules), ['class' => 'input-icheck']) !!} 
                                            {{ $module_display_name }}
                                            <span class="label label-success" style="margin-left: 5px; font-size: 10px;">
                                                <i class="fa fa-check"></i> @lang('lang_v1.purchased')
                                            </span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                    
                    <div class="col-sm-12">
                        <h5 style="margin-top: 20px; margin-bottom: 15px;">
                            <i class="fa fa-cog"></i> @lang('lang_v1.default_modules')
                        </h5>
                    </div>
                    @if(!empty($all_modules))
                        @foreach($all_modules as $k => $v)
                            @if(in_array($k, $default_modules))
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <div class="checkbox">
                                            <label>
                                                {!! Form::checkbox('enabled_modules[]', $k, in_array($k, $enabled_modules), ['class' => 'input-icheck']) !!} 
                                                {{ $v['name'] }}
                                            </label>
                                            @if(!empty($v['tooltip'])) @show_tooltip($v['tooltip']) @endif
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @endif
                    
                    <div class="col-sm-12" style="margin-top: 20px;">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> @lang('business.update_settings')
                        </button>
                    </div>
                    
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>

    @component('components.widget', ['class' => 'box-default', 'title' => __( 'user.all_users' )])
        @can('user.view')
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="users_table">
                    <thead>
                        <tr>
                            <th>@lang( 'business.username' )</th>
                            <th>@lang( 'user.name' )</th>
                            <th>@lang( 'user.role' )</th>
                            <th>@lang( 'business.email' )</th>
                            <th>@lang( 'messages.action' )</th>
                        </tr>
                    </thead>
                </table>
            </div>
        @endcan
    @endcomponent

@include('superadmin::business.update_password_modal')
</section>
<!-- /.content -->
@stop
@section('javascript')
<script type="text/javascript">
    //Roles table
    $(document).ready( function(){
        var users_table = $('#users_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/superadmin/users/' + "{{$business->id}}",
            columnDefs: [ {
                "targets": [4],
                "orderable": false,
                "searchable": false
            } ],
            "columns":[
                {"data":"username"},
                {"data":"full_name"},
                {"data":"role"},
                {"data":"email"},
                {"data":"action"}
            ]
        });
        
    });

    $(document).on('click', '.update_user_password', function (e) {
        e.preventDefault();
        $('form#password_update_form, #user_id').val($(this).data('user_id'));
        $('span#user_name').text($(this).data('user_name'));
        $('#update_password_modal').modal('show');
    });

    password_update_form_validator = $('form#password_update_form').validate();

    $('#update_password_modal').on('hidden.bs.modal', function() {
        password_update_form_validator.resetForm();
        $('form#password_update_form')[0].reset();
    });

    $(document).on('submit', 'form#password_update_form', function(e) {
        e.preventDefault();
        $(this)
            .find('button[type="submit"]')
            .attr('disabled', true);
        var data = $(this).serialize();
        $.ajax({
            method: 'post',
            url: $(this).attr('action'),
            dataType: 'json',
            data: data,
            success: function(result) {
                if (result.success == true) {
                    $('#update_password_modal').modal('hide');
                    toastr.success(result.msg);
                } else {
                    toastr.error(result.msg);
                }
                $('form#password_update_form')
                .find('button[type="submit"]')
                .attr('disabled', false);
            },
        });
    });

    // Handle enabled modules form submission
    $(document).on('submit', 'form#enabled_modules_form', function(e) {
        e.preventDefault();
        var $form = $(this);
        $form.find('button[type="submit"]').attr('disabled', true);
        
        var data = $form.serialize();
        $.ajax({
            method: 'post',
            url: $form.attr('action'),
            dataType: 'json',
            data: data,
            success: function(result) {
                if (result.success == true) {
                    toastr.success(result.msg);
                    // Reload page after 1 second to refresh session
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                } else {
                    toastr.error(result.msg);
                }
                $form.find('button[type="submit"]').attr('disabled', false);
            },
            error: function(xhr) {
                toastr.error('@lang("messages.something_went_wrong")');
                $form.find('button[type="submit"]').attr('disabled', false);
            }
        });
    });

</script>      
@endsection
