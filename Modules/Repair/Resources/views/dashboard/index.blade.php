@extends('layouts.app')
@section('title', __('repair::lang.repair') . ' '. __('business.dashboard'))

@section('content')
    @include('repair::layouts.nav')
    <!-- Main content -->
    <section class="content no-print">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-solid">
                    <div class="box-header with-border">
                        <h4 class="box-title">@lang('repair::lang.job_sheets_by_status')</h4>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            @forelse($job_sheets_by_status as $job_sheet)
                                <div class="col-md-3 col-sm-6 col-xs-12">
                                    <div class="small-box"
                                         style="background-color: {{$job_sheet->color}}; color: #fff; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); position: relative; overflow: hidden;">
                                        <div class="inner">
                                            <h3>{{$job_sheet->total_job_sheets}}</h3>
                                            <p>{{$job_sheet->status_name}}</p>
                                        </div>
                                        <div class="icon">
                                            <i class="fal fa fa-phone-laptop"></i>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-md-12">
                                    <div class="alert alert-info text-center" style="border-radius: 10px;">
                                        <i class="fal fa-inbox fa-2x mb-2"></i>
                                        <h4>@lang('repair::lang.no_report_found')</h4>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if(in_array('service_staff', $enabled_modules))
            <div class="row">

                <div class="col-xs-12">
                    @component('components.widget')
                        @slot('title')
                            @lang('repair::lang.job_sheets_by_service_staff')

                        @endslot

                        <div class="table-responsive">
                            {{-- 	<div class="row">
                                    <div class="col-md-12 mb-12">
                                        <button type="button" class="btn btn-sm btn-warning pull-right m-5" id="dashboard_repair_date_filter">
                                            <span>
                                              <i class="fa fa-light fa-calendar"></i> {{ __('messages.filter_by_date') }}
                                            </span>
                                            <i class="fa fa-light fa-caret-down"></i>
                                          </button>
                                    </div>
                                </div> --}}
                            <table class="table table-bordered table-striped" id="dashboard_repair">
                                <thead>
                                <tr>
                                    <th>Service Staff / Teknisi</th>
                                    <th>
                                        Pending
                                    </th>
                                    <th>
                                        Selesai
                                    </th>

                                </tr>
                                </thead>
                            </table>
                        </div>
                    @endcomponent
                </div>
            </div>
            {{-- 		<div class="row">
                        <div class="col-xs-12">
                            @component('components.widget')
                                @slot('title')
                                    @lang('repair::lang.job_sheets_by_service_staff')
                                @endslot
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>@lang('restaurant.service_staff')</th>
                                                <th>@lang('repair::lang.total_job_sheets')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($job_sheets_by_service_staff as $job_sheet)
                                                <tr>
                                                    <td>{{$loop->iteration}}</td>
                                                    <td>{{$job_sheet->service_staff}}</td>
                                                    <td>{{$job_sheet->total_job_sheets}}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endcomponent
                        </div>
                    </div> --}}
        @endif
        <div class="row">
            <div class="col-xs-12">
                @component('components.widget')
                    @slot('title')
                        @lang('repair::lang.trending_brands')
                    @endslot
                    {!!$trending_brand_chart->container()!!}
                @endcomponent
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                @component('components.widget')
                    @slot('title')
                        @lang('repair::lang.trending_devices')
                    @endslot
                    {!!$trending_devices_chart->container()!!}
                @endcomponent
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                @component('components.widget')
                    @slot('title')
                        @lang('repair::lang.trending_device_models')
                    @endslot
                    {!!$trending_dm_chart->container()!!}
                @endcomponent
            </div>
        </div>
    </section>
@stop
@section('javascript')

    <script type="text/javascript">

        $(document).ready(function () {

            $("#dashboard_repair").DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '/repair/dashboard',
                    "data": function (d) {
                        d.count_all = 1
                    }
                },
                columns: [
                    {data: 'service_staff', name: 'service_staff', searchable: false},
                    {
                        data: 'pending', name: 'pending'
                    },
                    {
                        data: 'finish', name: 'finish'
                    },

                ]
            });
        });
    </script>

    {!!$trending_devices_chart->script()!!}
    {!!$trending_dm_chart->script()!!}
    {!!$trending_brand_chart->script()!!}


    {{-- New Dashboard --}}

    @section('css')
        <style>
            .small-box h3 {
                font-size: 38px;
                font-weight: bold;
                margin: 0 0 10px 0;
                white-space: nowrap;
                padding: 0;
                color: honeydew !important;
            }

            .small-box {
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }

            .small-box:hover {
                transform: translateY(-3px);
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
            }

            .small-box .inner {
                position: relative;
                z-index: 2;
                padding: 15px;
            }

            .small-box .inner h3 {
                font-size: 36px;
                font-weight: 700;
                margin-bottom: 5px;
            }

            .small-box .inner p {
                font-size: 15px;
                margin: 0;
                opacity: 0.9;
            }

            .small-box .icon {
                position: absolute;
                top: 40%;
                right: 10px;
                transform: translateY(-30%);
                font-size: 60px;
                opacity: 2.15;
                z-index: 1;
            }
        </style>
    @endsection

@endsection