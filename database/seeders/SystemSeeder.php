<?php

namespace Database\Seeders;

use App\Models\EmergencyAlert;
use App\Models\EmergencyContact;
use App\Models\Poll;
use App\Models\PollOption;
use App\Models\SocietyGuideline;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();

     
        $staff1 = User::firstOrCreate(
            ['email' => 'staff@smartsociety.com'],
            [
                'name'     => 'Tariq Mahmood (Maintenance)',
                'password' => Hash::make('password'),
                'role'     => 'staff',
            ]
        );

        $staff2 = User::firstOrCreate(
            ['email' => 'plumber@smartsociety.com'],
            [
                'name'     => 'Imran Khan (Plumbing Staff)',
                'password' => Hash::make('password'),
                'role'     => 'staff',
            ]
        );

        
        $poll = Poll::firstOrCreate(
            ['question' => 'Should the society install solar panels on the main clubhouse roof?'],
            [
                'is_active'  => true,
                'created_by' => $admin ? $admin->id : null,
            ]
        );

        if ($poll->wasRecentlyCreated || $poll->options()->count() === 0) {
            PollOption::create(['poll_id' => $poll->id, 'option_text' => 'Yes, proceed with installation', 'votes_count' => 12]);
            PollOption::create(['poll_id' => $poll->id, 'option_text' => 'No, cost is too high', 'votes_count' => 3]);
            PollOption::create(['poll_id' => $poll->id, 'option_text' => 'Need more financial details', 'votes_count' => 5]);
        }

     
        $contacts = [
            ['name' => 'Local Police Control', 'phone' => '15', 'category' => 'Police', 'description' => 'Emergency Police Assistance'],
            ['name' => 'City Fire Brigade', 'phone' => '16', 'category' => 'Fire Brigade', 'description' => 'Emergency Rescue & Fire Department'],
            ['name' => 'Medical Ambulance Service', 'phone' => '1122', 'category' => 'Ambulance', 'description' => 'Emergency Medical Response'],
            ['name' => 'Society Management Office', 'phone' => '0300-1234567', 'category' => 'Society Office', 'description' => 'Admin & Help Desk'],
            ['name' => 'Main Gate Security Office', 'phone' => '0300-7654321', 'category' => 'Security Office', 'description' => 'Security Command Desk'],
            ['name' => 'On-Call Electrician (Rashid)', 'phone' => '0312-9876543', 'category' => 'Electrician', 'description' => 'Electrical Repairs & Support'],
            ['name' => 'On-Call Plumber (Imran)', 'phone' => '0321-4567890', 'category' => 'Plumber', 'description' => 'Water Leaks & Pipe Fixes'],
        ];

        foreach ($contacts as $contact) {
            EmergencyContact::firstOrCreate(['name' => $contact['name']], $contact);
        }

        
        $guidelines = [
            [
                'title'    => 'Visitor & Gate Security Rules',
                'category' => 'Visitor Rules',
                'content'  => 'All visitors must be pre-approved via the Resident Portal or verified by security guards at the main gate before entry.',
            ],
            [
                'title'    => 'Designated Parking Regulations',
                'category' => 'Parking Rules',
                'content'  => 'Residents must park only in their assigned flat parking slots. Guest vehicles must use the visitor parking bay near Gate 2.',
            ],
            [
                'title'    => 'Swimming Pool Hours & Dress Code',
                'category' => 'Pool Rules',
                'content'  => 'Pool is open from 6:00 AM to 9:00 PM. Proper swimwear is compulsory. Children under 12 must be supervised by an adult at all times.',
            ],
            [
                'title'    => 'Quiet Hours & Noise Limitations',
                'category' => 'Noise Rules',
                'content'  => 'Strict quiet hours are enforced between 10:00 PM and 7:00 AM. Loud music and high-noise construction work during these hours are strictly prohibited.',
            ],
            [
                'title'    => 'Emergency Evacuation & Fire Safety',
                'category' => 'Emergency Procedures',
                'content'  => 'In case of fire alarms, do not use elevators. Proceed calmly to the designated assembly ground near the main garden area.',
            ],
        ];

        foreach ($guidelines as $guideline) {
            SocietyGuideline::firstOrCreate(['title' => $guideline['title']], $guideline);
        }
    }
}
