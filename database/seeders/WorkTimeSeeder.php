<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WorkTime;

class WorkTimeSeeder extends Seeder
{
    public function run(): void
    {
        $workTimes = [
            [
                'day_en' => 'Saturday',
                'day_ar' => 'السبت',
                'open_time' => '09:00:00',
                'close_time' => '18:00:00',
                'is_closed' => false,
                'order' => 1,
            ],
            [
                'day_en' => 'Sunday',
                'day_ar' => 'الأحد',
                'open_time' => '09:00:00',
                'close_time' => '18:00:00',
                'is_closed' => false,
                'order' => 2,
            ],
            [
                'day_en' => 'Monday',
                'day_ar' => 'الإثنين',
                'open_time' => '09:00:00',
                'close_time' => '18:00:00',
                'is_closed' => false,
                'order' => 3,
            ],
            [
                'day_en' => 'Tuesday',
                'day_ar' => 'الثلاثاء',
                'open_time' => '09:00:00',
                'close_time' => '18:00:00',
                'is_closed' => false,
                'order' => 4,
            ],
            [
                'day_en' => 'Wednesday',
                'day_ar' => 'الأربعاء',
                'open_time' => '09:00:00',
                'close_time' => '18:00:00',
                'is_closed' => false,
                'order' => 5,
            ],
            [
                'day_en' => 'Thursday',
                'day_ar' => 'الخميس',
                'open_time' => '09:00:00',
                'close_time' => '18:00:00',
                'is_closed' => false,
                'order' => 6,
            ],
            [
                'day_en' => 'Friday',
                'day_ar' => 'الجمعة',
                'open_time' => null,
                'close_time' => null,
                'is_closed' => true,
                'order' => 7,
            ],
        ];

        foreach ($workTimes as $workTime) {
            WorkTime::create($workTime);
        }
    }
}