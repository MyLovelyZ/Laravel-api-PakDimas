<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'name',
    ];

    /**
     * Relationship: Category has many Books.
     * Note: This relationship is declared for future use.
     * The books table currently does not have a category_id foreign key column.
     */
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
