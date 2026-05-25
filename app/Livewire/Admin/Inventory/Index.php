<?php

namespace App\Livewire\Admin\Inventory;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\Branch;
use App\Models\InventoryItem;
use App\Models\JewelryProduct;
use App\Models\Warehouse;

class Index extends CrudComponent
{
    protected function modelClass(): string { return InventoryItem::class; }
    protected function permissionPrefix(): string { return 'inventory'; }
    protected function searchableFields(): array { return ['serial_no','barcode','rfid_tag','certificate_no']; }
    protected function title(): string { return __('admin.inventory_items'); }
    protected function singular(): string { return 'Item'; }
    protected function relations(): array { return ['product:id,name','branch:id,name','warehouse:id,name']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'serial_no', 'label' => 'Serial'],
            ['name' => 'barcode', 'label' => 'Barcode'],
            ['name' => 'product', 'label' => 'Product', 'type' => 'relation', 'relation' => 'product'],
            ['name' => 'warehouse', 'label' => 'Warehouse', 'type' => 'relation', 'relation' => 'warehouse'],
            ['name' => 'gross_weight', 'label' => 'Gross', 'type' => 'number', 'decimals' => 4],
            ['name' => 'net_weight', 'label' => 'Net', 'type' => 'number', 'decimals' => 4],
            ['name' => 'sale_price', 'label' => 'Sale Price', 'type' => 'money'],
            ['name' => 'stock_status', 'label' => 'Stock', 'type' => 'badge',
                'map' => array_combine(InventoryItem::STATUSES, array_map('ucfirst', InventoryItem::STATUSES)),
                'classes' => [
                    'available' => 'bg-success', 'reserved' => 'bg-warning text-dark', 'sold' => 'bg-secondary',
                    'transferred' => 'bg-info text-dark', 'repair' => 'bg-info', 'lost' => 'bg-danger', 'in_transit' => 'bg-primary',
                ]],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'jewelry_product_id', 'label' => 'Product', 'type' => 'select', 'required' => true,
                'options' => JewelryProduct::query()->pluck('name','id')->all()],
            ['name' => 'branch_id', 'label' => __('admin.branch'), 'type' => 'select', 'required' => true,
                'options' => Branch::query()->pluck('name','id')->all()],
            ['name' => 'warehouse_id', 'label' => __('admin.warehouse'), 'type' => 'select',
                'options' => Warehouse::query()->pluck('name','id')->all()],
            ['name' => 'serial_no', 'label' => 'Serial No', 'required' => true],
            ['name' => 'barcode', 'label' => 'Barcode'],
            ['name' => 'rfid_tag', 'label' => 'RFID'],
            ['name' => 'gross_weight', 'label' => 'Gross Weight', 'type' => 'number'],
            ['name' => 'stone_weight', 'label' => 'Stone Weight', 'type' => 'number'],
            ['name' => 'net_weight', 'label' => 'Net Weight', 'type' => 'number'],
            ['name' => 'wastage_percent', 'label' => 'Wastage %', 'type' => 'number'],
            ['name' => 'making_charge', 'label' => 'Making Charge', 'type' => 'number'],
            ['name' => 'stone_charge', 'label' => 'Stone Charge', 'type' => 'number'],
            ['name' => 'cost_price', 'label' => 'Cost Price', 'type' => 'number'],
            ['name' => 'sale_price', 'label' => 'Sale Price', 'type' => 'number'],
            ['name' => 'certificate_no', 'label' => 'Certificate No'],
            ['name' => 'item_condition', 'label' => 'Condition', 'type' => 'select', 'default' => 'new',
                'options' => ['new' => 'New','used' => 'Used','damaged' => 'Damaged']],
            ['name' => 'stock_status', 'label' => 'Stock Status', 'type' => 'select', 'default' => 'available',
                'options' => array_combine(InventoryItem::STATUSES, array_map('ucfirst', InventoryItem::STATUSES))],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'active',
                'options' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')]],
        ];
    }

    protected function validationRules(): array
    {
        $id = $this->editingId;
        return [
            'form.jewelry_product_id' => 'required|exists:jewelry_products,id',
            'form.branch_id'   => 'required|exists:branches,id',
            'form.warehouse_id'=> 'nullable|exists:warehouses,id',
            'form.serial_no'   => 'required|string|max:100|unique:inventory_items,serial_no,' . ($id ?? 'NULL'),
            'form.barcode'     => 'nullable|string|max:100',
            'form.rfid_tag'    => 'nullable|string|max:100',
            'form.gross_weight'=> 'nullable|numeric',
            'form.stone_weight'=> 'nullable|numeric',
            'form.net_weight'  => 'nullable|numeric',
            'form.wastage_percent'=> 'nullable|numeric',
            'form.making_charge'=> 'nullable|numeric',
            'form.stone_charge' => 'nullable|numeric',
            'form.cost_price'   => 'nullable|numeric',
            'form.sale_price'   => 'nullable|numeric',
            'form.certificate_no'=> 'nullable|string|max:100',
            'form.item_condition'=> 'required|in:new,used,damaged',
            'form.stock_status' => 'required|in:' . implode(',', InventoryItem::STATUSES),
            'form.status'       => 'required|in:active,inactive',
        ];
    }
}
