'use client';

import Link from 'next/link';
import { useTranslations, useLocale } from 'next-intl';
import {
  Phone, MessageCircle, MapPin, Clock,
  Facebook, Instagram, Youtube, Twitter, ArrowRight
} from 'lucide-react';
import { cn } from '@/lib/utils';

export default function Footer({ settings }: { settings?: Record<string, string> }) {
  const t      = useTranslations();
  const locale = useLocale();
  const isRTL  = locale === 'ar';

  const href = (path: string) => isRTL ? `/ar${path}` : path;

  const phone    = settings?.phone    || '+970-2-XXX-XXXX';
  const whatsapp = settings?.whatsapp || phone;
  const address  = settings?.address  || '';
  const email    = settings?.email    || '';
  const clinicName = settings?.app_name || 'Dental Center';
  const year     = new Date().getFullYear();

  const treatments = [
    'Dental Implants', 'Hollywood Smile', 'Veneers',
    'Orthodontics', 'Teeth Whitening', 'Gum Treatment', 'Pediatric Dentistry',
  ];

  const treatmentsAr = [
    'زراعة الأسنان', 'ابتسامة هوليوود', 'القشور',
    'تقويم الأسنان', 'تبييض الأسنان', 'علاج اللثة', 'طب أسنان الأطفال',
  ];

  const resources = [
    { label: isRTL ? 'بوابة المريض'    : 'Patient Portal',    path: '/patient-portal' },
    { label: isRTL ? 'احجز موعداً'      : 'Book Appointment',  path: '/booking' },
    { label: isRTL ? 'قبل وبعد'         : 'Before & After',    path: '/before-after' },
    { label: isRTL ? 'مدونتنا'          : 'Blog & Education',  path: '/blog' },
    { label: isRTL ? 'من نحن'           : 'About Us',          path: '/about' },
  ];

  const socials = [
    { Icon: Facebook,  label: 'Facebook',  url: settings?.facebook  || '#' },
    { Icon: Instagram, label: 'Instagram', url: settings?.instagram || '#' },
    { Icon: Youtube,   label: 'YouTube',   url: '#' },
    { Icon: Twitter,   label: 'X',         url: '#' },
  ];

  return (
    <footer className="bg-deep-blue text-white">
      {/* Gold accent line */}
      <div className="h-1 w-full bg-gradient-gold" />

      {/* Newsletter */}
      <div className="border-b border-white/10 bg-[#0d2944]">
        <div className={cn(
          'max-w-7xl mx-auto px-4 py-10 flex flex-col md:flex-row items-center justify-between gap-6',
          isRTL && 'md:flex-row-reverse'
        )}>
          <div className={isRTL ? 'text-right' : ''}>
            <h3
              className="text-white font-bold text-xl mb-1"
              style={{ fontFamily: 'Cormorant Garamond, serif' }}
            >
              {isRTL
                ? 'ابقَ على اطلاع. احصل على نصائح صحة الأسنان.'
                : 'Stay Informed. Get Dental Wellness Tips.'}
            </h3>
            <p className="text-white/55 text-sm">
              {isRTL
                ? 'رؤى شهرية من متخصصينا — بدون بريد مزعج أبداً.'
                : 'Monthly insights from our specialists — no spam, ever.'}
            </p>
          </div>
          <form
            className={cn('flex gap-2 w-full md:w-auto', isRTL && 'flex-row-reverse')}
            onSubmit={(e) => e.preventDefault()}
          >
            <input
              type="email"
              placeholder={isRTL ? 'بريدك الإلكتروني' : 'Your email address'}
              className="flex-1 bg-white/10 border border-white/20 text-white placeholder:text-white/40
                         focus:border-gold rounded-xl px-4 py-2.5 outline-none min-w-48 text-sm
                         focus:bg-white/15 transition-colors"
            />
            <button
              type="submit"
              className="bg-gold hover:bg-amber-400 text-deep-blue font-semibold rounded-xl px-5 py-2.5
                         flex items-center gap-2 text-sm shrink-0 transition-colors"
            >
              {isRTL ? 'اشترك' : 'Subscribe'}
              <ArrowRight size={14} className={isRTL ? 'rotate-180' : ''} />
            </button>
          </form>
        </div>
      </div>

      {/* Main footer grid */}
      <div className="max-w-7xl mx-auto px-4 py-16">
        <div className={cn(
          'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10',
          isRTL && 'text-right'
        )}>

          {/* Brand col */}
          <div className="lg:col-span-2">
            <div className={cn('flex items-center gap-3 mb-5', isRTL && 'flex-row-reverse')}>
              <div className="w-11 h-11 bg-gradient-to-br from-primary to-sky-blue rounded-xl flex items-center justify-center shadow-lg">
                <span
                  className="text-white font-bold text-xl"
                  style={{ fontFamily: 'Cormorant Garamond, serif' }}
                >
                  D
                </span>
              </div>
              <div>
                <div
                  className="font-bold text-white text-xl"
                  style={{ fontFamily: 'Cormorant Garamond, serif' }}
                >
                  {clinicName}
                </div>
                <div className="text-[10px] text-gold/80 tracking-widest uppercase font-semibold">
                  {isRTL ? 'مركز طب الأسنان المتميز' : 'Premium Dental Center'}
                </div>
              </div>
            </div>
            <p className="text-white/60 text-sm leading-relaxed mb-7 max-w-xs">
              {isRTL
                ? 'نجمع بين التميز السريري ورعاية المرضى بمستوى الضيافة الفندقية. رحلة تحويل ابتسامتك تبدأ هنا.'
                : 'Combining clinical excellence with hospitality-grade patient care. Your smile transformation starts here.'}
            </p>
            <div className={cn('flex gap-2.5 mb-7', isRTL && 'flex-row-reverse')}>
              {socials.map(({ Icon, label, url }) => (
                <a
                  key={label}
                  href={url}
                  aria-label={label}
                  target="_blank" rel="noreferrer"
                  className="w-9 h-9 bg-white/8 hover:bg-primary border border-white/10 hover:border-primary
                             rounded-xl flex items-center justify-center transition-all hover:scale-110"
                >
                  <Icon size={15} />
                </a>
              ))}
            </div>
            <div className={cn('flex flex-wrap gap-2', isRTL && 'flex-row-reverse justify-end')}>
              {['JCI Accredited', 'ISO 9001', 'AACD Member'].map((b) => (
                <span
                  key={b}
                  className="text-[10px] font-semibold tracking-wide border border-gold/30 text-gold/70 px-2.5 py-1 rounded-full"
                >
                  {b}
                </span>
              ))}
            </div>
          </div>

          {/* Treatments */}
          <div>
            <h4 className="font-semibold text-white/90 mb-5 text-[11px] uppercase tracking-widest">
              {isRTL ? 'العلاجات' : 'Treatments'}
            </h4>
            <ul className="space-y-2.5">
              {(isRTL ? treatmentsAr : treatments).map((s, i) => (
                <li key={s}>
                  <Link
                    href={href('/services')}
                    className={cn(
                      'text-white/50 hover:text-gold text-sm transition-colors flex items-center gap-1.5 group',
                      isRTL && 'flex-row-reverse'
                    )}
                  >
                    <span className="w-0 overflow-hidden group-hover:w-3 transition-all duration-200 text-gold">
                      {isRTL ? '‹' : '›'}
                    </span>
                    {s}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          {/* Resources */}
          <div>
            <h4 className="font-semibold text-white/90 mb-5 text-[11px] uppercase tracking-widest">
              {isRTL ? 'موارد المريض' : 'Patient Resources'}
            </h4>
            <ul className="space-y-2.5">
              {resources.map((item) => (
                <li key={item.path}>
                  <Link
                    href={href(item.path)}
                    className={cn(
                      'text-white/50 hover:text-gold text-sm transition-colors flex items-center gap-1.5 group',
                      isRTL && 'flex-row-reverse'
                    )}
                  >
                    <span className="w-0 overflow-hidden group-hover:w-3 transition-all duration-200 text-gold">
                      {isRTL ? '‹' : '›'}
                    </span>
                    {item.label}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          {/* Contact */}
          <div>
            <h4 className="font-semibold text-white/90 mb-5 text-[11px] uppercase tracking-widest">
              {isRTL ? 'تواصل معنا' : 'Contact'}
            </h4>
            <ul className="space-y-4">
              {address && (
                <li className={cn('flex items-start gap-3', isRTL && 'flex-row-reverse')}>
                  <div className="w-7 h-7 rounded-lg bg-white/8 flex items-center justify-center shrink-0 mt-0.5">
                    <MapPin size={13} className="text-gold" />
                  </div>
                  <span className="text-white/55 text-sm leading-snug">{address}</span>
                </li>
              )}
              <li>
                <a
                  href={`tel:${phone}`}
                  className={cn(
                    'flex items-center gap-3 text-white/55 hover:text-gold text-sm transition-colors group',
                    isRTL && 'flex-row-reverse'
                  )}
                >
                  <div className="w-7 h-7 rounded-lg bg-white/8 group-hover:bg-primary/20 flex items-center justify-center shrink-0 transition-colors">
                    <Phone size={13} className="text-gold" />
                  </div>
                  {phone}
                </a>
              </li>
              <li>
                <a
                  href={`https://wa.me/${whatsapp.replace(/\D/,'')}`}
                  target="_blank" rel="noreferrer"
                  className={cn(
                    'flex items-center gap-3 text-white/55 hover:text-gold text-sm transition-colors group',
                    isRTL && 'flex-row-reverse'
                  )}
                >
                  <div className="w-7 h-7 rounded-lg bg-white/8 group-hover:bg-green-700/30 flex items-center justify-center shrink-0 transition-colors">
                    <MessageCircle size={13} className="text-gold" />
                  </div>
                  {isRTL ? 'واتساب' : 'WhatsApp Chat'}
                </a>
              </li>
              <li className={cn('flex items-start gap-3', isRTL && 'flex-row-reverse')}>
                <div className="w-7 h-7 rounded-lg bg-white/8 flex items-center justify-center shrink-0 mt-0.5">
                  <Clock size={13} className="text-gold" />
                </div>
                <div className="text-white/55 text-sm space-y-0.5">
                  <div>{isRTL ? 'الأحد – الخميس: 8:00 ص – 7:00 م' : 'Sun–Thu: 8:00 AM – 7:00 PM'}</div>
                  <div>{isRTL ? 'السبت: 9:00 ص – 4:00 م' : 'Sat: 9:00 AM – 4:00 PM'}</div>
                  <div className="text-amber-400/70">
                    {isRTL ? 'الجمعة: طوارئ فقط' : 'Fri: Emergency Only'}
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>

      {/* Bottom bar */}
      <div className="border-t border-white/8">
        <div className={cn(
          'max-w-7xl mx-auto px-4 py-5 flex flex-col md:flex-row items-center justify-between gap-4',
          isRTL && 'md:flex-row-reverse'
        )}>
          <p className="text-white/35 text-xs">
            © {year} {clinicName}. {t('footer.rights')}.
          </p>
          <div className={cn('flex flex-wrap justify-center gap-5', isRTL && 'flex-row-reverse')}>
            <Link href={href('/privacy')} className="text-white/35 hover:text-white/65 text-xs transition-colors">
              {t('footer.privacy')}
            </Link>
            <Link href={href('/terms')} className="text-white/35 hover:text-white/65 text-xs transition-colors">
              {t('footer.terms')}
            </Link>
          </div>
        </div>
      </div>
    </footer>
  );
}
