<?php

namespace App\Livewire\Admin\StockTransfers;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\Branch;
use App\Models\StockTransfer;

class Index extends CrudComponent
{
    protected function modelClass(): string { return StockTransfer::class; }
    protected function permissionPrefix(): string { return 'stock_transfer'; }
    protected function searchableFields(): array { return ['transfer_no','note']; }
    protected function title(): string { return __('admin.stock_transfers'); }
    protected function singular(): string { return 'Stock Transfer'; }
    protected function relations(): array { return ['fromBranch:id,name','toBranch:id,name']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'transfer_no', 'label' => 'No.'],
            ['name' => 'transfer_date', 'label' => __('admin.date'), 'type' => 'date'],
            ['name' => 'fromBranch', 'label' => 'From', 'type' => 'relation', 'relation' => 'fromBranch'],
            ['name' => 'toBranch', 'label' => 'To', 'type' => 'relation', 'relation' => 'toBranch'],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'badge',
                'map' => ['draft' => 'Draft','in_transit' => 'In Transit','received' => 'Received','cancelled' => 'Cancelled'],
                'classes' => ['draft' => 'bg-warning text-dark','in_transit' => 'bg-info text-dark','received' => 'bg-success','cancelled' => 'bg-danger']],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'transfer_no', 'label' => 'No.', 'required' => true, 'default' => 'TRF-' . now()->format('YmdHis')],
            ['name' => 'transfer_date', 'label' => __('admin.date'), 'type' => 'date', 'required' => true,
                'default' => now()->toDateString()],
            ['name' => 'from_branch_id', 'label' => 'From Branch', 'type' => 'select', 'required' => true,
                'options' => Branch::query()->pluck('name','id')->all()],
            ['name' => 'to_branch_id', 'label' => 'To Branch', 'type' => 'select', 'required' => true,
                'options' => Branch::query()->pluck('name','id')->all()],
            ['name' => 'note', 'label' => 'Note', 'type' => 'textarea', 'col' => 12],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'draft',
                'options' => ['draft' => 'Draft','in_transit' => 'In Transit','received' => 'Received','cancelled' => 'Cancelled']],
        ];
    }

    protected function validationRules(): array
    {
        return [
            'form.transfer_no' => 'required|string|max:50',
            'form.transfer_date' => 'required|date',
            'form.from_branch_id' => 'required|exists:branches,id|different:form.to_branch_id',
            'form.to_branch_id' => 'required|exists:branches,id',
            'form.note' => 'nullable|string',
            'form.status' => 'required|in:draft,in_transit,received,cancelled',
        ];
    }

    protected function beforeSave(array $data): array
    {
        $data['created_by'] = $data['created_by'] ?? auth()->id();
        if (($data['status'] ?? null) === 'received') {
            $data['approved_by'] = auth()->id();
        }
        return $data;
    }
}
