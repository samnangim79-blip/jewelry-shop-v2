<?php

namespace App\Livewire\Admin\Goldsmiths;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\Goldsmith;

class Index extends CrudComponent
{
    protected function modelClass(): string { return Goldsmith::class; }
    protected function permissionPrefix(): string { return 'goldsmith'; }
    protected function searchableFields(): array { return ['name','phone']; }
    protected function title(): string { return __('admin.goldsmiths'); }
    protected function singular(): string { return 'Goldsmith'; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'name', 'label' => __('admin.name')],
            ['name' => 'phone', 'label' => __('admin.phone')],
            ['name' => 'skill_type', 'label' => 'Skill'],
            ['name' => 'commission_rate', 'label' => 'Commission %', 'type' => 'number', 'decimals' => 2],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'badge',
                'map' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')],
                'classes' => ['active' => 'bg-success', 'inactive' => 'bg-secondary']],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'name', 'label' => __('admin.name'), 'required' => true],
            ['name' => 'phone', 'label' => __('admin.phone')],
            ['name' => 'skill_type', 'label' => 'Skill', 'type' => 'select', 'default' => 'making',
                'options' => collect(Goldsmith::SKILLS)->mapWithKeys(fn ($s) => [$s => ucfirst(str_replace('_',' ',$s))])->all()],
            ['name' => 'commission_rate', 'label' => 'Commission %', 'type' => 'number'],
            ['name' => 'address', 'label' => __('admin.address'), 'type' => 'textarea', 'col' => 12],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'active',
                'options' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')]],
        ];
    }

    protected function validationRules(): array
    {
        return [
            'form.name'  => 'required|string|max:255',
            'form.phone' => 'nullable|string|max:50',
            'form.skill_type' => 'required|in:' . implode(',', Goldsmith::SKILLS),
            'form.commission_rate' => 'nullable|numeric',
            'form.address' => 'nullable|string',
            'form.status' => 'required|in:active,inactive',
        ];
    }
}
