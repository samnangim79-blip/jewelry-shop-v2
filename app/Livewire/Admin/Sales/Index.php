<?php

namespace App\Livewire\Admin\Sales;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\Sale;

class Index extends CrudComponent
{
    protected function modelClass(): string { return Sale::class; }
    protected function permissionPrefix(): string { return 'sale'; }
    protected function searchableFields(): array { return ['sale_no','note']; }
    protected function title(): string { return __('admin.sales_list'); }
    protected function singular(): string { return 'Sale'; }
    protected function relations(): array { return ['customer:id,name','branch:id,name']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'sale_no', 'label' => 'No.'],
            ['name' => 'sale_date', 'label' => __('admin.date'), 'type' => 'datetime'],
            ['name' => 'customer', 'label' => 'Customer', 'type' => 'relation', 'relation' => 'customer'],
            ['name' => 'branch', 'label' => __('admin.branch'), 'type' => 'relation', 'relation' => 'branch'],
            ['name' => 'grand_total', 'label' => 'Total', 'type' => 'money'],
            ['name' => 'paid_amount', 'label' => 'Paid', 'type' => 'money'],
            ['name' => 'due_amount', 'label' => 'Due', 'type' => 'money'],
            ['name' => 'sale_status', 'label' => __('admin.status'), 'type' => 'badge',
                'map' => ['completed' => 'Completed', 'pending' => 'Pending', 'cancelled' => 'Cancelled', 'returned' => 'Returned'],
                'classes' => ['completed' => 'bg-success', 'pending' => 'bg-warning text-dark',
                              'cancelled' => 'bg-danger', 'returned' => 'bg-secondary']],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'sale_no', 'label' => 'No.', 'required' => true, 'default' => 'SAL-' . now()->format('YmdHis')],
            ['name' => 'sale_date', 'label' => __('admin.date'), 'type' => 'datetime', 'required' => true,
                'default' => now()->format('Y-m-d H:i')],
            ['name' => 'customer_id', 'label' => 'Customer', 'type' => 'select',
                'options' => Customer::query()->pluck('name','id')->all()],
            ['name' => 'branch_id', 'label' => __('admin.branch'), 'type' => 'select', 'required' => true,
                'options' => Branch::query()->pluck('name','id')->all()],
            ['name' => 'sale_type', 'label' => __('admin.type'), 'type' => 'select', 'default' => 'standard',
                'options' => ['standard' => 'Standard','installment' => 'Installment','exchange' => 'Exchange']],
            ['name' => 'subtotal', 'label' => 'Subtotal', 'type' => 'number', 'default' => 0],
            ['name' => 'making_charge_total', 'label' => 'Making Charges', 'type' => 'number', 'default' => 0],
            ['name' => 'stone_charge_total', 'label' => 'Stone Charges', 'type' => 'number', 'default' => 0],
            ['name' => 'discount', 'label' => 'Discount', 'type' => 'number', 'default' => 0],
            ['name' => 'tax', 'label' => 'Tax', 'type' => 'number', 'default' => 0],
            ['name' => 'grand_total', 'label' => 'Grand Total', 'type' => 'number', 'required' => true],
            ['name' => 'paid_amount', 'label' => 'Paid', 'type' => 'number', 'default' => 0],
            ['name' => 'due_amount', 'label' => 'Due', 'type' => 'number', 'default' => 0],
            ['name' => 'change_amount', 'label' => 'Change', 'type' => 'number', 'default' => 0],
            ['name' => 'payment_status', 'label' => 'Payment', 'type' => 'select', 'default' => 'unpaid',
                'options' => ['unpaid' => 'Unpaid','partial' => 'Partial','paid' => 'Paid']],
            ['name' => 'sale_status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'completed',
                'options' => ['pending' => 'Pending','completed' => 'Completed','cancelled' => 'Cancelled','returned' => 'Returned']],
            ['name' => 'note', 'label' => 'Note', 'type' => 'textarea', 'col' => 12],
        ];
    }

    protected function validationRules(): array
    {
        return [
            'form.sale_no' => 'required|string|max:50',
            'form.sale_date' => 'required|date',
            'form.customer_id' => 'nullable|exists:customers,id',
            'form.branch_id' => 'required|exists:branches,id',
            'form.sale_type' => 'required|in:standard,installment,exchange',
            'form.subtotal' => 'nullable|numeric',
            'form.making_charge_total' => 'nullable|numeric',
            'form.stone_charge_total' => 'nullable|numeric',
            'form.discount' => 'nullable|numeric',
            'form.tax' => 'nullable|numeric',
            'form.grand_total' => 'required|numeric',
            'form.paid_amount' => 'nullable|numeric',
            'form.due_amount' => 'nullable|numeric',
            'form.change_amount' => 'nullable|numeric',
            'form.payment_status' => 'required|in:unpaid,partial,paid',
            'form.sale_status' => 'required|in:pending,completed,cancelled,returned',
            'form.note' => 'nullable|string',
        ];
    }

    protected function beforeSave(array $data): array
    {
        $data['created_by'] = $data['created_by'] ?? auth()->id();
        return $data;
    }
}
