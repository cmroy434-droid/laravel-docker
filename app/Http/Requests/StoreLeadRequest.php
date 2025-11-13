<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeadRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'client_id' => ['required','exists:clients,id'],
            'assigned_to' => ['required','exists:users,id'],
            'stage' => ['required','in:new,contacted,won,lost'],
            'notes' => ['nullable','string'],
        ];
    }
}
