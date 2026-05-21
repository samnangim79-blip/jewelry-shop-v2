<?php

namespace App\Livewire\Admin\StockMovements;

use App\Livewire\Admin\Base\ReadOnlyComponent;
use App\Models\StockMovement;

class Index extends ReadOnlyComponent
{
    protected function modelClass(): string { return StockMovement::class; }
    protected function searchableFields(): array { return ['movement_type','reference_type','note']; }
    protected function title(): string { return __('admin.stock_movements'); }
    protected function relations(): array { return ['product:id,name','branch:id,name','warehouse:id,name','user:id,name']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'created_at', 'label' => __('admin.date'), 'type' => 'datetime'],
            ['name' => 'movement_type', 'label' => __('admin.type')],
            ['name' => 'product', 'label' => 'Product', 'type' => 'relation', 'relation' => 'product'],
            ['name' => 'branch', 'label' => __('admin.branch'), 'type' => 'relation', 'relation' => 'branch'],
            ['name' => 'qty_in', 'label' => 'In', 'type' => 'number'],
            ['name' => 'qty_out', 'label' => 'Out', 'type' => 'number'],
            ['name' => 'weight_in', 'label' => 'Wt In', 'type' => 'number', 'decimals' => 4],
            ['name' => 'weight_out', 'label' => 'Wt Out', 'type' => 'number', 'decimals' => 4],
            ['name' => 'reference_type', 'label' => 'Ref Type'],
            ['name' => 'user', 'label' => 'User', 'type' => 'relation', 'relation' => 'user'],
        ];
    }
}
