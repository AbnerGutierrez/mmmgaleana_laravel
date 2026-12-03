<?php

namespace App\Http\Requests;

use App\Support\ChurchContent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChurchContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isSuperAdmin();
    }

    public function rules(): array
    {
        $kind = $this->route()->getController()->kind();
        [, , $fields] = ChurchContent::get($kind);
        $rules = [];
        foreach ($fields as $name => [, $type]) {
            $rules[$name] = match ($type) {
                'file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
                'textarea' => ['required', 'string', 'max:10000'],
                'email' => ['required', 'email', 'max:255'],
                'url' => ['nullable', 'url:http,https', 'max:255'],
                'tel' => ['required', 'regex:/^[0-9]{8,15}$/'],
                'time' => ['required', 'date_format:H:i'],
                'number' => ['required', 'integer', 'min:0', 'max:10000'],
                'checkbox' => ['required', 'boolean'],
                'day' => ['required', Rule::in(['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'])],
                default => [$name === 'image_alt' ? 'nullable' : 'required', 'string', 'max:255'],
            };
        }
        if (isset($rules['image_alt'])) {
            $rules['image_alt'][] = 'required_with:image';
        }
        if (isset($rules['ends_at'])) {
            $rules['ends_at'][] = 'after:starts_at';
        }
        $rules['key'] = ['prohibited'];

        return $rules;
    }
}
