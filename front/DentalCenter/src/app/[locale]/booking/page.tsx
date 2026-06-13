import type { Metadata } from 'next';
import { getTranslations } from 'next-intl/server';
import PublicLayout from '@/components/layout/PublicLayout';
import BookingWizard from '@/components/booking/BookingWizard';
import BookingRedirect from '@/components/booking/BookingRedirect';

export async function generateMetadata({ params: { locale } }: { params: { locale: string } }): Promise<Metadata> {
  const t = await getTranslations({ locale, namespace: 'booking' });
  return { title: t('title') };
}

export default function BookingPage({
  searchParams,
}: {
  searchParams: { service?: string; doctor?: string; reschedule?: string; guest?: string };
}) {
  return (
    <PublicLayout>
      <BookingRedirect />
      <BookingWizard
        preServiceId={searchParams.service ? Number(searchParams.service) : undefined}
        preDoctorId={searchParams.doctor   ? Number(searchParams.doctor)  : undefined}
        rescheduleId={searchParams.reschedule ? Number(searchParams.reschedule) : undefined}
      />
    </PublicLayout>
  );
}
