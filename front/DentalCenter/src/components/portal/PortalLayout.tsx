'use client';

import { useEffect } from 'react';
import Link from 'next/link';
import { usePathname, useRouter } from 'next/navigation';
import { useLocale, useTranslations } from 'next-intl';
import {
  LayoutDashboard, Calendar, CalendarPlus, FileText, Gift, UserCircle,
  LogOut, ChevronRight, ChevronLeft, User, Home, TriangleAlert, Mail
} from 'lucide-react';
import { useAuth } from '@/lib/auth-context';
import { cn } from '@/lib/utils';

const navItems = [
  { icon: LayoutDashboard, keyLabel: 'dashboard',    path: '/patient-portal/dashboard'    },
  { icon: Calendar,        keyLabel: 'appointments', path: '/patient-portal/appointments' },
  { icon: CalendarPlus,    keyLabel: 'bookNow',      path: '/patient-portal/book'         },
  { icon: FileText,        keyLabel: 'invoices',     path: '/patient-portal/invoices'     },
  { icon: Gift,            keyLabel: 'rewards',      path: '/patient-portal/rewards'      },
  { icon: UserCircle,      keyLabel: 'profile',      path: '/patient-portal/profile'      },
];

export default function PortalLayout({ children }: { children: React.ReactNode }) {
  const t        = useTranslations('portal');
  const tc       = useTranslations('common');
  const locale   = useLocale();
  const isRTL    = locale === 'ar';
  const pathname = usePathname();
  const router   = useRouter();
  const { patient, isLoggedIn, isLoading, logout } = useAuth();

  const href = (p: string) => isRTL ? `/ar${p}` : p;

  // Auth guard — wait for cookie rehydration before deciding
  useEffect(() => {
    if (isLoading) return;
    if (!isLoggedIn) {
      router.replace(href('/patient-portal'));
    }
  }, [isLoading, isLoggedIn, router, isRTL]);

  if (isLoading) {
    return (
      <div className="min-h-screen flex items-center justify-center bg-dental-surface">
        <div className="w-10 h-10 border-2 border-primary border-t-transparent rounded-full animate-spin" />
      </div>
    );
  }

  if (!isLoggedIn) return null;

  const handleLogout = async () => {
    await logout();
    router.push(href('/'));
  };

  return (
    <div className={cn('min-h-screen bg-dental-surface flex', isRTL && 'flex-row-reverse')}>

      {/* ── Sidebar ────────────────────────────────────────────────────── */}
      <aside className={cn(
        'w-64 bg-deep-blue flex flex-col shrink-0',
        'hidden lg:flex sticky top-0 h-screen'
      )}>
        {/* Logo */}
        <div className="p-6 border-b border-white/10">
          <Link href={href('/')} className="flex items-center gap-3">
            <div className="w-9 h-9 bg-primary rounded-xl flex items-center justify-center">
              <span className="text-white font-bold" style={{ fontFamily: 'Cormorant Garamond, serif' }}>D</span>
            </div>
            <div>
              <div className="text-white font-bold text-sm" style={{ fontFamily: 'Cormorant Garamond, serif' }}>
                Dental Center
              </div>
              <div className="text-[10px] text-white/40 tracking-wider">
                {isRTL ? 'بوابة المريض' : 'Patient Portal'}
              </div>
            </div>
          </Link>
        </div>

        {/* Patient info */}
        <div className="px-4 py-4 border-b border-white/10">
          <div className="flex items-center gap-3">
            <div className="w-10 h-10 bg-primary/40 rounded-full flex items-center justify-center">
              <span className="text-white font-bold text-sm">
                {patient?.name?.charAt(0) || 'P'}
              </span>
            </div>
            <div className="min-w-0">
              <div className="text-white text-sm font-semibold truncate">{patient?.name}</div>
              <div className="text-white/40 text-xs">{patient?.phone}</div>
            </div>
          </div>
        </div>

        {/* Nav */}
        <nav className="flex-1 p-4 space-y-1">
          {navItems.map(({ icon: Icon, keyLabel, path }) => {
            const isActive = pathname === href(path) || pathname.startsWith(href(path) + '/');
            return (
              <Link
                key={path}
                href={href(path)}
                className={cn(
                  'flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-medium',
                  isActive
                    ? 'bg-white/15 text-white border border-white/10'
                    : 'text-white/55 hover:bg-white/8 hover:text-white'
                )}
              >
                <Icon size={17} />
                <span>{t(keyLabel as any)}</span>
                {isActive && (
                  <span className={cn('ml-auto', isRTL && 'mr-auto ml-0')}>
                    {isRTL ? <ChevronLeft size={14} /> : <ChevronRight size={14} />}
                  </span>
                )}
              </Link>
            );
          })}
        </nav>

        {/* Bottom actions */}
        <div className="p-4 border-t border-white/10 space-y-1">
          <Link
            href={href('/')}
            className="flex items-center gap-3 px-4 py-2.5 rounded-xl text-white/45
                       hover:bg-white/8 hover:text-white transition-all text-sm"
          >
            <Home size={16} />
            {isRTL ? 'العودة للموقع' : 'Back to Website'}
          </Link>
          <button
            onClick={handleLogout}
            className="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-white/45
                       hover:bg-white/8 hover:text-white transition-all text-sm"
          >
            <LogOut size={16} />
            {tc('logout')}
          </button>
        </div>
      </aside>

      {/* ── Main ───────────────────────────────────────────────────────── */}
      <div className="flex-1 min-w-0 flex flex-col">

        {/* Mobile top bar */}
        <div className="lg:hidden bg-deep-blue px-4 py-3 flex items-center justify-between">
          <Link href={href('/')} className="flex items-center gap-2">
            <div className="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
              <span className="text-white font-bold text-sm">D</span>
            </div>
            <span className="text-white font-bold text-sm">Dental Center</span>
          </Link>
          <div className="flex gap-2">
            {navItems.slice(0, 3).map(({ icon: Icon, path }) => (
              <Link
                key={path}
                href={href(path)}
                className={cn(
                  'w-9 h-9 rounded-xl flex items-center justify-center transition-colors',
                  pathname.includes(path.split('/').pop()!)
                    ? 'bg-white/20 text-white'
                    : 'text-white/50 hover:bg-white/10'
                )}
              >
                <Icon size={17} />
              </Link>
            ))}
          </div>
        </div>

        {/* Activation pending banner */}
        {patient?.status === 'pending' && (
          <div className="bg-amber-50 border-b border-amber-200 px-6 py-3">
            <div className="max-w-5xl mx-auto flex items-center gap-3 text-amber-800 text-sm">
              <TriangleAlert size={18} className="shrink-0" />
              <span className="flex-1">
                {isRTL
                  ? 'حسابك لم يتم تفعيله بعد. يرجى التحقق من بريدك الإلكتروني لتفعيل حسابك.'
                  : 'Your account is not yet activated. Please check your email to activate your account.'}
              </span>
              {patient?.email && (
                <Link
                  href={href('/patient-portal/activate')}
                  className="flex items-center gap-1.5 text-amber-900 font-semibold hover:underline shrink-0"
                >
                  <Mail size={16} />
                  {isRTL ? 'إعادة إرسال التفعيل' : 'Resend Activation'}
                </Link>
              )}
            </div>
          </div>
        )}

        {/* Page content */}
        <main className="flex-1 p-6 md:p-8 max-w-5xl w-full mx-auto">
          {children}
        </main>

      </div>
    </div>
  );
}
