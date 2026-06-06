'use client';

import { useLocale, useTranslations } from 'next-intl';
import { useQuery } from '@tanstack/react-query';
import { Gift, TrendingUp, Star, Loader2 } from 'lucide-react';
import { getPatientRewards } from '@/lib/api';
import { cn, formatDate } from '@/lib/utils';
import PortalLayout from '@/components/portal/PortalLayout';
import { useAuth } from '@/lib/auth-context';

// Available rewards catalogue
const REWARDS = [
  { title_en: 'Free Whitening Session',   title_ar: 'جلسة تبييض مجانية',     points: 500, icon: '☀️' },
  { title_en: '$50 Treatment Discount',   title_ar: 'خصم 50₪ على العلاج',    points: 500, icon: '💰' },
  { title_en: 'Free Checkup & Cleaning',  title_ar: 'فحص وتنظيف مجاني',      points: 300, icon: '🦷' },
  { title_en: 'Priority Booking Access',  title_ar: 'حجز أولوي',              points: 200, icon: '⚡' },
];

export default function RewardsPage() {
  const t      = useTranslations('portal');
  const locale = useLocale();
  const isRTL  = locale === 'ar';
  const { patient } = useAuth();

  const { data, isLoading } = useQuery({
    queryKey: ['patient-rewards'],
    queryFn:  () => getPatientRewards().then(r => r.data?.data),
  });

  const totalPoints   = data?.total_points      ?? patient?.total_points ?? 0;
  const earned        = data?.breakdown?.earned  ?? 0;
  const redeemed      = data?.breakdown?.redeemed ?? 0;
  const transactions  = data?.transactions       ?? [];
  const nextMilestone = 1000;
  const progress      = Math.min(100, Math.round((totalPoints / nextMilestone) * 100));

  return (
    <PortalLayout>
      <div className="space-y-6">
        <h1
          className="text-2xl font-bold text-deep-blue"
          style={{ fontFamily: 'Cormorant Garamond, serif' }}
        >
          {t('rewards')}
        </h1>

        {/* Balance card */}
        <div className="rounded-2xl p-6 text-white relative overflow-hidden"
          style={{ background: 'linear-gradient(135deg, #d97706, #f59e0b)' }}>
          <div className="absolute top-0 right-0 w-40 h-40 bg-white/10 rounded-full translate-x-1/3 -translate-y-1/3" />
          <div className={cn('flex items-center justify-between relative', isRTL && 'flex-row-reverse')}>
            <div className={isRTL ? 'text-right' : ''}>
              <div className="text-white/75 text-sm mb-1">{t('points.balance')}</div>
              {isLoading
                ? <div className="h-12 w-32 bg-white/20 rounded-xl animate-pulse" />
                : <div className="text-5xl font-bold">{totalPoints.toLocaleString()}</div>
              }
              <div className="text-white/60 text-sm mt-1">
                ≈ {Math.round(totalPoints / 10)} {isRTL ? '₪ قيمة ائتمانية' : '₪ credit value'}
              </div>
            </div>
            <Gift size={56} className="text-white/20" />
          </div>
          <div className={cn('mt-5 grid grid-cols-2 gap-4 border-t border-white/20 pt-4', isRTL && 'text-right')}>
            <div>
              <div className="text-white/60 text-xs mb-0.5">{t('points.earned')}</div>
              <div className="font-bold text-lg">{earned.toLocaleString()} pts</div>
            </div>
            <div>
              <div className="text-white/60 text-xs mb-0.5">{t('points.redeemed')}</div>
              <div className="font-bold text-lg">{redeemed.toLocaleString()} pts</div>
            </div>
          </div>
        </div>

        {/* Progress to next milestone */}
        <div className="bg-white rounded-2xl border border-gray-100 shadow-card p-6">
          <h3 className={cn('font-bold text-deep-blue mb-4 flex items-center gap-2', isRTL && 'flex-row-reverse')}>
            <TrendingUp size={17} className="text-primary" />
            {isRTL ? 'التقدم نحو المكافأة التالية' : 'Next Reward Milestone'}
          </h3>
          <div className={cn('flex justify-between text-sm mb-2', isRTL && 'flex-row-reverse')}>
            <span className="text-gray-400">
              {isRTL ? `التقدم نحو ${nextMilestone} نقطة` : `Progress to ${nextMilestone} pts`}
            </span>
            <span className="font-semibold text-amber-600">{totalPoints} / {nextMilestone}</span>
          </div>
          <div className="h-3 bg-gray-100 rounded-full overflow-hidden">
            <div
              className="h-full rounded-full transition-all duration-700"
              style={{
                width: `${progress}%`,
                background: 'linear-gradient(90deg, #f59e0b, #d97706)',
              }}
            />
          </div>
          <p className="text-xs text-gray-400 mt-2">
            {totalPoints < nextMilestone
              ? (isRTL
                  ? `${nextMilestone - totalPoints} نقطة متبقية لفتح جلسة تبييض مجانية`
                  : `${nextMilestone - totalPoints} more points unlock a Free Whitening Session`)
              : (isRTL ? 'يمكنك استبدال نقاطك الآن!' : 'You can redeem your points now!')
            }
          </p>
        </div>

        {/* Available rewards */}
        <div className="bg-white rounded-2xl border border-gray-100 shadow-card p-6">
          <h2 className="font-bold text-deep-blue mb-5">
            {isRTL ? 'المكافآت المتاحة' : 'Available Rewards'}
          </h2>
          <div className="grid md:grid-cols-2 gap-3">
            {REWARDS.map((r) => {
              const canRedeem = totalPoints >= r.points;
              return (
                <div
                  key={r.title_en}
                  className={cn(
                    'flex items-center gap-4 p-4 rounded-xl border transition-all',
                    canRedeem
                      ? 'border-amber-200 bg-amber-50'
                      : 'border-gray-100 bg-dental-surface',
                    isRTL && 'flex-row-reverse'
                  )}
                >
                  <span className="text-2xl shrink-0">{r.icon}</span>
                  <div className="flex-1 min-w-0">
                    <div className={cn('font-semibold text-dark-text text-sm', isRTL && 'text-right')}>
                      {isRTL ? r.title_ar : r.title_en}
                    </div>
                    <div className={cn('flex items-center gap-1 text-xs text-amber-600 mt-0.5', isRTL && 'flex-row-reverse')}>
                      <Star size={10} className="fill-amber-400 text-amber-400" />
                      {r.points} pts
                    </div>
                  </div>
                  <button
                    disabled={!canRedeem}
                    className={cn(
                      'shrink-0 text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors',
                      canRedeem
                        ? 'bg-amber-500 hover:bg-amber-600 text-white'
                        : 'bg-gray-100 text-gray-400 cursor-not-allowed'
                    )}
                  >
                    {canRedeem
                      ? (isRTL ? 'استبدل' : 'Redeem')
                      : (isRTL ? `تحتاج ${r.points - totalPoints}+` : `Need ${r.points - totalPoints} more`)
                    }
                  </button>
                </div>
              );
            })}
          </div>
        </div>

        {/* Points history */}
        {transactions.length > 0 && (
          <div className="bg-white rounded-2xl border border-gray-100 shadow-card p-6">
            <h2 className="font-bold text-deep-blue mb-5">
              {isRTL ? 'سجل النقاط' : 'Points History'}
            </h2>
            {isLoading ? (
              <div className="flex justify-center py-8"><Loader2 className="animate-spin text-primary" size={28} /></div>
            ) : (
              <div className="space-y-3">
                {transactions.map((tx: any) => (
                  <div key={tx.id} className={cn('flex items-center justify-between py-3 border-b border-gray-50 last:border-0', isRTL && 'flex-row-reverse')}>
                    <div className={isRTL ? 'text-right' : ''}>
                      <div className="text-sm font-medium text-dark-text">{tx.notes || (isRTL ? 'معاملة نقاط' : 'Points transaction')}</div>
                      <div className="text-xs text-gray-400 mt-0.5">{formatDate(tx.created_at, 'dd MMM yyyy', locale)}</div>
                    </div>
                    <span className={cn(
                      'font-bold text-sm',
                      tx.type === 'earn' ? 'text-green-600' : 'text-red-500'
                    )}>
                      {tx.type === 'earn' ? '+' : '-'}{Math.abs(tx.points)}
                    </span>
                  </div>
                ))}
              </div>
            )}
          </div>
        )}

      </div>
    </PortalLayout>
  );
}
