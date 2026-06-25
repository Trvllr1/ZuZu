<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCohortRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'member_limit' => 'required|integer|min:2|max:50',
            'contribution_amount' => 'required|numeric|min:0',
            'frequency' => 'required|in:weekly,biweekly,monthly',
            'distribution_method' => 'required|in:sequential,random,lottery',
        ];
    }
}
