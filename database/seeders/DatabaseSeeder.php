<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MusicStudioBookingRecord;
use App\Models\MusicStudioBookingParty;
use App\Models\MusicStudioBookingCash;
use App\Models\MusicStudioBookingCrew;
use App\Models\MusicStudioBookingSupply;
use App\Models\MusicStudioBookingDiary;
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
                'name' => 'Maplehall Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+23400000859',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@music-studio-booking.test'],
            [
                'name' => 'Amara Adebayo Maplehall',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+234000008591',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@music-studio-booking.test'],
            [
                'name' => 'Chika Abebe Maplehall',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+234000008592',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Maplehall',
            'legal_name' => 'Maplehall Music Studio Booking',
            'tagline' => 'Music Studio Booking in Lagos',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Nigeria',
            'city' => 'Lagos',
            'currency' => 'NGN',
            'address' => '959 Adeola Odeku, Lagos, Nigeria',
            'timezone' => 'Africa/Lagos',
            'locale' => 'en_NG',
            'company_phone' => '+23400000859',
            'company_email' => 'hello@music-studio-booking.test',
            'whatsapp' => '23400000859',
            'service_area' => 'Lagos, Nigeria',
            'tax_name' => 'VAT',
            'tax_rate' => '7.5',
            'invoice_prefix' => 'MAPL-0859',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                MusicStudioBookingRecord::query()->updateOrCreate(
            ['job_title' => 'Music Studio Booking record 1 · Amara Adebayo Maplehall · Maplehall'],
            [
                'job_title' => 'Music Studio Booking record 1 · Amara Adebayo Maplehall · Maplehall',
                'booked_for' => '2026-12-23 08:15:00',
                'charge_amt' => 1961.00,
                'due_on' => '2026-12-23',
                'window_start' => '2026-12-23 08:15:00',
                'window_end' => '2026-12-23 08:15:00'
            ]
        );
        MusicStudioBookingRecord::query()->updateOrCreate(
            ['job_title' => 'Music Studio Booking record 2 · Chika Abebe Maplehall · Maplehall'],
            [
                'job_title' => 'Music Studio Booking record 2 · Chika Abebe Maplehall · Maplehall',
                'booked_for' => '2026-12-24 09:15:00',
                'charge_amt' => 1985.00,
                'due_on' => '2026-12-24',
                'window_start' => '2026-12-24 09:15:00',
                'window_end' => '2026-12-24 09:15:00'
            ]
        );
        MusicStudioBookingRecord::query()->updateOrCreate(
            ['job_title' => 'Music Studio Booking record 3 · Kwame Adebayo Maplehall · Maplehall'],
            [
                'job_title' => 'Music Studio Booking record 3 · Kwame Adebayo Maplehall · Maplehall',
                'booked_for' => '2026-12-25 10:15:00',
                'charge_amt' => 2009.00,
                'due_on' => '2026-12-25',
                'window_start' => '2026-12-25 10:15:00',
                'window_end' => '2026-12-25 10:15:00'
            ]
        );
        MusicStudioBookingRecord::query()->updateOrCreate(
            ['job_title' => 'Music Studio Booking record 4 · Amina Abebe Maplehall · Maplehall'],
            [
                'job_title' => 'Music Studio Booking record 4 · Amina Abebe Maplehall · Maplehall',
                'booked_for' => '2026-12-26 11:15:00',
                'charge_amt' => 2033.00,
                'due_on' => '2026-12-26',
                'window_start' => '2026-12-26 11:15:00',
                'window_end' => '2026-12-26 11:15:00'
            ]
        );
        MusicStudioBookingParty::query()->updateOrCreate(
            ['account_name' => 'Music Studio Booking party 1 · Jelani Adebayo Maplehall · Maplehall'],
            [
                'account_name' => 'Music Studio Booking party 1 · Jelani Adebayo Maplehall · Maplehall',
                'contact_name' => 'Jelani Adebayo Maplehall',
                'handler_name' => 'Jelani Adebayo Maplehall',
                'balance_due' => 1972.00,
                'renewal_on' => '2026-12-23',
                'source_name' => 'Jelani Adebayo Maplehall'
            ]
        );
        MusicStudioBookingParty::query()->updateOrCreate(
            ['account_name' => 'Music Studio Booking party 2 · Zuri Abebe Maplehall · Maplehall'],
            [
                'account_name' => 'Music Studio Booking party 2 · Zuri Abebe Maplehall · Maplehall',
                'contact_name' => 'Zuri Abebe Maplehall',
                'handler_name' => 'Zuri Abebe Maplehall',
                'balance_due' => 1996.00,
                'renewal_on' => '2026-12-24',
                'source_name' => 'Zuri Abebe Maplehall'
            ]
        );
        MusicStudioBookingParty::query()->updateOrCreate(
            ['account_name' => 'Music Studio Booking party 3 · Kofi Adebayo Maplehall · Maplehall'],
            [
                'account_name' => 'Music Studio Booking party 3 · Kofi Adebayo Maplehall · Maplehall',
                'contact_name' => 'Kofi Adebayo Maplehall',
                'handler_name' => 'Kofi Adebayo Maplehall',
                'balance_due' => 2020.00,
                'renewal_on' => '2026-12-25',
                'source_name' => 'Kofi Adebayo Maplehall'
            ]
        );
        MusicStudioBookingParty::query()->updateOrCreate(
            ['account_name' => 'Music Studio Booking party 4 · Ayo Abebe Maplehall · Maplehall'],
            [
                'account_name' => 'Music Studio Booking party 4 · Ayo Abebe Maplehall · Maplehall',
                'contact_name' => 'Ayo Abebe Maplehall',
                'handler_name' => 'Ayo Abebe Maplehall',
                'balance_due' => 2044.00,
                'renewal_on' => '2026-12-26',
                'source_name' => 'Ayo Abebe Maplehall'
            ]
        );
        MusicStudioBookingCash::query()->updateOrCreate(
            ['currency_code' => 'Music Studio Booking cash 1 · Imani Adebayo Maplehall · Maplehall'],
            [
                'currency_code' => 'Music Studio Booking cash 1 · Imani Adebayo Maplehall · Maplehall',
                'late_fee' => 1983.00,
                'due_on' => '2026-12-23',
                'paid_amount' => 1983.00,
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        MusicStudioBookingCash::query()->updateOrCreate(
            ['currency_code' => 'Music Studio Booking cash 2 · Thabo Abebe Maplehall · Maplehall'],
            [
                'currency_code' => 'Music Studio Booking cash 2 · Thabo Abebe Maplehall · Maplehall',
                'late_fee' => 2007.00,
                'due_on' => '2026-12-24',
                'paid_amount' => 2007.00,
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        MusicStudioBookingCash::query()->updateOrCreate(
            ['currency_code' => 'Music Studio Booking cash 3 · Nia Adebayo Maplehall · Maplehall'],
            [
                'currency_code' => 'Music Studio Booking cash 3 · Nia Adebayo Maplehall · Maplehall',
                'late_fee' => 2031.00,
                'due_on' => '2026-12-25',
                'paid_amount' => 2031.00,
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        MusicStudioBookingCash::query()->updateOrCreate(
            ['currency_code' => 'Music Studio Booking cash 4 · Sefu Abebe Maplehall · Maplehall'],
            [
                'currency_code' => 'Music Studio Booking cash 4 · Sefu Abebe Maplehall · Maplehall',
                'late_fee' => 2055.00,
                'due_on' => '2026-12-26',
                'paid_amount' => 2055.00,
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        MusicStudioBookingCrew::query()->updateOrCreate(
            ['station_name' => 'Music Studio Booking crew 1 · Amara Adebayo Maplehall · Maplehall'],
            [
                'station_name' => 'Music Studio Booking crew 1 · Amara Adebayo Maplehall · Maplehall',
                'skill_name' => 'Amara Adebayo Maplehall',
                'crew_note' => 'Music Studio Booking crew 1 · Amara Adebayo Maplehall · Maplehall is a local business row for Maplehall in Lagos, Nigeria. The amount on this row is 1994.00 NGN. It belongs on the Crew · Lagos book and is not reused by another application.',
                'language_name' => 'Amara Adebayo Maplehall',
                'hourly_rate' => 1994.00,
                'active_crew' => true
            ]
        );
        MusicStudioBookingCrew::query()->updateOrCreate(
            ['station_name' => 'Music Studio Booking crew 2 · Chika Abebe Maplehall · Maplehall'],
            [
                'station_name' => 'Music Studio Booking crew 2 · Chika Abebe Maplehall · Maplehall',
                'skill_name' => 'Chika Abebe Maplehall',
                'crew_note' => 'Music Studio Booking crew 2 · Chika Abebe Maplehall · Maplehall is a local business row for Maplehall in Lagos, Nigeria. The amount on this row is 2018.00 NGN. It belongs on the Crew · Lagos book and is not reused by another application.',
                'language_name' => 'Chika Abebe Maplehall',
                'hourly_rate' => 2018.00,
                'active_crew' => false
            ]
        );
        MusicStudioBookingCrew::query()->updateOrCreate(
            ['station_name' => 'Music Studio Booking crew 3 · Kwame Adebayo Maplehall · Maplehall'],
            [
                'station_name' => 'Music Studio Booking crew 3 · Kwame Adebayo Maplehall · Maplehall',
                'skill_name' => 'Kwame Adebayo Maplehall',
                'crew_note' => 'Music Studio Booking crew 3 · Kwame Adebayo Maplehall · Maplehall is a local business row for Maplehall in Lagos, Nigeria. The amount on this row is 2042.00 NGN. It belongs on the Crew · Lagos book and is not reused by another application.',
                'language_name' => 'Kwame Adebayo Maplehall',
                'hourly_rate' => 2042.00,
                'active_crew' => true
            ]
        );
        MusicStudioBookingCrew::query()->updateOrCreate(
            ['station_name' => 'Music Studio Booking crew 4 · Amina Abebe Maplehall · Maplehall'],
            [
                'station_name' => 'Music Studio Booking crew 4 · Amina Abebe Maplehall · Maplehall',
                'skill_name' => 'Amina Abebe Maplehall',
                'crew_note' => 'Music Studio Booking crew 4 · Amina Abebe Maplehall · Maplehall is a local business row for Maplehall in Lagos, Nigeria. The amount on this row is 2066.00 NGN. It belongs on the Crew · Lagos book and is not reused by another application.',
                'language_name' => 'Amina Abebe Maplehall',
                'hourly_rate' => 2066.00,
                'active_crew' => false
            ]
        );
        MusicStudioBookingSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Music Studio Booking supply 1 · Jelani Adebayo Maplehall · Maplehall'],
            [
                'warehouse_name' => 'Music Studio Booking supply 1 · Jelani Adebayo Maplehall · Maplehall',
                'last_cost' => 2005.00,
                'lead_days' => 51,
                'next_delivery' => '2026-12-23',
                'preferred' => true,
                'quality_ok' => true
            ]
        );
        MusicStudioBookingSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Music Studio Booking supply 2 · Zuri Abebe Maplehall · Maplehall'],
            [
                'warehouse_name' => 'Music Studio Booking supply 2 · Zuri Abebe Maplehall · Maplehall',
                'last_cost' => 2029.00,
                'lead_days' => 56,
                'next_delivery' => '2026-12-24',
                'preferred' => false,
                'quality_ok' => false
            ]
        );
        MusicStudioBookingSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Music Studio Booking supply 3 · Kofi Adebayo Maplehall · Maplehall'],
            [
                'warehouse_name' => 'Music Studio Booking supply 3 · Kofi Adebayo Maplehall · Maplehall',
                'last_cost' => 2053.00,
                'lead_days' => 61,
                'next_delivery' => '2026-12-25',
                'preferred' => true,
                'quality_ok' => true
            ]
        );
        MusicStudioBookingSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Music Studio Booking supply 4 · Ayo Abebe Maplehall · Maplehall'],
            [
                'warehouse_name' => 'Music Studio Booking supply 4 · Ayo Abebe Maplehall · Maplehall',
                'last_cost' => 2077.00,
                'lead_days' => 66,
                'next_delivery' => '2026-12-26',
                'preferred' => false,
                'quality_ok' => false
            ]
        );
        MusicStudioBookingDiary::query()->updateOrCreate(
            ['location_name' => 'Music Studio Booking diary 1 · Imani Adebayo Maplehall · Maplehall'],
            [
                'location_name' => 'Music Studio Booking diary 1 · Imani Adebayo Maplehall · Maplehall',
                'follow_up_on' => '2026-12-23',
                'severity' => 'info',
                'witness_name' => 'Imani Adebayo Maplehall',
                'cost_impact' => 2016.00,
                'public_flag' => true
            ]
        );
        MusicStudioBookingDiary::query()->updateOrCreate(
            ['location_name' => 'Music Studio Booking diary 2 · Thabo Abebe Maplehall · Maplehall'],
            [
                'location_name' => 'Music Studio Booking diary 2 · Thabo Abebe Maplehall · Maplehall',
                'follow_up_on' => '2026-12-24',
                'severity' => 'watch',
                'witness_name' => 'Thabo Abebe Maplehall',
                'cost_impact' => 2040.00,
                'public_flag' => false
            ]
        );
        MusicStudioBookingDiary::query()->updateOrCreate(
            ['location_name' => 'Music Studio Booking diary 3 · Nia Adebayo Maplehall · Maplehall'],
            [
                'location_name' => 'Music Studio Booking diary 3 · Nia Adebayo Maplehall · Maplehall',
                'follow_up_on' => '2026-12-25',
                'severity' => 'act',
                'witness_name' => 'Nia Adebayo Maplehall',
                'cost_impact' => 2064.00,
                'public_flag' => true
            ]
        );
        MusicStudioBookingDiary::query()->updateOrCreate(
            ['location_name' => 'Music Studio Booking diary 4 · Sefu Abebe Maplehall · Maplehall'],
            [
                'location_name' => 'Music Studio Booking diary 4 · Sefu Abebe Maplehall · Maplehall',
                'follow_up_on' => '2026-12-26',
                'severity' => 'stop',
                'witness_name' => 'Sefu Abebe Maplehall',
                'cost_impact' => 2088.00,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'music-studio-booking-open'],
            [
                'title' => 'How Maplehall opens Music Studio Booking',
                'excerpt' => 'Maplehall keeps Music Studio Booking on one screen so a local business team in Lagos can see jobs, stock, and cash together.',
                'body' => 'Maplehall in Lagos runs Music Studio Booking from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'music-studio-booking-monday'],
            [
                'title' => 'Music Studio Booking Monday checklist',
                'category' => 'local business',
                'body' => 'Open Music Studio Booking, then Money · Maplehall, then Diary · Maplehall. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
