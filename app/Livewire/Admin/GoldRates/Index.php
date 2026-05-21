<?php

namespace App\Livewire\Admin\GoldRates;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\Branch;
use App\Models\GoldRate;
use App\Models\MetalType;
use App\Models\Purity;

class Index extends CrudComponent
{
    protected function modelClass(): string { return GoldRate::class; }
    protected function permissionPrefix(): string { return 'gold_rate'; }
    protected function searchableFields(): array { return ['currency']; }
    protected function title(): string { return __('admin.gold_rates'); }
    protected function singular(): string { return 'Gold Rate'; }
    protected function relations(): array { return ['metalType:id,name','purity:id,name','branch:id,name']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'rate_date', 'label' => __('admin.date'), 'type' => 'date'],
            ['name' => 'metalType', 'label' => 'Metal', 'type' => 'relation', 'relation' => 'metalType'],
            ['name' => 'purity', 'label' => 'Purity', 'type' => 'relation', 'relation' => 'purity'],
            ['name' => 'buy_rate_per_gram', 'label' => 'Buy Rate', 'type' => 'money'],
            ['name' => 'sell_rate_per_gram', 'label' => 'Sell Rate', 'type' => 'money'],
            ['name' => 'currency', 'label' => __('admin.currency')],
            ['name' => 'branch', 'label' => __('admin.branch'), 'type' => 'relation', 'relation' => 'branch'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'metal_type_id', 'label' => 'Metal', 'type' => 'select', 'required' => true,
                'options' => MetalType::query()->pluck('name','id')->all()],
            ['name' => 'purity_id', 'label' => 'Purity', 'type' => 'select', 'required' => true,
                'options' => Purity::query()->pluck('name','id')->all()],
            ['name' => 'branch_id', 'label' => __('admin.branch'), 'type' => 'select',
                'options' => Branch::query()->pluck('name','id')->all()],
            ['name' => 'rate_date', 'label' => __('admin.date'), 'type' => 'date', 'required' => true,
                'default' => now()->toDateString()],
            ['name' => 'buy_rate_per_gram', 'label' => 'Buy Rate / Gram', 'type' => 'number', 'required' => true],
            ['name' => 'sell_rate_per_gram', 'label' => 'Sell Rate / Gram', 'type' => 'number', 'required' => true],
            ['name' => 'currency', 'label' => __('admin.currency'), 'default' => 'USD'],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'active',
                'options' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')]],
        ];
    }

    protected function validationRules(): array
    {
        return [
            'form.metal_type_id' => 'required|exists:metal_types,id',
            'form.purity_id'     => 'required|exists:purities,id',
            'form.branch_id'     => 'nullable|exists:branches,id',
            'form.rate_date'     => 'required|date',
            'form.buy_rate_per_gram' => 'required|numeric',
            'form.sell_rate_per_gram'=> 'required|numeric',
            'form.currency'      => 'required|string|max:10',
            'form.status'        => 'required|in:active,inactive',
        ];
    }
}
