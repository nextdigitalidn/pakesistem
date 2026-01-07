@extends('layouts.app')

@section('title', __('commissions::lang.app_name'))

@section('content')
    @include('commissions::layouts.nav')
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                @component('components.filters', ['title' => __('report.filters')])
                    @if ($isFinance || $isAdmin || $isHeadTechnician)
                        <div class="col-md-3">
                            <div class="form-group">
                                {!! Form::label('ssr_location_id',  __('purchase.business_location') . ':') !!}
                                {!! Form::select('ssr_location_id', $business_locations, null, ['class' => 'form-control select2', 'style' => 'width:100%']); !!}
                            </div>
                        </div>


                        <div class="col-md-3">
                            <div class="form-group">
                                {!! Form::label('service_staff_id',  __('repair::lang.technician') . ':') !!}
                                {!! Form::select('service_staff_id', $waiters, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all')]); !!}
                            </div>
                        </div>
                    @endif

                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::label('ssr_date_range', __('report.date_range') . ':') !!}
                            {!! Form::text('date_range', @format_date('first day of this month') . ' ~ ' . @format_date('last day of this month'), ['placeholder' => __('lang_v1.select_a_date_range'), 'class' => 'form-control', 'id' => 'ssr_date_range', 'readonly']); !!}
                        </div>
                    </div>
                @endcomponent
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <div class="box-body">
                        @include('report.partials.service_comissions')
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /.content -->

@endsection

@section('javascript')
    <script type="text/javascript">
        $(document).ready(function() {
            if ($('#ssr_date_range').length == 1) {
                $('#ssr_date_range').daterangepicker({
                    ranges: ranges,
                    autoUpdateInput: false,
                    startDate: moment().startOf('month'),
                    endDate: moment().endOf('month'),
                    locale: {
                        format: moment_date_format,
                    },
                });
                $('#ssr_date_range').on('apply.daterangepicker', function(ev, picker) {
                    $(this).val(picker.startDate.format(moment_date_format) + ' ~ ' + picker.endDate.format(moment_date_format));
                    service_staff_line_comissions.ajax.reload();
                });

                $('#ssr_date_range').on('cancel.daterangepicker', function(ev, picker) {
                    $(this).val('');
                    service_staff_line_comissions.ajax.reload();
                });
            }

            const service_staff_line_comissions = $('#incentive').DataTable({
                processing: true,
                serverSide: true,
                aaSorting: [[0, 'desc']],
                scrollCollapse: false,
                ajax: {
                    url: '{{ route('reports.index') }}',
                    method: 'GET',
                    data: function(d) {
                        var start = $('input#ssr_date_range').data('daterangepicker').startDate.format('YYYY-MM-DD');
                        var end = $('input#ssr_date_range').data('daterangepicker').endDate.format('YYYY-MM-DD');

                        d.location_id = $('select#ssr_location_id').val();
                        d.start_date = start;
                        d.end_date = end;
                        d.service_staff_id = $('select#service_staff_id').val();
                        d.service_staff_id_claim = $('select#service_staff_id_claim').val();
                        d.users_id = $('select#created_by').val();
                        d.show_jasa = false;
                    },
                },
                columns: [
                    { data: 'transaction_date', name: 't.transaction_date' },
                    { data: 'invoice_no', name: 't.invoice_no' },
                    { data: 'jobsheet_no', name: 'rjs.job_sheet_no' },
                    { data: 'service_staff', name: 'ss.first_name' },
                    { data: 'product_name', name: 'p.name' },
                    { data: 'quantity', name: 'quantity' },
                    { data: 'device_name', name: 'rdm.name' },
                    { data: 'business_name', name: 'bl.name' },
                    { data: 'comissions', name: 't.res_waiter_id', searchable: false },
                ],
                'fnDrawCallback': function(oSettings) {
                    $('#sslo_quantity').html(__sum_stock($('#incentive'), 'quantity'));
                    $('#sslo_commisions').text(sum_table_col($('#incentive'), 'comissions'));
                    __currency_convert_recursively($('#incentive'));
                },
            });

            // Customer Group report filter
            $('select#ssr_location_id, #ssr_date_range, select#created_by, #service_staff_id').change(function() {
                service_staff_line_comissions.ajax.reload();
            });
        });
    </script>
@endsection