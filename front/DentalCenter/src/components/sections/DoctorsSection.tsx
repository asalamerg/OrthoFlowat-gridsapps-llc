'use client';

import Link from 'next/link';
import Image from 'next/image';
import { useLocale, useTranslations } from 'next-intl';
import { motion } from 'framer-motion';
import { ArrowRight, ArrowLeft, Star, Award } from 'lucide-react';
import { cn, imageUrl } from '@/lib/utils';
import type { Doctor } from '@/types';

const fadeInUp = {
  hidden:  { opacity: 0, y: 24 },
  visible: { opacity: 1, y: 0, transition: { duration: 0.55, ease: [0.22, 1, 0.36, 1] } },
};
const stagger = { hidden: {}, visible: { transition: { staggerChildren: 0.1 } } };

export default function DoctorsSection({ doctors }: { doctors: Doctor[] }) {
  const t      = useTranslations('doctors');
  const locale = useLocale();
  const isRTL  = locale === 'ar';
  const href   = (path: string) => isRTL ? `/ar${path}` : path;

  const displayed = doctors.slice(0, 4);

  return (
    <section className="py-20 md:py-28 bg-dental-surface">
      <div className="max-w-7xl mx-auto px-4">

        {/* Header */}
        <motion.div
          initial="hidden"
          whileInView="visible"
          viewport={{ once: true, margin: '-80px' }}
          variants={fadeInUp}
          className="text-center mb-14"
        >
          <span className="inline-block text-xs font-semibold tracking-widest uppercase
                           bg-soft-blue text-primary px-4 py-1.5 rounded-full mb-5">
            {isRTL ? 'فريقنا الطبي' : 'Medical Team'}
          </span>
          <h2
            className="text-3xl md:text-4xl lg:text-5xl font-bold text-deep-blue mb-5"
            style={{ fontFamily: 'Cormorant Garamond, serif' }}
          >
            {t('title')}
          </h2>
          <p className="max-w-2xl mx-auto text-base md:text-lg text-gray-500">
            {t('subtitle')}
          </p>
          <div className="w-14 h-1 bg-primary rounded-full mx-auto mt-6" />
        </motion.div>

        {/* Doctors grid */}
        <motion.div
          initial="hidden"
          whileInView="visible"
          viewport={{ once: true, margin: '-60px' }}
          variants={stagger}
          className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6"
        >
          {displayed.length > 0 ? displayed.map((doctor) => (
            <motion.div key={doctor.id} variants={fadeInUp}>
              <div className="group bg-white rounded-2xl shadow-card hover:shadow-card-hover
                              transition-all duration-300 hover:-translate-y-1 overflow-hidden">

                {/* Photo */}
                <div className="relative h-64 bg-gradient-to-br from-soft-blue to-primary/10 overflow-hidden">
                  {doctor.image ? (
                    <Image
                      src={imageUrl(doctor.image)}
                      alt={doctor.name}
                      fill
                      className="object-cover object-top group-hover:scale-105 transition-transform duration-500"
                      sizes="(max-width: 768px) 100vw, 25vw"
                    />
                  ) : (
                    <div className="absolute inset-0 flex items-center justify-center">
                      <div className="w-24 h-24 bg-primary/10 rounded-full flex items-center justify-center">
                        <span
                          className="text-5xl font-bold text-primary"
                          style={{ fontFamily: 'Cormorant Garamond, serif' }}
                        >
                          {doctor.name.charAt(0)}
                        </span>
                      </div>
                    </div>
                  )}
                  {/* Experience badge */}
                  {doctor.experience_years > 0 && (
                    <div className="absolute bottom-3 left-3 bg-white/90 backdrop-blur-sm
                                    rounded-xl px-3 py-1.5 flex items-center gap-1.5 shadow-sm">
                      <Award size={13} className="text-gold" />
                      <span className="text-xs font-semibold text-deep-blue">
                        {doctor.experience_years}+ {isRTL ? 'سنة' : 'yrs'}
                      </span>
                    </div>
                  )}
                </div>

                {/* Info */}
                <div className="p-5">
                  <div className={cn('flex items-start justify-between gap-2', isRTL && 'flex-row-reverse')}>
                    <div className={isRTL ? 'text-right' : ''}>
                      <h3 className="font-bold text-deep-blue text-base leading-tight">
                        {doctor.name}
                      </h3>
                      <p className="text-primary text-sm font-medium mt-0.5">
                        {doctor.specialty}
                      </p>
                    </div>
                    <div className="flex items-center gap-1 shrink-0">
                      <Star size={13} className="text-gold fill-gold" />
                      <span className="text-xs font-semibold text-gray-600">4.9</span>
                    </div>
                  </div>

                  {doctor.bio && (
                    <p className={cn(
                      'text-gray-500 text-xs leading-relaxed mt-2 line-clamp-2',
                      isRTL && 'text-right'
                    )}>
                      {doctor.bio}
                    </p>
                  )}

                  {/* Book button */}
                  {doctor.is_bookable && (
                    <Link
                      href={href(`/booking?doctor=${doctor.id}`)}
                      className={cn(
                        'mt-4 w-full flex items-center justify-center gap-2 bg-soft-blue hover:bg-primary',
                        'text-primary hover:text-white font-semibold text-sm py-2.5 rounded-xl',
                        'transition-all duration-200'
                      )}
                    >
                      {t('bookWith')}{' '}
                      {doctor.name.split(' ').slice(-1)[0]}
                      {isRTL ? <ArrowLeft size={14} /> : <ArrowRight size={14} />}
                    </Link>
                  )}
                </div>
              </div>
            </motion.div>
          )) : (
            Array.from({ length: 4 }).map((_, i) => (
              <div key={i} className="rounded-2xl overflow-hidden bg-white shadow-card">
                <div className="h-64 bg-gray-100 animate-pulse" />
                <div className="p-5 space-y-3">
                  <div className="h-4 bg-gray-100 rounded animate-pulse w-3/4" />
                  <div className="h-3 bg-gray-100 rounded animate-pulse w-1/2" />
                </div>
              </div>
            ))
          )}
        </motion.div>

        {/* View all */}
        <motion.div
          initial={{ opacity: 0 }}
          whileInView={{ opacity: 1 }}
          viewport={{ once: true }}
          className="text-center mt-12"
        >
          <Link
            href={href('/doctors')}
            className="inline-flex items-center gap-2 border-2 border-primary text-primary
                       hover:bg-primary hover:text-white font-semibold px-8 py-3.5 rounded-xl
                       transition-all duration-200"
          >
            {t('viewAll')}
            {isRTL ? <ArrowLeft size={16} /> : <ArrowRight size={16} />}
          </Link>
        </motion.div>

      </div>
    </section>
  );
}
