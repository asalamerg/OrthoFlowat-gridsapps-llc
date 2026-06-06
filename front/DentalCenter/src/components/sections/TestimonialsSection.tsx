'use client';

import { useState } from 'react';
import Image from 'next/image';
import { useLocale, useTranslations } from 'next-intl';
import { motion, AnimatePresence } from 'framer-motion';
import { Star, ChevronLeft, ChevronRight, Quote } from 'lucide-react';
import { cn, imageUrl } from '@/lib/utils';
import type { Testimonial } from '@/types';

// Fallback testimonials
const fallback: Testimonial[] = [
  { id: 1, name: 'Sara Al-Khalidi',  rating: 5, content: 'Exceptional experience from start to finish. The doctors are incredibly skilled and the clinic feels world-class.', job: 'Teacher' },
  { id: 2, name: 'Mohammed Barakat', rating: 5, content: 'I had dental implants done here and the result is absolutely natural. Couldn\'t be happier with my smile!', job: 'Engineer' },
  { id: 3, name: 'Rania Nasser',     rating: 5, content: 'The team is professional, caring, and made me feel at ease throughout the entire treatment. Highly recommended.', job: 'Doctor' },
];

export default function TestimonialsSection({ testimonials }: { testimonials?: Testimonial[] }) {
  const t      = useTranslations('testimonials');
  const locale = useLocale();
  const isRTL  = locale === 'ar';

  const data    = testimonials?.length ? testimonials : fallback;
  const [cur, setCur] = useState(0);

  const prev = () => setCur((c) => (c - 1 + data.length) % data.length);
  const next = () => setCur((c) => (c + 1) % data.length);

  return (
    <section
      className="py-20 md:py-28 relative overflow-hidden"
      style={{ background: 'linear-gradient(135deg, #17324D 0%, #0a3d6b 50%, #0D5C9F 100%)' }}
    >
      {/* Decorative blobs */}
      <div className="absolute top-0 left-0 w-96 h-96 bg-white/5 rounded-full -translate-x-1/2 -translate-y-1/2 blur-3xl pointer-events-none" />
      <div className="absolute bottom-0 right-0 w-96 h-96 bg-gold/10 rounded-full translate-x-1/2 translate-y-1/2 blur-3xl pointer-events-none" />

      <div className="max-w-7xl mx-auto px-4 relative">

        {/* Header */}
        <motion.div
          initial={{ opacity: 0, y: 20 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true }}
          className="text-center mb-14"
        >
          <span className="inline-block text-xs font-semibold tracking-widest uppercase
                           bg-white/15 text-white px-4 py-1.5 rounded-full mb-5 border border-white/20">
            {isRTL ? 'آراء مرضانا' : 'Patient Reviews'}
          </span>
          <h2
            className="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-4"
            style={{ fontFamily: 'Cormorant Garamond, serif' }}
          >
            {t('title')}
          </h2>
          <p className="text-white/60 text-lg">{t('subtitle')}</p>
          <div className="w-14 h-1 bg-gold rounded-full mx-auto mt-6" />
        </motion.div>

        {/* Testimonial slider */}
        <div className="max-w-3xl mx-auto">
          <AnimatePresence mode="wait">
            <motion.div
              key={cur}
              initial={{ opacity: 0, x: isRTL ? -30 : 30 }}
              animate={{ opacity: 1, x: 0 }}
              exit={{   opacity: 0, x: isRTL ? 30 : -30 }}
              transition={{ duration: 0.4 }}
              className="bg-white/10 backdrop-blur-md rounded-3xl p-8 md:p-12 border border-white/15"
              dir={isRTL ? 'rtl' : 'ltr'}
            >
              {/* Quote icon */}
              <div className={cn('mb-6', isRTL ? 'text-right' : '')}>
                <Quote size={36} className="text-gold opacity-60" />
              </div>

              {/* Stars */}
              <div className={cn('flex gap-1 mb-5', isRTL && 'flex-row-reverse justify-end')}>
                {Array.from({ length: data[cur].rating }).map((_, i) => (
                  <Star key={i} size={18} className="text-gold fill-gold" />
                ))}
              </div>

              {/* Content */}
              <p className={cn(
                'text-white/90 text-lg md:text-xl leading-relaxed mb-8 italic',
                isRTL && 'text-right'
              )}
                style={{ fontFamily: 'Cormorant Garamond, serif' }}
              >
                "{data[cur].content}"
              </p>

              {/* Author */}
              <div className={cn('flex items-center gap-4', isRTL && 'flex-row-reverse')}>
                <div className="w-14 h-14 rounded-full bg-primary/40 border-2 border-white/20
                                flex items-center justify-center overflow-hidden shrink-0">
                  {data[cur].image ? (
                    <Image
                      src={imageUrl(data[cur].image)}
                      alt={data[cur].name}
                      width={56} height={56}
                      className="object-cover"
                    />
                  ) : (
                    <span className="text-white font-bold text-xl">
                      {data[cur].name.charAt(0)}
                    </span>
                  )}
                </div>
                <div className={isRTL ? 'text-right' : ''}>
                  <div className="text-white font-bold">{data[cur].name}</div>
                  {data[cur].job && (
                    <div className="text-white/50 text-sm">{data[cur].job}</div>
                  )}
                </div>
              </div>
            </motion.div>
          </AnimatePresence>

          {/* Controls */}
          <div className="flex items-center justify-center gap-4 mt-8">
            <button
              onClick={prev}
              className="w-10 h-10 bg-white/15 hover:bg-white/30 text-white rounded-full
                         flex items-center justify-center border border-white/20 transition-all"
            >
              <ChevronLeft size={18} />
            </button>

            <div className="flex gap-2">
              {data.map((_, i) => (
                <button
                  key={i}
                  onClick={() => setCur(i)}
                  className={cn(
                    'h-1.5 rounded-full transition-all duration-300',
                    i === cur ? 'w-8 bg-gold' : 'w-2 bg-white/30 hover:bg-white/60'
                  )}
                />
              ))}
            </div>

            <button
              onClick={next}
              className="w-10 h-10 bg-white/15 hover:bg-white/30 text-white rounded-full
                         flex items-center justify-center border border-white/20 transition-all"
            >
              <ChevronRight size={18} />
            </button>
          </div>
        </div>

      </div>
    </section>
  );
}
