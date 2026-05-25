<?php

namespace App\Livewire\Admin\Base;

use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Reusable CRUD scaffolding for jewelry-shop admin Livewire pages.
 *
 * Concrete subclasses MUST override:
 *   - modelClass(): string
 *   - permissionPrefix(): string         e.g. 'user'
 *   - searchableFields(): array          DB columns to LIKE-search
 *   - columns(): array                   index table column definitions
 *   - formFields(): array                form field definitions
 *   - validationRules(): array           rules using `form.<field>` keys
 *
 * Subclasses MAY override:
 *   - filters(): array                   filter dropdown definitions
 *   - filterQuery(Builder $q): Builder   apply filter selections
 *   - defaultForm(): array
 *   - beforeSave(array $data): array
 *   - afterSave($record, bool $isNew): void
 *   - canDelete($record): bool
 *   - title(): string
 *   - singular(): string
 *   - relations(): array                 eager-load list
 */
abstract class CrudComponent extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public bool $showModal = false;
    public ?int $editingId = null;
    public array $form = [];

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'page')]
    public $page = 1;

    public array $filterValues = [];
    public int $perPage = 10;

    abstract protected function modelClass(): string;
    abstract protected function permissionPrefix(): string;
    abstract protected function searchableFields(): array;
    abstract protected function columns(): array;
    abstract protected function formFields(): array;
    abstract protected function validationRules(): array;

    protected function filters(): array { return []; }
    protected function filterQuery(Builder $q): Builder { return $q; }
    protected function defaultForm(): array
    {
        $form = [];
        foreach ($this->formFields() as $field) {
            $form[$field['name']] = $field['default'] ?? '';
        }
        return $form;
    }
    protected function beforeSave(array $data): array { return $data; }
    protected function afterSave($record, bool $isNew): void {}
    protected function canDelete($record): bool { return true; }
    protected function title(): string { return __('admin.' . $this->permissionPrefix() . 's'); }
    protected function singular(): string { return __('admin.' . $this->permissionPrefix()); }
    protected function relations(): array { return []; }

    public function mount(): void
    {
        $this->form = $this->defaultForm();
        foreach ($this->filters() as $f) {
            $this->filterValues[$f['name']] = $f['default'] ?? '';
        }
    }

    public function updating($name): void
    {
        if (in_array($name, ['search', 'perPage']) || str_starts_with((string)$name, 'filterValues.')) {
            $this->resetPage();
        }
    }

    // ---------------- modal + CRUD -----------------------------------------
    public function openCreate(): void
    {
        $this->resetValidation();
        $this->editingId = null;
        $this->form = $this->defaultForm();
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $this->resetValidation();
        $cls = $this->modelClass();
        $record = $cls::query()->findOrFail($id);
        $this->editingId = $id;
        $this->form = $this->fillFormFromModel($record);
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->form = $this->defaultForm();
        $this->editingId = null;
    }

    public function save(): void
    {
        $this->validate($this->validationRules());

        $data = $this->beforeSave($this->form);

        $cls = $this->modelClass();
        if ($this->editingId) {
            $record = $cls::query()->findOrFail($this->editingId);
            $record->update($data);
            $this->afterSave($record, false);
            flash()->addSuccess(__('admin.updated_successfully', ['item' => $this->singular()]));
        } else {
            $record = $cls::query()->create($data);
            $this->afterSave($record, true);
            flash()->addSuccess(__('admin.created_successfully', ['item' => $this->singular()]));
        }

        $this->closeModal();
    }

    public function confirmDelete(int $id): void
    {
        $this->dispatch('swal:confirm', [
            'title' => __('admin.are_you_sure'),
            'text' => __('admin.confirm_delete_text'),
            'event' => 'confirmed-delete-' . $this->getId(),
            'params' => ['id' => $id],
            'confirmButtonText' => __('admin.yes_delete'),
            'cancelButtonText' => __('admin.cancel'),
        ]);
    }

    public function getListeners()
    {
        return [
            'confirmed-delete-' . $this->getId() => 'destroy',
            'branch-changed' => '$refresh',
        ];
    }

    public function destroy(array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        if (! $id) {
            return;
        }
        $cls = $this->modelClass();
        $record = $cls::query()->find($id);
        if (! $record) {
            return;
        }
        if (! $this->canDelete($record)) {
            flash()->addError(__('admin.not_authorized'));
            return;
        }
        $record->delete();
        flash()->addSuccess(__('admin.deleted_successfully', ['item' => $this->singular()]));
    }

    protected function fillFormFromModel($record): array
    {
        $form = $this->defaultForm();
        foreach ($this->formFields() as $field) {
            $key = $field['name'];
            if (array_key_exists($key, $record->getAttributes()) || isset($record->{$key})) {
                $val = $record->{$key};
                if ($val instanceof \Carbon\Carbon || $val instanceof \DateTimeInterface) {
                    $val = $val->format(($field['type'] ?? '') === 'datetime' ? 'Y-m-d H:i' : 'Y-m-d');
                }
                $form[$key] = $val;
            }
        }
        return $form;
    }

    protected function indexQuery(): Builder
    {
        $cls = $this->modelClass();
        $q = $cls::query();
        if ($rel = $this->relations()) {
            $q->with($rel);
        }
        if ($this->search !== '') {
            $like = '%' . trim($this->search) . '%';
            $fields = $this->searchableFields();
            $q->where(function ($w) use ($fields, $like) {
                foreach ($fields as $f) {
                    $w->orWhere($f, 'like', $like);
                }
            });
        }
        // Branch filter
        $branchId = session('current_branch_id');
        if ($branchId && in_array('branch_id', (new ($this->modelClass()))->getFillable(), true)) {
            $q->where('branch_id', $branchId);
        }
        $q = $this->filterQuery($q);
        return $q->latest('id');
    }

    public function render()
    {
        $items = $this->indexQuery()->paginate($this->perPage);

        return view('livewire.admin._shared.crud-index', [
            'items'        => $items,
            'columnsDef'   => $this->columns(),
            'formFieldsDef'=> $this->formFields(),
            'filtersDef'   => $this->filters(),
            'title'        => $this->title(),
            'singular'     => $this->singular(),
            'permission'   => $this->permissionPrefix(),
        ])->layout('admin.layouts.admin_layout', ['title' => $this->title()]);
    }
}
