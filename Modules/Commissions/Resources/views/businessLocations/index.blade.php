@extends('layouts.app')

@section('title', __('commissions::lang.settings'))

@section('content')
    @include('commissions::layouts.nav')
    <!-- Main content -->
    <section class="content no-print">
        @component('components.widget', ['class' => 'box-primary', 'title' => __( 'Settings Incentive' )])
            @slot('tool')
                <div class="box-tools d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-warning btn-modal"
                            data-href="{{ action([\Modules\Commissions\Http\Controllers\BusinessLocationController::class, 'create']) }}"
                            data-container=".commissions_add_modal">
                        <i class="fa fa-light fa-plus"></i> @lang('messages.add')
                    </button>
                </div>

            @endslot
            <div class="table-responsive">
                <table style="width: 100% " class="table table-bordered table-striped" id="comissions_settings_table">
                    <thead>
                    <tr>
                        <th>@lang( 'messages.action' )</th>
                        <th>@lang( 'invoice.name' )</th>
                        <th>@lang( 'lang_v1.type' )</th>
                        <th>@lang( 'repair::lang.product_configuration' )</th>
                    </tr>
                    </thead>
                </table>
            </div>
        @endcomponent


        <div class="modal fade commissions_add_modal" tabindex="-1" role="dialog"
             aria-labelledby="gridSystemModalLabel">
        </div>
        <div class="modal fade commissions_edit_modal" tabindex="-1" role="dialog"
             aria-labelledby="gridSystemModalLabel">
        </div>
        <div class="modal fade location_add_modal" tabindex="-1" role="dialog"
             aria-labelledby="gridSystemModalLabel">
        </div>
    </section>


    @section('css')

        <style>
            .badge-primary {
                background: #393086;
            }

            .badge-info {
                background: #393086;
            }

            .badge-success {
                background: #393086;
            }

            .table-sm th, .table-sm td {
                padding: .3rem;
                font-size: 90%;
            }
        </style>
    @endsection


    @section('javascript')
        <script>
            $(document).ready(function() {
                var comissions_settings_table = $('#comissions_settings_table').DataTable({
                    processing: true,
                    serverSide: true,
                    aaSorting: [[1, 'desc']],
                    scrollY: '75vh',
                    scrollX: true,
                    scrollCollapse: true,
                    ajax: {
                        url: '{{ action([\Modules\Commissions\Http\Controllers\BusinessLocationController::class, 'index']) }}',
                        data: function(d) {
                        },
                    },
                    columns: [
                        { data: 'action', name: 'action', orderable: false, searchable: false },
                        { data: 'name', name: 'name' },
                        { data: 'type', name: 'type' },
                        { data: 'configuration', name: 'configuration' },
                    ],
                });
            });

        </script>
    @endsection


    <!-- /.content -->
@stop