<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CourseRequest extends FormRequest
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
        $courseId = $this->route('course');
        return [
            'category_id' => 'required|integer|exists:categories,id',
            'subcategory_id' => 'required|integer|exists:subcategories,id',
            'instructor_id' => 'required|integer|exists:users,id',
            'course_image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif',
                'max:2048',
                Rule::unique('courses', 'course_image')->ignore($courseId),
            ],
            'course_title' => 'required|string|max:255',
            'course_name' => 'required|string|max:255',
            'course_name_slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('courses', 'course_name_slug')->ignore($courseId),
            ],
            'description' => 'required|string|max:5000',
            'selling_price' => 'required|numeric',
            'discount_price' => 'nullable|integer|min:0|lte:selling_price', // Check if discount price is less than or equal to selling price
            'video_url' => 'required|string|max:255',
            'label' => 'nullable|string|max:100',
            'resources' => 'nullable|string|max:255',
            'certificate' => 'nullable|string|max:100',
            'prerequisites' => 'nullable|string|max:10000',
            'best_seller' => 'nullable|in:yes,no',
            'featured' => 'nullable|in:yes,no',
            'highest_rated' => 'nullable|in:yes,no',
            'course_goals' => 'nullable',
        ];
    }
}
