<?php

namespace App\Livewire\Admin\Settings;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\SystemSetting;

class Index extends CrudComponent
{
    protected function modelClass(): string { return SystemSetting::class; }
    protected function permissionPrefix(): string { return 'setting'; }
    protected function searchableFields(): array { return ['setting_key','group_name']; }
    protected function title(): string { return __('admin.settings'); }
    protected function singular(): string { return 'Setting'; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'group_name', 'label' => 'Group'],
            ['name' => 'setting_key', 'label' => 'Key'],
            ['name' => 'setting_type', 'label' => __('admin.type')],
            ['name' => 'setting_value', 'label' => 'Value'],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'badge',
                'map' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')],
                'classes' => ['active' => 'bg-success', 'inactive' => 'bg-secondary']],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'group_name', 'label' => 'Group', 'default' => 'general'],
            ['name' => 'setting_key', 'label' => 'Key', 'required' => true],
            ['name' => 'setting_type', 'label' => __('admin.type'), 'type' => 'select', 'default' => 'string',
                'options' => ['string' => 'String','number' => 'Number','boolean' => 'Boolean','json' => 'JSON']],
            ['name' => 'setting_value', 'label' => 'Value', 'type' => 'textarea', 'col' => 12],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'active',
                'options' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')]],
        ];
    }

    protected function validationRules(): array
    {
        return [
            'form.group_name' => 'nullable|string|max:100',
            'form.setting_key' => 'required|string|max:100',
            'form.setting_type' => 'required|in:string,number,boolean,json',
            'form.setting_value' => 'nullable|string',
            'form.status' => 'required|in:active,inactive',
        ];
    }
}
