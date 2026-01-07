@extends('layouts.app')

@section('title', 'Analytics Dashboard - Repair')

@section('content')
    @include('repair::layouts.nav')

    <section class="content no-print">
        <!-- Filter Section -->
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-body">
                        <form method="GET" action="{{ route('repair.analytics.index') }}" id="analytics_filter_form">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>{{ __('messages.filter_by_date') }}</label>
                                        <input type="text" name="start_date" class="form-control" id="start_date"
                                               value="{{ $start_date }}" placeholder="Start Date">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <input type="text" name="end_date" class="form-control" id="end_date"
                                               value="{{ $end_date }}" placeholder="End Date">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>{{ __('business.location') }}</label>
                                        {!! Form::select('location_id', $locations, $location_id, ['class' => 'form-control select2', 'placeholder' => 'All Locations']); !!}
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>&nbsp;</label><br>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fa fa-filter"></i> Filter
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row 1 -->
        <div class="row">
            <div class="col-md-6">
                @component('components.widget')
                    @slot('title')
                        Revenue per Cabang
                    @endslot
                    {!! $revenuePerBranchChart->container() !!}
                @endcomponent
            </div>

            <div class="col-md-6">
                @component('components.widget')
                    @slot('title')
                        Komposisi Brand HP
                    @endslot
                    {!! $brandDistributionChart->container() !!}
                @endcomponent
            </div>
        </div>

        <!-- Charts Row 2 -->
        <div class="row">
            <div class="col-md-12">
                @component('components.widget')
                    @slot('title')
                        Trend Revenue
                    @endslot
                    {!! $revenueTrendChart->container() !!}
                @endcomponent
            </div>
        </div>

        <!-- Charts Row 3 -->
        <div class="row">
            <div class="col-md-12">
                @component('components.widget')
                    @slot('title')
                        Jam Sibuk (Device Masuk & Transaksi)
                    @endslot
                    {!! $busyHoursChart->container() !!}
                @endcomponent
            </div>
        </div>

        <!-- Charts Row 4 -->
        <div class="row">
            <div class="col-md-12">
                @component('components.widget')
                    @slot('title')
                        Best Seller Parts/Service
                    @endslot
                    {!! $bestSellersChart->container() !!}
                @endcomponent
            </div>

            <div class="col-md-12">
                @component('components.widget')
                    @slot('title')
                        Performa Teknisi per Cabang
                    @endslot
                    {!! $technicianPerformanceChart->container() !!}
                @endcomponent
            </div>
        </div>
    </section>

@endsection


@section('javascript')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.1/Chart.min.js" charset="utf-8"></script>

    {!! $revenuePerBranchChart->script() !!}
    {!! $revenueTrendChart->script() !!}
    {!! $busyHoursChart->script() !!}
    {!! $brandDistributionChart->script() !!}
    {!! $bestSellersChart->script() !!}
    {!! $technicianPerformanceChart->script() !!}

    <script>
        $(document).ready(function() {
            // Datepicker
            $('#start_date, #end_date').datepicker({
                autoclose: true,
                format: 'yyyy-mm-dd',
            });
        });
    </script>
@endsection
