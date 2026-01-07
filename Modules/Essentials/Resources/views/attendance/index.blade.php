@extends('layouts.app')
@section('title', __('essentials::lang.attendance'))

@section('content')
    @include('essentials::layouts.nav_hrm')
    <!-- Main content -->
    <section class="content">

        @if (session('notification') || !empty($notification))
            <div class="row">
                <div class="col-sm-12">
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        @if(!empty($notification['msg']))
                            {{$notification['msg']}}
                        @elseif(session('notification.msg'))
                            {{ session('notification.msg') }}
                        @endif
                    </div>
                </div>
            </div>
        @endif
        @if($is_employee_allowed)
            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center py-5">
                            {{-- Clock In Button --}}
                            @if(empty($clock_in))
                                <div class="d-flex justify-content-center">
                                    <button type="button" class="btn btn-primary btn-lg clock_in_btn"
                                            data-type="clock_in" style="padding: 12px 40px; border-radius: 50px;">
                                        <i class="fal fa-arrow-circle-down me-2"></i> @lang('essentials::lang.clock_in')
                                    </button>
                                </div>
                            @else
                                {{-- Clock Out Section --}}
                                <div class="mb-4">
                                    <i class="fal fa-check-circle" style="font-size: 3rem; color: #27ae60;"></i>
                                </div>
                                <h6 class="text-muted mb-3">@lang('essentials::lang.clocked_in_at')</h6>
                                <p class="fs-6 fw-bold mb-4"
                                   style="color: #666;">{{ @format_datetime($clock_in->clock_in_time) }}</p>
                                <div class="d-flex justify-content-center">
                                    <button type="button" class="btn btn-danger btn-lg clock_out_btn"
                                            data-type="clock_out" style="padding: 12px 40px; border-radius: 50px;">
                                        <i class="fal fa-arrow-circle-up me-2"></i> @lang('essentials::lang.clock_out')
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <br>
        @endif
        <div class="row">
            <div class="col-md-12">
                <div class="nav-tabs-custom">
                    <ul class="nav nav-tabs">
                        @can('essentials.crud_all_attendance')
                            <li class="active">
                                <a href="#shifts_tab" data-toggle="tab" aria-expanded="true">
                                    <i class="fal fa fa-light fa-user-clock" aria-hidden="true"></i>
                                    @lang('essentials::lang.shifts')
                                    @show_tooltip(__('essentials::lang.shift_datatable_tooltip'))
                                </a>
                            </li>
                        @endcan
                        <li @if(!auth()->user()->can('essentials.crud_all_attendance')) class="active" @endif>
                            <a href="#attendance_tab" data-toggle="tab" aria-expanded="true"><i
                                        class="fal fa fa-light fa-check-square"
                                        aria-hidden="true"></i> @lang( 'essentials::lang.all_attendance' )</a>
                        </li>
                        @can('essentials.crud_all_attendance')
                            <li>
                                <a href="#attendance_by_shift_tab" data-toggle="tab" aria-expanded="true"><i
                                            class="fal fa fa-light fa-user-check"
                                            aria-hidden="true"></i> @lang('essentials::lang.attendance_by_shift')</a>
                            </li>
                            <li>
                                <a href="#attendance_by_date_tab" data-toggle="tab" aria-expanded="true"><i
                                            class="fal fa fa-light fa-calendar"
                                            aria-hidden="true"></i> @lang('essentials::lang.attendance_by_date')</a>
                            </li>
                            <li>
                                <a href="#import_attendance_tab" data-toggle="tab" aria-expanded="true"><i
                                            class="fal fa fa-light fa-download"
                                            aria-hidden="true"></i> @lang('essentials::lang.import_attendance')</a>
                            </li>
                        @endcan
                    </ul>
                    <div class="tab-content">
                        @can('essentials.crud_all_attendance')
                            <div class="tab-pane active" id="shifts_tab">
                                <button type="button" class="btn btn-primary pull-right" data-toggle="modal"
                                        data-target="#shift_modal"><i
                                            class="fa fa-light fa-plus"></i> @lang( 'messages.add' )</button>
                                <br>
                                <br>
                                <br>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped" id="shift_table">
                                        <thead>
                                        <tr>
                                            <th>@lang( 'lang_v1.name' )</th>
                                            <th>@lang( 'essentials::lang.shift_type' )</th>
                                            <th>@lang( 'business.start_date' )</th>
                                            <th>@lang( 'essentials::lang.end_date' )</th>
                                            <th>@lang( 'restaurant.start_time' )</th>
                                            <th>@lang( 'restaurant.end_time' )</th>
                                            <th>@lang( 'essentials::lang.holiday' )</th>
                                            <th>@lang( 'messages.action' )</th>
                                        </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        @endcan
                        <div class="tab-pane @if(!auth()->user()->can('essentials.crud_all_attendance')) active @endif"
                             id="attendance_tab">
                            <div class="row">
                                @can('essentials.crud_all_attendance')
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            {!! Form::label('employee_id', __('essentials::lang.employee') . ':') !!}
                                            {!! Form::select('employee_id', $employees, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all')]); !!}
                                        </div>
                                    </div>
                                @endcan
                                <div class="col-md-3">
                                    <div class="form-group">
                                        {!! Form::label('attendance_status', __('Attendance Status') . ':') !!}
                                        {!! Form::select('attendance_status', ['1' => 'Telat'], null, ['placeholder' => __('lang_v1.all'), 'class' => 'form-control select2', 'style' => 'width:100%']); !!}
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        {!! Form::label('date_range', __('report.date_range') . ':') !!}
                                        {!! Form::text('date_range', null, ['placeholder' => __('lang_v1.select_a_date_range'), 'class' => 'form-control', 'readonly']); !!}
                                    </div>
                                </div>
                                @can('essentials.crud_all_attendance')
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            {!! Form::label('add_attendance', 'Add Attendance') !!}
                                            <button type="button"
                                                    class="btn form-control btn-primary btn-modal pull-right"
                                                    data-href="{{action('\Modules\Essentials\Http\Controllers\AttendanceController@create')}}"
                                                    data-container="#attendance_modal">
                                                <i class="fa fa-light fa-plus"></i>
                                                @lang( 'essentials::lang.add_latest_attendance' )
                                            </button>
                                        </div>
                                    </div>
                                @endcan
                            </div>
                            <div id="user_attendance_summary" class="hide">
                                <h3>
                                    <strong>@lang('essentials::lang.total_work_hours'):</strong>
                                    <span id="total_work_hours"></span>
                                </h3>
                            </div>
                            <br><br>
                            <div class="table-responsive" style="overflow-x: auto;">
                                <table class="table table-bordered table-striped table-hover" id="attendance_table"
                                       style="width: 100%; font-size: 10px;">
                                    <thead>
                                    <tr>
                                        @can('essentials.crud_all_attendance')
                                            <th style="width: 70px; min-width: 70px;">@lang( 'messages.action' )</th>
                                        @endcan
                                        <th style="width: 90px; min-width: 90px;">@lang( 'lang_v1.date' )</th>
                                        <th style="width: 110px; min-width: 110px;">@lang('essentials::lang.employee')</th>
                                        <th style="width: 140px; min-width: 140px;">@lang('essentials::lang.clock_in')</th>
                                        <th style="width: 140px; min-width: 140px;">@lang('essentials::lang.clock_out')</th>
                                        <th style="width: 110px; min-width: 110px;">{{ __('Attendance Status') }}</th>
                                        <th style="width: 60px; min-width: 60px;">Picture</th>
                                        <th style="width: 90px; min-width: 90px;">@lang('essentials::lang.deductions')</th>
                                        <th style="width: 110px; min-width: 110px;">@lang('essentials::lang.work_duration')</th>
                                        <th style="width: 110px; min-width: 110px;">@lang('essentials::lang.ip_address')</th>
                                        <th style="width: 90px; min-width: 90px;">@lang('essentials::lang.shift')</th>
                                    </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>

                        <div class="tab-pane" id="attendance_by_shift_tab">
                            @include('essentials::attendance.attendance_by_shift')
                        </div>
                        <div class="tab-pane" id="attendance_by_date_tab">
                            @include('essentials::attendance.attendance_by_date')
                        </div>
                        @can('essentials.crud_all_attendance')
                            <div class="tab-pane" id="import_attendance_tab">
                                @include('essentials::attendance.import_attendance')
                            </div>
                        @endcan
                    </div>
                </div>
            </div>
        </div>

    </section>
    <!-- /.content -->
    <div class="modal fade" id="attendance_modal" tabindex="-1" role="dialog"
         aria-labelledby="gridSystemModalLabel"></div>
    <div class="modal fade" id="edit_attendance_modal" tabindex="-1" role="dialog"
         aria-labelledby="gridSystemModalLabel"></div>
    <div class="modal fade" id="user_shift_modal" tabindex="-1" role="dialog"
         aria-labelledby="gridSystemModalLabel"></div>
    <div class="modal fade" id="edit_shift_modal" tabindex="-1" role="dialog"
         aria-labelledby="gridSystemModalLabel"></div>
    <div class="modal fade" id="shift_modal" tabindex="-1" role="dialog"
         aria-labelledby="gridSystemModalLabel">
        @include('essentials::attendance.shift_modal')
    </div>

@endsection

@section('css')
    <style>
        .ava {
            vertical-align: middle;
            width: 42px;
            height: 42px;
            border-radius: 50%;
        }
        
        #attendance_table {
            table-layout: fixed;
        }
        
        #attendance_table th,
        #attendance_table td {
            padding: 4px 6px;
            vertical-align: middle;
            line-height: 1.2;
        }
        
        #attendance_table th {
            background-color: #f8f9fa;
            font-weight: 600;
            font-size: 10px;
            text-align: center;
            padding: 5px 6px;
        }
        
        #attendance_table td {
            font-size: 10px;
        }
        
        #attendance_table tbody tr {
            height: auto;
        }
        
        #attendance_table tbody tr td {
            max-height: 45px;
            overflow: hidden;
        }
        
        #attendance_table .clock_in,
        #attendance_table .clock_out {
            white-space: normal;
            word-wrap: break-word;
            line-height: 1.1;
            padding: 2px 0;
        }
        
        #attendance_table .clock_in i.fa-arrow-circle-down,
        #attendance_table .clock_out i.fa-arrow-circle-up {
            margin-right: 4px;
        }
        
        .table-responsive {
            border: 1px solid #dee2e6;
            border-radius: 4px;
        }
        
        #attendance_table_wrapper {
            overflow-x: auto;
        }
        
        #attendance_table_wrapper .dataTables_scrollHead {
            overflow: hidden !important;
        }
        
        #attendance_table_wrapper .dataTables_scrollBody {
            max-height: 500px;
            overflow-y: auto !important;
        }
        
        #attendance_table_wrapper .dataTables_scrollBody table {
            border-collapse: separate;
            border-spacing: 0;
        }
        
        #attendance_table tbody tr:hover {
            background-color: #f5f5f5;
        }
        
        #attendance_table .ava {
            width: 30px;
            height: 30px;
        }
        
        #attendance_table .btn {
            padding: 1px 4px;
            font-size: 9px;
            line-height: 1.1;
            min-width: 22px;
            height: 20px;
        }
        
        #attendance_table .btn i {
            font-size: 9px;
        }
        
        #attendance_table .display_currency {
            font-size: 10px;
        }
        
        /* Mobile Responsive for Attendance Table */
        @media (max-width: 767px) {
            #attendance_table {
                font-size: 9px;
            }
            
            #attendance_table th,
            #attendance_table td {
                padding: 3px 4px !important;
                font-size: 9px;
            }
            
            #attendance_table th {
                font-size: 9px;
                padding: 4px !important;
            }
            
            #attendance_table .clock_in,
            #attendance_table .clock_out {
                font-size: 9px;
            }
            
            #attendance_table .clock_in i,
            #attendance_table .clock_out i {
                font-size: 9px;
                margin-right: 3px;
            }
            
            #attendance_table .ava {
                width: 25px;
                height: 25px;
            }
            
            #attendance_table .btn {
                padding: 1px 3px;
                font-size: 8px;
                min-width: 20px;
                height: 18px;
            }
            
            #attendance_table .btn i {
                font-size: 8px;
            }
            
            #attendance_table_wrapper .dataTables_scrollBody {
                max-height: 400px;
            }
        }
        
        @media (max-width: 480px) {
            #attendance_table {
                font-size: 8px;
            }
            
            #attendance_table th,
            #attendance_table td {
                padding: 2px 3px !important;
                font-size: 8px;
            }
            
            #attendance_table th {
                font-size: 8px;
                padding: 3px !important;
            }
            
            #attendance_table .clock_in,
            #attendance_table .clock_out {
                font-size: 8px;
            }
            
            #attendance_table .ava {
                width: 20px;
                height: 20px;
            }
            
            #attendance_table .btn {
                padding: 1px 2px;
                font-size: 7px;
                min-width: 18px;
                height: 16px;
            }
        }
    </style>
@endsection

@section('javascript')

    <script type="text/javascript">
        $(document).ready(function() {
            attendance_table = $('#attendance_table').DataTable({
                processing: true,
                serverSide: true,
                scrollX: true,
                scrollCollapse: true,
                autoWidth: false,
                pageLength: 25,
                ajax: {
                    'url': "{{action('\Modules\Essentials\Http\Controllers\AttendanceController@index')}}",
                    'data': function(d) {
                        if ($('#employee_id').length) {
                            d.employee_id = $('#employee_id').val();
                        }

                        if ($('#attendance_status').length) {
                            d.attendance_status = $('#attendance_status').val();
                        }
                        if ($('#date_range').val()) {
                            var start = $('#date_range').data('daterangepicker').startDate.format('YYYY-MM-DD');
                            var end = $('#date_range').data('daterangepicker').endDate.format('YYYY-MM-DD');
                            d.start_date = start;
                            d.end_date = end;
                        }
                    },
                },
                columns: [
                        @can('essentials.crud_all_attendance')
                    {
                        data: 'action', name: 'action', orderable: false, searchable: false, width: '70px',
                    },
                        @endcan
                    {
                        data: 'date', name: 'clock_in_time', width: '90px',
                    },
                    { data: 'user', name: 'user', width: '110px' },
                    { data: 'clock_in', name: 'clock_in', orderable: false, searchable: false, width: '140px' },
                    { data: 'clock_out', name: 'clock_out', orderable: false, searchable: false, width: '140px' },
                    { data: 'attendance_status', name: 'attendance_status', orderable: false, searchable: false, width: '110px' },
                    { data: 'picture', name: 'picture', orderable: false, searchable: false, width: '60px' },
                    { data: 'late', name: 'late', orderable: false, searchable: false, width: '90px' },
                    { data: 'work_duration', name: 'work_duration', orderable: false, searchable: false, width: '110px' },
                    { data: 'ip_address', name: 'ip_address', width: '110px' },
                    { data: 'shift_name', name: 'shift_name', width: '90px' },
                ],
            });

            $('#date_range').daterangepicker(
                dateRangeSettings,
                function(start, end) {
                    $('#date_range').val(start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format));
                },
            );
            $('#date_range').on('cancel.daterangepicker', function(ev, picker) {
                $('#date_range').val('');
                attendance_table.ajax.reload();
            });

            $(document).on('change', '#employee_id, #date_range, #attendance_status', function() {
                attendance_table.ajax.reload();
            });

            $(document).on('submit', 'form#attendance_form', function(e) {
                e.preventDefault();
                if ($(this).valid()) {
                    $(this).find('button[type="submit"]').attr('disabled', true);
                    var data = $(this).serialize();
                    $.ajax({
                        method: $(this).attr('method'),
                        url: $(this).attr('action'),
                        dataType: 'json',
                        data: data,
                        success: function(result) {
                            if (result.success == true) {
                                $('div#attendance_modal').modal('hide');
                                $('div#edit_attendance_modal').modal('hide');
                                toastr.success(result.msg);
                                attendance_table.ajax.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        },
                    });
                }
            });

            $(document).on('change', '#employee_id, #date_range', function() {
                get_attendance_summary();
            });

            shift_table = $('#shift_table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    'url': "{{action('\Modules\Essentials\Http\Controllers\ShiftController@index')}}",
                },
                columnDefs: [
                    {
                        targets: [2, 3, 4, 5],
                        orderable: false,
                        searchable: false,
                    },
                ],
                columns: [
                    { data: 'name', name: 'name' },
                    { data: 'type', name: 'type' },
                    { data: 'start_date', name: 'start_date', search: 'false', order: 'false' },
                    { data: 'end_date', name: 'end_date' },
                    { data: 'start_time', name: 'start_time' },
                    { data: 'end_time', name: 'end_time' },
                    { data: 'holidays', name: 'holidays' },
                    { data: 'action', name: 'action' },
                ],
            });

            $('#shift_modal, #edit_shift_modal').on('shown.bs.modal', function(e) {
                $('form#add_shift_form').validate();
                $('#shift_modal #start_time, #shift_modal #end_time, #edit_shift_modal #start_time, #edit_shift_modal #end_time').datetimepicker({
                    format: moment_time_format,
                    ignoreReadonly: true,
                });
                $('#shift_modal .select2, #edit_shift_modal .select2').select2();

                if ($('select#shift_type').val() == 'fixed_shift') {
                    $('div.time_div').show();
                } else if ($('select#shift_type').val() == 'flexible_shift') {
                    $('div.time_div').hide();
                }

                $('#shift_type').select2();

                $('select#shift_type').change(function() {
                    var shift_type = $(this).val();
                    if (shift_type == 'fixed_shift') {
                        $('div.time_div').fadeIn();
                    } else if (shift_type == 'flexible_shift') {
                        $('div.time_div').fadeOut();
                    }
                });

                //toggle auto clockout
                if ($('#is_allowed_auto_clockout').is(':checked')) {
                    $('div.enable_auto_clock_out_time').show();
                } else {
                    $('div.enable_auto_clock_out_time').hide();
                }

                $('#is_allowed_auto_clockout').on('change', function() {
                    if ($(this).is(':checked')) {
                        $('div.enable_auto_clock_out_time').show();
                    } else {
                        $('div.enable_auto_clock_out_time').hide();
                    }
                });

                $('#shift_modal #auto_clockout_time, #edit_shift_modal #auto_clockout_time').datetimepicker({
                    format: moment_time_format,
                    stepping: 30,
                    ignoreReadonly: true,
                });

                $('#shift_modal #start_date, #edit_shift_modal #start_date').datetimepicker({
                    format: 'YYYY-MM-DD',
                    ignoreReadonly: true,
                });

                $('#shift_modal #end_date, #edit_shift_modal #end_date').datetimepicker({
                    format: 'YYYY-MM-DD',
                    ignoreReadonly: true,
                });

            });
            get_attendance_summary();
            $('#shift_modal, #edit_shift_modal').on('hidden.bs.modal', function(e) {
                $('#shift_modal #start_time').data('DateTimePicker').destroy();
                $('#shift_modal #end_time').data('DateTimePicker').destroy();
                $('#add_shift_form')[0].reset();
                $('#add_shift_form').find('button[type="submit"]').attr('disabled', false);

                $('#is_allowed_auto_clockout').attr('checked', false);
                $('#auto_clockout_time').data('DateTimePicker').destroy();
                $('div.enable_auto_clock_out_time').hide();
            });
            $('#user_shift_modal').on('shown.bs.modal', function(e) {
                $('#user_shift_modal').find('.date_picker').each(function() {
                    $(this).datetimepicker({
                        format: moment_date_format,
                        ignoreReadonly: true,
                    });
                });
            });

            @can('essentials.crud_all_attendance')
            get_attendance_by_shift();
            $('#attendance_by_shift_date_filter').datetimepicker({
                format: moment_date_format,
                ignoreReadonly: true,
            });
            var attendanceDateRangeSettings = dateRangeSettings;
            attendanceDateRangeSettings.startDate = moment().subtract(6, 'days');
            attendanceDateRangeSettings.endDate = moment();
            $('#attendance_by_date_filter').daterangepicker(
                dateRangeSettings,
                function(start, end) {
                    $('#attendance_by_date_filter').val(start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format));
                },
            );
            get_attendance_by_date();
            $(document).on('change', '#attendance_by_date_filter', function() {
                get_attendance_by_date();
            });
            @endcan

            $('a[href="#attendance_tab"]').click(function() {
                get_attendance_summary();
                attendance_table.ajax.reload();
            });
            $('a[href="#attendance_by_shift_tab"]').click(function() {
                get_attendance_by_shift();
            });
            $('a[href="#attendance_by_date_tab"]').click(function() {
                get_attendance_by_date();
            });
        });

        $(document).on('click', 'button.delete-attendance', function() {
            swal({
                title: LANG.sure,
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then(willDelete => {
                if (willDelete) {
                    var href = $(this).data('href');
                    var data = $(this).serialize();
                    $.ajax({
                        method: 'DELETE',
                        url: href,
                        dataType: 'json',
                        data: data,
                        success: function(result) {
                            if (result.success == true) {
                                toastr.success(result.msg);
                                attendance_table.ajax.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        },
                    });
                }
            });
        });
        $('#edit_attendance_modal').on('hidden.bs.modal', function(e) {
            $('#edit_attendance_modal #clock_in_time').data('DateTimePicker').destroy();
            $('#edit_attendance_modal #clock_out_time').data('DateTimePicker').destroy();
        });

        $('#attendance_modal').on('shown.bs.modal', function(e) {
            $('#attendance_modal .select2').select2({
                tags: true,
                dropdownParent: $('#attendance_modal'),
            });
        });

        $('#edit_attendance_modal').on('shown.bs.modal', function(e) {
            $('#edit_attendance_modal .select2').select2();
            $('#edit_attendance_modal #clock_in_time, #edit_attendance_modal #clock_out_time').datetimepicker({
                format: moment_date_format + ' ' + moment_time_format,
                ignoreReadonly: true,
            });

            validate_clockin_clock_out = {
                url: '/hrm/validate-clock-in-clock-out',
                type: 'post',
                data: {
                    user_ids: function() {
                        return $('#employees').val();
                    },
                    clock_in_time: function() {
                        return $('#clock_in_time').val();
                    },
                    clock_out_time: function() {
                        return $('#clock_out_time').val();
                    },
                    attendance_id: function() {
                        if ($('form#attendance_form #attendance_id').length) {
                            return $('form#attendance_form #attendance_id').val();
                        } else {
                            return '';
                        }
                    },
                },
            };

            $('form#attendance_form').validate({
                rules: {
                    clock_in_time: {
                        remote: validate_clockin_clock_out,
                    },
                    clock_out_time: {
                        remote: validate_clockin_clock_out,
                    },
                },
                messages: {
                    clock_in_time: {
                        remote: "{{__('essentials::lang.clock_in_clock_out_validation_msg')}}",
                    },
                    clock_out_time: {
                        remote: "{{__('essentials::lang.clock_in_clock_out_validation_msg')}}",
                    },
                },
            });
        });

        function get_attendance_summary() {
            $('#user_attendance_summary').addClass('hide');
            var user_id = $('#employee_id').length ? $('#employee_id').val() : '';

            var start = $('#date_range').data('daterangepicker').startDate.format('YYYY-MM-DD');
            var end = $('#date_range').data('daterangepicker').endDate.format('YYYY-MM-DD');
            $.ajax({
                url: '{{action("\Modules\Essentials\Http\Controllers\AttendanceController@getUserAttendanceSummary")}}?user_id=' + user_id + '&start_date=' + start + '&end_date=' + end,
                dataType: 'html',
                success: function(response) {
                    $('#total_work_hours').html(response);
                    $('#user_attendance_summary').removeClass('hide');
                },
            });
        }

        //Set mindate for clockout time greater than clockin time
        $('#attendance_modal').on('dp.change', '#clock_in_time', function() {
            if ($('#clock_out_time').data('DateTimePicker')) {
                $('#clock_out_time').data('DateTimePicker').options({ minDate: $(this).data('DateTimePicker').date() });
                $('#clock_out_time').data('DateTimePicker').clear();
            }
        });

        $(document).on('submit', 'form#add_shift_form', function(e) {
            e.preventDefault();
            $(this).find('button[type="submit"]').attr('disabled', true);
            var data = $(this).serialize();

            $.ajax({
                method: $(this).attr('method'),
                url: $(this).attr('action'),
                dataType: 'json',
                data: data,
                success: function(result) {
                    if (result.success == true) {
                        if ($('div#edit_shift_modal').hasClass('in')) {
                            $('div#edit_shift_modal').modal('hide');
                        } else if ($('div#shift_modal').hasClass('in')) {
                            $('div#shift_modal').modal('hide');
                        }
                        toastr.success(result.msg);
                        shift_table.ajax.reload();
                    } else {
                        toastr.error(result.msg);
                    }
                },
            });
        });

        $(document).on('submit', 'form#add_user_shift_form', function(e) {
            e.preventDefault();
            $(this).find('button[type="submit"]').attr('disabled', true);
            var data = $(this).serialize();

            $.ajax({
                method: $(this).attr('method'),
                url: $(this).attr('action'),
                dataType: 'json',
                data: data,
                success: function(result) {
                    if (result.success == true) {
                        $('div#user_shift_modal').modal('hide');
                        toastr.success(result.msg);
                    } else {
                        toastr.error(result.msg);
                    }
                    $('form#add_user_shift_form').find('button[type="submit"]').attr('disabled', false);
                },
            });
        });


        function get_attendance_by_shift() {
            data = { date: $('#attendance_by_shift_date_filter').val() };
            $.ajax({
                url: "{{action('\Modules\Essentials\Http\Controllers\AttendanceController@getAttendanceByShift')}}",
                data: data,
                dataType: 'html',
                success: function(result) {
                    $('table#attendance_by_shift_table tbody').html(result);
                },
            });
        }

        function get_attendance_by_date() {
            data = {
                start_date: $('#attendance_by_date_filter').data('daterangepicker').startDate.format('YYYY-MM-DD'),
                end_date: $('#attendance_by_date_filter').data('daterangepicker').endDate.format('YYYY-MM-DD'),
            };
            $.ajax({
                url: "{{action('\Modules\Essentials\Http\Controllers\AttendanceController@getAttendanceByDate')}}",
                data: data,
                dataType: 'html',
                success: function(result) {
                    $('table#attendance_by_date_table tbody').html(result);
                },
            });
        }

        $(document).on('dp.change', '#attendance_by_shift_date_filter', function() {
            get_attendance_by_shift();
        });
        $(document).on('change', '#select_employee', function(e) {
            var user_id = $(this).val();
            var count = 0;
            $('table#employee_attendance_table tbody').find('tr').each(function() {
                if ($(this).data('user_id') == user_id) {
                    count++;
                }
            });

            if (user_id && count == 0) {
                $.ajax({
                    url: '/hrm/get-attendance-row/' + user_id,
                    dataType: 'html',
                    success: function(result) {
                        $('table#employee_attendance_table tbody').append(result);
                        var tr = $('table#employee_attendance_table tbody tr:last');

                        tr.find('.date_time_picker').each(function() {
                            $(this).datetimepicker({
                                format: moment_date_format + ' ' + moment_time_format,
                                ignoreReadonly: true,
                                maxDate: moment(),
                                widgetPositioning: {
                                    horizontal: 'auto',
                                    vertical: 'bottom',
                                },
                            });
                            $(this).val('');
                        });
                        $('#select_employee').val('').change();
                    },
                });
            }
        });
        $(document).on('click', 'button.remove_attendance_row', function(e) {
            $(this).closest('tr').remove();
        });

    </script>
@endsection
