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
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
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
            'company_logo' => Setting::get('company_logo'),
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
                            ->disk('public')
                            ->directory('logos')
                            ->visibility('public')
                            // Generate a clean numeric name
                            ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file) {
                                return time() . random_int(1000, 9999) . '.' . $file->getClientOriginalExtension();
                            })
                            ->imageEditor()
                            ->maxSize(2048)
                            ->reorderable()
                            ->dehydrated(true)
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

                Section::make('Payment Information')
                    ->description('These details will appear on the invoice PDF.')
                    ->schema([
                        TextInput::make('bank_name')->label('Bank Name'),
                        TextInput::make('bank_account')->label('Account Number'),
                        TextInput::make('iban')->label('IBAN'),
                        TextInput::make('swift_code')->label('SWIFT Code'),
                    ])->columns(2),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        // 1. Capture the existing logo path DIRECTLY from the database before state processing
        $oldLogoInDb = Setting::get('company_logo');

        // 2. Process form state
        $data = $this->form->getState();

        // 3. Save settings
        foreach ($data as $key => $value) {

            if ($key === 'company_logo') {
                // Determine the new value (path or file object)
                $newValue = is_array($value) ? (count($value) > 0 ? array_values($value)[0] : null) : $value;

                // Handle New Upload (Manual Store)
                if ($newValue instanceof TemporaryUploadedFile) {

                    // Final Clean-up: Delete the old physical file if it differs
                    if ($oldLogoInDb && Storage::disk('public')->exists($oldLogoInDb)) {
                        Storage::disk('public')->delete($oldLogoInDb);
                    }

                    // Store new file
                    $fileName = time() . random_int(1000, 9999) . '.' . $newValue->getClientOriginalExtension();
                    $value = $newValue->storeAs('logos', $fileName, 'public');
                }
                // Handle Removal
                elseif (empty($newValue) && $oldLogoInDb) {
                    if (Storage::disk('public')->exists($oldLogoInDb)) {
                        Storage::disk('public')->delete($oldLogoInDb);
                    }
                    $value = null;
                }
                // Handle Replacement if it already came as a new path string
                elseif (is_string($newValue) && $oldLogoInDb && $newValue !== $oldLogoInDb) {
                    if (Storage::disk('public')->exists($oldLogoInDb)) {
                        Storage::disk('public')->delete($oldLogoInDb);
                    }
                    $value = $newValue;
                } else {
                    $value = $newValue;
                }
            }

            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // 4. Force refresh the mount to repopulate the form with saved paths
        $this->mount();

        Notification::make()
            ->title('Settings saved successfully!')
            ->success()
            ->send();

        // 5. Clear cache
        cache()->flush();
    }

    public static function canAccess(): bool
    {
        return auth()->user()->hasRole('Super Admin');
    }
}
