<x-filament-widgets::widget>
    <div class="p-6 bg-linear-to-r from-sky-500 to-blue-600 rounded-xl text-white shadow-lg mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold">مرحباً، {{ $client->name }}! 👋</h2>
                <p class="opacity-90 mt-1">نتمنى أن تكون بخير. إليك ملخص سريع لحسابك.</p>
            </div>
            <div class="text-right">
                <p class="text-sm opacity-80">إجمالي المستحقات</p>
                <p class="text-3xl font-bold">{{ number_format($totalDue, 2) }} SAR</p>
            </div>
        </div>
    </div>
</x-filament-widgets::widget>