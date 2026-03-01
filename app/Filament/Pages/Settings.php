<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use UnitEnum;

class Settings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected string $view = 'filament.pages.settings';

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    public ?array $data = [];

    public function mount(): void
    {
        // تحميل البيانات من قاعدة البيانات عند فتح الصفحة
        $this->form->fill([
            'company_name' => Setting::get('company_name'),
            'company_email' => Setting::get('company_email'),
            'company_phone' => Setting::get('company_phone'),
            'company_address' => Setting::get('company_address'),
            'company_logo' => Setting::get('company_logo'), // سنقوم بإضافته
            'tax_number' => Setting::get('tax_number'),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Company Information')
                    ->schema([
                        FileUpload::make('company_logo')
                            ->label('Company Logo (Invoice Header)')
                            ->image()
                            ->disk('public') // مهم جداً ليظهر في الموقع
                            ->directory('logos')
                            ->visibility('public'),

                        TextInput::make('company_name')
                            ->required()
                            ->label('Company Name'),
                        TextInput::make('company_email')->email(),
                        TextInput::make('company_phone')->tel(),
                        TextInput::make('tax_number')->label('VAT Number'),
                        TextInput::make('company_address')->columnSpanFull(),
                    ])->columns(2),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Notification::make()
            ->title('Settings saved successfully!')
            ->success()
            ->send();
    }
}
