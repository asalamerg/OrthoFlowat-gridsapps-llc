import type { Metadata } from 'next';
import Image from 'next/image';
import Link from 'next/link';
import { notFound } from 'next/navigation';
import { getLocale, getTranslations } from 'next-intl/server';
import { CheckCircle, Clock, ArrowRight } from 'lucide-react';
import { getServiceDetail, getDoctors } from '@/lib/api';
import { imageUrl, formatCurrency } from '@/lib/utils';
import PublicLayout from '@/components/layout/PublicLayout';

export async function generateMetadata({ params }: { params: { slug: string } }): Promise<Metadata> {
  try {
    const res = await getServiceDetail(params.slug);
    const svc = res.data?.data;
    return { title: svc?.title, description: svc?.short_description };
  } catch { return {}; }
}

export default async function ServiceDetailPage({ params }: { params: { slug: string; locale: string } }) {
  const locale = await getLocale();
  const isRTL  = locale === 'ar';
  const href   = (p: string) => isRTL ? `/ar${p}` : p;

  let service: any = null;
  let doctors: any[] = [];

  try {
    const [svcRes, docRes] = await Promise.all([
      getServiceDetail(params.slug),
      getDoctors(),
    ]);
    service = svcRes.data?.data;
    doctors = (docRes.data?.data ?? []).slice(0, 3);
  } catch {}

  if (!service) notFound();

  const steps = isRTL
    ? ['استشارة وفحص رقمي شامل', 'تصوير ثلاثي الأبعاد وتخطيط العلاج', 'مقترح علاج شخصي وتقدير التكلفة', 'التحضير للعلاج والجدولة', 'تنفيذ الإجراء من قبل المتخصص', 'مواعيد متابعة ورعاية ما بعد العلاج']
    : ['Initial consultation and digital examination', '3D imaging and treatment planning', 'Personalized treatment proposal and cost estimate', 'Treatment preparation and scheduling', 'Procedure execution by specialist', 'Follow-up appointments and aftercare'];

  const benefits = isRTL
    ? ['نتائج طويلة الأمد', 'أقل تدخل ممكن', 'مواد متميزة', 'رعاية متخصصة خبيرة', 'أسعار شفافة', 'رعاية مخصصة بعد العلاج']
    : ['Long-lasting results', 'Minimally invasive where possible', 'Premium materials', 'Expert specialist care', 'Transparent pricing', 'Dedicated aftercare'];

  return (
    <PublicLayout>
      <div>
        {/* ── Hero ── */}
        <section className="relative h-80 overflow-hidden">
          {service.image ? (
            <Image src={imageUrl(service.image)} alt={service.title} fill className="object-cover" sizes="100vw" />
          ) : (
            <div className="absolute inset-0 bg-gradient-to-r from-deep-blue to-primary" />
          )}
          <div className="absolute inset-0 bg-gradient-to-r from-deep-blue/90 to-primary/60 flex items-center">
            <div className={`max-w-7xl mx-auto px-4 ${isRTL ? 'text-right' : ''}`}>
              <span className="inline-block bg-white/20 text-white text-xs font-semibold tracking-wider uppercase
                               px-4 py-1.5 rounded-full border border-white/20 mb-4">
                {service.category || (isRTL ? 'طب الأسنان' : 'Dental Care')}
              </span>
              <h1
                className="text-4xl md:text-5xl font-bold text-white mb-3"
                style={{ fontFamily: 'Cormorant Garamond, serif' }}
              >
                {service.title}
              </h1>
              <div className={`flex gap-5 text-white/75 text-sm ${isRTL ? 'flex-row-reverse' : ''}`}>
                {service.duration_minutes && (
                  <span className="flex items-center gap-1.5">
                    <Clock size={14} /> {service.duration_minutes} {isRTL ? 'دقيقة' : 'min'}
                  </span>
                )}
                {service.price && (
                  <span>{isRTL ? 'يبدأ من' : 'From'} {formatCurrency(service.price, 'ILS', locale)}</span>
                )}
              </div>
            </div>
          </div>
        </section>

        {/* ── Body ── */}
        <div className="max-w-7xl mx-auto px-4 py-14">
          <div className={`grid lg:grid-cols-3 gap-10 ${isRTL ? 'lg:flex-row-reverse' : ''}`}>

            {/* Main content */}
            <div className="lg:col-span-2 space-y-10">

              {/* Description */}
              <div>
                <h2
                  className="text-2xl font-bold text-deep-blue mb-4"
                  style={{ fontFamily: 'Cormorant Garamond, serif' }}
                >
                  {isRTL ? `ما هو ${service.title}؟` : `What Is ${service.title}?`}
                </h2>
                <p className="text-gray-500 leading-relaxed text-lg" dir={isRTL ? 'rtl' : 'ltr'}>
                  {service.description || service.short_description}
                </p>
              </div>

              {/* Benefits */}
              <div>
                <h3 className="text-xl font-bold text-deep-blue mb-5">
                  {isRTL ? 'مزايا العلاج' : 'Treatment Benefits'}
                </h3>
                <div className="grid md:grid-cols-2 gap-3">
                  {benefits.map((b) => (
                    <div key={b} className="flex items-center gap-3 bg-white border border-gray-100 rounded-xl p-3.5 shadow-card">
                      <div className="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center shrink-0">
                        <CheckCircle size={13} className="text-green-600" />
                      </div>
                      <span className="text-dark-text text-sm font-medium">{b}</span>
                    </div>
                  ))}
                </div>
              </div>

              {/* Process steps */}
              <div>
                <h3 className="text-xl font-bold text-deep-blue mb-6">
                  {isRTL ? 'خطوات العلاج' : 'Treatment Process'}
                </h3>
                <div className="space-y-4">
                  {steps.map((step, i) => (
                    <div key={i} className={`flex items-start gap-4 ${isRTL ? 'flex-row-reverse' : ''}`}>
                      <div className="w-8 h-8 bg-primary rounded-full flex items-center justify-center text-white text-sm font-bold shrink-0">
                        {i + 1}
                      </div>
                      <div className="flex-1 bg-dental-surface rounded-xl p-4">
                        <p className="text-dark-text text-sm font-medium">{step}</p>
                      </div>
                    </div>
                  ))}
                </div>
              </div>

              {/* FAQ */}
              {service.faq?.length > 0 && (
                <div>
                  <h3 className="text-xl font-bold text-deep-blue mb-5">
                    {isRTL ? 'الأسئلة الشائعة' : 'Frequently Asked Questions'}
                  </h3>
                  <div className="space-y-3">
                    {service.faq.map((faq: any, i: number) => (
                      <div key={i} className="bg-white border border-gray-100 rounded-xl p-5 shadow-card">
                        <h4 className="font-bold text-dark-text text-sm mb-2">{faq.question}</h4>
                        <p className="text-gray-500 text-sm leading-relaxed">{faq.answer}</p>
                      </div>
                    ))}
                  </div>
                </div>
              )}

            </div>

            {/* Sidebar */}
            <div className="space-y-6">
              {/* Book CTA */}
              <div className="bg-primary rounded-2xl p-6 text-white sticky top-28">
                <h3 className="font-bold text-xl mb-2">
                  {isRTL ? 'احجز هذا العلاج' : 'Book This Treatment'}
                </h3>
                <p className="text-white/75 text-sm mb-5 leading-relaxed">
                  {isRTL
                    ? 'احجز استشارة مجانية لمناقشة خياراتك والحصول على خطة علاج شخصية.'
                    : 'Schedule a free consultation to discuss your options and get a personalized treatment plan.'}
                </p>
                {service.duration_minutes && (
                  <div className="flex items-center gap-2 text-white/75 text-sm mb-3">
                    <Clock size={14} />
                    <span>{service.duration_minutes} {isRTL ? 'دقيقة' : 'min'}</span>
                  </div>
                )}
                {service.price && (
                  <div className="text-white/75 text-sm mb-5">
                    {isRTL ? 'يبدأ من ' : 'From '}
                    {formatCurrency(service.price, 'ILS', locale)}
                  </div>
                )}
                <Link
                  href={isRTL ? `/ar/booking?service=${service.id}` : `/booking?service=${service.id}`}
                  className="block w-full text-center bg-white text-primary hover:bg-soft-blue
                             font-bold py-3 rounded-xl transition-colors mb-3"
                >
                  {isRTL ? 'احجز استشارة مجانية' : 'Book Free Consultation'}
                </Link>
                <Link
                  href={isRTL ? '/ar/contact' : '/contact'}
                  className="block w-full text-center border border-white/30 text-white
                             hover:bg-white/10 font-semibold py-3 rounded-xl transition-colors text-sm"
                >
                  {isRTL ? 'تواصل معنا' : 'Ask a Question'}
                </Link>
              </div>

              {/* Related doctors */}
              {doctors.length > 0 && (
                <div className="bg-white border border-gray-100 rounded-2xl p-5 shadow-card">
                  <h4 className="font-bold text-deep-blue mb-4">
                    {isRTL ? 'الأطباء المتخصصون' : 'Specialist Doctors'}
                  </h4>
                  <div className="space-y-3">
                    {doctors.map((doc: any) => (
                      <div key={doc.id} className={`flex items-center gap-3 ${isRTL ? 'flex-row-reverse' : ''}`}>
                        <div className="w-10 h-10 bg-soft-blue rounded-full flex items-center justify-center shrink-0 font-bold text-primary">
                          {doc.name.charAt(0)}
                        </div>
                        <div className="flex-1 min-w-0">
                          <div className="font-semibold text-dark-text text-sm truncate">{doc.name}</div>
                          <div className="text-xs text-gray-400">{doc.specialty}</div>
                        </div>
                        <Link
                          href={isRTL ? `/ar/doctors/${doc.slug}` : `/doctors/${doc.slug}`}
                          className="text-primary hover:text-primary-700"
                        >
                          <ArrowRight size={14} className={isRTL ? 'rotate-180' : ''} />
                        </Link>
                      </div>
                    ))}
                  </div>
                </div>
              )}

              {/* Quick FAQ */}
              {!service.faq?.length && (
                <div className="bg-white border border-gray-100 rounded-2xl p-5 shadow-card">
                  <h4 className="font-bold text-deep-blue mb-4">
                    {isRTL ? 'أسئلة شائعة' : 'Common Questions'}
                  </h4>
                  <div className="space-y-3">
                    {(isRTL
                      ? ['هل الإجراء مؤلم؟', 'كم تستغرق فترة التعافي؟', 'هل تقدمون خطط دفع؟', 'ما النتائج المتوقعة؟']
                      : ['Is the procedure painful?', 'How long does recovery take?', 'Do you offer payment plans?', 'What results can I expect?']
                    ).map((q) => (
                      <div key={q} className="border-b border-gray-100 pb-3 last:border-0">
                        <div className="font-medium text-dark-text text-xs mb-1">{q}</div>
                        <div className="text-gray-400 text-xs">
                          {isRTL ? 'تواصل معنا للحصول على إجابة مفصلة.' : 'Contact us for a detailed consultation.'}
                        </div>
                      </div>
                    ))}
                  </div>
                </div>
              )}
            </div>
          </div>
        </div>
      </div>
    </PublicLayout>
  );
}
