<div>
    @section('pageTitle', $title)

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h4 class="mb-0">{{ $title }}</h4>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="row g-2 mb-3">
                <div class="col-md-4">
                    <input type="text" class="form-control" wire:model.live.debounce.400ms="search"
                           placeholder="{{ __('admin.search') }}…">
                </div>
                <div class="col-md-2 ms-auto">
                    <select class="form-select" wire:model.live="perPage">
                        @foreach ([10, 25, 50, 100] as $n)
                            <option value="{{ $n }}">{{ $n }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle table-hover mb-0">
                    <thead class="table-light">
                    <tr>
                        @foreach ($columnsDef as $col)
                            <th class="{{ $col['class'] ?? '' }}">{{ $col['label'] }}</th>
                        @endforeach
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($items as $item)
                        <tr wire:key="r-{{ $item->id }}">
                            @foreach ($columnsDef as $col)
                                <td class="{{ $col['class'] ?? '' }}">
                                    @include('livewire.admin._shared.cell', ['item' => $item, 'col' => $col])
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($columnsDef) }}" class="text-center text-muted py-4">
                                {{ __('admin.no_records') }}
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $items->links() }}</div>
        </div>
    </div>
</div>
