<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($this->user()->id)],
            'pen_name' => ['nullable', 'string', 'max:255'],
            'author_bio' => ['nullable', 'string', 'max:1000'],
            'author_tagline' => ['nullable', 'string', 'max:255'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'author_avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'social_links.twitter' => ['nullable', 'url', 'max:255'],
            'social_links.linkedin' => ['nullable', 'url', 'max:255'],
            'social_links.github' => ['nullable', 'url', 'max:255'],
            'social_links.instagram' => ['nullable', 'url', 'max:255'],
            'social_links.facebook' => ['nullable', 'url', 'max:255'],
        ];
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Your name is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already taken.',
            'author_bio.max' => 'Author biography cannot exceed 1000 characters.',
            'author_tagline.max' => 'Author tagline cannot exceed 255 characters.',
            'website_url.url' => 'Please enter a valid website URL.',
            'author_avatar.image' => 'Avatar must be an image file.',
            'author_avatar.mimes' => 'Avatar must be a JPEG, PNG, JPG, GIF, or SVG file.',
            'author_avatar.max' => 'Avatar file size cannot exceed 2MB.',
            'social_links.*.url' => 'Please enter a valid URL for social media links.',
        ];
    }
}
