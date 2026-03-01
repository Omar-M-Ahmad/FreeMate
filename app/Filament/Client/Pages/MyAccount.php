<?php

namespace App\Filament\Client\Pages;

use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class MyAccount extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-circle';

    protected string $view = 'filament.client.pages.my-account';

    protected static ?string $title = 'My Account';

    protected static ?int $navigationSort = 100; // Show at the end of the menu

    public ?array $data = [];

    public function mount(): void
    {
        // For open Page with current user data
        $this->form->fill(auth()->user()->toArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Profile Picture')
                    ->schema([
                        FileUpload::make('avatar')
                            ->label('Your Photo')
                            ->image()
                            ->avatar()
                            ->disk('public')
                            ->directory('clients/avatars')
                            ->visibility('public')
                            // Generate a unique filename for the uploaded avatar to prevent overwriting existing files
                            ->getUploadedFileNameForStorageUsing(function ($file, $record) {
                                $name = $record->name ?? 'client';
                                return 'avatar-' . time() . '.' . $file->getClientOriginalExtension();
                            })
                            // Delete the old avatar file from storage when a new one is uploaded or when the record is deleted
                            ->deleteUploadedFileUsing(function ($file) {
                                Storage::disk('public')->delete($file);
                            })
                            ->imageEditor() // Enable image editing features
                            ->downloadable(), // Allow downloading the uploaded image
                    ])->collapsible(),
                Section::make('Personal Information')
                    ->schema([
                        TextInput::make('name')->required(),
                        TextInput::make('email')->email()->required()->disabled(), // Email should not be editable
                        TextInput::make('phone')->tel(),
                    ])->columns(2),

                Section::make('Update Password')
                    ->description('Leave blank if you do not want to change password.')
                    ->schema([
                        TextInput::make('new_password')
                            ->password()
                            ->minLength(8)
                            ->label('New Password'),

                        TextInput::make('new_password_confirmation')
                            ->password()
                            ->same('new_password')
                            ->label('Confirm Password'),
                    ])->columns(2),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $client = auth()->user();

        // Update only name and phone, email is not editable
        $client->name = $data['name'];
        $client->phone = $data['phone'];

        // Update password only if a new password is provided
        if (!empty($data['new_password'])) {
            $client->password = Hash::make($data['new_password']);
        }

        $client->save();

        Notification::make()
            ->title('Profile updated successfully!')
            ->success()
            ->send();
    }
}
