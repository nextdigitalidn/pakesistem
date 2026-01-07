<?php

namespace Modules\Connector\Http\Controllers\Api\Crm;

use App\Utils\ModuleUtil;
use App\Utils\Util;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Connector\Http\Controllers\Api\ApiController;
use Modules\Connector\Transformers\CommonResource;
use Modules\Crm\Utils\CrmUtil;

class FollowUpController extends ApiController
{
    protected ?ModuleUtil $moduleUtil;

    protected ?Util $commonUtil;

    protected ?CrmUtil $crmUtil;

    public function __construct(?Util $commonUtil = null, ?ModuleUtil $moduleUtil = null, ?CrmUtil $crmUtil = null)
    {
        $this->moduleUtil = $moduleUtil;
        $this->commonUtil = $commonUtil;
        $this->crmUtil = $crmUtil;
    }

    public function index()
    {
        $user = Auth::user();

        if (
            ! optional($this->moduleUtil)?->isModuleInstalled('Crm') ||
            ! ($user && ($user->can('crm.access_all_schedule') || $user->can('crm.access_own_schedule')))
        ) {
            abort(403, 'Unauthorized action.');
        }

        $start_date = request()->input('start_date');
        $end_date = request()->input('end_date');

        $query = optional($this->crmUtil)?->getFollowUpForGivenDate($user, $start_date, $end_date);
        if (! $query) {
            return response()->json(['message' => 'CRM Utility unavailable.'], 500);
        }

        if ($status = request()->input('status')) {
            $query->where('status', $status);
        }

        if ($type = request()->input('follow_up_type')) {
            $query->where('schedule_type', $type);
        }

        $order_by = request()->input('order_by');
        $direction = request()->input('direction');
        if ($order_by && $direction) {
            $query->orderBy($order_by, $direction);
        }

        $per_page = (int) (request()->input('per_page') ?? $this->perPage ?? 10);

        if ($per_page !== -1) {
            $follow_ups = $query->paginate($per_page)->appends(request()->query());
        } else {
            $follow_ups = $query->get();
        }

        return CommonResource::collection($follow_ups);
    }

    public function getFollowUpResources()
    {
        if (! optional($this->moduleUtil)->isModuleInstalled('Crm')) {
            abort(403, 'Unauthorized action.');
        }

        $Schedule = '\Modules\Crm\Entities\Schedule';

        $params = [
            'statuses' => $Schedule::statusDropdown() ?? [],
            'follow_up_types' => $Schedule::followUpTypeDropdown() ?? [],
            'notify_type' => $Schedule::followUpNotifyTypeDropdown() ?? [],
            'notify_via' => $Schedule::followUpNotifyViaDropdown() ?? [],
        ];

        return new CommonResource($params);
    }

    public function store(Request $request)
    {
        if (! optional($this->moduleUtil)->isModuleInstalled('Crm')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $request->validate([
                'title' => 'required',
                'contact_id' => 'required',
                'start_datetime' => 'required',
                'end_datetime' => 'required',
                'schedule_type' => 'required',
                'user_id' => 'required',
            ]);

            $params = $request->only([
                'title', 'contact_id', 'description', 'notify_before',
                'status', 'start_datetime', 'end_datetime', 'allow_notification',
                'notify_via', 'notify_type', 'schedule_type', 'user_id',
                'followup_additional_info', 'followup_category_id',
            ]);

            DB::beginTransaction();

            $schedule = optional($this->crmUtil)->addFollowUp($params, Auth::user());
            if (! $schedule) {
                throw new \Exception('Unable to create follow-up: CRM Utility unavailable.');
            }

            DB::commit();

            return new CommonResource($schedule);
        } catch (\Throwable $e) {
            DB::rollBack();

            return $this->otherExceptions($e);
        }
    }

    public function show($follow_up_ids)
    {
        $user = Auth::user();
        if (
            ! optional($this->moduleUtil)->isModuleInstalled('Crm') ||
            ! ($user && ($user->can('crm.access_all_schedule') || $user->can('crm.access_own_schedule')))
        ) {
            abort(403, 'Unauthorized action.');
        }

        $ids = array_filter(explode(',', (string) $follow_up_ids));

        $query = \Modules\Crm\Entities\Schedule::with(['customer', 'users', 'followupCategory'])
            ->where('business_id', $user->business_id ?? 0)
            ->whereIn('id', $ids);

        if ($user->can('crm.access_own_schedule') && ! $user->can('crm.access_all_schedule')) {
            $query->where(function ($qry) use ($user) {
                $qry->whereHas('users', fn ($q) => $q->where('user_id', $user->id))
                    ->orWhere('created_by', $user->id);
            });
        }

        return CommonResource::collection($query->get() ?? collect());
    }

    public function update(Request $request, $follow_up_id)
    {
        $user = Auth::user();
        if (
            ! optional($this->moduleUtil)->isModuleInstalled('Crm') ||
            ! ($user && ($user->can('crm.access_all_schedule') || $user->can('crm.access_own_schedule')))
        ) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $request->validate([
                'title' => 'required',
                'contact_id' => 'required',
                'start_datetime' => 'required',
                'end_datetime' => 'required',
                'schedule_type' => 'required',
                'user_id' => 'required',
            ]);

            $params = $request->only([
                'title', 'contact_id', 'description', 'notify_before',
                'status', 'start_datetime', 'end_datetime', 'allow_notification',
                'notify_via', 'notify_type', 'schedule_type', 'user_id',
                'followup_additional_info', 'followup_category_id',
            ]);

            DB::beginTransaction();

            $schedule = optional($this->crmUtil)->updateFollowUp($follow_up_id, $params, Auth::user());
            if (! $schedule) {
                throw new \Exception('Unable to update follow-up: CRM Utility unavailable.');
            }

            DB::commit();

            return new CommonResource($schedule);
        } catch (\Throwable $e) {
            DB::rollBack();

            return $this->otherExceptions($e);
        }
    }
}
