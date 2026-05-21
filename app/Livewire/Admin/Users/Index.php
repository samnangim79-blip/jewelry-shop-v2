<?php

namespace App\Livewire\Admin\Users;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\Branch;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class Index extends CrudComponent
{
    public array $selectedRoles = [];

    protected function modelClass(): string { return User::class; }
    protected function permissionPrefix(): string { return 'user'; }
    protected function searchableFields(): array { return ['name','email','phone']; }
    protected function title(): string { return __('admin.users'); }
    protected function singular(): string { return __('admin.user_type_admin'); }
    protected function relations(): array { return ['branch:id,name']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'name', 'label' => __('admin.name')],
            ['name' => 'email', 'label' => __('admin.email')],
            ['name' => 'phone', 'label' => __('admin.phone')],
            ['name' => 'branch', 'label' => __('admin.branch'), 'type' => 'relation', 'relation' => 'branch'],
            ['name' => 'user_type', 'label' => __('admin.type')],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'badge',
                'map' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive'), 'blocked' => 'Blocked'],
                'classes' => ['active' => 'bg-success', 'inactive' => 'bg-secondary', 'blocked' => 'bg-danger']],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'name', 'label' => __('admin.name'), 'required' => true],
            ['name' => 'email', 'label' => __('admin.email'), 'type' => 'email', 'required' => true],
            ['name' => 'phone', 'label' => __('admin.phone')],
            ['name' => 'branch_id', 'label' => __('admin.branch'), 'type' => 'select',
                'options' => Branch::query()->pluck('name','id')->all()],
            ['name' => 'user_type', 'label' => __('admin.type'), 'type' => 'select', 'default' => 'cashier',
                'options' => collect(User::TYPES)->mapWithKeys(fn ($t) => [$t => __('admin.user_type_' . $t)])->all()],
            ['name' => 'password', 'label' => __('admin.password'), 'type' => 'password',
                'placeholder' => $this->editingId ? '(leave blank to keep current)' : 'min 6 characters'],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'select', 'default' => 'active',
                'options' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive'), 'blocked' => 'Blocked']],
        ];
    }

    protected function validationRules(): array
    {
        $id = $this->editingId;
        return [
            'form.name'      => 'required|string|max:255',
            'form.email'     => 'required|email|max:255|unique:users,email,' . ($id ?? 'NULL'),
            'form.phone'     => 'nullable|string|max:50',
            'form.branch_id' => 'nullable|exists:branches,id',
            'form.user_type' => 'required|in:' . implode(',', User::TYPES),
            'form.password'  => $id ? 'nullable|string|min:6' : 'required|string|min:6',
            'form.status'    => 'required|in:active,inactive,blocked',
        ];
    }

    protected function fillFormFromModel($record): array
    {
        $form = parent::fillFormFromModel($record);
        $form['password'] = '';
        $this->selectedRoles = $record->roles()->pluck('roles.id')->all();
        return $form;
    }

    protected function beforeSave(array $data): array
    {
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }
        $data['company_id'] = $data['company_id'] ?? auth()->user()?->company_id ?? \App\Models\Company::query()->value('id');
        return $data;
    }
}
