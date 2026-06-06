import type { Metadata } from 'next';
import { getLocale } from 'next-intl/server';
import Link from 'next/link';
import { getBeforeAfters } from '@/lib/api';
import PublicLayout from '@/components/layout/PublicLayout';
import BeforeAfterSection from '@/components/sections/BeforeAfterSection';

export const metadata: Metadata = { title: 'Before & After' };

export default async function BeforeAfterPage() {
  const locale = await getLocale();
  const isRTL  = locale === 'ar';
  const href   = (p: string) => isRTL ? `/ar${p}` : p;

  let cases: any[] = [];
  try { const res = await getBeforeAfters(); cases = res.data?.data ?? []; } catch {}

  return (
    <PublicLayout>
      <div>
        {/* Hero */}
        <section
          className="py-24 text-white relative overflow-hidden"
          style={{ background: 'linear-gradient(135deg, #17324D, #0e406e, #0D5C9F)' }}
        >
          <div className="absolute inset-0 opacity-[0.05]"
            style={{ backgroundImage: 'radial-gradient(circle, rgba(255,255,255,0.9) 1px, transparent 1px)', backgroundSize: '36px 36px' }} />
          <div className="max-w-7xl mx-auto px-4 text-center relative z-10">
            <span className="inline-block bg-white/15 text-white text-xs font-semibold tracking-widest uppercase
                             px-4 py-1.5 rounded-full border border-white/20 mb-5">
              {isRTL ? 'نتائج حقيقية' : 'Real Results'}
            </span>
            <h1
              className="text-4xl md:text-5xl font-bold mb-5"
              style={{ fontFamily: 'Cormorant Garamond, serif' }}
            >
              {isRTL ? 'قبل وبعد' : 'Before & After'}
            </h1>
            <p className="text-white/75 text-lg max-w-2xl mx-auto mb-3">
              {isRTL
                ? 'تحولات حقيقية من مرضى حقيقيين. اسحب المتزلج لترى الفرق.'
                : 'Real transformations from real patients. Drag the slider to reveal the difference.'}
            </p>
            <p className="text-white/50 text-sm">
              {isRTL ? '← اسحب لترى التحول →' : '← Drag to reveal the transformation →'}
            </p>
          </div>
        </section>

        {/* Gallery reuses BeforeAfterSection */}
        <div className="py-8">
          <BeforeAfterSection cases={cases} />
        </div>

        {/* CTA */}
        <section className="py-16 bg-white text-center border-t border-gray-100">
          <div className="max-w-7xl mx-auto px-4">
            <h2
              className="text-2xl font-bold text-deep-blue mb-4"
              style={{ fontFamily: 'Cormorant Garamond, serif' }}
            >
              {isRTL ? 'هل أنت مستعد لتحويل ابتسامتك؟' : 'Ready to Transform Your Smile?'}
            </h2>
            <p className="text-gray-500 mb-8 max-w-lg mx-auto">
              {isRTL
                ? 'احجز استشارة مجانية واكتشف ما يمكن أن تحققه لك.'
                : 'Book a free consultation and discover what we can achieve for you.'}
            </p>
            <Link
              href={href('/booking')}
              className="inline-block bg-primary hover:bg-primary-700 text-white font-bold
                         px-12 py-4 rounded-2xl transition-colors shadow-primary"
            >
              {isRTL ? 'ابدأ رحلتك اليوم' : 'Start Your Journey Today'}
            </Link>
          </div>
        </section>
      </div>
    </PublicLayout>
  );
}
