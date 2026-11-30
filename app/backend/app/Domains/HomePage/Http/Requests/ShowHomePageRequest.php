<?php

namespace App\Domains\HomePage\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShowHomePageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [];
    }
}
