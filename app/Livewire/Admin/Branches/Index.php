<?php

namespace App\Livewire\Admin\Branches;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\Branch;
use App\Models\Company;

class Index extends CrudComponent
{
    protected function modelClass(): string { return Branch::class; }
    protected function permissionPrefix(): string { return 'branch'; }
    protected function searchableFields(): array { return ['name','code','phone','email']; }
    protected function title(): string { return __('admin.branches'); }
    protected function singular(): string { return __('admin.branch'); }
    protected function relations(): array { return ['company:id,name']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'name', 'label' => __('admin.name')],
            ['name' => 'code', 'label' => __('admin.code')],
            ['name' => 'company', 'label' => __('admin.company'), 'type' => 'relation', 'relation' => 'company'],
            ['name' => 'phone', 'label' => __('admin.phone')],
            ['name' => 'is_main', 'label' => 'Main', 'type' => 'boolean'],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'badge',
                'map' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')],
                'classes' => ['active' => 'bg-success', 'inactive' => 'bg-secondary']],
        ];
    }

    protected function formFields(): array
    {
        $companies = Company::query()->pluck('name', 'id')->all();
        $defaultCompany = auth()->user()?->company_id ?? array_key_first($companies);
        return [
            ['name' => 'company_id', 'label' => __('admin.company'), 'type' => 'select', 'required' => true,
                'options' => $companies, 'default' => $defaultCompany],
            ['name' => 'name', 'label' => __('admin.name'), 'required' => true],
            ['name' => 'code', 'label' => __('admin.code'), 'required' => true],
            ['name' => 'phone', 'label' => __('admin.phone')],
            ['name' => 'email', 'label' => __('admin.email'), 'type' => 'email'],
            ['name' => 'address', 'label' => __('admin.address'), 'type' => 'textarea', 'col' => 12],
            ['name' => 'is_main', 'label' => 'Main Branch', 'type' => 'checkbox', 'help' => 'Is this the main branch?'],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'active',
                'options' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')]],
        ];
    }

    protected function validationRules(): array
    {
        $id = $this->editingId;
        return [
            'form.company_id' => 'required|exists:companies,id',
            'form.name'       => 'required|string|max:255',
            'form.code'       => 'required|string|max:50|unique:branches,code,' . ($id ?? 'NULL') . ',id,company_id,' . ($this->form['company_id'] ?? ''),
            'form.phone'      => 'nullable|string|max:50',
            'form.email'      => 'nullable|email|max:255',
            'form.address'    => 'nullable|string',
            'form.is_main'    => 'boolean',
            'form.status'     => 'required|in:active,inactive',
        ];
    }

    protected function beforeSave(array $data): array
    {
        $data['is_main'] = (bool) ($data['is_main'] ?? false);
        return $data;
    }
}
