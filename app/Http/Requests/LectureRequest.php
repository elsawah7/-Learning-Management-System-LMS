<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LectureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_id' => 'required|exists:courses,id',
            'section_id' => 'required|exists:course_sections,id',
            'lecture_title' => 'required|string|max:500',
            'url' => 'nullable|url', // غيرتها لـ nullable لأن مش دايماً لازم تكون موجودة
            'content' => 'required|string',
            'duration' => 'nullable|numeric', // أزلت required
        ];
    }

    public function messages(): array
    {
        return [
            'course_id.required' => 'Course is required',
            'section_id.required' => 'Section is required',
            'lecture_title.required' => 'Lecture title is required',
            'content.required' => 'Content is required',
            'url.url' => 'Please enter a valid URL',
            'duration.numeric' => 'Duration must be a number',

        ];
    }
}
