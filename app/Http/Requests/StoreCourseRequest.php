<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'level' => 'required|in:Beginner,Intermediate,Advanced',
            'price' => 'required|numeric|min:0',
            'summary' => 'required|string|min:20',
            'feature_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'feature_video_url' => 'nullable|url',
            'modules' => 'required|array|min:1',
            'modules.*.title' => 'required|string|max:255',
            'modules.*.contents' => 'nullable|array',
            'modules.*.contents.*.title' => 'required_with:modules.*.contents|string|max:255',
            'modules.*.contents.*.video_url' => 'nullable|url',
            'modules.*.contents.*.video_source_type' => 'nullable|string',
            'modules.*.contents.*.video_length' => 'nullable|string|max:50',
            'modules.*.contents.*.content_text' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'The course must have a title.',
            'category_id.required' => 'Please select a category.',
            'summary.min' => 'The course summary must be at least 20 characters.',
            'modules.required' => 'You must add at least one module to the course.',
            'modules.*.title.required' => 'Every module must have a title.',
            'modules.*.contents.*.title.required_with' => 'Every content item must have a title.',
        ];
    }
}