<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ShipmentTrackerRecord;
use App\Models\ShipmentTrackerParty;
use App\Models\ShipmentTrackerCash;
use App\Models\ShipmentTrackerCrew;
use App\Models\ShipmentTrackerSupply;
use App\Models\ShipmentTrackerDiary;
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
                'name' => 'Brightline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6600000456',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@shipment-tracker.test'],
            [
                'name' => 'Hana Suzuki Brightline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+66000004561',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@shipment-tracker.test'],
            [
                'name' => 'Kenji Sato Brightline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+66000004562',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Brightline',
            'legal_name' => 'Brightline Shipment Tracker',
            'tagline' => 'Shipment Tracker in Bangkok',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Thailand',
            'city' => 'Bangkok',
            'currency' => 'THB',
            'address' => '556 Sukhumvit, Bangkok, Thailand',
            'timezone' => 'Asia/Bangkok',
            'locale' => 'th_TH',
            'company_phone' => '+6600000456',
            'company_email' => 'hello@shipment-tracker.test',
            'whatsapp' => '6600000456',
            'service_area' => 'Bangkok, Thailand',
            'tax_name' => 'VAT',
            'tax_rate' => '7',
            'invoice_prefix' => 'BRIG-0456',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ShipmentTrackerRecord::query()->updateOrCreate(
            ['waybill_no' => 'Shipment Tracker record 1 · Hana Suzuki Brightline · Brightline'],
            [
                'waybill_no' => 'Shipment Tracker record 1 · Hana Suzuki Brightline · Brightline',
                'consignee' => 'Bangkok Consignee 1',
                'departed_at' => '2026-12-25 08:15:00',
                'lane_name' => 'Hana Suzuki Brightline',
                'delivered' => true,
                'external_ref' => 'Bangkok External reference 1'
            ]
        );
        ShipmentTrackerRecord::query()->updateOrCreate(
            ['waybill_no' => 'Shipment Tracker record 2 · Kenji Sato Brightline · Brightline'],
            [
                'waybill_no' => 'Shipment Tracker record 2 · Kenji Sato Brightline · Brightline',
                'consignee' => 'Bangkok Consignee 2',
                'departed_at' => '2026-12-26 09:15:00',
                'lane_name' => 'Kenji Sato Brightline',
                'delivered' => false,
                'external_ref' => 'Bangkok External reference 2'
            ]
        );
        ShipmentTrackerRecord::query()->updateOrCreate(
            ['waybill_no' => 'Shipment Tracker record 3 · Mei Suzuki Brightline · Brightline'],
            [
                'waybill_no' => 'Shipment Tracker record 3 · Mei Suzuki Brightline · Brightline',
                'consignee' => 'Bangkok Consignee 3',
                'departed_at' => '2026-12-27 10:15:00',
                'lane_name' => 'Mei Suzuki Brightline',
                'delivered' => true,
                'external_ref' => 'Bangkok External reference 3'
            ]
        );
        ShipmentTrackerRecord::query()->updateOrCreate(
            ['waybill_no' => 'Shipment Tracker record 4 · Sora Sato Brightline · Brightline'],
            [
                'waybill_no' => 'Shipment Tracker record 4 · Sora Sato Brightline · Brightline',
                'consignee' => 'Bangkok Consignee 4',
                'departed_at' => '2026-12-01 11:15:00',
                'lane_name' => 'Sora Sato Brightline',
                'delivered' => false,
                'external_ref' => 'Bangkok External reference 4'
            ]
        );
        ShipmentTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Shipment Tracker party 1 · Minh Suzuki Brightline · Brightline'],
            [
                'account_name' => 'Shipment Tracker party 1 · Minh Suzuki Brightline · Brightline',
                'contact_name' => 'Minh Suzuki Brightline',
                'credit_ok' => true,
                'reference_code' => 'Bangkok Reference 1',
                'due_on' => '2026-12-25',
                'window_start' => '2026-12-25 08:15:00'
            ]
        );
        ShipmentTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Shipment Tracker party 2 · Aya Sato Brightline · Brightline'],
            [
                'account_name' => 'Shipment Tracker party 2 · Aya Sato Brightline · Brightline',
                'contact_name' => 'Aya Sato Brightline',
                'credit_ok' => false,
                'reference_code' => 'Bangkok Reference 2',
                'due_on' => '2026-12-26',
                'window_start' => '2026-12-26 09:15:00'
            ]
        );
        ShipmentTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Shipment Tracker party 3 · Wei Suzuki Brightline · Brightline'],
            [
                'account_name' => 'Shipment Tracker party 3 · Wei Suzuki Brightline · Brightline',
                'contact_name' => 'Wei Suzuki Brightline',
                'credit_ok' => true,
                'reference_code' => 'Bangkok Reference 3',
                'due_on' => '2026-12-27',
                'window_start' => '2026-12-27 10:15:00'
            ]
        );
        ShipmentTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Shipment Tracker party 4 · Haruto Sato Brightline · Brightline'],
            [
                'account_name' => 'Shipment Tracker party 4 · Haruto Sato Brightline · Brightline',
                'contact_name' => 'Haruto Sato Brightline',
                'credit_ok' => false,
                'reference_code' => 'Bangkok Reference 4',
                'due_on' => '2026-12-01',
                'window_start' => '2026-12-01 11:15:00'
            ]
        );
        ShipmentTrackerCash::query()->updateOrCreate(
            ['currency_code' => 'Shipment Tracker cash 1 · Linh Suzuki Brightline · Brightline'],
            [
                'currency_code' => 'Shipment Tracker cash 1 · Linh Suzuki Brightline · Brightline',
                'approved_flag' => true,
                'money_note' => 'Shipment Tracker cash 1 · Linh Suzuki Brightline · Brightline is a transport row for Brightline in Bangkok, Thailand. The amount on this row is 3926.00 THB. It belongs on the Money · Brightline book and is not reused by another application.',
                'money_state' => 'draft',
                'chase_on' => '2026-12-25',
                'receipt_sent' => true
            ]
        );
        ShipmentTrackerCash::query()->updateOrCreate(
            ['currency_code' => 'Shipment Tracker cash 2 · Jiwoo Sato Brightline · Brightline'],
            [
                'currency_code' => 'Shipment Tracker cash 2 · Jiwoo Sato Brightline · Brightline',
                'approved_flag' => false,
                'money_note' => 'Shipment Tracker cash 2 · Jiwoo Sato Brightline · Brightline is a transport row for Brightline in Bangkok, Thailand. The amount on this row is 3950.00 THB. It belongs on the Money · Brightline book and is not reused by another application.',
                'money_state' => 'sent',
                'chase_on' => '2026-12-26',
                'receipt_sent' => false
            ]
        );
        ShipmentTrackerCash::query()->updateOrCreate(
            ['currency_code' => 'Shipment Tracker cash 3 · An Suzuki Brightline · Brightline'],
            [
                'currency_code' => 'Shipment Tracker cash 3 · An Suzuki Brightline · Brightline',
                'approved_flag' => true,
                'money_note' => 'Shipment Tracker cash 3 · An Suzuki Brightline · Brightline is a transport row for Brightline in Bangkok, Thailand. The amount on this row is 3974.00 THB. It belongs on the Money · Brightline book and is not reused by another application.',
                'money_state' => 'partial',
                'chase_on' => '2026-12-27',
                'receipt_sent' => true
            ]
        );
        ShipmentTrackerCash::query()->updateOrCreate(
            ['currency_code' => 'Shipment Tracker cash 4 · Riku Sato Brightline · Brightline'],
            [
                'currency_code' => 'Shipment Tracker cash 4 · Riku Sato Brightline · Brightline',
                'approved_flag' => false,
                'money_note' => 'Shipment Tracker cash 4 · Riku Sato Brightline · Brightline is a transport row for Brightline in Bangkok, Thailand. The amount on this row is 3998.00 THB. It belongs on the Money · Brightline book and is not reused by another application.',
                'money_state' => 'paid',
                'chase_on' => '2026-12-01',
                'receipt_sent' => false
            ]
        );
        ShipmentTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Shipment Tracker crew 1 · Hana Suzuki Brightline · Brightline'],
            [
                'crew_name' => 'Shipment Tracker crew 1 · Hana Suzuki Brightline · Brightline',
                'role_title' => 'Bangkok Role title 1',
                'shift_name' => 'open',
                'phone_no' => 'Bangkok Phone 1',
                'emergency_name' => 'Hana Suzuki Brightline',
                'language_name' => 'Hana Suzuki Brightline'
            ]
        );
        ShipmentTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Shipment Tracker crew 2 · Kenji Sato Brightline · Brightline'],
            [
                'crew_name' => 'Shipment Tracker crew 2 · Kenji Sato Brightline · Brightline',
                'role_title' => 'Bangkok Role title 2',
                'shift_name' => 'mid',
                'phone_no' => 'Bangkok Phone 2',
                'emergency_name' => 'Kenji Sato Brightline',
                'language_name' => 'Kenji Sato Brightline'
            ]
        );
        ShipmentTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Shipment Tracker crew 3 · Mei Suzuki Brightline · Brightline'],
            [
                'crew_name' => 'Shipment Tracker crew 3 · Mei Suzuki Brightline · Brightline',
                'role_title' => 'Bangkok Role title 3',
                'shift_name' => 'close',
                'phone_no' => 'Bangkok Phone 3',
                'emergency_name' => 'Mei Suzuki Brightline',
                'language_name' => 'Mei Suzuki Brightline'
            ]
        );
        ShipmentTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Shipment Tracker crew 4 · Sora Sato Brightline · Brightline'],
            [
                'crew_name' => 'Shipment Tracker crew 4 · Sora Sato Brightline · Brightline',
                'role_title' => 'Bangkok Role title 4',
                'shift_name' => 'night',
                'phone_no' => 'Bangkok Phone 4',
                'emergency_name' => 'Sora Sato Brightline',
                'language_name' => 'Sora Sato Brightline'
            ]
        );
        ShipmentTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Shipment Tracker supply 1 · Minh Suzuki Brightline · Brightline'],
            [
                'supplier_name' => 'Shipment Tracker supply 1 · Minh Suzuki Brightline · Brightline',
                'item_name' => 'Minh Suzuki Brightline',
                'sku_code' => 'Bangkok Supplier SKU 1',
                'min_order' => 8,
                'contract_until' => '2026-12-25',
                'quality_ok' => true
            ]
        );
        ShipmentTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Shipment Tracker supply 2 · Aya Sato Brightline · Brightline'],
            [
                'supplier_name' => 'Shipment Tracker supply 2 · Aya Sato Brightline · Brightline',
                'item_name' => 'Aya Sato Brightline',
                'sku_code' => 'Bangkok Supplier SKU 2',
                'min_order' => 13,
                'contract_until' => '2026-12-26',
                'quality_ok' => false
            ]
        );
        ShipmentTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Shipment Tracker supply 3 · Wei Suzuki Brightline · Brightline'],
            [
                'supplier_name' => 'Shipment Tracker supply 3 · Wei Suzuki Brightline · Brightline',
                'item_name' => 'Wei Suzuki Brightline',
                'sku_code' => 'Bangkok Supplier SKU 3',
                'min_order' => 18,
                'contract_until' => '2026-12-27',
                'quality_ok' => true
            ]
        );
        ShipmentTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Shipment Tracker supply 4 · Haruto Sato Brightline · Brightline'],
            [
                'supplier_name' => 'Shipment Tracker supply 4 · Haruto Sato Brightline · Brightline',
                'item_name' => 'Haruto Sato Brightline',
                'sku_code' => 'Bangkok Supplier SKU 4',
                'min_order' => 23,
                'contract_until' => '2026-12-01',
                'quality_ok' => false
            ]
        );
        ShipmentTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Shipment Tracker diary 1 · Linh Suzuki Brightline · Brightline'],
            [
                'entry_title' => 'Shipment Tracker diary 1 · Linh Suzuki Brightline · Brightline',
                'happened_on' => '2026-12-25',
                'owner_name' => 'Linh Suzuki Brightline',
                'follow_up_on' => '2026-12-25',
                'cost_impact' => 3959.00,
                'diary_note' => 'Shipment Tracker diary 1 · Linh Suzuki Brightline · Brightline is a transport row for Brightline in Bangkok, Thailand. The amount on this row is 3959.00 THB. It belongs on the Diary · Brightline book and is not reused by another application.'
            ]
        );
        ShipmentTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Shipment Tracker diary 2 · Jiwoo Sato Brightline · Brightline'],
            [
                'entry_title' => 'Shipment Tracker diary 2 · Jiwoo Sato Brightline · Brightline',
                'happened_on' => '2026-12-26',
                'owner_name' => 'Jiwoo Sato Brightline',
                'follow_up_on' => '2026-12-26',
                'cost_impact' => 3983.00,
                'diary_note' => 'Shipment Tracker diary 2 · Jiwoo Sato Brightline · Brightline is a transport row for Brightline in Bangkok, Thailand. The amount on this row is 3983.00 THB. It belongs on the Diary · Brightline book and is not reused by another application.'
            ]
        );
        ShipmentTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Shipment Tracker diary 3 · An Suzuki Brightline · Brightline'],
            [
                'entry_title' => 'Shipment Tracker diary 3 · An Suzuki Brightline · Brightline',
                'happened_on' => '2026-12-27',
                'owner_name' => 'An Suzuki Brightline',
                'follow_up_on' => '2026-12-27',
                'cost_impact' => 4007.00,
                'diary_note' => 'Shipment Tracker diary 3 · An Suzuki Brightline · Brightline is a transport row for Brightline in Bangkok, Thailand. The amount on this row is 4007.00 THB. It belongs on the Diary · Brightline book and is not reused by another application.'
            ]
        );
        ShipmentTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Shipment Tracker diary 4 · Riku Sato Brightline · Brightline'],
            [
                'entry_title' => 'Shipment Tracker diary 4 · Riku Sato Brightline · Brightline',
                'happened_on' => '2026-12-01',
                'owner_name' => 'Riku Sato Brightline',
                'follow_up_on' => '2026-12-01',
                'cost_impact' => 4031.00,
                'diary_note' => 'Shipment Tracker diary 4 · Riku Sato Brightline · Brightline is a transport row for Brightline in Bangkok, Thailand. The amount on this row is 4031.00 THB. It belongs on the Diary · Brightline book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'shipment-tracker-open'],
            [
                'title' => 'How Brightline opens Shipment Tracker',
                'excerpt' => 'For transport in Bangkok, Brightline uses Shipment Tracker instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Brightline in Bangkok runs Shipment Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'shipment-tracker-monday'],
            [
                'title' => 'Shipment Tracker Monday checklist',
                'category' => 'transport',
                'body' => 'Open Shipment Tracker, then Money · Brightline, then Diary · Brightline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
