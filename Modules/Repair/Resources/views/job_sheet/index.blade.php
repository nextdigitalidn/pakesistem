@extends('layouts.app')
@section('title', __('repair::lang.job_sheets'))
@section('content')
    @include('repair::layouts.nav')
    <!-- Main content -->
    <section class="content no-print">

        @component('components.filters', ['title' => __('report.filters'), 'closed' => false])
            <div class="col-md-3">
                <div class="form-group">
                    {!! Form::label('location_id',  __('purchase.business_location') . ':') !!}
                    {!! Form::select('location_id', $business_locations, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all')]); !!}
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    {!! Form::label('contact_id',  __('role.customer') . ':') !!}
                    {!! Form::select('contact_id', [], null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all')]); !!}
                </div>
            </div>
            @if(in_array('service_staff' ,$enabled_modules) && !$is_user_service_staff)
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('technician',  __('repair::lang.technician') . ':') !!}
                        {!! Form::select('technician', $service_staffs, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all')]); !!}
                    </div>
                </div>
            @endif
            <div class="col-md-3">
                <div class="form-group">
                    {!! Form::label('status_id',  __('sale.status') . ':') !!}
                    {!! Form::select('status_id', $status_dropdown['statuses'], null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all')]); !!}
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    {!! Form::label('repair_model_id', __('repair::lang.device_model') . ':') !!}
                    {!! Form::select('repair_model_id', $device_models, !empty($repair['repair_model_id']) ? $repair['repair_model_id'] : null, ['class' => 'form-control select2', 'placeholder' => __('messages.please_select')]); !!}
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    {!! Form::label('jobsheet_date_range', __('report.date_range') . ':') !!}
                    {!! Form::text('jobsheet_date_range', null, ['placeholder' => __('lang_v1.select_a_date_range'), 'class' => 'form-control', 'readonly']); !!}
                </div>
            </div>
        @endcomponent
        <div class="row">
            <div class="col-md-12">
                <div class="nav-tabs-custom">
                    <ul class="nav nav-tabs">
                        @php
                            $first_tab = true;
                        @endphp
                        @foreach($repair_statuses as $index => $status)
                            <li class="{{ $first_tab ? 'active' : '' }}">
                                <a href="#status_tab_{{ $status->id }}" data-toggle="tab" aria-expanded="{{ $first_tab ? 'true' : 'false' }}" data-status-id="{{ $status->id }}" data-is-completed="{{ $status->is_completed_status }}">
                                    @if($status->color)
                                        <i class="fa fa-circle" style="color: {{ $status->color }}; font-size: 12px; margin-right: 5px; vertical-align: middle;"></i>
                                    @else
                                        <i class="fa fa-circle" style="color: #6c757d; font-size: 12px; margin-right: 5px; vertical-align: middle;"></i>
                                    @endif
                                    {{ $status->name }}
                                </a>
                            </li>
                            @php
                                $first_tab = false;
                            @endphp
                        @endforeach
                    </ul>
                    <div class="tab-content">
                        @php
                            $first_tab = true;
                        @endphp
                        @foreach($repair_statuses as $index => $status)
                            <div class="tab-pane {{ $first_tab ? 'active' : '' }}" id="status_tab_{{ $status->id }}">
                                <div class="row">
                                    <div class="col-md-12 mb-12">
                                        <a type="button" class="btn btn-sm btn-warning pull-right m-5"
                                           href="{{action('\Modules\Repair\Http\Controllers\JobSheetController@create')}}"
                                           id="add_job_sheet">
                                            <i class="fa fa-light fa-plus"></i> @lang('messages.add')
                                        </a>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped" id="status_table_{{ $status->id }}">
                                        <thead>
                                        <tr>
                                            <th>@lang('messages.action')</th>
                                            <th>@lang('lang_v1.created_at')</th>
                                            <th>@lang('repair::lang.service_type')</th>
                                            <th>@lang('repair::lang.expected_delivery_date')</th>
                                            <th>@lang('repair::lang.job_sheet_no')</th>
                                            <th>@lang('sale.invoice_no')</th>
                                            <th>@lang('sale.status')</th>
                                            <th>{{ __('WhatsApp Notification') }}</th>
                                            @if(in_array('service_staff' ,$enabled_modules))
                                                <th>@lang('repair::lang.technician')</th>
                                                <th>@lang('repair::lang.technicians_claim')</th>
                                            @endif
                                            <th>@lang('role.customer')</th>
                                            <th>Email</th>
                                            <th>No. Handphone</th>
                                            <th>@lang('business.location')</th>
                                            <th>Lokasi Transfer</th>
                                            <th>@lang('product.brand')</th>
                                            <th>@lang('repair::lang.device')</th>
                                            <th>@lang('repair::lang.device_model')</th>
                                            <th>IMEI</th>
                                            <th>@lang('repair::lang.serial_no')</th>
                                            <th>@lang('repair::lang.estimated_cost')</th>
                                            <th>@lang('lang_v1.added_by')</th>
                                        </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                            @php
                                $first_tab = false;
                            @endphp
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="status_modal" tabindex="-1" role="dialog"
             aria-labelledby="gridSystemModalLabel"></div>
    </section>
    <!-- /.content -->
@stop
@section('javascript')
    <script type="text/javascript">
        // Store all datatables
        var statusDatatables = {};
        var repairStatuses = @json($repair_statuses);

        // Function to reload all status datatables
        function reloadAllStatusDatatables() {
            Object.keys(statusDatatables).forEach(function(statusId) {
                if (statusDatatables[statusId] && typeof statusDatatables[statusId].ajax !== 'undefined') {
                    statusDatatables[statusId].ajax.reload();
                }
            });
        }

        // Function to initialize DataTable for a status
        function initializeStatusDataTable(status) {
            var tableId = '#status_table_' + status.id;
            var isCompleted = status.is_completed_status == 1;

            statusDatatables[status.id] = $(tableId).DataTable({
                processing: true,
                serverSide: true,
                fixedHeader: true,
                ajax: {
                    url: '/repair/job-sheet',
                    "data": function (d) {
                        if ($('#jobsheet_date_range').val()) {
                            var start = $('#jobsheet_date_range').data('daterangepicker').startDate.format('YYYY-MM-DD');
                            var end = $('#jobsheet_date_range').data('daterangepicker').endDate.format('YYYY-MM-DD');
                            d.start_date = start;
                            d.end_date = end;
                        }
                        d.location_id = $('#location_id').val();
                        d.contact_id = $('#contact_id').val();
                        d.repair_model_id = $('#repair_model_id').val();
                        d.status_id = status.id;
                        d.is_completed_status = isCompleted ? 1 : 0;
                        @if(in_array('service_staff' ,$enabled_modules))
                            d.technician = $('#technician').val();
                        @endif
                    }
                },
                columnDefs: [{
                    targets: [0, 4],
                    orderable: false,
                    searchable: false
                }],
                aaSorting: [[2, 'asc']],
                columns: [
                    {data: 'action', name: 'action'},
                    {data: 'created_at', name: 'repair_job_sheets.created_at'},
                    {data: 'service_type', name: 'service_type'},
                    {data: 'delivery_date', name: 'delivery_date'},
                    {data: 'job_sheet_no', name: 'job_sheet_no', searchable: true},
                    {data: 'repair_no', name: 'tr.invoice_no'},
                    {data: 'status', name: 'rs.name'},
                    {data: 'whatsapp', name: 'whatsapp_notification', orderable: false, searchable: false},
                    @if(in_array('service_staff' ,$enabled_modules))
                    {data: 'technecian', name: 'technecian', searchable: false},
                    {data: 'technecian_claim', name: 'technecian_claim', searchable: false},
                    @endif
                    {data: 'customer', name: 'contacts.name'},
                    {data: 'email', name: 'contacts.email'},
                    {data: 'phone', name: 'contacts.mobile'},
                    {data: 'location', name: 'bl.name'},
                    {data: 'transfer_locations', name: 'transfer_locations', searchable: false},
                    {data: 'brand', name: 'b.name'},
                    {data: 'device', name: 'device.name'},
                    {data: 'device_model', name: 'rdm.name'},
                    {data: 'imei', name: 'repair_job_sheets.custom_field_2'},
                    {data: 'serial_no', name: 'serial_no'},
                    {data: 'estimated_cost', name: 'estimated_cost'},
                    {data: 'added_by', name: 'added_by', searchable: false}
                ],
                "fnDrawCallback": function (oSettings) {
                    __currency_convert_recursively($(tableId));
                }
            });
        }

        $(document).ready(function () {
            // Initialize DataTable for each status
            repairStatuses.forEach(function(status) {
                initializeStatusDataTable(status);
            });

            $('#jobsheet_date_range').daterangepicker(
                dateRangeSettings,
                function (start, end) {
                    $('#jobsheet_date_range').val(start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format));
                    reloadAllStatusDatatables();
                }
            );
            $('#jobsheet_date_range').on('cancel.daterangepicker', function (ev, picker) {
                $('#jobsheet_date_range').val('');
                reloadAllStatusDatatables();
            });

            // -- customers
            $('#contact_id').select2({
                ajax: {
                    url: '/sells/contact',
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            s: params.term, // search term
                            page: params.page,
                        };
                    },
                    processResults: function (data) {
                        // console.log(data[0].id)
                        return {
                            results: data,
                        };
                    },
                },
                templateResult: function (data) {
                    var template = '';
                    if (typeof (data.text) != "undefined" || typeof (data.name) != "undefined") {
                        var text = data.text ?? ' '
                        var cust_name = data.name ?? ' '
                        var cust_phone = data.phone ?? ' '
                        // template += "<br><i class='fa fa-gift text-success'></i> " + rp;
                        template += text + cust_name + cust_phone
                    }

                    return template;
                },
                minimumInputLength: 3,
                escapeMarkup: function (markup) {
                    return markup;
                }
            });

            // Old static datatables removed - using dynamic status-based datatables

            $(document).on('click', '#delete_job_sheet', function (e) {
                e.preventDefault();
                var url = $(this).data('href');
                swal({
                    title: LANG.sure,
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                }).then((confirmed) => {
                    if (confirmed) {
                        $.ajax({
                            method: 'DELETE',
                            url: url,
                            dataType: 'json',
                            success: function (result) {
                                if (result.success) {
                                    toastr.success(result.msg);
                                    reloadAllStatusDatatables();
                                } else {
                                    toastr.error(result.msg);
                                }
                            }
                        });
                    }
                });
            });

            @if(auth()->user()->can('job_sheet.create') || auth()->user()->can('job_sheet.edit'))
            $(document).on('click', '.edit_job_sheet_status', function () {
                var url = $(this).data('href');
                $.ajax({
                    method: 'GET',
                    url: url,
                    dataType: 'html',
                    success: function (result) {
                        $('#status_modal').html(result).modal('show');
                    }
                });
            });
            @endif

            $('#status_modal').on('shown.bs.modal', function (e) {

                //initialize editor
                tinymce.init({
                    selector: 'textarea#email_body',
                });

                $('#send_sms').change(function () {
                    if ($(this).is(":checked")) {
                        $('div.sms_body').fadeIn();
                    } else {
                        $('div.sms_body').fadeOut();
                    }
                });

                $('#send_email').change(function () {
                    if ($(this).is(":checked")) {
                        $('div.email_template').fadeIn();
                    } else {
                        $('div.email_template').fadeOut();
                    }
                });

                if ($('#status_id_modal').length) {
                    ;
                    $("#sms_body").val($("#status_id_modal :selected").data('sms_template'));
                    $("#email_subject").val($("#status_id_modal :selected").data('email_subject'));
                    tinymce.activeEditor.setContent($("#status_id_modal :selected").data('email_body'));
                }

                $('#status_id_modal').on('change', function () {
                    var sms_template = $(this).find(':selected').data('sms_template');
                    var email_subject = $(this).find(':selected').data('email_subject');
                    var email_body = $(this).find(':selected').data('email_body');

                    $("#sms_body").val(sms_template);
                    $("#email_subject").val(email_subject);
                    tinymce.activeEditor.setContent(email_body);

                    if ($('#status_modal .mark-as-complete-btn').length) {
                        if ($(this).find(':selected').data('is_completed_status') == 1) {
                            $('#status_modal').find('.mark-as-complete-btn').removeClass('hide');
                            $('#status_modal').find('.mark-as-incomplete-btn').addClass('hide');
                        } else {
                            $('#status_modal').find('.mark-as-complete-btn').addClass('hide');
                            $('#status_modal').find('.mark-as-incomplete-btn').removeClass('hide');
                        }
                    }
                });
            });

            $('#status_modal').on('hidden.bs.modal', function () {
                tinymce.remove("textarea#email_body");
            });

            $(document).on('click', '.update_status_button', function () {
                $('#status_form_redirect').val($(this).data('href'));
            })
            $(document).on('submit', 'form#update_status_form', function (e) {
                e.preventDefault();
                var data = $(this).serialize();
                var ladda = Ladda.create(document.querySelector('.ladda-button'));
                ladda.start();
                $.ajax({
                    method: $(this).attr("method"),
                    url: $(this).attr("action"),
                    dataType: "json",
                    data: data,
                    success: function (result) {
                        ladda.stop();
                        if (result.success == true) {
                            $('#status_modal').modal('hide');
                            if (result.msg) {
                                toastr.success(result.msg);
                            }

                            if ($('#status_form_redirect').val()) {
                                window.location = $('#status_form_redirect').val();
                            }
                            reloadAllStatusDatatables();
                        } else {
                            toastr.error(result.msg);
                        }
                    }
                });
            });

            $(document).on('change', '#location_id, #repair_model_id, #contact_id, #status_id, #technician', function () {
                reloadAllStatusDatatables();
            });
        });
    </script>
@endsection
