<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'uid' => 'required|exists:users,id',
            'sum' => 'required|numeric|min:0.01',
            'method' => 'required|in:card,crypto',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'uid.required' => 'Идентификатор пользователя обязателен',
            'uid.exists' => 'Пользователь не найден',
            'sum.required' => 'Сумма платежа обязательна',
            'sum.numeric' => 'Сумма должна быть числом',
            'sum.min' => 'Минимальная сумма платежа 0.01',
            'method.required' => 'Метод оплаты обязателен',
            'method.in' => 'Недопустимый метод оплаты',
        ];
    }
}
