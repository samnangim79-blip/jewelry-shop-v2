<div class="nav-item dropdown">
    <a class="nav-link dropdown-toggle dropdown-toggle-nocaret d-flex align-items-center"
       href="#" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-translate me-1"></i>
        <span class="d-none d-md-inline text-uppercase small fw-semibold">{{ $locale }}</span>
    </a>
    <ul class="dropdown-menu dropdown-menu-end shadow">
        <li>
            <button type="button"
                    class="dropdown-item d-flex align-items-center {{ $locale === 'en' ? 'active' : '' }}"
                    wire:click="switchTo('en')">
                <span class="me-2">EN</span>
                <span>English</span>
            </button>
        </li>
        <li>
            <button type="button"
                    class="dropdown-item d-flex align-items-center {{ $locale === 'km' ? 'active' : '' }}"
                    wire:click="switchTo('km')">
                <span class="me-2">KH</span>
                <span>ភាសាខ្មែរ</span>
            </button>
        </li>
    </ul>
</div>
