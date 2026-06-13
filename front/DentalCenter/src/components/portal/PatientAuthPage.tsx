'use client';

import { useState, useEffect } from 'react';
import Link from 'next/link';
import { useRouter } from 'next/navigation';
import { useLocale, useTranslations } from 'next-intl';
import { motion, AnimatePresence } from 'framer-motion';
import { Eye, EyeOff, LoaderCircle, CircleAlert, CircleCheck, Mail } from 'lucide-react';
import { useAuth } from '@/lib/auth-context';
import { cn } from '@/lib/utils';

export default function PatientAuthPage() {
  const t      = useTranslations('auth');
  const locale = useLocale();
  const isRTL  = locale === 'ar';
  const router = useRouter();
  const { login, register, isLoggedIn, isLoading } = useAuth();

  const [mode,          setMode]          = useState<'login' | 'register'>('login');
  const [showPw,        setShowPw]        = useState(false);
  const [loading,       setLoading]       = useState(false);
  const [error,         setError]         = useState('');
  const [activationSent, setActivationSent] = useState(false);
  const [registeredEmail, setRegisteredEmail] = useState('');

  const [loginForm, setLoginForm] = useState({ login: '', password: '' });
  const [regForm,   setRegForm]   = useState({ name: '', phone: '', email: '', password: '' });

  const href = (p: string) => isRTL ? `/ar${p}` : p;

  useEffect(() => {
    if (!isLoading && isLoggedIn) {
      router.replace(href('/patient-portal/dashboard'));
    }
  }, [isLoading, isLoggedIn, router, isRTL]);

  const handleLogin = async () => {
    if (!loginForm.login || !loginForm.password) return;
    setLoading(true); setError('');
    try {
      await login(loginForm.login, loginForm.password);
      router.replace(href('/patient-portal/dashboard'));
    } catch (err: any) {
      const status = err?.response?.status;
      const msg = err?.response?.data?.message || '';

      if (status === 403) {
        setError(msg);
      } else {
        setError(msg || (isRTL ? 'خطأ في البيانات' : 'Invalid credentials'));
      }
    } finally {
      setLoading(false);
    }
  };

  const handleRegister = async () => {
    if (!regForm.name || !regForm.phone || !regForm.password) return;
    setLoading(true); setError('');
    try {
      const result = await register(regForm);

      if (result.needsActivation) {
        setRegisteredEmail(regForm.email || '');
        setActivationSent(true);
      } else {
        router.replace(href('/patient-portal/dashboard'));
      }
    } catch (err: any) {
      setError(err?.response?.data?.message || (isRTL ? 'حدث خطأ' : 'Registration failed'));
    } finally {
      setLoading(false);
    }
  };

  // ── Activation success screen ───────────────────────────────────────────
  if (activationSent) {
    return (
      <div className="min-h-screen bg-dental-surface flex items-center justify-center px-4 py-16">
        <div className="w-full max-w-md">
          <div className="bg-white rounded-3xl p-8 shadow-card border border-gray-100 text-center">
            <div className="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-5">
              <Mail size={32} className="text-green-600" />
            </div>
            <h2 className="text-2xl font-bold text-deep-blue mb-2">
              {isRTL ? 'تم إنشاء حسابك بنجاح!' : 'Account Created Successfully!'}
            </h2>
            <p className="text-gray-500 text-sm mb-6">
              {isRTL
                ? `لقد أرسلنا رابط التفعيل إلى ${registeredEmail || 'بريدك الإلكتروني'}. يرجى التحقق من بريدك الإلكتروني وتفعيل حسابك.`
                : `We've sent an activation link to ${registeredEmail || 'your email'}. Please check your inbox and activate your account.`
              }
            </p>
            <div className="bg-blue-50 border border-blue-100 rounded-xl p-4 mb-6 text-left" dir="ltr">
              <p className="text-xs text-blue-700 font-medium mb-1">
                {isRTL ? 'تعليمات:' : 'Steps:'}
              </p>
              <ol className="text-xs text-blue-600 space-y-1 list-decimal ml-4">
                <li>{isRTL ? 'افتح بريدك الإلكتروني' : 'Open your email inbox'}</li>
                <li>{isRTL ? 'ابحث عن رسالة التفعيل منا' : 'Find the activation email from us'}</li>
                <li>{isRTL ? 'انقر على رابط التفعيل' : 'Click the activation link'}</li>
                <li>{isRTL ? 'سجل الدخول إلى حسابك' : 'Log in to your account'}</li>
              </ol>
            </div>
            <button
              onClick={() => { setActivationSent(false); setMode('login'); }}
              className="w-full bg-primary hover:bg-primary-700 text-white font-bold py-3 rounded-xl text-sm transition-colors"
            >
              {isRTL ? 'انتقل إلى تسجيل الدخول' : 'Go to Login'}
            </button>
          </div>
        </div>
      </div>
    );
  }

  if (isLoading || isLoggedIn) {
    return (
      <div className="min-h-screen bg-dental-surface flex items-center justify-center">
        <LoaderCircle className="animate-spin text-primary" size={36} />
      </div>
    );
  }

  return (
    <div className="min-h-screen bg-dental-surface flex items-center justify-center px-4 py-16">
      <div className="w-full max-w-md">

        {/* Logo */}
        <div className="text-center mb-8">
          <Link href={href('/')} className="inline-flex items-center gap-2 mb-6">
            <div className="w-10 h-10 bg-primary rounded-xl flex items-center justify-center shadow-md">
              <span className="text-white font-bold text-xl" style={{ fontFamily: 'Cormorant Garamond, serif' }}>D</span>
            </div>
            <span className="font-bold text-deep-blue text-xl" style={{ fontFamily: 'Cormorant Garamond, serif' }}>
              Dental Center
            </span>
          </Link>
          <h1 className="text-2xl font-bold text-deep-blue">
            {mode === 'login' ? t('login') : t('registerTitle')}
          </h1>
          <p className="text-gray-500 text-sm mt-1">
            {mode === 'login' ? t('loginSubtitle') : (isRTL ? 'أنشئ حسابك للوصول إلى مواعيدك وفواتيرك' : 'Create your account to access appointments and invoices')}
          </p>
        </div>

        <div className="bg-white rounded-3xl p-8 shadow-card border border-gray-100">

          {/* Toggle tabs */}
          <div className="flex bg-dental-surface rounded-xl p-1 mb-6">
            {(['login', 'register'] as const).map((m) => (
              <button
                key={m}
                onClick={() => { setMode(m); setError(''); }}
                className={cn(
                  'flex-1 py-2 rounded-lg text-sm font-semibold transition-all',
                  mode === m
                    ? 'bg-white text-primary shadow-sm'
                    : 'text-gray-500 hover:text-gray-700'
                )}
              >
                {m === 'login' ? t('loginBtn') : t('register')}
              </button>
            ))}
          </div>

          {/* Error */}
          <AnimatePresence>
            {error && (
              <motion.div
                initial={{ opacity: 0, y: -8 }}
                animate={{ opacity: 1, y: 0 }}
                exit={{ opacity: 0 }}
                className="flex items-center gap-2 bg-red-50 border border-red-200 text-red-700
                           rounded-xl px-4 py-3 mb-5 text-sm"
              >
                <CircleAlert size={15} />
                {error}
              </motion.div>
            )}
          </AnimatePresence>

          <AnimatePresence mode="wait">
            {mode === 'login' ? (
              <motion.div
                key="login"
                initial={{ opacity: 0, x: -16 }}
                animate={{ opacity: 1, x: 0 }}
                exit={{ opacity: 0 }}
                className="space-y-4"
              >
                <AuthField
                  label={t('phoneOrEmail')}
                  value={loginForm.login}
                  onChange={(v) => setLoginForm({ ...loginForm, login: v })}
                  placeholder="+970 5X... or email"
                />
                <div>
                  <label className="text-sm font-medium text-dark-text mb-1.5 block">{t('password')}</label>
                  <div className="relative">
                    <input
                      type={showPw ? 'text' : 'password'}
                      value={loginForm.password}
                      onChange={(e) => setLoginForm({ ...loginForm, password: e.target.value })}
                      onKeyDown={(e) => e.key === 'Enter' && handleLogin()}
                      placeholder="••••••••"
                      className="w-full border-2 border-gray-200 rounded-xl px-4 py-3 pr-12 text-sm
                                 outline-none focus:border-primary transition-colors"
                    />
                    <button
                      onClick={() => setShowPw(!showPw)}
                      className="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"
                    >
                      {showPw ? <EyeOff size={16} /> : <Eye size={16} />}
                    </button>
                  </div>
                </div>
                <div className="flex items-center justify-between">
                  <label className="flex items-center gap-2 text-sm text-gray-500 cursor-pointer">
                    <input type="checkbox" className="accent-primary" />
                    {isRTL ? 'تذكرني' : 'Remember me'}
                  </label>
                  <button className="text-sm text-primary hover:underline">
                    {t('forgotPassword')}
                  </button>
                </div>
                <button
                  onClick={handleLogin}
                  disabled={loading || !loginForm.login || !loginForm.password}
                  className="w-full bg-primary hover:bg-primary-700 text-white font-bold
                             py-3 rounded-xl text-base flex items-center justify-center gap-2
                             transition-colors disabled:opacity-60"
                >
                  {loading && <LoaderCircle size={18} className="animate-spin" />}
                  {t('loginBtn')}
                </button>
              </motion.div>
            ) : (
              <motion.div
                key="register"
                initial={{ opacity: 0, x: 16 }}
                animate={{ opacity: 1, x: 0 }}
                exit={{ opacity: 0 }}
                className="space-y-4"
              >
                <AuthField label={t('name')} value={regForm.name} onChange={(v) => setRegForm({ ...regForm, name: v })} placeholder={isRTL ? 'الاسم الكامل' : 'Your full name'} />
                <AuthField label={t('phone')} value={regForm.phone} onChange={(v) => setRegForm({ ...regForm, phone: v })} placeholder="+970 5X XXX XXXX" type="tel" />
                <AuthField label={t('email')} value={regForm.email} onChange={(v) => setRegForm({ ...regForm, email: v })} placeholder="your@email.com (optional)" type="email" />
                <div>
                  <label className="text-sm font-medium text-dark-text mb-1.5 block">{t('password')}</label>
                  <div className="relative">
                    <input
                      type={showPw ? 'text' : 'password'}
                      value={regForm.password}
                      onChange={(e) => setRegForm({ ...regForm, password: e.target.value })}
                      placeholder="Min. 6 characters"
                      className="w-full border-2 border-gray-200 rounded-xl px-4 py-3 pr-12 text-sm
                                 outline-none focus:border-primary transition-colors"
                    />
                    <button onClick={() => setShowPw(!showPw)} className="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400">
                      {showPw ? <EyeOff size={16} /> : <Eye size={16} />}
                    </button>
                  </div>
                </div>
                {regForm.email && (
                  <p className="text-xs text-gray-400 flex items-center gap-1">
                    <Mail size={12} />
                    {isRTL ? 'سيتم إرسال رابط التفعيل إلى بريدك الإلكتروني' : 'An activation link will be sent to your email'}
                  </p>
                )}
                <button
                  onClick={handleRegister}
                  disabled={loading || !regForm.name || !regForm.phone || !regForm.password}
                  className="w-full bg-primary hover:bg-primary-700 text-white font-bold
                             py-3 rounded-xl text-base flex items-center justify-center gap-2
                             transition-colors disabled:opacity-60"
                >
                  {loading && <LoaderCircle size={18} className="animate-spin" />}
                  {t('createAccount')}
                </button>
              </motion.div>
            )}
          </AnimatePresence>

          <div className="mt-6 pt-6 border-t border-gray-100 text-center">
            <Link
              href={href('/booking')}
              className="w-full block border border-primary text-primary font-semibold
                         py-3 rounded-xl hover:bg-soft-blue transition-colors text-sm"
            >
              {isRTL ? 'احجز أول موعد لك' : 'Book Your First Appointment'}
            </Link>
          </div>
        </div>
      </div>
    </div>
  );
}

function AuthField({ label, value, onChange, placeholder, type = 'text' }: {
  label: string; value: string; onChange: (v: string) => void;
  placeholder?: string; type?: string;
}) {
  return (
    <div>
      <label className="text-sm font-medium text-dark-text mb-1.5 block">{label}</label>
      <input
        type={type} value={value}
        onChange={(e) => onChange(e.target.value)}
        placeholder={placeholder}
        className="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-sm
                   outline-none focus:border-primary transition-colors"
      />
    </div>
  );
}
