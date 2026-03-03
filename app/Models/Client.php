<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable; // Change from Model to Authenticatable
use Illuminate\Notifications\Notifiable; // Add Notifiable for password reset etc.
use Illuminate\Support\Facades\Storage;

class Client extends Authenticatable // Extend Authenticatable
{
    use HasFactory, HasUuid, Notifiable, SoftDeletes; // Add Notifiable

    protected $primaryKey = 'uuid';

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'avatar',
        'password',
        'phone',
        'company_name',
        'tax_number',
        'currency_code',
        'preferred_language',
        'address',
        'city',
        'country',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        // Delete the old avatar file from storage when a new one is uploaded
        static::updating(function (self $client) {
            if ($client->isDirty('avatar')) {
                $oldAvatar = $client->getOriginal('avatar');
                if ($oldAvatar) {
                    Storage::disk('public')->delete($oldAvatar);
                }
            }
        });
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'client_id', 'uuid');
    }
}
