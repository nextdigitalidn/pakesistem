<?php

namespace Modules\Essentials\Services;

use App\User;
use App\Utils\ModuleUtil;
use Illuminate\Http\JsonResponse;
use Modules\Essentials\Entities\Shift;
use Yajra\DataTables\Exceptions\Exception;

class ShiftService
{
    protected ModuleUtil $moduleUtil;

    public function __construct()
    {
        $this->moduleUtil = (new ModuleUtil);
    }

    /**
     * @throws Exception
     */
    public function shiftIndexTable($business_id): JsonResponse
    {
        $shifts = Shift::where('essentials_shifts.business_id', $business_id)
            ->select([
                'id',
                'name',
                'type',
                'start_time',
                'end_time',
                'start_date',
                'end_date',
                'holidays',
            ]);

        return datatables()->eloquent($shifts)
            ->editColumn('start_time', function ($row) {
                return $this->moduleUtil->format_time($row->start_time);
            })
            ->editColumn('end_time', function ($row) {
                return $this->moduleUtil->format_time($row->end_time);
            })
            ->editColumn('start_date', function ($row) {
                return $this->moduleUtil->format_date($row->start_date);
            })
            ->editColumn('end_date', function ($row) {
                return $this->moduleUtil->format_date($row->end_date);
            })
            ->editColumn('type', function ($row) {
                return __('essentials::lang.'.$row->type);
            })
            ->editColumn('holidays', function ($row) {
                if (! empty($row->holidays)) {
                    $holidays = array_map(function ($item) {
                        return __('lang_v1.'.$item);
                    }, $row->holidays);

                    return implode(', ', $holidays);
                }

                return '-';
            })
            ->addColumn('action', function ($row) {
                return '<a style="color: white !important;" href="#" data-href="'.action('\Modules\Essentials\Http\Controllers\ShiftController@edit', [$row->id]).'" data-container="#edit_shift_modal" class="btn-modal  btn btn-xs btn-primary"><i class="fal fa fa-light fa-edit" aria-hidden="true"></i> '.__('messages.settings');

            })
            ->removeColumn('id')
            ->rawColumns(['action', 'type'])
            ->toJson();
    }

    public function editVariables($id, $business_id): array
    {
        $shift = Shift::where('business_id', $business_id)->findOrFail($id);
        $days = $this->moduleUtil->getDays();
        $employee = Shift::with(['employeeShift'])
            ->whereHas('employeeShift', function ($query) use ($shift) {
                $query->where('essentials_user_shifts.essentials_shift_id', $shift->id);
            })
            ->find($id);
        $employeeShifts = User::forDropdown($business_id, false);

        return [
            'shift' => $shift,
            'days' => $days,
            'employee' => $employee,
            'employee_shift' => $employeeShifts,
        ];
    }
}
