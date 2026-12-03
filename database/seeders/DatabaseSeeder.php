<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DocumentControlRecord;
use App\Models\DocumentControlParty;
use App\Models\DocumentControlCash;
use App\Models\DocumentControlCrew;
use App\Models\DocumentControlSupply;
use App\Models\DocumentControlDiary;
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
                'name' => 'Fablehouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6300000182',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@document-control.test'],
            [
                'name' => 'Hana Nguyen Fablehouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+63000001821',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@document-control.test'],
            [
                'name' => 'Kenji Tran Fablehouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+63000001822',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fablehouse',
            'legal_name' => 'Fablehouse Document Control',
            'tagline' => 'Document Control in Manila',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Philippines',
            'city' => 'Manila',
            'currency' => 'PHP',
            'address' => '282 Ayala Avenue, Manila, Philippines',
            'timezone' => 'Asia/Manila',
            'locale' => 'en_PH',
            'company_phone' => '+6300000182',
            'company_email' => 'hello@document-control.test',
            'whatsapp' => '6300000182',
            'service_area' => 'Manila, Philippines',
            'tax_name' => 'VAT',
            'tax_rate' => '12',
            'invoice_prefix' => 'FABL-0182',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                DocumentControlRecord::query()->updateOrCreate(
            ['work_order_no' => 'Document Control record 1 · Hana Nguyen Fablehouse · Fablehouse'],
            [
                'work_order_no' => 'Document Control record 1 · Hana Nguyen Fablehouse · Fablehouse',
                'batch_code' => 'Manila Batch 1',
                'qty_good' => 4,
                'plant_note' => 'Document Control record 1 · Hana Nguyen Fablehouse · Fablehouse is a manufacturing row for Fablehouse in Manila, Philippines. The amount on this row is 3498.00 PHP. It belongs on the Document Control book and is not reused by another application.',
                'priority_band' => 'low',
                'source_name' => 'Hana Nguyen Fablehouse'
            ]
        );
        DocumentControlRecord::query()->updateOrCreate(
            ['work_order_no' => 'Document Control record 2 · Kenji Tran Fablehouse · Fablehouse'],
            [
                'work_order_no' => 'Document Control record 2 · Kenji Tran Fablehouse · Fablehouse',
                'batch_code' => 'Manila Batch 2',
                'qty_good' => 9,
                'plant_note' => 'Document Control record 2 · Kenji Tran Fablehouse · Fablehouse is a manufacturing row for Fablehouse in Manila, Philippines. The amount on this row is 3522.00 PHP. It belongs on the Document Control book and is not reused by another application.',
                'priority_band' => 'normal',
                'source_name' => 'Kenji Tran Fablehouse'
            ]
        );
        DocumentControlRecord::query()->updateOrCreate(
            ['work_order_no' => 'Document Control record 3 · Mei Nguyen Fablehouse · Fablehouse'],
            [
                'work_order_no' => 'Document Control record 3 · Mei Nguyen Fablehouse · Fablehouse',
                'batch_code' => 'Manila Batch 3',
                'qty_good' => 14,
                'plant_note' => 'Document Control record 3 · Mei Nguyen Fablehouse · Fablehouse is a manufacturing row for Fablehouse in Manila, Philippines. The amount on this row is 3546.00 PHP. It belongs on the Document Control book and is not reused by another application.',
                'priority_band' => 'high',
                'source_name' => 'Mei Nguyen Fablehouse'
            ]
        );
        DocumentControlRecord::query()->updateOrCreate(
            ['work_order_no' => 'Document Control record 4 · Sora Tran Fablehouse · Fablehouse'],
            [
                'work_order_no' => 'Document Control record 4 · Sora Tran Fablehouse · Fablehouse',
                'batch_code' => 'Manila Batch 4',
                'qty_good' => 19,
                'plant_note' => 'Document Control record 4 · Sora Tran Fablehouse · Fablehouse is a manufacturing row for Fablehouse in Manila, Philippines. The amount on this row is 3570.00 PHP. It belongs on the Document Control book and is not reused by another application.',
                'priority_band' => 'urgent',
                'source_name' => 'Sora Tran Fablehouse'
            ]
        );
        DocumentControlParty::query()->updateOrCreate(
            ['account_name' => 'Document Control party 1 · Minh Nguyen Fablehouse · Fablehouse'],
            [
                'account_name' => 'Document Control party 1 · Minh Nguyen Fablehouse · Fablehouse',
                'contact_name' => 'Minh Nguyen Fablehouse',
                'city_name' => 'Minh Nguyen Fablehouse',
                'reference_code' => 'Manila Reference 1',
                'opened_on' => '2026-12-21',
                'handler_name' => 'Minh Nguyen Fablehouse'
            ]
        );
        DocumentControlParty::query()->updateOrCreate(
            ['account_name' => 'Document Control party 2 · Aya Tran Fablehouse · Fablehouse'],
            [
                'account_name' => 'Document Control party 2 · Aya Tran Fablehouse · Fablehouse',
                'contact_name' => 'Aya Tran Fablehouse',
                'city_name' => 'Aya Tran Fablehouse',
                'reference_code' => 'Manila Reference 2',
                'opened_on' => '2026-12-22',
                'handler_name' => 'Aya Tran Fablehouse'
            ]
        );
        DocumentControlParty::query()->updateOrCreate(
            ['account_name' => 'Document Control party 3 · Wei Nguyen Fablehouse · Fablehouse'],
            [
                'account_name' => 'Document Control party 3 · Wei Nguyen Fablehouse · Fablehouse',
                'contact_name' => 'Wei Nguyen Fablehouse',
                'city_name' => 'Wei Nguyen Fablehouse',
                'reference_code' => 'Manila Reference 3',
                'opened_on' => '2026-12-23',
                'handler_name' => 'Wei Nguyen Fablehouse'
            ]
        );
        DocumentControlParty::query()->updateOrCreate(
            ['account_name' => 'Document Control party 4 · Haruto Tran Fablehouse · Fablehouse'],
            [
                'account_name' => 'Document Control party 4 · Haruto Tran Fablehouse · Fablehouse',
                'contact_name' => 'Haruto Tran Fablehouse',
                'city_name' => 'Haruto Tran Fablehouse',
                'reference_code' => 'Manila Reference 4',
                'opened_on' => '2026-12-24',
                'handler_name' => 'Haruto Tran Fablehouse'
            ]
        );
        DocumentControlCash::query()->updateOrCreate(
            ['payer_name' => 'Document Control cash 1 · Linh Nguyen Fablehouse · Fablehouse'],
            [
                'payer_name' => 'Document Control cash 1 · Linh Nguyen Fablehouse · Fablehouse',
                'issued_on' => '2026-12-21',
                'net_amount' => 3520.00,
                'money_state' => 'draft',
                'chase_on' => '2026-12-21',
                'currency_code' => 'Manila Currency 1'
            ]
        );
        DocumentControlCash::query()->updateOrCreate(
            ['payer_name' => 'Document Control cash 2 · Jiwoo Tran Fablehouse · Fablehouse'],
            [
                'payer_name' => 'Document Control cash 2 · Jiwoo Tran Fablehouse · Fablehouse',
                'issued_on' => '2026-12-22',
                'net_amount' => 3544.00,
                'money_state' => 'sent',
                'chase_on' => '2026-12-22',
                'currency_code' => 'Manila Currency 2'
            ]
        );
        DocumentControlCash::query()->updateOrCreate(
            ['payer_name' => 'Document Control cash 3 · An Nguyen Fablehouse · Fablehouse'],
            [
                'payer_name' => 'Document Control cash 3 · An Nguyen Fablehouse · Fablehouse',
                'issued_on' => '2026-12-23',
                'net_amount' => 3568.00,
                'money_state' => 'partial',
                'chase_on' => '2026-12-23',
                'currency_code' => 'Manila Currency 3'
            ]
        );
        DocumentControlCash::query()->updateOrCreate(
            ['payer_name' => 'Document Control cash 4 · Riku Tran Fablehouse · Fablehouse'],
            [
                'payer_name' => 'Document Control cash 4 · Riku Tran Fablehouse · Fablehouse',
                'issued_on' => '2026-12-24',
                'net_amount' => 3592.00,
                'money_state' => 'paid',
                'chase_on' => '2026-12-24',
                'currency_code' => 'Manila Currency 4'
            ]
        );
        DocumentControlCrew::query()->updateOrCreate(
            ['role_title' => 'Document Control crew 1 · Hana Nguyen Fablehouse · Fablehouse'],
            [
                'role_title' => 'Document Control crew 1 · Hana Nguyen Fablehouse · Fablehouse',
                'shift_name' => 'open',
                'hired_on' => '2026-12-21',
                'station_name' => 'Hana Nguyen Fablehouse',
                'crew_note' => 'Document Control crew 1 · Hana Nguyen Fablehouse · Fablehouse is a manufacturing row for Fablehouse in Manila, Philippines. The amount on this row is 3531.00 PHP. It belongs on the Crew · Manila book and is not reused by another application.',
                'emergency_name' => 'Hana Nguyen Fablehouse'
            ]
        );
        DocumentControlCrew::query()->updateOrCreate(
            ['role_title' => 'Document Control crew 2 · Kenji Tran Fablehouse · Fablehouse'],
            [
                'role_title' => 'Document Control crew 2 · Kenji Tran Fablehouse · Fablehouse',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-22',
                'station_name' => 'Kenji Tran Fablehouse',
                'crew_note' => 'Document Control crew 2 · Kenji Tran Fablehouse · Fablehouse is a manufacturing row for Fablehouse in Manila, Philippines. The amount on this row is 3555.00 PHP. It belongs on the Crew · Manila book and is not reused by another application.',
                'emergency_name' => 'Kenji Tran Fablehouse'
            ]
        );
        DocumentControlCrew::query()->updateOrCreate(
            ['role_title' => 'Document Control crew 3 · Mei Nguyen Fablehouse · Fablehouse'],
            [
                'role_title' => 'Document Control crew 3 · Mei Nguyen Fablehouse · Fablehouse',
                'shift_name' => 'close',
                'hired_on' => '2026-12-23',
                'station_name' => 'Mei Nguyen Fablehouse',
                'crew_note' => 'Document Control crew 3 · Mei Nguyen Fablehouse · Fablehouse is a manufacturing row for Fablehouse in Manila, Philippines. The amount on this row is 3579.00 PHP. It belongs on the Crew · Manila book and is not reused by another application.',
                'emergency_name' => 'Mei Nguyen Fablehouse'
            ]
        );
        DocumentControlCrew::query()->updateOrCreate(
            ['role_title' => 'Document Control crew 4 · Sora Tran Fablehouse · Fablehouse'],
            [
                'role_title' => 'Document Control crew 4 · Sora Tran Fablehouse · Fablehouse',
                'shift_name' => 'night',
                'hired_on' => '2026-12-24',
                'station_name' => 'Sora Tran Fablehouse',
                'crew_note' => 'Document Control crew 4 · Sora Tran Fablehouse · Fablehouse is a manufacturing row for Fablehouse in Manila, Philippines. The amount on this row is 3603.00 PHP. It belongs on the Crew · Manila book and is not reused by another application.',
                'emergency_name' => 'Sora Tran Fablehouse'
            ]
        );
        DocumentControlSupply::query()->updateOrCreate(
            ['item_name' => 'Document Control supply 1 · Minh Nguyen Fablehouse · Fablehouse'],
            [
                'item_name' => 'Document Control supply 1 · Minh Nguyen Fablehouse · Fablehouse',
                'sku_code' => 'Manila Supplier SKU 1',
                'preferred' => true,
                'contact_name' => 'Minh Nguyen Fablehouse',
                'contract_until' => '2026-12-21',
                'tax_number' => 'Manila Tax number 1'
            ]
        );
        DocumentControlSupply::query()->updateOrCreate(
            ['item_name' => 'Document Control supply 2 · Aya Tran Fablehouse · Fablehouse'],
            [
                'item_name' => 'Document Control supply 2 · Aya Tran Fablehouse · Fablehouse',
                'sku_code' => 'Manila Supplier SKU 2',
                'preferred' => false,
                'contact_name' => 'Aya Tran Fablehouse',
                'contract_until' => '2026-12-22',
                'tax_number' => 'Manila Tax number 2'
            ]
        );
        DocumentControlSupply::query()->updateOrCreate(
            ['item_name' => 'Document Control supply 3 · Wei Nguyen Fablehouse · Fablehouse'],
            [
                'item_name' => 'Document Control supply 3 · Wei Nguyen Fablehouse · Fablehouse',
                'sku_code' => 'Manila Supplier SKU 3',
                'preferred' => true,
                'contact_name' => 'Wei Nguyen Fablehouse',
                'contract_until' => '2026-12-23',
                'tax_number' => 'Manila Tax number 3'
            ]
        );
        DocumentControlSupply::query()->updateOrCreate(
            ['item_name' => 'Document Control supply 4 · Haruto Tran Fablehouse · Fablehouse'],
            [
                'item_name' => 'Document Control supply 4 · Haruto Tran Fablehouse · Fablehouse',
                'sku_code' => 'Manila Supplier SKU 4',
                'preferred' => false,
                'contact_name' => 'Haruto Tran Fablehouse',
                'contract_until' => '2026-12-24',
                'tax_number' => 'Manila Tax number 4'
            ]
        );
        DocumentControlDiary::query()->updateOrCreate(
            ['owner_name' => 'Document Control diary 1 · Linh Nguyen Fablehouse · Fablehouse'],
            [
                'owner_name' => 'Document Control diary 1 · Linh Nguyen Fablehouse · Fablehouse',
                'location_name' => 'Linh Nguyen Fablehouse',
                'follow_up_on' => '2026-12-21',
                'entry_body' => 'Document Control diary 1 · Linh Nguyen Fablehouse · Fablehouse is a manufacturing row for Fablehouse in Manila, Philippines. The amount on this row is 3553.00 PHP. It belongs on the Diary · Fablehouse book and is not reused by another application.',
                'public_flag' => true,
                'happened_on' => '2026-12-21'
            ]
        );
        DocumentControlDiary::query()->updateOrCreate(
            ['owner_name' => 'Document Control diary 2 · Jiwoo Tran Fablehouse · Fablehouse'],
            [
                'owner_name' => 'Document Control diary 2 · Jiwoo Tran Fablehouse · Fablehouse',
                'location_name' => 'Jiwoo Tran Fablehouse',
                'follow_up_on' => '2026-12-22',
                'entry_body' => 'Document Control diary 2 · Jiwoo Tran Fablehouse · Fablehouse is a manufacturing row for Fablehouse in Manila, Philippines. The amount on this row is 3577.00 PHP. It belongs on the Diary · Fablehouse book and is not reused by another application.',
                'public_flag' => false,
                'happened_on' => '2026-12-22'
            ]
        );
        DocumentControlDiary::query()->updateOrCreate(
            ['owner_name' => 'Document Control diary 3 · An Nguyen Fablehouse · Fablehouse'],
            [
                'owner_name' => 'Document Control diary 3 · An Nguyen Fablehouse · Fablehouse',
                'location_name' => 'An Nguyen Fablehouse',
                'follow_up_on' => '2026-12-23',
                'entry_body' => 'Document Control diary 3 · An Nguyen Fablehouse · Fablehouse is a manufacturing row for Fablehouse in Manila, Philippines. The amount on this row is 3601.00 PHP. It belongs on the Diary · Fablehouse book and is not reused by another application.',
                'public_flag' => true,
                'happened_on' => '2026-12-23'
            ]
        );
        DocumentControlDiary::query()->updateOrCreate(
            ['owner_name' => 'Document Control diary 4 · Riku Tran Fablehouse · Fablehouse'],
            [
                'owner_name' => 'Document Control diary 4 · Riku Tran Fablehouse · Fablehouse',
                'location_name' => 'Riku Tran Fablehouse',
                'follow_up_on' => '2026-12-24',
                'entry_body' => 'Document Control diary 4 · Riku Tran Fablehouse · Fablehouse is a manufacturing row for Fablehouse in Manila, Philippines. The amount on this row is 3625.00 PHP. It belongs on the Diary · Fablehouse book and is not reused by another application.',
                'public_flag' => false,
                'happened_on' => '2026-12-24'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'document-control-open'],
            [
                'title' => 'How Fablehouse opens Document Control',
                'excerpt' => 'Manila is where Fablehouse put Document Control. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Fablehouse in Manila runs Document Control from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'document-control-monday'],
            [
                'title' => 'Document Control Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Document Control, then Money · Fablehouse, then Diary · Fablehouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
