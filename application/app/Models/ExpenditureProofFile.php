<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenditureProofFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'expenditure_item_id',
        'file_name',
        'file_path',
        'mime_type',
        'uploaded_by',
    ];

    public function item()
    {
        return $this->belongsTo(ExpenditureItem::class, 'expenditure_item_id');
    }
}
