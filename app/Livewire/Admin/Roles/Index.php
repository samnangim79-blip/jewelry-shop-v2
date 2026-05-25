<?php

namespace App\Livewire\Admin\Roles;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\Permission;
use App\Models\Role;

class Index extends CrudComponent
{
    public array $selectedPermissions = [];

    protected function modelClass(): string { return Role::class; }
    protected function permissionPrefix(): string { return 'role'; }
    protected function searchableFields(): array { return ['name','slug']; }
    protected function title(): string { return __('admin.roles'); }
    protected function singular(): string { return __('admin.role', ['default' => 'Role']); }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'name', 'label' => __('admin.name')],
            ['name' => 'slug', 'label' => __('admin.slug')],
            ['name' => 'description', 'label' => __('admin.description')],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'badge',
                'map' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')],
                'classes' => ['active' => 'bg-success', 'inactive' => 'bg-secondary']],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'name', 'label' => __('admin.name'), 'required' => true],
            ['name' => 'slug', 'label' => __('admin.slug'), 'required' => true],
            ['name' => 'description', 'label' => __('admin.description'), 'type' => 'textarea', 'col' => 12],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'active',
                'options' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')]],
        ];
    }

    protected function validationRules(): array
    {
        $id = $this->editingId;
        return [
            'form.name'  => 'required|string|max:255',
            'form.slug'  => 'required|string|max:100|unique:roles,slug,' . ($id ?? 'NULL'),
            'form.description' => 'nullable|string',
            'form.status' => 'required|in:active,inactive',
        ];
    }

    public function openEdit(int $id): void
    {
        parent::openEdit($id);
        $role = Role::query()->find($id);
        $this->selectedPermissions = $role?->permissions()->pluck('permissions.id')->all() ?? [];
    }

    public function openCreate(): void
    {
        parent::openCreate();
        $this->selectedPermissions = [];
    }

    protected function afterSave($record, bool $isNew): void
    {
        $record->permissions()->sync($this->selectedPermissions);
    }

    protected function beforeSave(array $data): array
    {
        $data['company_id'] = $data['company_id'] ?? auth()->user()?->company_id;
        return $data;
    }

    public function render()
    {
        $view = parent::render();
        return $view->with([
            'allPermissions' => Permission::query()->orderBy('module')->orderBy('name')->get(),
            'permissionsByModule' => Permission::query()->orderBy('module')->orderBy('name')->get()->groupBy('module'),
        ]);
    }
}
