import { getTranslations } from 'next-intl/server';
import { getSettings } from '@/lib/api';
import Header from '@/components/layout/Header';
import Footer from '@/components/layout/Footer';
import FloatingWidgets from '@/components/layout/FloatingWidgets';

export default async function PublicLayout({
  children,
}: {
  children: React.ReactNode;
}) {
  // Fetch clinic settings from Laravel API (server-side)
  let settings: Record<string, string> = {};
  try {
    const res = await getSettings();
    settings  = res.data?.data || {};
  } catch {
    // Use fallback values if API unavailable
  }

  return (
    <div className="flex flex-col min-h-screen">
      <Header settings={settings} />
      <main className="flex-1 pb-16 lg:pb-0">
        {children}
      </main>
      <Footer settings={settings} />
      <FloatingWidgets whatsapp={settings?.whatsapp || settings?.phone} />
    </div>
  );
}
