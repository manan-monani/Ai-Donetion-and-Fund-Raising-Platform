<?php

namespace App\Http\Requests\Guest;

use Illuminate\Foundation\Http\FormRequest;

class StoreDonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:30',
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:bank,stripe,paypal',
            'transaction_id' => 'required_if:payment_method,bank|string|max:255',
            'screenshot' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:4096',
            'message' => 'nullable|string|max:1000',
            'is_anonymous' => 'boolean',
            'bank_details' => 'nullable|array',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'amount.required' => 'Donation amount is required.',
            'amount.numeric' => 'Donation amount must be a valid number.',
            'amount.min' => 'Donation amount must be greater than 0.',
            'payment_method.required' => 'Payment method is required.',
            'payment_method.in' => 'Payment method must be bank, stripe, or paypal.',
            'transaction_id.required_if' => 'Transaction ID is required for bank transfers.',
            'transaction_id.max' => 'Transaction ID may not exceed 255 characters.',
            'screenshot.file' => 'Payment proof must be a valid file.',
            'screenshot.mimes' => 'Payment proof must be a JPG, JPEG, PNG, or WEBP image.',
            'screenshot.max' => 'Payment proof may not be greater than 4MB.',
            'name.max' => 'Name may not exceed 255 characters.',
            'phone.max' => 'Phone number may not exceed 30 characters.',
            'message.max' => 'Message may not exceed 1000 characters.',
        ];
    }
}
