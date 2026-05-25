<?php

namespace App\Livewire\Admin\Expenses;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\Branch;
use App\Models\Expense;
use App\Models\ExpenseCategory;

class Index extends CrudComponent
{
    protected function modelClass(): string { return Expense::class; }
    protected function permissionPrefix(): string { return 'expense'; }
    protected function searchableFields(): array { return ['expense_no','note']; }
    protected function title(): string { return __('admin.expenses'); }
    protected function singular(): string { return 'Expense'; }
    protected function relations(): array { return ['category:id,name','branch:id,name']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'expense_no', 'label' => 'No.'],
            ['name' => 'expense_date', 'label' => __('admin.date'), 'type' => 'date'],
            ['name' => 'category', 'label' => 'Category', 'type' => 'relation', 'relation' => 'category'],
            ['name' => 'branch', 'label' => __('admin.branch'), 'type' => 'relation', 'relation' => 'branch'],
            ['name' => 'amount', 'label' => __('admin.amount'), 'type' => 'money'],
            ['name' => 'payment_method', 'label' => 'Method'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'expense_no', 'label' => 'No.', 'required' => true, 'default' => 'EXP-' . now()->format('YmdHis')],
            ['name' => 'expense_date', 'label' => __('admin.date'), 'type' => 'date', 'required' => true,
                'default' => now()->toDateString()],
            ['name' => 'expense_category_id', 'label' => 'Category', 'type' => 'select', 'required' => true,
                'options' => ExpenseCategory::query()->pluck('name','id')->all()],
            ['name' => 'branch_id', 'label' => __('admin.branch'), 'type' => 'select',
                'options' => Branch::query()->pluck('name','id')->all()],
            ['name' => 'amount', 'label' => __('admin.amount'), 'type' => 'number', 'required' => true],
            ['name' => 'payment_method', 'label' => 'Method', 'type' => 'select', 'default' => 'cash',
                'options' => ['cash' => 'Cash', 'bank' => 'Bank', 'mobile_wallet' => 'Mobile Wallet']],
            ['name' => 'note', 'label' => 'Note', 'type' => 'textarea', 'col' => 12],
        ];
    }

    protected function validationRules(): array
    {
        return [
            'form.expense_no' => 'required|string|max:50',
            'form.expense_date' => 'required|date',
            'form.expense_category_id' => 'required|exists:expense_categories,id',
            'form.branch_id' => 'nullable|exists:branches,id',
            'form.amount' => 'required|numeric',
            'form.payment_method' => 'required|in:cash,bank,mobile_wallet',
            'form.note' => 'nullable|string',
        ];
    }

    protected function beforeSave(array $data): array
    {
        $data['created_by'] = $data['created_by'] ?? auth()->id();
        return $data;
    }
}
