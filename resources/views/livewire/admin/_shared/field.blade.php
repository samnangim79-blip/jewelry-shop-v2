@php
    $type = $f['type'] ?? 'text';
    $name = $f['name'];
    $label = $f['label'] ?? __('admin.' . $name);
    $required = $f['required'] ?? false;
@endphp

<label class="form-label">
    {{ $label }}
    @if ($required) <span class="text-danger">*</span> @endif
</label>

@switch($type)
    @case('select')
        <select class="form-select tom-select"
                wire:model.defer="form.{{ $name }}"
                data-ts-placeholder="{{ $f['placeholder'] ?? '' }}">
            <option value="">{{ $f['placeholder'] ?? '—' }}</option>
            @foreach ($f['options'] ?? [] as $val => $optLabel)
                <option value="{{ $val }}">{{ $optLabel }}</option>
            @endforeach
        </select>
        @break

    @case('textarea')
        <textarea class="form-control" rows="{{ $f['rows'] ?? 3 }}"
                  wire:model.defer="form.{{ $name }}"></textarea>
        @break

    @case('date')
        <input type="text" class="form-control flatpickr-input"
               data-flatpickr='{"dateFormat":"Y-m-d"}'
               wire:model.defer="form.{{ $name }}">
        @break

    @case('datetime')
        <input type="text" class="form-control flatpickr-input flatpickr-datetime"
               data-flatpickr='{"enableTime":true,"dateFormat":"Y-m-d H:i"}'
               wire:model.defer="form.{{ $name }}">
        @break

    @case('number')
        <input type="number" class="form-control"
               step="{{ $f['step'] ?? '0.01' }}"
               wire:model.defer="form.{{ $name }}">
        @break

    @case('email')
        <input type="email" class="form-control" wire:model.defer="form.{{ $name }}">
        @break

    @case('password')
        <input type="password" class="form-control" wire:model.defer="form.{{ $name }}"
               placeholder="{{ $f['placeholder'] ?? '' }}">
        @break

    @case('checkbox')
        <div class="form-check form-switch mt-2">
            <input class="form-check-input" type="checkbox" wire:model.defer="form.{{ $name }}">
            <label class="form-check-label">{{ $f['help'] ?? '' }}</label>
        </div>
        @break

    @default
        <input type="text" class="form-control" wire:model.defer="form.{{ $name }}"
               placeholder="{{ $f['placeholder'] ?? '' }}">
@endswitch

@error('form.' . $name)
    <div class="text-danger small mt-1">{{ $message }}</div>
@enderror
