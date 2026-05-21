<?php

namespace App\Livewire\Admin\CustomOrders;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\Customer;
use App\Models\CustomOrder;
use App\Models\Goldsmith;
use App\Models\MetalType;
use App\Models\Purity;

class Index extends CrudComponent
{
    protected function modelClass(): string { return CustomOrder::class; }
    protected function permissionPrefix(): string { return 'custom_order'; }
    protected function searchableFields(): array { return ['order_no','jewelry_type','design_description']; }
    protected function title(): string { return __('admin.custom_orders'); }
    protected function singular(): string { return 'Custom Order'; }
    protected function relations(): array { return ['customer:id,name','goldsmith:id,name']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'order_no', 'label' => 'No.'],
            ['name' => 'order_date', 'label' => __('admin.date'), 'type' => 'date'],
            ['name' => 'customer', 'label' => 'Customer', 'type' => 'relation', 'relation' => 'customer'],
            ['name' => 'jewelry_type', 'label' => 'Type'],
            ['name' => 'estimated_price', 'label' => 'Est. Price', 'type' => 'money'],
            ['name' => 'final_price', 'label' => 'Final Price', 'type' => 'money'],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'badge',
                'map' => ['quoted' => 'Quoted','in_progress' => 'In Progress','completed' => 'Completed','delivered' => 'Delivered','cancelled' => 'Cancelled'],
                'classes' => ['quoted' => 'bg-info text-dark','in_progress' => 'bg-warning text-dark',
                              'completed' => 'bg-primary','delivered' => 'bg-success','cancelled' => 'bg-secondary']],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'order_no', 'label' => 'No.', 'required' => true, 'default' => 'CO-' . now()->format('YmdHis')],
            ['name' => 'customer_id', 'label' => 'Customer', 'type' => 'select', 'required' => true,
                'options' => Customer::query()->pluck('name','id')->all()],
            ['name' => 'goldsmith_id', 'label' => 'Goldsmith', 'type' => 'select',
                'options' => Goldsmith::query()->pluck('name','id')->all()],
            ['name' => 'jewelry_type', 'label' => 'Type', 'required' => true],
            ['name' => 'metal_type_id', 'label' => 'Metal Type', 'type' => 'select',
                'options' => MetalType::query()->pluck('name','id')->all()],
            ['name' => 'purity_id', 'label' => 'Purity', 'type' => 'select',
                'options' => Purity::query()->pluck('name','id')->all()],
            ['name' => 'order_date', 'label' => 'Order Date', 'type' => 'date', 'required' => true,
                'default' => now()->toDateString()],
            ['name' => 'due_date', 'label' => 'Due Date', 'type' => 'date'],
            ['name' => 'estimated_weight', 'label' => 'Est. Weight', 'type' => 'number'],
            ['name' => 'estimated_price', 'label' => 'Est. Price', 'type' => 'number'],
            ['name' => 'deposit_amount', 'label' => 'Deposit', 'type' => 'number', 'default' => 0],
            ['name' => 'final_price', 'label' => 'Final Price', 'type' => 'number'],
            ['name' => 'design_description', 'label' => 'Design Description', 'type' => 'textarea', 'col' => 12],
            ['name' => 'note', 'label' => 'Note', 'type' => 'textarea', 'col' => 12],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'quoted',
                'options' => ['quoted' => 'Quoted','in_progress' => 'In Progress','completed' => 'Completed','delivered' => 'Delivered','cancelled' => 'Cancelled']],
        ];
    }

    protected function validationRules(): array
    {
        return [
            'form.order_no' => 'required|string|max:50',
            'form.customer_id' => 'required|exists:customers,id',
            'form.goldsmith_id' => 'nullable|exists:goldsmiths,id',
            'form.jewelry_type' => 'required|string|max:100',
            'form.metal_type_id' => 'nullable|exists:metal_types,id',
            'form.purity_id' => 'nullable|exists:purities,id',
            'form.order_date' => 'required|date',
            'form.due_date' => 'nullable|date',
            'form.estimated_weight' => 'nullable|numeric',
            'form.estimated_price' => 'nullable|numeric',
            'form.deposit_amount' => 'nullable|numeric',
            'form.final_price' => 'nullable|numeric',
            'form.design_description' => 'nullable|string',
            'form.note' => 'nullable|string',
            'form.status' => 'required|in:quoted,in_progress,completed,delivered,cancelled',
        ];
    }
}
