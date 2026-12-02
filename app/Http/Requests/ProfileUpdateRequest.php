<?php

namespace App\Http\Requests;

use App\Models\User;
use App\Rules\GmailEmail;
use App\Rules\ValidPersonName;
use App\Rules\ValidPhoneNumber;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', new ValidPersonName()],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                new GmailEmail(),
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'no_telepon' => ['nullable', new ValidPhoneNumber(), Rule::unique(User::class, 'no_telepon')->ignore($this->user()->id)],
            'alamat' => ['nullable', 'string', 'max:500'],
        ];
    }
}
