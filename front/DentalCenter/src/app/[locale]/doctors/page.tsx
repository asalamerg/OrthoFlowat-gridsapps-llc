import type { Metadata } from 'next';
import Image from 'next/image';
import Link from 'next/link';
import { getLocale } from 'next-intl/server';
import { Star, Clock, ArrowRight } from 'lucide-react';
import { getDoctors } from '@/lib/api';
import { imageUrl } from '@/lib/utils';
import PublicLayout from '@/components/layout/PublicLayout';

export const metadata: Metadata = { title: 'Our Doctors' };

export default async function DoctorsPage() {
  const locale = await getLocale();
  const isRTL  = locale === 'ar';
  const href   = (p: string) => isRTL ? `/ar${p}` : p;

  let doctors: any[] = [];
  try {
    const res = await getDoctors();
    const raw = res.data?.data;
    doctors = Array.isArray(raw) ? raw : (raw?.data ?? []);
  } catch {}

  return (
    <PublicLayout>
      <div>
        {/* Hero */}
        <section
          className="py-20 text-white"
          style={{ background: 'linear-gradient(135deg, #17324D, #0D5C9F)' }}
        >
          <div className={`max-w-7xl mx-auto px-4 text-center`}>
            <span className="inline-block bg-white/15 text-white text-xs font-semibold tracking-widest uppercase
                             px-4 py-1.5 rounded-full border border-white/20 mb-5">
              {isRTL ? 'فريقنا' : 'Our Team'}
            </span>
            <h1
              className="text-4xl md:text-5xl font-bold mb-5"
              style={{ fontFamily: 'Cormorant Garamond, serif' }}
            >
              {isRTL ? 'تعرف على متخصصينا' : 'Meet Our Specialists'}
            </h1>
            <p className="text-white/75 text-lg max-w-2xl mx-auto">
              {isRTL
                ? 'متخصصون عالميون مكرسون لتحويل ابتسامتك بدقة وفنية ورعاية حقيقية.'
                : 'World-class specialists dedicated to transforming your smile with precision, artistry, and genuine care.'}
            </p>
          </div>
        </section>

        {/* Grid */}
        <section className="py-16 bg-dental-surface">
          <div className="max-w-7xl mx-auto px-4">
            <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
              {doctors.map((doc) => (
                <div
                  key={doc.id}
                  className="group bg-white rounded-2xl overflow-hidden border border-gray-100
                             shadow-card hover:shadow-card-hover transition-all duration-300 hover:-translate-y-1.5"
                >
                  {/* Photo */}
                  <div className="h-64 overflow-hidden bg-soft-blue relative">
                    {doc.image ? (
                      <Image
                        src={imageUrl(doc.image)}
                        alt={doc.name}
                        fill
                        className="object-cover object-top group-hover:scale-105 transition-transform duration-500"
                        sizes="(max-width: 768px) 50vw, 25vw"
                      />
                    ) : (
                      <div className="absolute inset-0 flex items-center justify-center">
                        <span
                          className="text-6xl font-bold text-primary/30"
                          style={{ fontFamily: 'Cormorant Garamond, serif' }}
                        >
                          {doc.name.charAt(0)}
                        </span>
                      </div>
                    )}
                  </div>

                  {/* Info */}
                  <div className="p-5">
                    <div className="flex items-center gap-1 mb-2">
                      {Array.from({ length: 5 }).map((_, i) => (
                        <Star key={i} size={12} className="fill-amber-400 text-amber-400" />
                      ))}
                      <span className="text-xs text-gray-400 ml-1">5.0</span>
                    </div>
                    <h3
                      className="font-bold text-deep-blue text-lg leading-tight"
                      style={{ fontFamily: 'Cormorant Garamond, serif' }}
                    >
                      {doc.name}
                    </h3>
                    <p className="text-primary font-medium text-sm mt-0.5">{doc.specialty}</p>
                    {doc.experience_years > 0 && (
                      <div className="flex items-center gap-1.5 text-xs text-gray-400 mt-1.5">
                        <Clock size={11} />
                        {doc.experience_years}+ {isRTL ? 'سنة خبرة' : 'years experience'}
                      </div>
                    )}
                    <div className="flex gap-2 mt-4">
                      <Link
                        href={href(`/doctors/${doc.slug}`)}
                        className="flex-1 text-center border border-gray-200 text-gray-600 font-semibold
                                   text-xs py-2.5 rounded-xl hover:border-primary hover:text-primary transition-colors"
                      >
                        {isRTL ? 'الملف الشخصي' : 'View Profile'}
                      </Link>
                      {doc.is_bookable && (
                        <Link
                          href={href(`/booking?doctor=${doc.id}`)}
                          className="flex-1 text-center bg-primary hover:bg-primary-700 text-white
                                     font-semibold text-xs py-2.5 rounded-xl transition-colors"
                        >
                          {isRTL ? 'احجز' : 'Book'}
                        </Link>
                      )}
                    </div>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </section>
      </div>
    </PublicLayout>
  );
}
