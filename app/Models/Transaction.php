<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'user_id',
        'buku_id',
        'tanggal_pinjam',
        'tanggal_pengembalian',
        'status',
        'denda',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tanggal_pinjam'       => 'date',
        'tanggal_pengembalian' => 'date',
        'denda'                => 'integer',
    ];

    /**
     * Relationship: Transaction belongs to a User.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relationship: Transaction belongs to a Book.
     */
    public function buku()
    {
        return $this->belongsTo(Book::class, 'buku_id');
    }
}
