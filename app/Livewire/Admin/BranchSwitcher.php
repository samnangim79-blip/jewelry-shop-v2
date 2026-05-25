<?php

namespace App\Livewire\Admin;

use App\Models\Branch;
use Livewire\Component;

class BranchSwitcher extends Component
{
    public ?int $branchId = null;

    public function mount(): void
    {
        $user = auth()->user();
        $this->branchId = session('current_branch_id') ?? $user?->branch_id;
    }

    public function setBranch(?int $id): void
    {
        $this->branchId = $id;
        session(['current_branch_id' => $id]);
        $this->dispatch('branch-changed', id: $id);
    }

    public function render()
    {
        $branches = Branch::query()->orderBy('name')->get(['id', 'name', 'code']);
        $current = $this->branchId ? $branches->firstWhere('id', $this->branchId) : null;
        return view('livewire.admin.branch-switcher', compact('branches', 'current'));
    }
}
