'use client';

import { useState } from 'react';
import { useLocale, useTranslations } from 'next-intl';
import { motion } from 'framer-motion';
import { Phone, MessageCircle, MapPin, Clock, Mail, Send, Loader2, CheckCircle } from 'lucide-react';
import { sendContact } from '@/lib/api';
import { cn, whatsappLink } from '@/lib/utils';
import PublicLayout from '@/components/layout/PublicLayout';

export default function ContactPage() {
  const t      = useTranslations('contact');
  const locale = useLocale();
  const isRTL  = locale === 'ar';

  const [form,    setForm]    = useState({ name: '', phone: '', email: '', message: '' });
  const [loading, setLoading] = useState(false);
  const [sent,    setSent]    = useState(false);
  const [error,   setError]   = useState('');

  const handleSubmit = async () => {
    if (!form.name || !form.phone || !form.message) return;
    setLoading(true); setError('');
    try {
      await sendContact(form);
      setSent(true);
    } catch (err: any) {
      setError(err?.response?.data?.message || t('common.error'));
    } finally {
      setLoading(false);
    }
  };

  const contacts = [
    {
      icon: Phone,
      title_en: 'Call Us', title_ar: 'اتصل بنا',
      value: '+970-2-XXX-XXXX',
      sub_en: 'Sun–Thu 8AM–7PM, Sat 9AM–4PM',
      sub_ar: 'الأحد–الخميس 8ص–7م، السبت 9ص–4م',
      href: 'tel:+970-2-XXX-XXXX',
      color: 'bg-blue-50 text-blue-600',
    },
    {
      icon: MessageCircle,
      title_en: 'WhatsApp', title_ar: 'واتساب',
      value: isRTL ? 'تحدث مع فريقنا' : 'Chat with our team',
      sub_en: 'Instant responses, 7 days/week',
      sub_ar: 'ردود فورية، 7 أيام في الأسبوع',
      href: whatsappLink('+970XXXXXXXXX', isRTL ? 'مرحباً، أريد الاستفسار' : 'Hello, I have an enquiry'),
      color: 'bg-green-50 text-green-600',
    },
    {
      icon: Mail,
      title_en: 'Email', title_ar: 'البريد الإلكتروني',
      value: 'info@dentalcenter.com',
      sub_en: 'Response within 4 hours',
      sub_ar: 'رد خلال 4 ساعات',
      href: 'mailto:info@dentalcenter.com',
      color: 'bg-purple-50 text-purple-600',
    },
    {
      icon: MapPin,
      title_en: 'Visit Us', title_ar: 'زورنا',
      value: isRTL ? 'رام الله، فلسطين' : 'Ramallah, Palestine',
      sub_en: 'Get directions →',
      sub_ar: 'احصل على الاتجاهات →',
      href: '#',
      color: 'bg-orange-50 text-orange-600',
    },
  ];

  return (
    <PublicLayout>
      <div>
        {/* Hero */}
        <section
          className="py-20 text-white text-center"
          style={{ background: 'linear-gradient(135deg, #17324D, #0D5C9F)' }}
        >
          <div className="max-w-7xl mx-auto px-4">
            <span className="inline-block bg-white/15 text-white text-xs font-semibold tracking-widest uppercase
                             px-4 py-1.5 rounded-full border border-white/20 mb-5">
              {isRTL ? 'تواصل معنا' : 'Contact Us'}
            </span>
            <h1
              className="text-4xl md:text-5xl font-bold mb-5"
              style={{ fontFamily: 'Cormorant Garamond, serif' }}
            >
              {isRTL ? 'نحن هنا لخدمتك' : "We're Here for You"}
            </h1>
            <p className="text-white/75 text-lg max-w-xl mx-auto">
              {isRTL
                ? 'تواصل من خلال أي قناة — هاتف، واتساب، أو النموذج أدناه. يرد فريقنا خلال 30 دقيقة.'
                : 'Reach out through any channel — phone, WhatsApp, or the form below. Our team responds within 30 minutes.'}
            </p>
          </div>
        </section>

        {/* Body */}
        <section className="py-16 bg-dental-surface">
          <div className="max-w-7xl mx-auto px-4">
            <div className={`grid lg:grid-cols-3 gap-10 ${isRTL ? 'lg:flex-row-reverse' : ''}`}>

              {/* Contact info */}
              <div className="space-y-4">
                {contacts.map((item) => (
                  <a
                    key={item.title_en}
                    href={item.href}
                    target={item.href.startsWith('http') ? '_blank' : undefined}
                    rel="noreferrer"
                    className={cn(
                      'flex items-start gap-4 bg-white p-5 rounded-2xl border border-gray-100',
                      'shadow-card hover:shadow-card-hover transition-all group',
                      isRTL && 'flex-row-reverse'
                    )}
                  >
                    <div className={`w-11 h-11 rounded-xl ${item.color} flex items-center justify-center shrink-0`}>
                      <item.icon size={19} />
                    </div>
                    <div className={isRTL ? 'text-right' : ''}>
                      <div className="font-bold text-deep-blue text-sm">
                        {isRTL ? item.title_ar : item.title_en}
                      </div>
                      <div className="text-dark-text text-sm group-hover:text-primary transition-colors">
                        {item.value}
                      </div>
                      <div className="text-gray-400 text-xs mt-0.5">
                        {isRTL ? item.sub_ar : item.sub_en}
                      </div>
                    </div>
                  </a>
                ))}

                {/* Working hours */}
                <div className={cn(
                  'bg-white p-5 rounded-2xl border border-gray-100 shadow-card',
                  isRTL && 'text-right'
                )}>
                  <div className={cn('flex items-center gap-2 mb-4', isRTL && 'flex-row-reverse')}>
                    <Clock size={15} className="text-primary" />
                    <span className="font-bold text-dark-text text-sm">{t('workingHours')}</span>
                  </div>
                  <div className="space-y-2 text-sm">
                    {[
                      { day: t('sunThu'), time: '8:00 AM – 7:00 PM' },
                      { day: isRTL ? 'السبت' : 'Saturday',  time: '9:00 AM – 4:00 PM' },
                      { day: isRTL ? 'الجمعة' : 'Friday',   time: isRTL ? 'طوارئ فقط' : 'Emergency Only', red: true },
                    ].map(({ day, time, red }) => (
                      <div key={day} className={cn('flex justify-between', isRTL && 'flex-row-reverse')}>
                        <span className="text-gray-400">{day}</span>
                        <span className={cn('font-medium', red ? 'text-amber-500' : 'text-dark-text')}>{time}</span>
                      </div>
                    ))}
                  </div>
                </div>
              </div>

              {/* Contact form */}
              <div className="lg:col-span-2">
                <div className="bg-white rounded-3xl p-8 shadow-card border border-gray-100">
                  {sent ? (
                    <motion.div
                      initial={{ opacity: 0, scale: 0.9 }}
                      animate={{ opacity: 1, scale: 1 }}
                      className="text-center py-8"
                    >
                      <div className="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <CheckCircle size={32} className="text-green-500" />
                      </div>
                      <h3 className="font-bold text-deep-blue text-xl mb-2" style={{ fontFamily: 'Cormorant Garamond, serif' }}>
                        {isRTL ? 'تم إرسال رسالتك!' : 'Message Sent!'}
                      </h3>
                      <p className="text-gray-500">{t('success')}</p>
                    </motion.div>
                  ) : (
                    <>
                      <h2
                        className="text-2xl font-bold text-deep-blue mb-6"
                        style={{ fontFamily: 'Cormorant Garamond, serif' }}
                      >
                        {isRTL ? 'أرسل لنا رسالة' : 'Send Us a Message'}
                      </h2>

                      {error && (
                        <div className="bg-red-50 border border-red-200 text-red-600 rounded-xl px-4 py-3 mb-5 text-sm">
                          {error}
                        </div>
                      )}

                      <div className="grid md:grid-cols-2 gap-4 mb-4">
                        <div>
                          <label className="text-sm font-semibold text-dark-text mb-1.5 block">{t('name')} *</label>
                          <input
                            value={form.name}
                            onChange={(e) => setForm({ ...form, name: e.target.value })}
                            placeholder={isRTL ? 'اسمك الكامل' : 'Your full name'}
                            className="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-sm
                                       outline-none focus:border-primary transition-colors"
                          />
                        </div>
                        <div>
                          <label className="text-sm font-semibold text-dark-text mb-1.5 block">{t('phone')} *</label>
                          <input
                            value={form.phone}
                            onChange={(e) => setForm({ ...form, phone: e.target.value })}
                            placeholder="+970 5X XXX XXXX"
                            type="tel"
                            className="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-sm
                                       outline-none focus:border-primary transition-colors"
                          />
                        </div>
                      </div>

                      <div className="mb-4">
                        <label className="text-sm font-semibold text-dark-text mb-1.5 block">{t('email')}</label>
                        <input
                          value={form.email}
                          onChange={(e) => setForm({ ...form, email: e.target.value })}
                          placeholder="your@email.com"
                          type="email"
                          className="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-sm
                                     outline-none focus:border-primary transition-colors"
                        />
                      </div>

                      <div className="mb-6">
                        <label className="text-sm font-semibold text-dark-text mb-1.5 block">{t('message')} *</label>
                        <textarea
                          value={form.message}
                          onChange={(e) => setForm({ ...form, message: e.target.value })}
                          rows={5}
                          placeholder={isRTL ? 'كيف يمكننا مساعدتك؟' : 'How can we help you?'}
                          className="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-sm
                                     outline-none focus:border-primary transition-colors resize-none"
                        />
                      </div>

                      <button
                        onClick={handleSubmit}
                        disabled={loading || !form.name || !form.phone || !form.message}
                        className={cn(
                          'w-full flex items-center justify-center gap-2 bg-primary hover:bg-primary-700',
                          'text-white font-bold py-4 rounded-xl transition-colors text-base',
                          'disabled:opacity-60 disabled:cursor-not-allowed'
                        )}
                      >
                        {loading
                          ? <><Loader2 size={18} className="animate-spin" /> {isRTL ? 'جارٍ الإرسال...' : 'Sending...'}</>
                          : <><Send size={18} /> {t('send')}</>
                        }
                      </button>
                    </>
                  )}
                </div>
              </div>

            </div>
          </div>
        </section>
      </div>
    </PublicLayout>
  );
}
