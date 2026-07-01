<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreCampaignUpdateRequest extends FormRequest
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
            'content' => 'required|string',
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'video_url' => 'nullable|url|max:500',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Update title is required.',
            'title.max' => 'Update title may not exceed 255 characters.',
            'content.required' => 'Update content is required.',
            'images.*.image' => 'Each file must be a valid image.',
            'images.*.max' => 'Each image may not exceed 5MB.',
            'video_url.url' => 'Please enter a valid video URL.',
        ];
    }
}
