<?php

namespace App\Livewire\Admin\Gemstones;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\Gemstone;

class Index extends CrudComponent
{
    protected function modelClass(): string { return Gemstone::class; }
    protected function permissionPrefix(): string { return 'gemstone'; }
    protected function searchableFields(): array { return ['name','code','certificate_no']; }
    protected function title(): string { return __('admin.gemstones'); }
    protected function singular(): string { return 'Gemstone'; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'name', 'label' => __('admin.name')],
            ['name' => 'code', 'label' => __('admin.code')],
            ['name' => 'color', 'label' => 'Color'],
            ['name' => 'clarity', 'label' => 'Clarity'],
            ['name' => 'cut', 'label' => 'Cut'],
            ['name' => 'carat_weight', 'label' => 'Carat', 'type' => 'number', 'decimals' => 4],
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
            ['name' => 'color', 'label' => 'Color'],
            ['name' => 'clarity', 'label' => 'Clarity'],
            ['name' => 'cut', 'label' => 'Cut'],
            ['name' => 'carat_weight', 'label' => 'Carat Weight', 'type' => 'number'],
            ['name' => 'certificate_no', 'label' => 'Certificate No'],
            ['name' => 'certificate_file', 'label' => 'Certificate File'],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'active',
                'options' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')]],
        ];
    }

    protected function validationRules(): array
    {
        return [
            'form.name' => 'required|string|max:255',
            'form.code' => 'required|string|max:50',
            'form.color' => 'nullable|string|max:50',
            'form.clarity' => 'nullable|string|max:50',
            'form.cut' => 'nullable|string|max:50',
            'form.carat_weight' => 'nullable|numeric',
            'form.certificate_no' => 'nullable|string|max:100',
            'form.certificate_file' => 'nullable|string|max:255',
            'form.status' => 'required|in:active,inactive',
        ];
    }
}
