<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'status'      => 'boolean',
        'tahun_terbit' => 'integer',
    ];

    /**
     * Relationship: Book has many Transactions.
     * Uses 'buku_id' as the foreign key on the transactions table.
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'buku_id');
    }

    // Note: The category relationship is not currently used because the books table does not have a category_id column.
    // public function category()
    // {
    //     return $this->belongsTo(Category::class);
    // }
}
