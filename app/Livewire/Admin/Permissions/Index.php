<?php

namespace App\Livewire\Admin\Permissions;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\Permission;

class Index extends CrudComponent
{
    protected function modelClass(): string { return Permission::class; }
    protected function permissionPrefix(): string { return 'permission'; }
    protected function searchableFields(): array { return ['module','name','slug']; }
    protected function title(): string { return __('admin.permissions'); }
    protected function singular(): string { return 'Permission'; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'module', 'label' => 'Module'],
            ['name' => 'name', 'label' => __('admin.name')],
            ['name' => 'slug', 'label' => __('admin.slug')],
            ['name' => 'description', 'label' => __('admin.description')],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'module', 'label' => 'Module', 'required' => true],
            ['name' => 'name', 'label' => __('admin.name'), 'required' => true],
            ['name' => 'slug', 'label' => __('admin.slug'), 'required' => true,
                'placeholder' => 'e.g. user.create'],
            ['name' => 'description', 'label' => __('admin.description'), 'type' => 'textarea', 'col' => 12],
        ];
    }

    protected function validationRules(): array
    {
        $id = $this->editingId;
        return [
            'form.module' => 'required|string|max:100',
            'form.name'   => 'required|string|max:255',
            'form.slug'   => 'required|string|max:100|unique:permissions,slug,' . ($id ?? 'NULL'),
            'form.description' => 'nullable|string',
        ];
    }
}
