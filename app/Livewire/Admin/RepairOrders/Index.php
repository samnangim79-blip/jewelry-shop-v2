<?php

namespace App\Livewire\Admin\RepairOrders;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\Customer;
use App\Models\Goldsmith;
use App\Models\RepairOrder;

class Index extends CrudComponent
{
    protected function modelClass(): string { return RepairOrder::class; }
    protected function permissionPrefix(): string { return 'repair'; }
    protected function searchableFields(): array { return ['repair_no','item_description','note']; }
    protected function title(): string { return __('admin.repair_orders'); }
    protected function singular(): string { return 'Repair Order'; }
    protected function relations(): array { return ['customer:id,name','goldsmith:id,name']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'repair_no', 'label' => 'No.'],
            ['name' => 'received_date', 'label' => 'Received', 'type' => 'date'],
            ['name' => 'customer', 'label' => 'Customer', 'type' => 'relation', 'relation' => 'customer'],
            ['name' => 'goldsmith', 'label' => 'Goldsmith', 'type' => 'relation', 'relation' => 'goldsmith'],
            ['name' => 'final_cost', 'label' => 'Cost', 'type' => 'money'],
            ['name' => 'repair_status', 'label' => __('admin.status'), 'type' => 'badge',
                'map' => ['received' => 'Received','in_progress' => 'In Progress','completed' => 'Completed','delivered' => 'Delivered','cancelled' => 'Cancelled'],
                'classes' => ['received' => 'bg-info text-dark','in_progress' => 'bg-warning text-dark',
                              'completed' => 'bg-primary','delivered' => 'bg-success','cancelled' => 'bg-secondary']],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'repair_no', 'label' => 'No.', 'required' => true, 'default' => 'REP-' . now()->format('YmdHis')],
            ['name' => 'customer_id', 'label' => 'Customer', 'type' => 'select', 'required' => true,
                'options' => Customer::query()->pluck('name','id')->all()],
            ['name' => 'goldsmith_id', 'label' => 'Goldsmith', 'type' => 'select',
                'options' => Goldsmith::query()->pluck('name','id')->all()],
            ['name' => 'item_description', 'label' => 'Item', 'type' => 'textarea', 'col' => 12, 'required' => true],
            ['name' => 'received_date', 'label' => 'Received', 'type' => 'date', 'required' => true,
                'default' => now()->toDateString()],
            ['name' => 'expected_return_date', 'label' => 'Expected Return', 'type' => 'date'],
            ['name' => 'estimated_cost', 'label' => 'Estimated Cost', 'type' => 'number'],
            ['name' => 'final_cost', 'label' => 'Final Cost', 'type' => 'number'],
            ['name' => 'paid_amount', 'label' => 'Paid', 'type' => 'number', 'default' => 0],
            ['name' => 'due_amount', 'label' => 'Due', 'type' => 'number', 'default' => 0],
            ['name' => 'repair_status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'received',
                'options' => ['received' => 'Received','in_progress' => 'In Progress','completed' => 'Completed','delivered' => 'Delivered','cancelled' => 'Cancelled']],
            ['name' => 'payment_status', 'label' => 'Payment', 'type' => 'select', 'default' => 'unpaid',
                'options' => ['unpaid' => 'Unpaid','partial' => 'Partial','paid' => 'Paid']],
            ['name' => 'note', 'label' => 'Note', 'type' => 'textarea', 'col' => 12],
        ];
    }

    protected function validationRules(): array
    {
        return [
            'form.repair_no' => 'required|string|max:50',
            'form.customer_id' => 'required|exists:customers,id',
            'form.goldsmith_id' => 'nullable|exists:goldsmiths,id',
            'form.item_description' => 'required|string',
            'form.received_date' => 'required|date',
            'form.expected_return_date' => 'nullable|date',
            'form.estimated_cost' => 'nullable|numeric',
            'form.final_cost' => 'nullable|numeric',
            'form.paid_amount' => 'nullable|numeric',
            'form.due_amount' => 'nullable|numeric',
            'form.repair_status' => 'required|in:received,in_progress,completed,delivered,cancelled',
            'form.payment_status' => 'required|in:unpaid,partial,paid',
            'form.note' => 'nullable|string',
        ];
    }
}
