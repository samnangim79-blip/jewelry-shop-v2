<div class="nav-item dropdown">
    <a class="nav-link dropdown-toggle dropdown-toggle-nocaret d-flex align-items-center"
       href="#" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-shop me-1"></i>
        <span class="d-none d-md-inline small fw-semibold">
            {{ $current?->name ?? __('admin.all_branches') }}
        </span>
    </a>
    <ul class="dropdown-menu dropdown-menu-end shadow">
        <li>
            <button type="button"
                    class="dropdown-item {{ $branchId === null ? 'active' : '' }}"
                    wire:click="setBranch(null)">
                <i class="bi bi-grid me-2"></i>{{ __('admin.all_branches') }}
            </button>
        </li>
        @if ($branches->count())
            <li><hr class="dropdown-divider"></li>
            @foreach ($branches as $b)
                <li>
                    <button type="button"
                            class="dropdown-item d-flex justify-content-between {{ $branchId === $b->id ? 'active' : '' }}"
                            wire:click="setBranch({{ $b->id }})">
                        <span>{{ $b->name }}</span>
                        <small class="text-muted">{{ $b->code }}</small>
                    </button>
                </li>
            @endforeach
        @endif
    </ul>
</div>
