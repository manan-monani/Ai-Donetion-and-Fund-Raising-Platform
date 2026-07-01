<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreCampaignRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:campaigns,slug',
            'description' => 'required|string',
            'target_amount' => 'required|numeric|min:1',
            'status' => 'nullable|in:urgent,active,upcoming,completed',
            'cover_image' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:4096',
            'deadline' => 'nullable|date',
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',
            'video_url' => 'nullable|url|max:500',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Campaign title is required.',
            'title.max' => 'Campaign title may not exceed 255 characters.',
            'slug.unique' => 'Campaign slug must be unique.',
            'slug.max' => 'Campaign slug may not exceed 255 characters.',
            'description.required' => 'Campaign description is required.',
            'target_amount.required' => 'Target amount is required.',
            'target_amount.numeric' => 'Target amount must be a valid number.',
            'target_amount.min' => 'Target amount must be greater than 0.',
            'status.in' => 'Status must be urgent, active, upcoming, or completed.',
            'cover_image.file' => 'Cover image must be a valid file.',
            'cover_image.mimes' => 'Cover image must be a JPG, JPEG, PNG, or WEBP image.',
            'cover_image.max' => 'Cover image may not be greater than 4MB.',
            'deadline.date' => 'Deadline must be a valid date.',
        ];
    }
}
