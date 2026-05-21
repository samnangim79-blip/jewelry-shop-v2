<?php

namespace App\Livewire\Admin\LoginHistories;

use App\Livewire\Admin\Base\ReadOnlyComponent;
use App\Models\LoginHistory;

class Index extends ReadOnlyComponent
{
    protected function modelClass(): string { return LoginHistory::class; }
    protected function searchableFields(): array { return ['ip_address','user_agent']; }
    protected function title(): string { return __('admin.login_histories'); }
    protected function relations(): array { return ['user:id,name,email']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'login_at', 'label' => 'Login', 'type' => 'datetime'],
            ['name' => 'logout_at', 'label' => 'Logout', 'type' => 'datetime'],
            ['name' => 'user', 'label' => __('admin.users'), 'type' => 'relation', 'relation' => 'user'],
            ['name' => 'ip_address', 'label' => 'IP'],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'badge',
                'map' => ['success' => 'Success', 'failed' => 'Failed'],
                'classes' => ['success' => 'bg-success', 'failed' => 'bg-danger']],
        ];
    }
}
