import BookingWizard from '@/components/booking/BookingWizard';
import PortalLayout from '@/components/portal/PortalLayout';

export default function PortalBookPage({
  searchParams,
}: {
  searchParams: { service?: string; doctor?: string; reschedule?: string };
}) {
  return (
    <PortalLayout>
      <BookingWizard
        portalMode
        preServiceId={searchParams.service ? Number(searchParams.service) : undefined}
        preDoctorId={searchParams.doctor ? Number(searchParams.doctor) : undefined}
        rescheduleId={searchParams.reschedule ? Number(searchParams.reschedule) : undefined}
      />
    </PortalLayout>
  );
}
