<?php

namespace App\Livewire\Admin\ExpenseCategories;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\ExpenseCategory;

class Index extends CrudComponent
{
    protected function modelClass(): string { return ExpenseCategory::class; }
    protected function permissionPrefix(): string { return 'expense_category'; }
    protected function searchableFields(): array { return ['name']; }
    protected function title(): string { return __('admin.expense_categories'); }
    protected function singular(): string { return 'Expense Category'; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'name', 'label' => __('admin.name')],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'badge',
                'map' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')],
                'classes' => ['active' => 'bg-success', 'inactive' => 'bg-secondary']],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'name', 'label' => __('admin.name'), 'required' => true],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'active',
                'options' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')]],
        ];
    }

    protected function validationRules(): array
    {
        return [
            'form.name' => 'required|string|max:255',
            'form.status' => 'required|in:active,inactive',
        ];
    }
}
