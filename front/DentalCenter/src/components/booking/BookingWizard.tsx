'use client';

import { useState, useEffect, useCallback } from 'react';
import Link from 'next/link';
import Image from 'next/image';
import { useLocale, useTranslations } from 'next-intl';
import { motion, AnimatePresence } from 'framer-motion';
import {
  CheckCircle, Calendar, Clock, User, MessageSquare,
  ChevronRight, ChevronLeft, Loader2, AlertCircle, Phone
} from 'lucide-react';
import { useQuery } from '@tanstack/react-query';
import toast from 'react-hot-toast';
import {
  getBookingServices, getBookingResources,
  getAvailability, checkSlot, submitBooking,
} from '@/lib/api';
import { cn, imageUrl, formatTime, formatDate, googleCalendarLink } from '@/lib/utils';
import type { Service, Doctor, TimeSlot, BookingConfirmation } from '@/types';

// ── Step labels ───────────────────────────────────────────────────────────
const STEPS_EN = ['Service', 'Doctor', 'Date & Time', 'Your Details', 'Confirm'];
const STEPS_AR = ['الخدمة', 'الطبيب', 'التاريخ والوقت', 'بياناتك', 'تأكيد'];

// ── Helpers ───────────────────────────────────────────────────────────────
const today = () => new Date().toISOString().split('T')[0];
const addDays = (d: string, n: number) => {
  const dt = new Date(d); dt.setDate(dt.getDate() + n);
  return dt.toISOString().split('T')[0];
};

interface BookingWizardProps {
  preServiceId?:  number;
  preDoctorId?:   number;
  rescheduleId?:  number;
}

export default function BookingWizard({ preServiceId, preDoctorId, rescheduleId }: BookingWizardProps = {}) {
  const t      = useTranslations('booking');
  const locale = useLocale();
  const isRTL  = locale === 'ar';
  const href   = (p: string) => isRTL ? `/ar${p}` : p;
  const isReschedule = !!rescheduleId;
  const initialStep  = rescheduleId ? 3 : preServiceId && preDoctorId ? 3 : preServiceId ? 2 : 1;

  // ── Wizard state ─────────────────────────────────────────────────────
  const [step,     setStep]     = useState(initialStep);
  const [service,  setService]  = useState<Service | null>(null);
  const [doctor,   setDoctor]   = useState<Doctor | null | 'any'>('any');
  const [date,     setDate]     = useState(addDays(today(), 1));
  const [slot,     setSlot]     = useState<TimeSlot | null>(null);
  const [form,     setForm]     = useState({ name: '', phone: '', email: '', notes: '' });
  const [submitting, setSubmitting] = useState(false);
  const [confirmation, setConfirmation] = useState<BookingConfirmation | null>(null);
  const [slotError,    setSlotError]    = useState('');

  const steps = isRTL ? STEPS_AR : STEPS_EN;
  const doctorId = doctor === 'any' ? undefined : doctor?.id;

  // ── API queries ───────────────────────────────────────────────────────
  const { data: services, isLoading: loadingServices } = useQuery({
    queryKey: ['booking-services'],
    queryFn:  () => getBookingServices().then(r => r.data?.data ?? []),
  });

  const { data: doctors, isLoading: loadingDoctors } = useQuery({
    queryKey: ['booking-doctors', service?.id],
    queryFn:  () => getBookingResources({
      type:       'doctor',
      service_id: service?.id,
    }).then(r => r.data?.data ?? []),
    enabled: !!service,
  });

  const { data: availability, isLoading: loadingSlots } = useQuery({
    queryKey: ['availability', doctorId, date, service?.id],
    queryFn:  () => getAvailability({
      resource_type: 'doctor',
      resource_id:   doctorId ?? (doctors?.[0]?.id ?? 0),
      date,
    }).then(r => r.data?.data),
    enabled: step === 3 && !!date && (doctor === 'any' ? !!(doctors?.length) : !!doctorId),
  });

  const availableSlots = availability?.slots?.filter((s: TimeSlot) => s.available) ?? [];

  // Reset slot when date or doctor changes
  useEffect(() => { setSlot(null); setSlotError(''); }, [date, doctor]);

  // ── Submit ─────────────────────────────────────────────────────────────
  const handleSubmit = async () => {
    if (!service || !slot) return;
    setSubmitting(true);
    setSlotError('');

    try {
      // 1. Double-check slot is still free
      await checkSlot({
        resource_type: 'doctor',
        resource_id:   doctorId ?? (doctors?.[0]?.id ?? 0),
        date,
        start_time:    slot.start_time,
        end_time:      slot.end_time,
      });

      // 2. Submit booking
      const res = await submitBooking({
        client_name:        form.name,
        client_phone:       form.phone,
        client_email:       form.email || undefined,
        resource_type:      'doctor',
        resource_id:        doctorId ?? (doctors?.[0]?.id ?? 0),
        related_service_id: service.id,
        date,
        start_time:         slot.start_time,
        end_time:           slot.end_time,
        notes:              form.notes || undefined,
      });

      setConfirmation(res.data?.data);
    } catch (err: any) {
      const msg = err?.response?.data?.message || t('errors.slotTaken');
      if (msg.toLowerCase().includes('slot') || msg.toLowerCase().includes('taken')) {
        setSlotError(t('errors.slotTaken'));
        setStep(3); // send back to slot picker
      } else {
        toast.error(msg);
      }
    } finally {
      setSubmitting(false);
    }
  };

  // ── Success screen ─────────────────────────────────────────────────────
  if (confirmation) {
    const calLink = googleCalendarLink({
      date:       confirmation.date,
      start_time: confirmation.start_time,
      end_time:   confirmation.end_time,
      doctor:     { name: confirmation.doctor_name || '' },
      service:    { title: confirmation.service_name || service?.title || '' },
    });

    return (
      <div className="min-h-screen bg-dental-surface flex items-center justify-center px-4 py-16">
        <motion.div
          initial={{ opacity: 0, scale: 0.9 }}
          animate={{ opacity: 1, scale: 1 }}
          className="bg-white rounded-3xl p-12 max-w-md w-full text-center shadow-card border border-gray-100"
        >
          <div className="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <CheckCircle size={40} className="text-green-500" />
          </div>
          <h2
            className="text-2xl font-bold text-deep-blue mb-3"
            style={{ fontFamily: 'Cormorant Garamond, serif' }}
          >
            {t('success.title')}
          </h2>
          <p className="text-gray-500 text-sm mb-5 leading-relaxed">
            {t('success.message')}
          </p>

          {/* Summary */}
          <div className="bg-soft-blue rounded-2xl p-5 mb-5 text-sm space-y-2.5 text-left">
            <div className="flex justify-between">
              <span className="text-gray-500">{t('success.reference')}</span>
              <span
                className="font-bold text-primary font-mono"
              >
                APT-{String(confirmation.id).padStart(6, '0')}
              </span>
            </div>
            {service && (
              <div className="flex justify-between">
                <span className="text-gray-500">{isRTL ? 'الخدمة' : 'Service'}</span>
                <span className="font-semibold">{service.title}</span>
              </div>
            )}
            {doctor && doctor !== 'any' && (
              <div className="flex justify-between">
                <span className="text-gray-500">{isRTL ? 'الطبيب' : 'Doctor'}</span>
                <span className="font-semibold">{doctor.name}</span>
              </div>
            )}
            <div className="flex justify-between">
              <span className="text-gray-500">{isRTL ? 'التاريخ' : 'Date'}</span>
              <span className="font-semibold">{formatDate(date, 'dd MMM yyyy', locale)}</span>
            </div>
            <div className="flex justify-between">
              <span className="text-gray-500">{isRTL ? 'الوقت' : 'Time'}</span>
              <span className="font-semibold">{formatTime(slot?.start_time || confirmation.start_time)}</span>
            </div>
          </div>

          {/* WhatsApp notice */}
          <div className="bg-green-50 border border-green-200 rounded-xl p-3 mb-6 text-left">
            <p className="text-green-700 text-xs font-medium flex items-center gap-2">
              <Phone size={14} />
              {isRTL
                ? `سيتم إرسال تأكيد واتساب إلى ${form.phone}`
                : `A WhatsApp confirmation will be sent to ${form.phone}`}
            </p>
          </div>

          <div className="flex gap-3">
            <Link
              href={href('/')}
              className="flex-1 text-center border border-gray-200 text-gray-600 font-semibold
                         py-3 rounded-xl hover:bg-gray-50 transition-colors text-sm"
            >
              {isRTL ? 'الرئيسية' : 'Home'}
            </Link>
            <a
              href={calLink}
              target="_blank" rel="noreferrer"
              className="flex-1 text-center bg-primary text-white font-semibold
                         py-3 rounded-xl hover:bg-primary-700 transition-colors text-sm"
            >
              {t('success.addCalendar')}
            </a>
          </div>
        </motion.div>
      </div>
    );
  }

  // ── Wizard ─────────────────────────────────────────────────────────────
  return (
    <div className="min-h-screen bg-dental-surface py-10 px-4">
      <div className="max-w-2xl mx-auto">

        {/* Page header */}
        <div className="text-center mb-10">
          <h1
            className="text-3xl md:text-4xl font-bold text-deep-blue mb-2"
            style={{ fontFamily: 'Cormorant Garamond, serif' }}
          >
            {t('title')}
          </h1>
          <p className="text-gray-500">{t('subtitle')}</p>
        </div>

        {/* Stepper */}
        <div className="relative flex items-center justify-between mb-8">
          {/* Background line */}
          <div className="absolute top-4 left-0 right-0 h-0.5 bg-gray-200 z-0" />
          {/* Progress line */}
          <div
            className="absolute top-4 left-0 h-0.5 bg-primary z-0 transition-all duration-500"
            style={{ width: `${((step - 1) / (steps.length - 1)) * 100}%` }}
          />
          {steps.map((label, i) => (
            <div key={label} className="flex flex-col items-center relative z-10">
              <div
                className={cn(
                  'w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold transition-all',
                  i + 1 < step  ? 'bg-primary text-white'
                  : i + 1 === step ? 'bg-primary text-white ring-4 ring-soft-blue'
                  : 'bg-white border-2 border-gray-200 text-gray-400'
                )}
              >
                {i + 1 < step ? <CheckCircle size={15} /> : i + 1}
              </div>
              <span className={cn(
                'text-[10px] mt-1.5 hidden md:block font-medium',
                i + 1 === step ? 'text-primary' : 'text-gray-400'
              )}>
                {label}
              </span>
            </div>
          ))}
        </div>

        {/* Step card */}
        <div className="bg-white rounded-3xl shadow-card border border-gray-100 p-8">
          <AnimatePresence mode="wait">
            <motion.div
              key={step}
              initial={{ opacity: 0, x: isRTL ? -20 : 20 }}
              animate={{ opacity: 1, x: 0 }}
              exit={{   opacity: 0, x: isRTL ? 20 : -20 }}
              transition={{ duration: 0.25 }}
            >

              {/* ── STEP 1: Service ─────────────────────────────────── */}
              {step === 1 && (
                <div>
                  <StepHeading num={1} label={steps[0]} />
                  {loadingServices ? (
                    <div className="flex justify-center py-12">
                      <Loader2 className="animate-spin text-primary" size={32} />
                    </div>
                  ) : (
                    <div className="grid md:grid-cols-2 gap-3">
                      {(services ?? []).map((svc: Service) => (
                        <button
                          key={svc.id}
                          onClick={() => setService(svc)}
                          className={cn(
                            'flex items-center gap-3 p-4 rounded-xl border-2 text-left transition-all',
                            service?.id === svc.id
                              ? 'border-primary bg-soft-blue'
                              : 'border-gray-200 hover:border-primary/40'
                          )}
                        >
                          <span className="text-2xl shrink-0">🦷</span>
                          <div className="flex-1 min-w-0">
                            <div className="font-semibold text-dark-text text-sm">{svc.title}</div>
                            <div className="flex gap-3 mt-0.5 text-xs text-gray-400">
                              {svc.duration_minutes && <span>⏱ {svc.duration_minutes} {t('common.minutes', { defaultValue: 'min' })}</span>}
                              {svc.price && <span>₪ {svc.price}</span>}
                            </div>
                          </div>
                          {service?.id === svc.id && <CheckCircle size={16} className="text-primary shrink-0" />}
                        </button>
                      ))}
                    </div>
                  )}
                  <NavRow
                    onNext={() => setStep(2)}
                    nextDisabled={!service}
                    isRTL={isRTL}
                    t={t}
                    hidePrev
                  />
                </div>
              )}

              {/* ── STEP 2: Doctor ──────────────────────────────────── */}
              {step === 2 && (
                <div>
                  <StepHeading num={2} label={steps[1]} />
                  {/* Any doctor option */}
                  <DoctorOption
                    selected={doctor === 'any'}
                    onClick={() => setDoctor('any')}
                    name={isRTL ? 'أي طبيب متاح' : 'Any Available Doctor'}
                    sub={isRTL ? 'أول متخصص متاح' : 'First available specialist'}
                    avatar={<User size={18} className="text-gray-400" />}
                  />
                  {loadingDoctors ? (
                    <div className="flex justify-center py-8">
                      <Loader2 className="animate-spin text-primary" size={28} />
                    </div>
                  ) : (
                    (doctors ?? []).map((doc: Doctor) => (
                      <DoctorOption
                        key={doc.id}
                        selected={doctor !== 'any' && (doctor as Doctor)?.id === doc.id}
                        onClick={() => setDoctor(doc)}
                        name={doc.name}
                        sub={doc.specialty + (doc.experience_years ? ` · ${doc.experience_years}+ yrs` : '')}
                        image={doc.image ? imageUrl(doc.image) : undefined}
                        avatar={
                          <span className="text-lg font-bold text-primary">
                            {doc.name.charAt(0)}
                          </span>
                        }
                      />
                    ))
                  )}
                  <NavRow
                    onPrev={() => setStep(1)}
                    onNext={() => setStep(3)}
                    isRTL={isRTL}
                    t={t}
                  />
                </div>
              )}

              {/* ── STEP 3: Date & Time ─────────────────────────────── */}
              {step === 3 && (
                <div>
                  <StepHeading num={3} label={steps[2]} />

                  {slotError && (
                    <div className="flex items-center gap-2 bg-red-50 border border-red-200 text-red-700
                                    rounded-xl px-4 py-3 mb-5 text-sm">
                      <AlertCircle size={16} />
                      {slotError}
                    </div>
                  )}

                  {/* Date picker */}
                  <div className="mb-6">
                    <label className="text-sm font-semibold text-dark-text mb-2 flex items-center gap-2">
                      <Calendar size={14} />
                      {isRTL ? 'اختر التاريخ' : 'Select Date'}
                    </label>
                    <input
                      type="date"
                      value={date}
                      min={addDays(today(), 1)}
                      max={addDays(today(), 60)}
                      onChange={(e) => setDate(e.target.value)}
                      className="w-full border-2 border-gray-200 rounded-xl px-4 py-3 outline-none
                                 focus:border-primary text-dark-text transition-colors"
                    />
                  </div>

                  {/* Time slots */}
                  <div>
                    <label className="text-sm font-semibold text-dark-text mb-3 flex items-center gap-2">
                      <Clock size={14} />
                      {isRTL ? 'المواعيد المتاحة' : 'Available Time Slots'}
                    </label>
                    {loadingSlots ? (
                      <div className="flex justify-center py-8">
                        <Loader2 className="animate-spin text-primary" size={28} />
                      </div>
                    ) : availableSlots.length === 0 ? (
                      <div className="text-center py-8 text-gray-400">
                        <Calendar size={32} className="mx-auto mb-2 opacity-40" />
                        <p className="text-sm">{t('noSlots')}</p>
                      </div>
                    ) : (
                      <div className="grid grid-cols-3 sm:grid-cols-4 gap-2">
                        {availableSlots.map((s: TimeSlot) => (
                          <button
                            key={s.start_time}
                            onClick={() => setSlot(s)}
                            className={cn(
                              'py-2.5 text-sm rounded-xl border-2 transition-all font-medium',
                              slot?.start_time === s.start_time
                                ? 'border-primary bg-primary text-white'
                                : 'border-gray-200 hover:border-primary/50 hover:bg-soft-blue text-dark-text'
                            )}
                          >
                            {formatTime(s.start_time)}
                          </button>
                        ))}
                      </div>
                    )}
                  </div>

                  <NavRow
                    onPrev={() => setStep(2)}
                    onNext={() => setStep(4)}
                    nextDisabled={!slot}
                    isRTL={isRTL}
                    t={t}
                  />
                </div>
              )}

              {/* ── STEP 4: Patient Details ─────────────────────────── */}
              {step === 4 && (
                <div>
                  <StepHeading num={4} label={steps[3]} />
                  <div className="space-y-4">
                    <Field
                      label={t('yourName')}
                      required
                      value={form.name}
                      onChange={(v) => setForm({ ...form, name: v })}
                      placeholder={isRTL ? 'الاسم الكامل' : 'Your full name'}
                    />
                    <Field
                      label={t('yourPhone')}
                      required
                      value={form.phone}
                      onChange={(v) => setForm({ ...form, phone: v })}
                      placeholder="+970 5X XXX XXXX"
                      type="tel"
                    />
                    <Field
                      label={t('yourEmail')}
                      value={form.email}
                      onChange={(v) => setForm({ ...form, email: v })}
                      placeholder="your@email.com"
                      type="email"
                    />
                    <div>
                      <label className="text-sm font-semibold text-dark-text mb-1.5 flex items-center gap-2">
                        <MessageSquare size={13} />
                        {t('notes')}
                      </label>
                      <textarea
                        value={form.notes}
                        onChange={(e) => setForm({ ...form, notes: e.target.value })}
                        rows={3}
                        placeholder={t('notesPlaceholder')}
                        className="w-full border-2 border-gray-200 rounded-xl px-4 py-3 outline-none
                                   focus:border-primary text-sm resize-none transition-colors"
                      />
                    </div>
                  </div>
                  <NavRow
                    onPrev={() => setStep(3)}
                    onNext={() => setStep(5)}
                    nextDisabled={!form.name || !form.phone}
                    nextLabel={isRTL ? 'المراجعة' : 'Review →'}
                    isRTL={isRTL}
                    t={t}
                  />
                </div>
              )}

              {/* ── STEP 5: Confirm ─────────────────────────────────── */}
              {step === 5 && (
                <div>
                  <StepHeading num={5} label={steps[4]} />
                  <div className="bg-dental-surface rounded-2xl p-6 space-y-3 mb-6">
                    <h3 className="font-bold text-dark-text mb-1">
                      {isRTL ? 'ملخص الحجز' : 'Appointment Summary'}
                    </h3>
                    {[
                      { label: isRTL ? 'الخدمة'  : 'Service', value: service?.title },
                      { label: isRTL ? 'الطبيب'  : 'Doctor',  value: doctor === 'any' ? (isRTL ? 'أي طبيب متاح' : 'Any Available Doctor') : (doctor as Doctor)?.name },
                      { label: isRTL ? 'التاريخ' : 'Date',    value: formatDate(date, 'dd MMM yyyy', locale) },
                      { label: isRTL ? 'الوقت'   : 'Time',    value: slot ? formatTime(slot.start_time) : '—' },
                      { label: isRTL ? 'المريض'  : 'Patient', value: form.name },
                      { label: isRTL ? 'الهاتف'  : 'Phone',   value: form.phone },
                    ].map((row) => row.value && (
                      <div key={row.label} className={cn(
                        'flex items-center justify-between border-b border-gray-100 pb-3 last:border-0 last:pb-0',
                        isRTL && 'flex-row-reverse'
                      )}>
                        <span className="text-gray-400 text-sm">{row.label}</span>
                        <span className="text-dark-text text-sm font-semibold">{row.value}</span>
                      </div>
                    ))}
                  </div>

                  {/* WhatsApp note */}
                  <div className="bg-green-50 border border-green-200 rounded-xl p-4 mb-6">
                    <p className="text-green-700 text-sm font-medium">
                      📱 {isRTL
                        ? `سيتم إرسال تأكيد واتساب إلى ${form.phone} خلال 30 دقيقة`
                        : `WhatsApp confirmation will be sent to ${form.phone} within 30 minutes`}
                    </p>
                  </div>

                  <div className={cn('flex gap-3 justify-end', isRTL && 'flex-row-reverse')}>
                    <button
                      onClick={() => setStep(4)}
                      className="px-6 py-2.5 rounded-xl border border-gray-200 text-gray-600
                                 font-semibold text-sm hover:bg-gray-50 transition-colors"
                    >
                      {isRTL ? '← تعديل' : '← Edit'}
                    </button>
                    <button
                      onClick={handleSubmit}
                      disabled={submitting}
                      className="flex items-center gap-2 px-10 py-2.5 bg-primary hover:bg-primary-700
                                 text-white font-bold rounded-xl transition-colors disabled:opacity-60"
                    >
                      {submitting
                        ? <><Loader2 size={16} className="animate-spin" /> {isRTL ? 'جارٍ الإرسال...' : 'Submitting...'}</>
                        : <><CheckCircle size={16} /> {t('confirmBooking')}</>
                      }
                    </button>
                  </div>
                </div>
              )}

            </motion.div>
          </AnimatePresence>
        </div>

      </div>
    </div>
  );
}

// ── Sub-components ────────────────────────────────────────────────────────

function StepHeading({ num, label }: { num: number; label: string }) {
  return (
    <h2 className="text-xl font-bold text-deep-blue mb-6 flex items-center gap-3">
      <span className="w-8 h-8 bg-soft-blue text-primary rounded-full flex items-center justify-center text-sm font-bold shrink-0">
        {num}
      </span>
      {label}
    </h2>
  );
}

function DoctorOption({ selected, onClick, name, sub, image, avatar }: {
  selected: boolean; onClick: () => void;
  name: string; sub: string;
  image?: string; avatar: React.ReactNode;
}) {
  return (
    <button
      onClick={onClick}
      className={cn(
        'w-full flex items-center gap-3 p-4 rounded-xl border-2 mb-3 text-left transition-all',
        selected ? 'border-primary bg-soft-blue' : 'border-gray-200 hover:border-primary/40'
      )}
    >
      <div className="w-11 h-11 rounded-full bg-soft-blue flex items-center justify-center shrink-0 overflow-hidden border border-gray-100">
        {image
          ? <Image src={image} alt={name} width={44} height={44} className="object-cover" />
          : avatar
        }
      </div>
      <div className="flex-1 min-w-0">
        <div className="font-semibold text-dark-text text-sm">{name}</div>
        <div className="text-xs text-gray-400 mt-0.5">{sub}</div>
      </div>
      {selected && <CheckCircle size={16} className="text-primary shrink-0" />}
    </button>
  );
}

function Field({ label, value, onChange, placeholder, required, type = 'text' }: {
  label: string; value: string; onChange: (v: string) => void;
  placeholder?: string; required?: boolean; type?: string;
}) {
  return (
    <div>
      <label className="text-sm font-semibold text-dark-text mb-1.5 block">
        {label} {required && <span className="text-red-500">*</span>}
      </label>
      <input
        type={type}
        value={value}
        onChange={(e) => onChange(e.target.value)}
        placeholder={placeholder}
        className="w-full border-2 border-gray-200 rounded-xl px-4 py-3 outline-none
                   focus:border-primary text-sm transition-colors"
      />
    </div>
  );
}

function NavRow({ onPrev, onNext, nextDisabled, nextLabel, hidePrev, isRTL, t }: {
  onPrev?: () => void; onNext?: () => void;
  nextDisabled?: boolean; nextLabel?: string;
  hidePrev?: boolean; isRTL: boolean; t: any;
}) {
  return (
    <div className={cn('flex gap-3 justify-end mt-8', isRTL && 'flex-row-reverse')}>
      {!hidePrev && onPrev && (
        <button
          onClick={onPrev}
          className="flex items-center gap-1 px-6 py-2.5 rounded-xl border border-gray-200
                     text-gray-600 font-semibold text-sm hover:bg-gray-50 transition-colors"
        >
          {isRTL ? <ChevronRight size={16} /> : <ChevronLeft size={16} />}
          {t('common.back')}
        </button>
      )}
      {onNext && (
        <button
          onClick={onNext}
          disabled={nextDisabled}
          className={cn(
            'flex items-center gap-1 px-8 py-2.5 rounded-xl font-bold text-sm transition-all',
            nextDisabled
              ? 'bg-gray-100 text-gray-400 cursor-not-allowed'
              : 'bg-primary hover:bg-primary-700 text-white'
          )}
        >
          {nextLabel || t('common.next')}
          {isRTL ? <ChevronLeft size={16} /> : <ChevronRight size={16} />}
        </button>
      )}
    </div>
  );
}
