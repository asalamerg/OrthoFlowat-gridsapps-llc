import { useQuery } from '@tanstack/react-query';
import { getSettings } from '@/lib/api';

export function useSettings() {
  return useQuery({
    queryKey: ['settings'],
    queryFn:  () => getSettings().then(r => r.data?.data ?? {}),
    staleTime: 5 * 60 * 1000, // 5 minutes
    retry: 1,
  });
}
