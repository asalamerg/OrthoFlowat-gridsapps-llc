<!-- BEGIN: Header -->
<nav class="header-navbar navbar navbar-expand-lg align-items-center floating-nav navbar-light navbar-shadow"
     style="background:#ffffff; border-bottom: 1px solid #e8edf5;">

    @php
        $current_lang = \App\Models\Language::where('key', LaravelLocalization::getCurrentLocale())->first();
        $safeLangValue = function ($value, $fallback = '') {
            if (is_string($value) || is_numeric($value)) {
                return (string) $value;
            }

            if (is_array($value)) {
                $currentLocale = LaravelLocalization::getCurrentLocale();
                if (isset($value[$currentLocale]) && (is_string($value[$currentLocale]) || is_numeric($value[$currentLocale]))) {
                    return (string) $value[$currentLocale];
                }

                foreach ($value as $item) {
                    if (is_string($item) || is_numeric($item)) {
                        return (string) $item;
                    }
                }
            }

            return $fallback;
        };
        $safeText = function ($value, $fallback = '') use ($safeLangValue) {
            if (is_string($value) || is_numeric($value)) {
                return (string) $value;
            }

            return $safeLangValue($value, $fallback);
        };

        $safeCurrentLangKey = $current_lang ? $safeText($current_lang->key, LaravelLocalization::getCurrentLocale()) : LaravelLocalization::getCurrentLocale();
        $adminUser = auth('admin')->user();
        $adminName = $safeText(optional($adminUser)->name, 'Admin');
        $adminEmail = $safeText(optional($adminUser)->email, '');
        $welcomeBackText = $safeText(__('Welcome back'), 'Welcome back');
        $toggleDarkModeText = $safeText(__('Toggle dark mode'), 'Toggle dark mode');
        $administratorText = $safeText(__('Administrator'), 'Administrator');
        $settingsText = $safeText(__('Settings'), 'Settings');
        $logoutText = $safeText(__('Logout'), 'Logout');
    @endphp

    <div class="navbar-container d-flex content align-items-center w-100">

        {{-- Left: Page greeting (desktop only) --}}
        <div class="d-none d-lg-flex align-items-center mr-auto">
            <div style="width:36px;height:36px;border-radius:10px;background:var(--primary-soft);
                        display:flex;align-items:center;justify-content:center;margin-right:10px;">
                <i class="fas fa-tooth" style="color:var(--primary);font-size:1rem;"></i>
            </div>
            <div>
                <div style="font-size:.72rem;color:#94a3b8;font-weight:600;letter-spacing:.4px;line-height:1;">
                    {{ strtoupper($welcomeBackText) }}
                </div>
                <div style="font-size:.92rem;font-weight:700;color:#1e293b;line-height:1.4;">
                    {{ $adminName }}
                </div>
            </div>
        </div>

        {{-- Right: nav items --}}
        <ul class="nav navbar-nav align-items-center ml-auto" style="gap:.25rem;">

            {{-- Language switcher --}}
            @if($current_lang)
            <li class="nav-item dropdown dropdown-language">
                <a class="nav-link dropdown-toggle d-flex align-items-center px-2"
                   id="dropdown-flag" href="javascript:void(0);"
                   data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                   style="gap:.4rem;font-size:.82rem;font-weight:600;color:#475569;">
                    <i class="flag-icon flag-icon-{{ getFlagCode($safeCurrentLangKey) }}"></i>
                    <span class="selected-language d-none d-sm-inline">{{ $safeLangValue($current_lang->name, strtoupper($safeCurrentLangKey)) }}</span>
                    <i class="fas fa-chevron-down" style="font-size:.6rem;opacity:.6;"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right shadow-sm border-0 py-1"
                     style="border-radius:12px;min-width:130px;"
                     aria-labelledby="dropdown-flag">
                    @foreach(getAllLanguages() as $language)
                    @php
                        $safeLangKey = $safeText($language->key, LaravelLocalization::getCurrentLocale());
                    @endphp
                    <a class="dropdown-item d-flex align-items-center py-2"
                       href="{{ LaravelLocalization::getLocalizedURL($safeLangKey, null, [], true) }}"
                       data-language="{{ $safeLangKey }}"
                       style="font-size:.83rem;font-weight:500;gap:.5rem;">
                        <i class="flag-icon flag-icon-{{ getFlagCode($safeLangKey) }}"></i>
                        {{ $safeLangValue($language->name, strtoupper($safeLangKey)) }}
                    </a>
                    @endforeach
                </div>
            </li>
            @endif

            {{-- Dark mode toggle --}}
            <li class="nav-item d-none d-lg-block">
                <a class="nav-link nav-link-style px-2" href="javascript:void(0);" id="darkModeToggle"
                   title="{{ $toggleDarkModeText }}"
                   style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;
                          border-radius:10px;transition:background .2s;">
                    <i class="ficon" data-feather="moon" style="width:17px;height:17px;"></i>
                </a>
            </li>

            {{-- Notification bell --}}
            <li class="nav-item dropdown dropdown-notification">
                <a class="nav-link px-2" href="{{ route('contacts.index') }}"
                   style="position:relative;width:36px;height:36px;display:flex;align-items:center;
                          justify-content:center;border-radius:10px;transition:background .2s;">
                    <i class="ficon" data-feather="bell" style="width:17px;height:17px;color:#475569;"></i>
                    @php
                        try {
                            $unreadCount = \App\Models\Contact::whereNull('read_at')
                                ->orWhere('read_at', '')
                                ->count();
                        } catch(\Exception $e) {
                            $unreadCount = 0;
                        }
                    @endphp
                    @if($unreadCount > 0)
                    <span style="position:absolute;top:4px;right:4px;width:16px;height:16px;
                                 border-radius:50%;background:#ef4444;color:#fff;
                                 font-size:.6rem;font-weight:700;display:flex;
                                 align-items:center;justify-content:center;
                                 border:2px solid #fff;line-height:1;">
                        {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                    </span>
                    @endif
                </a>
            </li>

            {{-- Divider --}}
            <li class="d-none d-md-block" style="width:1px;height:28px;background:#e2e8f0;margin:0 4px;"></li>

            {{-- User dropdown --}}
            <li class="nav-item dropdown dropdown-user">
                <a class="nav-link dropdown-toggle d-flex align-items-center px-1"
                   id="dropdown-user" href="javascript:void(0);"
                   data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                   style="gap:.6rem;border-radius:10px;padding:.3rem .5rem !important;transition:background .2s;">

                    {{-- Avatar --}}
                    <div style="width:34px;height:34px;border-radius:10px;
                                background:linear-gradient(135deg,var(--primary),var(--accent));
                                display:flex;align-items:center;justify-content:center;
                                color:#fff;font-weight:800;font-size:.9rem;flex-shrink:0;">
                        {{ strtoupper(substr($adminName, 0, 1)) }}
                    </div>

                    <div class="d-none d-md-block" style="line-height:1.25;">
                        <div style="font-size:.83rem;font-weight:700;color:#1e293b;white-space:nowrap;max-width:120px;overflow:hidden;text-overflow:ellipsis;">
                            {{ $adminName }}
                        </div>
                        <div style="font-size:.7rem;color:#94a3b8;font-weight:500;">
                            {{ $administratorText }}
                        </div>
                    </div>

                    <i class="fas fa-chevron-down d-none d-md-block"
                       style="font-size:.6rem;color:#94a3b8;margin-left:2px;"></i>
                </a>

                <div class="dropdown-menu dropdown-menu-right shadow border-0 py-2"
                     style="border-radius:14px;min-width:190px;margin-top:8px !important;"
                     aria-labelledby="dropdown-user">

                    <div class="px-3 pb-2 mb-1" style="border-bottom:1px solid #f1f5f9;">
                        <div style="font-size:.8rem;font-weight:700;color:#1e293b;">
                            {{ $adminName }}
                        </div>
                        <div style="font-size:.72rem;color:#94a3b8;">
                            {{ $adminEmail }}
                        </div>
                    </div>

                    <a class="dropdown-item d-flex align-items-center py-2" href="javascript:void(0);"
                       style="font-size:.83rem;font-weight:500;gap:.6rem;">
                        <i data-feather="settings" style="width:14px;height:14px;color:#64748b;"></i>
                        {{ $settingsText }}
                    </a>

                    <div style="height:1px;background:#f1f5f9;margin:.4rem 0;"></div>

                    <a class="dropdown-item d-flex align-items-center py-2"
                       href="{{ route('admin.logout') }}"
                       style="font-size:.83rem;font-weight:600;gap:.6rem;color:#ef4444 !important;">
                        <i data-feather="log-out" style="width:14px;height:14px;color:#ef4444;"></i>
                        {{ $logoutText }}
                    </a>
                </div>
            </li>

        </ul>
    </div>
</nav>
<!-- END: Header -->

<style>
/* Header hover states */
.header-navbar .nav-link:hover {
    background: #f8fafc !important;
}
.header-navbar .dropdown-item:hover {
    background: var(--primary-soft) !important;
    color: var(--primary) !important;
}
.header-navbar {
    box-shadow: 0 2px 20px rgba(0,0,0,.05) !important;
}
/* floating nav fix */
.floating-nav {
    border-radius: 14px !important;
    margin: .8rem 1rem 0 !important;
}
@media(max-width:576px) {
    .floating-nav { margin: .5rem .5rem 0 !important; }
}
</style>
