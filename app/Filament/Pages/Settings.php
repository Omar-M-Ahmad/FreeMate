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
use Illuminate\Support\Facades\Storage;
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
        // Load existing settings into the form
        $this->form->fill([
            'company_name' => Setting::get('company_name'),
            'company_email' => Setting::get('company_email'),
            'company_phone' => Setting::get('company_phone'),
            'company_address' => Setting::get('company_address'),
            'company_logo' => Setting::get('company_logo'), // This will be the URL of the uploaded logo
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
                            ->disk('public') // Ensure this matches your filesystem configuration
                            ->directory('logos')
                            ->visibility('public')
                            // Generate a unique filename for the uploaded logo to prevent overwriting existing files
                            ->getUploadedFileNameForStorageUsing(function ($file) {
                                // Generate a unique filename using the current timestamp and original name
                                return 'logo-' . time() . '.' . $file->getClientOriginalExtension();
                            })
                            // Delete the old logo file from storage when a new one is uploaded or when the record is deleted
                            ->deleteUploadedFileUsing(function ($record, $file) {
                                Storage::disk('public')->delete($file);
                            })
                            ->imageEditor()
                            ->downloadable()
                            ->openable(),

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

    public static function canAccess(): bool
    {
        // You can implement your own logic here to determine who can access the settings page.
        // return auth()->user()->can('access-admin-panel');

        // For example, you might want to restrict access to users with a specific role:
        return auth()->user()->hasRole('Super Admin');
    }
}
