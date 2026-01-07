<?php

namespace Modules\Essentials\Utils;

use App\BusinessLocation;
use App\Transaction;
use App\User;
use App\Utils\ModuleUtil;
use App\Utils\Util;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\View;
use JetBrains\PhpStorm\ArrayShape;
use JsonException;
use Modules\Essentials\Entities\EssentialsAllowanceAndDeduction;
use Modules\Essentials\Entities\EssentialsAttendance;
use Modules\Essentials\Entities\EssentialsLeave;
use Modules\Essentials\Entities\EssentialsUserShift;
use Modules\Essentials\Entities\Shift;
use Modules\Essentials\Services\AttendanceService;

class EssentialsUtil extends Util
{
    protected ModuleUtil $moduleUtil;

    protected AttendanceService $attendanceService;

    public function __construct(ModuleUtil $moduleUtil)
    {
        $this->moduleUtil = $moduleUtil;
        $this->attendanceService = (new AttendanceService);
    }

    /**
     * Function to calculate total work duration of a user for a period of time
     *
     * @param  string  $unit
     * @param  int  $user_id
     * @param  int  $business_id
     * @param  int  $start_date  = null
     * @param  int  $end_date  = null
     */
    public function getTotalWorkDuration(
        $unit,
        $user_id,
        $business_id,
        $start_date = null,
        $end_date = null
    ) {
        $total_work_duration = 0;
        if ($unit == 'hour') {
            $query = EssentialsAttendance::where('business_id', $business_id)
                ->where('user_id', $user_id)
                ->whereNotNull('clock_out_time');

            if (! empty($start_date) && ! empty($end_date)) {
                $query->whereDate('clock_in_time', '>=', $start_date)
                    ->whereDate('clock_in_time', '<=', $end_date);
            }

            $minutes_sum = $query->select(DB::raw('SUM(TIMESTAMPDIFF(MINUTE, clock_in_time, clock_out_time)) as total_minutes'))->first();
            $total_work_duration = ! empty($minutes_sum->total_minutes) ? $minutes_sum->total_minutes / 60 : 0;
        }

        return __('essentials::lang.work_duration_hour', ['duration' => number_format($total_work_duration, 2)]);
    }

    /**
     * Parses month and year from date
     *
     * @param  string  $month_year
     */
    public function getDateFromMonthYear($month_year)
    {
        $month_year_arr = explode('/', $month_year);
        $month = $month_year_arr[0];
        $year = $month_year_arr[1];

        $transaction_date = $year.'-'.$month.'-01';

        return $transaction_date;
    }

    /**
     * Retrieves all allowances and deductions of an employeee
     *
     * @param  string|null  $start_date  = null
     * @param  string|null  $end_date  = null
     */
    public function getEmployeeAllowancesAndDeductions(int $business_id, int $user_id, ?string $start_date = null, ?string $end_date = null): array|Collection|\Illuminate\Support\Collection
    {
        $query = EssentialsAllowanceAndDeduction::join('essentials_user_allowance_and_deductions as euad', 'euad.allowance_deduction_id', '=', 'essentials_allowances_and_deductions.id')
            ->where('business_id', $business_id)
            ->where('euad.user_id', $user_id);

        // Filter if applicable one
        if (! empty($start_date) && ! empty($end_date)) {
            $query->where(function ($q) use ($start_date, $end_date) {
                $q->whereNull('applicable_date')
                    ->orWhereBetween('applicable_date', [$start_date, $end_date]);
            });
        }

        return $query->get();
    }

    /**
     * Validates user clock in and returns available shift id
     */
    public function checkUserShift($user_id, $settings, $clock_in_time = null)
    {
        $shift_id = null;
        $shift_date = ! empty($clock_in_time) ? \Carbon::parse($clock_in_time) : \Carbon::now();
        $shift_datetime = $shift_date->format('Y-m-d');
        $day_string = strtolower($shift_date->format('l'));
        $grace_before_checkin = ! empty($settings['grace_before_checkin']) ? (int) $settings['grace_before_checkin'] : 0;
        $grace_after_checkin = ! empty($settings['grace_after_checkin']) ? (int) $settings['grace_after_checkin'] : 0;
        $clock_in_start = ! empty($clock_in_time) ? \Carbon::parse($clock_in_time)->subMinutes($grace_before_checkin) : \Carbon::now()->subMinutes($grace_before_checkin);
        $clock_in_end = ! empty($clock_in_time) ? \Carbon::parse($clock_in_time)->addMinutes($grace_after_checkin) : \Carbon::now()->addMinutes($grace_after_checkin);
        // return  'Grace time before clockin '. $shift->start_time.' user clockin  '. $dateFortmat;

        $user_shifts = EssentialsUserShift::join('essentials_shifts as s', 's.id', '=', 'essentials_user_shifts.essentials_shift_id')
            ->where('user_id', $user_id)
            ->where('s.start_date', '<=', $shift_datetime)
            ->where('s.end_date', '>=', $shift_datetime)
            /*   ->where(function ($q) use ($shift_datetime) {
                   $q->whereNull('s.end_date')
                       ->orWhere('s.end_date', '>=', $shift_datetime);
               })*/
            ->select('essentials_user_shifts.*', 's.holidays', 's.start_time', 's.end_time', 's.type')
            ->get();

        $data = null;
        foreach ($user_shifts as $shift) {
            $holidays = json_decode($shift->holidays, true);
            $clockTimeBeforeWork = !empty($shift->start_time) ? \Carbon::parse($shift->start_time)->subMinutes($grace_before_checkin) : null;
            // -- try do logic in here validate user clockin
            $captureTimeUser = $shift && $shift->end_time && $clockTimeBeforeWork
                ? \Carbon::now()->between($clockTimeBeforeWork, \Carbon::parse($shift->end_time))
                : false;
            // check if holiday
            if (is_array($holidays) && in_array($day_string, $holidays)) {
                $data = ['holidays' => $holidays, 'day_string' => $day_string];
            }

            if ((! empty($shift->start_time) && $captureTimeUser || $shift->type == 'fixed_shift')) {

                $validateTime = !empty($shift->start_time) ? \Carbon::parse($shift->start_time)->lt(\Carbon::now()) : false;
                $lateTime = 0;
                if ($validateTime) {
                    $lateTime = \Carbon::parse($shift->start_time)->diffInMinutes(\Carbon::now());
                }
                $isStart = $captureTimeUser;
                $data = ['late_time' => $lateTime,
                    'holidays' => $holidays,
                    'day_string' => $day_string,
                    'is_start' => $isStart,
                    'shift_type' => 'fixed_shift',
                    'shift_id' => $shift->essentials_shift_id,
                ];
            } else {
                $data = ['late_time' => 0,
                    'holidays' => $holidays,
                    'day_string' => $day_string,
                    'is_start' => true,
                    'shift_type' => 'flexible_shift',
                    'shift_id' => $shift->essentials_shift_id,
                ];
            }
        }

        return $data;
    }

    /**
     * Validates user clock out
     */
    public function canClockOut($clock_in, $settings, $clock_out_time = null): bool
    {
        $shift = Shift::find($clock_in->essentials_shift_id);
        if (empty($shift->end_time)) {
            return true;
        }

        $grace_before_checkout = ! empty($settings['grace_before_checkout']) ? (int) $settings['grace_before_checkout'] : 0;
        $grace_after_checkout = ! empty($settings['grace_after_checkout']) ? (int) $settings['grace_after_checkout'] : 0;
        $clock_out_start = empty($clock_out_time) ? \Carbon::now()->subMinutes($grace_before_checkout) : \Carbon::parse($clock_out_time)->subMinutes($grace_before_checkout);
        $clock_out_end = empty($clock_out_time) ? \Carbon::now()->addMinutes($grace_after_checkout) : \Carbon::parse($clock_out_time)->addMinutes($grace_after_checkout);
        $clockTimeBeforeWork = \Carbon::parse($shift->end_time)->subMinutes($grace_before_checkout);
        $clockTimeAfterWork = \Carbon::parse($shift->end_time)->addMinutes($grace_after_checkout);
        $captureTimeUser = \Carbon::parse(\Carbon::now())->between($clockTimeBeforeWork, $clockTimeAfterWork);

        return $captureTimeUser || $shift->type == 'flexible_shift';
    }

    /**
     * @return array|null
     */
    //  #[ArrayShape(['success' => "false", 'msg' => "mixed", 'type' => "string"])]
    public function clockin($data, $essentials_settings)
    {
        try {
            $clock_in_time = is_object($data['clock_in_time']) ? $data['clock_in_time']->toDateTimeString() : $data['clock_in_time'];
            $shift = $this->checkUserShift($data['user_id'], $essentials_settings, $clock_in_time);
            $latitude = !empty($data['latitude']) ? substr($data['latitude'], 0, 6) : '';
            $longitude = !empty($data['longitude']) ? substr($data['longitude'], 0, 6) : '';
            $permittedLocation = auth()->user()->permitted_locations($data['business_id']);
            $exists = [];
            $checkUserLocation = [];
            $permissionLocation = [];

            if (! $shift) {
                return ['success' => false,
                    'msg' => __('Tidak ada shift'),
                    'type' => 'clock_in',
                ];
            }

            if ($shift['shift_type'] == 'fixed_shift') {
                $exists = BusinessLocation::where('business_id', $data['business_id'])
                    ->where('lat', 'LIKE', '%'.$latitude.'%')
                    ->where('lang', 'LIKE', '%'.$longitude.'%')
                    ->exists();

                $checkUserLocation = BusinessLocation::where('business_id', $data['business_id'])
                    ->where('lat', 'LIKE', '%'.$latitude.'%')
                    ->where('lang', 'LIKE', '%'.$longitude.'%');
            }

            if ($permittedLocation != 'all') {
                $checkUserLocation->where(function ($query) use ($permittedLocation) {
                    $query->whereIn('id', $permittedLocation);
                });
            }

            if ($shift['shift_type'] == 'fixed_shift') {
                $permissionLocation = $checkUserLocation->exists();
            }

            if (! $exists && $shift['shift_type'] == 'fixed_shift') {
                return [
                    'success' => false,
                    'msg' => __('Diluar jangkauan untuk absensi silahkan coba lagi 😓'),
                ];
            }

            if (! $permissionLocation && $shift['shift_type'] == 'fixed_shift') {
                $storeAssigned = BusinessLocation::whereIn('id', $permittedLocation)
                    ->get();
                $shiftStore = View::make('essentials::attendance.avail_store_assigned')
                    ->with(compact('storeAssigned'))
                    ->render();

                return ['success' => false,
                    'msg' => __('essentials::lang.not_assign_to_store'),
                    'type' => 'clock_in',
                    'shift_details' => $shiftStore,
                ];
            }

            // -- validate user if have leaves
            if (is_array($shift['holidays']) && in_array($shift['day_string'], $shift['holidays'])) {
                return ['success' => false,
                    'msg' => __('Hari ini jadwal libur'),
                    'type' => 'clock_in',
                ];
            } /*else {
                return ['success' => false,
                    'msg' => __("Saat ini tidak ada jadwal kerja atau waktu minimal untuk absensi hari ini belum dimulai"),
                    'type' => 'clock_in',
                ];
            }*/

            /*if (!$shift['is_start'] && $shift['shift_type'] != 'fixed_shift') {
                $available_shifts = $this->getAllAvailableShiftsForGivenUser($data['business_id'], $data['user_id']);

                $available_shifts_html = View::make('essentials::attendance.avail_shifts')
                    ->with(compact('available_shifts'))
                    ->render();

                return ['success' => false,
                    'msg' => __("essentials::lang.shift_not_allocated"),
                    'type' => 'clock_in',
                    'shift_details' => $available_shifts_html
                ];
            }*/

            if (! $shift['is_start'] && $shift['shift_type'] == 'fixed_shift') {
                $available_shifts = $this->getAllAvailableShiftsForGivenUser($data['business_id'], $data['user_id']);

                $available_shifts_html = View::make('essentials::attendance.avail_shifts')
                    ->with(compact('available_shifts'))
                    ->render();

                return ['success' => false,
                    'msg' => __('essentials::lang.shift_not_allocated'),
                    'type' => 'clock_in',
                    'shift_details' => $available_shifts_html,
                ];
            }
            $data['late'] = 0;

            $data['essentials_shift_id'] = $shift['shift_id'];

            if ($shift['late_time'] > 0 && $shift['shift_type'] == 'fixed_shift') {
                $cutOffDay = \Carbon::parse(\Carbon::now());
                $dateOff = $cutOffDay->format('d');
                $data['is_late'] = 1;
                //  $data['late'] = $shift['late_time'] * 1000;
                if ($shift['late_time'] >= 6 && $shift['late_time'] <= 10) {
                    $data['late'] = 10000;
                } elseif ($shift['late_time'] >= 11 && $shift['late_time'] <= 20) {
                    $data['late'] = 20000;
                } elseif ($shift['late_time'] >= 21) {
                    $data['late'] = 50000;
                }

                $business_id = request()->session()->get('user.business_id');
                $input['business_id'] = $business_id;
                $input['type'] = 'deduction';
                $input['amount'] = $this->moduleUtil->num_uf($data['late']);
                // -- Add cutoff date denda absen
                if ($dateOff >= 25) {
                    $input['description'] = 'Denda Absen CutOff';
                    $input['applicable_date'] = date('Y-m-d', strtotime('+1 month'));
                } else {
                    $input['applicable_date'] = date('Y-m-d');
                    $input['description'] = 'Denda Absen';
                }
                $allowance = EssentialsAllowanceAndDeduction::create($input);
                $allowance->employees()->sync(auth()->user()->id);
            }

            $count = EssentialsAttendance::where('business_id', $data['business_id'])
                ->where('user_id', $data['user_id'])
                ->whereNull('clock_out_time')
                ->count();
            if ($count == 0) {
                EssentialsAttendance::create($data);
                $validate_late = $data;
                $shift_info = Shift::getGivenShiftInfo($data['business_id'], $shift['shift_id']);
                try {
                    $current_shift_html = View::make('essentials::attendance.current_shift')
                        ->with(compact('shift_info'))
                        ->with(compact('validate_late'))
                        ->render();
                    $output = ['success' => true,
                        'msg' => __('essentials::lang.clock_in_success'),
                        'type' => 'clock_in',
                        'current_shift' => $current_shift_html,
                    ];
                } catch (\Exception $th) {
                    // throw $th;
                    $output = ['success' => false,
                        'msg' => $th->getMessage().$th->getFile().$th->getLine(),
                        'type' => 'clock_in',
                    ];
                }

            } else {
                $output = ['success' => false,
                    'msg' => __('essentials::lang.already_clocked_in'),
                    'type' => 'clock_in',
                ];
            }

            return $output;
        } catch (\Exception $th) {
            return ['success' => false,
                'msg' => __('messages.something_went_wrong'),
                'type' => 'clock_in',
            ];
        }
    }

    // #[ArrayShape(['success' => "false", 'msg' => "mixed", 'type' => "string"])]
    public function clockout($data, $essentials_settings): array
    {

        // Get clock in
        $clock_in = EssentialsAttendance::where('business_id', $data['business_id'])
            ->where('user_id', $data['user_id'])
            ->whereNull('clock_out_time')
            ->first();
        $clock_out_time = is_object($data['clock_out_time']) ? $data['clock_out_time']->toDateTimeString() : $data['clock_out_time'];

        if (! empty($clock_in)) {
            $can_clockout = $this->canClockOut($clock_in, $essentials_settings, $clock_out_time);
            if (! $can_clockout) {
                $output = ['success' => false,
                    'msg' => __('essentials::lang.shift_not_over'),
                    'type' => 'clock_out',
                ];

                return $output;
            }

            $clock_in->clock_out_time = $data['clock_out_time'];
            $clock_in->clock_out_note = $data['clock_out_note'];
            $clock_in->clock_out_location = $data['clock_out_location'] ?? '';
            $clock_in->save();

            $output = ['success' => true,
                'msg' => __('essentials::lang.clock_out_success'),
                'type' => 'clock_out',
            ];
        } else {
            $output = ['success' => false,
                'msg' => __('essentials::lang.not_clocked_in'),
                'type' => 'clock_out',
            ];
        }

        return $output;
    }

    public function getAllAvailableShiftsForGivenUser($business_id, $user_id): array|Collection|\Illuminate\Support\Collection
    {
        return EssentialsUserShift::join('essentials_shifts as s', 's.id', '=',
            'essentials_user_shifts.essentials_shift_id')
            ->where('user_id', $user_id)
            ->where('s.business_id', $business_id)
            ->whereDate('s.start_date', '<=', \Carbon::today())
            ->whereDate('s.end_date', '>=', \Carbon::today())
            ->select('s.start_date', 's.end_date',
                's.name', 's.type', 's.start_time', 's.end_time', 's.holidays')
            ->get();
    }

    /**
     * get total leaves of and employee for given date
     */
    public function getTotalLeavesForGivenDateOfAnEmployee(int $business_id, int $employee_id, string $start_date, string $end_date): int
    {
        $leaves = EssentialsLeave::where('business_id', $business_id)
            ->where('user_id', $employee_id)
            ->whereDate('start_date', '>=', $start_date)
            ->whereDate('end_date', '<=', $end_date)
            ->get();

        $total_leaves = 0;
        foreach ($leaves as $key => $leave) {
            $start_date = \Carbon::parse($leave->start_date);
            $end_date = \Carbon::parse($leave->end_date);

            $diff = $start_date->diffInDays($end_date);
            $diff++;
            $total_leaves += $diff;
        }

        return $total_leaves;
    }

    public function getTotalDaysWorkedForGivenDateOfAnEmployee($business_id, $employee_id, $start_date, $end_date): int
    {
        $attendances = EssentialsAttendance::where('business_id', $business_id)
            ->where('user_id', $employee_id)
            ->whereNotNull('clock_out_time')
            ->whereDate('clock_in_time', '>=', $start_date)
            ->whereDate('clock_in_time', '<=', $end_date)
            ->get()
            ->groupBy(function ($attendance, $key) {
                return \Carbon::parse($attendance->clock_in_time)->format('Y-m-d');
            });

        return count($attendances);
    }

    public function getPayrollQuery(int $business_id): Builder|\Illuminate\Database\Query\Builder|Transaction
    {
        return Transaction::where('transactions.business_id', $business_id)
            ->where('type', 'payroll')
            ->join('users as u', 'u.id', '=', 'transactions.expense_for')
            ->leftJoin('categories as dept', 'u.essentials_department_id', '=', 'dept.id')
            ->leftJoin('categories as dsgn', 'u.essentials_designation_id', '=', 'dsgn.id')
            ->leftJoin('essentials_payroll_group_transactions as epgt', 'transactions.id', '=', 'epgt.transaction_id')
            ->select([
                'transactions.id',
                DB::raw("CONCAT(COALESCE(u.surname, ''), ' ', COALESCE(u.first_name, ''), ' ', COALESCE(u.last_name, '')) as user"),
                'final_total',
                'transaction_date',
                'ref_no',
                'transactions.payment_status',
                'dept.name as department',
                'dsgn.name as designation',
                'epgt.payroll_group_id',
            ]);
    }

    /**
     * @throws JsonException
     */
    public function getEssentialsSettings()
    {
        $settings = request()->session()->get('business.essentials_settings');

        return ! empty($settings) ? json_decode($settings, true, 512, JSON_THROW_ON_ERROR) : [];
    }
}
