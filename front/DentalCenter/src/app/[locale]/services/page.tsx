import type { Metadata } from 'next';
import { getTranslations } from 'next-intl/server';
import { getLocale } from 'next-intl/server';
import PublicLayout from '@/components/layout/PublicLayout';
import ServicesClient from './ServicesClient';
import { getServices } from '@/lib/api';

export async function generateMetadata(): Promise<Metadata> {
  return { title: 'Our Services' };
}

export default async function ServicesPage() {
  let services: any[] = [];
  try {
    const res = await getServices();
    const raw = res.data?.data;
    // API may return a plain array or a paginated object { data: [...], pagination }
    services = Array.isArray(raw) ? raw : (raw?.data ?? []);
  } catch {}

  return (
    <PublicLayout>
      <ServicesClient services={services} />
    </PublicLayout>
  );
}
