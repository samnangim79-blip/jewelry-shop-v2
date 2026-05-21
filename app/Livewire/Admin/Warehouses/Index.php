<?php

namespace App\Livewire\Admin\Warehouses;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\Branch;
use App\Models\Warehouse;

class Index extends CrudComponent
{
    protected function modelClass(): string { return Warehouse::class; }
    protected function permissionPrefix(): string { return 'warehouse'; }
    protected function searchableFields(): array { return ['name','code']; }
    protected function title(): string { return __('admin.warehouses'); }
    protected function singular(): string { return __('admin.warehouse'); }
    protected function relations(): array { return ['branch:id,name']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'name', 'label' => __('admin.name')],
            ['name' => 'code', 'label' => __('admin.code')],
            ['name' => 'branch', 'label' => __('admin.branch'), 'type' => 'relation', 'relation' => 'branch'],
            ['name' => 'warehouse_type', 'label' => __('admin.type')],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'badge',
                'map' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')],
                'classes' => ['active' => 'bg-success', 'inactive' => 'bg-secondary']],
        ];
    }

    protected function formFields(): array
    {
        $branches = Branch::query()->pluck('name', 'id')->all();
        $defaultCompany = auth()->user()?->company_id ?? 1;
        return [
            ['name' => 'company_id', 'label' => __('admin.company'), 'default' => $defaultCompany,
                'type' => 'select', 'options' => \App\Models\Company::query()->pluck('name','id')->all(), 'required' => true],
            ['name' => 'branch_id', 'label' => __('admin.branch'), 'type' => 'select', 'options' => $branches, 'required' => true],
            ['name' => 'name', 'label' => __('admin.name'), 'required' => true],
            ['name' => 'code', 'label' => __('admin.code'), 'required' => true],
            ['name' => 'warehouse_type', 'label' => __('admin.type'), 'type' => 'select', 'default' => 'storage',
                'options' => collect(Warehouse::TYPES)->mapWithKeys(fn ($t) => [$t => ucfirst($t)])->all()],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'active',
                'options' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')]],
        ];
    }

    protected function validationRules(): array
    {
        $id = $this->editingId;
        return [
            'form.company_id'    => 'required|exists:companies,id',
            'form.branch_id'     => 'required|exists:branches,id',
            'form.name'          => 'required|string|max:255',
            'form.code'          => 'required|string|max:50|unique:warehouses,code,' . ($id ?? 'NULL') . ',id,branch_id,' . ($this->form['branch_id'] ?? ''),
            'form.warehouse_type'=> 'required|in:' . implode(',', Warehouse::TYPES),
            'form.status'        => 'required|in:active,inactive',
        ];
    }
}
