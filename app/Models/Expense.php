<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $table = 'tbl_expenses';

    protected $fillable = [
        'category',
        'amount',
        'expense_date',
        'note',
        'created_by',
    ];
}
