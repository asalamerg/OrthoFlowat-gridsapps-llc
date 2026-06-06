import type { Metadata } from 'next';
import { getLocale } from 'next-intl/server';
import PublicLayout from '@/components/layout/PublicLayout';
import SmileSimulator from '@/components/SmileSimulator';

export async function generateMetadata(): Promise<Metadata> {
  return {
    title: 'Smile Simulation — See Your New Smile Before Treatment',
    description: 'Upload a photo, adjust whitening and veneer effects, and preview your new smile instantly.',
  };
}

export default async function SmileSimulationPage() {
  return (
    <PublicLayout>
      <SmileSimulator />
    </PublicLayout>
  );
}
