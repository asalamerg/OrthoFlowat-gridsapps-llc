'use client';

import { useState, useEffect, useCallback } from 'react';
import Link from 'next/link';
import Image from 'next/image';
import { useLocale, useTranslations } from 'next-intl';
import { motion, AnimatePresence } from 'framer-motion';
import { ArrowRight, ArrowLeft, Play, Star, Shield, Award, Users } from 'lucide-react';
import { cn } from '@/lib/utils';
import type { Slider } from '@/types';

// Fallback slides if API has no sliders
const fallbackSlides = [
  {
    image: 'https://images.unsplash.com/photo-1629909615184-74f495363b67?w=1400&h=900&fit=crop',
    tag_en: 'Expert Care',
    tag_ar: 'رعاية متخصصة',
    title_en: 'Premium Dental Care Designed Around Your',
    title_ar: 'رعاية أسنان متميزة مصممة حول',
    highlight_en: 'Smile, Comfort,',
    highlight_ar: 'ابتسامتك وراحتك',
    tail_en: 'and Confidence',
    tail_ar: 'وثقتك بنفسك',
    sub_en: 'Experience advanced dentistry with expert doctors, digital treatment planning, and results you can truly see.',
    sub_ar: 'اختبر طب الأسنان المتقدم مع أطباء خبراء وتخطيط علاجي رقمي ونتائج يمكنك رؤيتها فعلاً.',
  },
  {
    image: 'https://images.unsplash.com/photo-1606811841689-23dfddce3e95?w=1400&h=900&fit=crop',
    tag_en: 'Life-Changing Results',
    tag_ar: 'نتائج تغير حياتك',
    title_en: 'Transform Your Smile with',
    title_ar: 'حوّل ابتسامتك بـ',
    highlight_en: 'World-Class',
    highlight_ar: 'طب الأسنان',
    tail_en: 'Cosmetic Dentistry',
    tail_ar: 'التجميلي العالمي',
    sub_en: 'From Hollywood Smiles to porcelain veneers — achieve the radiant, confident smile you have always dreamed of.',
    sub_ar: 'من ابتسامة هوليوود إلى قشور البورسلان — احصل على الابتسامة المشرقة والواثقة التي طالما حلمت بها.',
  },
  {
    image: 'https://images.unsplash.com/photo-1581780519510-0259a9e69163?w=1400&h=900&fit=crop',
    tag_en: 'Cutting-Edge Technology',
    tag_ar: 'تقنية متطورة',
    title_en: 'Precision Diagnosis with',
    title_ar: 'تشخيص دقيق بـ',
    highlight_en: 'Digital Dental',
    highlight_ar: 'التقنية الرقمية',
    tail_en: 'Technology',
    tail_ar: 'لطب الأسنان',
    sub_en: '3D CBCT scanning, digital impressions and AI-assisted planning ensure every treatment is planned with unmatched accuracy.',
    sub_ar: 'المسح ثلاثي الأبعاد والبصمات الرقمية والتخطيط بالذكاء الاصطناعي تضمن تخطيط كل علاج بدقة لا مثيل لها.',
  },
];

const stats = [
  { icon: Users,  value: '12,000+', label_en: 'Happy Patients',     label_ar: 'مريض سعيد' },
  { icon: Star,   value: '4.9',     label_en: 'Average Rating',     label_ar: 'متوسط التقييم' },
  { icon: Award,  value: '15+',     label_en: 'Years Experience',   label_ar: 'سنة من الخبرة' },
  { icon: Shield, value: '100%',    label_en: 'Safety Guaranteed',  label_ar: 'أمان مضمون' },
];

// Map a real API Slider to the internal slide shape
function mapApiSlider(s: Slider, index: number) {
  const defaults = fallbackSlides[index % fallbackSlides.length];
  return {
    image:        s.image || defaults.image,
    tag_en:       defaults.tag_en,
    tag_ar:       defaults.tag_ar,
    title_en:     s.title       || defaults.title_en,
    title_ar:     s.title       || defaults.title_ar,
    highlight_en: '',
    highlight_ar: '',
    tail_en:      '',
    tail_ar:      '',
    sub_en:       s.description || defaults.sub_en,
    sub_ar:       s.description || defaults.sub_ar,
    link:         s.link,
  };
}

export default function HeroSection({
  sliders,
}: {
  sliders?: Slider[];
}) {
  const t      = useTranslations('hero');
  const locale = useLocale();
  const isRTL  = locale === 'ar';

  const [current, setCurrent]   = useState(0);
  const [paused,  setPaused]    = useState(false);

  // Use real API sliders when available, otherwise use built-in fallback slides
  const slides = (sliders && sliders.length > 0)
    ? sliders.map((s, i) => mapApiSlider(s, i))
    : fallbackSlides;
  const total  = slides.length;

  const next = useCallback(() => setCurrent((c) => (c + 1) % total), [total]);
  const prev = useCallback(() => setCurrent((c) => (c - 1 + total) % total), [total]);

  useEffect(() => {
    if (paused) return;
    const id = setInterval(next, 6000);
    return () => clearInterval(id);
  }, [next, paused]);

  const slide = slides[current];

  return (
    <section
      className="relative min-h-[92vh] flex flex-col overflow-hidden"
      onMouseEnter={() => setPaused(true)}
      onMouseLeave={() => setPaused(false)}
    >
      {/* Background image with overlay */}
      <AnimatePresence mode="wait">
        <motion.div
          key={current}
          initial={{ opacity: 0, scale: 1.04 }}
          animate={{ opacity: 1, scale: 1 }}
          exit={{ opacity: 0 }}
          transition={{ duration: 0.9, ease: 'easeInOut' }}
          className="absolute inset-0"
        >
          <Image
            src={slide.image}
            alt="Hero"
            fill
            priority
            className="object-cover"
            sizes="100vw"
          />
          {/* Multi-layer overlay */}
          <div className="absolute inset-0 bg-gradient-to-r from-deep-blue/90 via-deep-blue/60 to-transparent" />
          <div className="absolute inset-0 bg-gradient-to-t from-deep-blue/80 via-transparent to-transparent" />
        </motion.div>
      </AnimatePresence>

      {/* Content */}
      <div className="relative flex-1 max-w-7xl mx-auto px-4 flex flex-col justify-center py-20">
        <div className={cn('max-w-2xl', isRTL && 'mr-auto ml-0 text-right')}>
          <AnimatePresence mode="wait">
            <motion.div
              key={current}
              initial={{ opacity: 0, y: 30 }}
              animate={{ opacity: 1, y: 0 }}
              exit={{ opacity: 0, y: -20 }}
              transition={{ duration: 0.6, ease: [0.22, 1, 0.36, 1] }}
            >
              {/* Tag pill */}
              <span className="inline-block text-xs font-semibold tracking-widest uppercase
                               bg-white/15 backdrop-blur-sm text-white px-4 py-1.5 rounded-full mb-6 border border-white/20">
                {isRTL ? slide.tag_ar : slide.tag_en}
              </span>

              {/* Headline */}
              <h1
                className="text-4xl md:text-5xl lg:text-6xl font-bold text-white leading-tight mb-6"
                style={{ fontFamily: 'Cormorant Garamond, serif' }}
              >
                {isRTL ? slide.title_ar : slide.title_en}{' '}
                <span
                  className="text-gold"
                  style={{ fontFamily: 'Cormorant Garamond, serif' }}
                >
                  {isRTL ? slide.highlight_ar : slide.highlight_en}
                </span>{' '}
                {isRTL ? slide.tail_ar : slide.tail_en}
              </h1>

              {/* Subheadline */}
              <p className="text-white/80 text-lg leading-relaxed mb-10 max-w-xl">
                {isRTL ? slide.sub_ar : slide.sub_en}
              </p>

              {/* CTAs */}
              <div className={cn('flex flex-wrap gap-4', isRTL && 'flex-row-reverse')}>
                <Link
                  href={isRTL ? '/ar/booking' : '/booking'}
                  className="inline-flex items-center gap-2 bg-primary hover:bg-primary-700
                             text-white font-semibold px-8 py-4 rounded-xl transition-all
                             shadow-primary hover:shadow-lg hover:-translate-y-0.5 text-base"
                >
                  {t('cta')}
                  {isRTL ? <ArrowLeft size={18} /> : <ArrowRight size={18} />}
                </Link>
                <Link
                  href={isRTL ? '/ar/services' : '/services'}
                  className="inline-flex items-center gap-2 bg-white/15 backdrop-blur-sm
                             hover:bg-white/25 text-white font-semibold px-8 py-4 rounded-xl
                             transition-all border border-white/30 text-base"
                >
                  {t('ctaSecondary')}
                </Link>
              </div>
            </motion.div>
          </AnimatePresence>
        </div>

        {/* Slider controls */}
        <div className={cn(
          'absolute bottom-12 flex items-center gap-4',
          isRTL ? 'left-4' : 'right-4'
        )}>
          <button
            onClick={prev}
            className="w-10 h-10 bg-white/15 hover:bg-white/30 backdrop-blur-sm
                       text-white rounded-full flex items-center justify-center
                       border border-white/20 transition-all hover:scale-110"
          >
            <ArrowLeft size={18} />
          </button>

          {/* Dots */}
          <div className="flex items-center gap-2">
            {slides.map((_, i) => (
              <button
                key={i}
                onClick={() => setCurrent(i)}
                className={cn(
                  'h-1.5 rounded-full transition-all duration-300',
                  i === current ? 'w-8 bg-gold' : 'w-2 bg-white/40 hover:bg-white/70'
                )}
              />
            ))}
          </div>

          <button
            onClick={next}
            className="w-10 h-10 bg-white/15 hover:bg-white/30 backdrop-blur-sm
                       text-white rounded-full flex items-center justify-center
                       border border-white/20 transition-all hover:scale-110"
          >
            <ArrowRight size={18} />
          </button>
        </div>
      </div>

      {/* Stats bar */}
      <div className="relative bg-white/10 backdrop-blur-md border-t border-white/10">
        <div className="max-w-7xl mx-auto px-4">
          <div className="grid grid-cols-2 md:grid-cols-4">
            {stats.map(({ icon: Icon, value, label_en, label_ar }, i) => (
              <div
                key={i}
                className={cn(
                  'flex items-center gap-4 py-5 px-6',
                  i < stats.length - 1 && 'border-r border-white/10',
                  isRTL && 'flex-row-reverse'
                )}
              >
                <div className="w-11 h-11 bg-primary/80 rounded-xl flex items-center justify-center shrink-0">
                  <Icon size={20} className="text-white" />
                </div>
                <div className={isRTL ? 'text-right' : ''}>
                  <div
                    className="text-white font-bold text-2xl leading-tight"
                    style={{ fontFamily: 'JetBrains Mono, monospace' }}
                  >
                    {value}
                  </div>
                  <div className="text-white/60 text-xs font-medium">
                    {isRTL ? label_ar : label_en}
                  </div>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>
    </section>
  );
}
