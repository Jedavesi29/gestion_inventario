<?php

namespace App\Modules\Notas\Models;

use App\Modules\Clientes\Models\Client;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MovementNote extends Model
{
    use HasFactory;

    public const TYPE_PAYMENT = 'PAGO';
    public const TYPE_CREDIT = 'CREDITO';

    protected $fillable = [
        'client_id',
        'type',
        'amount',
        'movement_date',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'movement_date' => 'date',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
