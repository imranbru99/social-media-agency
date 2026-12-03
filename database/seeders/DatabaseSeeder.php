<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SocialMediaAgencyRecord;
use App\Models\SocialMediaAgencyParty;
use App\Models\SocialMediaAgencyCash;
use App\Models\SocialMediaAgencyCrew;
use App\Models\SocialMediaAgencySupply;
use App\Models\SocialMediaAgencyDiary;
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
                'name' => 'Lumenfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5700000654',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@social-media-agency.test'],
            [
                'name' => 'Mateo Santos Lumenfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+57000006541',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@social-media-agency.test'],
            [
                'name' => 'Sofia Oliveira Lumenfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+57000006542',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lumenfield',
            'legal_name' => 'Lumenfield Social Media Agency',
            'tagline' => 'Social Media Agency in Medellin',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Colombia',
            'city' => 'Medellin',
            'currency' => 'COP',
            'address' => '754 Carrera 70, Medellin, Colombia',
            'timezone' => 'America/Bogota',
            'locale' => 'es_CO',
            'company_phone' => '+5700000654',
            'company_email' => 'hello@social-media-agency.test',
            'whatsapp' => '5700000654',
            'service_area' => 'Medellin, Colombia',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'LUME-0654',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SocialMediaAgencyRecord::query()->updateOrCreate(
            ['matter_code' => 'Social Media Agency record 1 · Mateo Santos Lumenfield · Lumenfield'],
            [
                'matter_code' => 'Social Media Agency record 1 · Mateo Santos Lumenfield · Lumenfield',
                'opened_on' => '2026-12-07',
                'hours_logged' => 2866.00,
                'billable' => true,
                'channel_name' => 'Mateo Santos Lumenfield',
                'external_ref' => 'Medellin External reference 1'
            ]
        );
        SocialMediaAgencyRecord::query()->updateOrCreate(
            ['matter_code' => 'Social Media Agency record 2 · Sofia Oliveira Lumenfield · Lumenfield'],
            [
                'matter_code' => 'Social Media Agency record 2 · Sofia Oliveira Lumenfield · Lumenfield',
                'opened_on' => '2026-12-08',
                'hours_logged' => 2890.00,
                'billable' => false,
                'channel_name' => 'Sofia Oliveira Lumenfield',
                'external_ref' => 'Medellin External reference 2'
            ]
        );
        SocialMediaAgencyRecord::query()->updateOrCreate(
            ['matter_code' => 'Social Media Agency record 3 · Camila Santos Lumenfield · Lumenfield'],
            [
                'matter_code' => 'Social Media Agency record 3 · Camila Santos Lumenfield · Lumenfield',
                'opened_on' => '2026-12-09',
                'hours_logged' => 2914.00,
                'billable' => true,
                'channel_name' => 'Camila Santos Lumenfield',
                'external_ref' => 'Medellin External reference 3'
            ]
        );
        SocialMediaAgencyRecord::query()->updateOrCreate(
            ['matter_code' => 'Social Media Agency record 4 · Andre Oliveira Lumenfield · Lumenfield'],
            [
                'matter_code' => 'Social Media Agency record 4 · Andre Oliveira Lumenfield · Lumenfield',
                'opened_on' => '2026-12-10',
                'hours_logged' => 2938.00,
                'billable' => false,
                'channel_name' => 'Andre Oliveira Lumenfield',
                'external_ref' => 'Medellin External reference 4'
            ]
        );
        SocialMediaAgencyParty::query()->updateOrCreate(
            ['account_name' => 'Social Media Agency party 1 · Lucia Santos Lumenfield · Lumenfield'],
            [
                'account_name' => 'Social Media Agency party 1 · Lucia Santos Lumenfield · Lumenfield',
                'contact_name' => 'Lucia Santos Lumenfield',
                'owner_name' => 'Lucia Santos Lumenfield',
                'due_on' => '2026-12-07',
                'channel_name' => 'Lucia Santos Lumenfield',
                'balance_due' => 2877.00
            ]
        );
        SocialMediaAgencyParty::query()->updateOrCreate(
            ['account_name' => 'Social Media Agency party 2 · Diego Oliveira Lumenfield · Lumenfield'],
            [
                'account_name' => 'Social Media Agency party 2 · Diego Oliveira Lumenfield · Lumenfield',
                'contact_name' => 'Diego Oliveira Lumenfield',
                'owner_name' => 'Diego Oliveira Lumenfield',
                'due_on' => '2026-12-08',
                'channel_name' => 'Diego Oliveira Lumenfield',
                'balance_due' => 2901.00
            ]
        );
        SocialMediaAgencyParty::query()->updateOrCreate(
            ['account_name' => 'Social Media Agency party 3 · Valentina Santos Lumenfield · Lumenfield'],
            [
                'account_name' => 'Social Media Agency party 3 · Valentina Santos Lumenfield · Lumenfield',
                'contact_name' => 'Valentina Santos Lumenfield',
                'owner_name' => 'Valentina Santos Lumenfield',
                'due_on' => '2026-12-09',
                'channel_name' => 'Valentina Santos Lumenfield',
                'balance_due' => 2925.00
            ]
        );
        SocialMediaAgencyParty::query()->updateOrCreate(
            ['account_name' => 'Social Media Agency party 4 · Noah Oliveira Lumenfield · Lumenfield'],
            [
                'account_name' => 'Social Media Agency party 4 · Noah Oliveira Lumenfield · Lumenfield',
                'contact_name' => 'Noah Oliveira Lumenfield',
                'owner_name' => 'Noah Oliveira Lumenfield',
                'due_on' => '2026-12-10',
                'channel_name' => 'Noah Oliveira Lumenfield',
                'balance_due' => 2949.00
            ]
        );
        SocialMediaAgencyCash::query()->updateOrCreate(
            ['payer_name' => 'Social Media Agency cash 1 · Isabella Santos Lumenfield · Lumenfield'],
            [
                'payer_name' => 'Social Media Agency cash 1 · Isabella Santos Lumenfield · Lumenfield',
                'issued_on' => '2026-12-07',
                'net_amount' => 2888.00,
                'reference_code' => 'Medellin Reference 1',
                'chase_on' => '2026-12-07',
                'late_fee' => 2888.00
            ]
        );
        SocialMediaAgencyCash::query()->updateOrCreate(
            ['payer_name' => 'Social Media Agency cash 2 · Leo Oliveira Lumenfield · Lumenfield'],
            [
                'payer_name' => 'Social Media Agency cash 2 · Leo Oliveira Lumenfield · Lumenfield',
                'issued_on' => '2026-12-08',
                'net_amount' => 2912.00,
                'reference_code' => 'Medellin Reference 2',
                'chase_on' => '2026-12-08',
                'late_fee' => 2912.00
            ]
        );
        SocialMediaAgencyCash::query()->updateOrCreate(
            ['payer_name' => 'Social Media Agency cash 3 · Maya Santos Lumenfield · Lumenfield'],
            [
                'payer_name' => 'Social Media Agency cash 3 · Maya Santos Lumenfield · Lumenfield',
                'issued_on' => '2026-12-09',
                'net_amount' => 2936.00,
                'reference_code' => 'Medellin Reference 3',
                'chase_on' => '2026-12-09',
                'late_fee' => 2936.00
            ]
        );
        SocialMediaAgencyCash::query()->updateOrCreate(
            ['payer_name' => 'Social Media Agency cash 4 · Owen Oliveira Lumenfield · Lumenfield'],
            [
                'payer_name' => 'Social Media Agency cash 4 · Owen Oliveira Lumenfield · Lumenfield',
                'issued_on' => '2026-12-10',
                'net_amount' => 2960.00,
                'reference_code' => 'Medellin Reference 4',
                'chase_on' => '2026-12-10',
                'late_fee' => 2960.00
            ]
        );
        SocialMediaAgencyCrew::query()->updateOrCreate(
            ['role_title' => 'Social Media Agency crew 1 · Mateo Santos Lumenfield · Lumenfield'],
            [
                'role_title' => 'Social Media Agency crew 1 · Mateo Santos Lumenfield · Lumenfield',
                'shift_name' => 'open',
                'hired_on' => '2026-12-07',
                'skill_name' => 'Mateo Santos Lumenfield',
                'crew_note' => 'Social Media Agency crew 1 · Mateo Santos Lumenfield · Lumenfield is a professional services row for Lumenfield in Medellin, Colombia. The amount on this row is 2899.00 COP. It belongs on the Crew · Medellin book and is not reused by another application.',
                'language_name' => 'Mateo Santos Lumenfield'
            ]
        );
        SocialMediaAgencyCrew::query()->updateOrCreate(
            ['role_title' => 'Social Media Agency crew 2 · Sofia Oliveira Lumenfield · Lumenfield'],
            [
                'role_title' => 'Social Media Agency crew 2 · Sofia Oliveira Lumenfield · Lumenfield',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-08',
                'skill_name' => 'Sofia Oliveira Lumenfield',
                'crew_note' => 'Social Media Agency crew 2 · Sofia Oliveira Lumenfield · Lumenfield is a professional services row for Lumenfield in Medellin, Colombia. The amount on this row is 2923.00 COP. It belongs on the Crew · Medellin book and is not reused by another application.',
                'language_name' => 'Sofia Oliveira Lumenfield'
            ]
        );
        SocialMediaAgencyCrew::query()->updateOrCreate(
            ['role_title' => 'Social Media Agency crew 3 · Camila Santos Lumenfield · Lumenfield'],
            [
                'role_title' => 'Social Media Agency crew 3 · Camila Santos Lumenfield · Lumenfield',
                'shift_name' => 'close',
                'hired_on' => '2026-12-09',
                'skill_name' => 'Camila Santos Lumenfield',
                'crew_note' => 'Social Media Agency crew 3 · Camila Santos Lumenfield · Lumenfield is a professional services row for Lumenfield in Medellin, Colombia. The amount on this row is 2947.00 COP. It belongs on the Crew · Medellin book and is not reused by another application.',
                'language_name' => 'Camila Santos Lumenfield'
            ]
        );
        SocialMediaAgencyCrew::query()->updateOrCreate(
            ['role_title' => 'Social Media Agency crew 4 · Andre Oliveira Lumenfield · Lumenfield'],
            [
                'role_title' => 'Social Media Agency crew 4 · Andre Oliveira Lumenfield · Lumenfield',
                'shift_name' => 'night',
                'hired_on' => '2026-12-10',
                'skill_name' => 'Andre Oliveira Lumenfield',
                'crew_note' => 'Social Media Agency crew 4 · Andre Oliveira Lumenfield · Lumenfield is a professional services row for Lumenfield in Medellin, Colombia. The amount on this row is 2971.00 COP. It belongs on the Crew · Medellin book and is not reused by another application.',
                'language_name' => 'Andre Oliveira Lumenfield'
            ]
        );
        SocialMediaAgencySupply::query()->updateOrCreate(
            ['item_name' => 'Social Media Agency supply 1 · Lucia Santos Lumenfield · Lumenfield'],
            [
                'item_name' => 'Social Media Agency supply 1 · Lucia Santos Lumenfield · Lumenfield',
                'sku_code' => 'Medellin Supplier SKU 1',
                'preferred' => true,
                'min_order' => 26,
                'contract_until' => '2026-12-07',
                'currency_code' => 'Medellin Currency 1'
            ]
        );
        SocialMediaAgencySupply::query()->updateOrCreate(
            ['item_name' => 'Social Media Agency supply 2 · Diego Oliveira Lumenfield · Lumenfield'],
            [
                'item_name' => 'Social Media Agency supply 2 · Diego Oliveira Lumenfield · Lumenfield',
                'sku_code' => 'Medellin Supplier SKU 2',
                'preferred' => false,
                'min_order' => 31,
                'contract_until' => '2026-12-08',
                'currency_code' => 'Medellin Currency 2'
            ]
        );
        SocialMediaAgencySupply::query()->updateOrCreate(
            ['item_name' => 'Social Media Agency supply 3 · Valentina Santos Lumenfield · Lumenfield'],
            [
                'item_name' => 'Social Media Agency supply 3 · Valentina Santos Lumenfield · Lumenfield',
                'sku_code' => 'Medellin Supplier SKU 3',
                'preferred' => true,
                'min_order' => 36,
                'contract_until' => '2026-12-09',
                'currency_code' => 'Medellin Currency 3'
            ]
        );
        SocialMediaAgencySupply::query()->updateOrCreate(
            ['item_name' => 'Social Media Agency supply 4 · Noah Oliveira Lumenfield · Lumenfield'],
            [
                'item_name' => 'Social Media Agency supply 4 · Noah Oliveira Lumenfield · Lumenfield',
                'sku_code' => 'Medellin Supplier SKU 4',
                'preferred' => false,
                'min_order' => 41,
                'contract_until' => '2026-12-10',
                'currency_code' => 'Medellin Currency 4'
            ]
        );
        SocialMediaAgencyDiary::query()->updateOrCreate(
            ['owner_name' => 'Social Media Agency diary 1 · Isabella Santos Lumenfield · Lumenfield'],
            [
                'owner_name' => 'Social Media Agency diary 1 · Isabella Santos Lumenfield · Lumenfield',
                'location_name' => 'Isabella Santos Lumenfield',
                'follow_up_on' => '2026-12-07',
                'attachment_ref' => 'Medellin File reference 1',
                'minutes_spent' => 26,
                'happened_on' => '2026-12-07'
            ]
        );
        SocialMediaAgencyDiary::query()->updateOrCreate(
            ['owner_name' => 'Social Media Agency diary 2 · Leo Oliveira Lumenfield · Lumenfield'],
            [
                'owner_name' => 'Social Media Agency diary 2 · Leo Oliveira Lumenfield · Lumenfield',
                'location_name' => 'Leo Oliveira Lumenfield',
                'follow_up_on' => '2026-12-08',
                'attachment_ref' => 'Medellin File reference 2',
                'minutes_spent' => 31,
                'happened_on' => '2026-12-08'
            ]
        );
        SocialMediaAgencyDiary::query()->updateOrCreate(
            ['owner_name' => 'Social Media Agency diary 3 · Maya Santos Lumenfield · Lumenfield'],
            [
                'owner_name' => 'Social Media Agency diary 3 · Maya Santos Lumenfield · Lumenfield',
                'location_name' => 'Maya Santos Lumenfield',
                'follow_up_on' => '2026-12-09',
                'attachment_ref' => 'Medellin File reference 3',
                'minutes_spent' => 36,
                'happened_on' => '2026-12-09'
            ]
        );
        SocialMediaAgencyDiary::query()->updateOrCreate(
            ['owner_name' => 'Social Media Agency diary 4 · Owen Oliveira Lumenfield · Lumenfield'],
            [
                'owner_name' => 'Social Media Agency diary 4 · Owen Oliveira Lumenfield · Lumenfield',
                'location_name' => 'Owen Oliveira Lumenfield',
                'follow_up_on' => '2026-12-10',
                'attachment_ref' => 'Medellin File reference 4',
                'minutes_spent' => 41,
                'happened_on' => '2026-12-10'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'social-media-agency-open'],
            [
                'title' => 'How Lumenfield opens Social Media Agency',
                'excerpt' => 'Medellin is where Lumenfield put Social Media Agency. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Lumenfield in Medellin runs Social Media Agency from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'social-media-agency-monday'],
            [
                'title' => 'Social Media Agency Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Social Media Agency, then Money · Lumenfield, then Diary · Lumenfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
