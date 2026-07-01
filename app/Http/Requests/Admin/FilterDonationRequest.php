<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class FilterDonationRequest extends FormRequest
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
            'status' => 'nullable|in:pending,verified,rejected',
            'campaign_id' => 'nullable|exists:campaigns,id',
            'payment_method' => 'nullable|in:bank,stripe,paypal',
            'date_range' => 'nullable|in:today,week,month',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'export' => 'nullable|in:csv',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.in' => 'Status must be pending, verified, or rejected.',
            'campaign_id.exists' => 'Campaign filter is invalid.',
        ];
    }
}
