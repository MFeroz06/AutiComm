<?php

namespace Database\Seeders;

use App\Models\AacButton;
use App\Models\Child;
use App\Models\ChildProgress;
use App\Models\CommunicationLog;
use App\Models\EmergencyAlert;
use App\Models\Notification;
use App\Models\ParentGuardian;
use App\Models\Question;
use App\Models\Screening;
use App\Models\ScreeningResponse;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Sample Parent / Guardian (BPPOKU Bahagian A Heir Data)
        $parentUser = User::create([
            'name' => 'Ahmad Razak',
            'email' => 'parent@auticomm.test',
            'password' => Hash::make('Parent1234'),
            'role' => 'Parents/Guardian',
            'account_status' => 'Active',
        ]);

        ParentGuardian::create([
            'user_id' => $parentUser->id,
            'mykad_passport_number' => '900512-01-5431',
            'full_name' => 'Ahmad Razak Bin Ismail',
            'nationality' => 'Malaysian',
            'relationship' => 'Father',
            'occupation' => 'Technician',
            'salary_range' => 'RM3,000 - RM5,000',
            'permanent_address' => 'No. 14, Jalan Pulai Indah 3, Taman Pulai Indah',
            'permanent_postcode' => '81300',
            'permanent_city' => 'Skudai',
            'permanent_state' => 'Johor',
            'correspondence_address' => 'No. 14, Jalan Pulai Indah 3, Taman Pulai Indah',
            'postcode' => '81300',
            'city' => 'Skudai',
            'state' => 'Johor',
            'mobile_no' => '019-7654321',
        ]);

        // 2. Sample Child (24 months old — within 16–30 months M-CHAT-R range)
        $child = Child::create([
            'parent_id' => $parentUser->id,
            'mykid_number' => '241214-01-1234',
            'full_name' => 'Aiman Hakimi Bin Ahmad Razak',
            'date_of_birth' => now()->subMonths(24)->toDateString(),
            'gender' => 'Male',
            'nationality' => 'Malaysian',
            'education_category' => 'Not Yet Enrolled',
            'correspondence_address' => 'No. 14, Jalan Pulai Indah 3, Taman Pulai Indah',
            'city' => 'Skudai',
            'postcode' => '81300',
            'state' => 'Johor',
            'medical_condition' => 'Delayed speech response',
            'language_preference' => 'English',
            'bppoku_status' => 'Registered',
            'screening_status' => 'High Risk',
            'is_active' => true,
        ]);

        // 3. Sample Completed High-Risk M-CHAT-R Screening (Score = 9)
        $screening = Screening::create([
            'child_id' => $child->id,
            'parent_id' => $parentUser->id,
            'screening_datetime' => now()->subDays(3),
            'screening_status' => 'Completed',
            'total_score' => 9,
            'risk_level' => 'High Risk',
            'clinical_remarks' => 'Recommended for immediate follow-up assessment and BPPOKU profile completion.',
        ]);

        $questions = Question::orderBy('question_number')->get();
        foreach ($questions as $index => $question) {
            $isRisk = $index < 9; // First 9 items score 1 -> total_score = 9
            $answer = $isRisk
                ? $question->risk_answer
                : ($question->risk_answer === 'Yes' ? 'No' : 'Yes');

            ScreeningResponse::create([
                'screening_id' => $screening->id,
                'question_id' => $question->id,
                'answer' => $answer,
                'item_score' => $isRisk ? 1 : 0,
            ]);
        }

        // 4. High-Risk Notification (screening_id set, alert_id null per BR-M3-04)
        Notification::create([
            'parent_id' => $parentUser->id,
            'screening_id' => $screening->id,
            'alert_id' => null,
            'message' => 'High-Risk M-CHAT-R result detected for Aiman Hakimi (Score: 9/20). Please update the child BPPOKU profile and consult a specialist.',
            'created_datetime' => now()->subDays(3),
            'delivery_status' => 'Delivered',
            'is_read' => false,
        ]);

        // 5. Sample Emergency SOS Alert + Notification (alert_id set, screening_id null per BR-M3-04)
        $alert = EmergencyAlert::create([
            'child_id' => $child->id,
            'parent_id' => $parentUser->id,
            'alert_datetime' => now()->subDay(),
        ]);

        Notification::create([
            'parent_id' => $parentUser->id,
            'screening_id' => null,
            'alert_id' => $alert->id,
            'message' => 'EMERGENCY SOS triggered by Aiman Hakimi in AAC Child Mode!',
            'created_datetime' => now()->subDay(),
            'delivery_status' => 'Delivered',
            'is_read' => false,
        ]);

        // 6. Sample AAC Communication Logs (for Module 4 charts & PDF report)
        $buttons = AacButton::pluck('id', 'button_label');

        $sampleLogs = [
            ['Water', 'Thirsty', 4, 4],
            ['Eat Rice', 'Hungry', 3, 4],
            ['Happy', 'Happy', 2, 3],
            ['Milk', 'Thirsty', 2, 2],
            ['Play', 'Active', 5, 1],
            ['Water', 'Thirsty', 3, 0],
        ];

        foreach ($sampleLogs as [$label, $emotion, $freq, $daysAgo]) {
            if (!isset($buttons[$label])) {
                continue;
            }

            CommunicationLog::create([
                'child_id' => $child->id,
                'button_id' => $buttons[$label],
                'log_date' => now()->subDays($daysAgo)->toDateString(),
                'timestamp' => now()->subDays($daysAgo),
                'selected_card' => $label,
                'emotion_tag' => $emotion,
                'usage_frequency' => $freq,
            ]);
        }

        // 7. Sample Child Progress Records (Module 4)
        ChildProgress::create([
            'child_id' => $child->id,
            'record_date' => now()->subDays(7)->toDateString(),
            'milestone_note' => 'Started tapping Water and Eat Rice independently during meal times.',
            'progress_percentage' => 35.00,
            'progress_trend' => 'Improving',
            'date_range_start' => now()->subDays(14)->toDateString(),
            'date_range_end' => now()->subDays(7)->toDateString(),
        ]);

        ChildProgress::create([
            'child_id' => $child->id,
            'record_date' => now()->toDateString(),
            'milestone_note' => 'Consistent daily AAC taps across Food, Drink, and Activities categories.',
            'progress_percentage' => 52.50,
            'progress_trend' => 'Steady Growth',
            'date_range_start' => now()->subDays(7)->toDateString(),
            'date_range_end' => now()->subDays(0)->toDateString(),
        ]);

        // 8. Second Parent & Newly Registered Child (No screenings/logs yet — demonstrates NGO vs Parent scoping & TC010_02 Empty State)
        $secondParentUser = User::create([
            'name' => 'Farah Nabila',
            'email' => 'parent2@auticomm.test',
            'password' => Hash::make('Parent1234'),
            'role' => 'Parents/Guardian',
            'account_status' => 'Active',
        ]);

        ParentGuardian::create([
            'user_id' => $secondParentUser->id,
            'mykad_passport_number' => '920819-01-6128',
            'full_name' => 'Farah Nabila Binti Zulkifli',
            'nationality' => 'Malaysian',
            'relationship' => 'Mother',
            'occupation' => 'Teacher',
            'salary_range' => 'RM3,000 - RM5,000',
            'permanent_address' => 'No. 28, Jalan Universiti 12, Taman Universiti',
            'permanent_postcode' => '81300',
            'permanent_city' => 'Skudai',
            'permanent_state' => 'Johor',
            'correspondence_address' => 'No. 28, Jalan Universiti 12, Taman Universiti',
            'postcode' => '81300',
            'city' => 'Skudai',
            'state' => 'Johor',
            'mobile_no' => '012-7788990',
        ]);

        Child::create([
            'parent_id' => $secondParentUser->id,
            'mykid_number' => '250210-01-5522',
            'full_name' => 'Nur Aisyah Binti Zulkifli',
            'date_of_birth' => now()->subMonths(20)->toDateString(),
            'gender' => 'Female',
            'nationality' => 'Malaysian',
            'education_category' => 'Not Yet Enrolled',
            'correspondence_address' => 'No. 28, Jalan Universiti 12, Taman Universiti',
            'city' => 'Skudai',
            'postcode' => '81300',
            'state' => 'Johor',
            'medical_condition' => null,
            'language_preference' => 'Malay',
            'bppoku_status' => 'Pending',
            'screening_status' => 'Not Screened',
            'is_active' => true,
        ]);
    }
}