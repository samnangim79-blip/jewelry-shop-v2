<header class="top-header">
    <nav class="navbar navbar-expand">
        <div class="mobile-toggle-icon d-xl-none">
            <i class="bi bi-list"></i>
        </div>

        <div class="top-navbar d-none d-xl-block">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">{{ __('admin.dashboard') }}</a>
                </li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.sales.index') }}">{{ __('admin.sales') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.purchases.index') }}">{{ __('admin.purchases') }}</a>
                    </li>
                @endauth
            </ul>
        </div>

        <form class="searchbar d-none d-xl-flex ms-auto" onsubmit="event.preventDefault();">
            <div class="position-absolute top-50 translate-middle-y search-icon ms-3"><i class="bi bi-search"></i></div>
            <input class="form-control" type="text" placeholder="{{ __('admin.search_placeholder') }}">
        </form>

        <div class="top-navbar-right ms-3">
            <ul class="navbar-nav align-items-center gap-2">

                {{-- Language switcher (Livewire — no refresh) --}}
                <li class="nav-item">
                    @livewire('admin.language-switcher')
                </li>

                {{-- Branch switcher (Livewire — only when authenticated) --}}
                @auth
                    <li class="nav-item">
                        @livewire('admin.branch-switcher')
                    </li>
                @endauth

                {{-- Notifications --}}
                @auth
                    <li class="nav-item dropdown dropdown-large">
                        <a class="nav-link dropdown-toggle dropdown-toggle-nocaret position-relative" href="#"
                           data-bs-toggle="dropdown">
                            <i class="bi bi-bell-fill"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li class="dropdown-header fw-semibold">{{ __('admin.notifications') }}</li>
                            <li><hr class="dropdown-divider"></li>
                            <li class="text-center small text-muted py-2">{{ __('admin.no_new_notifications') }}</li>
                        </ul>
                    </li>
                @endauth

                {{-- User menu --}}
                <li class="nav-item dropdown dropdown-large">
                    <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" href="#" data-bs-toggle="dropdown">
                        <div class="user-setting d-flex align-items-center gap-1">
                            <img src="{{ asset('assets/backend') }}/assets/images/avatars/avatar-1.png"
                                 class="user-img" alt="">
                            <div class="user-name d-none d-sm-block">
                                {{ auth()->user()?->name ?? __('admin.guest') }}
                            </div>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        @auth
                            <li>
                                <a class="dropdown-item" href="#">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('assets/backend') }}/assets/images/avatars/avatar-1.png"
                                             alt="" class="rounded-circle" width="48" height="48">
                                        <div class="ms-3">
                                            <h6 class="mb-0 dropdown-user-name">{{ auth()->user()->name }}</h6>
                                            <small class="mb-0 dropdown-user-designation text-secondary">
                                                {{ __('admin.user_type_' . auth()->user()->user_type) }}
                                            </small>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.profile') }}">
                                    <div class="d-flex align-items-center">
                                        <div class="setting-icon"><i class="bi bi-person-fill"></i></div>
                                        <div class="setting-text ms-3"><span>{{ __('admin.profile') }}</span></div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.settings.index') }}">
                                    <div class="d-flex align-items-center">
                                        <div class="setting-icon"><i class="bi bi-gear-fill"></i></div>
                                        <div class="setting-text ms-3"><span>{{ __('admin.settings') }}</span></div>
                                    </div>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <div class="d-flex align-items-center">
                                            <div class="setting-icon"><i class="bi bi-lock-fill"></i></div>
                                            <div class="setting-text ms-3"><span>{{ __('admin.logout') }}</span></div>
                                        </div>
                                    </button>
                                </form>
                            </li>
                        @else
                            <li>
                                <a class="dropdown-item" href="{{ route('login') }}">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>{{ __('admin.login') }}
                                </a>
                            </li>
                        @endauth
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</header>
