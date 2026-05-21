@extends('admin.layouts.admin_layout')

@section('pageTitle', __('admin.dashboard'))

@section('content')

<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 mb-4">
    @php
        $cards = [
            ['icon' => 'bi-shop', 'color' => 'primary', 'value' => $stats['branches'], 'label' => __('admin.branches')],
            ['icon' => 'bi-gem', 'color' => 'warning', 'value' => $stats['products'], 'label' => __('admin.products')],
            ['icon' => 'bi-box-seam', 'color' => 'success', 'value' => $stats['inventory'], 'label' => __('admin.inventory_items')],
            ['icon' => 'bi-people', 'color' => 'info', 'value' => $stats['customers'], 'label' => __('admin.customers')],
            ['icon' => 'bi-cart-check', 'color' => 'danger', 'value' => $stats['sales_count_today'], 'label' => __('admin.sales_list') . ' (' . today()->toFormattedDateString() . ')'],
            ['icon' => 'bi-cash-coin', 'color' => 'dark', 'value' => number_format((float)$stats['sales_today'], 2), 'label' => __('admin.amount')],
        ];
    @endphp
    @foreach ($cards as $c)
        <div class="col">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-3 bg-{{ $c['color'] }} bg-opacity-10 text-{{ $c['color'] }} d-flex align-items-center justify-content-center"
                         style="width:54px;height:54px;">
                        <i class="bi {{ $c['icon'] }} fs-3"></i>
                    </div>
                    <div class="ms-3">
                        <div class="fs-4 fw-semibold mb-0">{{ $c['value'] }}</div>
                        <div class="text-muted small">{{ $c['label'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white">
        <h6 class="mb-0">{{ __('admin.sales_list') }}</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>{{ __('admin.date') }}</th>
                    <th>{{ __('admin.branch') }}</th>
                    <th>{{ __('admin.customers') }}</th>
                    <th class="text-end">{{ __('admin.amount') }}</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($recentSales as $s)
                    <tr>
                        <td>{{ $s->sale_no }}</td>
                        <td>{{ optional($s->sale_date)->format('Y-m-d H:i') }}</td>
                        <td>{{ $s->branch?->name }}</td>
                        <td>{{ $s->customer?->name ?? '-' }}</td>
                        <td class="text-end">{{ number_format((float)$s->grand_total, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">{{ __('admin.no_records') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
