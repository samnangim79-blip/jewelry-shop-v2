<div>
    @section('pageTitle', $title)

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h4 class="mb-0">{{ $title }}</h4>
        @can($permission . '.create')
            <button type="button" class="btn btn-primary" wire:click="openCreate">
                <i class="bi bi-plus-lg"></i> {{ __('admin.create') }} {{ $singular }}
            </button>
        @endcan
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            {{-- Filters --}}
            <div class="row g-2 mb-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small text-muted mb-1">{{ __('admin.search') }}</label>
                    <input type="text" class="form-control" wire:model.live.debounce.400ms="search"
                           placeholder="{{ __('admin.search_placeholder') }}">
                </div>

                @foreach ($filtersDef as $f)
                    <div class="col-md-3">
                        <label class="form-label small text-muted mb-1">{{ $f['label'] ?? $f['name'] }}</label>
                        <select class="form-select" wire:model.live="filterValues.{{ $f['name'] }}">
                            <option value="">{{ __('admin.filter') }}…</option>
                            @foreach ($f['options'] as $val => $label)
                                <option value="{{ $val }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                @endforeach

                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">{{ __('admin.per_page', ['default' => 'Per page']) }}</label>
                    <select class="form-select" wire:model.live="perPage">
                        @foreach ([10, 25, 50, 100] as $n)
                            <option value="{{ $n }}">{{ $n }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table align-middle table-hover mb-0">
                    <thead class="table-light">
                    <tr>
                        @foreach ($columnsDef as $col)
                            <th class="{{ $col['class'] ?? '' }}">{{ $col['label'] }}</th>
                        @endforeach
                        <th class="text-end">{{ __('admin.actions') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($items as $item)
                        <tr wire:key="row-{{ $item->id }}">
                            @foreach ($columnsDef as $col)
                                <td class="{{ $col['class'] ?? '' }}">
                                    @include('livewire.admin._shared.cell', ['item' => $item, 'col' => $col])
                                </td>
                            @endforeach
                            <td class="text-end">
                                @can($permission . '.update')
                                    <button type="button" class="btn btn-sm btn-light"
                                            wire:click="openEdit({{ $item->id }})"
                                            title="{{ __('admin.edit') }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                @endcan
                                @can($permission . '.delete')
                                    <button type="button" class="btn btn-sm btn-light text-danger"
                                            wire:click="confirmDelete({{ $item->id }})"
                                            title="{{ __('admin.delete') }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($columnsDef) + 1 }}" class="text-center text-muted py-4">
                                {{ __('admin.no_records') }}
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $items->links() }}
            </div>
        </div>
    </div>

    {{-- ----------------------------- Modal ---------------------------- --}}
    @if ($showModal)
        <div class="modal d-block fade show" tabindex="-1" style="background: rgba(0,0,0,.5);" wire:key="modal-{{ $editingId ?? 'new' }}">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <form wire:submit="save">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                {{ $editingId ? __('admin.edit') : __('admin.create') }} {{ $singular }}
                            </h5>
                            <button type="button" class="btn-close" wire:click="closeModal"></button>
                        </div>

                        <div class="modal-body">
                            <div class="row g-3">
                                @foreach ($formFieldsDef as $f)
                                    <div class="col-md-{{ $f['col'] ?? 6 }}">
                                        @include('livewire.admin._shared.field', ['f' => $f])
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" wire:click="closeModal">
                                {{ __('admin.cancel') }}
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <span wire:loading.remove wire:target="save">{{ __('admin.save') }}</span>
                                <span wire:loading wire:target="save">
                                    <span class="spinner-border spinner-border-sm"></span>
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
