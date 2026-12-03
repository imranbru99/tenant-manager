<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TenantManagerRecord;
use App\Models\TenantManagerParty;
use App\Models\TenantManagerCash;
use App\Models\TenantManagerCrew;
use App\Models\TenantManagerSupply;
use App\Models\TenantManagerDiary;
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
                'name' => 'Harbortable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25100000402',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@tenant-manager.test'],
            [
                'name' => 'Amara Mensah Harbortable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+251000004021',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@tenant-manager.test'],
            [
                'name' => 'Chika Nkrumah Harbortable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+251000004022',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Harbortable',
            'legal_name' => 'Harbortable Tenant Manager',
            'tagline' => 'Tenant Manager in Addis Ababa',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ethiopia',
            'city' => 'Addis Ababa',
            'currency' => 'ETB',
            'address' => '502 Bole Road, Addis Ababa, Ethiopia',
            'timezone' => 'Africa/Addis_Ababa',
            'locale' => 'en_ET',
            'company_phone' => '+25100000402',
            'company_email' => 'hello@tenant-manager.test',
            'whatsapp' => '25100000402',
            'service_area' => 'Addis Ababa, Ethiopia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'HARB-0402',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                TenantManagerRecord::query()->updateOrCreate(
            ['lease_code' => 'Tenant Manager record 1 · Amara Mensah Harbortable · Harbortable'],
            [
                'lease_code' => 'Tenant Manager record 1 · Amara Mensah Harbortable · Harbortable',
                'tenant_name' => 'Amara Mensah Harbortable',
                'due_day' => 44,
                'lease_note' => 'Tenant Manager record 1 · Amara Mensah Harbortable · Harbortable is a real estate row for Harbortable in Addis Ababa, Ethiopia. The amount on this row is 2878.00 ETB. It belongs on the Tenant Manager book and is not reused by another application.',
                'asking_price' => 2878.00,
                'agent_name' => 'Amara Mensah Harbortable'
            ]
        );
        TenantManagerRecord::query()->updateOrCreate(
            ['lease_code' => 'Tenant Manager record 2 · Chika Nkrumah Harbortable · Harbortable'],
            [
                'lease_code' => 'Tenant Manager record 2 · Chika Nkrumah Harbortable · Harbortable',
                'tenant_name' => 'Chika Nkrumah Harbortable',
                'due_day' => 49,
                'lease_note' => 'Tenant Manager record 2 · Chika Nkrumah Harbortable · Harbortable is a real estate row for Harbortable in Addis Ababa, Ethiopia. The amount on this row is 2902.00 ETB. It belongs on the Tenant Manager book and is not reused by another application.',
                'asking_price' => 2902.00,
                'agent_name' => 'Chika Nkrumah Harbortable'
            ]
        );
        TenantManagerRecord::query()->updateOrCreate(
            ['lease_code' => 'Tenant Manager record 3 · Kwame Mensah Harbortable · Harbortable'],
            [
                'lease_code' => 'Tenant Manager record 3 · Kwame Mensah Harbortable · Harbortable',
                'tenant_name' => 'Kwame Mensah Harbortable',
                'due_day' => 54,
                'lease_note' => 'Tenant Manager record 3 · Kwame Mensah Harbortable · Harbortable is a real estate row for Harbortable in Addis Ababa, Ethiopia. The amount on this row is 2926.00 ETB. It belongs on the Tenant Manager book and is not reused by another application.',
                'asking_price' => 2926.00,
                'agent_name' => 'Kwame Mensah Harbortable'
            ]
        );
        TenantManagerRecord::query()->updateOrCreate(
            ['lease_code' => 'Tenant Manager record 4 · Amina Nkrumah Harbortable · Harbortable'],
            [
                'lease_code' => 'Tenant Manager record 4 · Amina Nkrumah Harbortable · Harbortable',
                'tenant_name' => 'Amina Nkrumah Harbortable',
                'due_day' => 59,
                'lease_note' => 'Tenant Manager record 4 · Amina Nkrumah Harbortable · Harbortable is a real estate row for Harbortable in Addis Ababa, Ethiopia. The amount on this row is 2950.00 ETB. It belongs on the Tenant Manager book and is not reused by another application.',
                'asking_price' => 2950.00,
                'agent_name' => 'Amina Nkrumah Harbortable'
            ]
        );
        TenantManagerParty::query()->updateOrCreate(
            ['account_name' => 'Tenant Manager party 1 · Jelani Mensah Harbortable · Harbortable'],
            [
                'account_name' => 'Tenant Manager party 1 · Jelani Mensah Harbortable · Harbortable',
                'contact_name' => 'Jelani Mensah Harbortable',
                'since_on' => '2026-12-25',
                'opened_on' => '2026-12-25',
                'external_ref' => 'Addis Ababa External reference 1',
                'sequence_no' => 44
            ]
        );
        TenantManagerParty::query()->updateOrCreate(
            ['account_name' => 'Tenant Manager party 2 · Zuri Nkrumah Harbortable · Harbortable'],
            [
                'account_name' => 'Tenant Manager party 2 · Zuri Nkrumah Harbortable · Harbortable',
                'contact_name' => 'Zuri Nkrumah Harbortable',
                'since_on' => '2026-12-26',
                'opened_on' => '2026-12-26',
                'external_ref' => 'Addis Ababa External reference 2',
                'sequence_no' => 49
            ]
        );
        TenantManagerParty::query()->updateOrCreate(
            ['account_name' => 'Tenant Manager party 3 · Kofi Mensah Harbortable · Harbortable'],
            [
                'account_name' => 'Tenant Manager party 3 · Kofi Mensah Harbortable · Harbortable',
                'contact_name' => 'Kofi Mensah Harbortable',
                'since_on' => '2026-12-27',
                'opened_on' => '2026-12-27',
                'external_ref' => 'Addis Ababa External reference 3',
                'sequence_no' => 54
            ]
        );
        TenantManagerParty::query()->updateOrCreate(
            ['account_name' => 'Tenant Manager party 4 · Ayo Nkrumah Harbortable · Harbortable'],
            [
                'account_name' => 'Tenant Manager party 4 · Ayo Nkrumah Harbortable · Harbortable',
                'contact_name' => 'Ayo Nkrumah Harbortable',
                'since_on' => '2026-12-01',
                'opened_on' => '2026-12-01',
                'external_ref' => 'Addis Ababa External reference 4',
                'sequence_no' => 59
            ]
        );
        TenantManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Tenant Manager cash 1 · Imani Mensah Harbortable · Harbortable'],
            [
                'currency_code' => 'Tenant Manager cash 1 · Imani Mensah Harbortable · Harbortable',
                'late_fee' => 2900.00,
                'money_note' => 'Tenant Manager cash 1 · Imani Mensah Harbortable · Harbortable is a real estate row for Harbortable in Addis Ababa, Ethiopia. The amount on this row is 2900.00 ETB. It belongs on the Money · Harbortable book and is not reused by another application.',
                'due_on' => '2026-12-25',
                'chase_on' => '2026-12-25',
                'receipt_sent' => true
            ]
        );
        TenantManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Tenant Manager cash 2 · Thabo Nkrumah Harbortable · Harbortable'],
            [
                'currency_code' => 'Tenant Manager cash 2 · Thabo Nkrumah Harbortable · Harbortable',
                'late_fee' => 2924.00,
                'money_note' => 'Tenant Manager cash 2 · Thabo Nkrumah Harbortable · Harbortable is a real estate row for Harbortable in Addis Ababa, Ethiopia. The amount on this row is 2924.00 ETB. It belongs on the Money · Harbortable book and is not reused by another application.',
                'due_on' => '2026-12-26',
                'chase_on' => '2026-12-26',
                'receipt_sent' => false
            ]
        );
        TenantManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Tenant Manager cash 3 · Nia Mensah Harbortable · Harbortable'],
            [
                'currency_code' => 'Tenant Manager cash 3 · Nia Mensah Harbortable · Harbortable',
                'late_fee' => 2948.00,
                'money_note' => 'Tenant Manager cash 3 · Nia Mensah Harbortable · Harbortable is a real estate row for Harbortable in Addis Ababa, Ethiopia. The amount on this row is 2948.00 ETB. It belongs on the Money · Harbortable book and is not reused by another application.',
                'due_on' => '2026-12-27',
                'chase_on' => '2026-12-27',
                'receipt_sent' => true
            ]
        );
        TenantManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Tenant Manager cash 4 · Sefu Nkrumah Harbortable · Harbortable'],
            [
                'currency_code' => 'Tenant Manager cash 4 · Sefu Nkrumah Harbortable · Harbortable',
                'late_fee' => 2972.00,
                'money_note' => 'Tenant Manager cash 4 · Sefu Nkrumah Harbortable · Harbortable is a real estate row for Harbortable in Addis Ababa, Ethiopia. The amount on this row is 2972.00 ETB. It belongs on the Money · Harbortable book and is not reused by another application.',
                'due_on' => '2026-12-01',
                'chase_on' => '2026-12-01',
                'receipt_sent' => false
            ]
        );
        TenantManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Tenant Manager crew 1 · Amara Mensah Harbortable · Harbortable'],
            [
                'phone_no' => 'Tenant Manager crew 1 · Amara Mensah Harbortable · Harbortable',
                'hired_on' => '2026-12-25',
                'active_crew' => true,
                'review_on' => '2026-12-25',
                'badge_code' => 'Addis Ababa Badge 1',
                'language_name' => 'Amara Mensah Harbortable'
            ]
        );
        TenantManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Tenant Manager crew 2 · Chika Nkrumah Harbortable · Harbortable'],
            [
                'phone_no' => 'Tenant Manager crew 2 · Chika Nkrumah Harbortable · Harbortable',
                'hired_on' => '2026-12-26',
                'active_crew' => false,
                'review_on' => '2026-12-26',
                'badge_code' => 'Addis Ababa Badge 2',
                'language_name' => 'Chika Nkrumah Harbortable'
            ]
        );
        TenantManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Tenant Manager crew 3 · Kwame Mensah Harbortable · Harbortable'],
            [
                'phone_no' => 'Tenant Manager crew 3 · Kwame Mensah Harbortable · Harbortable',
                'hired_on' => '2026-12-27',
                'active_crew' => true,
                'review_on' => '2026-12-27',
                'badge_code' => 'Addis Ababa Badge 3',
                'language_name' => 'Kwame Mensah Harbortable'
            ]
        );
        TenantManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Tenant Manager crew 4 · Amina Nkrumah Harbortable · Harbortable'],
            [
                'phone_no' => 'Tenant Manager crew 4 · Amina Nkrumah Harbortable · Harbortable',
                'hired_on' => '2026-12-01',
                'active_crew' => false,
                'review_on' => '2026-12-01',
                'badge_code' => 'Addis Ababa Badge 4',
                'language_name' => 'Amina Nkrumah Harbortable'
            ]
        );
        TenantManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Tenant Manager supply 1 · Jelani Mensah Harbortable · Harbortable'],
            [
                'warehouse_name' => 'Tenant Manager supply 1 · Jelani Mensah Harbortable · Harbortable',
                'tax_number' => 'Addis Ababa Tax number 1',
                'last_cost' => 2922.00,
                'next_delivery' => '2026-12-25',
                'preferred' => true,
                'quality_ok' => true
            ]
        );
        TenantManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Tenant Manager supply 2 · Zuri Nkrumah Harbortable · Harbortable'],
            [
                'warehouse_name' => 'Tenant Manager supply 2 · Zuri Nkrumah Harbortable · Harbortable',
                'tax_number' => 'Addis Ababa Tax number 2',
                'last_cost' => 2946.00,
                'next_delivery' => '2026-12-26',
                'preferred' => false,
                'quality_ok' => false
            ]
        );
        TenantManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Tenant Manager supply 3 · Kofi Mensah Harbortable · Harbortable'],
            [
                'warehouse_name' => 'Tenant Manager supply 3 · Kofi Mensah Harbortable · Harbortable',
                'tax_number' => 'Addis Ababa Tax number 3',
                'last_cost' => 2970.00,
                'next_delivery' => '2026-12-27',
                'preferred' => true,
                'quality_ok' => true
            ]
        );
        TenantManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Tenant Manager supply 4 · Ayo Nkrumah Harbortable · Harbortable'],
            [
                'warehouse_name' => 'Tenant Manager supply 4 · Ayo Nkrumah Harbortable · Harbortable',
                'tax_number' => 'Addis Ababa Tax number 4',
                'last_cost' => 2994.00,
                'next_delivery' => '2026-12-01',
                'preferred' => false,
                'quality_ok' => false
            ]
        );
        TenantManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Tenant Manager diary 1 · Imani Mensah Harbortable · Harbortable'],
            [
                'location_name' => 'Tenant Manager diary 1 · Imani Mensah Harbortable · Harbortable',
                'entry_body' => 'Tenant Manager diary 1 · Imani Mensah Harbortable · Harbortable is a real estate row for Harbortable in Addis Ababa, Ethiopia. The amount on this row is 2933.00 ETB. It belongs on the Diary · Harbortable book and is not reused by another application.',
                'witness_name' => 'Imani Mensah Harbortable',
                'cost_impact' => 2933.00,
                'public_flag' => true,
                'diary_note' => 'Tenant Manager diary 1 · Imani Mensah Harbortable · Harbortable is a real estate row for Harbortable in Addis Ababa, Ethiopia. The amount on this row is 2933.00 ETB. It belongs on the Diary · Harbortable book and is not reused by another application.'
            ]
        );
        TenantManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Tenant Manager diary 2 · Thabo Nkrumah Harbortable · Harbortable'],
            [
                'location_name' => 'Tenant Manager diary 2 · Thabo Nkrumah Harbortable · Harbortable',
                'entry_body' => 'Tenant Manager diary 2 · Thabo Nkrumah Harbortable · Harbortable is a real estate row for Harbortable in Addis Ababa, Ethiopia. The amount on this row is 2957.00 ETB. It belongs on the Diary · Harbortable book and is not reused by another application.',
                'witness_name' => 'Thabo Nkrumah Harbortable',
                'cost_impact' => 2957.00,
                'public_flag' => false,
                'diary_note' => 'Tenant Manager diary 2 · Thabo Nkrumah Harbortable · Harbortable is a real estate row for Harbortable in Addis Ababa, Ethiopia. The amount on this row is 2957.00 ETB. It belongs on the Diary · Harbortable book and is not reused by another application.'
            ]
        );
        TenantManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Tenant Manager diary 3 · Nia Mensah Harbortable · Harbortable'],
            [
                'location_name' => 'Tenant Manager diary 3 · Nia Mensah Harbortable · Harbortable',
                'entry_body' => 'Tenant Manager diary 3 · Nia Mensah Harbortable · Harbortable is a real estate row for Harbortable in Addis Ababa, Ethiopia. The amount on this row is 2981.00 ETB. It belongs on the Diary · Harbortable book and is not reused by another application.',
                'witness_name' => 'Nia Mensah Harbortable',
                'cost_impact' => 2981.00,
                'public_flag' => true,
                'diary_note' => 'Tenant Manager diary 3 · Nia Mensah Harbortable · Harbortable is a real estate row for Harbortable in Addis Ababa, Ethiopia. The amount on this row is 2981.00 ETB. It belongs on the Diary · Harbortable book and is not reused by another application.'
            ]
        );
        TenantManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Tenant Manager diary 4 · Sefu Nkrumah Harbortable · Harbortable'],
            [
                'location_name' => 'Tenant Manager diary 4 · Sefu Nkrumah Harbortable · Harbortable',
                'entry_body' => 'Tenant Manager diary 4 · Sefu Nkrumah Harbortable · Harbortable is a real estate row for Harbortable in Addis Ababa, Ethiopia. The amount on this row is 3005.00 ETB. It belongs on the Diary · Harbortable book and is not reused by another application.',
                'witness_name' => 'Sefu Nkrumah Harbortable',
                'cost_impact' => 3005.00,
                'public_flag' => false,
                'diary_note' => 'Tenant Manager diary 4 · Sefu Nkrumah Harbortable · Harbortable is a real estate row for Harbortable in Addis Ababa, Ethiopia. The amount on this row is 3005.00 ETB. It belongs on the Diary · Harbortable book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'tenant-manager-open'],
            [
                'title' => 'How Harbortable opens Tenant Manager',
                'excerpt' => 'In Addis Ababa, Harbortable runs Tenant Manager as the daily book of the portfolio, from the first quote to the paid invoice.',
                'body' => 'Harbortable in Addis Ababa runs Tenant Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'tenant-manager-monday'],
            [
                'title' => 'Tenant Manager Monday checklist',
                'category' => 'real estate',
                'body' => 'Open Tenant Manager, then Money · Harbortable, then Diary · Harbortable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
