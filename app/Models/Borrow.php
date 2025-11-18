<?php

namespace App\Models;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Borrow extends Model
{
    protected $fillable = [
        'book_id',
        'user_id',
        'qty',
        'start_borrow',
        'end_borrow',
        'return_borrow',
        'fine'
    ];

    public function users(): BelongsTo
    {
    return $this->belongsTo(User::class);
    }

    public function books(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

}
