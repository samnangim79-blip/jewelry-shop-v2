<?php

namespace App\Livewire\Admin\Categories;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\JewelryCategory;

class Index extends CrudComponent
{
    protected function modelClass(): string { return JewelryCategory::class; }
    protected function permissionPrefix(): string { return 'category'; }
    protected function searchableFields(): array { return ['name','code']; }
    protected function title(): string { return __('admin.categories'); }
    protected function singular(): string { return 'Category'; }
    protected function relations(): array { return ['parent:id,name']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'name', 'label' => __('admin.name')],
            ['name' => 'code', 'label' => __('admin.code')],
            ['name' => 'parent', 'label' => 'Parent', 'type' => 'relation', 'relation' => 'parent'],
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
            ['name' => 'parent_id', 'label' => 'Parent', 'type' => 'select',
                'options' => JewelryCategory::query()
                    ->when($this->editingId, fn ($q) => $q->where('id', '!=', $this->editingId))
                    ->pluck('name', 'id')->all()],
            ['name' => 'description', 'label' => __('admin.description'), 'type' => 'textarea', 'col' => 12],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'active',
                'options' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')]],
        ];
    }

    protected function validationRules(): array
    {
        return [
            'form.name' => 'required|string|max:255',
            'form.code' => 'required|string|max:50',
            'form.parent_id' => 'nullable|exists:jewelry_categories,id',
            'form.description' => 'nullable|string',
            'form.status' => 'required|in:active,inactive',
        ];
    }
}
