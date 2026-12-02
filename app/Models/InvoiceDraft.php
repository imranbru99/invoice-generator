<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceDraft extends Model
{
    protected $table = 'invoice_drafts';

    protected $fillable = ['client', 'number', 'total', 'sent'];

    protected $casts = ['total' => 'decimal:2', 'sent' => 'boolean'];
}
