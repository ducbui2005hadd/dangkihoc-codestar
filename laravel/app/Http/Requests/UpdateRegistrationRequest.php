<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'student'),
            ],

            'course_id' => [
                'required',
                'exists:courses,id',
            ],

            'class_id' => [
                'nullable',
                Rule::exists('classes', 'id')
                    ->where('course_id', $this->input('course_id')),
            ],

            'fullname' => [
                'required',
                'string',
                'max:255',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],

            'image' => [
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'Vui lòng chọn học viên.',
            'user_id.exists' => 'Học viên không hợp lệ.',
            'course_id.required' => 'Vui lòng chọn khóa học.',
            'course_id.exists' => 'Khóa học không tồn tại.',
            'class_id.exists' => 'Lớp học không thuộc khóa học đã chọn.',
            'fullname.required' => 'Họ tên không được để trống.',
            'phone.max' => 'Số điện thoại không được vượt quá 20 ký tự.',
        ];
    }
}
