<!-- BEGIN: Main Menu -->
<div class="main-menu menu-fixed menu-light menu-accordion menu-shadow">
    @php
        $safeSidebarText = function ($value, $fallback = '') {
            if (is_string($value) || is_numeric($value)) {
                return (string) $value;
            }

            if (is_array($value)) {
                foreach ($value as $item) {
                    if (is_string($item) || is_numeric($item)) {
                        return (string) $item;
                    }
                }
            }

            return $fallback;
        };

        $t = function ($key, $fallback = '') use ($safeSidebarText) {
            return $safeSidebarText(__($key), $fallback !== '' ? $fallback : $key);
        };
    @endphp
    <div class="navbar-header">
        <ul class="nav navbar-nav flex-row">
            <li class="nav-item logo-img mr-auto">
                <a class="navbar-brand" href="{{ route('admin.dashbord') }}">
                    <span class="brand-logo">
                        <img alt="logo" src="{{ get_application_icon_url() }}">
                    </span>
                </a>
            </li>
            <li class="nav-item nav-toggle">
                <a class="nav-link modern-nav-toggle pr-0" data-toggle="collapse">
                    <i class="d-block d-xl-none text-primary toggle-icon font-medium-4" data-feather="x"></i>
                    <i class="d-none d-xl-block collapse-toggle-icon fi fi-rr-apps" data-feather="disc" data-ticon="disc"></i>
                </a>
            </li>
        </ul>
    </div>
    <div class="shadow-bottom"></div>
    <div class="main-menu-content" style="overflow-y: scroll;">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">

            {{-- ============================= --}}
            {{-- 1. DASHBOARD --}}
            {{-- ============================= --}}
            <li class="nav-item">
                <a class="{{ request()->route()->named('admin.dashbord') ? 'active-route' : '' }} align-items-center"
                   href="{{ route('admin.dashbord') }}">
                    <i class="fas fa-home"></i>
                    <span class="menu-title text-truncate">{{ $safeSidebarText(trans('words.dashboard'), 'Dashboard') }}</span>
                </a>
            </li>

            {{-- ============================= --}}
            {{-- 2. APPOINTMENTS --}}
            {{-- ============================= --}}
            
            {{-- Reports --}}
            @canany(['read_reports'])
            @if(Route::has('reports.index'))
            <li class="nav-item">
                <a class="{{ request()->routeIs('reports.*') ? 'active-route' : '' }} align-items-center"
                   href="{{ route('reports.index') }}">
                    <i data-feather="bar-chart-2"></i>
                    <span class="menu-title">{{ $t('Reports', 'Reports') }}</span>
                </a>
            </li>
            @endif
            @endcanany

@canany(['read_appointments','create_appointments','update_appointments','delete_appointments','read_doctors','read_patients','read_consultants'])
            <li class="nav-item">
                <a class="align-items-center" href="#">
                    <i class="fas fa-calendar-alt"></i>
                    <span class="menu-title text-truncate">{{ $t('Appointments', 'Appointments') }}</span>
                </a>
                <ul class="menu-content first-sub">
                    
            {{-- Reports --}}
            @canany(['read_reports'])
            @if(Route::has('reports.index'))
            <li class="nav-item">
                <a class="{{ request()->routeIs('reports.*') ? 'active-route' : '' }} align-items-center"
                   href="{{ route('reports.index') }}">
                    <i data-feather="bar-chart-2"></i>
                    <span class="menu-title">{{ $t('Reports', 'Reports') }}</span>
                </a>
            </li>
            @endif
            @endcanany

@canany(['read_appointments','create_appointments','update_appointments','delete_appointments'])
                    <li>
                        <a class="{{ request()->route()->named('appointments.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('appointments.index') }}">
                            <i class="fi fi-rr-calendar-plus"></i>
                            <span class="menu-item text-truncate">{{ $t('All Appointments', 'All Appointments') }}</span>
                        </a>
                    </li>
                    @endcanany
                    @canany(['read_consultants','create_consultants','update_consultants','delete_consultants'])
                    <li>
                        <a class="{{ request()->route()->named('consultants.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('consultants.index') }}">
                            <i class="fi fi-rr-user-md"></i>
                            <span class="menu-item text-truncate">{{ $t('Consultants', 'Consultants') }}</span>
                        </a>
                    </li>
                    @endcanany
                </ul>
            </li>
            @endcanany

            {{-- ============================= --}}
            {{-- 3. PATIENTS & LEADS --}}
            {{-- ============================= --}}
            @canany(['read_patients','create_patients','update_patients','delete_patients'])
            <li class="nav-item">
                <a class="align-items-center" href="#">
                    <i class="fas fa-users"></i>
                    <span class="menu-title text-truncate">{{ $t('Patients & CRM', 'Patients & CRM') }}</span>
                </a>
                <ul class="menu-content first-sub">
                    @canany(['read_patients','create_patients','update_patients','delete_patients'])
                    <li>
                        <a class="{{ request()->route()->named('patients.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('patients.index') }}">
                            <i class="fi fi-rr-user-add"></i>
                            <span class="menu-item text-truncate">{{ $t('Patients', 'Patients') }}</span>
                        </a>
                    </li>
                    @endcanany
                    {{-- Leads CRM — will be enabled after migration --}}
                    @if(Route::has('leads.index'))
                    <li>
                        <a class="{{ request()->route()->named('leads.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('leads.index') }}">
                            <i class="fi fi-rr-funnel-dollar"></i>
                            <span class="menu-item text-truncate">{{ $t('Leads CRM', 'Leads CRM') }}</span>
                        </a>
                    </li>
                    @endif
                    {{-- Follow-Ups — will be enabled after migration --}}
                    @if(Route::has('follow_ups.index'))
                    <li>
                        <a class="{{ request()->route()->named('follow_ups.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('follow_ups.index') }}">
                            <i class="fi fi-rr-bell-ring"></i>
                            <span class="menu-item text-truncate">{{ $t('Follow-Ups', 'Follow-Ups') }}</span>
                        </a>
                    </li>
                    @endif
                    {{-- Reward Transactions --}}
                    @canany(['read_reward_transactions','create_reward_transactions'])
                    @if(Route::has('reward_transactions.index'))
                    <li>
                        <a class="{{ request()->route()->named('reward_transactions.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('reward_transactions.index') }}">
                            <i class="fi fi-rr-gift"></i>
                            <span class="menu-item text-truncate">{{ $t('Reward Points', 'Reward Points') }}</span>
                        </a>
                    </li>
                    @endif
                    @endcanany
                </ul>
            </li>
            @endcanany

            {{-- ============================= --}}
            {{-- 4. DOCTORS & STAFF --}}
            {{-- ============================= --}}
            @canany(['read_doctors','create_doctors','update_doctors','delete_doctors','read_members','read_admins'])
            <li class="nav-item">
                <a class="align-items-center" href="#">
                    <i class="fas fa-user-md"></i>
                    <span class="menu-title text-truncate">{{ $t('Doctors & Staff', 'Doctors & Staff') }}</span>
                </a>
                <ul class="menu-content first-sub">
                    @canany(['read_doctors','create_doctors','update_doctors','delete_doctors'])
                    <li>
                        <a class="{{ request()->route()->named('doctors.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('doctors.index') }}">
                            <i class="fi fi-rr-doctor"></i>
                            <span class="menu-item text-truncate">{{ $t('Doctors', 'Doctors') }}</span>
                        </a>
                    </li>
                    @endcanany
                    {{-- Teams = Clinic Staff (non-doctor) --}}
                    @canany(['read_teams','create_teams','update_teams','delete_teams'])
                    <li>
                        <a class="{{ request()->route()->named('teams.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('teams.index') }}">
                            <i class="fi fi-rr-user-nurse"></i>
                            <span class="menu-item text-truncate">{{ $t('Clinical Staff', 'Clinical Staff') }}</span>
                        </a>
                    </li>
                    @endcanany
                    @canany(['read_members','create_members'])
                    <li>
                        <a class="{{ request()->route()->named('members.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('members.index') }}">
                            <i class="fas fa-user-shield"></i>
                            <span class="menu-item text-truncate">{{ $t('Admin Users', 'Admin Users') }}</span>
                        </a>
                    </li>
                    @endcanany
                    @canany(['read_admins','create_admins'])
                    <li>
                        <a class="{{ request()->route()->named('admins.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('admins.index') }}">
                            <i class="fas fa-user-lock"></i>
                            <span class="menu-item text-truncate">{{ $t('Admins', 'Admins') }}</span>
                        </a>
                    </li>
                    @endcanany
                </ul>
            </li>
            @endcanany

            {{-- ============================= --}}
            {{-- 5. SERVICES & CLINICAL CONTENT --}}
            {{-- ============================= --}}
            @canany(['read_services','read_categories','read_before_afters','read_testimonials','read_faqs','read_galleries','read_videos'])
            <li class="nav-item">
                <a class="align-items-center" href="#">
                    <i class="fas fa-tooth"></i>
                    <span class="menu-title text-truncate">{{ $t('Services & Content', 'Services & Content') }}</span>
                </a>
                <ul class="menu-content first-sub">
                    @canany(['read_categories','create_categories','update_categories','delete_categories'])
                    <li>
                        <a class="{{ request()->route()->named('categories.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('categories.index') }}">
                            <i class="fi fi-rr-boxes"></i>
                            <span class="menu-item text-truncate">{{ $t('Categories', 'Categories') }}</span>
                        </a>
                    </li>
                    @endcanany
                    @canany(['read_services','create_services','update_services','delete_services'])
                    <li>
                        <a class="{{ request()->route()->named('services.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('services.index') }}">
                            <i class="fi fi-rr-apps"></i>
                            <span class="menu-item text-truncate">{{ $t('Services', 'Services') }}</span>
                        </a>
                    </li>
                    @endcanany
                    @canany(['read_before_afters','create_before_afters','update_before_afters','delete_before_afters'])
                    <li>
                        <a class="{{ request()->route()->named('before_afters.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('before_afters.index') }}">
                            <i class="fas fa-images"></i>
                            <span class="menu-item text-truncate">{{ $t('Before & After', 'Before & After') }}</span>
                        </a>
                    </li>
                    @endcanany
                    @canany(['read_testimonials','create_testimonials','update_testimonials','delete_testimonials'])
                    <li>
                        <a class="{{ request()->route()->named('testimonials.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('testimonials.index') }}">
                            <i class="fi fi-rr-comment-alt"></i>
                            <span class="menu-item text-truncate">{{ $t('Testimonials', 'Testimonials') }}</span>
                        </a>
                    </li>
                    @endcanany
                    @canany(['read_faqs','create_faqs','update_faqs','delete_faqs'])
                    <li>
                        <a class="{{ request()->route()->named('faqs.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('faqs.index') }}">
                            <i class="fi fi-rr-comment-question"></i>
                            <span class="menu-item text-truncate">{{ $t('FAQs', 'FAQs') }}</span>
                        </a>
                    </li>
                    @endcanany
                    @canany(['read_galleries','create_galleries','update_galleries','delete_galleries'])
                    <li class="nav-item">
                        <a class="align-items-center" href="#">
                            <i class="fi fi-rr-gallery"></i>
                            <span class="menu-title text-truncate">{{ $t('Gallery', 'Gallery') }}</span>
                        </a>
                        <i class="fas fa-angle-down sub-sub"></i>
                        <ul class="menu-content">
                            <li>
                                <a class="{{ request()->route()->named('gallerycategories.index') ? 'active-route' : '' }} d-flex align-items-center"
                                   href="{{ route('gallerycategories.index') }}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate">{{ $t('Categories', 'Categories') }}</span>
                                </a>
                            </li>
                            <li>
                                <a class="{{ request()->route()->named('galleries.index') ? 'active-route' : '' }} d-flex align-items-center"
                                   href="{{ route('galleries.index') }}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate">{{ $t('All Photos', 'All Photos') }}</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @endcanany
                    @canany(['read_videos','create_videos','update_videos','delete_videos'])
                    <li>
                        <a class="{{ request()->route()->named('videos.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('videos.index') }}">
                            <i class="fas fa-video"></i>
                            <span class="menu-item text-truncate">{{ $t('Media / Videos', 'Media / Videos') }}</span>
                        </a>
                    </li>
                    @endcanany
                </ul>
            </li>
            @endcanany

            {{-- ============================= --}}
            {{-- 6. BLOG & SEO --}}
            {{-- ============================= --}}
            @canany(['read_blogs','create_blogs','update_blogs','delete_blogs'])
            @if(setting('blogs_module_status'))
            <li class="nav-item">
                <a class="{{ request()->route()->named('blogs.index') ? 'active-route' : '' }} align-items-center"
                   href="{{ route('blogs.index') }}">
                    <i class="fi fi-rr-form"></i>
                    <span class="menu-title text-truncate">{{ $t('Blog & News', 'Blog & News') }}</span>
                </a>
            </li>
            @endif
            @endcanany

            {{-- ============================= --}}
            {{-- 7. BILLING --}}
            {{-- ============================= --}}
            @canany(['read_invoices','create_invoices','update_invoices','delete_invoices'])
            <li class="nav-item">
                <a class="align-items-center" href="#">
                    <i class="fas fa-file-invoice-dollar"></i>
                    <span class="menu-title text-truncate">{{ $t('Billing', 'Billing') }}</span>
                </a>
                <ul class="menu-content first-sub">
                    {{-- Dental invoices — enabled after migration --}}
                    @if(Route::has('dental_invoices.index'))
                    <li>
                        <a class="{{ request()->route()->named('dental_invoices.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('dental_invoices.index') }}">
                            <i class="fi fi-rr-receipt"></i>
                            <span class="menu-item text-truncate">{{ $t('Invoices', 'Invoices') }}</span>
                        </a>
                    </li>
                    @endif
                    @canany(['read_invoices','create_invoices'])
                    <li>
                        <a class="{{ request()->route()->named('invoices.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('invoices.index') }}">
                            <i class="fi fi-rr-file-invoice"></i>
                            <span class="menu-item text-truncate">{{ $t('Invoices (Legacy)', 'Invoices (Legacy)') }}</span>
                        </a>
                    </li>
                    @endcanany
                </ul>
            </li>
            @endcanany

            {{-- ============================= --}}
            {{-- 8. CRM & MARKETING --}}
            {{-- ============================= --}}
            @canany(['read_surveys','read_contacts','read_reward_points','read_marketing_campaigns'])
            <li class="nav-item">
                <a class="align-items-center" href="#">
                    <i class="fas fa-chart-line"></i>
                    <span class="menu-title text-truncate">{{ $t('CRM & Marketing', 'CRM & Marketing') }}</span>
                </a>
                <ul class="menu-content first-sub">
                    @canany(['read_marketing_campaigns','create_marketing_campaigns'])
                    <li>
                        <a class="{{ request()->route()->named('marketing_campaigns.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('marketing_campaigns.index') }}">
                            <i class="fi fi-rr-megaphone"></i>
                            <span class="menu-item text-truncate">{{ $t('Campaigns', 'Campaigns') }}</span>
                        </a>
                    </li>
                    @endcanany
                    @canany(['read_surveys','create_surveys'])
                    <li>
                        <a class="{{ request()->route()->named('surveys.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('surveys.index') }}">
                            <i class="fi fi-rr-form"></i>
                            <span class="menu-item text-truncate">{{ $t('Surveys', 'Surveys') }}</span>
                        </a>
                    </li>
                    @endcanany
                    @canany(['read_contacts','create_contacts'])
                    <li>
                        <a class="{{ request()->route()->named('contacts.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('contacts.index') }}">
                            <i class="fi fi-rr-headset"></i>
                            <span class="menu-item text-truncate">{{ $t('Contacts / Inquiries', 'Contacts / Inquiries') }}</span>
                        </a>
                    </li>
                    @endcanany
                    @canany(['read_reward_points','create_reward_points'])
                    @if(Route::has('reward_points.index'))
                    <li>
                        <a class="{{ request()->route()->named('reward_points.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('reward_points.index') }}">
                            <i class="fi fi-rr-gift"></i>
                            <span class="menu-item text-truncate">{{ $t('Reward Rules', 'Reward Rules') }}</span>
                        </a>
                    </li>
                    @endif
                    @endcanany
                    @canany(['read_request_quotes','create_request_quotes'])
                    <li>
                        <a class="{{ request()->route()->named('request_quotes.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('request_quotes.index') }}">
                            <i class="fi fi-rr-comment-quote"></i>
                            <span class="menu-item text-truncate">{{ $t('Quote Requests', 'Quote Requests') }}</span>
                        </a>
                    </li>
                    @endcanany
                </ul>
            </li>
            @endcanany

            {{-- ============================= --}}
            {{-- 9. NOTIFICATIONS --}}
            {{-- ============================= --}}
            <li class="nav-item">
                <a class="align-items-center" href="#">
                    <i class="fas fa-bell"></i>
                    <span class="menu-title text-truncate">{{ $t('Notifications', 'Notifications') }}</span>
                </a>
                <ul class="menu-content first-sub">
                    <li>
                        <a class="{{ request()->route()->named('notify.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('notify.index') }}">
                            <i class="fas fa-envelope"></i>
                            <span class="menu-item text-truncate">{{ $t('Notification Logs', 'Notification Logs') }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="{{ request()->route()->named('fcm_notify.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('fcm_notify.index') }}">
                            <i class="fas fa-mobile-alt"></i>
                            <span class="menu-item text-truncate">{{ $t('Push Notifications', 'Push Notifications') }}</span>
                        </a>
                    </li>
                    {{-- WhatsApp logs — enabled after integration --}}
                    @if(Route::has('whatsapp_logs.index'))
                    <li>
                        <a class="{{ request()->route()->named('whatsapp_logs.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('whatsapp_logs.index') }}">
                            <i class="fab fa-whatsapp"></i>
                            <span class="menu-item text-truncate">{{ $t('WhatsApp Logs', 'WhatsApp Logs') }}</span>
                        </a>
                    </li>
                    @endif
                </ul>
            </li>

            {{-- ============================= --}}
            {{-- 10. WEBSITE CMS --}}
            {{-- ============================= --}}
            @canany(['read_pages','read_sliders','read_sections','read_partners','read_branches','read_usefullinks','read_menus','read_footers'])
            <li class="nav-item">
                <a class="align-items-center" href="#">
                    <i class="fas fa-globe"></i>
                    <span class="menu-title text-truncate">{{ $t('Website CMS', 'Website CMS') }}</span>
                </a>
                <ul class="menu-content first-sub">
                    @canany(['read_pages','update_pages'])
                    <li>
                        <a class="{{ request()->route()->named('pages.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('pages.index') }}">
                            <i class="fi fi-rr-edit"></i>
                            <span class="menu-item text-truncate">{{ $t('Pages', 'Pages') }}</span>
                        </a>
                    </li>
                    @endcanany
                    {{-- Dynamic Sections --}}
                    @if(isset($sections_menu) && $sections_menu->count())
                    <li class="nav-item">
                        <a class="align-items-center" href="#">
                            <i class="fi fi-rr-browser"></i>
                            <span class="menu-title text-truncate">{{ $t('Page Sections', 'Page Sections') }}</span>
                        </a>
                        <i class="fas fa-angle-down sub-sub"></i>
                        <ul class="menu-content">
                            @foreach($sections_menu as $key => $section)
                            <li>
                                <a class="{{ request()->route()->named('sections.index') && request()->route('type') == $key ? 'active-route' : '' }} d-flex align-items-center"
                                   href="{{ route('sections.index', $key) }}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate">{{ $safeSidebarText($section, 'Section') }}</span>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </li>
                    @endif
                    @canany(['read_sliders','create_sliders'])
                    <li>
                        <a class="{{ request()->route()->named('sliders.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('sliders.index') }}">
                            <i class="fi fi-rr-settings-sliders"></i>
                            <span class="menu-item text-truncate">{{ $t('Sliders / Banners', 'Sliders / Banners') }}</span>
                        </a>
                    </li>
                    @endcanany
                    @canany(['read_partners','create_partners'])
                    <li>
                        <a class="{{ request()->route()->named('partners.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('partners.index') }}">
                            <i class="far fa-handshake"></i>
                            <span class="menu-item text-truncate">{{ $t('Partners', 'Partners') }}</span>
                        </a>
                    </li>
                    @endcanany
                    @canany(['read_branches','create_branches'])
                    <li>
                        <a class="{{ request()->route()->named('branches.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('branches.index') }}">
                            <i class="fi fi-rr-building"></i>
                            <span class="menu-item text-truncate">{{ $t('Branches', 'Branches') }}</span>
                        </a>
                    </li>
                    @endcanany
                    @canany(['read_footers','update_footers'])
                    <li class="nav-item">
                        <a class="align-items-center" href="#">
                            <i class="far fa-file-alt"></i>
                            <span class="menu-title text-truncate">{{ $t('Footer', 'Footer') }}</span>
                        </a>
                        <i class="fas fa-angle-down sub-sub"></i>
                        <ul class="menu-content">
                            <li>
                                <a class="{{ request()->route()->named('footers.edit') ? 'active-route' : '' }} d-flex align-items-center"
                                   href="{{ route('footers.edit', 1) }}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate">{{ $t('Logo & Text', 'Logo & Text') }}</span>
                                </a>
                            </li>
                            @canany(['read_usefullinks','create_usefullinks'])
                            <li>
                                <a class="{{ request()->route()->named('usefullinks.index') ? 'active-route' : '' }} d-flex align-items-center"
                                   href="{{ route('usefullinks.index') }}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate">{{ $t('Useful Links', 'Useful Links') }}</span>
                                </a>
                            </li>
                            @endcanany
                        </ul>
                    </li>
                    @endcanany
                    @canany(['read_menus','create_menus'])
                    <li>
                        <a class="{{ request()->route()->named('menus.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('menus.index') }}">
                            <i class="fa fa-cog"></i>
                            <span class="menu-item text-truncate">{{ $t('Navigation Menus', 'Navigation Menus') }}</span>
                        </a>
                    </li>
                    @endcanany
                </ul>
            </li>
            @endcanany

            {{-- ============================= --}}
            {{-- 11. SYSTEM SETTINGS --}}
            {{-- ============================= --}}
            @canany(['read_settings','read_languages','read_roles','read_members'])
            <li class="nav-item">
                <a class="align-items-center" href="#">
                    <i class="fas fa-cogs"></i>
                    <span class="menu-title text-truncate">{{ $t('System', 'System') }}</span>
                </a>
                <ul class="menu-content first-sub">
                    @canany(['read_settings','update_settings'])
                    <li>
                        <a class="{{ request()->route()->named('settings.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('settings.index') }}">
                            <i class="fi fi-rr-settings"></i>
                            <span class="menu-item text-truncate">{{ $t('Settings', 'Settings') }}</span>
                        </a>
                    </li>
                    @endcanany
                    @canany(['read_languages','create_languages'])
                    <li>
                        <a class="{{ request()->route()->named('languages.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('languages.index') }}">
                            <i class="fas fa-language"></i>
                            <span class="menu-item text-truncate">{{ $t('Languages', 'Languages') }}</span>
                        </a>
                    </li>
                    @endcanany
                    @canany(['read_roles','create_roles'])
                    @if(Route::has('roles.index'))
                    <li>
                        <a class="{{ request()->route()->named('roles.index') ? 'active-route' : '' }} d-flex align-items-center"
                           href="{{ route('roles.index') }}">
                            <i class="fi fi-rr-shield-check"></i>
                            <span class="menu-item text-truncate">{{ $t('Roles & Permissions', 'Roles & Permissions') }}</span>
                        </a>
                    </li>
                    @endif
                    @endcanany
                </ul>
            </li>
            @endcanany

        </ul>
    </div>
</div>
<!-- END: Main Menu -->
