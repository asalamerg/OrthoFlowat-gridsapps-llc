'use client';

import { useState } from 'react';
import Link from 'next/link';
import Image from 'next/image';
import { useLocale, useTranslations } from 'next-intl';
import { motion, AnimatePresence } from 'framer-motion';
import { Clock, ArrowRight, ArrowLeft } from 'lucide-react';
import { cn, imageUrl, formatCurrency } from '@/lib/utils';
import type { Service } from '@/types';

const stagger = { visible: { transition: { staggerChildren: 0.06 } } };
const card    = { hidden: { opacity: 0, y: 16 }, visible: { opacity: 1, y: 0, transition: { duration: 0.45 } } };

export default function ServicesClient({ services }: { services: Service[] }) {
  const t      = useTranslations('services');
  const locale = useLocale();
  const isRTL  = locale === 'ar';
  const href   = (p: string) => isRTL ? `/ar${p}` : p;

  // Build category list from API data
  const cats = ['All', ...Array.from(new Set(services.map((s: any) => s.category).filter(Boolean)))];
  const [active, setActive] = useState('All');
  const filtered = active === 'All' ? services : services.filter((s: any) => s.category === active);

  return (
    <div>
      {/* ── Hero ────────────────────────────────────────────────────────── */}
      <section
        className="py-24 text-white relative overflow-hidden"
        style={{ background: 'linear-gradient(135deg, #17324D, #0e406e, #0D5C9F)' }}
      >
        <div className="absolute inset-0 opacity-[0.06]"
          style={{ backgroundImage: 'radial-gradient(circle, rgba(255,255,255,0.9) 1px, transparent 1px)', backgroundSize: '36px 36px' }} />
        <div className="max-w-7xl mx-auto px-4 text-center relative z-10">
          <span className="inline-block text-xs font-semibold tracking-widest uppercase
                           bg-white/15 text-white px-4 py-1.5 rounded-full mb-5 border border-white/20">
            {isRTL ? 'خدماتنا' : 'Our Services'}
          </span>
          <h1
            className="text-4xl md:text-5xl font-bold mb-5"
            style={{ fontFamily: 'Cormorant Garamond, serif' }}
          >
            {isRTL ? 'علاجات أسنان عالمية المستوى' : 'World-Class Dental Treatments'}
          </h1>
          <p className="text-white/75 text-lg max-w-2xl mx-auto">
            {isRTL
              ? 'من زراعة الأسنان المُغيِّرة للحياة إلى ابتسامات رائعة — نقدم الطيف الكامل من رعاية الأسنان المتميزة.'
              : 'From life-changing implants to stunning smile makeovers — we offer the full spectrum of premium dental care.'}
          </p>
        </div>
      </section>

      {/* ── Category tabs ────────────────────────────────────────────────── */}
      {cats.length > 1 && (
        <div className="bg-white border-b border-gray-100 sticky top-20 z-30 shadow-sm">
          <div className="max-w-7xl mx-auto px-4 py-3 flex gap-2 overflow-x-auto scrollbar-hide">
            {cats.map((cat) => (
              <button
                key={cat}
                onClick={() => setActive(cat)}
                className={cn(
                  'px-5 py-2 rounded-full text-sm font-semibold whitespace-nowrap transition-all',
                  active === cat
                    ? 'bg-primary text-white shadow-md shadow-primary/25'
                    : 'bg-dental-surface text-gray-500 hover:bg-soft-blue hover:text-primary'
                )}
              >
                {cat}
              </button>
            ))}
          </div>
        </div>
      )}

      {/* ── Services grid ─────────────────────────────────────────────────── */}
      <section className="py-16 bg-dental-surface">
        <div className="max-w-7xl mx-auto px-4">
          <AnimatePresence mode="wait">
            <motion.div
              key={active}
              initial="hidden"
              animate="visible"
              variants={stagger}
              className="grid md:grid-cols-2 lg:grid-cols-3 gap-6"
            >
              {filtered.map((s: Service) => (
                <motion.div key={s.id} variants={card}>
                  <div className="group bg-white rounded-2xl overflow-hidden shadow-card
                                  hover:shadow-card-hover transition-all duration-300 border border-gray-100
                                  hover:border-primary/30 hover:-translate-y-1">
                    {/* Image */}
                    <div className="relative h-52 overflow-hidden bg-soft-blue">
                      {s.image ? (
                        <Image
                          src={imageUrl(s.image)}
                          alt={s.title}
                          fill
                          className="object-cover group-hover:scale-105 transition-transform duration-500"
                          sizes="(max-width: 768px) 100vw, 33vw"
                        />
                      ) : (
                        <div className="absolute inset-0 flex items-center justify-center text-5xl">🦷</div>
                      )}
                      <div className="absolute inset-0 bg-gradient-to-t from-deep-blue/50 to-transparent
                                      opacity-0 group-hover:opacity-100 transition-opacity" />
                      {s.is_bookable && (
                        <span className="absolute top-3 left-3 bg-white/90 text-primary
                                         text-[10px] font-bold px-2.5 py-1 rounded-full">
                          {isRTL ? 'يمكن حجزه' : 'Bookable'}
                        </span>
                      )}
                    </div>

                    {/* Content */}
                    <div className="p-6">
                      <h3
                        className="font-bold text-deep-blue text-xl mb-2 group-hover:text-primary transition-colors"
                        style={{ fontFamily: 'Cormorant Garamond, serif' }}
                      >
                        {s.title}
                      </h3>
                      <p className="text-gray-500 text-sm leading-relaxed mb-4 line-clamp-2">
                        {s.short_description || s.description}
                      </p>
                      <div className={cn(
                        'flex items-center justify-between text-sm mb-5 border-t border-gray-100 pt-4',
                        isRTL && 'flex-row-reverse'
                      )}>
                        {s.duration_minutes && (
                          <span className="flex items-center gap-1.5 text-gray-400">
                            <Clock size={13} className="text-primary" />
                            {s.duration_minutes} {isRTL ? 'دقيقة' : 'min'}
                          </span>
                        )}
                        {s.price && (
                          <span className="text-primary font-semibold">
                            {t('startingFrom')} {formatCurrency(s.price, 'ILS', locale)}
                          </span>
                        )}
                      </div>
                      <div className={cn('flex gap-3', isRTL && 'flex-row-reverse')}>
                        <Link
                          href={href(`/services/${s.slug}`)}
                          className="flex-1 flex items-center justify-center gap-1.5 border border-gray-200
                                     text-gray-600 font-semibold text-sm py-2.5 rounded-xl
                                     hover:border-primary hover:text-primary transition-colors"
                        >
                          {t('learnMore')}
                          {isRTL ? <ArrowLeft size={13} /> : <ArrowRight size={13} />}
                        </Link>
                        <Link
                          href={href(`/booking${s.id ? `?service=${s.id}` : ''}`)}
                          className="flex-1 flex items-center justify-center bg-primary hover:bg-primary-700
                                     text-white font-semibold text-sm py-2.5 rounded-xl transition-colors"
                        >
                          {t('bookNow')}
                        </Link>
                      </div>
                    </div>
                  </div>
                </motion.div>
              ))}
            </motion.div>
          </AnimatePresence>

          {filtered.length === 0 && (
            <div className="text-center py-20 text-gray-400">
              <p>{isRTL ? 'لا توجد خدمات في هذه الفئة' : 'No services in this category'}</p>
            </div>
          )}
        </div>
      </section>

      {/* ── CTA ──────────────────────────────────────────────────────────── */}
      <section
        className="py-20 text-center"
        style={{ background: 'linear-gradient(90deg, #0D5C9F, #3A88C9)' }}
      >
        <div className="max-w-7xl mx-auto px-4">
          <h2
            className="text-3xl font-bold text-white mb-4"
            style={{ fontFamily: 'Cormorant Garamond, serif' }}
          >
            {isRTL ? 'هل أنت مستعد لبدء رحلة علاجك؟' : 'Ready to Start Your Treatment Journey?'}
          </h2>
          <p className="text-white/80 mb-8 max-w-lg mx-auto">
            {isRTL
              ? 'احجز استشارة مجانية ودع متخصصينا يصممون لك خطة علاج شخصية.'
              : 'Book a free consultation and let our specialists design a personalized treatment plan for you.'}
          </p>
          <Link
            href={href('/booking')}
            className="inline-block bg-white text-primary hover:bg-soft-blue font-bold
                       px-12 py-4 rounded-2xl shadow-xl transition-colors text-base"
          >
            {isRTL ? 'احجز استشارة مجانية' : 'Book Free Consultation'}
          </Link>
        </div>
      </section>
    </div>
  );
}
