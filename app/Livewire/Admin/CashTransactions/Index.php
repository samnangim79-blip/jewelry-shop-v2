<?php

namespace App\Livewire\Admin\CashTransactions;

use App\Livewire\Admin\Base\ReadOnlyComponent;
use App\Models\CashTransaction;

class Index extends ReadOnlyComponent
{
    protected function modelClass(): string { return CashTransaction::class; }
    protected function searchableFields(): array { return ['transaction_type','source_type','note']; }
    protected function title(): string { return __('admin.cash_transactions'); }
    protected function relations(): array { return ['account:id,name,currency']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'transaction_date', 'label' => __('admin.date'), 'type' => 'datetime'],
            ['name' => 'account', 'label' => 'Account', 'type' => 'relation', 'relation' => 'account'],
            ['name' => 'transaction_type', 'label' => __('admin.type')],
            ['name' => 'source_type', 'label' => 'Source'],
            ['name' => 'amount', 'label' => __('admin.amount'), 'type' => 'money'],
            ['name' => 'note', 'label' => 'Note'],
        ];
    }
}
