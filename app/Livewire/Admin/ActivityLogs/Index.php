<?php

namespace App\Livewire\Admin\ActivityLogs;

use App\Livewire\Admin\Base\ReadOnlyComponent;
use App\Models\ActivityLog;

class Index extends ReadOnlyComponent
{
    protected function modelClass(): string { return ActivityLog::class; }
    protected function searchableFields(): array { return ['module','action','description','ip_address']; }
    protected function title(): string { return __('admin.activity_logs'); }
    protected function relations(): array { return ['user:id,name']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'created_at', 'label' => __('admin.date'), 'type' => 'datetime'],
            ['name' => 'user', 'label' => __('admin.users'), 'type' => 'relation', 'relation' => 'user'],
            ['name' => 'module', 'label' => 'Module'],
            ['name' => 'action', 'label' => 'Action'],
            ['name' => 'description', 'label' => __('admin.description')],
            ['name' => 'ip_address', 'label' => 'IP'],
        ];
    }
}
