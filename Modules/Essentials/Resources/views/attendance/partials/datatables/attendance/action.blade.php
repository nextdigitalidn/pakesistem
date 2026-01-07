@can("essentials.crud_all_attendance")
    <div style="display: inline-flex; gap: 3px;">
        <button data-href="{{ action([\Modules\Essentials\Http\Controllers\AttendanceController::class, 'edit'], [$row->id]) }}" class="btn btn-xs btn-primary btn-modal" data-container="#edit_attendance_modal" data-toggle="tooltip" data-placement="top" title="{{ __('messages.edit') }}" style="padding: 1px 5px; font-size: 9px; line-height: 1.2; min-width: 24px; height: 22px;"><i class="fa fa-edit" style="font-size: 9px;"></i></button>
        <button class="btn btn-xs btn-danger delete-attendance" data-toggle="tooltip" data-placement="top" title="{{ __('messages.delete') }}" data-href="{{ action([\Modules\Essentials\Http\Controllers\AttendanceController::class, 'destroy'], [$row->id]) }}" style="padding: 1px 5px; font-size: 9px; line-height: 1.2; min-width: 24px; height: 22px;"><i class="fa fa-trash" style="font-size: 9px;"></i></button>
    </div>
@endcan
