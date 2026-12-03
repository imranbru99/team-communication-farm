<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TeamCommunicationFarmRecord;
use App\Models\TeamCommunicationFarmParty;
use App\Models\TeamCommunicationFarmCash;
use App\Models\TeamCommunicationFarmCrew;
use App\Models\TeamCommunicationFarmSupply;
use App\Models\TeamCommunicationFarmDiary;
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
                'name' => 'Kindredpost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3100000526',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@team-communication-farm.test'],
            [
                'name' => 'Elena Rossi Kindredpost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+31000005261',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@team-communication-farm.test'],
            [
                'name' => 'Jonas Berg Kindredpost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+31000005262',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Kindredpost',
            'legal_name' => 'Kindredpost Team Communication Farm',
            'tagline' => 'Team Communication Farm in Amsterdam',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Netherlands',
            'city' => 'Amsterdam',
            'currency' => 'EUR',
            'address' => '626 Damrak, Amsterdam, Netherlands',
            'timezone' => 'Europe/Amsterdam',
            'locale' => 'nl_NL',
            'company_phone' => '+3100000526',
            'company_email' => 'hello@team-communication-farm.test',
            'whatsapp' => '3100000526',
            'service_area' => 'Amsterdam, Netherlands',
            'tax_name' => 'BTW',
            'tax_rate' => '21',
            'invoice_prefix' => 'KIND-0526',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                TeamCommunicationFarmRecord::query()->updateOrCreate(
            ['field_code' => 'Team Communication Farm record 1 · Elena Rossi Kindredpost · Kindredpost'],
            [
                'field_code' => 'Team Communication Farm record 1 · Elena Rossi Kindredpost · Kindredpost',
                'crop_name' => 'Elena Rossi Kindredpost',
                'irrigated' => true,
                'tax_amount' => 434.00,
                'condition_note' => 'Team Communication Farm record 1 · Elena Rossi Kindredpost · Kindredpost is a agriculture row for Kindredpost in Amsterdam, Netherlands. The amount on this row is 434.00 EUR. It belongs on the Team Communication Farm book and is not reused by another application.',
                'source_name' => 'Elena Rossi Kindredpost'
            ]
        );
        TeamCommunicationFarmRecord::query()->updateOrCreate(
            ['field_code' => 'Team Communication Farm record 2 · Jonas Berg Kindredpost · Kindredpost'],
            [
                'field_code' => 'Team Communication Farm record 2 · Jonas Berg Kindredpost · Kindredpost',
                'crop_name' => 'Jonas Berg Kindredpost',
                'irrigated' => false,
                'tax_amount' => 458.00,
                'condition_note' => 'Team Communication Farm record 2 · Jonas Berg Kindredpost · Kindredpost is a agriculture row for Kindredpost in Amsterdam, Netherlands. The amount on this row is 458.00 EUR. It belongs on the Team Communication Farm book and is not reused by another application.',
                'source_name' => 'Jonas Berg Kindredpost'
            ]
        );
        TeamCommunicationFarmRecord::query()->updateOrCreate(
            ['field_code' => 'Team Communication Farm record 3 · Ines Rossi Kindredpost · Kindredpost'],
            [
                'field_code' => 'Team Communication Farm record 3 · Ines Rossi Kindredpost · Kindredpost',
                'crop_name' => 'Ines Rossi Kindredpost',
                'irrigated' => true,
                'tax_amount' => 482.00,
                'condition_note' => 'Team Communication Farm record 3 · Ines Rossi Kindredpost · Kindredpost is a agriculture row for Kindredpost in Amsterdam, Netherlands. The amount on this row is 482.00 EUR. It belongs on the Team Communication Farm book and is not reused by another application.',
                'source_name' => 'Ines Rossi Kindredpost'
            ]
        );
        TeamCommunicationFarmRecord::query()->updateOrCreate(
            ['field_code' => 'Team Communication Farm record 4 · Hugo Berg Kindredpost · Kindredpost'],
            [
                'field_code' => 'Team Communication Farm record 4 · Hugo Berg Kindredpost · Kindredpost',
                'crop_name' => 'Hugo Berg Kindredpost',
                'irrigated' => false,
                'tax_amount' => 506.00,
                'condition_note' => 'Team Communication Farm record 4 · Hugo Berg Kindredpost · Kindredpost is a agriculture row for Kindredpost in Amsterdam, Netherlands. The amount on this row is 506.00 EUR. It belongs on the Team Communication Farm book and is not reused by another application.',
                'source_name' => 'Hugo Berg Kindredpost'
            ]
        );
        TeamCommunicationFarmParty::query()->updateOrCreate(
            ['account_name' => 'Team Communication Farm party 1 · Greta Rossi Kindredpost · Kindredpost'],
            [
                'account_name' => 'Team Communication Farm party 1 · Greta Rossi Kindredpost · Kindredpost',
                'contact_name' => 'Greta Rossi Kindredpost',
                'account_note' => 'Team Communication Farm party 1 · Greta Rossi Kindredpost · Kindredpost is a agriculture row for Kindredpost in Amsterdam, Netherlands. The amount on this row is 445.00 EUR. It belongs on the Accounts · Team Communication Farm book and is not reused by another application.',
                'reference_code' => 'Amsterdam Reference 1',
                'location_name' => 'Greta Rossi Kindredpost',
                'source_name' => 'Greta Rossi Kindredpost'
            ]
        );
        TeamCommunicationFarmParty::query()->updateOrCreate(
            ['account_name' => 'Team Communication Farm party 2 · Luca Berg Kindredpost · Kindredpost'],
            [
                'account_name' => 'Team Communication Farm party 2 · Luca Berg Kindredpost · Kindredpost',
                'contact_name' => 'Luca Berg Kindredpost',
                'account_note' => 'Team Communication Farm party 2 · Luca Berg Kindredpost · Kindredpost is a agriculture row for Kindredpost in Amsterdam, Netherlands. The amount on this row is 469.00 EUR. It belongs on the Accounts · Team Communication Farm book and is not reused by another application.',
                'reference_code' => 'Amsterdam Reference 2',
                'location_name' => 'Luca Berg Kindredpost',
                'source_name' => 'Luca Berg Kindredpost'
            ]
        );
        TeamCommunicationFarmParty::query()->updateOrCreate(
            ['account_name' => 'Team Communication Farm party 3 · Freya Rossi Kindredpost · Kindredpost'],
            [
                'account_name' => 'Team Communication Farm party 3 · Freya Rossi Kindredpost · Kindredpost',
                'contact_name' => 'Freya Rossi Kindredpost',
                'account_note' => 'Team Communication Farm party 3 · Freya Rossi Kindredpost · Kindredpost is a agriculture row for Kindredpost in Amsterdam, Netherlands. The amount on this row is 493.00 EUR. It belongs on the Accounts · Team Communication Farm book and is not reused by another application.',
                'reference_code' => 'Amsterdam Reference 3',
                'location_name' => 'Freya Rossi Kindredpost',
                'source_name' => 'Freya Rossi Kindredpost'
            ]
        );
        TeamCommunicationFarmParty::query()->updateOrCreate(
            ['account_name' => 'Team Communication Farm party 4 · Mateo Berg Kindredpost · Kindredpost'],
            [
                'account_name' => 'Team Communication Farm party 4 · Mateo Berg Kindredpost · Kindredpost',
                'contact_name' => 'Mateo Berg Kindredpost',
                'account_note' => 'Team Communication Farm party 4 · Mateo Berg Kindredpost · Kindredpost is a agriculture row for Kindredpost in Amsterdam, Netherlands. The amount on this row is 517.00 EUR. It belongs on the Accounts · Team Communication Farm book and is not reused by another application.',
                'reference_code' => 'Amsterdam Reference 4',
                'location_name' => 'Mateo Berg Kindredpost',
                'source_name' => 'Mateo Berg Kindredpost'
            ]
        );
        TeamCommunicationFarmCash::query()->updateOrCreate(
            ['money_title' => 'Team Communication Farm cash 1 · Clara Rossi Kindredpost · Kindredpost'],
            [
                'money_title' => 'Team Communication Farm cash 1 · Clara Rossi Kindredpost · Kindredpost',
                'issued_on' => '2026-12-14',
                'due_on' => '2026-12-14',
                'money_state' => 'draft',
                'receipt_sent' => true,
                'money_note' => 'Team Communication Farm cash 1 · Clara Rossi Kindredpost · Kindredpost is a agriculture row for Kindredpost in Amsterdam, Netherlands. The amount on this row is 456.00 EUR. It belongs on the Money · Kindredpost book and is not reused by another application.'
            ]
        );
        TeamCommunicationFarmCash::query()->updateOrCreate(
            ['money_title' => 'Team Communication Farm cash 2 · Soren Berg Kindredpost · Kindredpost'],
            [
                'money_title' => 'Team Communication Farm cash 2 · Soren Berg Kindredpost · Kindredpost',
                'issued_on' => '2026-12-15',
                'due_on' => '2026-12-15',
                'money_state' => 'sent',
                'receipt_sent' => false,
                'money_note' => 'Team Communication Farm cash 2 · Soren Berg Kindredpost · Kindredpost is a agriculture row for Kindredpost in Amsterdam, Netherlands. The amount on this row is 480.00 EUR. It belongs on the Money · Kindredpost book and is not reused by another application.'
            ]
        );
        TeamCommunicationFarmCash::query()->updateOrCreate(
            ['money_title' => 'Team Communication Farm cash 3 · Petra Rossi Kindredpost · Kindredpost'],
            [
                'money_title' => 'Team Communication Farm cash 3 · Petra Rossi Kindredpost · Kindredpost',
                'issued_on' => '2026-12-16',
                'due_on' => '2026-12-16',
                'money_state' => 'partial',
                'receipt_sent' => true,
                'money_note' => 'Team Communication Farm cash 3 · Petra Rossi Kindredpost · Kindredpost is a agriculture row for Kindredpost in Amsterdam, Netherlands. The amount on this row is 504.00 EUR. It belongs on the Money · Kindredpost book and is not reused by another application.'
            ]
        );
        TeamCommunicationFarmCash::query()->updateOrCreate(
            ['money_title' => 'Team Communication Farm cash 4 · Nolan Berg Kindredpost · Kindredpost'],
            [
                'money_title' => 'Team Communication Farm cash 4 · Nolan Berg Kindredpost · Kindredpost',
                'issued_on' => '2026-12-17',
                'due_on' => '2026-12-17',
                'money_state' => 'paid',
                'receipt_sent' => false,
                'money_note' => 'Team Communication Farm cash 4 · Nolan Berg Kindredpost · Kindredpost is a agriculture row for Kindredpost in Amsterdam, Netherlands. The amount on this row is 528.00 EUR. It belongs on the Money · Kindredpost book and is not reused by another application.'
            ]
        );
        TeamCommunicationFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Team Communication Farm crew 1 · Elena Rossi Kindredpost · Kindredpost'],
            [
                'crew_name' => 'Team Communication Farm crew 1 · Elena Rossi Kindredpost · Kindredpost',
                'shift_name' => 'open',
                'phone_no' => 'Amsterdam Phone 1',
                'active_crew' => true,
                'skill_name' => 'Elena Rossi Kindredpost',
                'overtime_ok' => true
            ]
        );
        TeamCommunicationFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Team Communication Farm crew 2 · Jonas Berg Kindredpost · Kindredpost'],
            [
                'crew_name' => 'Team Communication Farm crew 2 · Jonas Berg Kindredpost · Kindredpost',
                'shift_name' => 'mid',
                'phone_no' => 'Amsterdam Phone 2',
                'active_crew' => false,
                'skill_name' => 'Jonas Berg Kindredpost',
                'overtime_ok' => false
            ]
        );
        TeamCommunicationFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Team Communication Farm crew 3 · Ines Rossi Kindredpost · Kindredpost'],
            [
                'crew_name' => 'Team Communication Farm crew 3 · Ines Rossi Kindredpost · Kindredpost',
                'shift_name' => 'close',
                'phone_no' => 'Amsterdam Phone 3',
                'active_crew' => true,
                'skill_name' => 'Ines Rossi Kindredpost',
                'overtime_ok' => true
            ]
        );
        TeamCommunicationFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Team Communication Farm crew 4 · Hugo Berg Kindredpost · Kindredpost'],
            [
                'crew_name' => 'Team Communication Farm crew 4 · Hugo Berg Kindredpost · Kindredpost',
                'shift_name' => 'night',
                'phone_no' => 'Amsterdam Phone 4',
                'active_crew' => false,
                'skill_name' => 'Hugo Berg Kindredpost',
                'overtime_ok' => false
            ]
        );
        TeamCommunicationFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Team Communication Farm supply 1 · Greta Rossi Kindredpost · Kindredpost'],
            [
                'supplier_name' => 'Team Communication Farm supply 1 · Greta Rossi Kindredpost · Kindredpost',
                'sku_code' => 'Amsterdam Supplier SKU 1',
                'lead_days' => 78,
                'preferred' => true,
                'quality_ok' => true,
                'supply_note' => 'Team Communication Farm supply 1 · Greta Rossi Kindredpost · Kindredpost is a agriculture row for Kindredpost in Amsterdam, Netherlands. The amount on this row is 478.00 EUR. It belongs on the Suppliers · Team Communication Farm book and is not reused by another application.'
            ]
        );
        TeamCommunicationFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Team Communication Farm supply 2 · Luca Berg Kindredpost · Kindredpost'],
            [
                'supplier_name' => 'Team Communication Farm supply 2 · Luca Berg Kindredpost · Kindredpost',
                'sku_code' => 'Amsterdam Supplier SKU 2',
                'lead_days' => 83,
                'preferred' => false,
                'quality_ok' => false,
                'supply_note' => 'Team Communication Farm supply 2 · Luca Berg Kindredpost · Kindredpost is a agriculture row for Kindredpost in Amsterdam, Netherlands. The amount on this row is 502.00 EUR. It belongs on the Suppliers · Team Communication Farm book and is not reused by another application.'
            ]
        );
        TeamCommunicationFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Team Communication Farm supply 3 · Freya Rossi Kindredpost · Kindredpost'],
            [
                'supplier_name' => 'Team Communication Farm supply 3 · Freya Rossi Kindredpost · Kindredpost',
                'sku_code' => 'Amsterdam Supplier SKU 3',
                'lead_days' => 88,
                'preferred' => true,
                'quality_ok' => true,
                'supply_note' => 'Team Communication Farm supply 3 · Freya Rossi Kindredpost · Kindredpost is a agriculture row for Kindredpost in Amsterdam, Netherlands. The amount on this row is 526.00 EUR. It belongs on the Suppliers · Team Communication Farm book and is not reused by another application.'
            ]
        );
        TeamCommunicationFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Team Communication Farm supply 4 · Mateo Berg Kindredpost · Kindredpost'],
            [
                'supplier_name' => 'Team Communication Farm supply 4 · Mateo Berg Kindredpost · Kindredpost',
                'sku_code' => 'Amsterdam Supplier SKU 4',
                'lead_days' => 3,
                'preferred' => false,
                'quality_ok' => false,
                'supply_note' => 'Team Communication Farm supply 4 · Mateo Berg Kindredpost · Kindredpost is a agriculture row for Kindredpost in Amsterdam, Netherlands. The amount on this row is 550.00 EUR. It belongs on the Suppliers · Team Communication Farm book and is not reused by another application.'
            ]
        );
        TeamCommunicationFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Team Communication Farm diary 1 · Clara Rossi Kindredpost · Kindredpost'],
            [
                'entry_title' => 'Team Communication Farm diary 1 · Clara Rossi Kindredpost · Kindredpost',
                'happened_at' => '2026-12-14 08:15:00',
                'closed_flag' => true,
                'attachment_ref' => 'Amsterdam File reference 1',
                'minutes_spent' => 78,
                'next_step' => 'Amsterdam Next step 1'
            ]
        );
        TeamCommunicationFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Team Communication Farm diary 2 · Soren Berg Kindredpost · Kindredpost'],
            [
                'entry_title' => 'Team Communication Farm diary 2 · Soren Berg Kindredpost · Kindredpost',
                'happened_at' => '2026-12-15 09:15:00',
                'closed_flag' => false,
                'attachment_ref' => 'Amsterdam File reference 2',
                'minutes_spent' => 83,
                'next_step' => 'Amsterdam Next step 2'
            ]
        );
        TeamCommunicationFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Team Communication Farm diary 3 · Petra Rossi Kindredpost · Kindredpost'],
            [
                'entry_title' => 'Team Communication Farm diary 3 · Petra Rossi Kindredpost · Kindredpost',
                'happened_at' => '2026-12-16 10:15:00',
                'closed_flag' => true,
                'attachment_ref' => 'Amsterdam File reference 3',
                'minutes_spent' => 88,
                'next_step' => 'Amsterdam Next step 3'
            ]
        );
        TeamCommunicationFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Team Communication Farm diary 4 · Nolan Berg Kindredpost · Kindredpost'],
            [
                'entry_title' => 'Team Communication Farm diary 4 · Nolan Berg Kindredpost · Kindredpost',
                'happened_at' => '2026-12-17 11:15:00',
                'closed_flag' => false,
                'attachment_ref' => 'Amsterdam File reference 4',
                'minutes_spent' => 3,
                'next_step' => 'Amsterdam Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'team-communication-farm-open'],
            [
                'title' => 'How Kindredpost opens Team Communication Farm',
                'excerpt' => 'Amsterdam is where Kindredpost put Team Communication Farm. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Kindredpost in Amsterdam runs Team Communication Farm from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'team-communication-farm-monday'],
            [
                'title' => 'Team Communication Farm Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Team Communication Farm, then Money · Kindredpost, then Diary · Kindredpost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
