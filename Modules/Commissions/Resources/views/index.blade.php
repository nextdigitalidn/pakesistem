@extends('layouts.app')

@section('title', __('commissions::lang.app_name'))

@section('content')
    @include('commissions::layouts.nav')
    <!-- Main content -->
    <section class="content no-print">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <div class="form-group pull-right">
                    <div class="input-group">
                        <button type="button" class="btn btn-primary" id="dashboard_date_filter">
                              <span>
                                <i class="fal fa-calendar"></i> {{ __('messages.filter_by_date') }}
                              </span>
                            <i class="fal fa-caret-down"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <!-- Info Box Anggota -->
            <div class="col-md-3">
                <div class="info-box bg-purple-active" style="cursor: pointer;">
                    <span class="info-box-icon"><i class="fal fa-mobile-iphone"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text text-white">{{ __('Perbaikan') }}</span>
                        <span class="info-box-number jobsheet_count">0</span>
                        <span class="progress-description">
                            {{ __('Selesai bulan ini') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Info Box Pinjaman -->
            <div class="col-md-3">
                <div class="info-box bg-green-active" style="cursor: pointer;">
                    <span class="info-box-icon"><i class="fal fa-user-chart"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text text-white">{{ __('Faktur') }}</span>
                        <span class="info-box-number total_invoice">0</span>
                        <span class="progress-description">
                            {{ __('Selesai bulan ini ') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Info Box Simpanan -->
            <div class="col-md-3">
                <div class="info-box bg-light-blue" style="cursor: pointer;">
                    <span class="info-box-icon"><i class="fal fa-vault"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text text-white">{{ __('perbaikan Pending') }}</span>
                        <span class="info-box-number jobsheet_pending">0</span>
                        <span class="progress-description">
                            {{ __('Bulan ini') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Info Box Laporan -->
            <div class="col-md-3">
                <div class="info-box bg-yellow" style="cursor: pointer;">
                    <span class="info-box-icon"><i class="fal fa fa-list-check"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text text-white">{{ __('Total perbaikan') }}</span>
                        <span class="info-box-number jobsheet_device_repaired">0</span>
                        <span class="progress-description">
                            {{ __('Bulan ini') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        @if(auth()->user()->can('commissions.view_chart'))

            @component('components.widget', ['class' => 'box-primary', 'title' => __( 'Dashboard Insentif & Jobsheet' )])
            @slot('tool')

            @endslot

            <div class="row">
                <div class="col-md-6">
                    <h5>Grafik Insentif Bulanan</h5>
                    <canvas id="insentifChart" height="150"></canvas>
                </div>
                <div class="col-md-6">
                    <h5>Grafik Jobsheet Selesai</h5>
                    <canvas id="jobsheetChart" height="150"></canvas>
                </div>
            </div>



            <div class="mt-3">
                <button class="btn btn-outline-primary btn-sm" onclick="refreshDashboardGrafik()">Refresh Dummy Data
                </button>
            </div>

            <style>
                .btn {
                    margin-right: 5px;
                }

                .mt-3 {
                    margin-top: 1rem;
                }

                .mt-4 {
                    margin-top: 1.5rem;
                }

                h5 {
                    margin-bottom: 1rem;
                }
            </style>
        @endcomponent

        @endif
        <div class="modal fade location_add_modal" tabindex="-1" role="dialog"
             aria-labelledby="gridSystemModalLabel">
        </div>
        <div class="modal fade location_edit_modal" tabindex="-1" role="dialog"
             aria-labelledby="gridSystemModalLabel">
        </div>
    </section>
    {{-- Chart.js CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Dummy data awal
        let insentifData = [3200000, 4000000, 4500000, 3700000, 4200000, 4600000];
        let jobsheetData = [12, 15, 18, 20, 23, 25];
        let months = ['Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul'];
        let karyawan = ['Agus', 'Budi', 'Citra', 'Dewi'];
        let distribusi = [1200000, 1000000, 900000, 800000];

        // Grafik Insentif Bulanan
        const insentifChart = new Chart(document.getElementById('insentifChart'), {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Total Insentif',
                    data: insentifData,
                    borderColor: '#007bff',
                    backgroundColor: 'rgba(0,123,255,0.1)',
                    fill: true,
                    tension: 0.3,
                }],
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + v.toLocaleString() } },
                },
            },
        });

        // Grafik Jobsheet Bulanan
        const jobsheetChart = new Chart(document.getElementById('jobsheetChart'), {
            type: 'bar',
            data: {
                labels: months,
                datasets: [{
                    label: 'Jobsheet Selesai',
                    data: jobsheetData,
                    backgroundColor: '#28a745',
                }],
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true },
                },
            },
        });

        // Pie Chart Distribusi Insentif
        const pieInsentif = new Chart(document.getElementById('pieInsentif'), {
            type: 'pie',
            data: {
                labels: karyawan,
                datasets: [{
                    data: distribusi,
                    backgroundColor: ['#007bff', '#17a2b8', '#ffc107', '#dc3545'],
                }],
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' },
                },
            },
        });

        // Fungsi refresh dummy data
        function refreshDashboardGrafik() {
            // Data random baru
            insentifChart.data.datasets[0].data = insentifChart.data.datasets[0].data.map(() => Math.floor(Math.random() * 2000000) + 3000000);
            jobsheetChart.data.datasets[0].data = jobsheetChart.data.datasets[0].data.map(() => Math.floor(Math.random() * 10) + 15);
            pieInsentif.data.datasets[0].data = pieInsentif.data.datasets[0].data.map(() => Math.floor(Math.random() * 1000000) + 800000);

            insentifChart.update();
            jobsheetChart.update();
            pieInsentif.update();
        }
    </script>

    @section('javascript')
        <script>
            $(document).ready(function() {
                if ($('#dashboard_date_filter').length == 1) {
                    dateRangeSettings.startDate = moment();
                    dateRangeSettings.endDate = moment();
                    $('#dashboard_date_filter').daterangepicker(dateRangeSettings, function(start, end) {
                        $('#dashboard_date_filter span').html(
                            start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format),
                        );
                        update_statistics(start.format('YYYY-MM-DD'), end.format('YYYY-MM-DD'));
                        if ($('#quotation_table').length && $('#dashboard_location').length) {
                            quotation_datatable.ajax.reload();
                        }
                    });

                    update_statistics(moment().startOf('month').format('YYYY-MM-DD'), moment().endOf('month').format('YYYY-MM-DD'));
                }

                $('#dashboard_location').change(function(e) {
                    var start = $('#dashboard_date_filter')
                        .data('daterangepicker')
                        .startDate.format('YYYY-MM-DD');

                    var end = $('#dashboard_date_filter')
                        .data('daterangepicker')
                        .endDate.format('YYYY-MM-DD');

                    update_statistics(start, end);
                });

            });

            function update_statistics(start, end) {
                var location_id = '';
                if ($('#dashboard_location').length > 0) {
                    location_id = $('#dashboard_location').val();
                }
                var data = { start: start, end: end, location_id: location_id };
                //get purchase details
                var loader = '<i class="fal fa fa-light fa-sync fa-spin fa-fw margin-bottom"></i>';
                $('.jobsheet_count').html(loader);
                $('.jobsheet_pending').html(loader);
                $('.jobsheet_device_repaired').html(loader);
                $('.total_invoice').html(loader);
                $('.down_payment').html(loader);
                $('.total_expense').html(loader);
                $('.total_purchase_return').html(loader);
                $('.total_sell_return').html(loader);
                $('.total_device_repaired').html(loader);
                $.ajax({
                    method: 'get',
                    url: '/commissions',
                    dataType: 'json',
                    data: data,
                    success: function(data) {
                        //purchase details
                        $('.jobsheet_count').html(data.total_device_completed);
                        $('.jobsheet_pending').html(data.total_device_pending);
                        $('.jobsheet_device_repaired').html(data.total_device_repaired + ' Device 🎉');
                        $('.total_device_pending').html(data.total_device_pending);
                        $('.total_device_completed').html(data.total_device_completed);

                        //sell details
                        $('.total_invoice').html(data.total_invoice);
                    },
                });
            }

        </script>
    @endsection
    <!-- /.content -->
@stop