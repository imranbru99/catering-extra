<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CateringExtraRecord;
use App\Models\CateringExtraParty;
use App\Models\CateringExtraCash;
use App\Models\CateringExtraCrew;
use App\Models\CateringExtraSupply;
use App\Models\CateringExtraDiary;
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
                'name' => 'Grovehall Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5500000883',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@catering-extra.test'],
            [
                'name' => 'Mateo Ibarra Grovehall',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+55000008831',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@catering-extra.test'],
            [
                'name' => 'Sofia Fernandes Grovehall',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+55000008832',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Grovehall',
            'legal_name' => 'Grovehall Catering Extra',
            'tagline' => 'Catering Extra in Sao Paulo',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Brazil',
            'city' => 'Sao Paulo',
            'currency' => 'BRL',
            'address' => '983 Avenida Paulista, Sao Paulo, Brazil',
            'timezone' => 'America/Sao_Paulo',
            'locale' => 'pt_BR',
            'company_phone' => '+5500000883',
            'company_email' => 'hello@catering-extra.test',
            'whatsapp' => '5500000883',
            'service_area' => 'Sao Paulo, Brazil',
            'tax_name' => 'ICMS',
            'tax_rate' => '18',
            'invoice_prefix' => 'GROV-0883',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                CateringExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Catering Extra record 1 · Mateo Ibarra Grovehall · Grovehall'],
            [
                'job_title' => 'Catering Extra record 1 · Mateo Ibarra Grovehall · Grovehall',
                'booked_for' => '2026-12-20 08:15:00',
                'charge_amt' => 2417.00,
                'reference_code' => 'Sao Paulo Reference 1',
                'owner_name' => 'Mateo Ibarra Grovehall',
                'channel_name' => 'Mateo Ibarra Grovehall'
            ]
        );
        CateringExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Catering Extra record 2 · Sofia Fernandes Grovehall · Grovehall'],
            [
                'job_title' => 'Catering Extra record 2 · Sofia Fernandes Grovehall · Grovehall',
                'booked_for' => '2026-12-21 09:15:00',
                'charge_amt' => 2441.00,
                'reference_code' => 'Sao Paulo Reference 2',
                'owner_name' => 'Sofia Fernandes Grovehall',
                'channel_name' => 'Sofia Fernandes Grovehall'
            ]
        );
        CateringExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Catering Extra record 3 · Camila Ibarra Grovehall · Grovehall'],
            [
                'job_title' => 'Catering Extra record 3 · Camila Ibarra Grovehall · Grovehall',
                'booked_for' => '2026-12-22 10:15:00',
                'charge_amt' => 2465.00,
                'reference_code' => 'Sao Paulo Reference 3',
                'owner_name' => 'Camila Ibarra Grovehall',
                'channel_name' => 'Camila Ibarra Grovehall'
            ]
        );
        CateringExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Catering Extra record 4 · Andre Fernandes Grovehall · Grovehall'],
            [
                'job_title' => 'Catering Extra record 4 · Andre Fernandes Grovehall · Grovehall',
                'booked_for' => '2026-12-23 11:15:00',
                'charge_amt' => 2489.00,
                'reference_code' => 'Sao Paulo Reference 4',
                'owner_name' => 'Andre Fernandes Grovehall',
                'channel_name' => 'Andre Fernandes Grovehall'
            ]
        );
        CateringExtraParty::query()->updateOrCreate(
            ['account_name' => 'Catering Extra party 1 · Lucia Ibarra Grovehall · Grovehall'],
            [
                'account_name' => 'Catering Extra party 1 · Lucia Ibarra Grovehall · Grovehall',
                'phone_no' => 'Sao Paulo Phone 1',
                'city_name' => 'Lucia Ibarra Grovehall',
                'open_balance' => 2428.00,
                'quantity_count' => 75,
                'money_amount' => 2428.00
            ]
        );
        CateringExtraParty::query()->updateOrCreate(
            ['account_name' => 'Catering Extra party 2 · Diego Fernandes Grovehall · Grovehall'],
            [
                'account_name' => 'Catering Extra party 2 · Diego Fernandes Grovehall · Grovehall',
                'phone_no' => 'Sao Paulo Phone 2',
                'city_name' => 'Diego Fernandes Grovehall',
                'open_balance' => 2452.00,
                'quantity_count' => 80,
                'money_amount' => 2452.00
            ]
        );
        CateringExtraParty::query()->updateOrCreate(
            ['account_name' => 'Catering Extra party 3 · Valentina Ibarra Grovehall · Grovehall'],
            [
                'account_name' => 'Catering Extra party 3 · Valentina Ibarra Grovehall · Grovehall',
                'phone_no' => 'Sao Paulo Phone 3',
                'city_name' => 'Valentina Ibarra Grovehall',
                'open_balance' => 2476.00,
                'quantity_count' => 85,
                'money_amount' => 2476.00
            ]
        );
        CateringExtraParty::query()->updateOrCreate(
            ['account_name' => 'Catering Extra party 4 · Noah Fernandes Grovehall · Grovehall'],
            [
                'account_name' => 'Catering Extra party 4 · Noah Fernandes Grovehall · Grovehall',
                'phone_no' => 'Sao Paulo Phone 4',
                'city_name' => 'Noah Fernandes Grovehall',
                'open_balance' => 2500.00,
                'quantity_count' => 90,
                'money_amount' => 2500.00
            ]
        );
        CateringExtraCash::query()->updateOrCreate(
            ['currency_code' => 'Catering Extra cash 1 · Isabella Ibarra Grovehall · Grovehall'],
            [
                'currency_code' => 'Catering Extra cash 1 · Isabella Ibarra Grovehall · Grovehall',
                'late_fee' => 2439.00,
                'approved_flag' => true,
                'net_amount' => 2439.00,
                'tax_amount' => 2439.00,
                'money_state' => 'draft'
            ]
        );
        CateringExtraCash::query()->updateOrCreate(
            ['currency_code' => 'Catering Extra cash 2 · Leo Fernandes Grovehall · Grovehall'],
            [
                'currency_code' => 'Catering Extra cash 2 · Leo Fernandes Grovehall · Grovehall',
                'late_fee' => 2463.00,
                'approved_flag' => false,
                'net_amount' => 2463.00,
                'tax_amount' => 2463.00,
                'money_state' => 'sent'
            ]
        );
        CateringExtraCash::query()->updateOrCreate(
            ['currency_code' => 'Catering Extra cash 3 · Maya Ibarra Grovehall · Grovehall'],
            [
                'currency_code' => 'Catering Extra cash 3 · Maya Ibarra Grovehall · Grovehall',
                'late_fee' => 2487.00,
                'approved_flag' => true,
                'net_amount' => 2487.00,
                'tax_amount' => 2487.00,
                'money_state' => 'partial'
            ]
        );
        CateringExtraCash::query()->updateOrCreate(
            ['currency_code' => 'Catering Extra cash 4 · Owen Fernandes Grovehall · Grovehall'],
            [
                'currency_code' => 'Catering Extra cash 4 · Owen Fernandes Grovehall · Grovehall',
                'late_fee' => 2511.00,
                'approved_flag' => false,
                'net_amount' => 2511.00,
                'tax_amount' => 2511.00,
                'money_state' => 'paid'
            ]
        );
        CateringExtraCrew::query()->updateOrCreate(
            ['phone_no' => 'Catering Extra crew 1 · Mateo Ibarra Grovehall · Grovehall'],
            [
                'phone_no' => 'Catering Extra crew 1 · Mateo Ibarra Grovehall · Grovehall',
                'hours_week' => 75,
                'station_name' => 'Mateo Ibarra Grovehall',
                'overtime_ok' => true,
                'crew_note' => 'Catering Extra crew 1 · Mateo Ibarra Grovehall · Grovehall is a local business row for Grovehall in Sao Paulo, Brazil. The amount on this row is 2450.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.',
                'language_name' => 'Mateo Ibarra Grovehall'
            ]
        );
        CateringExtraCrew::query()->updateOrCreate(
            ['phone_no' => 'Catering Extra crew 2 · Sofia Fernandes Grovehall · Grovehall'],
            [
                'phone_no' => 'Catering Extra crew 2 · Sofia Fernandes Grovehall · Grovehall',
                'hours_week' => 80,
                'station_name' => 'Sofia Fernandes Grovehall',
                'overtime_ok' => false,
                'crew_note' => 'Catering Extra crew 2 · Sofia Fernandes Grovehall · Grovehall is a local business row for Grovehall in Sao Paulo, Brazil. The amount on this row is 2474.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.',
                'language_name' => 'Sofia Fernandes Grovehall'
            ]
        );
        CateringExtraCrew::query()->updateOrCreate(
            ['phone_no' => 'Catering Extra crew 3 · Camila Ibarra Grovehall · Grovehall'],
            [
                'phone_no' => 'Catering Extra crew 3 · Camila Ibarra Grovehall · Grovehall',
                'hours_week' => 85,
                'station_name' => 'Camila Ibarra Grovehall',
                'overtime_ok' => true,
                'crew_note' => 'Catering Extra crew 3 · Camila Ibarra Grovehall · Grovehall is a local business row for Grovehall in Sao Paulo, Brazil. The amount on this row is 2498.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.',
                'language_name' => 'Camila Ibarra Grovehall'
            ]
        );
        CateringExtraCrew::query()->updateOrCreate(
            ['phone_no' => 'Catering Extra crew 4 · Andre Fernandes Grovehall · Grovehall'],
            [
                'phone_no' => 'Catering Extra crew 4 · Andre Fernandes Grovehall · Grovehall',
                'hours_week' => 90,
                'station_name' => 'Andre Fernandes Grovehall',
                'overtime_ok' => false,
                'crew_note' => 'Catering Extra crew 4 · Andre Fernandes Grovehall · Grovehall is a local business row for Grovehall in Sao Paulo, Brazil. The amount on this row is 2522.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.',
                'language_name' => 'Andre Fernandes Grovehall'
            ]
        );
        CateringExtraSupply::query()->updateOrCreate(
            ['contact_name' => 'Catering Extra supply 1 · Lucia Ibarra Grovehall · Grovehall'],
            [
                'contact_name' => 'Catering Extra supply 1 · Lucia Ibarra Grovehall · Grovehall',
                'contract_until' => '2026-12-20',
                'quality_ok' => true,
                'warehouse_name' => 'Lucia Ibarra Grovehall',
                'supply_note' => 'Catering Extra supply 1 · Lucia Ibarra Grovehall · Grovehall is a local business row for Grovehall in Sao Paulo, Brazil. The amount on this row is 2461.00 BRL. It belongs on the Suppliers · Catering Extra book and is not reused by another application.',
                'last_cost' => 2461.00
            ]
        );
        CateringExtraSupply::query()->updateOrCreate(
            ['contact_name' => 'Catering Extra supply 2 · Diego Fernandes Grovehall · Grovehall'],
            [
                'contact_name' => 'Catering Extra supply 2 · Diego Fernandes Grovehall · Grovehall',
                'contract_until' => '2026-12-21',
                'quality_ok' => false,
                'warehouse_name' => 'Diego Fernandes Grovehall',
                'supply_note' => 'Catering Extra supply 2 · Diego Fernandes Grovehall · Grovehall is a local business row for Grovehall in Sao Paulo, Brazil. The amount on this row is 2485.00 BRL. It belongs on the Suppliers · Catering Extra book and is not reused by another application.',
                'last_cost' => 2485.00
            ]
        );
        CateringExtraSupply::query()->updateOrCreate(
            ['contact_name' => 'Catering Extra supply 3 · Valentina Ibarra Grovehall · Grovehall'],
            [
                'contact_name' => 'Catering Extra supply 3 · Valentina Ibarra Grovehall · Grovehall',
                'contract_until' => '2026-12-22',
                'quality_ok' => true,
                'warehouse_name' => 'Valentina Ibarra Grovehall',
                'supply_note' => 'Catering Extra supply 3 · Valentina Ibarra Grovehall · Grovehall is a local business row for Grovehall in Sao Paulo, Brazil. The amount on this row is 2509.00 BRL. It belongs on the Suppliers · Catering Extra book and is not reused by another application.',
                'last_cost' => 2509.00
            ]
        );
        CateringExtraSupply::query()->updateOrCreate(
            ['contact_name' => 'Catering Extra supply 4 · Noah Fernandes Grovehall · Grovehall'],
            [
                'contact_name' => 'Catering Extra supply 4 · Noah Fernandes Grovehall · Grovehall',
                'contract_until' => '2026-12-23',
                'quality_ok' => false,
                'warehouse_name' => 'Noah Fernandes Grovehall',
                'supply_note' => 'Catering Extra supply 4 · Noah Fernandes Grovehall · Grovehall is a local business row for Grovehall in Sao Paulo, Brazil. The amount on this row is 2533.00 BRL. It belongs on the Suppliers · Catering Extra book and is not reused by another application.',
                'last_cost' => 2533.00
            ]
        );
        CateringExtraDiary::query()->updateOrCreate(
            ['witness_name' => 'Catering Extra diary 1 · Isabella Ibarra Grovehall · Grovehall'],
            [
                'witness_name' => 'Catering Extra diary 1 · Isabella Ibarra Grovehall · Grovehall',
                'attachment_ref' => 'Sao Paulo File reference 1',
                'cost_impact' => 2472.00,
                'public_flag' => true,
                'follow_up_on' => '2026-12-20',
                'closed_flag' => true
            ]
        );
        CateringExtraDiary::query()->updateOrCreate(
            ['witness_name' => 'Catering Extra diary 2 · Leo Fernandes Grovehall · Grovehall'],
            [
                'witness_name' => 'Catering Extra diary 2 · Leo Fernandes Grovehall · Grovehall',
                'attachment_ref' => 'Sao Paulo File reference 2',
                'cost_impact' => 2496.00,
                'public_flag' => false,
                'follow_up_on' => '2026-12-21',
                'closed_flag' => false
            ]
        );
        CateringExtraDiary::query()->updateOrCreate(
            ['witness_name' => 'Catering Extra diary 3 · Maya Ibarra Grovehall · Grovehall'],
            [
                'witness_name' => 'Catering Extra diary 3 · Maya Ibarra Grovehall · Grovehall',
                'attachment_ref' => 'Sao Paulo File reference 3',
                'cost_impact' => 2520.00,
                'public_flag' => true,
                'follow_up_on' => '2026-12-22',
                'closed_flag' => true
            ]
        );
        CateringExtraDiary::query()->updateOrCreate(
            ['witness_name' => 'Catering Extra diary 4 · Owen Fernandes Grovehall · Grovehall'],
            [
                'witness_name' => 'Catering Extra diary 4 · Owen Fernandes Grovehall · Grovehall',
                'attachment_ref' => 'Sao Paulo File reference 4',
                'cost_impact' => 2544.00,
                'public_flag' => false,
                'follow_up_on' => '2026-12-23',
                'closed_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'catering-extra-open'],
            [
                'title' => 'How Grovehall opens Catering Extra',
                'excerpt' => 'Grovehall keeps Catering Extra on one screen so a local business team in Sao Paulo can see jobs, stock, and cash together.',
                'body' => 'Grovehall in Sao Paulo runs Catering Extra from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'catering-extra-monday'],
            [
                'title' => 'Catering Extra Monday checklist',
                'category' => 'local business',
                'body' => 'Open Catering Extra, then Money · Grovehall, then Diary · Grovehall. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
