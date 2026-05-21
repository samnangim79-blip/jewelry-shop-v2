<?php

namespace App\Livewire\Admin\SaleReturns;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\SaleReturn;

class Index extends CrudComponent
{
    protected function modelClass(): string { return SaleReturn::class; }
    protected function permissionPrefix(): string { return 'sale_return'; }
    protected function searchableFields(): array { return ['return_no','reason']; }
    protected function title(): string { return __('admin.sale_returns'); }
    protected function singular(): string { return 'Sale Return'; }
    protected function relations(): array { return ['sale:id,sale_no','customer:id,name']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'return_no', 'label' => 'No.'],
            ['name' => 'return_date', 'label' => __('admin.date'), 'type' => 'datetime'],
            ['name' => 'sale', 'label' => 'Sale', 'type' => 'relation', 'relation' => 'sale', 'field' => 'sale_no'],
            ['name' => 'customer', 'label' => 'Customer', 'type' => 'relation', 'relation' => 'customer'],
            ['name' => 'total_refund', 'label' => 'Refund', 'type' => 'money'],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'badge',
                'map' => ['pending' => 'Pending','approved' => 'Approved','rejected' => 'Rejected'],
                'classes' => ['pending' => 'bg-warning text-dark','approved' => 'bg-success','rejected' => 'bg-danger']],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'return_no', 'label' => 'No.', 'required' => true, 'default' => 'SR-' . now()->format('YmdHis')],
            ['name' => 'return_date', 'label' => __('admin.date'), 'type' => 'datetime', 'required' => true,
                'default' => now()->format('Y-m-d H:i')],
            ['name' => 'sale_id', 'label' => 'Sale', 'type' => 'select', 'required' => true,
                'options' => Sale::query()->orderByDesc('id')->limit(200)->pluck('sale_no','id')->all()],
            ['name' => 'customer_id', 'label' => 'Customer', 'type' => 'select',
                'options' => Customer::query()->pluck('name','id')->all()],
            ['name' => 'return_type', 'label' => __('admin.type'), 'type' => 'select', 'default' => 'full',
                'options' => ['full' => 'Full','partial' => 'Partial']],
            ['name' => 'total_refund', 'label' => 'Refund Total', 'type' => 'number', 'required' => true],
            ['name' => 'reason', 'label' => 'Reason', 'type' => 'textarea', 'col' => 12],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'pending',
                'options' => ['pending' => 'Pending','approved' => 'Approved','rejected' => 'Rejected']],
        ];
    }

    protected function validationRules(): array
    {
        return [
            'form.return_no' => 'required|string|max:50',
            'form.return_date' => 'required|date',
            'form.sale_id' => 'required|exists:sales,id',
            'form.customer_id' => 'nullable|exists:customers,id',
            'form.return_type' => 'required|in:full,partial',
            'form.total_refund' => 'required|numeric',
            'form.reason' => 'nullable|string',
            'form.status' => 'required|in:pending,approved,rejected',
        ];
    }

    protected function beforeSave(array $data): array
    {
        if (($data['status'] ?? null) === 'approved') {
            $data['approved_by'] = auth()->id();
        }
        return $data;
    }
}
