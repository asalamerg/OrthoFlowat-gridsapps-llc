'use client';

import { useEffect, useState } from 'react';
import { useSearchParams, useRouter } from 'next/navigation';
import Link from 'next/link';
import { useLocale } from 'next-intl';
import { motion } from 'framer-motion';
import { LoaderCircle, CircleCheck, CircleX, TriangleAlert, Mail } from 'lucide-react';
import { patientActivate, resendPatientActivation } from '@/lib/api';
import { useAuth } from '@/lib/auth-context';

type ActivationState = 'loading' | 'success' | 'error' | 'already_activated' | 'idle';

export default function ActivatePage() {
  const searchParams = useSearchParams();
  const router = useRouter();
  const locale = useLocale();
  const isRTL  = locale === 'ar';
  const { isLoggedIn } = useAuth();

  const [state, setState] = useState<ActivationState>('idle');
  const [message, setMessage] = useState('');
  const [resending, setResending] = useState(false);
  const [resendSent, setResendSent] = useState(false);

  const token = searchParams.get('token');
  const email = searchParams.get('email');

  const href = (p: string) => isRTL ? `/ar${p}` : p;

  // Activate on mount if token and email are present
  useEffect(() => {
    if (!token || !email) {
      setState('idle');
      return;
    }

    const activate = async () => {
      setState('loading');
      try {
        const res = await patientActivate({ token, email });
        const data = res.data.data;

        if (data.activated) {
          setState('success');
          setMessage(data.message || (
            isRTL ? 'تم تفعيل حسابك بنجاح!' : 'Your account has been activated successfully!'
          ));
        } else {
          setState('already_activated');
          setMessage(data.message || (
            isRTL ? 'حسابك مفعل بالفعل.' : 'Your account is already activated.'
          ));
        }
      } catch (err: any) {
        setState('error');
        setMessage(
          err?.response?.data?.message || (
            isRTL
              ? 'رابط التفعيل غير صالح أو منتهي الصلاحية.'
              : 'Invalid or expired activation link.'
          )
        );
      }
    };

    activate();
  }, [token, email, isRTL]);

  const handleResend = async () => {
    if (!email) return;
    setResending(true);
    try {
      await resendPatientActivation({ email });
      setResendSent(true);
    } catch (err: any) {
      setMessage(
        err?.response?.data?.message || (
          isRTL ? 'فشل إرسال رابط التفعيل.' : 'Failed to resend activation link.'
        )
      );
    } finally {
      setResending(false);
    }
  };

  // No token — show info page
  if (!token || !email) {
    return (
      <div className="min-h-screen bg-dental-surface flex items-center justify-center px-4 py-16">
        <div className="w-full max-w-md">
          <div className="bg-white rounded-3xl p-8 shadow-card border border-gray-100 text-center">
            <div className="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-5">
              <Mail size={32} className="text-blue-600" />
            </div>
            <h2 className="text-2xl font-bold text-deep-blue mb-2">
              {isRTL ? 'تفعيل الحساب' : 'Account Activation'}
            </h2>
            <p className="text-gray-500 text-sm mb-6">
              {isRTL
                ? 'يرجى استخدام رابط التفعيل الذي أرسلناه إلى بريدك الإلكتروني لتفعيل حسابك.'
                : 'Please use the activation link sent to your email to activate your account.'
              }
            </p>
            {email && (
              <button
                onClick={handleResend}
                disabled={resending || resendSent}
                className="w-full bg-primary hover:bg-primary-700 text-white font-bold
                           py-3 rounded-xl text-sm transition-colors disabled:opacity-60
                           flex items-center justify-center gap-2 mb-4"
              >
                {resending && <LoaderCircle size={16} className="animate-spin" />}
                {resendSent
                  ? (isRTL ? 'تم إرسال رابط التفعيل' : 'Activation Link Sent')
                  : (resending
                    ? (isRTL ? 'جاري الإرسال...' : 'Sending...')
                    : (isRTL ? 'إعادة إرسال رابط التفعيل' : 'Resend Activation Link')
                  )
                }
              </button>
            )}
            {resendSent && (
              <motion.p
                initial={{ opacity: 0 }}
                animate={{ opacity: 1 }}
                className="text-sm text-green-600 mb-4"
              >
                {isRTL ? 'تم إرسال رابط التفعيل إلى بريدك الإلكتروني.' : 'Activation link has been sent to your email.'}
              </motion.p>
            )}
            <Link
              href={href('/patient-portal')}
              className="w-full block border border-primary text-primary font-semibold
                         py-3 rounded-xl hover:bg-soft-blue transition-colors text-sm"
            >
              {isRTL ? 'العودة إلى تسجيل الدخول' : 'Back to Login'}
            </Link>
          </div>
        </div>
      </div>
    );
  }

  // ── Loading state ─────────────────────────────────────────────────────
  if (state === 'loading') {
    return (
      <div className="min-h-screen bg-dental-surface flex items-center justify-center px-4">
        <div className="text-center">
          <LoaderCircle size={40} className="animate-spin text-primary mx-auto mb-4" />
          <p className="text-gray-500">
            {isRTL ? 'جاري تفعيل حسابك...' : 'Activating your account...'}
          </p>
        </div>
      </div>
    );
  }

  // ── Success state ─────────────────────────────────────────────────────
  if (state === 'success') {
    return (
      <div className="min-h-screen bg-dental-surface flex items-center justify-center px-4 py-16">
        <motion.div
          initial={{ scale: 0.9, opacity: 0 }}
          animate={{ scale: 1, opacity: 1 }}
          className="w-full max-w-md"
        >
          <div className="bg-white rounded-3xl p-8 shadow-card border border-gray-100 text-center">
            <div className="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-5">
              <CircleCheck size={32} className="text-green-600" />
            </div>
            <h2 className="text-2xl font-bold text-deep-blue mb-2">
              {isRTL ? 'تم التفعيل بنجاح!' : 'Activated Successfully!'}
            </h2>
            <p className="text-gray-500 text-sm mb-6">{message}</p>
            <button
              onClick={() => router.push(href('/patient-portal'))}
              className="w-full bg-primary hover:bg-primary-700 text-white font-bold
                         py-3 rounded-xl text-sm transition-colors"
            >
              {isRTL ? 'تسجيل الدخول الآن' : 'Log In Now'}
            </button>
          </div>
        </motion.div>
      </div>
    );
  }

  // ── Already activated state ───────────────────────────────────────────
  if (state === 'already_activated') {
    return (
      <div className="min-h-screen bg-dental-surface flex items-center justify-center px-4 py-16">
        <div className="w-full max-w-md">
          <div className="bg-white rounded-3xl p-8 shadow-card border border-gray-100 text-center">
            <div className="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-5">
              <TriangleAlert size={32} className="text-blue-600" />
            </div>
            <h2 className="text-2xl font-bold text-deep-blue mb-2">
              {isRTL ? 'حسابك مفعل بالفعل' : 'Already Activated'}
            </h2>
            <p className="text-gray-500 text-sm mb-6">{message}</p>
            <button
              onClick={() => router.push(href('/patient-portal'))}
              className="w-full bg-primary hover:bg-primary-700 text-white font-bold
                         py-3 rounded-xl text-sm transition-colors"
            >
              {isRTL ? 'تسجيل الدخول' : 'Log In'}
            </button>
          </div>
        </div>
      </div>
    );
  }

  // ── Error state ───────────────────────────────────────────────────────
  if (state === 'error') {
    return (
      <div className="min-h-screen bg-dental-surface flex items-center justify-center px-4 py-16">
        <div className="w-full max-w-md">
          <div className="bg-white rounded-3xl p-8 shadow-card border border-gray-100 text-center">
            <div className="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-5">
              <CircleX size={32} className="text-red-600" />
            </div>
            <h2 className="text-2xl font-bold text-deep-blue mb-2">
              {isRTL ? 'فشل التفعيل' : 'Activation Failed'}
            </h2>
            <p className="text-gray-500 text-sm mb-6">{message}</p>

            <button
              onClick={handleResend}
              disabled={resending}
              className="w-full bg-primary hover:bg-primary-700 text-white font-bold
                         py-3 rounded-xl text-sm transition-colors disabled:opacity-60
                         flex items-center justify-center gap-2 mb-3"
            >
              {resending && <LoaderCircle size={16} className="animate-spin" />}
              {isRTL ? 'إعادة إرسال رابط التفعيل' : 'Resend Activation Link'}
            </button>

            <Link
              href={href('/patient-portal')}
              className="w-full block border border-primary text-primary font-semibold
                         py-3 rounded-xl hover:bg-soft-blue transition-colors text-sm"
            >
              {isRTL ? 'العودة إلى تسجيل الدخول' : 'Back to Login'}
            </Link>
          </div>
        </div>
      </div>
    );
  }

  // Fallback — should not reach here
  return null;
}
