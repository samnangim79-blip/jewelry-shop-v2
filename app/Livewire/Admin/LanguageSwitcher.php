<?php

namespace App\Livewire\Admin;

use App\Http\Middleware\SetLocale;
use Livewire\Attributes\On;
use Livewire\Component;

class LanguageSwitcher extends Component
{
    public string $locale = 'en';

    public function mount(): void
    {
        $this->locale = app()->getLocale();
    }

    public function switchTo(string $locale): void
    {
        if (! in_array($locale, SetLocale::SUPPORTED, true)) {
            return;
        }

        $this->locale = $locale;

        // 1. Update the running request so any subsequent component renders use it
        app()->setLocale($locale);
        session(['locale' => $locale]);

        // 2. Persist via cookie so middleware picks it up on next request
        cookie()->queue(SetLocale::COOKIE, $locale, 60 * 24 * 365);

        // 3. Notify JS — handler swaps the page in place via Livewire.navigate so all
        //    Blade-rendered translations (sidebar, header, dashboard, etc.) update.
        $this->dispatch('locale-changed', locale: $locale);
    }

    public function render()
    {
        return view('livewire.admin.language-switcher');
    }
}
