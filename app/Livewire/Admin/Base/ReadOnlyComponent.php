<?php

namespace App\Livewire\Admin\Base;

use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

abstract class ReadOnlyComponent extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    #[Url(as: 'q', except: '')]
    public string $search = '';

    public int $perPage = 25;

    abstract protected function modelClass(): string;
    abstract protected function searchableFields(): array;
    abstract protected function columns(): array;
    abstract protected function title(): string;

    protected function relations(): array { return []; }
    protected function orderBy(): array { return ['id', 'desc']; }

    public function updating($name): void
    {
        if (in_array($name, ['search', 'perPage'])) {
            $this->resetPage();
        }
    }

    protected function indexQuery(): Builder
    {
        $cls = $this->modelClass();
        $q = $cls::query();
        if ($rel = $this->relations()) { $q->with($rel); }
        if ($this->search !== '') {
            $like = '%' . trim($this->search) . '%';
            $q->where(function ($w) use ($like) {
                foreach ($this->searchableFields() as $f) {
                    $w->orWhere($f, 'like', $like);
                }
            });
        }
        [$col, $dir] = $this->orderBy();
        return $q->orderBy($col, $dir);
    }

    public function render()
    {
        $items = $this->indexQuery()->paginate($this->perPage);
        return view('livewire.admin._shared.readonly-index', [
            'items' => $items,
            'columnsDef' => $this->columns(),
            'title' => $this->title(),
        ])->layout('admin.layouts.admin_layout', ['title' => $this->title()]);
    }
}
