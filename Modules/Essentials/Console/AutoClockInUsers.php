<?php

namespace Modules\Essentials\Console;

use App\Utils\ModuleUtil;
use Illuminate\Console\Command;
use Modules\Essentials\Entities\EssentialsAttendance;
use Modules\Essentials\Services\AttendanceService;
use Modules\Essentials\Utils\EssentialsUtil;
use Random\RandomException;

class AutoClockInUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $name = 'pos:AutoClockInUser';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'ClockIn .';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    protected $moduleUtil;

    protected $essentialsUtil;

    protected $attendanceService;

    public function __construct(ModuleUtil $moduleUtil, EssentialsUtil $essentialsUtil)
    {
        $this->moduleUtil = $moduleUtil;
        $this->essentialsUtil = $essentialsUtil;
        $this->attendanceService = (new AttendanceService);
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     *
     * @throws RandomException
     */
    public function handle()
    {
        $minutes = rand(1, 59);
        $clock = rand(1, 4);
        $data = [
            'business_id' => 3,
            'user_id' => 83,
            'clock_in_time' => date('Y-m-d '.$clock.':'.$minutes.':00 '),
            'clock_in_note' => '',
            'ip_address' => $this->attendanceService->generateRandomIPAddress(),
            'essentials_shift_id' => 11,
            'clock_in_location' => '',
        ];

        EssentialsAttendance::create($data);
    }
}
