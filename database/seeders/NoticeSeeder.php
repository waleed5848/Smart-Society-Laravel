<?php

namespace Database\Seeders;

use App\Models\Notice;
use App\Models\User;
use Illuminate\Database\Seeder;

class NoticeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();

        $notices = [
            [
                'title'      => 'Water Supply Interruption Notice',
                'category'   => 'Water Supply Notice',
                'content'    => 'Water supply will be unavailable from 10 AM to 2 PM tomorrow due to routine overhead tank cleaning and maintenance. Please store adequate water in advance.',
                'is_urgent'  => false,
                'created_by' => $admin ? $admin->id : null,
            ],
            [
                'title'      => 'Scheduled Elevator Maintenance',
                'category'   => 'Maintenance Notice',
                'content'    => 'Elevator #2 in Block B will be under scheduled maintenance on Saturday between 9:00 AM and 1:00 PM. Please use Elevator #1 during this time.',
                'is_urgent'  => false,
                'created_by' => $admin ? $admin->id : null,
            ],
            [
                'title'      => 'Heavy Weather Warning & Balcony Safety',
                'category'   => 'Emergency Notice',
                'content'    => 'Emergency Alert: High winds and heavy rain expected tonight. All residents are requested to secure loose items on balconies and ensure all windows are locked.',
                'is_urgent'  => true,
                'created_by' => $admin ? $admin->id : null,
            ],
            [
                'title'      => 'Annual General Body Society Meeting',
                'category'   => 'Society Meeting',
                'content'    => 'All residents are invited to attend the Annual General Body Meeting on Sunday at 5:00 PM in the Main Clubhouse. Agenda items include annual budget audit and committee updates.',
                'is_urgent'  => false,
                'created_by' => $admin ? $admin->id : null,
            ],
        ];

        foreach ($notices as $notice) {
            Notice::firstOrCreate(
                ['title' => $notice['title']],
                $notice
            );
        }
    }
}
