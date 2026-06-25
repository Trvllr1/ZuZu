<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProposalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cohort_id' => 'required|uuid|exists:cohorts,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'sometimes|in:general,rule_change,dispute',
            'options' => 'nullable|array',
            'voting_ends_at' => 'required|date|after:now',
        ];
    }
}
