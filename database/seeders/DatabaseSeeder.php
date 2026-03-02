<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Roles
        $adminRole = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $managerRole = Role::firstOrCreate(['name' => 'Manager', 'guard_name' => 'web']);

        // 2. Create Specific Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@erp.com'],
            [
                'name' => 'System Administrator',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'email_verified_at' => now(),
                'timezone' => 'UTC',
                'locale' => 'en',
            ]
        );
        $admin->assignRole($adminRole);

        // 3. Create Default Settings
        Setting::updateOrCreate(['key' => 'currency'], ['value' => 'SAR']);
        Setting::updateOrCreate(['key' => 'tax_rate'], ['value' => '15.00']);
        Setting::updateOrCreate(['key' => 'company_name'], ['value' => 'Freemate ERP']);

        // 4. Create 10 Clients
        Client::factory()->count(10)->create()->each(function (Client $client) {
            // 5. For each Client, create 3-5 Invoices
            Invoice::factory()
                ->count(fake()->numberBetween(3, 5))
                ->for($client)
                ->create()
                ->each(function (Invoice $invoice) {
                    // 6. For each Invoice, create 2-4 InvoiceItems
                    InvoiceItem::factory()
                        ->count(fake()->numberBetween(2, 4))
                        ->for($invoice, 'invoice')
                        ->create();

                    // 7. Recalculate Invoice totals based on items
                    $items = $invoice->items;
                    $subTotal = $items->sum('total');
                    $taxRate = $invoice->tax_rate;
                    $taxAmount = ($subTotal * $taxRate) / 100;
                    $totalAmount = $subTotal + $taxAmount;

                    $invoice->update([
                        'sub_total' => $subTotal,
                        'tax_amount' => $taxAmount,
                        'total_amount' => $totalAmount,
                    ]);
                });
        });
    }
}
