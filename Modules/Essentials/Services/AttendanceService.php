<?php

namespace Modules\Essentials\Services;

use App\User;
use App\Utils\ModuleUtil;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Modules\Essentials\Entities\EssentialsAttendance;
use Modules\Essentials\Entities\EssentialsLeave;
use Random\RandomException;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Exceptions\Exception;

class AttendanceService
{
    protected ModuleUtil $moduleUtil;

    public function __construct()
    {
        $this->moduleUtil = (new ModuleUtil);
    }

    public function attendanceIndexQuery($business_id): Builder
    {
        $can_crud_all_attendance = auth()->user()->can('essentials.crud_all_attendance');
        $can_view_own_attendance = auth()->user()->can('essentials.view_own_attendance');

        if (! $can_crud_all_attendance && ! $can_view_own_attendance) {
            abort(403, 'Unauthorized action.');
        }

        $attendance = EssentialsAttendance::query()
            ->with(['employee:id,surname,username,first_name,last_name', 'shift', 'employeeAllowanceDeduction'])
            ->where('essentials_attendances.business_id', $business_id)
            ->select([
                'essentials_attendances.user_id',
                'essentials_shift_id',
                'essentials_attendances.id',
                'clock_in_time',
                'clock_out_time',
                'clock_in_note',
                'clock_out_note',
                'is_late',
                'late',
                'ip_address',
                'picture',
                DB::raw('DATE(clock_in_time) as date'),
                'clock_in_location', 'clock_out_location',
            ])
            ->groupBy('essentials_attendances.id');

        $permitted_locations = auth()->user()->permitted_locations();

        if ($permitted_locations != 'all') {
            $permitted_locations_array = [];
            foreach ($permitted_locations as $loc_id) {
                $permitted_locations_array[] = 'location.'.$loc_id;
            }
            $permission_ids = Permission::whereIn('name', $permitted_locations_array)
                ->pluck('id');
            $attendance
                ->join('users as u', 'u.id', '=', 'essentials_attendances.user_id')
                ->join('model_has_permissions as mhp', 'mhp.model_id', '=', 'u.id')->whereIn('mhp.permission_id', $permission_ids);
        }

        if (! empty(request()->input('employee_id'))) {
            $attendance->where('essentials_attendances.user_id', request()->input('employee_id'));
        }

        if (! empty(request()->input('attendance_status'))) {
            $attendance->where('essentials_attendances.is_late', request()->input('attendance_status'));
        }

        if (! empty(request()->start_date) && ! empty(request()->end_date)) {
            $start = request()->start_date;
            $end = request()->end_date;
            $attendance->whereDate('clock_in_time', '>=', $start)
                ->whereDate('clock_in_time', '<=', $end);
        }

        if (! $can_crud_all_attendance && $can_view_own_attendance) {
            $attendance->where('essentials_attendances.user_id', auth()->user()->id);
        }

        return $attendance;
    }

    /**
     * @throws Exception
     */
    public function attendanceIndexTable($attendance): JsonResponse
    {
        return datatables()->eloquent($attendance)
            ->editColumn('action', function ($row) {
                return view('essentials::attendance.partials.datatables.attendance.action', compact(
                    'row'
                ))
                    ->render();
            })
            ->editColumn('work_duration', function ($row) {
                $clock_in = \Carbon::parse($row->clock_in_time);
                if (! empty($row->clock_out_time)) {
                    $clock_out = \Carbon::parse($row->clock_out_time);
                } else {
                    $clock_out = \Carbon::now();
                }

                $duration = $clock_in->diffForHumans($clock_out, true, true, 2);
                return '<span style="white-space: nowrap; font-size: 11px;">'.$duration.'</span>';
            })
            ->editColumn('late', function ($row) {
                $amount = collect($row->employeeAllowanceDeduction)
                    ->where('applicable_date', $row->date)->pluck('amount')->first();

                $formatted = $this->moduleUtil->num_f((float) $amount, true);
                return '<span style="font-size: 11px;">'.$formatted.'</span>';
            })
            ->editColumn('picture', function ($row) {
                $html = '<div style="text-align: center; padding: 2px;">';
                if (empty($row->picture)) {
                    $html .= '<img src="'.asset('images/avatar_default.svg').'" class="ava" alt="User Image" style="width: 30px; height: 30px; border-radius: 50%;">';
                } else {
                    $html .= '<img src="'.trim(Storage::disk('attendance')->url($row->picture)).'" class="ava" alt="User Image" style="width: 30px; height: 30px; border-radius: 50%; cursor: pointer;" onclick="window.open(this.src, \'_blank\')">';
                }
                $html .= '</div>';

                return $html;
            })
            ->editColumn('clock_in', function ($row) {
                $html = '<div style="line-height: 1.2; padding: 2px 0;">';
                $html .= '<div style="font-size: 10px; font-weight: 600; margin-bottom: 2px;">';
                $html .= '<i class="fa fa-sign-in" style="color: #28a745; font-size: 11px; margin-right: 5px; vertical-align: middle;"></i>';
                $html .= $this->moduleUtil->format_date($row->clock_in_time, true);
                $html .= '</div>';
                if (! empty($row->clock_in_location)) {
                    $html .= '<div style="font-size: 8px; color: #6c757d; margin-top: 1px;" title="'.$row->clock_in_location.'">';
                    $html .= '<i class="fa fa-map-marker" style="font-size: 7px;"></i> '.mb_substr($row->clock_in_location, 0, 20);
                    if (mb_strlen($row->clock_in_location) > 20) {
                        $html .= '...';
                    }
                    $html .= '</div>';
                }

                if (! empty($row->clock_in_note)) {
                    $html .= '<div style="font-size: 8px; color: #17a2b8; margin-top: 1px;" title="'.$row->clock_in_note.'">';
                    $html .= '<i class="fa fa-comment" style="font-size: 7px;"></i> '.mb_substr($row->clock_in_note, 0, 18);
                    if (mb_strlen($row->clock_in_note) > 18) {
                        $html .= '...';
                    }
                    $html .= '</div>';
                }
                $html .= '</div>';

                return $html;
            })
            ->editColumn('clock_out', function ($row) {
                if (empty($row->clock_out_time)) {
                    return '<span class="text-muted" style="font-size: 10px;">-</span>';
                }
                $html = '<div style="line-height: 1.2; padding: 2px 0;">';
                $html .= '<div style="font-size: 10px; font-weight: 600; margin-bottom: 2px;">';
                $html .= '<i class="fa fa-sign-out" style="color: #dc3545; font-size: 11px; margin-right: 5px; vertical-align: middle;"></i>';
                $html .= $this->moduleUtil->format_date($row->clock_out_time, true);
                $html .= '</div>';
                if (! empty($row->clock_out_location)) {
                    $html .= '<div style="font-size: 8px; color: #6c757d; margin-top: 1px;" title="'.$row->clock_out_location.'">';
                    $html .= '<i class="fa fa-map-marker" style="font-size: 7px;"></i> '.mb_substr($row->clock_out_location, 0, 20);
                    if (mb_strlen($row->clock_out_location) > 20) {
                        $html .= '...';
                    }
                    $html .= '</div>';
                }

                if (! empty($row->clock_out_note)) {
                    $html .= '<div style="font-size: 8px; color: #17a2b8; margin-top: 1px;" title="'.$row->clock_out_note.'">';
                    $html .= '<i class="fa fa-comment" style="font-size: 7px;"></i> '.mb_substr($row->clock_out_note, 0, 18);
                    if (mb_strlen($row->clock_out_note) > 18) {
                        $html .= '...';
                    }
                    $html .= '</div>';
                }
                $html .= '</div>';

                return $html;
            })
            ->editColumn('user', function ($row) {
                return '<span style="font-size: 11px;">'.$row->employee->first_name.' '.$row->employee->last_name.'</span>';
            })
            ->editColumn('shift_name', function ($row) {
                return '<span style="font-size: 11px;">'.($row->shift->name ?? '-').'</span>';
            })
            ->editColumn('date', function ($row) {
                return '<span style="font-size: 10px; white-space: nowrap;">'.$this->moduleUtil->format_date($row->date).'</span>';
            })
            ->editColumn('attendance_status', function ($row) {
                $status = is_null($row->is_late) ? '<span class="text-green" style="font-size: 10px;">Tidak Telat</span>' : '<span class="text-red" style="font-size: 10px;">Telat</span>';
                return $status;
            })
            ->editColumn('ip_address', function ($row) {
                return '<span style="font-size: 10px; font-family: monospace;">'.($row->ip_address ?? '-').'</span>';
            })
            ->rawColumns(['action', 'clock_in', 'work_duration', 'clock_out', 'picture', 'user', 'shift_name', 'attendance_status', 'ip_address'])
            ->filterColumn('user', function ($query, $keyword) {
                $query->whereHas('employee', function ($query) use ($keyword) {
                    $query->whereAny([
                        'users.first_name',
                        'users.last_name',
                    ], 'LIKE', "%$keyword%"
                    );
                });
            })
            ->filterColumn('shift_name', function ($query, $keyword) {
                $query->whereHas('shift', function ($query) use ($keyword) {
                    $query->whereAny([
                        'essentials_shifts.name',
                    ], 'LIKE', "%$keyword%"
                    );
                });
            })
            ->toJson();
    }

    public function clockInIndex($business_id): Model|Builder|EssentialsAttendance|\Illuminate\Database\Query\Builder|null
    {
        return EssentialsAttendance::where('business_id', $business_id)
            ->where('user_id', auth()->user()->id)
            ->whereNull('clock_out_time')
            ->first();
    }

    public function getEmployees($business_id): mixed
    {
        return User::forDropdown($business_id, false);
    }

    public function createAttendanceManual($attendance, $business_id): Model|EssentialsAttendance
    {
        $ip_address = $this->moduleUtil->getUserIpAddr();
        if (! empty($attendance)) {
            foreach ($attendance as $user_id => $value) {
                $data = [
                    'business_id' => $business_id,
                    'user_id' => $user_id,
                ];

                if (! empty($value['clock_in_time'])) {
                    $data['clock_in_time'] = $this->moduleUtil->uf_date($value['clock_in_time'], true);
                }
                if (! empty($value['id'])) {
                    $data['id'] = $value['id'];
                }
                $results = EssentialsAttendance::updateOrCreate(
                    $data,
                    [
                        'clock_out_time' => ! empty($value['clock_out_time']) ? $this->moduleUtil->uf_date($value['clock_out_time'], true) : null,
                        'ip_address' => ! empty($value['ip_address']) ? $value['ip_address'] : $ip_address,
                        'clock_in_note' => $value['clock_in_note'],
                        'clock_out_note' => $value['clock_out_note'],
                        'essentials_shift_id' => $value['essentials_shift_id'],
                    ]
                );
            }
        }

        return $results;
    }

    public function checkLeaveEmployee($userId, $startDate): bool
    {
        return EssentialsLeave::where('user_id', $userId)
            ->whereDate('start_date', '=', $startDate)
            ->exists();
    }

    /**
     * @throws RandomException
     */
    public function generateRandomIPAddress(): string
    {
        $ip = '';
        for ($i = 0; $i < 4; $i++) {
            $ip .= random_int(0, 255);
            if ($i < 3) {
                $ip .= '.';
            }
        }

        return $ip;
    }
}
