<?php

namespace App\Livewire\Admin\CashAccounts;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\Branch;
use App\Models\CashAccount;

class Index extends CrudComponent
{
    protected function modelClass(): string { return CashAccount::class; }
    protected function permissionPrefix(): string { return 'cash_account'; }
    protected function searchableFields(): array { return ['name','currency']; }
    protected function title(): string { return __('admin.cash_accounts'); }
    protected function singular(): string { return 'Cash Account'; }
    protected function relations(): array { return ['branch:id,name']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'name', 'label' => __('admin.name')],
            ['name' => 'account_type', 'label' => __('admin.type')],
            ['name' => 'branch', 'label' => __('admin.branch'), 'type' => 'relation', 'relation' => 'branch'],
            ['name' => 'currency', 'label' => __('admin.currency')],
            ['name' => 'opening_balance', 'label' => 'Opening Bal.', 'type' => 'money'],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'badge',
                'map' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')],
                'classes' => ['active' => 'bg-success', 'inactive' => 'bg-secondary']],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'name', 'label' => __('admin.name'), 'required' => true],
            ['name' => 'account_type', 'label' => __('admin.type'), 'type' => 'select', 'required' => true, 'default' => 'cash',
                'options' => collect(CashAccount::TYPES)->mapWithKeys(fn ($t) => [$t => ucfirst(str_replace('_',' ', $t))])->all()],
            ['name' => 'branch_id', 'label' => __('admin.branch'), 'type' => 'select',
                'options' => Branch::query()->pluck('name','id')->all()],
            ['name' => 'currency', 'label' => __('admin.currency'), 'default' => 'USD'],
            ['name' => 'opening_balance', 'label' => 'Opening Bal.', 'type' => 'number', 'default' => 0],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'active',
                'options' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')]],
        ];
    }

    protected function validationRules(): array
    {
        return [
            'form.name' => 'required|string|max:255',
            'form.account_type' => 'required|in:' . implode(',', CashAccount::TYPES),
            'form.branch_id' => 'nullable|exists:branches,id',
            'form.currency' => 'required|string|max:10',
            'form.opening_balance' => 'nullable|numeric',
            'form.status' => 'required|in:active,inactive',
        ];
    }
}
