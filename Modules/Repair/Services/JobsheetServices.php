<?php

namespace Modules\Repair\Services;

use App\Http\Controllers\SellPosController;
use App\Utils\ModuleUtil;
use App\Utils\Util;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Modules\Repair\Entities\JobSheet;
use Modules\Repair\Http\Controllers\JobSheetController;
use Yajra\DataTables\Exceptions\Exception;

class JobsheetServices extends Util
{
    protected ModuleUtil $moduleUtil;

    public function __construct()
    {
        $this->moduleUtil = (new ModuleUtil);
    }

    public function getJobsheetDetails($id): JobSheet|Model|Builder|null
    {
        $business_id = request()->session()->get('user.business_id');

        return JobSheet::with(['invoices', 'variations'])
            ->leftJoin('contacts', 'repair_job_sheets.contact_id',
                '=', 'contacts.id')
            ->leftJoin(
                'repair_statuses AS rs',
                'repair_job_sheets.status_id',
                '=',
                'rs.id'
            )
            ->leftJoin('users as technecian', 'repair_job_sheets.service_staff',
                '=', 'technecian.id')
            ->leftJoin(
                'repair_device_models as rdm',
                'rdm.id',
                '=',
                'repair_job_sheets.device_model_id'
            )
            ->leftJoin(
                'brands AS b',
                'repair_job_sheets.brand_id',
                '=',
                'b.id'
            )
            ->leftJoin(
                'business_locations AS bl',
                'repair_job_sheets.location_id',
                '=',
                'bl.id'
            )
            ->leftJoin(
                'categories as device',
                'device.id',
                '=',
                'repair_job_sheets.device_id'
            )
            ->leftJoin(
                'transactions as tr',
                'tr.repair_job_sheet_id',
                '=',
                'repair_job_sheets.id'
            )
            ->leftJoin('users', 'repair_job_sheets.created_by', '=', 'users.id')
            ->where('repair_job_sheets.business_id', $business_id)
            ->where('repair_job_sheets.id', $id)
            ->orderBy('repair_job_sheets.created_at', 'desc')
            ->groupBy('repair_job_sheets.job_sheet_no')
            ->select(DB::raw("'' as technecian_claim"),
                'repair_job_sheets.custom_field_2 as imei', 'contacts.mobile as phone',
                'contacts.email as email', 'tr.invoice_no', DB::raw("'' as transfer_locations"),
                'repair_job_sheets.delivery_date', 'job_sheet_no',
                DB::raw("CONCAT(COALESCE(technecian.surname, ''),' ',COALESCE(technecian.first_name, ''),' ',COALESCE(technecian.last_name,'')) as technecian"),
                DB::raw("CONCAT(COALESCE(users.surname, ''),' ',COALESCE(users.first_name, ''),' ',COALESCE(users.last_name,'')) as added_by"),
                'contacts.name as customer', 'b.name as brand', 'rdm.name as device_model', 'serial_no',
                'estimated_cost', 'rs.name as status', 'repair_job_sheets.id as id',
                'repair_job_sheets.created_at as created_at', 'service_type', 'rs.color as status_color',
                'bl.name as location', 'rs.is_completed_status', 'device.name as device')
            ->first();
    }

    public function showJobsheet($id): JobSheet|Model|Collection|Builder|null
    {
        $business_id = request()->session()->get('user.business_id');

        return JobSheet::with('customer',
            'customer.business', 'technician',
            'status', 'Brand', 'Device', 'deviceModel', 'businessLocation', 'invoices', 'media')
            ->where('business_id', $business_id)
            ->findOrFail($id);
    }

    public function jobsheetIndexQueryTable($business_id, $is_user_admin): Builder
    {
        $user_id = auth()->user()->id;
        $permitted_locations = auth()->user()->permitted_locations();
        $role = $this->moduleUtil->getUserRoleName(auth()->user()->id);

        $job_sheets = JobSheet::query()
            ->with(['invoices', 'variations'])
            ->leftJoin('contacts', 'repair_job_sheets.contact_id', '=', 'contacts.id')
            ->leftJoin(
                'repair_statuses AS rs',
                'repair_job_sheets.status_id',
                '=',
                'rs.id'
            )
            ->leftJoin('users as technecian', 'repair_job_sheets.service_staff',
                '=', 'technecian.id')
            ->leftJoin(
                'repair_device_models as rdm',
                'rdm.id',
                '=',
                'repair_job_sheets.device_model_id'
            )
            ->leftJoin(
                'brands AS b',
                'repair_job_sheets.brand_id',
                '=',
                'b.id'
            )
            ->leftJoin(
                'business_locations AS bl',
                'repair_job_sheets.location_id',
                '=',
                'bl.id'
            )
            ->leftJoin(
                'categories as device',
                'device.id',
                '=',
                'repair_job_sheets.device_id'
            )
            ->leftJoin(
                'transactions as tr',
                'tr.repair_job_sheet_id',
                '=',
                'repair_job_sheets.id'
            )
            ->leftJoin('users', 'repair_job_sheets.created_by', '=', 'users.id')
            ->where('repair_job_sheets.business_id', $business_id)
            ->orderBy('repair_job_sheets.created_at', 'desc')
            ->groupBy('repair_job_sheets.job_sheet_no')
            ->select(DB::raw("'' as technecian_claim"),
                'repair_job_sheets.custom_field_2 as imei', 'contacts.mobile as phone',
                'contacts.email as email', 'tr.invoice_no', DB::raw("'' as transfer_locations"),
                'repair_job_sheets.delivery_date', 'job_sheet_no',
                DB::raw("CONCAT(COALESCE(technecian.surname, ''),' ',COALESCE(technecian.first_name, ''),' ',COALESCE(technecian.last_name,'')) as technecian"),
                DB::raw("CONCAT(COALESCE(users.surname, ''),' ',COALESCE(users.first_name, ''),' ',COALESCE(users.last_name,'')) as added_by"),
                'contacts.name as customer', 'b.name as brand', 'rdm.name as device_model', 'serial_no',
                'estimated_cost', 'rs.name as status', 'repair_job_sheets.id as id',
                DB::raw('0 as whatsapp_notification'),
                'repair_job_sheets.created_at as created_at', 'service_type', 'rs.color as status_color',
                'bl.name as location', 'rs.is_completed_status', 'device.name as device');

        if (! auth()->user()->can('job_sheet.view_all')) {
            if (! $is_user_admin) {
                $user_id = auth()->user()->id;
                $job_sheets->where(function ($query) use ($user_id) {
                    $query->where('repair_job_sheets.service_staff', $user_id)
                        ->orWhere('repair_job_sheets.created_by', $user_id);
                });
            }
        }

        if (! empty(request()->is_cancelled == 1)) {

            if ($is_user_admin || auth()->user()->can('superadmin') || $role == 'IT DEV') {
                $job_sheets
                    ->where('rs.is_completed_status', 0)
                    ->where('rs.id', 24);
            }

            if ($role == 'Technician' || $role == 'Head of Technician') {
                $job_sheets
                    ->where(function ($query) use ($user_id) {
                        $query->where('repair_job_sheets.service_staff', $user_id);
                    })
                    ->whereIn('repair_job_sheets.location_id', $permitted_locations)
                    ->where('rs.id', 24);
            }

            if ($role == 'PIC Store' || $role == 'Head Store') {
                $job_sheets
                    ->whereIn('repair_job_sheets.location_id', $permitted_locations)
                    ->where('rs.id', 24);
            }
        }
        if (! empty(request()->is_pending)) {
            if ($is_user_admin || auth()->user()->can('superadmin') || $role == 'IT DEV') {
                $job_sheets->where('rs.is_completed_status', 0)->where('repair_job_sheets.service_type', '!=', 'asoris_apps')
                    ->where('rs.id', '!=', 24);
            }

            if ($role == 'Technician' || $role == 'Head of Technician') {
                $job_sheets->whereIn('repair_job_sheets.location_id', $permitted_locations)
                    ->where('rs.is_completed_status', 0)
                    ->where('rs.id', '!=', 24)
                    ->where(function ($query) use ($user_id) {
                        $query->where('repair_job_sheets.service_staff', $user_id)
                            ->orWhere('repair_job_sheets.created_by', $user_id);
                    })
                    ->where('repair_job_sheets.service_type', '!=', 'asoris_apps');
            }
            if ($role == 'PIC Store' || $role == 'Head Store') {
                $job_sheets->whereIn('repair_job_sheets.location_id', $permitted_locations)
                    ->where('rs.is_completed_status', 0)
                    ->where('rs.id', '!=', 24)
                    ->where('repair_job_sheets.service_type', '!=', 'asoris_apps');
            }
        }

        if (! empty(request()->is_transfered)) {

            if ($is_user_admin || auth()->user()->can('superadmin') || $role == 'IT DEV') {
                // Note: location_id_transfered column doesn't exist, skipping filter
                $job_sheets->where('rs.is_completed_status', 0)
                    ->where('repair_job_sheets.service_type', '!=', 'asoris_apps');
            }
            if ($role == 'Technician' || $role == 'Head of Technician') {
                $job_sheets->whereIn('repair_job_sheets.location_id', $permitted_locations)
                    ->where(function ($query) use ($user_id) {
                        $query->where('repair_job_sheets.service_staff', $user_id)
                            ->orWhere('repair_job_sheets.created_by', $user_id);
                    })
                    ->where('repair_job_sheets.service_type', '!=', 4);
            }

            if ($role == 'PIC Store' || $role == 'Head Store') {
                $job_sheets->whereIn('repair_job_sheets.location_id', $permitted_locations)
                    ->where('repair_job_sheets.service_type', '!=', 4);
            }

        }

        if (! empty(request()->repair_type)) {
            $job_sheets->where('rs.is_completed_status', 0);

            if ($role == 'Technician' || $role == 'Head of Technician') {
                $job_sheets
                    ->where(function ($query) use ($user_id) {
                        $query->where('repair_job_sheets.service_staff', $user_id);
                    })
                    // ->whereIn('repair_job_sheets.location_id_transfered', $permitted_locations)
                    ->WhereIn('repair_job_sheets.location_id', $permitted_locations)
                    ->where('repair_job_sheets.service_staff', $user_id)
                    ->where('repair_job_sheets.service_type', 4);
            }

            if ($role == 'PIC Store' || $role == 'Head Store') {
                $job_sheets
                    // ->whereIn('repair_job_sheets.location_id_transfered', $permitted_locations)
                    ->whereIn('repair_job_sheets.location_id', $permitted_locations)
                    ->whereRaw('repair_job_sheets.service_type = 4');

                // $job_sheets->OrWhereIn('repair_job_sheets.location_id', $permitted_locations)->where('repair_job_sheets.service_type', 4);
            }

            if ($role == 'Asoris Apps' || auth()->user()->can('superadmin') || $is_user_admin || $role == 'IT DEV') {
                $job_sheets->where('repair_job_sheets.service_type', 4);
            }

        }

        if (! empty(request()->is_final)) {
            if ($role == 'Asoris Apps' || auth()->user()->can('superadmin') || $is_user_admin || $role == 'IT DEV') {
                $job_sheets->where('rs.is_completed_status', 1);
            }
            if ($role == 'Technician' || $role == 'Head of Technician') {
                $job_sheets->whereIn('repair_job_sheets.location_id', $permitted_locations)
                    ->where(function ($query) use ($user_id) {
                        $query->where('repair_job_sheets.service_staff', $user_id)
                            ->orWhere('repair_job_sheets.created_by', $user_id);
                    })
                    ->where('rs.is_completed_status', 1);
            }

            if ($role == 'PIC Store' || $role == 'Head Store') {

                $job_sheets->whereIn('repair_job_sheets.location_id', $permitted_locations)
                    ->where('rs.is_completed_status', 1);
            }
        }

        if (! empty(request()->start_date) && ! empty(request()->end_date)) {
            $start = request()->start_date;
            $end = request()->end_date;
            $job_sheets->whereDate('repair_job_sheets.created_at', '>=', $start)
                ->whereDate('repair_job_sheets.created_at', '<=', $end);
        }

        $job_sheets->when(request()->filled('repair_model_id'), function ($query) {
            return $query->where('repair_job_sheets.device_model_id', request('repair_model_id'));
        })
            ->when(request()->filled('location_id'), function ($query) {
                return $query->where('repair_job_sheets.location_id', request('location_id'));
            })
            ->when(request()->filled('contact_id'), function ($query) {
                return $query->where('repair_job_sheets.contact_id', request('contact_id'));
            })
            ->when(request()->filled('technician'), function ($query) {
                return $query->where('repair_job_sheets.service_staff', request('technician'));
            })
            ->when(request()->filled('status_id'), function ($query) {
                return $query->where('repair_job_sheets.status_id', request('status_id'));
            });

        return $job_sheets;
    }

    /**
     * @throws Exception
     */
    public function jobsheetIndexDatatable($job_sheets): JsonResponse
    {
        return datatables()->eloquent($job_sheets)
            ->addColumn('action', function ($row) {
                $html = '<div class="btn-group">
                                <button class="btn btn-warning dropdown-toggle btn-xs" type="button"  data-toggle="dropdown" aria-expanded="false">
                                    '.__('messages.action').'
                                    <span class="caret"></span>
                                    <span class="sr-only">
                                    '.__('messages.action').'
                                    </span>
                                </button>';

                $html .= '<ul class="dropdown-menu dropdown-menu-left" role="menu">';

                if (auth()->user()->can('job_sheet.view_assigned') || auth()->user()->can('job_sheet.view_all') || auth()->user()->can('job_sheet.create')) {
                    $html .= '<li>
                                <a href="'.action([JobSheetController::class, 'show'], [$row->id]).'" class="cursor-pointer"><i class="fa fa-light fa-eye"></i> '.__('messages.view').'
                                </a>
                                </li>';
                }

                // --- transfer unit
                $html .= '<li>
                    <a data-href="'.action([JobSheetController::class, 'transferUnitLocation'], ['id' => $row->id]).'" class="cursor-pointer edit_job_sheet_status">
                        <i class="fa fa-light fa-truck"></i>
                        '.__('Transfer Unit').'
                    </a>
                </li>';

                if (auth()->user()->can('repair.create')) {
                    $html .= '<li>
                                    <a href="'.action([SellPosController::class, 'create']).'?sub_type=repair&job_sheet_id='.$row->id.'" class="cursor-pointer"><i class="fal fa fa-light fa-plus-circle"></i> '.__('repair::lang.add_invoice').'
                                    </a>
                                </li>';
                }

                if (auth()->user()->can('job_sheet.edit')) {
                    $html .= '<li>
                                    <a href="'.action([JobSheetController::class, 'edit'], [$row->id]).'" class="cursor-pointer edit_job_sheet"><i class="fa fa-light fa-edit"></i> '.__('messages.edit').'
                                    </a>
                                </li>';

                    $html .= '<li>
                                    <a href="'.action([JobSheetController::class, 'addParts'], [$row->id]).'" class="cursor-pointer">
                                        <i class="fal fa fa-light fa-toolbox"></i>
                                        '.__('repair::lang.add_parts').'
                                    </a>
                                </li>';

                    $html .= '<li>
                                    <a href="'.action([JobSheetController::class, 'getUploadDocs'], [$row->id]).'" class="cursor-pointer">
                                        <i class="fal fa fa-light fa-file-alt"></i>
                                        '.__('repair::lang.upload_docs').'
                                    </a>
                                </li>';
                }

                $html .= '<li>
                    <a href="'.action([JobSheetController::class, 'print'], [$row->id]).'" target="_blank"><i class="fa fa-light fa-print"></i> '.__('messages.print').'
                    </a>
                </li>';

                if (auth()->user()->can('job_sheet.create') || auth()->user()->can('job_sheet.edit')) {
                    $html .= '<li>
                                    <a data-href="'.action([JobSheetController::class, 'editStatus'], [$row->id]).'" class="cursor-pointer edit_job_sheet_status">
                                        <i class="fa fa-light fa-edit"></i>
                                        '.__('repair::lang.change_status').'
                                    </a>
                                </li>';
                }

                if (auth()->user()->can('job_sheet.delete')) {
                    $html .= '<li>
                        <a data-href="'.action([JobSheetController::class, 'destroy'], [$row->id]).'"  id="delete_job_sheet" class="cursor-pointer">
                            <i class="fal fa fa-light fa-trash"></i>
                            '.__('messages.delete').'
                        </a>
                    </li>';
                }

                $html .= '</ul>
                            </div>';

                return $html;
            })
            ->editColumn('delivery_date',
                '
                        @if($delivery_date)
                            {{@format_datetime($delivery_date)}}
                        @endif
                    '
            )
            ->editColumn('created_at',
                '
                    {{@format_datetime($created_at)}}
                    '
            )
            ->editColumn('service_type', function ($row) {
                return __('repair::lang.'.$row->service_type);
            })
            ->editColumn('estimated_cost', function ($row) {
                return '<span class="display_currency total-discount" data-currency_symbol="true" data-orig-value="'.$row->estimated_cost.'">'.$row->estimated_cost.'</span>';
            })
            ->editColumn('repair_no', function ($row) {
                $invoice_no = [];
                if ($row->invoices->count() > 0) {
                    foreach ($row->invoices as $key => $invoice) {
                        $invoice_no[] = $invoice->invoice_no;
                    }
                }

                $add_invoice = '';
                if (auth()->user()->can('repair.create')) {
                    $add_invoice = '<br><a href="'.action([SellPosController::class, 'create']).'?sub_type=repair&job_sheet_id='.$row->id.'" class="cursor-pointer" data-toggle="tooltip" title="'.__('repair::lang.add_invoice').'">
                        <i class="fal fa fa-light fa-plus-circle"></i>
                             </a>';
                }

                return implode(', ', $invoice_no).$add_invoice;
            })
            ->editColumn('status', function ($row) {
                return '<a data-href="'.action([JobSheetController::class, 'editStatus'], [$row->id]).'" class="edit_job_sheet_status cursor-pointer" data-orig-value="'.$row->status.'" data-status-name="'.$row->status.'">
                                <span class="label " style="background-color:'.$row->status_color.';" >
                                    '.$row->status.'
                                </span>
                            </a>
                        ';
            })
            ->editColumn('job_sheet_no', function ($row) {

                return '<a href="'.action([JobSheetController::class, 'edit'], ['job_sheet' => $row->id]).'" class="text-warning cursor-pointer" target="_blank">
                                '.$row->job_sheet_no.'
                            </a>';
            })
            ->editColumn('whatsapp', function ($row) {
                if ($row->whatsapp_notification == 1) {
                    return '<span class="badge bg-green text-white badge-success">Sent</span>';
                }

                if ($row->whatsapp_notification == 0) {
                    return '<span class="badge bg-red badge-danger">Not Sent</span>';
                }

                if ($row->whatsapp_notification == 3) {
                    return '<span class="badge bg-green text-white badge-success">Sent with API</span>';
                }

                return '<span class="badge text-white badge-success">Unknown</span>';
            })
            ->removeColumn('id')
            ->rawColumns(['whatsapp', 'job_sheet_no', 'action', 'repair_no', 'part_used', 'service_type', 'delivery_date', 'repair_no', 'status', 'estimated_cost', 'created_at'])
            ->toJson();
    }
}
