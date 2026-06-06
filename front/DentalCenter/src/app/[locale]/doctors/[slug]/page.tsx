import type { Metadata } from 'next';
import Image from 'next/image';
import Link from 'next/link';
import { notFound } from 'next/navigation';
import { getLocale } from 'next-intl/server';
import { CheckCircle, Calendar, Clock, Star, ArrowRight } from 'lucide-react';
import { getDoctorDetail } from '@/lib/api';
import { imageUrl } from '@/lib/utils';
import PublicLayout from '@/components/layout/PublicLayout';

export async function generateMetadata({ params }: { params: { slug: string } }): Promise<Metadata> {
  try {
    const res = await getDoctorDetail(params.slug);
    const doc  = res.data?.data;
    return { title: doc?.name };
  } catch { return {}; }
}

export default async function DoctorProfilePage({ params }: { params: { slug: string } }) {
  const locale = await getLocale();
  const isRTL  = locale === 'ar';
  const href   = (p: string) => isRTL ? `/ar${p}` : p;

  let doctor: any = null;
  try {
    const res = await getDoctorDetail(params.slug);
    doctor    = res.data?.data;
  } catch {}

  if (!doctor) notFound();

  return (
    <PublicLayout>
      <div>
        {/* ── Hero ── */}
        <section
          className="py-16"
          style={{ background: 'linear-gradient(135deg, #17324D, #0D5C9F)' }}
        >
          <div className="max-w-7xl mx-auto px-4">
            <div className={`flex flex-col md:flex-row items-center gap-8 ${isRTL ? 'md:flex-row-reverse' : ''}`}>
              {/* Photo */}
              <div className="relative w-40 h-40 rounded-3xl overflow-hidden shadow-2xl border-4 border-white shrink-0">
                {doctor.image ? (
                  <Image src={imageUrl(doctor.image)} alt={doctor.name} fill className="object-cover object-top" sizes="160px" />
                ) : (
                  <div className="absolute inset-0 bg-primary/30 flex items-center justify-center">
                    <span className="text-5xl font-bold text-white" style={{ fontFamily: 'Cormorant Garamond, serif' }}>
                      {doctor.name.charAt(0)}
                    </span>
                  </div>
                )}
              </div>

              {/* Info */}
              <div className={`text-white ${isRTL ? 'text-right' : ''}`}>
                <span className="inline-block bg-white/20 text-white text-xs font-semibold tracking-wider uppercase
                                 px-4 py-1.5 rounded-full border border-white/20 mb-4">
                  {doctor.specialty}
                </span>
                <h1
                  className="text-3xl md:text-4xl font-bold mb-2"
                  style={{ fontFamily: 'Cormorant Garamond, serif' }}
                >
                  {doctor.name}
                </h1>
                <p className="text-white/75 text-lg mb-3">{doctor.title}</p>
                <div className={`flex items-center gap-5 text-white/60 text-sm mb-5 ${isRTL ? 'flex-row-reverse' : ''}`}>
                  {doctor.experience_years > 0 && (
                    <span className="flex items-center gap-1.5">
                      <Clock size={14} /> {doctor.experience_years}+ {isRTL ? 'سنة' : 'years'}
                    </span>
                  )}
                  <div className="flex items-center gap-1">
                    {Array.from({ length: 5 }).map((_, i) => (
                      <Star key={i} size={13} className="fill-amber-400 text-amber-400" />
                    ))}
                    <span className="ml-1 text-white/60">5.0</span>
                  </div>
                </div>
                {doctor.is_bookable && (
                  <Link
                    href={href(`/booking?doctor=${doctor.id}`)}
                    className="inline-flex items-center gap-2 bg-gold hover:bg-amber-400 text-deep-blue
                               font-bold py-3 px-7 rounded-xl transition-colors"
                  >
                    {isRTL ? `احجز مع ${doctor.name.split(' ').pop()}` : `Book with ${doctor.name.split(' ')[1] || doctor.name}`}
                    {isRTL ? <ArrowRight size={16} className="rotate-180" /> : <ArrowRight size={16} />}
                  </Link>
                )}
              </div>
            </div>
          </div>
        </section>

        {/* ── Body ── */}
        <div className="max-w-7xl mx-auto px-4 py-14">
          <div className={`grid lg:grid-cols-3 gap-10 ${isRTL ? 'lg:flex-row-reverse' : ''}`}>

            {/* Main */}
            <div className="lg:col-span-2 space-y-8">

              {/* Bio */}
              {doctor.bio && (
                <div>
                  <h2 className="text-2xl font-bold text-deep-blue mb-4" style={{ fontFamily: 'Cormorant Garamond, serif' }}>
                    {isRTL ? 'السيرة الذاتية' : 'Biography'}
                  </h2>
                  <p className={`text-gray-500 leading-relaxed text-lg ${isRTL ? 'text-right' : ''}`}>
                    {doctor.bio}
                  </p>
                </div>
              )}

              {/* Qualifications */}
              {doctor.education && (
                <div>
                  <h3 className="text-xl font-bold text-deep-blue mb-4">
                    {isRTL ? 'المؤهلات والاعتمادات' : 'Qualifications & Credentials'}
                  </h3>
                  <div className="space-y-3">
                    {doctor.education.split('\n').filter(Boolean).map((q: string, i: number) => (
                      <div key={i} className={`flex items-center gap-3 bg-dental-surface rounded-xl p-4 ${isRTL ? 'flex-row-reverse' : ''}`}>
                        <CheckCircle size={16} className="text-primary shrink-0" />
                        <span className="text-dark-text text-sm font-medium">{q}</span>
                      </div>
                    ))}
                  </div>
                </div>
              )}

              {/* Schedule */}
              <div className="bg-soft-blue rounded-2xl p-6">
                <h3 className={`text-xl font-bold text-deep-blue mb-3 flex items-center gap-2 ${isRTL ? 'flex-row-reverse' : ''}`}>
                  <Calendar size={20} />
                  {isRTL ? 'جدول العمل' : 'Working Schedule'}
                </h3>
                <p className="text-primary font-semibold">
                  {isRTL ? 'الأحد – الخميس: 8:00 ص – 5:00 م' : 'Sun – Thu: 8:00 AM – 5:00 PM'}
                </p>
                <p className="text-gray-500 text-sm mt-2">
                  {isRTL
                    ? 'للاطلاع على التوفر الفوري، يرجى الحجز عبر نظامنا الإلكتروني.'
                    : 'To check real-time availability, please book through our online system.'}
                </p>
              </div>

            </div>

            {/* Sidebar */}
            <div className="space-y-6">
              {/* Book CTA */}
              {doctor.is_bookable && (
                <div className="bg-primary rounded-2xl p-6 text-white sticky top-28">
                  <h3 className="font-bold text-xl mb-4">
                    {isRTL
                      ? `احجز مع ${doctor.name.split(' ').pop()}`
                      : `Book with ${doctor.name.split(' ')[1] || doctor.name}`}
                  </h3>
                  <Link
                    href={href(`/booking?doctor=${doctor.id}`)}
                    className="block w-full text-center bg-white text-primary hover:bg-soft-blue
                               font-bold py-3 rounded-xl transition-colors"
                  >
                    {isRTL ? 'احجز موعداً' : 'Book Appointment'}
                  </Link>
                  <Link
                    href={href('/contact')}
                    className="block w-full text-center border border-white/30 text-white
                               hover:bg-white/10 font-semibold py-3 rounded-xl transition-colors text-sm mt-3"
                  >
                    {isRTL ? 'اسأل سؤالاً' : 'Ask a Question'}
                  </Link>
                </div>
              )}

              {/* Languages */}
              {doctor.languages?.length > 0 && (
                <div className="bg-white border border-gray-100 rounded-2xl p-5 shadow-card">
                  <h4 className="font-bold text-deep-blue mb-3">
                    {isRTL ? 'اللغات' : 'Languages'}
                  </h4>
                  <div className="flex flex-wrap gap-2">
                    {doctor.languages.map((lang: string) => (
                      <span key={lang} className="bg-soft-blue text-primary font-medium text-xs px-3 py-1.5 rounded-full">
                        {lang}
                      </span>
                    ))}
                  </div>
                </div>
              )}

              {/* Back */}
              <Link
                href={href('/doctors')}
                className={`flex items-center gap-2 text-primary text-sm font-medium hover:underline ${isRTL ? 'flex-row-reverse' : ''}`}
              >
                {isRTL ? <ArrowRight size={14} className="rotate-180" /> : <ArrowRight size={14} className="rotate-180" />}
                {isRTL ? 'العودة إلى جميع الأطباء' : 'Back to all doctors'}
              </Link>
            </div>
          </div>
        </div>
      </div>
    </PublicLayout>
  );
}
