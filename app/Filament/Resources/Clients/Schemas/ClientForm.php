<?php

namespace App\Filament\Resources\Clients\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ClientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Client Information')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->tel()
                            ->maxLength(255),
                        TextInput::make('company_name')
                            ->maxLength(255),
                        TextInput::make('tax_number')
                            ->label('VAT Number')
                            ->maxLength(255),

                        FileUpload::make('avatar')
                            ->label('Client Photo')
                            ->image()
                            ->avatar()
                            ->disk('public')
                            ->directory('clients/avatars')
                            ->visibility('public')
                            // Generate a clean numeric name
                            ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file) {
                                return time() . random_int(1000, 9999) . '.' . $file->getClientOriginalExtension();
                            })
                            ->imageEditor()
                            ->downloadable()
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('Address & Settings')
                    ->schema([
                        Textarea::make('address')
                            ->rows(2)
                            ->columnSpanFull(),
                        TextInput::make('city')
                            ->maxLength(255),
                        Select::make('country')
                            ->options([
                                'SA' => 'Saudi Arabia',
                                'AE' => 'UAE',
                                'EG' => 'Egypt',
                            ])
                            ->default('SA')
                            ->required(),
                        Select::make('currency_code')
                            ->options([
                                'SAR' => 'SAR - Saudi Riyal',
                                'AED' => 'AED - UAE Dirham',
                                'USD' => 'USD - US Dollar',
                            ])
                            ->default('SAR')
                            ->required(),
                        Select::make('preferred_language')
                            ->options([
                                'ar' => 'Arabic',
                                'en' => 'English',
                            ])
                            ->default('ar')
                            ->required(),
                        Toggle::make('is_active')
                            ->label('Active Client')
                            ->default(true)
                            ->required(),
                    ])->columns(3),
            ]);
    }
}
