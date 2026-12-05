<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Shared validation for creating and updating an employer (workplace).
 */
abstract class EmployerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('EMPLOYERS_MANAGE');
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $employerId = $this->route('employer')?->id;

        return [
            'name' => [
                'required', 'string', 'max:200',
                Rule::unique('employers', 'name')->ignore($employerId),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:300'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->has('is_active') ? $this->boolean('is_active') : true,
        ]);
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $hasLatitude = filled($this->input('latitude'));
            $hasLongitude = filled($this->input('longitude'));

            if ($hasLatitude !== $hasLongitude) {
                $validator->errors()->add('latitude', 'يجب إدخال خط العرض وخط الطول معًا.');
            }
        });
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => 'حقل :attribute مطلوب.',
            'string' => 'حقل :attribute يجب أن يكون نصًا.',
            'max.string' => 'حقل :attribute يجب ألا يتجاوز :max حرفًا.',
            'boolean' => 'حقل :attribute يجب أن يكون نعم/لا.',
            'numeric' => 'حقل :attribute يجب أن يكون رقمًا.',
            'between' => 'قيمة :attribute خارج النطاق المسموح.',
            'unique' => 'قيمة :attribute مستخدمة بالفعل.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'name' => 'اسم جهة العمل',
            'phone' => 'الهاتف',
            'address' => 'العنوان',
            'latitude' => 'خط العرض',
            'longitude' => 'خط الطول',
            'is_active' => 'حالة جهة العمل',
        ];
    }
}
