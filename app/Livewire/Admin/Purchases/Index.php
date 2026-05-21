<?php

namespace App\Livewire\Admin\Purchases;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\Branch;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Warehouse;

class Index extends CrudComponent
{
    protected function modelClass(): string { return Purchase::class; }
    protected function permissionPrefix(): string { return 'purchase'; }
    protected function searchableFields(): array { return ['purchase_no']; }
    protected function title(): string { return __('admin.purchases'); }
    protected function singular(): string { return 'Purchase'; }
    protected function relations(): array { return ['supplier:id,name','branch:id,name']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'purchase_no', 'label' => 'No.'],
            ['name' => 'purchase_date', 'label' => __('admin.date'), 'type' => 'date'],
            ['name' => 'supplier', 'label' => 'Supplier', 'type' => 'relation', 'relation' => 'supplier'],
            ['name' => 'branch', 'label' => __('admin.branch'), 'type' => 'relation', 'relation' => 'branch'],
            ['name' => 'grand_total', 'label' => 'Total', 'type' => 'money'],
            ['name' => 'paid_amount', 'label' => 'Paid', 'type' => 'money'],
            ['name' => 'due_amount', 'label' => 'Due', 'type' => 'money'],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'badge',
                'map' => ['draft' => 'Draft', 'received' => 'Received', 'cancelled' => 'Cancelled'],
                'classes' => ['draft' => 'bg-warning text-dark', 'received' => 'bg-success', 'cancelled' => 'bg-danger']],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'purchase_no', 'label' => 'No.', 'required' => true, 'default' => 'PUR-' . now()->format('YmdHis')],
            ['name' => 'purchase_date', 'label' => __('admin.date'), 'type' => 'date', 'required' => true,
                'default' => now()->toDateString()],
            ['name' => 'supplier_id', 'label' => 'Supplier', 'type' => 'select', 'required' => true,
                'options' => Supplier::query()->pluck('name','id')->all()],
            ['name' => 'branch_id', 'label' => __('admin.branch'), 'type' => 'select', 'required' => true,
                'options' => Branch::query()->pluck('name','id')->all()],
            ['name' => 'warehouse_id', 'label' => __('admin.warehouse'), 'type' => 'select',
                'options' => Warehouse::query()->pluck('name','id')->all()],
            ['name' => 'purchase_type', 'label' => __('admin.type'), 'type' => 'select', 'default' => 'standard',
                'options' => ['standard' => 'Standard','return' => 'Return']],
            ['name' => 'subtotal', 'label' => 'Subtotal', 'type' => 'number', 'default' => 0],
            ['name' => 'discount', 'label' => 'Discount', 'type' => 'number', 'default' => 0],
            ['name' => 'tax', 'label' => 'Tax', 'type' => 'number', 'default' => 0],
            ['name' => 'grand_total', 'label' => 'Grand Total', 'type' => 'number', 'required' => true],
            ['name' => 'paid_amount', 'label' => 'Paid', 'type' => 'number', 'default' => 0],
            ['name' => 'due_amount', 'label' => 'Due', 'type' => 'number', 'default' => 0],
            ['name' => 'payment_status', 'label' => 'Payment', 'type' => 'select', 'default' => 'unpaid',
                'options' => ['unpaid' => 'Unpaid','partial' => 'Partial','paid' => 'Paid']],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'draft',
                'options' => collect(Purchase::STATUSES)->mapWithKeys(fn ($s) => [$s => ucfirst($s)])->all()],
        ];
    }

    protected function validationRules(): array
    {
        return [
            'form.purchase_no' => 'required|string|max:50',
            'form.purchase_date' => 'required|date',
            'form.supplier_id' => 'required|exists:suppliers,id',
            'form.branch_id' => 'required|exists:branches,id',
            'form.warehouse_id' => 'nullable|exists:warehouses,id',
            'form.purchase_type' => 'required|in:standard,return',
            'form.subtotal' => 'nullable|numeric',
            'form.discount' => 'nullable|numeric',
            'form.tax' => 'nullable|numeric',
            'form.grand_total' => 'required|numeric',
            'form.paid_amount' => 'nullable|numeric',
            'form.due_amount' => 'nullable|numeric',
            'form.payment_status' => 'required|in:unpaid,partial,paid',
            'form.status' => 'required|in:' . implode(',', Purchase::STATUSES),
        ];
    }

    protected function beforeSave(array $data): array
    {
        $data['created_by'] = $data['created_by'] ?? auth()->id();
        return $data;
    }
}
