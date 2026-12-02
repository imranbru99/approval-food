<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ApprovalFoodRecord;
use App\Models\ApprovalFoodParty;
use App\Models\ApprovalFoodCash;
use App\Models\ApprovalFoodCrew;
use App\Models\ApprovalFoodSupply;
use App\Models\ApprovalFoodDiary;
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
                'name' => 'Vividdesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5700000148',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@approval-food.test'],
            [
                'name' => 'Mateo Fernandes Vividdesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+57000001481',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@approval-food.test'],
            [
                'name' => 'Sofia Ibarra Vividdesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+57000001482',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Vividdesk',
            'legal_name' => 'Vividdesk Approval Food',
            'tagline' => 'Approval Food in Medellin',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Colombia',
            'city' => 'Medellin',
            'currency' => 'COP',
            'address' => '248 Carrera 70, Medellin, Colombia',
            'timezone' => 'America/Bogota',
            'locale' => 'es_CO',
            'company_phone' => '+5700000148',
            'company_email' => 'hello@approval-food.test',
            'whatsapp' => '5700000148',
            'service_area' => 'Medellin, Colombia',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'VIVI-0148',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ApprovalFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Approval Food record 1 · Mateo Fernandes Vividdesk · Vividdesk'],
            [
                'ticket_no' => 'Approval Food record 1 · Mateo Fernandes Vividdesk · Vividdesk',
                'table_code' => 'Medellin Table 1',
                'course_name' => 'Mateo Fernandes Vividdesk',
                'bill_total' => 2852.00,
                'handler_name' => 'Mateo Fernandes Vividdesk',
                'window_end' => '2026-12-14 08:15:00'
            ]
        );
        ApprovalFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Approval Food record 2 · Sofia Ibarra Vividdesk · Vividdesk'],
            [
                'ticket_no' => 'Approval Food record 2 · Sofia Ibarra Vividdesk · Vividdesk',
                'table_code' => 'Medellin Table 2',
                'course_name' => 'Sofia Ibarra Vividdesk',
                'bill_total' => 2876.00,
                'handler_name' => 'Sofia Ibarra Vividdesk',
                'window_end' => '2026-12-15 09:15:00'
            ]
        );
        ApprovalFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Approval Food record 3 · Camila Fernandes Vividdesk · Vividdesk'],
            [
                'ticket_no' => 'Approval Food record 3 · Camila Fernandes Vividdesk · Vividdesk',
                'table_code' => 'Medellin Table 3',
                'course_name' => 'Camila Fernandes Vividdesk',
                'bill_total' => 2900.00,
                'handler_name' => 'Camila Fernandes Vividdesk',
                'window_end' => '2026-12-16 10:15:00'
            ]
        );
        ApprovalFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Approval Food record 4 · Andre Ibarra Vividdesk · Vividdesk'],
            [
                'ticket_no' => 'Approval Food record 4 · Andre Ibarra Vividdesk · Vividdesk',
                'table_code' => 'Medellin Table 4',
                'course_name' => 'Andre Ibarra Vividdesk',
                'bill_total' => 2924.00,
                'handler_name' => 'Andre Ibarra Vividdesk',
                'window_end' => '2026-12-17 11:15:00'
            ]
        );
        ApprovalFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Approval Food party 1 · Lucia Fernandes Vividdesk · Vividdesk'],
            [
                'guest_name' => 'Approval Food party 1 · Lucia Fernandes Vividdesk · Vividdesk',
                'favourite_dish' => 'Medellin Favourite dish 1',
                'cover_count' => 60,
                'contact_name' => 'Lucia Fernandes Vividdesk',
                'credit_ok' => true,
                'priority_band' => 'low'
            ]
        );
        ApprovalFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Approval Food party 2 · Diego Ibarra Vividdesk · Vividdesk'],
            [
                'guest_name' => 'Approval Food party 2 · Diego Ibarra Vividdesk · Vividdesk',
                'favourite_dish' => 'Medellin Favourite dish 2',
                'cover_count' => 65,
                'contact_name' => 'Diego Ibarra Vividdesk',
                'credit_ok' => false,
                'priority_band' => 'normal'
            ]
        );
        ApprovalFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Approval Food party 3 · Valentina Fernandes Vividdesk · Vividdesk'],
            [
                'guest_name' => 'Approval Food party 3 · Valentina Fernandes Vividdesk · Vividdesk',
                'favourite_dish' => 'Medellin Favourite dish 3',
                'cover_count' => 70,
                'contact_name' => 'Valentina Fernandes Vividdesk',
                'credit_ok' => true,
                'priority_band' => 'high'
            ]
        );
        ApprovalFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Approval Food party 4 · Noah Ibarra Vividdesk · Vividdesk'],
            [
                'guest_name' => 'Approval Food party 4 · Noah Ibarra Vividdesk · Vividdesk',
                'favourite_dish' => 'Medellin Favourite dish 4',
                'cover_count' => 75,
                'contact_name' => 'Noah Ibarra Vividdesk',
                'credit_ok' => false,
                'priority_band' => 'urgent'
            ]
        );
        ApprovalFoodCash::query()->updateOrCreate(
            ['money_title' => 'Approval Food cash 1 · Isabella Fernandes Vividdesk · Vividdesk'],
            [
                'money_title' => 'Approval Food cash 1 · Isabella Fernandes Vividdesk · Vividdesk',
                'paid_amount' => 2874.00,
                'method_name' => 'cash',
                'money_state' => 'draft',
                'chase_on' => '2026-12-14',
                'money_note' => 'Approval Food cash 1 · Isabella Fernandes Vividdesk · Vividdesk is a restaurant row for Vividdesk in Medellin, Colombia. The amount on this row is 2874.00 COP. It belongs on the Money · Vividdesk book and is not reused by another application.'
            ]
        );
        ApprovalFoodCash::query()->updateOrCreate(
            ['money_title' => 'Approval Food cash 2 · Leo Ibarra Vividdesk · Vividdesk'],
            [
                'money_title' => 'Approval Food cash 2 · Leo Ibarra Vividdesk · Vividdesk',
                'paid_amount' => 2898.00,
                'method_name' => 'card',
                'money_state' => 'sent',
                'chase_on' => '2026-12-15',
                'money_note' => 'Approval Food cash 2 · Leo Ibarra Vividdesk · Vividdesk is a restaurant row for Vividdesk in Medellin, Colombia. The amount on this row is 2898.00 COP. It belongs on the Money · Vividdesk book and is not reused by another application.'
            ]
        );
        ApprovalFoodCash::query()->updateOrCreate(
            ['money_title' => 'Approval Food cash 3 · Maya Fernandes Vividdesk · Vividdesk'],
            [
                'money_title' => 'Approval Food cash 3 · Maya Fernandes Vividdesk · Vividdesk',
                'paid_amount' => 2922.00,
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'chase_on' => '2026-12-16',
                'money_note' => 'Approval Food cash 3 · Maya Fernandes Vividdesk · Vividdesk is a restaurant row for Vividdesk in Medellin, Colombia. The amount on this row is 2922.00 COP. It belongs on the Money · Vividdesk book and is not reused by another application.'
            ]
        );
        ApprovalFoodCash::query()->updateOrCreate(
            ['money_title' => 'Approval Food cash 4 · Owen Ibarra Vividdesk · Vividdesk'],
            [
                'money_title' => 'Approval Food cash 4 · Owen Ibarra Vividdesk · Vividdesk',
                'paid_amount' => 2946.00,
                'method_name' => 'credit',
                'money_state' => 'paid',
                'chase_on' => '2026-12-17',
                'money_note' => 'Approval Food cash 4 · Owen Ibarra Vividdesk · Vividdesk is a restaurant row for Vividdesk in Medellin, Colombia. The amount on this row is 2946.00 COP. It belongs on the Money · Vividdesk book and is not reused by another application.'
            ]
        );
        ApprovalFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Approval Food crew 1 · Mateo Fernandes Vividdesk · Vividdesk'],
            [
                'crew_name' => 'Approval Food crew 1 · Mateo Fernandes Vividdesk · Vividdesk',
                'active_crew' => true,
                'station_name' => 'Mateo Fernandes Vividdesk',
                'review_on' => '2026-12-14',
                'overtime_ok' => true,
                'badge_code' => 'Medellin Badge 1'
            ]
        );
        ApprovalFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Approval Food crew 2 · Sofia Ibarra Vividdesk · Vividdesk'],
            [
                'crew_name' => 'Approval Food crew 2 · Sofia Ibarra Vividdesk · Vividdesk',
                'active_crew' => false,
                'station_name' => 'Sofia Ibarra Vividdesk',
                'review_on' => '2026-12-15',
                'overtime_ok' => false,
                'badge_code' => 'Medellin Badge 2'
            ]
        );
        ApprovalFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Approval Food crew 3 · Camila Fernandes Vividdesk · Vividdesk'],
            [
                'crew_name' => 'Approval Food crew 3 · Camila Fernandes Vividdesk · Vividdesk',
                'active_crew' => true,
                'station_name' => 'Camila Fernandes Vividdesk',
                'review_on' => '2026-12-16',
                'overtime_ok' => true,
                'badge_code' => 'Medellin Badge 3'
            ]
        );
        ApprovalFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Approval Food crew 4 · Andre Ibarra Vividdesk · Vividdesk'],
            [
                'crew_name' => 'Approval Food crew 4 · Andre Ibarra Vividdesk · Vividdesk',
                'active_crew' => false,
                'station_name' => 'Andre Ibarra Vividdesk',
                'review_on' => '2026-12-17',
                'overtime_ok' => false,
                'badge_code' => 'Medellin Badge 4'
            ]
        );
        ApprovalFoodSupply::query()->updateOrCreate(
            ['item_name' => 'Approval Food supply 1 · Lucia Fernandes Vividdesk · Vividdesk'],
            [
                'item_name' => 'Approval Food supply 1 · Lucia Fernandes Vividdesk · Vividdesk',
                'sku_code' => 'Medellin Supplier SKU 1',
                'pack_qty' => 60,
                'last_cost' => 2896.00,
                'preferred' => true,
                'min_order' => 60
            ]
        );
        ApprovalFoodSupply::query()->updateOrCreate(
            ['item_name' => 'Approval Food supply 2 · Diego Ibarra Vividdesk · Vividdesk'],
            [
                'item_name' => 'Approval Food supply 2 · Diego Ibarra Vividdesk · Vividdesk',
                'sku_code' => 'Medellin Supplier SKU 2',
                'pack_qty' => 65,
                'last_cost' => 2920.00,
                'preferred' => false,
                'min_order' => 65
            ]
        );
        ApprovalFoodSupply::query()->updateOrCreate(
            ['item_name' => 'Approval Food supply 3 · Valentina Fernandes Vividdesk · Vividdesk'],
            [
                'item_name' => 'Approval Food supply 3 · Valentina Fernandes Vividdesk · Vividdesk',
                'sku_code' => 'Medellin Supplier SKU 3',
                'pack_qty' => 70,
                'last_cost' => 2944.00,
                'preferred' => true,
                'min_order' => 70
            ]
        );
        ApprovalFoodSupply::query()->updateOrCreate(
            ['item_name' => 'Approval Food supply 4 · Noah Ibarra Vividdesk · Vividdesk'],
            [
                'item_name' => 'Approval Food supply 4 · Noah Ibarra Vividdesk · Vividdesk',
                'sku_code' => 'Medellin Supplier SKU 4',
                'pack_qty' => 75,
                'last_cost' => 2968.00,
                'preferred' => false,
                'min_order' => 75
            ]
        );
        ApprovalFoodDiary::query()->updateOrCreate(
            ['owner_name' => 'Approval Food diary 1 · Isabella Fernandes Vividdesk · Vividdesk'],
            [
                'owner_name' => 'Approval Food diary 1 · Isabella Fernandes Vividdesk · Vividdesk',
                'entry_body' => 'Approval Food diary 1 · Isabella Fernandes Vividdesk · Vividdesk is a restaurant row for Vividdesk in Medellin, Colombia. The amount on this row is 2907.00 COP. It belongs on the Diary · Vividdesk book and is not reused by another application.',
                'attachment_ref' => 'Medellin File reference 1',
                'public_flag' => true,
                'happened_on' => '2026-12-14',
                'happened_at' => '2026-12-14 08:15:00'
            ]
        );
        ApprovalFoodDiary::query()->updateOrCreate(
            ['owner_name' => 'Approval Food diary 2 · Leo Ibarra Vividdesk · Vividdesk'],
            [
                'owner_name' => 'Approval Food diary 2 · Leo Ibarra Vividdesk · Vividdesk',
                'entry_body' => 'Approval Food diary 2 · Leo Ibarra Vividdesk · Vividdesk is a restaurant row for Vividdesk in Medellin, Colombia. The amount on this row is 2931.00 COP. It belongs on the Diary · Vividdesk book and is not reused by another application.',
                'attachment_ref' => 'Medellin File reference 2',
                'public_flag' => false,
                'happened_on' => '2026-12-15',
                'happened_at' => '2026-12-15 09:15:00'
            ]
        );
        ApprovalFoodDiary::query()->updateOrCreate(
            ['owner_name' => 'Approval Food diary 3 · Maya Fernandes Vividdesk · Vividdesk'],
            [
                'owner_name' => 'Approval Food diary 3 · Maya Fernandes Vividdesk · Vividdesk',
                'entry_body' => 'Approval Food diary 3 · Maya Fernandes Vividdesk · Vividdesk is a restaurant row for Vividdesk in Medellin, Colombia. The amount on this row is 2955.00 COP. It belongs on the Diary · Vividdesk book and is not reused by another application.',
                'attachment_ref' => 'Medellin File reference 3',
                'public_flag' => true,
                'happened_on' => '2026-12-16',
                'happened_at' => '2026-12-16 10:15:00'
            ]
        );
        ApprovalFoodDiary::query()->updateOrCreate(
            ['owner_name' => 'Approval Food diary 4 · Owen Ibarra Vividdesk · Vividdesk'],
            [
                'owner_name' => 'Approval Food diary 4 · Owen Ibarra Vividdesk · Vividdesk',
                'entry_body' => 'Approval Food diary 4 · Owen Ibarra Vividdesk · Vividdesk is a restaurant row for Vividdesk in Medellin, Colombia. The amount on this row is 2979.00 COP. It belongs on the Diary · Vividdesk book and is not reused by another application.',
                'attachment_ref' => 'Medellin File reference 4',
                'public_flag' => false,
                'happened_on' => '2026-12-17',
                'happened_at' => '2026-12-17 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'approval-food-open'],
            [
                'title' => 'How Vividdesk opens Approval Food',
                'excerpt' => 'Approval Food at Vividdesk is how a Medellin kitchen opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Vividdesk in Medellin runs Approval Food from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'approval-food-monday'],
            [
                'title' => 'Approval Food Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Approval Food, then Money · Vividdesk, then Diary · Vividdesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
