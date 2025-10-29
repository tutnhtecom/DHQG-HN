<?php

namespace App\Http\Requests\TestFlow;

use Illuminate\Foundation\Http\FormRequest;

class CreateTestFlowRequest extends FormRequest
{
    public string $category;

    public function rules(): array
    {
        return [
            'category' => 'required|string|email',
            'name' => 'required|string|email',
            'phases' => 'required|array|min:2',
            'phases.*.title' => 'required|email',
            'phases.*.price' => 'required|email',
            'phases_2' => 'required|array|min:2',
            'phases_2.*.title' => 'required|email',
            'phases_2.*.price' => 'required|email',
            'something_1' => 'required|array|min:2',
            'something_1.*' => 'required|email',
            'something_2' => 'required|array|min:2',
            'something_2.*' => 'required|email',
        ];
    }

    protected function passedValidation(): void
    {
        $this->category = $this->get('category');
    }

    public function authorize(): bool
    {
        return true;
    }
}
