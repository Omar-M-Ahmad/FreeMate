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
                            ->avatar() // Display as avatar style in the form
                            ->disk('public') // Important to show in the frontend
                            ->directory('clients/avatars')
                            ->visibility('public') // Ensure the file is publicly accessible
                            // Generate a unique filename for the uploaded avatar to prevent overwriting existing files
                            ->getUploadedFileNameForStorageUsing(function ($file, $record) {
                                $name = $record->name ?? 'client';
                                return 'avatar-' . time() . '.' . $file->getClientOriginalExtension();
                            })
                            // Delete the old avatar file from storage when a new one is uploaded or when the record is deleted
                            ->deleteUploadedFileUsing(function ($record, $file) {
                                Storage::disk('public')->delete($file);
                            })
                            ->imageEditor() // Enable image editing features
                            ->downloadable() // Allow downloading the uploaded image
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
