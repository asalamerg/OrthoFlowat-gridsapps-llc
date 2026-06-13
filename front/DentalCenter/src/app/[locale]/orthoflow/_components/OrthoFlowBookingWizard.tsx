"use client";

import { Fragment, useCallback, useEffect, useMemo, useRef, useState } from "react";
import Link from "next/link";
import { useLocale, useTranslations } from "next-intl";
import { useQuery, useQueryClient } from "@tanstack/react-query";
import { format, parseISO } from "date-fns";
import { ar as arLocale, enUS as enLocale } from "date-fns/locale";
import { motion, AnimatePresence } from "framer-motion";
import toast from "react-hot-toast";
import {
  Building2,
  CalendarDays,
  Check,
  ChevronLeft,
  ChevronRight,
  Loader2,
  Sparkles,
  Stethoscope,
  User,
  Phone,
  Mail,
} from "lucide-react";
import {
  getBranches,
  getBookingConfig,
  getBookingServices,
  getBookingResources,
  getAvailability,
  submitBooking,
  recordBookingAttempt,
  claimPatientAppointment,
} from "@/lib/api";
import {
  addCalendarDays,
  fetchAvailableDates,
  isBookingAuthRequired,
  normalizeAvailableSlots,
  todayYmd,
  verifySlotAvailable,
} from "@/lib/booking-utils";
import { useAuth } from "@/lib/auth-context";
import type { Service, Doctor, TimeSlot, BookingAttemptPayload } from "@/types";
import { cn } from "@/lib/utils";

type BranchRow = { id: number; name: string; address?: string };

function parseBranchesPayload(body: unknown): BranchRow[] {
  const b = body as Record<string, unknown> | null | undefined;
  if (!b?.data) return [];
  const inner = b.data as Record<string, unknown>;
  const rows = (inner.branches ?? inner.data) as unknown;
  if (!Array.isArray(rows)) return [];
  return rows.map((raw: Record<string, unknown>) => ({
    id: Number(raw.id),
    name: String(raw.title ?? raw.name ?? "Clinic"),
    address: [raw.address, raw.city, raw.phone].filter(Boolean).join(" · ") || undefined,
  }));
}

export default function OrthoFlowBookingWizard() {
  const t = useTranslations("orthoflow.booking");
  const tc = useTranslations("common");
  const locale = useLocale();
  const isRTL = locale === "ar";
  const dateLocale = isRTL ? arLocale : enLocale;
  const href = (p: string) => (isRTL ? `/ar${p}` : p);
  const { patient, isLoggedIn } = useAuth();
  const queryClient = useQueryClient();

  const [step, setStep] = useState(0);
  const [branchId, setBranchId] = useState<number | null>(null);
  const [service, setService] = useState<Service | null>(null);
  const [doctor, setDoctor] = useState<Doctor | null>(null);
  const [date, setDate] = useState<string>(() => addCalendarDays(todayYmd(), 1));
  const [slot, setSlot] = useState<TimeSlot | null>(null);
  const [form, setForm] = useState({ name: "", phone: "", email: "", notes: "" });
  const attemptedRef = useRef<string | null>(null);
  const [submitting, setSubmitting] = useState(false);
  const [confirmation, setConfirmation] = useState<{
    reference: string;
    date: string;
    start_time: string;
    end_time: string;
    doctor_name?: string;
    service_name?: string;
  } | null>(null);

  const steps = ["branch", "treatment", "doctor", "schedule", "confirm"] as const;

  const { data: branches = [], isLoading: loadingBranches } = useQuery({
    queryKey: ["orthoflow-branches"],
    queryFn: async () => {
      const res = await getBranches();
      return parseBranchesPayload(res.data);
    },
  });

  const { data: bookingCfg } = useQuery({
    queryKey: ["orthoflow-booking-config"],
    queryFn: () => getBookingConfig().then((r) => r.data?.data as Record<string, unknown> | undefined),
  });

  const minDays = Number(bookingCfg?.min_advanced_booking_days ?? 1);
  const maxDays = Number(bookingCfg?.max_advanced_booking_days ?? 30);

  const { data: services = [], isLoading: loadingServices } = useQuery({
    queryKey: ["orthoflow-booking-services"],
    queryFn: async () => {
      const all = await getBookingServices().then((r) =>
        Array.isArray(r.data?.data) ? (r.data.data as Service[]) : [],
      );
      const withDoctors = await Promise.all(
        all.map(async (s) => {
          try {
            const r = await getBookingResources({ type: "doctor", service_id: s.id });
            const docs = Array.isArray(r.data?.data) ? r.data.data : [];
            return docs.length > 0 ? s : null;
          } catch {
            return null;
          }
        }),
      );
      return withDoctors.filter((s): s is Service => s !== null);
    },
  });

  const { data: doctors = [], isLoading: loadingDoctors } = useQuery({
    queryKey: ["orthoflow-booking-doctors", service?.id],
    queryFn: () =>
      getBookingResources({ type: "doctor", service_id: service?.id }).then((r) =>
        Array.isArray(r.data?.data) ? (r.data.data as Doctor[]) : [],
      ),
    enabled: !!service,
  });

  const doctorId = doctor?.id;

  const {
    data: availability,
    isLoading: loadingSlots,
    isError: availabilityQueryError,
  } = useQuery({
    queryKey: ["orthoflow-availability", doctorId, date],
    queryFn: () =>
      getAvailability({
        resource_type: "doctor",
        resource_id: doctorId!,
        date,
      }).then((r) => r.data?.data as { slots?: TimeSlot[] } | undefined),
    enabled: step === 3 && !!doctorId && !!date,
  });

  const { data: availableDates = [], isLoading: loadingDates } = useQuery({
    queryKey: ["orthoflow-available-dates", doctorId, minDays, maxDays],
    queryFn: () =>
      fetchAvailableDates({
        resource_type: "doctor",
        resource_id: doctorId!,
        minDays,
        maxDays,
      }),
    enabled: !!doctorId,
  });

  const availableSlots = useMemo(
    () => normalizeAvailableSlots(availability?.slots),
    [availability],
  );

  useEffect(() => {
    setSlot(null);
  }, [date, doctorId]);

  useEffect(() => {
    if (availableDates.length > 0 && !availableDates.includes(date)) {
      setDate(availableDates[0]);
    }
  }, [availableDates, date]);

  const fireAttempt = useCallback(
    async (reason: BookingAttemptPayload["failure_reason"], extra?: Partial<BookingAttemptPayload>) => {
      if (!doctor && !service) return;
      try {
        await recordBookingAttempt({
          resource_type: "doctor",
          resource_id: doctor?.id,
          service_id: service?.id,
          branch_id: branchId ?? undefined,
          requested_date: date,
          requested_start_time: slot?.start_time,
          requested_end_time: slot?.end_time,
          patient_name: form.name || undefined,
          patient_phone: form.phone || undefined,
          patient_email: form.email || undefined,
          failure_reason: reason,
          source: isLoggedIn ? "patient_portal" : "orthoflow",
          ...extra,
        });
      } catch {
        /* silently fail — analytics never blocks the user */
      }
    },
    [doctor, service, branchId, date, slot, form.name, form.phone, form.email, isLoggedIn],
  );

  useEffect(() => {
    if (step === 3 && doctorId && date && !loadingSlots && availableSlots.length === 0 && !availabilityQueryError) {
      const key = `${doctorId}|${date}`;
      if (attemptedRef.current !== key) {
        attemptedRef.current = key;
        fireAttempt("no_slots");
      }
    }
  }, [step, doctorId, date, loadingSlots, availableSlots.length, availabilityQueryError, fireAttempt]);

  useEffect(() => {
    if (isLoggedIn && patient) {
      setForm((f) => ({
        ...f,
        name: f.name || patient.name || "",
        phone: f.phone || patient.phone || "",
        email: f.email || patient.email || "",
      }));
    }
  }, [isLoggedIn, patient]);

  useEffect(() => {
    const min = Number(bookingCfg?.min_advanced_booking_days ?? 1);
    const floor = addCalendarDays(todayYmd(), min);
    setDate((d) => (d < floor ? floor : d));
  }, [bookingCfg?.min_advanced_booking_days]);

  const dateOptions = useMemo(() => availableDates, [availableDates]);

  const formatDateLabel = (ymd: string) => {
    try {
      return format(parseISO(ymd), "EEE, d MMM", { locale: dateLocale });
    } catch {
      return ymd;
    }
  };

  const canNext =
    (step === 0 && branchId) ||
    (step === 1 && service) ||
    (step === 2 && doctor) ||
    (step === 3 && slot && dateOptions.length > 0) ||
    (step === 4 && form.name.trim() && form.phone.trim());

  const goNext = () => {
    if (step < 4 && canNext) setStep((s) => s + 1);
  };
  const goBack = () => setStep((s) => Math.max(0, s - 1));

  const titles = [
    t("branchTitle"),
    t("treatmentTitle"),
    t("doctorTitle"),
    t("scheduleTitle"),
    t("confirmTitle"),
  ];

  const handleConfirmBooking = async () => {
    if (!service || !doctor || !slot) return;
    setSubmitting(true);
    try {
      const slotOk = await verifySlotAvailable({
        resource_type: "doctor",
        resource_id: doctor.id,
        date,
        start_time: slot.start_time,
        end_time: slot.end_time,
      });
      if (!slotOk) {
        toast.error(t("slotTaken"));
        fireAttempt("slot_taken", {
          requested_start_time: slot.start_time,
          requested_end_time: slot.end_time,
        });
        setSubmitting(false);
        return;
      }
      const res = await submitBooking({
        client_name: isLoggedIn && patient?.name ? patient.name.trim() : form.name.trim(),
        client_phone: isLoggedIn && patient?.phone ? patient.phone.trim() : form.phone.trim(),
        client_email: (isLoggedIn && patient?.email ? patient.email : form.email.trim()) || undefined,
        patient_id: isLoggedIn ? patient?.id : undefined,
        resource_type: "doctor",
        resource_id: doctor.id,
        related_service_id: service.id,
        date,
        start_time: slot.start_time,
        end_time: slot.end_time,
        notes: form.notes.trim() || undefined,
        branch_id: branchId ?? undefined,
      });
      const body = res.data as { data?: Record<string, unknown> };
      const payload = body.data;
      if (payload?.reference) {
        if (isLoggedIn && payload.id) {
          try {
            await claimPatientAppointment(Number(payload.id));
          } catch {
            /* optional on older APIs */
          }
          queryClient.invalidateQueries({ queryKey: ["patient-dashboard"] });
          queryClient.invalidateQueries({ queryKey: ["patient-appointments"] });
        }
        setConfirmation({
          reference: String(payload.reference),
          date: String(payload.date),
          start_time: String(payload.start_time),
          end_time: String(payload.end_time),
          doctor_name: payload.doctor_name ? String(payload.doctor_name) : undefined,
          service_name: payload.service_name ? String(payload.service_name) : undefined,
        });
        toast.success(t("bookedSuccess"));
      }
    } catch (e: unknown) {
      if (isBookingAuthRequired(e)) {
        toast.error(t("loginRequired"));
        setSubmitting(false);
        return;
      }
      const msg =
        (e as { response?: { data?: { message?: string } } })?.response?.data?.message ||
        tc("error");
      toast.error(String(msg));
      fireAttempt("error", {
        notes: String(msg),
        requested_start_time: slot.start_time,
        requested_end_time: slot.end_time,
      });
    } finally {
      setSubmitting(false);
    }
  };

  if (confirmation) {
    return (
      <div className="mx-auto max-w-3xl px-4 pb-24 md:px-6">
        <motion.div
          initial={{ opacity: 0, y: 12 }}
          animate={{ opacity: 1, y: 0 }}
          className="rounded-3xl border border-white/80 bg-white/70 p-8 text-center shadow-ortho-card backdrop-blur-2xl"
        >
          <div className="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-ortho-aqua/15 text-ortho-aqua">
            <Check className="h-7 w-7" />
          </div>
          <h2 className="text-2xl font-bold text-ortho-slate">{t("bookedSuccessTitle")}</h2>
          <p className="mt-2 text-sm text-ortho-slate/60">{t("bookedSuccessBody")}</p>
          <div className="mx-auto mt-6 max-w-sm rounded-2xl border border-ortho-slate/10 bg-ortho-slate/[0.04] p-4 text-start text-sm text-ortho-slate">
            <p>
              <span className="font-semibold text-ortho-slate/50">{t("reference")} </span>
              {confirmation.reference}
            </p>
            <p className="mt-2">
              <span className="font-semibold text-ortho-slate/50">{t("whenLabel")} </span>
              {confirmation.date} · {confirmation.start_time}–{confirmation.end_time}
            </p>
            {confirmation.doctor_name && (
              <p className="mt-2">
                <span className="font-semibold text-ortho-slate/50">{t("doctorLabel")} </span>
                {confirmation.doctor_name}
              </p>
            )}
            {confirmation.service_name && (
              <p className="mt-2">
                <span className="font-semibold text-ortho-slate/50">{t("serviceLabel")} </span>
                {confirmation.service_name}
              </p>
            )}
          </div>
          <Link
            href={href("/orthoflow")}
            className="mt-8 inline-flex rounded-xl bg-gradient-to-r from-ortho-purple to-[#4330CC] px-8 py-3 text-sm font-bold text-white shadow-ortho-glow"
          >
            {t("backToPortal")}
          </Link>
        </motion.div>
      </div>
    );
  }

  return (
    <div className="mx-auto max-w-3xl px-4 pb-24 md:px-6">
      <div className={cn("mb-8 text-center", isRTL && "text-right md:text-center")}>
        <h1 className="text-3xl font-bold tracking-tight text-ortho-slate md:text-4xl">{t("title")}</h1>
        <p className="mt-2 text-sm text-ortho-slate/60 md:text-base">{t("subtitle")}</p>
      </div>

      <div className="mb-10 flex w-full max-w-2xl mx-auto items-center">
        {steps.map((k, i) => (
          <Fragment key={k}>
            <button
              type="button"
              onClick={() => i < step && setStep(i)}
              className={cn(
                "flex shrink-0 flex-col items-center gap-1 rounded-xl px-1 py-2 text-[10px] font-bold uppercase tracking-wide transition md:text-xs",
                i === step && "text-ortho-purple",
                i < step && "text-ortho-aqua",
                i > step && "text-ortho-slate/30",
              )}
            >
              <span
                className={cn(
                  "flex h-8 w-8 items-center justify-center rounded-full border-2 text-xs md:h-9 md:w-9",
                  i === step && "border-ortho-purple bg-white shadow-ortho-glow",
                  i < step && "border-ortho-aqua bg-ortho-aqua/10 text-ortho-aqua",
                  i > step && "border-ortho-slate/15 bg-white/40",
                )}
              >
                {i < step ? <Check className="h-4 w-4" /> : i + 1}
              </span>
              <span className="hidden max-w-[4.5rem] text-center leading-tight sm:block">{t(`steps.${k}`)}</span>
            </button>
            {i < steps.length - 1 && (
              <div
                className={cn(
                  "mx-1 h-0.5 min-w-[1rem] flex-1 rounded-full md:mx-2",
                  i < step ? "bg-ortho-aqua/50" : "bg-ortho-slate/10",
                )}
              />
            )}
          </Fragment>
        ))}
      </div>

      <div className="rounded-3xl border border-white/80 bg-white/55 p-5 shadow-ortho-card backdrop-blur-2xl md:p-8">
        <h2 className={cn("mb-6 text-lg font-bold text-ortho-slate", isRTL && "text-right")}>{titles[step]}</h2>

        <AnimatePresence mode="wait">
          <motion.div
            key={step}
            initial={{ opacity: 0, x: isRTL ? -16 : 16 }}
            animate={{ opacity: 1, x: 0 }}
            exit={{ opacity: 0, x: isRTL ? 16 : -16 }}
            transition={{ duration: 0.25 }}
          >
            {step === 0 && (
              <div className="space-y-4">
                {loadingBranches ? (
                  <div className="flex justify-center py-12">
                    <Loader2 className="h-8 w-8 animate-spin text-ortho-purple" />
                  </div>
                ) : branches.length === 0 ? (
                  <p className="text-center text-sm text-ortho-slate/55">{t("noBranches")}</p>
                ) : (
                  <div className="grid gap-4 sm:grid-cols-2">
                    {branches.map((c) => (
                      <button
                        key={c.id}
                        type="button"
                        onClick={() => setBranchId(c.id)}
                        className={cn(
                          "rounded-2xl border p-5 text-left transition hover:shadow-md",
                          isRTL && "text-right",
                          branchId === c.id
                            ? "border-ortho-purple/40 bg-gradient-to-br from-ortho-lavender/80 to-white ring-2 ring-ortho-purple/25"
                            : "border-white/80 bg-white/60",
                        )}
                      >
                        <Building2 className="mb-3 h-6 w-6 text-ortho-purple" />
                        <p className="font-bold text-ortho-slate">{c.name}</p>
                        {c.address && <p className="mt-1 text-xs text-ortho-slate/55">{c.address}</p>}
                      </button>
                    ))}
                  </div>
                )}
              </div>
            )}

            {step === 1 && (
              <div className="space-y-3">
                {loadingServices ? (
                  <div className="flex justify-center py-12">
                    <Loader2 className="h-8 w-8 animate-spin text-ortho-purple" />
                  </div>
                ) : services.length === 0 ? (
                  <p className="text-center text-sm text-ortho-slate/55">{t("noDoctors")}</p>
                ) : (
                  services.map((s) => (
                    <button
                      key={s.id}
                      type="button"
                      onClick={() => setService(s)}
                      className={cn(
                        "flex w-full items-center gap-3 rounded-2xl border p-4 text-left transition hover:shadow-md",
                        isRTL && "flex-row-reverse text-right",
                        service?.id === s.id
                          ? "border-ortho-purple/40 bg-white ring-2 ring-ortho-purple/15"
                          : "border-white/80 bg-white/60",
                      )}
                    >
                      <Sparkles className="h-5 w-5 shrink-0 text-ortho-aqua" />
                      <div>
                        <p className="font-bold text-ortho-slate">{s.title}</p>
                        <p className="text-xs text-ortho-slate/55">{s.short_description}</p>
                      </div>
                    </button>
                  ))
                )}
              </div>
            )}

            {step === 2 && (
              <div className="space-y-3">
                {loadingDoctors ? (
                  <div className="flex justify-center py-12">
                    <Loader2 className="h-8 w-8 animate-spin text-ortho-purple" />
                  </div>
                ) : doctors.length === 0 ? (
                  <p className="text-center text-sm text-ortho-slate/55">{t("noDoctors")}</p>
                ) : (
                  doctors.map((d) => (
                    <button
                      key={d.id}
                      type="button"
                      onClick={() => setDoctor(d)}
                      className={cn(
                        "flex w-full items-center gap-4 rounded-2xl border p-4 transition hover:shadow-md",
                        isRTL && "flex-row-reverse text-right",
                        doctor?.id === d.id
                          ? "border-ortho-purple/40 bg-ortho-lavender/50 ring-2 ring-ortho-purple/20"
                          : "border-white/80 bg-white/60",
                      )}
                    >
                      <div className="flex h-12 w-12 items-center justify-center rounded-xl bg-ortho-slate/5">
                        <Stethoscope className="h-6 w-6 text-ortho-purple" />
                      </div>
                      <div className="min-w-0 flex-1 text-start">
                        <p className="font-bold text-ortho-slate">{d.name}</p>
                        <p className="text-xs text-ortho-slate/55">{d.specialty || d.title}</p>
                      </div>
                      {doctor?.id === d.id && <Check className="h-5 w-5 text-ortho-purple" />}
                    </button>
                  ))
                )}
              </div>
            )}

            {step === 3 && (
              <div className="space-y-6">
                {loadingDates ? (
                  <div className="flex justify-center py-8">
                    <Loader2 className="h-7 w-7 animate-spin text-ortho-purple" />
                  </div>
                ) : dateOptions.length === 0 ? (
                  <p className={cn("text-sm text-ortho-slate/55", isRTL && "text-right")}>
                    {t("noAvailableDates")}
                  </p>
                ) : (
                  <div className="flex flex-wrap gap-2">
                    {dateOptions.map((d) => (
                      <button
                        key={d}
                        type="button"
                        onClick={() => setDate(d)}
                        className={cn(
                          "rounded-full border px-3 py-2 text-xs font-semibold transition md:text-sm",
                          date === d
                            ? "border-ortho-purple bg-ortho-purple text-white shadow-ortho-glow"
                            : "border-ortho-slate/10 bg-white/70 text-ortho-slate/70 hover:border-ortho-purple/30",
                        )}
                      >
                        {formatDateLabel(d)}
                      </button>
                    ))}
                  </div>
                )}
                <div>
                  <p
                    className={cn(
                      "mb-3 text-xs font-bold uppercase tracking-wider text-ortho-slate/45",
                      isRTL && "text-right",
                    )}
                  >
                    <CalendarDays className="me-1 inline h-3.5 w-3.5" />
                    {t("pickTime")}
                  </p>
                  {loadingSlots ? (
                    <div className="flex justify-center py-8">
                      <Loader2 className="h-7 w-7 animate-spin text-ortho-purple" />
                    </div>
                  ) : availabilityQueryError ? (
                    <p className="text-sm text-rose-600/90">{t("availabilityError")}</p>
                  ) : availableSlots.length === 0 ? (
                    <p className="text-sm text-ortho-slate/55">{t("noSlots")}</p>
                  ) : (
                    <div className="grid grid-cols-2 gap-2 sm:grid-cols-4">
                      {availableSlots.map((s) => (
                        <button
                          key={`${s.start_time}-${s.end_time}`}
                          type="button"
                          onClick={() => setSlot(s)}
                          className={cn(
                            "rounded-xl border py-2.5 text-sm font-semibold transition",
                            slot?.start_time === s.start_time && slot?.end_time === s.end_time
                              ? "border-ortho-aqua bg-ortho-aqua/15 text-ortho-slate"
                              : "border-white/80 bg-white/60 text-ortho-slate/60",
                          )}
                        >
                          {s.start_time}
                        </button>
                      ))}
                    </div>
                  )}
                </div>
              </div>
            )}

            {step === 4 && (
              <div className={cn("space-y-5 text-sm text-ortho-slate/75", isRTL && "text-right")}>
                <p>{t("confirmBody")}</p>
                {!isLoggedIn && (
                  <div className="rounded-2xl border border-ortho-purple/20 bg-ortho-lavender/50 px-4 py-3">
                    <p className="text-sm text-ortho-slate">{t("loginPromptBooking")}</p>
                    <Link
                      href={href("/patient-portal")}
                      className="mt-2 inline-block text-sm font-bold text-ortho-purple underline-offset-2 hover:underline"
                    >
                      {t("loginCtaBooking")}
                    </Link>
                  </div>
                )}
                <ul className="space-y-2 rounded-2xl border border-ortho-slate/10 bg-ortho-slate/[0.03] p-4 text-ortho-slate">
                  <li>
                    <span className="font-semibold text-ortho-slate/50">{t("clinicLabel")} </span>
                    {branches.find((b) => b.id === branchId)?.name ?? "—"}
                  </li>
                  <li>
                    <span className="font-semibold text-ortho-slate/50">{t("serviceLabel")} </span>
                    {service?.title}
                  </li>
                  <li>
                    <span className="font-semibold text-ortho-slate/50">{t("doctorLabel")} </span>
                    {doctor?.name}
                  </li>
                  <li>
                    <span className="font-semibold text-ortho-slate/50">{t("whenLabel")} </span>
                    {date} · {slot ? `${slot.start_time}–${slot.end_time}` : "—"}
                  </li>
                </ul>

                <div className="grid gap-3 md:grid-cols-2">
                  <label className={cn("block", isRTL && "text-right")}>
                    <span className="mb-1 flex items-center gap-1 text-xs font-bold text-ortho-slate/50">
                      <User className="h-3.5 w-3.5" /> {t("yourName")}
                    </span>
                    <input
                      value={form.name}
                      onChange={(e) => setForm((f) => ({ ...f, name: e.target.value }))}
                      className="w-full rounded-xl border border-ortho-slate/20 bg-white/80 px-3 py-2.5 text-ortho-slate outline-none ring-ortho-purple/20 focus:border-ortho-purple/40 focus:ring-2"
                    />
                  </label>
                  <label className={cn("block", isRTL && "text-right")}>
                    <span className="mb-1 flex items-center gap-1 text-xs font-bold text-ortho-slate/50">
                      <Phone className="h-3.5 w-3.5" /> {t("yourPhone")}
                    </span>
                    <input
                      value={form.phone}
                      onChange={(e) => setForm((f) => ({ ...f, phone: e.target.value }))}
                      className="w-full rounded-xl border border-ortho-slate/20 bg-white/80 px-3 py-2.5 text-ortho-slate outline-none ring-ortho-purple/20 focus:border-ortho-purple/40 focus:ring-2"
                    />
                  </label>
                  <label className={cn("block md:col-span-2", isRTL && "text-right")}>
                    <span className="mb-1 flex items-center gap-1 text-xs font-bold text-ortho-slate/50">
                      <Mail className="h-3.5 w-3.5" /> {t("yourEmail")}
                    </span>
                    <input
                      type="email"
                      value={form.email}
                      onChange={(e) => setForm((f) => ({ ...f, email: e.target.value }))}
                      className="w-full rounded-xl border border-ortho-slate/20 bg-white/80 px-3 py-2.5 text-ortho-slate outline-none ring-ortho-purple/20 focus:border-ortho-purple/40 focus:ring-2"
                    />
                  </label>
                  <label className={cn("block md:col-span-2", isRTL && "text-right")}>
                    <span className="mb-1 text-xs font-bold text-ortho-slate/50">{t("notes")}</span>
                    <textarea
                      value={form.notes}
                      onChange={(e) => setForm((f) => ({ ...f, notes: e.target.value }))}
                      rows={2}
                      className="w-full rounded-xl border border-ortho-slate/20 bg-white/80 px-3 py-2.5 text-ortho-slate outline-none ring-ortho-purple/20 focus:border-ortho-purple/40 focus:ring-2"
                    />
                  </label>
                </div>
              </div>
            )}
          </motion.div>
        </AnimatePresence>

        <div className={cn("mt-8 flex items-center gap-3", isRTL && "flex-row-reverse")}>
          {step > 0 ? (
            <button
              type="button"
              onClick={goBack}
              className={cn(
                "inline-flex items-center gap-1 rounded-xl border border-ortho-slate/15 bg-white/80 px-4 py-2.5 text-sm font-semibold text-ortho-slate/70 transition hover:border-ortho-purple/25",
                isRTL && "flex-row-reverse",
              )}
            >
              <ChevronLeft className={cn("h-4 w-4", isRTL && "rotate-180")} />
              {tc("previous")}
            </button>
          ) : (
            <Link href={href("/orthoflow")} className="text-sm font-semibold text-ortho-slate/50 hover:text-ortho-purple">
              {t("exit")}
            </Link>
          )}
          <div className="flex-1" />
          {step < 4 ? (
            <button
              type="button"
              disabled={!canNext}
              onClick={goNext}
              className={cn(
                "inline-flex items-center gap-1 rounded-xl bg-gradient-to-r from-ortho-purple to-[#4330CC] px-6 py-2.5 text-sm font-bold text-white shadow-ortho-glow transition enabled:hover:opacity-95 disabled:cursor-not-allowed disabled:opacity-35",
                isRTL && "flex-row-reverse",
              )}
            >
              {tc("next")}
              <ChevronRight className={cn("h-4 w-4", isRTL && "rotate-180")} />
            </button>
          ) : (
            <button
              type="button"
              disabled={!canNext || submitting}
              onClick={handleConfirmBooking}
              className={cn(
                "inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-ortho-aqua to-ortho-purple px-6 py-2.5 text-sm font-bold text-white shadow-lg transition enabled:hover:opacity-95 disabled:cursor-not-allowed disabled:opacity-40",
                isRTL && "flex-row-reverse",
              )}
            >
              {submitting ? <Loader2 className="h-4 w-4 animate-spin" /> : <Check className="h-4 w-4" />}
              {t("confirmSubmit")}
            </button>
          )}
        </div>
      </div>
    </div>
  );
}
