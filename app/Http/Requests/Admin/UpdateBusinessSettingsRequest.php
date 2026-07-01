<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBusinessSettingsRequest extends FormRequest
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
            'currency_symbol' => 'required|string|max:5',
            'currency_code' => 'required|string|size:3',
            'timezone' => 'required|timezone',
            'country' => 'required|string|max:100',
            'language' => 'required|string|in:en,ar',
            'stripe_enabled' => 'nullable|boolean',
            'stripe_environment' => 'nullable|string|in:test,live|required_if:stripe_enabled,1,true',
            'stripe_public_key' => 'nullable|string|max:255',
            'stripe_secret_key' => 'nullable|string|max:255|required_if:stripe_enabled,1,true',
            'paypal_enabled' => 'nullable|boolean',
            'paypal_environment' => 'nullable|string|in:sandbox,live|required_if:paypal_enabled,1,true',
            'paypal_client_id' => 'nullable|string|max:255|required_if:paypal_enabled,1,true',
            'paypal_client_secret' => 'nullable|string|max:255|required_if:paypal_enabled,1,true',
            'bank_enabled' => 'nullable|boolean',
            'bank_name' => 'nullable|string|max:255',
            'bank_account_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:255',
            'bank_swift_code' => 'nullable|string|max:255',
            'bank_routing_number' => 'nullable|string|max:255',
            'bank_instructions' => 'nullable|string|max:1000',
            'bank_accounts' => 'nullable|array',
            'bank_accounts.*.bank_name' => 'required_with:bank_accounts|string|max:255',
            'bank_accounts.*.account_name' => 'required_with:bank_accounts|string|max:255',
            'bank_accounts.*.account_number' => 'required_with:bank_accounts|string|max:255',
            'bank_accounts.*.swift_code' => 'nullable|string|max:255',
            'bank_accounts.*.routing_number' => 'nullable|string|max:255',
            'bank_accounts.*.instructions' => 'nullable|string|max:1000',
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
            'currency_symbol.required' => 'Currency symbol is required.',
            'currency_symbol.max' => 'Currency symbol must not exceed 5 characters.',
            'currency_code.required' => 'Currency code is required.',
            'currency_code.size' => 'Currency code must be exactly 3 characters.',
            'timezone.required' => 'Timezone is required.',
            'timezone.timezone' => 'Please select a valid timezone.',
            'country.required' => 'Country is required.',
            'country.max' => 'Country name must not exceed 100 characters.',
            'language.required' => 'Language is required.',
            'language.in' => 'Selected language is invalid.',
            'stripe_secret_key.required_if' => 'Stripe secret key is required when Stripe is enabled.',
            'stripe_environment.required_if' => 'Stripe environment is required when Stripe is enabled.',
            'paypal_environment.required_if' => 'PayPal environment is required when PayPal is enabled.',
            'paypal_client_id.required_if' => 'PayPal client ID is required when PayPal is enabled.',
            'paypal_client_secret.required_if' => 'PayPal client secret is required when PayPal is enabled.',
            'bank_name.required_if' => 'Bank name is required when bank transfers are enabled.',
            'bank_account_name.required_if' => 'Account name is required when bank transfers are enabled.',
            'bank_account_number.required_if' => 'Account number is required when bank transfers are enabled.',
        ];
    }
}
