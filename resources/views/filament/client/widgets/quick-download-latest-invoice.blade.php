<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex flex-col items-center justify-center text-center py-4">
            <div class="p-3 bg-indigo-100 dark:bg-indigo-900/30 rounded-full mb-4">
                <x-heroicon-o-document-arrow-down class="w-8 h-8 text-indigo-600 dark:text-indigo-400" />
            </div>
            <h2 class="text-lg font-bold">{{ __('Quick Download') }}</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">
                {{ $invoice ? __('Download your latest invoice (#:number)', ['number' => $invoice->invoice_number]) : __('No invoices found') }}
            </p>

            @if($invoice)
            <x-filament::button
                tag="a"
                href="{{ route('invoices.download', $invoice) }}"
                color="primary"
                icon="heroicon-m-arrow-down-tray"
                class="w-full">
                {{ __('Download PDF') }}
            </x-filament::button>
            @else
            <x-filament::button
                disabled
                color="gray"
                class="w-full">
                {{ __('Nothing to download') }}
            </x-filament::button>
            @endif
        </div>
    </x-filament::section>
</x-filament-widgets::widget>