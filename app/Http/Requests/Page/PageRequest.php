<?php

namespace App\Http\Requests\Page;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $page = $this->route('page');

        return [
            'section_id' => [
                'required',
                'uuid',
                'exists:page_sections,id',
            ],

            'panel' => [
                'required',
                'string',
                'max:50',
            ],

            'parent_id' => [
                'nullable',
                'uuid',
                'exists:pages,id',
                Rule::notIn(
                    $page ? [$page->id] : []
                ),
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'route_name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'icon' => [
                'nullable',
                'string',
                'max:255',
            ],

            'badge_type' => [
                'nullable',
                'string',
                'max:255',
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],

            'is_ready' => [
                'nullable',
                'boolean',
            ],
        ];
    }
}
