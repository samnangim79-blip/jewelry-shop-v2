<?php

namespace App\Livewire\Admin\Suppliers;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\Supplier;

class Index extends CrudComponent
{
    protected function modelClass(): string { return Supplier::class; }
    protected function permissionPrefix(): string { return 'supplier'; }
    protected function searchableFields(): array { return ['supplier_code','name','phone','email']; }
    protected function title(): string { return __('admin.suppliers'); }
    protected function singular(): string { return 'Supplier'; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'supplier_code', 'label' => __('admin.code')],
            ['name' => 'name', 'label' => __('admin.name')],
            ['name' => 'phone', 'label' => __('admin.phone')],
            ['name' => 'supplier_type', 'label' => __('admin.type')],
            ['name' => 'opening_balance', 'label' => 'Balance', 'type' => 'money'],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'badge',
                'map' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')],
                'classes' => ['active' => 'bg-success', 'inactive' => 'bg-secondary']],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'supplier_code', 'label' => __('admin.code'), 'required' => true],
            ['name' => 'name', 'label' => __('admin.name'), 'required' => true],
            ['name' => 'phone', 'label' => __('admin.phone')],
            ['name' => 'email', 'label' => __('admin.email'), 'type' => 'email'],
            ['name' => 'supplier_type', 'label' => __('admin.type'), 'type' => 'select', 'default' => 'other',
                'options' => collect(Supplier::TYPES)->mapWithKeys(fn ($t) => [$t => ucfirst($t)])->all()],
            ['name' => 'opening_balance', 'label' => 'Opening Bal.', 'type' => 'number', 'default' => 0],
            ['name' => 'credit_limit', 'label' => 'Credit Limit', 'type' => 'number'],
            ['name' => 'address', 'label' => __('admin.address'), 'type' => 'textarea', 'col' => 12],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'active',
                'options' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')]],
        ];
    }

    protected function validationRules(): array
    {
        return [
            'form.supplier_code' => 'required|string|max:50',
            'form.name'          => 'required|string|max:255',
            'form.phone'         => 'nullable|string|max:50',
            'form.email'         => 'nullable|email|max:255',
            'form.supplier_type' => 'required|in:' . implode(',', Supplier::TYPES),
            'form.opening_balance' => 'nullable|numeric',
            'form.credit_limit'    => 'nullable|numeric',
            'form.address'       => 'nullable|string',
            'form.status'        => 'required|in:active,inactive',
        ];
    }
}
