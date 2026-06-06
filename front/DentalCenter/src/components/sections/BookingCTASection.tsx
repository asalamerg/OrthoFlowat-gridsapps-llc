'use client';

import Link from 'next/link';
import { useLocale, useTranslations } from 'next-intl';
import { motion } from 'framer-motion';
import { Calendar, ArrowRight, ArrowLeft, MessageCircle } from 'lucide-react';
import { cn } from '@/lib/utils';

export default function BookingCTASection({ whatsapp }: { whatsapp?: string }) {
  const t      = useTranslations();
  const locale = useLocale();
  const isRTL  = locale === 'ar';
  const href   = (p: string) => isRTL ? `/ar${p}` : p;
  const waLink = `https://wa.me/${(whatsapp || '').replace(/\D/,'')}`;

  return (
    <section className="py-20 md:py-28 bg-dental-surface">
      <div className="max-w-7xl mx-auto px-4">
        <motion.div
          initial={{ opacity: 0, y: 24 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true }}
          className="rounded-3xl overflow-hidden relative"
          style={{ background: 'linear-gradient(135deg, #17324D 0%, #0a3d6b 40%, #0D5C9F 100%)' }}
        >
          {/* Decorative elements */}
          <div className="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full translate-x-1/3 -translate-y-1/3 blur-2xl pointer-events-none" />
          <div className="absolute bottom-0 left-0 w-64 h-64 bg-gold/10 rounded-full -translate-x-1/3 translate-y-1/3 blur-2xl pointer-events-none" />

          {/* Gold top line */}
          <div className="h-1 w-full bg-gradient-gold absolute top-0" />

          <div className={cn(
            'relative px-8 py-16 md:px-16 flex flex-col md:flex-row items-center justify-between gap-10',
            isRTL && 'md:flex-row-reverse'
          )}>
            {/* Text */}
            <div className={cn('max-w-xl', isRTL && 'text-right')}>
              <span className="inline-block text-xs font-semibold tracking-widest uppercase
                               bg-white/15 text-white px-4 py-1.5 rounded-full mb-6 border border-white/20">
                {isRTL ? 'احجز الآن' : 'Get Started Today'}
              </span>
              <h2
                className="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-5 leading-tight"
                style={{ fontFamily: 'Cormorant Garamond, serif' }}
              >
                {isRTL
                  ? 'ابدأ رحلة ابتسامتك المثالية اليوم'
                  : 'Start Your Perfect Smile Journey Today'
                }
              </h2>
              <p className="text-white/70 text-lg leading-relaxed">
                {isRTL
                  ? 'احجز استشارتك المجانية واكتشف كيف يمكننا تحويل ابتسامتك.'
                  : 'Book your free consultation and discover how we can transform your smile.'
                }
              </p>
            </div>

            {/* Buttons */}
            <div className="flex flex-col gap-4 shrink-0">
              <Link
                href={href('/booking')}
                className="inline-flex items-center justify-center gap-3 bg-white text-primary
                           font-bold px-8 py-4 rounded-xl hover:bg-soft-blue transition-all
                           shadow-lg hover:shadow-xl hover:-translate-y-0.5 text-base min-w-52"
              >
                <Calendar size={20} />
                {t('booking.title')}
                {isRTL ? <ArrowLeft size={18} /> : <ArrowRight size={18} />}
              </Link>
              {whatsapp && (
                <a
                  href={waLink}
                  target="_blank" rel="noreferrer"
                  className="inline-flex items-center justify-center gap-3 bg-green-500 hover:bg-green-600
                             text-white font-bold px-8 py-4 rounded-xl transition-all text-base min-w-52"
                >
                  <MessageCircle size={20} />
                  {isRTL ? 'تواصل عبر واتساب' : 'WhatsApp Us'}
                </a>
              )}
            </div>
          </div>
        </motion.div>
      </div>
    </section>
  );
}
