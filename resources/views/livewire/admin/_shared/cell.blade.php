@php
    $name = $col['name'];
    $type = $col['type'] ?? 'text';
    $raw  = data_get($item, $name);

    if ($type === 'badge') {
        $map = $col['map'] ?? [];
        $cls = $col['classes'][$raw] ?? 'bg-secondary';
        $label = $map[$raw] ?? $raw;
    }
@endphp

@switch($type)
    @case('id')
        <span class="text-muted">#{{ $raw }}</span>
        @break

    @case('badge')
        <span class="badge {{ $cls }}">{{ $label }}</span>
        @break

    @case('boolean')
        @if ($raw)
            <span class="badge bg-success">{{ __('admin.active') }}</span>
        @else
            <span class="badge bg-secondary">{{ __('admin.inactive') }}</span>
        @endif
        @break

    @case('date')
        {{ $raw ? \Illuminate\Support\Carbon::parse($raw)->format('Y-m-d') : '-' }}
        @break

    @case('datetime')
        {{ $raw ? \Illuminate\Support\Carbon::parse($raw)->format('Y-m-d H:i') : '-' }}
        @break

    @case('money')
        {{ $raw === null ? '-' : number_format((float)$raw, 2) }}
        @break

    @case('number')
        {{ $raw === null ? '-' : number_format((float)$raw, ($col['decimals'] ?? 0)) }}
        @break

    @case('relation')
        @php $rel = data_get($item, $col['relation']); @endphp
        {{ $rel?->{$col['field'] ?? 'name'} ?? '-' }}
        @break

    @default
        {{ $raw ?? '-' }}
@endswitch
