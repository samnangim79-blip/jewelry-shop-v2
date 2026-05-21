<?php

namespace App\Livewire\Admin\Companies;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\Company;

class Index extends CrudComponent
{
    protected function modelClass(): string { return Company::class; }
    protected function permissionPrefix(): string { return 'company'; }
    protected function searchableFields(): array { return ['name','code','email','phone']; }
    protected function title(): string { return __('admin.companies'); }
    protected function singular(): string { return __('admin.company'); }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'name', 'label' => __('admin.name')],
            ['name' => 'code', 'label' => __('admin.code')],
            ['name' => 'phone', 'label' => __('admin.phone')],
            ['name' => 'email', 'label' => __('admin.email')],
            ['name' => 'currency', 'label' => __('admin.currency')],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'badge',
                'map' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')],
                'classes' => ['active' => 'bg-success', 'inactive' => 'bg-secondary']],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'name', 'label' => __('admin.name'), 'required' => true],
            ['name' => 'code', 'label' => __('admin.code'), 'required' => true],
            ['name' => 'owner_name', 'label' => 'Owner Name'],
            ['name' => 'phone', 'label' => __('admin.phone')],
            ['name' => 'email', 'label' => __('admin.email'), 'type' => 'email'],
            ['name' => 'website', 'label' => 'Website'],
            ['name' => 'tax_no', 'label' => 'Tax No'],
            ['name' => 'currency', 'label' => __('admin.currency'), 'default' => 'USD'],
            ['name' => 'address', 'label' => __('admin.address'), 'type' => 'textarea', 'col' => 12],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'active',
                'options' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')]],
        ];
    }

    protected function validationRules(): array
    {
        $id = $this->editingId;
        return [
            'form.name'     => 'required|string|max:255',
            'form.code'     => 'required|string|max:50|unique:companies,code,' . ($id ?? 'NULL'),
            'form.email'    => 'nullable|email|max:255',
            'form.phone'    => 'nullable|string|max:50',
            'form.website'  => 'nullable|string|max:255',
            'form.tax_no'   => 'nullable|string|max:50',
            'form.currency' => 'required|string|max:10',
            'form.address'  => 'nullable|string',
            'form.status'   => 'required|in:active,inactive',
            'form.owner_name'=> 'nullable|string|max:255',
        ];
    }
}
