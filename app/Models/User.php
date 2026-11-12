<?php

namespace App\Models;

use App\Models\Address;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Kolom yang boleh diisi secara massal.
     */
    protected $fillable = [
        'username',
        'email',
        'password',
        'goggle_id',
        'avatar',
        'role',
    ];

    /**
     * Kolom yang disembunyikan saat data user ditampilkan.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting tipe data.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Mengecek apakah user adalah admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Mengecek apakah user adalah pelanggan.
     */
    public function isPelanggan(): bool
    {
        return $this->role === 'pelanggan';
    }

    public function customerChatRoom()
    {
        return $this->hasOne(ChatRoom::class, 'pelanggan_id');
    }

    public function sentMessages()
    {
        return $this->hasMany(ChatMessage::class, 'sender_id');
    }

    public function cart()
    {
        return $this->hasOne(Cart::class);
    }

    /**
     * Accessor untuk name (mengembalikan username jika name tidak ada).
     */
    public function getNameAttribute(): string
    {
        return $this->attributes['name'] ?? $this->attributes['username'] ?? '';
    }

    /**
     * Semua alamat milik user.
     */
    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
