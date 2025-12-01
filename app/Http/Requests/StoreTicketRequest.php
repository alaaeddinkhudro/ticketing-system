<?php

namespace App\Http\Requests;

use App\Enums\DepartmentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTicketRequest extends FormRequest
{
   
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        $departmentValues = array_column(DepartmentType::cases(), 'value');
        
        return [
            'name' => ['required', 'string', 'max:250'],
            'email' => ['required', 'email', 'max:250'],
            'issue' => ['required', 'string', 'max:250'],
            'department' => ['required', 'string', Rule::in($departmentValues)],
            'description' => ['required', 'string', 'min:10'],
            'priority' => ['required', 'in:low,medium,high'],
        ];
    }


    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Please provide your name.',
            'email.required' => 'Please provide your email address.',
            'email.email' => 'Please provide a valid email address.',
            'issue.required' => 'Please describe the issue briefly.',
            'department.required' => 'Please select an issue type.',
            'department.exists' => 'The selected issue type is invalid.',
            'description.required' => 'Please provide a detailed description.',
            'description.min' => 'Description must be at least 10 characters.',
            'priority.required' => 'Please select a priority level.',
            'priority.in' => 'Priority must be low, medium, or high.',
        ];
    }
}