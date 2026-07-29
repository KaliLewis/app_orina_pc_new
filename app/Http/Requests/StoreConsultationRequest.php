<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreConsultationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'practice' => ['required', Rule::in(['immigration', 'privacy'])],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'telephone' => ['required', 'string', 'max:50'],
            'company' => ['nullable', 'required_if:practice,privacy', 'string', 'max:190'],
            'job_title' => ['nullable', 'string', 'max:120'],
            'website' => ['nullable', 'url:http,https', 'max:255'],
            'industry' => ['nullable', 'string', 'max:120'],
            'employee_count' => ['nullable', 'string', 'max:80'],
            'operating_regions' => ['nullable', 'string', 'max:500'],
            'data_types' => ['nullable', 'string', 'max:1000'],
            'preferred_plan' => ['nullable', Rule::in(['Not sure yet', 'Essential', 'Professional', 'Executive', 'Enterprise'])],
            'desired_start_date' => ['nullable', 'date'],
            'active_matter' => ['nullable', 'boolean'],
            'matter_summary' => ['required', 'string', 'max:20000'],
            'website_address' => ['nullable', 'max:0'],
        ];
    }
}
