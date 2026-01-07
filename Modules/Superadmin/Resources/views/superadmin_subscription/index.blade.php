@extends('layouts.app')
@section('title', 'Superadmin Subscription')

@section('content')
@include('superadmin::layouts.nav')
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang( 'superadmin::lang.subscription' )
        <small>@lang( 'superadmin::lang.view_subscription' )</small>
    </h1>
</section>

<!-- Main content -->
<section class="content">

    @include('superadmin::layouts.partials.currency')
    @component('components.filters', ['title' => __('report.filters')])
        <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('package_id',  __('superadmin::lang.packages') . ':') !!}
                {!! Form::select('package_id', $packages, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all')]) !!}
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('subscription_status',  __('superadmin::lang.status') . ':') !!}
                {!! Form::select('subscription_status', $subscription_statuses, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all')]) !!}
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('created_at', __('lang_v1.created_at') . ':') !!}
                {!! Form::text('created_at', null, ['placeholder' => __('lang_v1.select_a_date_range'), 
                    'class' => 'form-control', 'readonly']) !!}
            </div>
        </div>
    @endcomponent
    <div class="box box-solid">  
        <div class="box-body">
            @can('superadmin')
                <div class="table-responsive" style="overflow-x: auto;">
            	<table class="table table-bordered table-striped table-hover" id="superadmin_subscription_table" style="width: 100%;">
            		<thead>
            			<tr>
                            <th style="min-width: 200px; white-space: nowrap;">@lang( 'superadmin::lang.payment_transaction_id' )</th>
                            <th style="min-width: 200px; white-space: nowrap;">@lang( 'superadmin::lang.business_name' )</th>
            				<th style="min-width: 150px; white-space: nowrap;">@lang( 'superadmin::lang.package_name' )</th>
                            <th style="min-width: 100px; white-space: nowrap;">@lang( 'superadmin::lang.status' )</th>
            				<th style="min-width: 150px; white-space: nowrap;">@lang( 'superadmin::lang.price' )</th>
                            <th style="min-width: 120px; white-space: nowrap;">@lang( 'superadmin::lang.paid_via' )</th>
                            <th style="min-width: 140px; white-space: nowrap;">@lang( 'lang_v1.created_at' )</th>
                            <th style="width: 180px; min-width: 180px; white-space: nowrap;">@lang( 'superadmin::lang.action' )</th>
            			</tr>
            		</thead>
            		<tbody>
            			<!-- DataTables will populate this -->
            		</tbody>
            	</table>
                </div>
            @endcan
        </div>

    </div>
    <div class="modal fade" id="statusModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"></div>
    <div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="detailModalLabel">@lang('superadmin::lang.view_subscription')</h4>
                </div>
                <div class="modal-body" id="detailModalBody">
                    <!-- Content will be loaded via AJAX -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

</section>
<!-- /.content -->

@endsection

@section('css')
<style>
    #superadmin_subscription_table {
        font-size: 13px;
        table-layout: auto;
        width: 100% !important;
    }
    
    /* Fix table width calculation */
    #superadmin_subscription_table thead,
    #superadmin_subscription_table tbody {
        width: 100%;
    }
    
    #superadmin_subscription_table thead th {
        background-color: #f4f4f4;
        font-weight: 600;
        border-bottom: 2px solid #ddd;
        padding: 12px 8px;
        text-align: left;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    #superadmin_subscription_table tbody td {
        padding: 10px 8px;
        vertical-align: middle;
        word-wrap: break-word;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    /* Ensure currency display works */
    #superadmin_subscription_table .display_currency {
        font-weight: 600;
        color: #333;
    }
    
    #superadmin_subscription_table tbody tr:hover {
        background-color: #f9f9f9;
    }
    
    #superadmin_subscription_table .btn-group {
        display: flex;
        gap: 5px;
    }
    
    #superadmin_subscription_table .btn-xs {
        padding: 4px 8px;
        font-size: 11px;
        white-space: nowrap;
    }
    
    #superadmin_subscription_table .label {
        padding: 5px 10px;
        font-size: 11px;
        font-weight: 600;
    }
    
    
    /* Highlight untuk status waiting */
    #superadmin_subscription_table tbody tr:has(.label.bg-aqua) {
        background-color: #e8f4f8 !important;
    }
    
    #superadmin_subscription_table tbody tr:has(.label.bg-aqua):hover {
        background-color: #d4edf5 !important;
    }
    
    /* Fix table overflow */
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    /* Ensure proper column widths */
    #superadmin_subscription_table thead th {
        white-space: nowrap;
    }
    
    /* Fix for long text in cells - allow wrapping for better display */
    #superadmin_subscription_table tbody td {
        white-space: normal;
        word-wrap: break-word;
    }
    
    /* Specific columns that should not wrap */
    #superadmin_subscription_table tbody td:nth-child(3),
    #superadmin_subscription_table tbody td:nth-child(8),
    #superadmin_subscription_table tbody td:nth-child(11) {
        white-space: nowrap;
    }
    
    /* Better styling for labels */
    #superadmin_subscription_table .label {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 3px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }
    
    /* Ensure payment transaction ID displays properly */
    #superadmin_subscription_table tbody td:nth-child(10) {
        white-space: normal;
        word-break: break-word;
    }
    
    /* Action column styling (last column) */
    #superadmin_subscription_table tbody td:last-child {
        text-align: center;
    }
</style>
@endsection

@section('javascript')
<script>
    $(document).ready(function(){

        $('#created_at').daterangepicker(
        dateRangeSettings,
            function (start, end) {
                $('#created_at').val(start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format));
                superadmin_subscription_table.ajax.reload();
            }
        );
        $('#created_at').on('cancel.daterangepicker', function(ev, picker) {
            $('#created_at').val('');
            superadmin_subscription_table.ajax.reload();
        });

        $('#package_id, #subscription_status').change( function(){
            superadmin_subscription_table.ajax.reload();
        });

        // superadmin_subscription_table
        // Urutan kolom: payment_transaction_id, business_name, package_name, status, package_price, paid_via, created_at, action
        var superadmin_subscription_table = $('#superadmin_subscription_table').DataTable({
                        processing: true,
                        serverSide: true,
                        ajax: {
                            url: '/superadmin/superadmin-subscription',
                            data: function(d) {
                                if ($('#package_id').length) {
                                    d.package_id = $('#package_id').val();
                                }
                                if ($('#subscription_status').length) {
                                    d.status = $('#subscription_status').val();
                                }

                                var start = '';
                                var end = '';
                                if ($('#created_at').val()) {
                                    start = $('input#created_at')
                                        .data('daterangepicker')
                                        .startDate.format('YYYY-MM-DD');
                                    end = $('input#created_at')
                                        .data('daterangepicker')
                                        .endDate.format('YYYY-MM-DD');
                                }
                                d.start_date = start;
                                d.end_date = end;

                                d = __datatable_ajax_callback(d);
                            },
                        },
                        columns: [
                            { data: 'payment_transaction_id', name: 'subscriptions.payment_transaction_id' },
                            { data: 'business_name', name: 'business.name' },
                            { data: 'package_name', name: 'packages.name' },
                            { data: 'status', name: 'subscriptions.status' },
                            { data: 'package_price', name: 'subscriptions.package_price' },
                            { data: 'paid_via', name: 'subscriptions.paid_via' },
                            { data: 'created_at', name: 'subscriptions.created_at' },
                            { data: 'action', name: 'action', orderable: false, searchable: false }
                        ],
                        columnDefs:[{
                                "targets": 7,
                                "orderable": false,
                                "searchable": false,
                                "className": "text-center"
                            }],
                        order: [[6, 'desc']], // Order by created_at descending (column index 6 = created_at)
                        pageLength: 25,
                        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                        "fnDrawCallback": function (oSettings) {
                         // Convert currency format
                         __currency_convert_recursively($('#superadmin_subscription_table'), true);
                         
                         // Ensure HTML is properly rendered
                         $('#superadmin_subscription_table').find('.display_currency').each(function() {
                             var $this = $(this);
                             var origValue = $this.attr('data-orig-value');
                             if (origValue && origValue !== '') {
                                 // Keep the original value for currency conversion
                                 $this.attr('data-orig-value', origValue);
                             }
                         });
                         
                         // Fix table layout after render
                         $('#superadmin_subscription_table').css('table-layout', 'auto');
                        }
                    });


        // change_status button
        $(document).on('click', 'button.change_status', function(){
            $("div#statusModal").load($(this).data('href'), function(){
                $(this).modal('show');
                $("form#status_change_form").submit(function(e){
                    e.preventDefault();
                    var url = $(this).attr("action");
                    var data = $(this).serialize();
                    $.ajax({
                        method: "POST",
                        dataType: "json",
                        data: data,
                        url: url,
                        success:function(result){
                            if( result.success == true){
                                $("div#statusModal").modal('hide');
                                toastr.success(result.msg);
                                superadmin_subscription_table.ajax.reload();
                            }else{
                                toastr.error(result.msg);
                            }
                        }
                    });
                });
            });
        });

        $(document).on('shown.bs.modal', '.view_modal', function(){
            $('.edit-subscription-modal .datepicker').datepicker({
                autoclose: true,
                format:datepicker_date_format
            });
            $("form#edit_subscription_form").submit(function(e){
              e.preventDefault();
              var url = $(this).attr("action");
              var data = $(this).serialize();
              $.ajax({
                  method: "POST",
                  dataType: "json",
                  data: data,
                  url: url,
                  success:function(result){
                      if( result.success == true){
                          $("div.view_modal").modal('hide');
                          toastr.success(result.msg);
                          superadmin_subscription_table.ajax.reload();
                      }else{
                          toastr.error(result.msg);
                      }
                  }
              });
            });
        });

        // Show detail modal
        $(document).on('click', 'button.show_detail', function(){
            var subscription_id = $(this).data('id');
            var url = '/superadmin/superadmin-subscription/' + subscription_id + '/detail';
            $("#detailModalBody").html('<div class="text-center"><i class="fa fa-spinner fa-spin fa-2x"></i><br>Memuat data...</div>');
            $("#detailModal").modal('show');
            $.ajax({
                url: url,
                method: "GET",
                success: function(response) {
                    $("#detailModalBody").html(response);
                },
                error: function() {
                    $("#detailModalBody").html('<div class="alert alert-danger">Gagal memuat data subscription.</div>');
                }
            });
        });

    });
</script>
@endsection