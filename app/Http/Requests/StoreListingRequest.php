<?php

namespace App\Http\Requests;

use App\Models\Listing;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreListingRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'game_id' => ['required', 'integer', 'exists:games,id'],
            'type' => ['required', Rule::in(Listing::TYPES)],
            'title' => ['required', 'string', 'min:5', 'max:100'],
            'description' => ['required', 'string', 'min:20', 'max:2000'],
            'price' => ['required', 'numeric', 'min:1', 'max:10000'],
        ];
    }

    /**
     * Friendlier names for fields in error messages.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'game_id' => 'game',
        ];
    }
}
