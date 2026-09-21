<?php

namespace App\Modules\Clientes\Models;

use App\Modules\Envios\Models\Shipment;
use App\Modules\Facturacion\Models\Invoice;
use App\Modules\Notas\Models\MovementNote;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'notes',
    ];

    public function movementNotes(): HasMany
    {
        return $this->hasMany(MovementNote::class);
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function getBalanceAttribute(): float
    {
        $credits = (float) $this->movementNotes()->where('type', MovementNote::TYPE_CREDIT)->sum('amount');
        $payments = (float) $this->movementNotes()->where('type', MovementNote::TYPE_PAYMENT)->sum('amount');

        return round($credits - $payments, 2);
    }
}
