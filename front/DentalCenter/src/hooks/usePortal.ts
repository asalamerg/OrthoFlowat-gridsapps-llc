import { useQuery } from '@tanstack/react-query';
import {
  getPatientDashboard, getPatientAppointments,
  getPatientInvoices, getPatientRewards,
} from '@/lib/api';
import { useAuth } from '@/lib/auth-context';

export function usePortalDashboard() {
  const { isLoggedIn } = useAuth();
  return useQuery({
    queryKey:  ['portal-dashboard'],
    queryFn:   () => getPatientDashboard().then(r => r.data?.data),
    enabled:   isLoggedIn,
    staleTime: 60_000,
  });
}

export function usePortalAppointments(params?: { status?: string; page?: number }) {
  const { isLoggedIn } = useAuth();
  return useQuery({
    queryKey:  ['portal-appointments', params],
    queryFn:   () => getPatientAppointments(params).then(r => r.data?.data?.appointments ?? []),
    enabled:   isLoggedIn,
    staleTime: 30_000,
  });
}

export function usePortalInvoices(params?: { status?: string }) {
  const { isLoggedIn } = useAuth();
  return useQuery({
    queryKey:  ['portal-invoices', params],
    queryFn:   () => getPatientInvoices(params).then(r => r.data?.data),
    enabled:   isLoggedIn,
    staleTime: 60_000,
  });
}

export function usePortalRewards() {
  const { isLoggedIn } = useAuth();
  return useQuery({
    queryKey:  ['portal-rewards'],
    queryFn:   () => getPatientRewards().then(r => r.data?.data),
    enabled:   isLoggedIn,
    staleTime: 60_000,
  });
}
