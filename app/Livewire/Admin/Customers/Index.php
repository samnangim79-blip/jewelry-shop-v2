<?php

namespace App\Livewire\Admin\Customers;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\Customer;

class Index extends CrudComponent
{
    protected function modelClass(): string { return Customer::class; }
    protected function permissionPrefix(): string { return 'customer'; }
    protected function searchableFields(): array { return ['customer_code','name','phone','email']; }
    protected function title(): string { return __('admin.customers'); }
    protected function singular(): string { return 'Customer'; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'customer_code', 'label' => __('admin.code')],
            ['name' => 'name', 'label' => __('admin.name')],
            ['name' => 'phone', 'label' => __('admin.phone')],
            ['name' => 'customer_type', 'label' => __('admin.type')],
            ['name' => 'opening_balance', 'label' => 'Opening Bal.', 'type' => 'money'],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'badge',
                'map' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')],
                'classes' => ['active' => 'bg-success', 'inactive' => 'bg-secondary']],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'customer_code', 'label' => __('admin.code'), 'required' => true],
            ['name' => 'name', 'label' => __('admin.name'), 'required' => true],
            ['name' => 'phone', 'label' => __('admin.phone')],
            ['name' => 'email', 'label' => __('admin.email'), 'type' => 'email'],
            ['name' => 'gender', 'label' => 'Gender', 'type' => 'select',
                'options' => ['male' => 'Male', 'female' => 'Female']],
            ['name' => 'dob', 'label' => 'DOB', 'type' => 'date'],
            ['name' => 'customer_type', 'label' => __('admin.type'), 'type' => 'select', 'default' => 'regular',
                'options' => collect(Customer::TYPES)->mapWithKeys(fn ($t) => [$t => ucfirst(str_replace('_',' ', $t))])->all()],
            ['name' => 'opening_balance', 'label' => 'Opening Bal.', 'type' => 'number', 'default' => 0],
            ['name' => 'credit_limit', 'label' => 'Credit Limit', 'type' => 'number', 'default' => 0],
            ['name' => 'address', 'label' => __('admin.address'), 'type' => 'textarea', 'col' => 12],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'active',
                'options' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')]],
        ];
    }

    protected function validationRules(): array
    {
        $id = $this->editingId;
        return [
            'form.customer_code' => 'required|string|max:50',
            'form.name'          => 'required|string|max:255',
            'form.phone'         => 'nullable|string|max:50',
            'form.email'         => 'nullable|email|max:255',
            'form.gender'        => 'nullable|in:male,female',
            'form.dob'           => 'nullable|date',
            'form.customer_type' => 'required|in:' . implode(',', Customer::TYPES),
            'form.opening_balance' => 'nullable|numeric',
            'form.credit_limit'    => 'nullable|numeric',
            'form.address'       => 'nullable|string',
            'form.status'        => 'required|in:active,inactive',
        ];
    }
}
