<x-filament-widgets::widget>
    <div class="p-6 bg-gradient-to-r from-sky-500 to-blue-600 rounded-xl text-white shadow-lg">
        <h2 class="text-2xl font-bold mb-2">
            مرحباً، {{ $client->name }}! 👋
        </h2>
        <p class="opacity-90 mb-4">نأسف لتأخير الدفع؟ لديك فواتير تنتظرك.</p>

        <div class="grid grid-cols-2 gap-4 mt-4">
            <div class="bg-white/20 p-4 rounded-lg backdrop-blur-sm">
                <p class="text-sm opacity-80">فواتير غير مدفوعة</p>
                <p class="text-3xl font-bold">{{ $unpaidInvoices }}</p>
            </div>
            <div class="bg-white/20 p-4 rounded-lg backdrop-blur-sm">
                <p class="text-sm opacity-80">إجمالي المستحقات (SAR)</p>
                <p class="text-3xl font-bold">{{ $totalDue }}</p>
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('filament.client.resources.invoices.index') }}"
                class="inline-flex items-center px-4 py-2 bg-white text-sky-700 rounded-lg font-semibold shadow hover:bg-gray-100 transition">
                عرض الفواتير
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
    </div>
</x-filament-widgets::widget>