<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WeeklyRetailReviewRecord;
use App\Models\WeeklyRetailReviewParty;
use App\Models\WeeklyRetailReviewCash;
use App\Models\WeeklyRetailReviewCrew;
use App\Models\WeeklyRetailReviewSupply;
use App\Models\WeeklyRetailReviewDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Civicworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4700000068',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@weekly-retail-review.test'],
            [
                'name' => 'Elena Lind Civicworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+47000000681',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@weekly-retail-review.test'],
            [
                'name' => 'Jonas Keller Civicworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+47000000682',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Civicworks',
            'legal_name' => 'Civicworks Weekly Retail Review',
            'tagline' => 'Weekly Retail Review in Oslo',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Norway',
            'city' => 'Oslo',
            'currency' => 'NOK',
            'address' => '168 Karl Johans gate, Oslo, Norway',
            'timezone' => 'Europe/Oslo',
            'locale' => 'nb_NO',
            'company_phone' => '+4700000068',
            'company_email' => 'hello@weekly-retail-review.test',
            'whatsapp' => '4700000068',
            'service_area' => 'Oslo, Norway',
            'tax_name' => 'MVA',
            'tax_rate' => '25',
            'invoice_prefix' => 'CIVI-0068',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WeeklyRetailReviewRecord::query()->updateOrCreate(
            ['counter_name' => 'Weekly Retail Review record 1 · Elena Lind Civicworks · Civicworks'],
            [
                'counter_name' => 'Weekly Retail Review record 1 · Elena Lind Civicworks · Civicworks',
                'sku_code' => 'Oslo SKU 1',
                'aisle_code' => 'Oslo Aisle 1',
                'floor_note' => 'Weekly Retail Review record 1 · Elena Lind Civicworks · Civicworks is a retail row for Civicworks in Oslo, Norway. The amount on this row is 1332.00 NOK. It belongs on the Weekly Retail Review book and is not reused by another application.',
                'balance_due' => 1332.00,
                'approved_flag' => true
            ]
        );
        WeeklyRetailReviewRecord::query()->updateOrCreate(
            ['counter_name' => 'Weekly Retail Review record 2 · Jonas Keller Civicworks · Civicworks'],
            [
                'counter_name' => 'Weekly Retail Review record 2 · Jonas Keller Civicworks · Civicworks',
                'sku_code' => 'Oslo SKU 2',
                'aisle_code' => 'Oslo Aisle 2',
                'floor_note' => 'Weekly Retail Review record 2 · Jonas Keller Civicworks · Civicworks is a retail row for Civicworks in Oslo, Norway. The amount on this row is 1356.00 NOK. It belongs on the Weekly Retail Review book and is not reused by another application.',
                'balance_due' => 1356.00,
                'approved_flag' => false
            ]
        );
        WeeklyRetailReviewRecord::query()->updateOrCreate(
            ['counter_name' => 'Weekly Retail Review record 3 · Ines Lind Civicworks · Civicworks'],
            [
                'counter_name' => 'Weekly Retail Review record 3 · Ines Lind Civicworks · Civicworks',
                'sku_code' => 'Oslo SKU 3',
                'aisle_code' => 'Oslo Aisle 3',
                'floor_note' => 'Weekly Retail Review record 3 · Ines Lind Civicworks · Civicworks is a retail row for Civicworks in Oslo, Norway. The amount on this row is 1380.00 NOK. It belongs on the Weekly Retail Review book and is not reused by another application.',
                'balance_due' => 1380.00,
                'approved_flag' => true
            ]
        );
        WeeklyRetailReviewRecord::query()->updateOrCreate(
            ['counter_name' => 'Weekly Retail Review record 4 · Hugo Keller Civicworks · Civicworks'],
            [
                'counter_name' => 'Weekly Retail Review record 4 · Hugo Keller Civicworks · Civicworks',
                'sku_code' => 'Oslo SKU 4',
                'aisle_code' => 'Oslo Aisle 4',
                'floor_note' => 'Weekly Retail Review record 4 · Hugo Keller Civicworks · Civicworks is a retail row for Civicworks in Oslo, Norway. The amount on this row is 1404.00 NOK. It belongs on the Weekly Retail Review book and is not reused by another application.',
                'balance_due' => 1404.00,
                'approved_flag' => false
            ]
        );
        WeeklyRetailReviewParty::query()->updateOrCreate(
            ['shopper_name' => 'Weekly Retail Review party 1 · Greta Lind Civicworks · Civicworks'],
            [
                'shopper_name' => 'Weekly Retail Review party 1 · Greta Lind Civicworks · Civicworks',
                'loyalty_code' => 'Oslo Loyalty code 1',
                'visit_count' => 70,
                'last_visit_on' => '2026-12-15',
                'due_on' => '2026-12-15',
                'approved_flag' => true
            ]
        );
        WeeklyRetailReviewParty::query()->updateOrCreate(
            ['shopper_name' => 'Weekly Retail Review party 2 · Luca Keller Civicworks · Civicworks'],
            [
                'shopper_name' => 'Weekly Retail Review party 2 · Luca Keller Civicworks · Civicworks',
                'loyalty_code' => 'Oslo Loyalty code 2',
                'visit_count' => 75,
                'last_visit_on' => '2026-12-16',
                'due_on' => '2026-12-16',
                'approved_flag' => false
            ]
        );
        WeeklyRetailReviewParty::query()->updateOrCreate(
            ['shopper_name' => 'Weekly Retail Review party 3 · Freya Lind Civicworks · Civicworks'],
            [
                'shopper_name' => 'Weekly Retail Review party 3 · Freya Lind Civicworks · Civicworks',
                'loyalty_code' => 'Oslo Loyalty code 3',
                'visit_count' => 80,
                'last_visit_on' => '2026-12-17',
                'due_on' => '2026-12-17',
                'approved_flag' => true
            ]
        );
        WeeklyRetailReviewParty::query()->updateOrCreate(
            ['shopper_name' => 'Weekly Retail Review party 4 · Mateo Keller Civicworks · Civicworks'],
            [
                'shopper_name' => 'Weekly Retail Review party 4 · Mateo Keller Civicworks · Civicworks',
                'loyalty_code' => 'Oslo Loyalty code 4',
                'visit_count' => 85,
                'last_visit_on' => '2026-12-18',
                'due_on' => '2026-12-18',
                'approved_flag' => false
            ]
        );
        WeeklyRetailReviewCash::query()->updateOrCreate(
            ['money_title' => 'Weekly Retail Review cash 1 · Clara Lind Civicworks · Civicworks'],
            [
                'money_title' => 'Weekly Retail Review cash 1 · Clara Lind Civicworks · Civicworks',
                'issued_on' => '2026-12-15',
                'tax_amount' => 1354.00,
                'paid_amount' => 1354.00,
                'reference_code' => 'Oslo Reference 1',
                'chase_on' => '2026-12-15'
            ]
        );
        WeeklyRetailReviewCash::query()->updateOrCreate(
            ['money_title' => 'Weekly Retail Review cash 2 · Soren Keller Civicworks · Civicworks'],
            [
                'money_title' => 'Weekly Retail Review cash 2 · Soren Keller Civicworks · Civicworks',
                'issued_on' => '2026-12-16',
                'tax_amount' => 1378.00,
                'paid_amount' => 1378.00,
                'reference_code' => 'Oslo Reference 2',
                'chase_on' => '2026-12-16'
            ]
        );
        WeeklyRetailReviewCash::query()->updateOrCreate(
            ['money_title' => 'Weekly Retail Review cash 3 · Petra Lind Civicworks · Civicworks'],
            [
                'money_title' => 'Weekly Retail Review cash 3 · Petra Lind Civicworks · Civicworks',
                'issued_on' => '2026-12-17',
                'tax_amount' => 1402.00,
                'paid_amount' => 1402.00,
                'reference_code' => 'Oslo Reference 3',
                'chase_on' => '2026-12-17'
            ]
        );
        WeeklyRetailReviewCash::query()->updateOrCreate(
            ['money_title' => 'Weekly Retail Review cash 4 · Nolan Keller Civicworks · Civicworks'],
            [
                'money_title' => 'Weekly Retail Review cash 4 · Nolan Keller Civicworks · Civicworks',
                'issued_on' => '2026-12-18',
                'tax_amount' => 1426.00,
                'paid_amount' => 1426.00,
                'reference_code' => 'Oslo Reference 4',
                'chase_on' => '2026-12-18'
            ]
        );
        WeeklyRetailReviewCrew::query()->updateOrCreate(
            ['crew_name' => 'Weekly Retail Review crew 1 · Elena Lind Civicworks · Civicworks'],
            [
                'crew_name' => 'Weekly Retail Review crew 1 · Elena Lind Civicworks · Civicworks',
                'shift_name' => 'open',
                'hours_week' => 70,
                'active_crew' => true,
                'crew_note' => 'Weekly Retail Review crew 1 · Elena Lind Civicworks · Civicworks is a retail row for Civicworks in Oslo, Norway. The amount on this row is 1365.00 NOK. It belongs on the Crew · Oslo book and is not reused by another application.',
                'language_name' => 'Elena Lind Civicworks'
            ]
        );
        WeeklyRetailReviewCrew::query()->updateOrCreate(
            ['crew_name' => 'Weekly Retail Review crew 2 · Jonas Keller Civicworks · Civicworks'],
            [
                'crew_name' => 'Weekly Retail Review crew 2 · Jonas Keller Civicworks · Civicworks',
                'shift_name' => 'mid',
                'hours_week' => 75,
                'active_crew' => false,
                'crew_note' => 'Weekly Retail Review crew 2 · Jonas Keller Civicworks · Civicworks is a retail row for Civicworks in Oslo, Norway. The amount on this row is 1389.00 NOK. It belongs on the Crew · Oslo book and is not reused by another application.',
                'language_name' => 'Jonas Keller Civicworks'
            ]
        );
        WeeklyRetailReviewCrew::query()->updateOrCreate(
            ['crew_name' => 'Weekly Retail Review crew 3 · Ines Lind Civicworks · Civicworks'],
            [
                'crew_name' => 'Weekly Retail Review crew 3 · Ines Lind Civicworks · Civicworks',
                'shift_name' => 'close',
                'hours_week' => 80,
                'active_crew' => true,
                'crew_note' => 'Weekly Retail Review crew 3 · Ines Lind Civicworks · Civicworks is a retail row for Civicworks in Oslo, Norway. The amount on this row is 1413.00 NOK. It belongs on the Crew · Oslo book and is not reused by another application.',
                'language_name' => 'Ines Lind Civicworks'
            ]
        );
        WeeklyRetailReviewCrew::query()->updateOrCreate(
            ['crew_name' => 'Weekly Retail Review crew 4 · Hugo Keller Civicworks · Civicworks'],
            [
                'crew_name' => 'Weekly Retail Review crew 4 · Hugo Keller Civicworks · Civicworks',
                'shift_name' => 'night',
                'hours_week' => 85,
                'active_crew' => false,
                'crew_note' => 'Weekly Retail Review crew 4 · Hugo Keller Civicworks · Civicworks is a retail row for Civicworks in Oslo, Norway. The amount on this row is 1437.00 NOK. It belongs on the Crew · Oslo book and is not reused by another application.',
                'language_name' => 'Hugo Keller Civicworks'
            ]
        );
        WeeklyRetailReviewSupply::query()->updateOrCreate(
            ['supplier_name' => 'Weekly Retail Review supply 1 · Greta Lind Civicworks · Civicworks'],
            [
                'supplier_name' => 'Weekly Retail Review supply 1 · Greta Lind Civicworks · Civicworks',
                'sku_code' => 'Oslo Supplier SKU 1',
                'contact_name' => 'Greta Lind Civicworks',
                'contract_until' => '2026-12-15',
                'quality_ok' => true,
                'tax_number' => 'Oslo Tax number 1'
            ]
        );
        WeeklyRetailReviewSupply::query()->updateOrCreate(
            ['supplier_name' => 'Weekly Retail Review supply 2 · Luca Keller Civicworks · Civicworks'],
            [
                'supplier_name' => 'Weekly Retail Review supply 2 · Luca Keller Civicworks · Civicworks',
                'sku_code' => 'Oslo Supplier SKU 2',
                'contact_name' => 'Luca Keller Civicworks',
                'contract_until' => '2026-12-16',
                'quality_ok' => false,
                'tax_number' => 'Oslo Tax number 2'
            ]
        );
        WeeklyRetailReviewSupply::query()->updateOrCreate(
            ['supplier_name' => 'Weekly Retail Review supply 3 · Freya Lind Civicworks · Civicworks'],
            [
                'supplier_name' => 'Weekly Retail Review supply 3 · Freya Lind Civicworks · Civicworks',
                'sku_code' => 'Oslo Supplier SKU 3',
                'contact_name' => 'Freya Lind Civicworks',
                'contract_until' => '2026-12-17',
                'quality_ok' => true,
                'tax_number' => 'Oslo Tax number 3'
            ]
        );
        WeeklyRetailReviewSupply::query()->updateOrCreate(
            ['supplier_name' => 'Weekly Retail Review supply 4 · Mateo Keller Civicworks · Civicworks'],
            [
                'supplier_name' => 'Weekly Retail Review supply 4 · Mateo Keller Civicworks · Civicworks',
                'sku_code' => 'Oslo Supplier SKU 4',
                'contact_name' => 'Mateo Keller Civicworks',
                'contract_until' => '2026-12-18',
                'quality_ok' => false,
                'tax_number' => 'Oslo Tax number 4'
            ]
        );
        WeeklyRetailReviewDiary::query()->updateOrCreate(
            ['entry_title' => 'Weekly Retail Review diary 1 · Clara Lind Civicworks · Civicworks'],
            [
                'entry_title' => 'Weekly Retail Review diary 1 · Clara Lind Civicworks · Civicworks',
                'owner_name' => 'Clara Lind Civicworks',
                'location_name' => 'Clara Lind Civicworks',
                'closed_flag' => true,
                'public_flag' => true,
                'next_step' => 'Oslo Next step 1'
            ]
        );
        WeeklyRetailReviewDiary::query()->updateOrCreate(
            ['entry_title' => 'Weekly Retail Review diary 2 · Soren Keller Civicworks · Civicworks'],
            [
                'entry_title' => 'Weekly Retail Review diary 2 · Soren Keller Civicworks · Civicworks',
                'owner_name' => 'Soren Keller Civicworks',
                'location_name' => 'Soren Keller Civicworks',
                'closed_flag' => false,
                'public_flag' => false,
                'next_step' => 'Oslo Next step 2'
            ]
        );
        WeeklyRetailReviewDiary::query()->updateOrCreate(
            ['entry_title' => 'Weekly Retail Review diary 3 · Petra Lind Civicworks · Civicworks'],
            [
                'entry_title' => 'Weekly Retail Review diary 3 · Petra Lind Civicworks · Civicworks',
                'owner_name' => 'Petra Lind Civicworks',
                'location_name' => 'Petra Lind Civicworks',
                'closed_flag' => true,
                'public_flag' => true,
                'next_step' => 'Oslo Next step 3'
            ]
        );
        WeeklyRetailReviewDiary::query()->updateOrCreate(
            ['entry_title' => 'Weekly Retail Review diary 4 · Nolan Keller Civicworks · Civicworks'],
            [
                'entry_title' => 'Weekly Retail Review diary 4 · Nolan Keller Civicworks · Civicworks',
                'owner_name' => 'Nolan Keller Civicworks',
                'location_name' => 'Nolan Keller Civicworks',
                'closed_flag' => false,
                'public_flag' => false,
                'next_step' => 'Oslo Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'weekly-retail-review-open'],
            [
                'title' => 'How Civicworks opens Weekly Retail Review',
                'excerpt' => 'Weekly Retail Review at Civicworks is how a Oslo shop opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Civicworks in Oslo runs Weekly Retail Review from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'weekly-retail-review-monday'],
            [
                'title' => 'Weekly Retail Review Monday checklist',
                'category' => 'retail',
                'body' => 'Open Weekly Retail Review, then Money · Civicworks, then Diary · Civicworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
