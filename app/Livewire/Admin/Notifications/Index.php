<?php

namespace App\Livewire\Admin\Notifications;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\Branch;
use App\Models\Notification;

class Index extends CrudComponent
{
    protected function modelClass(): string { return Notification::class; }
    protected function permissionPrefix(): string { return 'notification'; }
    protected function searchableFields(): array { return ['title','message']; }
    protected function title(): string { return __('admin.notifications'); }
    protected function singular(): string { return 'Notification'; }
    protected function relations(): array { return ['branch:id,name']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'title', 'label' => 'Title'],
            ['name' => 'notification_type', 'label' => __('admin.type')],
            ['name' => 'target_type', 'label' => 'Target'],
            ['name' => 'send_at', 'label' => 'Send At', 'type' => 'datetime'],
            ['name' => 'status', 'label' => __('admin.status')],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'required' => true],
            ['name' => 'notification_type', 'label' => __('admin.type'), 'type' => 'select', 'default' => 'system',
                'options' => ['system' => 'System','promo' => 'Promo','reminder' => 'Reminder','alert' => 'Alert']],
            ['name' => 'target_type', 'label' => 'Target', 'type' => 'select', 'default' => 'all_users',
                'options' => ['all_users' => 'All Users','customers' => 'Customers','staff' => 'Staff','branch' => 'Branch']],
            ['name' => 'branch_id', 'label' => __('admin.branch'), 'type' => 'select',
                'options' => Branch::query()->pluck('name','id')->all()],
            ['name' => 'send_at', 'label' => 'Send At', 'type' => 'datetime'],
            ['name' => 'message', 'label' => 'Message', 'type' => 'textarea', 'col' => 12, 'required' => true],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'scheduled',
                'options' => ['scheduled' => 'Scheduled','sent' => 'Sent','cancelled' => 'Cancelled']],
        ];
    }

    protected function validationRules(): array
    {
        return [
            'form.title' => 'required|string|max:255',
            'form.notification_type' => 'required|in:system,promo,reminder,alert',
            'form.target_type' => 'required|in:all_users,customers,staff,branch',
            'form.branch_id' => 'nullable|exists:branches,id',
            'form.send_at' => 'nullable|date',
            'form.message' => 'required|string',
            'form.status' => 'required|in:scheduled,sent,cancelled',
        ];
    }
}
