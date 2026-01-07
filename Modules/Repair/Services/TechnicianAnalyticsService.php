<?php

namespace Modules\Repair\Services;

use Illuminate\Support\Facades\DB;
use Modules\Repair\Entities\JobSheet;

class TechnicianAnalyticsService
{
    public function getTechnicianPerformancePerBranch($business_id, $start_date, $end_date)
    {
        return JobSheet::where('repair_job_sheets.business_id', $business_id)
            ->whereBetween('repair_job_sheets.created_at', [$start_date.' 00:00:00', $end_date.' 23:59:59'])
            ->whereNotNull('repair_job_sheets.service_staff') // Filter null technician
            ->join('business_locations as bl', 'repair_job_sheets.location_id', '=', 'bl.id')
            ->join('users as u', 'repair_job_sheets.service_staff', '=', 'u.id')
            ->select(
                'bl.name as branch_name',
                DB::raw('CONCAT(u.first_name, " ", IFNULL(u.last_name, "")) as technician_name'),
                DB::raw('COUNT(*) as total_jobs')
            )
            ->groupBy('bl.id', 'bl.name', 'u.id', 'technician_name')
            ->orderBy('bl.name')
            ->orderByDesc('total_jobs')
            ->get()
            ->groupBy('branch_name');
    }
}
