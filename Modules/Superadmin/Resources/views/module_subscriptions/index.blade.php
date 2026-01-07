@extends('layouts.app')
@section('title', 'Transaksi Modul')

@section('content')
@include('superadmin::layouts.nav')
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>Transaksi Modul
        <small>Kelola transaksi pembelian modul</small>
    </h1>
</section>

<!-- Main content -->
<section class="content">

    @include('superadmin::layouts.partials.currency')
    @component('components.filters', ['title' => __('report.filters')])
        <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('module_name', 'Modul'.':') !!}
                {!! Form::select('module_name', $module_names, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all')]); !!}
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('subscription_status', __('superadmin::lang.status').':') !!}
                {!! Form::select('subscription_status', $subscription_statuses, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all')]); !!}
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('created_at', __('lang_v1.created_at').':') !!}
                {!! Form::text('created_at', null, ['placeholder' => __('lang_v1.select_a_date_range'), 
                    'class' => 'form-control', 'readonly']); !!}
            </div>
        </div>
    @endcomponent
    <div class="box box-solid">  
        <div class="box-body">
            @can('superadmin')
                <div class="table-responsive">
            	<table class="table table-bordered table-striped" id="module_subscriptions_table">
            		<thead>
            			<tr>
                            <th>Nama Bisnis</th>
            				<th>Nama Modul</th>
                            <th>Status</th>
                            <th>Tanggal Dibuat</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Berakhir</th>
            				<th>Harga</th>
                            <th>Metode Pembayaran</th>
                            <th>ID Transaksi</th>
                            <th>Tindakan</th>
            			</tr>
            		</thead>
            	</table>
                </div>
            @endcan
        </div>

    </div>

</section>
<!-- /.content -->

@endsection

@section('javascript')
<script>
    $(document).ready(function(){

        $('#created_at').daterangepicker(
        dateRangeSettings,
            function (start, end) {
                $('#created_at').val(start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format));
                module_subscriptions_table.ajax.reload();
            }
        );
        $('#created_at').on('cancel.daterangepicker', function(ev, picker) {
            $('#created_at').val('');
            module_subscriptions_table.ajax.reload();
        });

        $('#module_name, #subscription_status').change( function(){
            module_subscriptions_table.ajax.reload();
        });

        // module_subscriptions_table
        var module_subscriptions_table = $('#module_subscriptions_table').DataTable({
                        processing: true,
                        serverSide: true,
                        ajax: {
                            url: '/superadmin/module-subscriptions',
                            data: function(d) {
                                if ($('#module_name').length) {
                                    d.module_name = $('#module_name').val();
                                }
                                if ($('#subscription_status').length) {
                                    d.status = $('#subscription_status').val();
                                }
                                if ($('#created_at').length) {
                                    d.start_date = $('#created_at').data('daterangepicker').startDate.format('YYYY-MM-DD');
                                    d.end_date = $('#created_at').data('daterangepicker').endDate.format('YYYY-MM-DD');
                                }
                            }
                        },
                        columns: [
                            {data: 'business_name', name: 'business.name', orderable: true, searchable: true},
                            {data: 'module_display_name', name: 'module_prices.module_display_name', orderable: false, searchable: false},
                            {data: 'status', name: 'module_subscriptions.status', orderable: true, searchable: false},
                            {data: 'created_at', name: 'module_subscriptions.created_at', orderable: true, searchable: false},
                            {data: 'start_date', name: 'module_subscriptions.start_date', orderable: true, searchable: false},
                            {data: 'end_date', name: 'module_subscriptions.end_date', orderable: true, searchable: false},
                            {data: 'price', name: 'module_prices.price', orderable: false, searchable: false},
                            {data: 'paid_via', name: 'module_subscriptions.paid_via', orderable: false, searchable: false},
                            {data: 'payment_transaction_id', name: 'module_subscriptions.payment_transaction_id', orderable: false, searchable: true},
                            {data: 'action', name: 'action', orderable: false, searchable: false}
                        ],
                        fnDrawCallback: function(oSettings) {
                            __currency_convert_recursively($('#module_subscriptions_table'));
                        },
                    });

        // Approve subscription
        $(document).on('click', '.approve_subscription', function(e) {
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
                        method: 'POST',
                        url: url,
                        dataType: 'json',
                        success: function(result) {
                            if (result.success == 1) {
                                toastr.success(result.msg);
                                module_subscriptions_table.ajax.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        }
                    });
                }
            });
        });

        // Decline subscription
        $(document).on('click', '.decline_subscription', function(e) {
            e.preventDefault();
            var url = $(this).data('href');
            
            swal({
                title: LANG.sure,
                text: 'Apakah Anda yakin ingin menolak transaksi ini?',
                icon: "warning",
                buttons: true,
                dangerMode: true,
            }).then((confirmed) => {
                if (confirmed) {
                    $.ajax({
                        method: 'POST',
                        url: url,
                        dataType: 'json',
                        success: function(result) {
                            if (result.success == 1) {
                                toastr.success(result.msg);
                                module_subscriptions_table.ajax.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        }
                    });
                }
            });
        });
    });
</script>
@endsection

