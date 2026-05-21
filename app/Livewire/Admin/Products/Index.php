<?php

namespace App\Livewire\Admin\Products;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\JewelryCategory;
use App\Models\JewelryProduct;
use App\Models\MetalType;
use App\Models\Purity;

class Index extends CrudComponent
{
    protected function modelClass(): string { return JewelryProduct::class; }
    protected function permissionPrefix(): string { return 'product'; }
    protected function searchableFields(): array { return ['product_code','name','design_code','model_no']; }
    protected function title(): string { return __('admin.products'); }
    protected function singular(): string { return 'Product'; }
    protected function relations(): array { return ['category:id,name','metalType:id,name','purity:id,name']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'product_code', 'label' => __('admin.code')],
            ['name' => 'name', 'label' => __('admin.name')],
            ['name' => 'category', 'label' => 'Category', 'type' => 'relation', 'relation' => 'category'],
            ['name' => 'metalType', 'label' => 'Metal', 'type' => 'relation', 'relation' => 'metalType'],
            ['name' => 'purity', 'label' => 'Purity', 'type' => 'relation', 'relation' => 'purity'],
            ['name' => 'has_gemstone', 'label' => 'Stone', 'type' => 'boolean'],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'badge',
                'map' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')],
                'classes' => ['active' => 'bg-success', 'inactive' => 'bg-secondary']],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'product_code', 'label' => __('admin.code'), 'required' => true],
            ['name' => 'name', 'label' => __('admin.name'), 'required' => true],
            ['name' => 'category_id', 'label' => 'Category', 'type' => 'select', 'required' => true,
                'options' => JewelryCategory::query()->pluck('name','id')->all()],
            ['name' => 'metal_type_id', 'label' => 'Metal Type', 'type' => 'select', 'required' => true,
                'options' => MetalType::query()->pluck('name','id')->all()],
            ['name' => 'purity_id', 'label' => 'Purity', 'type' => 'select', 'required' => true,
                'options' => Purity::query()->pluck('name','id')->all()],
            ['name' => 'design_code', 'label' => 'Design Code'],
            ['name' => 'model_no', 'label' => 'Model No.'],
            ['name' => 'gender', 'label' => 'Gender', 'type' => 'select',
                'options' => ['men' => 'Men', 'women' => 'Women', 'unisex' => 'Unisex', 'kids' => 'Kids']],
            ['name' => 'is_serialized', 'label' => 'Serialized', 'type' => 'checkbox', 'default' => true, 'help' => 'Tracked per serial number'],
            ['name' => 'has_gemstone', 'label' => 'Has Gemstone', 'type' => 'checkbox'],
            ['name' => 'description', 'label' => __('admin.description'), 'type' => 'textarea', 'col' => 12],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'active',
                'options' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')]],
        ];
    }

    protected function validationRules(): array
    {
        return [
            'form.product_code' => 'required|string|max:50',
            'form.name'         => 'required|string|max:255',
            'form.category_id'  => 'required|exists:jewelry_categories,id',
            'form.metal_type_id'=> 'required|exists:metal_types,id',
            'form.purity_id'    => 'required|exists:purities,id',
            'form.design_code'  => 'nullable|string|max:100',
            'form.model_no'     => 'nullable|string|max:100',
            'form.gender'       => 'nullable|in:men,women,unisex,kids',
            'form.is_serialized'=> 'boolean',
            'form.has_gemstone' => 'boolean',
            'form.description'  => 'nullable|string',
            'form.status'       => 'required|in:active,inactive',
        ];
    }

    protected function beforeSave(array $data): array
    {
        $data['is_serialized'] = (bool)($data['is_serialized'] ?? true);
        $data['has_gemstone']  = (bool)($data['has_gemstone'] ?? false);
        return $data;
    }
}
