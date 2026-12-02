<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MenuEngineeringRecord;
use App\Models\MenuEngineeringParty;
use App\Models\MenuEngineeringCash;
use App\Models\MenuEngineeringCrew;
use App\Models\MenuEngineeringSupply;
use App\Models\MenuEngineeringDiary;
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
                'name' => 'Northdesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5500000101',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@menu-engineering.test'],
            [
                'name' => 'Mateo Silva Northdesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+55000001011',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@menu-engineering.test'],
            [
                'name' => 'Sofia Pereira Northdesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+55000001012',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Northdesk',
            'legal_name' => 'Northdesk Menu Engineering',
            'tagline' => 'Menu Engineering in Sao Paulo',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Brazil',
            'city' => 'Sao Paulo',
            'currency' => 'BRL',
            'address' => '201 Avenida Paulista, Sao Paulo, Brazil',
            'timezone' => 'America/Sao_Paulo',
            'locale' => 'pt_BR',
            'company_phone' => '+5500000101',
            'company_email' => 'hello@menu-engineering.test',
            'whatsapp' => '5500000101',
            'service_area' => 'Sao Paulo, Brazil',
            'tax_name' => 'ICMS',
            'tax_rate' => '18',
            'invoice_prefix' => 'NORT-0101',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                MenuEngineeringRecord::query()->updateOrCreate(
            ['dish_name' => 'Menu Engineering record 1 · Mateo Silva Northdesk · Northdesk'],
            [
                'dish_name' => 'Menu Engineering record 1 · Mateo Silva Northdesk · Northdesk',
                'course_name' => 'starter',
                'menu_price' => 1959.00,
                'recipe_note' => 'Menu Engineering record 1 · Mateo Silva Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 1959.00 BRL. It belongs on the Menu Engineering book and is not reused by another application.',
                'ticket_no' => 'Sao Paulo Ticket 1',
                'window_start' => '2026-12-21 08:15:00'
            ]
        );
        MenuEngineeringRecord::query()->updateOrCreate(
            ['dish_name' => 'Menu Engineering record 2 · Sofia Pereira Northdesk · Northdesk'],
            [
                'dish_name' => 'Menu Engineering record 2 · Sofia Pereira Northdesk · Northdesk',
                'course_name' => 'main',
                'menu_price' => 1983.00,
                'recipe_note' => 'Menu Engineering record 2 · Sofia Pereira Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 1983.00 BRL. It belongs on the Menu Engineering book and is not reused by another application.',
                'ticket_no' => 'Sao Paulo Ticket 2',
                'window_start' => '2026-12-22 09:15:00'
            ]
        );
        MenuEngineeringRecord::query()->updateOrCreate(
            ['dish_name' => 'Menu Engineering record 3 · Camila Silva Northdesk · Northdesk'],
            [
                'dish_name' => 'Menu Engineering record 3 · Camila Silva Northdesk · Northdesk',
                'course_name' => 'side',
                'menu_price' => 2007.00,
                'recipe_note' => 'Menu Engineering record 3 · Camila Silva Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 2007.00 BRL. It belongs on the Menu Engineering book and is not reused by another application.',
                'ticket_no' => 'Sao Paulo Ticket 3',
                'window_start' => '2026-12-23 10:15:00'
            ]
        );
        MenuEngineeringRecord::query()->updateOrCreate(
            ['dish_name' => 'Menu Engineering record 4 · Andre Pereira Northdesk · Northdesk'],
            [
                'dish_name' => 'Menu Engineering record 4 · Andre Pereira Northdesk · Northdesk',
                'course_name' => 'dessert',
                'menu_price' => 2031.00,
                'recipe_note' => 'Menu Engineering record 4 · Andre Pereira Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 2031.00 BRL. It belongs on the Menu Engineering book and is not reused by another application.',
                'ticket_no' => 'Sao Paulo Ticket 4',
                'window_start' => '2026-12-24 11:15:00'
            ]
        );
        MenuEngineeringParty::query()->updateOrCreate(
            ['guest_name' => 'Menu Engineering party 1 · Lucia Silva Northdesk · Northdesk'],
            [
                'guest_name' => 'Menu Engineering party 1 · Lucia Silva Northdesk · Northdesk',
                'favourite_dish' => 'Sao Paulo Favourite dish 1',
                'cover_count' => 13,
                'guest_note' => 'Menu Engineering party 1 · Lucia Silva Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 1970.00 BRL. It belongs on the Accounts · Menu Engineering book and is not reused by another application.',
                'contact_name' => 'Lucia Silva Northdesk',
                'open_balance' => 1970.00
            ]
        );
        MenuEngineeringParty::query()->updateOrCreate(
            ['guest_name' => 'Menu Engineering party 2 · Diego Pereira Northdesk · Northdesk'],
            [
                'guest_name' => 'Menu Engineering party 2 · Diego Pereira Northdesk · Northdesk',
                'favourite_dish' => 'Sao Paulo Favourite dish 2',
                'cover_count' => 18,
                'guest_note' => 'Menu Engineering party 2 · Diego Pereira Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 1994.00 BRL. It belongs on the Accounts · Menu Engineering book and is not reused by another application.',
                'contact_name' => 'Diego Pereira Northdesk',
                'open_balance' => 1994.00
            ]
        );
        MenuEngineeringParty::query()->updateOrCreate(
            ['guest_name' => 'Menu Engineering party 3 · Valentina Silva Northdesk · Northdesk'],
            [
                'guest_name' => 'Menu Engineering party 3 · Valentina Silva Northdesk · Northdesk',
                'favourite_dish' => 'Sao Paulo Favourite dish 3',
                'cover_count' => 23,
                'guest_note' => 'Menu Engineering party 3 · Valentina Silva Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 2018.00 BRL. It belongs on the Accounts · Menu Engineering book and is not reused by another application.',
                'contact_name' => 'Valentina Silva Northdesk',
                'open_balance' => 2018.00
            ]
        );
        MenuEngineeringParty::query()->updateOrCreate(
            ['guest_name' => 'Menu Engineering party 4 · Noah Pereira Northdesk · Northdesk'],
            [
                'guest_name' => 'Menu Engineering party 4 · Noah Pereira Northdesk · Northdesk',
                'favourite_dish' => 'Sao Paulo Favourite dish 4',
                'cover_count' => 28,
                'guest_note' => 'Menu Engineering party 4 · Noah Pereira Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 2042.00 BRL. It belongs on the Accounts · Menu Engineering book and is not reused by another application.',
                'contact_name' => 'Noah Pereira Northdesk',
                'open_balance' => 2042.00
            ]
        );
        MenuEngineeringCash::query()->updateOrCreate(
            ['money_title' => 'Menu Engineering cash 1 · Isabella Silva Northdesk · Northdesk'],
            [
                'money_title' => 'Menu Engineering cash 1 · Isabella Silva Northdesk · Northdesk',
                'due_on' => '2026-12-21',
                'tax_amount' => 1981.00,
                'money_state' => 'draft',
                'currency_code' => 'Sao Paulo Currency 1',
                'money_note' => 'Menu Engineering cash 1 · Isabella Silva Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 1981.00 BRL. It belongs on the Money · Northdesk book and is not reused by another application.'
            ]
        );
        MenuEngineeringCash::query()->updateOrCreate(
            ['money_title' => 'Menu Engineering cash 2 · Leo Pereira Northdesk · Northdesk'],
            [
                'money_title' => 'Menu Engineering cash 2 · Leo Pereira Northdesk · Northdesk',
                'due_on' => '2026-12-22',
                'tax_amount' => 2005.00,
                'money_state' => 'sent',
                'currency_code' => 'Sao Paulo Currency 2',
                'money_note' => 'Menu Engineering cash 2 · Leo Pereira Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 2005.00 BRL. It belongs on the Money · Northdesk book and is not reused by another application.'
            ]
        );
        MenuEngineeringCash::query()->updateOrCreate(
            ['money_title' => 'Menu Engineering cash 3 · Maya Silva Northdesk · Northdesk'],
            [
                'money_title' => 'Menu Engineering cash 3 · Maya Silva Northdesk · Northdesk',
                'due_on' => '2026-12-23',
                'tax_amount' => 2029.00,
                'money_state' => 'partial',
                'currency_code' => 'Sao Paulo Currency 3',
                'money_note' => 'Menu Engineering cash 3 · Maya Silva Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 2029.00 BRL. It belongs on the Money · Northdesk book and is not reused by another application.'
            ]
        );
        MenuEngineeringCash::query()->updateOrCreate(
            ['money_title' => 'Menu Engineering cash 4 · Owen Pereira Northdesk · Northdesk'],
            [
                'money_title' => 'Menu Engineering cash 4 · Owen Pereira Northdesk · Northdesk',
                'due_on' => '2026-12-24',
                'tax_amount' => 2053.00,
                'money_state' => 'paid',
                'currency_code' => 'Sao Paulo Currency 4',
                'money_note' => 'Menu Engineering cash 4 · Owen Pereira Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 2053.00 BRL. It belongs on the Money · Northdesk book and is not reused by another application.'
            ]
        );
        MenuEngineeringCrew::query()->updateOrCreate(
            ['crew_name' => 'Menu Engineering crew 1 · Mateo Silva Northdesk · Northdesk'],
            [
                'crew_name' => 'Menu Engineering crew 1 · Mateo Silva Northdesk · Northdesk',
                'hourly_rate' => 1992.00,
                'active_crew' => true,
                'station_name' => 'Mateo Silva Northdesk',
                'review_on' => '2026-12-21',
                'crew_note' => 'Menu Engineering crew 1 · Mateo Silva Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 1992.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.'
            ]
        );
        MenuEngineeringCrew::query()->updateOrCreate(
            ['crew_name' => 'Menu Engineering crew 2 · Sofia Pereira Northdesk · Northdesk'],
            [
                'crew_name' => 'Menu Engineering crew 2 · Sofia Pereira Northdesk · Northdesk',
                'hourly_rate' => 2016.00,
                'active_crew' => false,
                'station_name' => 'Sofia Pereira Northdesk',
                'review_on' => '2026-12-22',
                'crew_note' => 'Menu Engineering crew 2 · Sofia Pereira Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 2016.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.'
            ]
        );
        MenuEngineeringCrew::query()->updateOrCreate(
            ['crew_name' => 'Menu Engineering crew 3 · Camila Silva Northdesk · Northdesk'],
            [
                'crew_name' => 'Menu Engineering crew 3 · Camila Silva Northdesk · Northdesk',
                'hourly_rate' => 2040.00,
                'active_crew' => true,
                'station_name' => 'Camila Silva Northdesk',
                'review_on' => '2026-12-23',
                'crew_note' => 'Menu Engineering crew 3 · Camila Silva Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 2040.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.'
            ]
        );
        MenuEngineeringCrew::query()->updateOrCreate(
            ['crew_name' => 'Menu Engineering crew 4 · Andre Pereira Northdesk · Northdesk'],
            [
                'crew_name' => 'Menu Engineering crew 4 · Andre Pereira Northdesk · Northdesk',
                'hourly_rate' => 2064.00,
                'active_crew' => false,
                'station_name' => 'Andre Pereira Northdesk',
                'review_on' => '2026-12-24',
                'crew_note' => 'Menu Engineering crew 4 · Andre Pereira Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 2064.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.'
            ]
        );
        MenuEngineeringSupply::query()->updateOrCreate(
            ['supplier_name' => 'Menu Engineering supply 1 · Lucia Silva Northdesk · Northdesk'],
            [
                'supplier_name' => 'Menu Engineering supply 1 · Lucia Silva Northdesk · Northdesk',
                'last_cost' => 2003.00,
                'lead_days' => 13,
                'next_delivery' => '2026-12-21',
                'contact_name' => 'Lucia Silva Northdesk',
                'tax_number' => 'Sao Paulo Tax number 1'
            ]
        );
        MenuEngineeringSupply::query()->updateOrCreate(
            ['supplier_name' => 'Menu Engineering supply 2 · Diego Pereira Northdesk · Northdesk'],
            [
                'supplier_name' => 'Menu Engineering supply 2 · Diego Pereira Northdesk · Northdesk',
                'last_cost' => 2027.00,
                'lead_days' => 18,
                'next_delivery' => '2026-12-22',
                'contact_name' => 'Diego Pereira Northdesk',
                'tax_number' => 'Sao Paulo Tax number 2'
            ]
        );
        MenuEngineeringSupply::query()->updateOrCreate(
            ['supplier_name' => 'Menu Engineering supply 3 · Valentina Silva Northdesk · Northdesk'],
            [
                'supplier_name' => 'Menu Engineering supply 3 · Valentina Silva Northdesk · Northdesk',
                'last_cost' => 2051.00,
                'lead_days' => 23,
                'next_delivery' => '2026-12-23',
                'contact_name' => 'Valentina Silva Northdesk',
                'tax_number' => 'Sao Paulo Tax number 3'
            ]
        );
        MenuEngineeringSupply::query()->updateOrCreate(
            ['supplier_name' => 'Menu Engineering supply 4 · Noah Pereira Northdesk · Northdesk'],
            [
                'supplier_name' => 'Menu Engineering supply 4 · Noah Pereira Northdesk · Northdesk',
                'last_cost' => 2075.00,
                'lead_days' => 28,
                'next_delivery' => '2026-12-24',
                'contact_name' => 'Noah Pereira Northdesk',
                'tax_number' => 'Sao Paulo Tax number 4'
            ]
        );
        MenuEngineeringDiary::query()->updateOrCreate(
            ['entry_title' => 'Menu Engineering diary 1 · Isabella Silva Northdesk · Northdesk'],
            [
                'entry_title' => 'Menu Engineering diary 1 · Isabella Silva Northdesk · Northdesk',
                'location_name' => 'Isabella Silva Northdesk',
                'closed_flag' => true,
                'entry_body' => 'Menu Engineering diary 1 · Isabella Silva Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 2014.00 BRL. It belongs on the Diary · Northdesk book and is not reused by another application.',
                'cost_impact' => 2014.00,
                'diary_note' => 'Menu Engineering diary 1 · Isabella Silva Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 2014.00 BRL. It belongs on the Diary · Northdesk book and is not reused by another application.'
            ]
        );
        MenuEngineeringDiary::query()->updateOrCreate(
            ['entry_title' => 'Menu Engineering diary 2 · Leo Pereira Northdesk · Northdesk'],
            [
                'entry_title' => 'Menu Engineering diary 2 · Leo Pereira Northdesk · Northdesk',
                'location_name' => 'Leo Pereira Northdesk',
                'closed_flag' => false,
                'entry_body' => 'Menu Engineering diary 2 · Leo Pereira Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 2038.00 BRL. It belongs on the Diary · Northdesk book and is not reused by another application.',
                'cost_impact' => 2038.00,
                'diary_note' => 'Menu Engineering diary 2 · Leo Pereira Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 2038.00 BRL. It belongs on the Diary · Northdesk book and is not reused by another application.'
            ]
        );
        MenuEngineeringDiary::query()->updateOrCreate(
            ['entry_title' => 'Menu Engineering diary 3 · Maya Silva Northdesk · Northdesk'],
            [
                'entry_title' => 'Menu Engineering diary 3 · Maya Silva Northdesk · Northdesk',
                'location_name' => 'Maya Silva Northdesk',
                'closed_flag' => true,
                'entry_body' => 'Menu Engineering diary 3 · Maya Silva Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 2062.00 BRL. It belongs on the Diary · Northdesk book and is not reused by another application.',
                'cost_impact' => 2062.00,
                'diary_note' => 'Menu Engineering diary 3 · Maya Silva Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 2062.00 BRL. It belongs on the Diary · Northdesk book and is not reused by another application.'
            ]
        );
        MenuEngineeringDiary::query()->updateOrCreate(
            ['entry_title' => 'Menu Engineering diary 4 · Owen Pereira Northdesk · Northdesk'],
            [
                'entry_title' => 'Menu Engineering diary 4 · Owen Pereira Northdesk · Northdesk',
                'location_name' => 'Owen Pereira Northdesk',
                'closed_flag' => false,
                'entry_body' => 'Menu Engineering diary 4 · Owen Pereira Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 2086.00 BRL. It belongs on the Diary · Northdesk book and is not reused by another application.',
                'cost_impact' => 2086.00,
                'diary_note' => 'Menu Engineering diary 4 · Owen Pereira Northdesk · Northdesk is a restaurant row for Northdesk in Sao Paulo, Brazil. The amount on this row is 2086.00 BRL. It belongs on the Diary · Northdesk book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'menu-engineering-open'],
            [
                'title' => 'How Northdesk opens Menu Engineering',
                'excerpt' => 'Open Northdesk when the kitchen in Sao Paulo needs Menu Engineering handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Northdesk in Sao Paulo runs Menu Engineering from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'menu-engineering-monday'],
            [
                'title' => 'Menu Engineering Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Menu Engineering, then Money · Northdesk, then Diary · Northdesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
