<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'course_id'    => ['required', 'exists:courses,id'],
            'title'        => ['required', 'string', 'min:5', 'max:200'],
            'exam_period'  => ['required', 'in:UTS,UAS,QUIZ,GENERAL'],
            'platform'     => ['required', 'in:notion,gdrive'],
            'external_url' => [
                'required',
                'url',
                'max:500',
                'regex:/^https:\/\/(www\.)?(notion\.so|notion\.site|app\.notion\.com|drive\.google\.com)\/.+$/i',
            ],
            'description'  => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'external_url.regex' => 'Link catatan wajib berasal dari domain resmi Notion atau Google Drive.',
        ];
    }
}