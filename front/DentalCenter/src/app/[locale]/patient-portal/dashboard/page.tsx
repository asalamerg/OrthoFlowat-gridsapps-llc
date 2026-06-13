'use client';

import Link from 'next/link';
import { useLocale, useTranslations } from 'next-intl';
import { useQuery } from '@tanstack/react-query';
import {
  Calendar, FileText, Gift, TrendingUp,
  AlertCircle, ArrowRight, ArrowLeft, Loader2
} from 'lucide-react';
import { getPatientDashboard } from '@/lib/api';
import { cn, formatCurrency, formatDate, formatTime, statusColors } from '@/lib/utils';
import PortalLayout from '@/components/portal/PortalLayout';
import { useAuth } from '@/lib/auth-context';

export default function DashboardPage() {
  const t      = useTranslations('portal');
  const locale = useLocale();
  const isRTL  = locale === 'ar';
  const { patient } = useAuth();
  const href   = (p: string) => isRTL ? `/ar${p}` : p;

  const { data, isLoading } = useQuery({
    queryKey: ['patient-dashboard'],
    queryFn:  () => getPatientDashboard().then(r => r.data?.data),
  });

  const upcoming = data?.upcoming_appointments ?? [];
  const recentInvoices = data?.recent_invoices ?? [];
  const stats = data?.stats ?? {};

  return (
    <PortalLayout>
      <div className="space-y-6">

        {/* Welcome banner */}
        <div
          className="rounded-2xl p-6 text-white"
          style={{ background: 'linear-gradient(135deg, #0D5C9F, #3A88C9)' }}
        >
          <div className={cn('flex items-center justify-between gap-4', isRTL && 'flex-row-reverse')}>
            <div className={isRTL ? 'text-right' : ''}>
              <h1
                className="text-2xl font-bold mb-1"
                style={{ fontFamily: 'Cormorant Garamond, serif' }}
              >
                {isRTL ? `مرحباً، ${patient?.name?.split(' ')[0]} 👋` : `Welcome back, ${patient?.name?.split(' ')[0] || 'there'} 👋`}
              </h1>
              <p className="text-white/80 text-sm">
                {upcoming.length > 0
                  ? (isRTL
                      ? `لديك ${upcoming.length} موعد قادم`
                      : `You have ${upcoming.length} upcoming appointment${upcoming.length > 1 ? 's' : ''}`)
                  : (isRTL ? 'لا توجد مواعيد قادمة' : 'No upcoming appointments')
                }
              </p>
            </div>
            <Link
              href={href('/patient-portal/book')}
              className="shrink-0 bg-white text-primary font-bold px-5 py-2.5 rounded-xl
                         hover:bg-soft-blue transition-colors text-sm"
            >
              + {isRTL ? 'احجز موعداً' : 'Book Appointment'}
            </Link>
          </div>
        </div>

        {/* Stat cards */}
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          {[
            {
              icon: Calendar,
              label: isRTL ? 'إجمالي المواعيد' : 'Total Appointments',
              value: isLoading ? '—' : stats.total_appointments ?? 0,
              sub:   isRTL ? `${stats.completed ?? 0} مكتمل` : `${stats.completed ?? 0} completed`,
              color: 'bg-blue-50 text-blue-600',
              href:  href('/patient-portal/appointments'),
            },
            {
              icon: AlertCircle,
              label: isRTL ? 'الرصيد المستحق' : 'Outstanding Balance',
              value: isLoading ? '—' : formatCurrency(data?.outstanding_balance ?? 0, 'ILS', locale),
              sub:   isRTL ? 'انقر لعرض الفواتير' : 'Click to view invoices',
              color: (data?.outstanding_balance ?? 0) > 0 ? 'bg-red-50 text-red-600' : 'bg-green-50 text-green-600',
              href:  href('/patient-portal/invoices'),
              urgent: (data?.outstanding_balance ?? 0) > 0,
            },
            {
              icon: Gift,
              label: isRTL ? 'نقاط المكافآت' : 'Reward Points',
              value: isLoading ? '—' : `${patient?.total_points ?? stats.reward_points ?? 0} pts`,
              sub:   isRTL ? 'انقر لاستبدال النقاط' : 'Click to redeem rewards',
              color: 'bg-amber-50 text-amber-600',
              href:  href('/patient-portal/rewards'),
            },
          ].map((card) => (
            <Link
              key={card.label}
              href={card.href}
              className="bg-white rounded-2xl p-5 border border-gray-100 shadow-card
                         hover:shadow-card-hover transition-all group"
            >
              <div className={cn('flex items-start justify-between mb-3', isRTL && 'flex-row-reverse')}>
                <div className={`w-10 h-10 rounded-xl ${card.color} flex items-center justify-center`}>
                  <card.icon size={18} />
                </div>
                {card.urgent && <AlertCircle size={16} className="text-red-500" />}
              </div>
              <div className="text-xs text-gray-400 mb-1">{card.label}</div>
              <div className="font-bold text-dark-text text-xl group-hover:text-primary transition-colors">
                {isLoading
                  ? <div className="h-6 w-24 bg-gray-100 rounded animate-pulse" />
                  : card.value
                }
              </div>
              <div className="text-xs text-gray-400 mt-1">{card.sub}</div>
            </Link>
          ))}
        </div>

        {/* Upcoming appointments */}
        <div className="bg-white rounded-2xl border border-gray-100 shadow-card p-6">
          <div className={cn('flex items-center justify-between mb-5', isRTL && 'flex-row-reverse')}>
            <h2
              className="font-bold text-deep-blue text-lg"
              style={{ fontFamily: 'Cormorant Garamond, serif' }}
            >
              {t('upcomingAppointments')}
            </h2>
            <Link
              href={href('/patient-portal/appointments')}
              className={cn('flex items-center gap-1 text-primary text-sm font-medium hover:underline', isRTL && 'flex-row-reverse')}
            >
              {isRTL ? 'عرض الكل' : 'View all'}
              {isRTL ? <ArrowLeft size={14} /> : <ArrowRight size={14} />}
            </Link>
          </div>

          {isLoading ? (
            <div className="space-y-3">
              {[1, 2].map((i) => (
                <div key={i} className="h-16 bg-gray-100 rounded-xl animate-pulse" />
              ))}
            </div>
          ) : upcoming.length === 0 ? (
            <div className="text-center py-8">
              <Calendar size={36} className="mx-auto mb-2 text-gray-300" />
              <p className="text-gray-400 text-sm">{t('noAppointments')}</p>
              <Link
                href={href('/patient-portal/book')}
                className="mt-3 inline-block text-primary text-sm font-medium hover:underline"
              >
                {t('bookNow')}
              </Link>
            </div>
          ) : (
            <div className="space-y-3">
              {upcoming.map((appt: any) => (
                <div
                  key={appt.id}
                  className={cn(
                    'flex items-center gap-4 p-4 bg-dental-surface rounded-xl border border-gray-100',
                    isRTL && 'flex-row-reverse'
                  )}
                >
                  <div className="w-12 h-12 bg-primary rounded-xl flex flex-col items-center justify-center text-white shrink-0">
                    <span className="text-[10px] font-medium leading-tight">
                      {formatDate(appt.date, 'MMM', locale)}
                    </span>
                    <span className="text-lg font-bold leading-tight">
                      {formatDate(appt.date, 'd', locale)}
                    </span>
                  </div>
                  <div className="flex-1 min-w-0">
                    <div className="font-semibold text-dark-text text-sm">{appt.service?.title || (isRTL ? 'موعد أسنان' : 'Dental Appointment')}</div>
                    <div className={cn('flex items-center gap-3 text-xs text-gray-400 mt-0.5', isRTL && 'flex-row-reverse')}>
                      {appt.doctor && <span>{appt.doctor.name}</span>}
                      {appt.start_time && <span>· {formatTime(appt.start_time)}</span>}
                    </div>
                  </div>
                  <span className={cn(
                    'status-badge text-xs shrink-0',
                    statusColors[appt.status] || 'bg-gray-50 text-gray-500 border-gray-100'
                  )}>
                    {t(`status.${appt.status}` as any) || appt.status}
                  </span>
                </div>
              ))}
            </div>
          )}
        </div>

        {/* Recent invoices */}
        {recentInvoices.length > 0 && (
          <div className="bg-white rounded-2xl border border-gray-100 shadow-card p-6">
            <div className={cn('flex items-center justify-between mb-5', isRTL && 'flex-row-reverse')}>
              <h2
                className="font-bold text-deep-blue text-lg"
                style={{ fontFamily: 'Cormorant Garamond, serif' }}
              >
                {t('recentInvoices')}
              </h2>
              <Link href={href('/patient-portal/invoices')} className="text-primary text-sm font-medium hover:underline">
                {isRTL ? 'عرض الكل' : 'View all'}
              </Link>
            </div>
            <div className="space-y-3">
              {recentInvoices.map((inv: any) => (
                <div key={inv.id} className={cn('flex items-center justify-between p-3 bg-dental-surface rounded-xl', isRTL && 'flex-row-reverse')}>
                  <div className={isRTL ? 'text-right' : ''}>
                    <div className="font-semibold text-dark-text text-sm">{inv.invoice_number}</div>
                    <div className="text-xs text-gray-400">{formatCurrency(inv.total, inv.currency, locale)}</div>
                  </div>
                  <div className={cn('flex items-center gap-3', isRTL && 'flex-row-reverse')}>
                    <span className={cn('status-badge text-xs', statusColors[inv.status] || '')}>
                      {t(`invoiceStatus.${inv.status}` as any)}
                    </span>
                    {inv.remaining_balance > 0 && (
                      <span className="text-red-600 text-xs font-semibold">
                        {formatCurrency(inv.remaining_balance, inv.currency, locale)} {isRTL ? 'متبقي' : 'due'}
                      </span>
                    )}
                  </div>
                </div>
              ))}
            </div>
          </div>
        )}

      </div>
    </PortalLayout>
  );
}
