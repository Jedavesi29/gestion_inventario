<?php

namespace App\Modules\Notas\Requests;

use App\Modules\Notas\Models\MovementNote;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMovementNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in([MovementNote::TYPE_PAYMENT, MovementNote::TYPE_CREDIT])],
            'amount' => ['required', 'numeric', 'gt:0'],
            'movement_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:255'],
        ];
    }
}
