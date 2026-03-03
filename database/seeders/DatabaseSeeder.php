<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin Users
        $this->call(AdminUserSeeder::class);

        // 2. Create Default Settings
        Setting::updateOrCreate(['key' => 'currency'], ['value' => 'SAR']);
        Setting::updateOrCreate(['key' => 'tax_rate'], ['value' => '15.00']);
        Setting::updateOrCreate(['key' => 'company_name'], ['value' => 'Freemate ERP']);

        // 3. Create 10 Clients (1 specific + 9 random)
        $clients = collect();

        // Create the specific test client
        $clients->push(Client::factory()->create([
            'email' => 'client@freemate.com',
            'name' => 'Test Client',
        ]));

        // Create 9 more random clients
        $clients = $clients->concat(Client::factory()->count(9)->create());

        $clients->each(function (Client $client) {
            // 4. For each Client, create 3-5 Invoices
            Invoice::factory()
                ->count(fake()->numberBetween(3, 5))
                ->for($client)
                ->create()
                ->each(function (Invoice $invoice) {
                    // 5. For each Invoice, create 2-4 InvoiceItems
                    InvoiceItem::factory()
                        ->count(fake()->numberBetween(2, 4))
                        ->for($invoice, 'invoice')
                        ->create();

                    // 6. Recalculate Invoice totals based on items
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
