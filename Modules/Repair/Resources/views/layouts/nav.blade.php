<section class="no-print">
    <nav class="navbar-default tw-transition-all tw-duration-5000 tw-shrink-0 tw-rounded-2xl tw-m-[16px] tw-border-2 !tw-bg-white">
        <div class="container-fluid">
            <!-- Brand and toggle get grouped for better mobile display -->
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                        data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="{{action([\Modules\Repair\Http\Controllers\DashboardController::class, 'index'])}}">
                    <i class="fa fa-wrench" style="margin-right: 8px;"></i> {{__('repair::lang.repair')}}
                </a>
            </div>


            <!-- Collect the nav links, forms, and other content for toggling -->
            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                <ul class="nav navbar-nav">

                    @if(auth()->user()->hasRole('Admin#'.auth()->user()->business_id))
                        {{-- Analytics Menu --}}
                        <li @if(request()->segment(2) == 'analytics') class="active" @endif>
                            <a href="{{route('repair.analytics.index')}}">
                                <i class="fa fa-chart-line" style="margin-right: 6px;"></i> Analytics & Performance
                            </a>
                        </li>
                    @endif

                    @if(auth()->user()->can('job_sheet.create') || auth()->user()->can('job_sheet.view_assigned') || auth()->user()->can('job_sheet.view_all'))
                        <li @if(request()->segment(2) == 'job-sheet' && empty(request()->segment(3))) class="active" @endif>
                            <a href="{{action([\Modules\Repair\Http\Controllers\JobSheetController::class, 'index'])}}">
                                <i class="fa fa-clipboard-list" style="margin-right: 6px;"></i> @lang('repair::lang.job_sheets')
                            </a>
                        </li>
                    @endif


                    @can('job_sheet.create')
                        <li @if(request()->segment(2) == 'job-sheet' && request()->segment(3) == 'create') class="active" @endif>
                            <a href="{{action([\Modules\Repair\Http\Controllers\JobSheetController::class, 'create'])}}">
                                <i class="fa fa-plus-circle" style="margin-right: 6px;"></i> @lang('repair::lang.add_job_sheet')
                            </a>
                        </li>
                    @endcan

                    @can('repair.view')
                        <li @if(request()->segment(2) == 'repair' && empty(request()->segment(3))) class="active" @endif>
                            <a href="{{action([\Modules\Repair\Http\Controllers\RepairController::class, 'index'])}}">
                                <i class="fa fa-file-invoice" style="margin-right: 6px;"></i> @lang('repair::lang.list_invoices')
                            </a>
                        </li>
                    @endcan

                    @can('repair.create')
                        <li @if(request()->segment(2) == 'repair' && request()->segment(3) == 'create') class="active" @endif>
                            <a href="{{ action([\App\Http\Controllers\SellPosController::class, 'create']). '?sub_type=repair'}}">
                                <i class="fa fa-file-invoice-dollar" style="margin-right: 6px;"></i> @lang('repair::lang.add_invoice')
                            </a>
                        </li>
                    @endcan

                    @if(auth()->user()->can('brand.view') || auth()->user()->can('brand.create'))
                        <li @if(request()->segment(1) == 'brands') class="active" @endif>
                            <a href="{{action([\App\Http\Controllers\BrandController::class, 'index'])}}">
                                <i class="fa fa-tags" style="margin-right: 6px;"></i> @lang('brand.brands')
                            </a>
                        </li>
                    @endif

                    @if (auth()->user()->can('edit_repair_settings'))
                        <li @if(request()->segment(1) == 'repair' && request()->segment(2) == 'repair-settings') class="active" @endif>
                            <a href="{{action([\Modules\Repair\Http\Controllers\RepairSettingsController::class, 'index'])}}">
                                <i class="fa fa-cog" style="margin-right: 6px;"></i> @lang('messages.settings')
                            </a>
                        </li>
                    @endif
                </ul>

            </div><!-- /.navbar-collapse -->
        </div><!-- /.container-fluid -->
    </nav>
</section>
