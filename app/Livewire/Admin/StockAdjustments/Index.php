<?php

namespace App\Livewire\Admin\StockAdjustments;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\Branch;
use App\Models\StockAdjustment;

class Index extends CrudComponent
{
    protected function modelClass(): string { return StockAdjustment::class; }
    protected function permissionPrefix(): string { return 'stock_adjustment'; }
    protected function searchableFields(): array { return ['adjustment_no','reason','note']; }
    protected function title(): string { return __('admin.stock_adjustments'); }
    protected function singular(): string { return 'Stock Adjustment'; }
    protected function relations(): array { return ['branch:id,name']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'adjustment_no', 'label' => 'No.'],
            ['name' => 'adjustment_date', 'label' => __('admin.date'), 'type' => 'date'],
            ['name' => 'branch', 'label' => __('admin.branch'), 'type' => 'relation', 'relation' => 'branch'],
            ['name' => 'reason', 'label' => 'Reason'],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'badge',
                'map' => ['draft' => 'Draft','approved' => 'Approved'],
                'classes' => ['draft' => 'bg-warning text-dark','approved' => 'bg-success']],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'adjustment_no', 'label' => 'No.', 'required' => true, 'default' => 'ADJ-' . now()->format('YmdHis')],
            ['name' => 'adjustment_date', 'label' => __('admin.date'), 'type' => 'date', 'required' => true,
                'default' => now()->toDateString()],
            ['name' => 'branch_id', 'label' => __('admin.branch'), 'type' => 'select', 'required' => true,
                'options' => Branch::query()->pluck('name','id')->all()],
            ['name' => 'reason', 'label' => 'Reason', 'required' => true],
            ['name' => 'note', 'label' => 'Note', 'type' => 'textarea', 'col' => 12],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'draft',
                'options' => ['draft' => 'Draft','approved' => 'Approved']],
        ];
    }

    protected function validationRules(): array
    {
        return [
            'form.adjustment_no' => 'required|string|max:50',
            'form.adjustment_date' => 'required|date',
            'form.branch_id' => 'required|exists:branches,id',
            'form.reason' => 'required|string|max:255',
            'form.note' => 'nullable|string',
            'form.status' => 'required|in:draft,approved',
        ];
    }

    protected function beforeSave(array $data): array
    {
        $data['created_by'] = $data['created_by'] ?? auth()->id();
        return $data;
    }
}
