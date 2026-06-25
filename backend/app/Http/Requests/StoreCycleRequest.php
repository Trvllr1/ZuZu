<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCycleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cohort_id' => 'required|uuid|exists:cohorts,id',
            'beneficiary_id' => 'required|uuid|exists:users,id',
            'amount' => 'required|numeric|min:0',
            'starts_at' => 'required|date|after:now',
            'ends_at' => 'required|date|after:starts_at',
        ];
    }
}
