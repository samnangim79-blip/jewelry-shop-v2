@include('admin.layouts.admin_partials.head')

<body class="bg-light">

<section class="d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="card shadow-sm border-0" style="width: 420px; max-width: 90%;">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <i class="bi bi-gem text-warning fs-1"></i>
                <h4 class="mt-2 mb-1">{{ config('app.name', 'Jewelry Shop') }}</h4>
                <p class="text-muted small">{{ __('admin.sign_in_subtitle') }}</p>
            </div>

            <div class="d-flex justify-content-end mb-3">
                @livewire('admin.language-switcher')
            </div>

            @if ($errors->any())
                <div class="alert alert-danger small mb-3">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">{{ __('admin.email') }}</label>
                    <input type="email" class="form-control" name="email"
                           value="{{ old('email') }}" required autofocus
                           placeholder="admin@example.com">
                </div>

                <div class="mb-3">
                    <label class="form-label">{{ __('admin.password') }}</label>
                    <input type="password" class="form-control" name="password" required placeholder="••••••••">
                </div>

                <div class="mb-3 d-flex justify-content-between">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">{{ __('admin.remember_me') }}</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    {{ __('admin.sign_in') }}
                </button>
            </form>
        </div>
    </div>
</section>

@include('admin.layouts.admin_partials.scripts')
</body>
</html>
