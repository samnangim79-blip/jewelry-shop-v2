<?php

namespace App\Livewire\Admin\MetalTypes;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\MetalType;

class Index extends CrudComponent
{
    protected function modelClass(): string { return MetalType::class; }
    protected function permissionPrefix(): string { return 'metal_type'; }
    protected function searchableFields(): array { return ['name','code']; }
    protected function title(): string { return __('admin.metal_types'); }
    protected function singular(): string { return 'Metal Type'; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'name', 'label' => __('admin.name')],
            ['name' => 'code', 'label' => __('admin.code')],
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
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'active',
                'options' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')]],
        ];
    }

    protected function validationRules(): array
    {
        return [
            'form.name' => 'required|string|max:255',
            'form.code' => 'required|string|max:50',
            'form.status' => 'required|in:active,inactive',
        ];
    }
}
