'use client';

import Link from 'next/link';
import { useState, useEffect } from 'react';
import { useLocale, useTranslations } from 'next-intl';
import { useSearchParams } from 'next/navigation';
import { useQuery, useQueryClient } from '@tanstack/react-query';
import { Calendar, Clock, User, Loader2 } from 'lucide-react';
import { getPatientAppointments, claimPatientAppointment } from '@/lib/api';
import { cn, formatDate, formatTime, statusColors } from '@/lib/utils';
import PortalLayout from '@/components/portal/PortalLayout';

export default function AppointmentsPage() {
  const t      = useTranslations('portal');
  const locale = useLocale();
  const isRTL  = locale === 'ar';
  const href   = (p: string) => isRTL ? `/ar${p}` : p;

  const searchParams = useSearchParams();
  const queryClient = useQueryClient();
  const [tab, setTab] = useState<'upcoming' | 'past'>('upcoming');
  const [claimDone, setClaimDone] = useState(false);

  useEffect(() => {
    const urlClaim = searchParams.get('claim');
    const pendingId = urlClaim
      || (typeof window !== 'undefined' ? sessionStorage.getItem('patient_last_booking_id') : null);
    if (!pendingId || claimDone) return;

    claimPatientAppointment(Number(pendingId))
      .catch(() => { /* route may be unavailable on older API */ })
      .finally(() => {
        if (!urlClaim) sessionStorage.removeItem('patient_last_booking_id');
        setClaimDone(true);
        queryClient.invalidateQueries({ queryKey: ['patient-appointments'] });
        queryClient.invalidateQueries({ queryKey: ['patient-dashboard'] });
      });
  }, [claimDone, searchParams, queryClient]);

  const { data, isLoading } = useQuery({
    queryKey: ['patient-appointments', claimDone],
    queryFn:  () => getPatientAppointments({ per_page: 50 }).then(r => r.data?.data?.appointments ?? []),
  });

  const upcoming = (data ?? []).filter((a: any) => ['pending', 'confirmed'].includes(a.status));
  const past     = (data ?? []).filter((a: any) => ['completed', 'cancelled', 'no_show', 'rescheduled'].includes(a.status));
  const shown    = tab === 'upcoming' ? upcoming : past;

  return (
    <PortalLayout>
      <div className="space-y-6">
        <div className={cn('flex items-center justify-between', isRTL && 'flex-row-reverse')}>
          <h1
            className="text-2xl font-bold text-deep-blue"
            style={{ fontFamily: 'Cormorant Garamond, serif' }}
          >
            {t('appointments')}
          </h1>
          <Link
            href={href('/patient-portal/book')}
            className="bg-primary text-white font-semibold px-5 py-2.5 rounded-xl text-sm
                       hover:bg-primary-700 transition-colors"
          >
            + {isRTL ? 'احجز موعداً' : 'Book New'}
          </Link>
        </div>

        {/* Tabs */}
        <div className="flex bg-dental-surface rounded-xl p-1 w-fit gap-1">
          {(['upcoming', 'past'] as const).map((tb) => (
            <button
              key={tb}
              onClick={() => setTab(tb)}
              className={cn(
                'px-5 py-2 rounded-lg text-sm font-semibold transition-all',
                tab === tb
                  ? 'bg-white text-primary shadow-sm'
                  : 'text-gray-500 hover:text-gray-700'
              )}
            >
              {tb === 'upcoming'
                ? (isRTL ? `القادمة (${upcoming.length})` : `Upcoming (${upcoming.length})`)
                : (isRTL ? `السابقة (${past.length})` : `Past (${past.length})`)
              }
            </button>
          ))}
        </div>

        {/* List */}
        <div className="bg-white rounded-2xl border border-gray-100 shadow-card p-6">
          {isLoading ? (
            <div className="flex justify-center py-12">
              <Loader2 className="animate-spin text-primary" size={32} />
            </div>
          ) : shown.length === 0 ? (
            <div className="text-center py-12">
              <Calendar size={40} className="mx-auto mb-3 text-gray-300" />
              <p className="text-gray-400 text-sm">
                {tab === 'upcoming'
                  ? t('noAppointments')
                  : (isRTL ? 'لا توجد مواعيد سابقة' : 'No past appointments')}
              </p>
              {tab === 'upcoming' && (
                <Link href={href('/patient-portal/book')} className="mt-3 inline-block text-primary font-medium text-sm hover:underline">
                  {t('bookNow')}
                </Link>
              )}
            </div>
          ) : (
            <div className="space-y-4">
              {shown.map((appt: any) => (
                <div
                  key={appt.id}
                  className={cn(
                    'flex flex-col md:flex-row md:items-center gap-4 p-5 bg-dental-surface rounded-2xl border border-gray-100',
                    isRTL && 'md:flex-row-reverse'
                  )}
                >
                  {/* Date block */}
                  <div className="w-14 h-14 bg-primary rounded-xl flex flex-col items-center justify-center text-white shrink-0">
                    <span className="text-[10px] font-medium">{formatDate(appt.date, 'MMM', locale)}</span>
                    <span className="text-xl font-bold leading-tight">{formatDate(appt.date, 'd', locale)}</span>
                  </div>

                  {/* Info */}
                  <div className="flex-1 min-w-0">
                    <div className="font-bold text-dark-text">{appt.service?.title || (isRTL ? 'موعد طب الأسنان' : 'Dental Appointment')}</div>
                    <div className={cn('flex flex-wrap items-center gap-3 text-sm text-gray-400 mt-1', isRTL && 'flex-row-reverse')}>
                      {appt.doctor && (
                        <span className="flex items-center gap-1">
                          <User size={13} /> {appt.doctor.name}
                        </span>
                      )}
                      {appt.start_time && (
                        <span className="flex items-center gap-1">
                          <Clock size={13} /> {formatTime(appt.start_time)}
                          {appt.end_time && ` — ${formatTime(appt.end_time)}`}
                        </span>
                      )}
                      <span className="flex items-center gap-1">
                        <Calendar size={13} /> {appt.reference}
                      </span>
                    </div>
                  </div>

                  {/* Status + actions */}
                  <div className={cn('flex items-center gap-3 shrink-0', isRTL && 'flex-row-reverse')}>
                    <span className={cn('status-badge text-xs', statusColors[appt.status] || '')}>
                      {t(`status.${appt.status}` as any)}
                    </span>
                    {appt.status === 'pending' && (
                      <Link
                        href={href(`/patient-portal/book?reschedule=${appt.id}`)}
                        className="text-xs border border-gray-200 text-gray-600 font-medium
                                   px-3 py-1.5 rounded-lg hover:border-primary hover:text-primary transition-colors"
                      >
                        {t('reschedule')}
                      </Link>
                    )}
                  </div>
                </div>
              ))}
            </div>
          )}
        </div>
      </div>
    </PortalLayout>
  );
}
