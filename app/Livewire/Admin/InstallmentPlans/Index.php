<?php

namespace App\Livewire\Admin\InstallmentPlans;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\Customer;
use App\Models\InstallmentPlan;
use App\Models\Sale;

class Index extends CrudComponent
{
    protected function modelClass(): string { return InstallmentPlan::class; }
    protected function permissionPrefix(): string { return 'installment'; }
    protected function searchableFields(): array { return ['plan_no']; }
    protected function title(): string { return __('admin.installment_plans'); }
    protected function singular(): string { return 'Installment Plan'; }
    protected function relations(): array { return ['customer:id,name','sale:id,sale_no']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'plan_no', 'label' => 'No.'],
            ['name' => 'customer', 'label' => 'Customer', 'type' => 'relation', 'relation' => 'customer'],
            ['name' => 'sale', 'label' => 'Sale', 'type' => 'relation', 'relation' => 'sale', 'field' => 'sale_no'],
            ['name' => 'total_amount', 'label' => 'Total', 'type' => 'money'],
            ['name' => 'down_payment', 'label' => 'Down', 'type' => 'money'],
            ['name' => 'remaining_amount', 'label' => 'Remaining', 'type' => 'money'],
            ['name' => 'number_of_installments', 'label' => '# Inst.'],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'badge',
                'map' => ['active' => 'Active','completed' => 'Completed','defaulted' => 'Defaulted','cancelled' => 'Cancelled'],
                'classes' => ['active' => 'bg-primary','completed' => 'bg-success','defaulted' => 'bg-danger','cancelled' => 'bg-secondary']],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'plan_no', 'label' => 'No.', 'required' => true, 'default' => 'INS-' . now()->format('YmdHis')],
            ['name' => 'customer_id', 'label' => 'Customer', 'type' => 'select', 'required' => true,
                'options' => Customer::query()->pluck('name','id')->all()],
            ['name' => 'sale_id', 'label' => 'Sale', 'type' => 'select',
                'options' => Sale::query()->orderByDesc('id')->limit(200)->pluck('sale_no','id')->all()],
            ['name' => 'total_amount', 'label' => 'Total', 'type' => 'number', 'required' => true],
            ['name' => 'down_payment', 'label' => 'Down Payment', 'type' => 'number', 'default' => 0],
            ['name' => 'remaining_amount', 'label' => 'Remaining', 'type' => 'number', 'default' => 0],
            ['name' => 'number_of_installments', 'label' => '# Installments', 'type' => 'number', 'default' => 12],
            ['name' => 'start_date', 'label' => 'Start Date', 'type' => 'date', 'required' => true,
                'default' => now()->toDateString()],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'active',
                'options' => ['active' => 'Active','completed' => 'Completed','defaulted' => 'Defaulted','cancelled' => 'Cancelled']],
        ];
    }

    protected function validationRules(): array
    {
        return [
            'form.plan_no' => 'required|string|max:50',
            'form.customer_id' => 'required|exists:customers,id',
            'form.sale_id' => 'nullable|exists:sales,id',
            'form.total_amount' => 'required|numeric',
            'form.down_payment' => 'nullable|numeric',
            'form.remaining_amount' => 'nullable|numeric',
            'form.number_of_installments' => 'required|integer|min:1',
            'form.start_date' => 'required|date',
            'form.status' => 'required|in:active,completed,defaulted,cancelled',
        ];
    }
}
