<?php

namespace Modules\Commissions\Services;

use App\Transaction;
use App\Utils\Util;
use Illuminate\Support\Facades\DB;
use Modules\Repair\Entities\JobSheet;

class DashboardServices
{
    public Util $util;

    public function __construct(Util $util)
    {
        $this->util = $util;
    }

    public function dashboardCount(): array
    {
        $start = request()->start;
        $end = request()->end;
        $location_id = request()->location_id;
        $business_id = request()->session()->get('user.business_id');
        $countJobsheet = $this->getTotalDeviceRepaired($location_id, $start, $end);
        $getTotalJobsheet = $this->getTotalRepairStore($location_id, $start, $end);
        $getTotalInvoice = $this->getInvoiceTotal($business_id, $start, $end, $location_id);

        $output['total_invoice'] = $getTotalInvoice;

        foreach ($getTotalJobsheet as $key) {
            $output['total_device_pending'] = $key->pending;
            $output['total_device_completed'] = $key->finish;
        }

        $output['total_device_repaired'] = $countJobsheet;

        return $output;
    }

    public function getInvoiceTotal($business_id, $start, $end, $location_id): int
    {
        $invoice = Transaction::where('business_id', $business_id)->where('status', 'final');
        if (empty($location_id)) {
            $invoice
                ->whereDate('created_at', '>=', $start)
                ->whereDate('created_at', '<=', $end);
        }

        if (! empty($location_id)) {
            $invoice
                ->whereDate('created_at', '>=', $start)
                ->whereDate('created_at', '<=', $end)
                ->where('location_id', $location_id);
        }

        if (! $this->util->is_admin(auth()->user())) {
            $invoice->where('created_by', auth()->user()->id);
        }

        return $invoice->count();
    }

    public function getTotalDeviceRepaired($location_id, $start, $end): int
    {
        $countDevices = JobSheet::selectRaw('repair_job_sheets.id as total_devices')
            ->join(
                'repair_statuses as rs',
                'repair_job_sheets.status_id',
                '=',
                'rs.id'
            ); /* ->where('rs.is_completed_status', 1) */

        if (empty($location_id)) {
            $countDevices
                ->whereDate('repair_job_sheets.created_at', '>=', $start)
                ->whereDate('repair_job_sheets.created_at', '<=', $end);

        }

        if (! empty($location_id)) {
            $countDevices
                ->whereDate('repair_job_sheets.created_at', '>=', $start)
                ->whereDate('repair_job_sheets.created_at', '<=', $end)
                ->where('repair_job_sheets.location_id', $location_id);
        }

        if (! $this->util->is_admin(auth()->user())) {
            $countDevices->where('service_staff', auth()->user()->id);
        }

        return $countDevices->count();
    }

    public function getTotalRepairStore($location_id, $start, $end)
    {
        $jobsheetFinish = JobSheet::join(
            'repair_statuses as rs',
            'repair_job_sheets.status_id',
            '=',
            'rs.id'
        )
            ->whereNotNull('repair_job_sheets.service_staff')
            ->select(
                DB::raw('COUNT( CASE WHEN rs.is_completed_status = 1 THEN 0 END ) AS finish'),
                DB::raw('COUNT( CASE WHEN rs.is_completed_status != 1 AND NOT rs.NAME LIKE "%Batal%" THEN 0 END ) AS pending')
                // DB::raw('COUNT( CASE WHEN rs.is_completed_status != 1 AND NOT rs.id THEN 0 END ) AS pending')
            );
        if (empty($location_id)) {
            $jobsheetFinish
                ->whereDate('repair_job_sheets.created_at', '>=', $start)
                ->whereDate('repair_job_sheets.created_at', '<=', $end);

        }

        if (! empty($location_id)) {
            $jobsheetFinish
                ->whereDate('repair_job_sheets.created_at', '>=', $start)
                ->whereDate('repair_job_sheets.created_at', '<=', $end)
                ->where('repair_job_sheets.location_id', $location_id);
        }

        if (! $this->util->is_admin(auth()->user())) {
            $jobsheetFinish->where('service_staff', auth()->user()->id);
        }

        return $jobsheetFinish->get();
    }
}
