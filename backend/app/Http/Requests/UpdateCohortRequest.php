<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCohortRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('cohort'));
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'member_limit' => 'sometimes|integer|min:2|max:50',
            'contribution_amount' => 'sometimes|numeric|min:0',
            'frequency' => 'sometimes|in:weekly,biweekly,monthly',
            'distribution_method' => 'sometimes|in:sequential,random,lottery',
            'status' => 'sometimes|in:active,paused,completed',
        ];
    }
}
