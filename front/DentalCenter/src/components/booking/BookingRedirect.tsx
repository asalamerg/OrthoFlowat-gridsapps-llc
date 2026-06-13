'use client';

import { useEffect } from 'react';
import { useRouter, useSearchParams } from 'next/navigation';
import { useLocale } from 'next-intl';
import { useAuth } from '@/lib/auth-context';

/** Sends logged-in patients to portal booking instead of the public guest flow. */
export default function BookingRedirect() {
  const { isLoggedIn, isLoading } = useAuth();
  const router = useRouter();
  const searchParams = useSearchParams();
  const locale = useLocale();
  const isRTL = locale === 'ar';
  const prefix = isRTL ? '/ar' : '';

  useEffect(() => {
    if (isLoading || !isLoggedIn || searchParams.get('guest') === '1') return;

    const qs = searchParams.toString();
    router.replace(`${prefix}/patient-portal/book${qs ? `?${qs}` : ''}`);
  }, [isLoading, isLoggedIn, searchParams, router, prefix]);

  return null;
}
