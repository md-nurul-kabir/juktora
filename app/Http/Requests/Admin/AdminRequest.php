<?php

namespace App\Http\Requests\Admin;

use App\Support\Localized;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Spatie\LaravelData\Data;

/**
 * Base admin request: authorises through the module policy, makes every field
 * "sometimes" on PUT/PATCH (partial updates) and builds the module DTO from the
 * normalised input of the fields that were actually sent.
 */
abstract class AdminRequest extends FormRequest
{
    /** @return class-string model class used for policy checks */
    abstract protected function model(): string;

    abstract protected function baseRules(): array;

    /** @return array<string, callable> field => fn() normalised value */
    abstract protected function normalizers(): array;

    /** @return class-string<Data> */
    abstract protected function dataClass(): string;

    public function authorize(): bool
    {
        return Gate::allows($this->isUpdate() ? 'update' : 'create', $this->model());
    }

    public function isUpdate(): bool
    {
        return in_array($this->method(), ['PUT', 'PATCH'], true);
    }

    public function rules(): array
    {
        $rules = $this->baseRules();
        if (! $this->isUpdate()) {
            return $rules;
        }

        foreach ($rules as $key => $rule) {
            if (str_contains($key, '.') && ! $this->has(strtok($key, '.'))) {
                unset($rules[$key]); // nested rules only apply when their field is sent

                continue;
            }
            if (! str_contains($key, '.')) {
                $rule = is_array($rule) ? $rule : explode('|', $rule);
                $rules[$key] = ['sometimes', ...array_values(array_filter($rule, fn ($r) => $r !== 'required'))];
            }
        }

        return $rules;
    }

    public function toData(): mixed
    {
        $values = [];
        foreach ($this->normalizers() as $field => $normalize) {
            if (! $this->isUpdate() || $this->has($field)) {
                $values[$field] = $normalize();
            }
        }

        return ($this->dataClass())::from($values);
    }

    protected function text(string $field): array
    {
        return Localized::clean($this->input($field));
    }

    protected function html(string $field): array
    {
        return Localized::clean($this->input($field), html: true);
    }

    protected function nullableString(string $field): ?string
    {
        $value = trim((string) $this->input($field, ''));

        return $value === '' ? null : $value;
    }
}
