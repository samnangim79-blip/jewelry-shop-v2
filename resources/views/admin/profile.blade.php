@extends('admin.layouts.admin_layout')

@section('pageTitle', __('admin.profile'))

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">
        <h5 class="mb-3">{{ __('admin.profile') }}</h5>
        <dl class="row mb-0">
            <dt class="col-sm-3">{{ __('admin.name') }}</dt>
            <dd class="col-sm-9">{{ auth()->user()->name }}</dd>

            <dt class="col-sm-3">{{ __('admin.email') }}</dt>
            <dd class="col-sm-9">{{ auth()->user()->email }}</dd>

            <dt class="col-sm-3">{{ __('admin.type') }}</dt>
            <dd class="col-sm-9">{{ __('admin.user_type_' . auth()->user()->user_type) }}</dd>

            <dt class="col-sm-3">{{ __('admin.branch') }}</dt>
            <dd class="col-sm-9">{{ auth()->user()->branch?->name ?? '-' }}</dd>
        </dl>
    </div>
</div>
@endsection
