<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProfessionalControlPanelRecord;
use App\Models\ProfessionalControlPanelParty;
use App\Models\ProfessionalControlPanelCash;
use App\Models\ProfessionalControlPanelCrew;
use App\Models\ProfessionalControlPanelSupply;
use App\Models\ProfessionalControlPanelDiary;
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
                'name' => 'Driftgate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+23300000630',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@professional-control-panel.test'],
            [
                'name' => 'Amara Boateng Driftgate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+233000006301',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@professional-control-panel.test'],
            [
                'name' => 'Chika Osei Driftgate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+233000006302',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Driftgate',
            'legal_name' => 'Driftgate Professional Control Panel',
            'tagline' => 'Professional Control Panel in Accra',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ghana',
            'city' => 'Accra',
            'currency' => 'GHS',
            'address' => '730 Oxford Street, Accra, Ghana',
            'timezone' => 'Africa/Accra',
            'locale' => 'en_GH',
            'company_phone' => '+23300000630',
            'company_email' => 'hello@professional-control-panel.test',
            'whatsapp' => '23300000630',
            'service_area' => 'Accra, Ghana',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'DRIF-0630',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProfessionalControlPanelRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Control Panel record 1 · Amara Boateng Driftgate · Driftgate'],
            [
                'matter_code' => 'Professional Control Panel record 1 · Amara Boateng Driftgate · Driftgate',
                'opened_on' => '2026-12-10',
                'hours_logged' => 2410.00,
                'fee_amount' => 2410.00,
                'reference_code' => 'Accra Reference 1',
                'balance_due' => 2410.00
            ]
        );
        ProfessionalControlPanelRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Control Panel record 2 · Chika Osei Driftgate · Driftgate'],
            [
                'matter_code' => 'Professional Control Panel record 2 · Chika Osei Driftgate · Driftgate',
                'opened_on' => '2026-12-11',
                'hours_logged' => 2434.00,
                'fee_amount' => 2434.00,
                'reference_code' => 'Accra Reference 2',
                'balance_due' => 2434.00
            ]
        );
        ProfessionalControlPanelRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Control Panel record 3 · Kwame Boateng Driftgate · Driftgate'],
            [
                'matter_code' => 'Professional Control Panel record 3 · Kwame Boateng Driftgate · Driftgate',
                'opened_on' => '2026-12-12',
                'hours_logged' => 2458.00,
                'fee_amount' => 2458.00,
                'reference_code' => 'Accra Reference 3',
                'balance_due' => 2458.00
            ]
        );
        ProfessionalControlPanelRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Control Panel record 4 · Amina Osei Driftgate · Driftgate'],
            [
                'matter_code' => 'Professional Control Panel record 4 · Amina Osei Driftgate · Driftgate',
                'opened_on' => '2026-12-13',
                'hours_logged' => 2482.00,
                'fee_amount' => 2482.00,
                'reference_code' => 'Accra Reference 4',
                'balance_due' => 2482.00
            ]
        );
        ProfessionalControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Professional Control Panel party 1 · Jelani Boateng Driftgate · Driftgate'],
            [
                'account_name' => 'Professional Control Panel party 1 · Jelani Boateng Driftgate · Driftgate',
                'contact_name' => 'Jelani Boateng Driftgate',
                'reference_code' => 'Accra Reference 1',
                'quantity_count' => 2,
                'window_end' => '2026-12-10 08:15:00',
                'source_name' => 'Jelani Boateng Driftgate'
            ]
        );
        ProfessionalControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Professional Control Panel party 2 · Zuri Osei Driftgate · Driftgate'],
            [
                'account_name' => 'Professional Control Panel party 2 · Zuri Osei Driftgate · Driftgate',
                'contact_name' => 'Zuri Osei Driftgate',
                'reference_code' => 'Accra Reference 2',
                'quantity_count' => 7,
                'window_end' => '2026-12-11 09:15:00',
                'source_name' => 'Zuri Osei Driftgate'
            ]
        );
        ProfessionalControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Professional Control Panel party 3 · Kofi Boateng Driftgate · Driftgate'],
            [
                'account_name' => 'Professional Control Panel party 3 · Kofi Boateng Driftgate · Driftgate',
                'contact_name' => 'Kofi Boateng Driftgate',
                'reference_code' => 'Accra Reference 3',
                'quantity_count' => 12,
                'window_end' => '2026-12-12 10:15:00',
                'source_name' => 'Kofi Boateng Driftgate'
            ]
        );
        ProfessionalControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Professional Control Panel party 4 · Ayo Osei Driftgate · Driftgate'],
            [
                'account_name' => 'Professional Control Panel party 4 · Ayo Osei Driftgate · Driftgate',
                'contact_name' => 'Ayo Osei Driftgate',
                'reference_code' => 'Accra Reference 4',
                'quantity_count' => 17,
                'window_end' => '2026-12-13 11:15:00',
                'source_name' => 'Ayo Osei Driftgate'
            ]
        );
        ProfessionalControlPanelCash::query()->updateOrCreate(
            ['money_title' => 'Professional Control Panel cash 1 · Imani Boateng Driftgate · Driftgate'],
            [
                'money_title' => 'Professional Control Panel cash 1 · Imani Boateng Driftgate · Driftgate',
                'money_state' => 'draft',
                'reference_code' => 'Accra Reference 1',
                'chase_on' => '2026-12-10',
                'receipt_sent' => true,
                'currency_code' => 'Accra Currency 1'
            ]
        );
        ProfessionalControlPanelCash::query()->updateOrCreate(
            ['money_title' => 'Professional Control Panel cash 2 · Thabo Osei Driftgate · Driftgate'],
            [
                'money_title' => 'Professional Control Panel cash 2 · Thabo Osei Driftgate · Driftgate',
                'money_state' => 'sent',
                'reference_code' => 'Accra Reference 2',
                'chase_on' => '2026-12-11',
                'receipt_sent' => false,
                'currency_code' => 'Accra Currency 2'
            ]
        );
        ProfessionalControlPanelCash::query()->updateOrCreate(
            ['money_title' => 'Professional Control Panel cash 3 · Nia Boateng Driftgate · Driftgate'],
            [
                'money_title' => 'Professional Control Panel cash 3 · Nia Boateng Driftgate · Driftgate',
                'money_state' => 'partial',
                'reference_code' => 'Accra Reference 3',
                'chase_on' => '2026-12-12',
                'receipt_sent' => true,
                'currency_code' => 'Accra Currency 3'
            ]
        );
        ProfessionalControlPanelCash::query()->updateOrCreate(
            ['money_title' => 'Professional Control Panel cash 4 · Sefu Osei Driftgate · Driftgate'],
            [
                'money_title' => 'Professional Control Panel cash 4 · Sefu Osei Driftgate · Driftgate',
                'money_state' => 'paid',
                'reference_code' => 'Accra Reference 4',
                'chase_on' => '2026-12-13',
                'receipt_sent' => false,
                'currency_code' => 'Accra Currency 4'
            ]
        );
        ProfessionalControlPanelCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Control Panel crew 1 · Amara Boateng Driftgate · Driftgate'],
            [
                'role_title' => 'Professional Control Panel crew 1 · Amara Boateng Driftgate · Driftgate',
                'shift_name' => 'open',
                'hourly_rate' => 2443.00,
                'hired_on' => '2026-12-10',
                'station_name' => 'Amara Boateng Driftgate',
                'badge_code' => 'Accra Badge 1'
            ]
        );
        ProfessionalControlPanelCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Control Panel crew 2 · Chika Osei Driftgate · Driftgate'],
            [
                'role_title' => 'Professional Control Panel crew 2 · Chika Osei Driftgate · Driftgate',
                'shift_name' => 'mid',
                'hourly_rate' => 2467.00,
                'hired_on' => '2026-12-11',
                'station_name' => 'Chika Osei Driftgate',
                'badge_code' => 'Accra Badge 2'
            ]
        );
        ProfessionalControlPanelCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Control Panel crew 3 · Kwame Boateng Driftgate · Driftgate'],
            [
                'role_title' => 'Professional Control Panel crew 3 · Kwame Boateng Driftgate · Driftgate',
                'shift_name' => 'close',
                'hourly_rate' => 2491.00,
                'hired_on' => '2026-12-12',
                'station_name' => 'Kwame Boateng Driftgate',
                'badge_code' => 'Accra Badge 3'
            ]
        );
        ProfessionalControlPanelCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Control Panel crew 4 · Amina Osei Driftgate · Driftgate'],
            [
                'role_title' => 'Professional Control Panel crew 4 · Amina Osei Driftgate · Driftgate',
                'shift_name' => 'night',
                'hourly_rate' => 2515.00,
                'hired_on' => '2026-12-13',
                'station_name' => 'Amina Osei Driftgate',
                'badge_code' => 'Accra Badge 4'
            ]
        );
        ProfessionalControlPanelSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Control Panel supply 1 · Jelani Boateng Driftgate · Driftgate'],
            [
                'item_name' => 'Professional Control Panel supply 1 · Jelani Boateng Driftgate · Driftgate',
                'sku_code' => 'Accra Supplier SKU 1',
                'pack_qty' => 2,
                'contract_until' => '2026-12-10',
                'warehouse_name' => 'Jelani Boateng Driftgate',
                'currency_code' => 'Accra Currency 1'
            ]
        );
        ProfessionalControlPanelSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Control Panel supply 2 · Zuri Osei Driftgate · Driftgate'],
            [
                'item_name' => 'Professional Control Panel supply 2 · Zuri Osei Driftgate · Driftgate',
                'sku_code' => 'Accra Supplier SKU 2',
                'pack_qty' => 7,
                'contract_until' => '2026-12-11',
                'warehouse_name' => 'Zuri Osei Driftgate',
                'currency_code' => 'Accra Currency 2'
            ]
        );
        ProfessionalControlPanelSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Control Panel supply 3 · Kofi Boateng Driftgate · Driftgate'],
            [
                'item_name' => 'Professional Control Panel supply 3 · Kofi Boateng Driftgate · Driftgate',
                'sku_code' => 'Accra Supplier SKU 3',
                'pack_qty' => 12,
                'contract_until' => '2026-12-12',
                'warehouse_name' => 'Kofi Boateng Driftgate',
                'currency_code' => 'Accra Currency 3'
            ]
        );
        ProfessionalControlPanelSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Control Panel supply 4 · Ayo Osei Driftgate · Driftgate'],
            [
                'item_name' => 'Professional Control Panel supply 4 · Ayo Osei Driftgate · Driftgate',
                'sku_code' => 'Accra Supplier SKU 4',
                'pack_qty' => 17,
                'contract_until' => '2026-12-13',
                'warehouse_name' => 'Ayo Osei Driftgate',
                'currency_code' => 'Accra Currency 4'
            ]
        );
        ProfessionalControlPanelDiary::query()->updateOrCreate(
            ['location_name' => 'Professional Control Panel diary 1 · Imani Boateng Driftgate · Driftgate'],
            [
                'location_name' => 'Professional Control Panel diary 1 · Imani Boateng Driftgate · Driftgate',
                'severity' => 'info',
                'attachment_ref' => 'Accra File reference 1',
                'public_flag' => true,
                'happened_on' => '2026-12-10',
                'happened_at' => '2026-12-10 08:15:00'
            ]
        );
        ProfessionalControlPanelDiary::query()->updateOrCreate(
            ['location_name' => 'Professional Control Panel diary 2 · Thabo Osei Driftgate · Driftgate'],
            [
                'location_name' => 'Professional Control Panel diary 2 · Thabo Osei Driftgate · Driftgate',
                'severity' => 'watch',
                'attachment_ref' => 'Accra File reference 2',
                'public_flag' => false,
                'happened_on' => '2026-12-11',
                'happened_at' => '2026-12-11 09:15:00'
            ]
        );
        ProfessionalControlPanelDiary::query()->updateOrCreate(
            ['location_name' => 'Professional Control Panel diary 3 · Nia Boateng Driftgate · Driftgate'],
            [
                'location_name' => 'Professional Control Panel diary 3 · Nia Boateng Driftgate · Driftgate',
                'severity' => 'act',
                'attachment_ref' => 'Accra File reference 3',
                'public_flag' => true,
                'happened_on' => '2026-12-12',
                'happened_at' => '2026-12-12 10:15:00'
            ]
        );
        ProfessionalControlPanelDiary::query()->updateOrCreate(
            ['location_name' => 'Professional Control Panel diary 4 · Sefu Osei Driftgate · Driftgate'],
            [
                'location_name' => 'Professional Control Panel diary 4 · Sefu Osei Driftgate · Driftgate',
                'severity' => 'stop',
                'attachment_ref' => 'Accra File reference 4',
                'public_flag' => false,
                'happened_on' => '2026-12-13',
                'happened_at' => '2026-12-13 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'professional-control-panel-open'],
            [
                'title' => 'How Driftgate opens Professional Control Panel',
                'excerpt' => 'Accra is where Driftgate put Professional Control Panel. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Driftgate in Accra runs Professional Control Panel from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'professional-control-panel-monday'],
            [
                'title' => 'Professional Control Panel Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Professional Control Panel, then Money · Driftgate, then Diary · Driftgate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
