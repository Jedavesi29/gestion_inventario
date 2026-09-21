<?php

namespace App\Modules\Facturacion\Models;

use App\Modules\Clientes\Models\Client;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use HasFactory;

    protected $table = 'facturas';

    protected $fillable = [
        'client_id',
        'invoice_date',
        'total',
        'consecutive',
        'qr_hash',
        'payment_status',
        'payment_status_updated_at',
    ];

    protected function casts(): array
    {
        return [
            'invoice_date' => 'datetime',
            'payment_status_updated_at' => 'datetime',
            'total' => 'decimal:2',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }
}
