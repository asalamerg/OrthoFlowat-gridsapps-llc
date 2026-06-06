'use client';

import { useState } from 'react';
import { useLocale, useTranslations } from 'next-intl';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { Loader2, CheckCircle, User, Phone, Mail, Globe } from 'lucide-react';
import toast from 'react-hot-toast';
import { getPatientDashboard, updatePatientProfile } from '@/lib/api';
import { useAuth } from '@/lib/auth-context';
import { cn } from '@/lib/utils';
import PortalLayout from '@/components/portal/PortalLayout';

export default function ProfilePage() {
  const locale        = useLocale();
  const isRTL         = locale === 'ar';
  const { patient }   = useAuth();
  const queryClient   = useQueryClient();

  const [form, setForm] = useState({
    name:               patient?.name  || '',
    email:              patient?.email || '',
    preferred_language: (locale as 'en' | 'ar') || 'en',
  });
  const [saved, setSaved] = useState(false);

  const mutation = useMutation({
    mutationFn: () => updatePatientProfile(form),
    onSuccess: () => {
      setSaved(true);
      queryClient.invalidateQueries({ queryKey: ['portal-dashboard'] });
      toast.success(isRTL ? 'تم تحديث الملف الشخصي' : 'Profile updated successfully');
      setTimeout(() => setSaved(false), 3000);
    },
    onError: (err: any) => {
      toast.error(err?.response?.data?.message || (isRTL ? 'حدث خطأ' : 'Update failed'));
    },
  });

  const field = (
    label: string,
    icon: React.ReactNode,
    key: keyof typeof form,
    type = 'text',
    placeholder = '',
    disabled = false,
  ) => (
    <div className="mb-5">
      <label className={cn('text-sm font-semibold text-dark-text mb-1.5 flex items-center gap-2', isRTL && 'flex-row-reverse')}>
        {icon}
        {label}
      </label>
      <input
        type={type}
        value={form[key]}
        onChange={(e) => setForm({ ...form, [key]: e.target.value })}
        disabled={disabled}
        placeholder={placeholder}
        className={cn(
          'w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-sm outline-none transition-colors',
          'focus:border-primary',
          disabled && 'bg-gray-50 cursor-not-allowed text-gray-400'
        )}
      />
    </div>
  );

  return (
    <PortalLayout>
      <div className="max-w-xl">
        <h1
          className="text-2xl font-bold text-deep-blue mb-6"
          style={{ fontFamily: 'Cormorant Garamond, serif' }}
        >
          {isRTL ? 'ملفي الشخصي' : 'My Profile'}
        </h1>

        <div className="bg-white rounded-2xl border border-gray-100 shadow-card p-6">

          {/* Avatar */}
          <div className={cn('flex items-center gap-4 mb-6 pb-6 border-b border-gray-100', isRTL && 'flex-row-reverse')}>
            <div className="w-16 h-16 bg-primary rounded-full flex items-center justify-center text-white text-2xl font-bold shrink-0">
              {patient?.name?.charAt(0) || 'P'}
            </div>
            <div className={isRTL ? 'text-right' : ''}>
              <div className="font-bold text-deep-blue text-lg">{patient?.name}</div>
              <div className="text-gray-400 text-sm">{patient?.phone}</div>
              <div className="text-xs text-primary mt-1 font-medium">
                🎁 {patient?.total_points || 0} {isRTL ? 'نقطة' : 'reward points'}
              </div>
            </div>
          </div>

          {/* Read-only phone */}
          <div className="mb-5">
            <label className={cn('text-sm font-semibold text-dark-text mb-1.5 flex items-center gap-2', isRTL && 'flex-row-reverse')}>
              <Phone size={14} />
              {isRTL ? 'رقم الهاتف' : 'Phone Number'}
              <span className="text-xs font-normal text-gray-400 ml-1">
                ({isRTL ? 'لا يمكن تغييره' : 'Cannot be changed'})
              </span>
            </label>
            <input
              type="tel"
              value={patient?.phone || ''}
              disabled
              className="w-full border-2 border-gray-100 rounded-xl px-4 py-3 text-sm bg-gray-50 text-gray-400 cursor-not-allowed"
            />
          </div>

          {field(
            isRTL ? 'الاسم الكامل' : 'Full Name',
            <User size={14} />,
            'name',
            'text',
            isRTL ? 'اسمك الكامل' : 'Your full name',
          )}

          {field(
            isRTL ? 'البريد الإلكتروني' : 'Email Address',
            <Mail size={14} />,
            'email',
            'email',
            'your@email.com',
          )}

          {/* Language preference */}
          <div className="mb-6">
            <label className={cn('text-sm font-semibold text-dark-text mb-2 flex items-center gap-2', isRTL && 'flex-row-reverse')}>
              <Globe size={14} />
              {isRTL ? 'اللغة المفضلة' : 'Preferred Language'}
            </label>
            <div className="flex gap-3">
              {(['en', 'ar'] as const).map((lang) => (
                <button
                  key={lang}
                  onClick={() => setForm({ ...form, preferred_language: lang })}
                  className={cn(
                    'flex-1 py-3 rounded-xl border-2 text-sm font-semibold transition-all',
                    form.preferred_language === lang
                      ? 'border-primary bg-soft-blue text-primary'
                      : 'border-gray-200 text-gray-500 hover:border-gray-300'
                  )}
                >
                  {lang === 'en' ? '🇬🇧 English' : '🇸🇦 العربية'}
                </button>
              ))}
            </div>
          </div>

          {/* Save button */}
          <button
            onClick={() => mutation.mutate()}
            disabled={mutation.isPending || !form.name}
            className={cn(
              'w-full flex items-center justify-center gap-2 py-3 rounded-xl',
              'font-bold text-sm transition-all',
              saved
                ? 'bg-green-500 text-white'
                : 'bg-primary hover:bg-primary-700 text-white',
              (mutation.isPending || !form.name) && 'opacity-60 cursor-not-allowed'
            )}
          >
            {mutation.isPending ? (
              <><Loader2 size={16} className="animate-spin" /> {isRTL ? 'جاري الحفظ...' : 'Saving...'}</>
            ) : saved ? (
              <><CheckCircle size={16} /> {isRTL ? 'تم الحفظ!' : 'Saved!'}</>
            ) : (
              isRTL ? 'حفظ التغييرات' : 'Save Changes'
            )}
          </button>
        </div>
      </div>
    </PortalLayout>
  );
}
