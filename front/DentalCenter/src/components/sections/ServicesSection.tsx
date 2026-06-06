'use client';

import Link from 'next/link';
import Image from 'next/image';
import { useLocale, useTranslations } from 'next-intl';
import { motion } from 'framer-motion';
import { Clock, ArrowRight, ArrowLeft, Sparkles } from 'lucide-react';
import { cn, imageUrl, formatCurrency } from '@/lib/utils';
import type { Service } from '@/types';

const fadeInUp = {
  hidden:  { opacity: 0, y: 24 },
  visible: { opacity: 1, y: 0, transition: { duration: 0.55, ease: [0.22, 1, 0.36, 1] } },
};
const stagger = { hidden: {}, visible: { transition: { staggerChildren: 0.08 } } };

// Fallback icons per service keyword
function ServiceIcon({ title }: { title: string }) {
  const t = title.toLowerCase();
  const emoji =
    t.includes('implant')   ? '🦷' :
    t.includes('whitening') ? '✨' :
    t.includes('veneer')    ? '💎' :
    t.includes('ortho')     ? '🔧' :
    t.includes('child')     ? '👶' :
    t.includes('root')      ? '🔬' :
    t.includes('gum')       ? '🩺' :
    t.includes('smile')     ? '😁' : '🦷';
  return <span className="text-3xl">{emoji}</span>;
}

export default function ServicesSection({ services }: { services: Service[] }) {
  const t      = useTranslations('services');
  const locale = useLocale();
  const isRTL  = locale === 'ar';
  const href   = (path: string) => isRTL ? `/ar${path}` : path;

  // Show max 6 on home
  const displayed = services.slice(0, 6);

  return (
    <section className="py-20 md:py-28 bg-white">
      <div className="max-w-7xl mx-auto px-4">

        {/* Section header */}
        <motion.div
          initial="hidden"
          whileInView="visible"
          viewport={{ once: true, margin: '-80px' }}
          variants={fadeInUp}
          className="text-center mb-14"
        >
          <span className="inline-block text-xs font-semibold tracking-widest uppercase
                           bg-soft-blue text-primary px-4 py-1.5 rounded-full mb-5">
            {isRTL ? 'خدماتنا' : 'Our Services'}
          </span>
          <h2
            className="text-3xl md:text-4xl lg:text-5xl font-bold text-deep-blue mb-5 leading-tight"
            style={{ fontFamily: 'Cormorant Garamond, serif' }}
          >
            {t('title')}
          </h2>
          <p className="max-w-2xl mx-auto text-base md:text-lg leading-relaxed text-gray-500">
            {t('subtitle')}
          </p>
          <div className="w-14 h-1 bg-primary rounded-full mx-auto mt-6" />
        </motion.div>

        {/* Services grid */}
        <motion.div
          initial="hidden"
          whileInView="visible"
          viewport={{ once: true, margin: '-60px' }}
          variants={stagger}
          className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6"
        >
          {displayed.length > 0 ? displayed.map((service) => (
            <motion.div key={service.id} variants={fadeInUp}>
              <Link
                href={href(`/services/${service.slug}`)}
                className="group block bg-white rounded-2xl border border-gray-100
                           shadow-card hover:shadow-card-hover transition-all duration-300
                           hover:-translate-y-1 overflow-hidden"
              >
                {/* Image or icon */}
                <div className="relative h-48 bg-gradient-to-br from-soft-blue to-white overflow-hidden">
                  {service.image ? (
                    <Image
                      src={imageUrl(service.image)}
                      alt={service.title}
                      fill
                      className="object-cover group-hover:scale-105 transition-transform duration-500"
                      sizes="(max-width: 768px) 100vw, 33vw"
                    />
                  ) : (
                    <div className="absolute inset-0 flex items-center justify-center">
                      <div className="w-20 h-20 bg-white rounded-2xl shadow-card flex items-center justify-center">
                        <ServiceIcon title={service.title} />
                      </div>
                    </div>
                  )}
                  {/* Bookable badge */}
                  {service.is_bookable && (
                    <span className="absolute top-3 right-3 bg-primary text-white
                                     text-[10px] font-semibold px-2.5 py-1 rounded-full">
                      {isRTL ? 'يمكن حجزه' : 'Bookable'}
                    </span>
                  )}
                </div>

                {/* Content */}
                <div className="p-5">
                  <h3 className="font-bold text-deep-blue text-lg mb-2 group-hover:text-primary transition-colors">
                    {service.title}
                  </h3>
                  <p className="text-gray-500 text-sm leading-relaxed line-clamp-2 mb-4">
                    {service.short_description}
                  </p>

                  {/* Meta row */}
                  <div className={cn(
                    'flex items-center justify-between text-sm',
                    isRTL && 'flex-row-reverse'
                  )}>
                    <div className="flex items-center gap-3 text-gray-400">
                      {service.duration_minutes && (
                        <span className="flex items-center gap-1">
                          <Clock size={13} />
                          {service.duration_minutes} {t('duration').toLowerCase()}
                        </span>
                      )}
                    </div>
                    {service.price && (
                      <span className="font-semibold text-primary text-sm">
                        {t('startingFrom')} {formatCurrency(service.price, 'ILS', locale)}
                      </span>
                    )}
                  </div>

                  {/* CTA */}
                  <div className={cn(
                    'mt-4 flex items-center gap-2 text-primary font-semibold text-sm',
                    'group-hover:gap-3 transition-all',
                    isRTL && 'flex-row-reverse'
                  )}>
                    <span>{t('learnMore')}</span>
                    {isRTL
                      ? <ArrowLeft size={15} className="group-hover:-translate-x-1 transition-transform" />
                      : <ArrowRight size={15} className="group-hover:translate-x-1 transition-transform" />
                    }
                  </div>
                </div>
              </Link>
            </motion.div>
          )) : (
            // Skeleton placeholders while loading
            Array.from({ length: 6 }).map((_, i) => (
              <div key={i} className="rounded-2xl overflow-hidden border border-gray-100">
                <div className="h-48 bg-gray-100 animate-pulse" />
                <div className="p-5 space-y-3">
                  <div className="h-5 bg-gray-100 rounded animate-pulse w-3/4" />
                  <div className="h-3 bg-gray-100 rounded animate-pulse" />
                  <div className="h-3 bg-gray-100 rounded animate-pulse w-2/3" />
                </div>
              </div>
            ))
          )}
        </motion.div>

        {/* View all CTA */}
        <motion.div
          initial={{ opacity: 0, y: 16 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true }}
          transition={{ delay: 0.3 }}
          className="text-center mt-12"
        >
          <Link
            href={href('/services')}
            className="inline-flex items-center gap-2 border-2 border-primary text-primary
                       hover:bg-primary hover:text-white font-semibold px-8 py-3.5 rounded-xl
                       transition-all duration-200"
          >
            <Sparkles size={17} />
            {t('viewAll')}
          </Link>
        </motion.div>

      </div>
    </section>
  );
}
