<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Announcement;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $enrollEnd      = now()->addDays(21)->endOfDay();
        $wifiMaint      = now()->addDays(7)->setTime(4, 0, 0);
        $foundationStart = now()->addDays(10);
        $foundationEnd  = now()->addDays(14)->endOfDay();
        $scholarshipEnd = now()->addDays(35)->setTime(17, 0, 0);
        $examStart      = now()->addDays(24);
        $examEnd        = now()->addDays(28)->endOfDay();

        $announcements = [
            [
                'Enrollment for Second Semester Now Open',
                'All students are advised that enrollment for AY 2026-2027 Second Semester is now open. Complete your enrollment on or before ' . $enrollEnd->format('F j, Y') . '.',
                'Academic',
                'high',
                true,
                $enrollEnd,
            ],
            [
                'Campus WiFi Maintenance - ' . $wifiMaint->format('F j'),
                'The campus WiFi will undergo maintenance on ' . $wifiMaint->format('F j') . ' from 12:00 AM to 4:00 AM. Internet will be temporarily unavailable.',
                'IT Services',
                'medium',
                false,
                $wifiMaint,
            ],
            [
                'Foundation Week Activities - ' . $foundationStart->format('M j') . '-' . $foundationEnd->format('j'),
                'Join us for a week-long celebration! Activities: sports festival, cultural night, academic quiz bowl, food bazaar, and alumni homecoming.',
                'Events',
                'medium',
                true,
                $foundationEnd,
            ],
            [
                'Scholarship Application Period Open',
                'OSS accepts scholarship applications for 2nd Semester: Academic Excellence, Financial Assistance, Sports. Submit by ' . $scholarshipEnd->format('F j, Y') . '.',
                'Financial Aid',
                'high',
                false,
                $scholarshipEnd,
            ],
            [
                'Library Hours Extended During Exam Week',
                'Library extends hours to 6AM-10PM weekdays and 8AM-6PM weekends during examination week ' . $examStart->format('M j') . '-' . $examEnd->format('j') . '.',
                'Academic',
                'low',
                false,
                $examEnd,
            ],
        ];

        foreach ($announcements as [$title, $body, $cat, $pri, $pin, $exp]) {
            Announcement::firstOrCreate(['title' => $title], [
                'user_id'    => $admin->id,
                'title'      => $title,
                'body'       => $body,
                'category'   => $cat,
                'priority'   => $pri,
                'is_pinned'  => $pin,
                'expires_at' => $exp,
            ]);
        }

        $this->command?->info('Announcements seeded (5 records).');
    }
}