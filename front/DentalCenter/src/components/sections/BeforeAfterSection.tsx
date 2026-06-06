'use client';

import { useState, useRef } from 'react';
import Image from 'next/image';
import Link from 'next/link';
import { useLocale, useTranslations } from 'next-intl';
import { motion } from 'framer-motion';
import { ArrowRight, ArrowLeft } from 'lucide-react';
import { cn, imageUrl } from '@/lib/utils';
import type { BeforeAfter } from '@/types';

// Fallback using Unsplash (field names match the real API)
const fallback: BeforeAfter[] = [
  {
    id: 1,
    image_before: 'https://images.unsplash.com/photo-1606811841689-23dfddce3e95?w=600&h=400&fit=crop',
    image_after:  'https://images.unsplash.com/photo-1629909615184-74f495363b67?w=600&h=400&fit=crop',
    service: 'Dental Implants',
    description: 'Full smile restoration',
  },
  {
    id: 2,
    image_before: 'https://images.unsplash.com/photo-1588776814546-1ffbb7616be5?w=600&h=400&fit=crop',
    image_after:  'https://images.unsplash.com/photo-1571772996211-2f02c9727629?w=600&h=400&fit=crop',
    service: 'Hollywood Smile',
    description: 'Complete smile makeover',
  },
  {
    id: 3,
    image_before: 'https://images.unsplash.com/photo-1581780519510-0259a9e69163?w=600&h=400&fit=crop',
    image_after:  'https://images.unsplash.com/photo-1606811841689-23dfddce3e95?w=600&h=400&fit=crop',
    service: 'Orthodontics',
    description: 'Teeth alignment & whitening',
  },
];

// Helper: service can be a string or {id, title} object
function serviceLabel(service?: string | { id: number; title: string }): string | undefined {
  if (!service) return undefined;
  if (typeof service === 'string') return service;
  return service.title;
}

function DragSlider({ before, after, beforeLabel, afterLabel }: {
  before: string; after: string; beforeLabel: string; afterLabel: string;
}) {
  const [pos, setPos] = useState(50);
  const ref = useRef<HTMLDivElement>(null);

  const move = (clientX: number) => {
    if (!ref.current) return;
    const rect = ref.current.getBoundingClientRect();
    setPos(Math.max(2, Math.min(98, ((clientX - rect.left) / rect.width) * 100)));
  };

  return (
    <div
      ref={ref}
      className="relative w-full h-56 overflow-hidden rounded-2xl cursor-col-resize select-none"
      onMouseMove={(e) => move(e.clientX)}
      onTouchMove={(e) => move(e.touches[0].clientX)}
    >
      {/* After (base) */}
      <Image src={after}  alt="After"  fill className="object-cover" sizes="400px" />
      {/* Before (clipped) */}
      <div className="absolute inset-0 overflow-hidden" style={{ clipPath: `inset(0 ${100 - pos}% 0 0)` }}>
        <Image src={before} alt="Before" fill className="object-cover" sizes="400px" />
      </div>

      {/* Divider */}
      <div className="absolute top-0 bottom-0 w-0.5 bg-white shadow-xl" style={{ left: `${pos}%` }}>
        <div className="absolute top-1/2 -translate-y-1/2 -translate-x-1/2
                        w-10 h-10 bg-white rounded-full shadow-xl flex items-center justify-center
                        border-2 border-primary/20">
          <ArrowLeft  size={10} className="text-primary" />
          <ArrowRight size={10} className="text-primary" />
        </div>
      </div>

      {/* Labels */}
      <span className="absolute top-3 left-3 bg-black/60 backdrop-blur-sm text-white
                       text-[10px] font-bold px-2.5 py-1 rounded-full tracking-wider uppercase">
        {beforeLabel}
      </span>
      <span className="absolute top-3 right-3 bg-primary text-white
                       text-[10px] font-bold px-2.5 py-1 rounded-full tracking-wider uppercase">
        {afterLabel}
      </span>
    </div>
  );
}

export default function BeforeAfterSection({ cases }: { cases?: BeforeAfter[] }) {
  const t      = useTranslations('beforeAfter');
  const locale = useLocale();
  const isRTL  = locale === 'ar';
  const href   = (p: string) => isRTL ? `/ar${p}` : p;

  const data = cases?.length ? cases.slice(0, 3) : fallback;

  return (
    <section className="py-20 md:py-28 bg-white">
      <div className="max-w-7xl mx-auto px-4">

        {/* Header */}
        <motion.div
          initial={{ opacity: 0, y: 20 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true }}
          className="text-center mb-14"
        >
          <span className="inline-block text-xs font-semibold tracking-widest uppercase
                           bg-soft-blue text-primary px-4 py-1.5 rounded-full mb-5">
            {isRTL ? 'نتائج حقيقية' : 'Real Results'}
          </span>
          <h2
            className="text-3xl md:text-4xl lg:text-5xl font-bold text-deep-blue mb-5"
            style={{ fontFamily: 'Cormorant Garamond, serif' }}
          >
            {t('title')}
          </h2>
          <p className="max-w-2xl mx-auto text-gray-500 text-lg">{t('subtitle')}</p>
          <p className="text-sm text-gray-400 mt-2">
            {isRTL ? '← اسحب لترى التحويل →' : '← Drag to reveal the transformation →'}
          </p>
          <div className="w-14 h-1 bg-primary rounded-full mx-auto mt-4" />
        </motion.div>

        {/* Grid */}
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
          {data.map((item, i) => (
            <motion.div
              key={item.id}
              initial={{ opacity: 0, y: 24 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              transition={{ delay: i * 0.1 }}
              className="bg-white rounded-2xl shadow-card overflow-hidden border border-gray-100"
            >
              <DragSlider
                before={imageUrl(item.image_before)}
                after={imageUrl(item.image_after)}
                beforeLabel={t('before')}
                afterLabel={t('after')}
              />
              <div className={cn('p-4', isRTL && 'text-right')}>
                {serviceLabel(item.service) && (
                  <div className="text-xs font-semibold text-primary tracking-wide uppercase mb-1">
                    {serviceLabel(item.service)}
                  </div>
                )}
                {(item.title || item.description) && (
                  <div className="text-sm text-gray-500">{item.title || item.description}</div>
                )}
              </div>
            </motion.div>
          ))}
        </div>

        {/* CTA */}
        <div className="text-center mt-12">
          <Link
            href={href('/before-after')}
            className="inline-flex items-center gap-2 border-2 border-primary text-primary
                       hover:bg-primary hover:text-white font-semibold px-8 py-3.5 rounded-xl
                       transition-all duration-200"
          >
            {isRTL ? 'عرض جميع الحالات' : 'View All Cases'}
            {isRTL ? <ArrowLeft size={16} /> : <ArrowRight size={16} />}
          </Link>
        </div>

      </div>
    </section>
  );
}
