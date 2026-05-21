<?php

namespace App\Livewire\Admin\Purities;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\MetalType;
use App\Models\Purity;

class Index extends CrudComponent
{
    protected function modelClass(): string { return Purity::class; }
    protected function permissionPrefix(): string { return 'purity'; }
    protected function searchableFields(): array { return ['name','code']; }
    protected function title(): string { return __('admin.purities'); }
    protected function singular(): string { return 'Purity'; }
    protected function relations(): array { return ['metalType:id,name']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'name', 'label' => __('admin.name')],
            ['name' => 'code', 'label' => __('admin.code')],
            ['name' => 'metalType', 'label' => 'Metal Type', 'type' => 'relation', 'relation' => 'metalType'],
            ['name' => 'purity_percent', 'label' => '% Purity', 'type' => 'number', 'decimals' => 4],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'badge',
                'map' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')],
                'classes' => ['active' => 'bg-success', 'inactive' => 'bg-secondary']],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'metal_type_id', 'label' => 'Metal Type', 'type' => 'select', 'required' => true,
                'options' => MetalType::query()->pluck('name','id')->all()],
            ['name' => 'name', 'label' => __('admin.name'), 'required' => true],
            ['name' => 'code', 'label' => __('admin.code'), 'required' => true],
            ['name' => 'purity_percent', 'label' => '% Purity', 'type' => 'number'],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'active',
                'options' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')]],
        ];
    }

    protected function validationRules(): array
    {
        return [
            'form.metal_type_id' => 'required|exists:metal_types,id',
            'form.name' => 'required|string|max:255',
            'form.code' => 'required|string|max:50',
            'form.purity_percent' => 'nullable|numeric',
            'form.status' => 'required|in:active,inactive',
        ];
    }
}
