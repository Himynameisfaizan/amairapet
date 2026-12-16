<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    public function rules(): array
    {
        $adminId = auth('admin')->id();
        $mimes = implode(',', config('cms.security.allowed_image_mimes', ['jpg', 'jpeg', 'png', 'webp']));
        $maxKb = (int) config('cms.security.max_image_kb', 3072);

        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'username' => [
                'nullable',
                'string',
                'alpha_dash',
                'min:3',
                'max:60',
                Rule::unique('admins', 'username')->ignore($adminId),
            ],
            'email' => [
                'required',
                'email:rfc',
                'max:191',
                Rule::unique('admins', 'email')->ignore($adminId),
            ],
            'phone' => ['nullable', 'string', 'max:25'],
            'avatar' => ['nullable', 'image', "mimes:{$mimes}", "max:{$maxKb}"],
        ];
    }
}
