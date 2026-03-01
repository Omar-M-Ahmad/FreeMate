<x-filament-panels::page>
    <!-- Hero Section: Welcome Widget -->
    <div class="mb-6">
        @livewire(\App\Filament\Client\Widgets\ClientWelcomeWidget::class)
    </div>

    <!-- Invoices List Section (Recent) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Invoices List -->
        <div class="lg:col-span-2">
            <x-filament::card>
                <h2 class="text-lg font-semibold mb-4">Recent Invoices</h2>
                <div class="space-y-2">
                    @foreach(auth()->user()->invoices()->latest()->take(5)->get() as $invoice)
                    <div
                        class="flex justify-between items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <div>
                            <span class="font-medium text-gray-800">{{ $invoice->invoice_number }}</span>
                            <span
                                class="text-xs ml-2 px-2 py-1 rounded-full {{ $invoice->status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ ucfirst($invoice->status) }}
                            </span>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="font-bold">{{ number_format($invoice->total_amount, 2) }} SAR</span>
                            <a href="{{ route('client.invoices.show', $invoice) }}"
                                class="text-primary-500 hover:underline text-sm">View</a>
                        </div>
                    </div>
                    @endforeach
                    @if(auth()->user()->invoices()->count() === 0)
                    <p class="text-center text-gray-500 py-4">No invoices found.</p>
                    @endif
                </div>
            </x-filament::card>
        </div>

        <!-- Quick Stats / Actions -->
        <div class="space-y-6">
            <x-filament::card>
                <h3 class="font-semibold text-gray-700">Quick Actions</h3>
                <div class="mt-4 space-y-2">
                    <a href="{{ route('filament.client.resources.invoices.index') }}"
                        class="block w-full text-center px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition">
                        View All Invoices
                    </a>
                </div>
            </x-filament::card>
        </div>
    </div>
</x-filament-panels::page>