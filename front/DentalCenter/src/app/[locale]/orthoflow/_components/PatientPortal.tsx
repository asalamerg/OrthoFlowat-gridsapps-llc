"use client";

import Link from "next/link";
import { useTranslations, useLocale } from "next-intl";
import { useQuery } from "@tanstack/react-query";
import { motion } from "framer-motion";
import {
  Bell,
  CalendarPlus,
  ChevronRight,
  Clock,
  MapPin,
  Route,
  Sparkles,
  TrendingUp,
  Loader2,
  UserCircle,
} from "lucide-react";
import { format, parseISO } from "date-fns";
import { ar as arLocale, enUS as enLocale } from "date-fns/locale";
import ProgressRing from "./ProgressRing";
import JourneyTimeline from "./JourneyTimeline";
import MilestoneCards from "./MilestoneCards";
import { getPatientDashboard } from "@/lib/api";
import { useAuth } from "@/lib/auth-context";
import { cn } from "@/lib/utils";
import type { Appointment } from "@/types";

const fade = {
  hidden: { opacity: 0, y: 14 },
  show: (i: number) => ({
    opacity: 1,
    y: 0,
    transition: { delay: 0.06 * i, duration: 0.45, ease: [0.22, 1, 0.36, 1] },
  }),
};

type DashboardPayload = {
  patient?: { id: number; name: string; phone?: string; total_points?: number };
  upcoming_appointments?: Appointment[];
  stats?: { total_appointments?: number; completed?: number; reward_points?: number };
};

const TOTAL_JOURNEY_STAGES = 7;
const CURRENT_STAGE_INDEX = 4;

export default function PatientPortal() {
  const t = useTranslations("orthoflow.patient");
  const ts = useTranslations("orthoflow.patient.stats");
  const tls = useTranslations("orthoflow.patient.liveStats");
  const locale = useLocale();
  const isRTL = locale === "ar";
  const href = (p: string) => (isRTL ? `/ar${p}` : p);
  const dateLocale = locale === "ar" ? arLocale : enLocale;
  const { isLoggedIn, isLoading: authLoading } = useAuth();

  const { data: dash, isLoading: dashLoading } = useQuery({
    queryKey: ["orthoflow-patient-dashboard"],
    queryFn: () =>
      getPatientDashboard().then((r) => {
        const inner = r.data?.data as DashboardPayload | undefined;
        return inner ?? null;
      }),
    enabled: isLoggedIn && !authLoading,
  });

  const displayName = dash?.patient?.name ?? t("guestName");
  const initial = (displayName || "?").trim().charAt(0).toUpperCase();

  const upcoming = dash?.upcoming_appointments ?? [];
  const total = dash?.stats?.total_appointments ?? 0;
  const completed = dash?.stats?.completed ?? 0;
  const progressPct = total > 0 ? Math.min(100, Math.round((completed / total) * 100)) : 0;
  const remainingStages = Math.max(0, TOTAL_JOURNEY_STAGES - CURRENT_STAGE_INDEX - 1);

  const firstAppt = upcoming[0];
  const nextVisitLabel = firstAppt?.date
    ? `${firstAppt.date_label ?? format(parseISO(firstAppt.date), "PPP", { locale: dateLocale })} · ${firstAppt.start_time ?? ""}`
    : t("noUpcoming");

  const statsRow = isLoggedIn
    ? [
        { v: String(total), l: tls("appointments") },
        { v: String(completed), l: tls("completed") },
        { v: String(dash?.patient?.total_points ?? dash?.stats?.reward_points ?? 0), l: tls("points") },
      ]
    : [
        { v: "—", l: ts("aligners") },
        { v: "—", l: ts("compliance") },
        { v: "—", l: ts("daysLeft") },
      ];

  const quickActions = [
    { label: t("actionBook"), href: href("/orthoflow/book"), icon: CalendarPlus },
    { label: t("actionJourney"), href: href("/orthoflow/journey"), icon: Route },
    { label: t("actionPortal"), href: href("/patient-portal"), icon: UserCircle },
  ];

  return (
    <div className="mx-auto max-w-7xl px-4 pb-8 md:px-6">
      {!authLoading && !isLoggedIn && (
        <div className="mb-6 rounded-2xl border border-ortho-purple/20 bg-ortho-lavender/60 px-4 py-3 text-sm text-ortho-slate backdrop-blur-md md:px-5">
          <p className={cn(isRTL && "text-right")}>{t("loginPrompt")}</p>
          <Link
            href={href("/patient-portal")}
            className={cn(
              "mt-2 inline-block font-bold text-ortho-purple underline-offset-2 hover:underline",
              isRTL && "float-end",
            )}
          >
            {t("loginCta")}
          </Link>
        </div>
      )}

      {/* 1. Welcome Section */}
      <motion.section
        custom={0}
        variants={fade}
        initial="hidden"
        animate="show"
        className="mb-8"
      >
        <div
          className={cn(
            "relative overflow-hidden rounded-2xl border border-white/80 bg-white/55 p-6 shadow-card backdrop-blur-2xl md:p-8",
            isRTL && "text-right",
          )}
        >
          <div className="pointer-events-none absolute -end-16 -top-16 h-48 w-48 rounded-full bg-ortho-purple/20 blur-3xl" />
          <div className="pointer-events-none absolute -bottom-20 -start-10 h-56 w-56 rounded-full bg-ortho-aqua/15 blur-3xl" />
          <div className={cn("relative flex flex-wrap items-start gap-4", isRTL && "flex-row-reverse")}>
            <div className="relative h-16 w-16 overflow-hidden rounded-2xl border border-white shadow-md ring-2 ring-ortho-lavender">
              <div className="absolute inset-0 bg-gradient-to-br from-ortho-lavender to-white" />
              <span className="absolute inset-0 flex items-center justify-center text-2xl font-bold text-ortho-purple">
                {initial}
              </span>
            </div>
            <div className="min-w-0 flex-1">
              <p className="text-xs font-bold uppercase tracking-[0.2em] text-ortho-purple/80">
                {t("welcome")}
              </p>
              <h1 className="mt-1 text-2xl font-bold tracking-tight text-ortho-slate md:text-3xl">
                {displayName}
              </h1>
              <p className="mt-2 max-w-xl text-sm leading-relaxed text-ortho-slate/65">
                {t("subtitle")}
              </p>
              <div className={cn("mt-4 flex flex-wrap gap-2", isRTL && "flex-row-reverse")}>
                <span className="inline-flex items-center gap-1.5 rounded-full bg-ortho-slate/5 px-3 py-1 text-xs font-semibold text-ortho-slate/70 ring-1 ring-ortho-slate/10">
                  <TrendingUp className="h-3.5 w-3.5 text-ortho-aqua" />
                  {isLoggedIn ? t("liveDataBadge") : t("treatmentPlan")}
                </span>
                {firstAppt?.doctor?.name && (
                  <span className="inline-flex items-center gap-1.5 rounded-full bg-white/80 px-3 py-1 text-xs font-semibold text-ortho-slate/70 ring-1 ring-ortho-purple/15">
                    <MapPin className="h-3.5 w-3.5 text-ortho-purple" />
                    {firstAppt.doctor.name}
                  </span>
                )}
              </div>
            </div>
            <Link
              href={href("/patient-portal/appointments")}
              className="rounded-2xl border border-white/80 bg-white/70 p-2.5 text-ortho-slate shadow-sm backdrop-blur transition hover:border-ortho-purple/25 hover:text-ortho-purple"
              aria-label={t("appointments")}
            >
              <Bell className="h-5 w-5" />
            </Link>
          </div>

          <div className={cn("relative mt-6 border-t border-ortho-purple/10 pt-5", isRTL && "text-right")}>
            <p className="mb-3 text-xs font-bold uppercase tracking-wider text-ortho-slate/45">
              {t("quickActions")}
            </p>
            <div className={cn("flex flex-wrap gap-2", isRTL && "flex-row-reverse")}>
              {quickActions.map(({ label, href: actionHref, icon: Icon }) => (
                <Link
                  key={label}
                  href={actionHref}
                  className={cn(
                    "inline-flex items-center gap-2 rounded-xl border border-ortho-purple/15 bg-white/80 px-4 py-2.5 text-sm font-semibold text-ortho-purple shadow-sm transition hover:border-ortho-purple/30 hover:bg-ortho-lavender/50",
                    isRTL && "flex-row-reverse",
                  )}
                >
                  <Icon className="h-4 w-4" />
                  {label}
                </Link>
              ))}
            </div>
          </div>
        </div>
      </motion.section>

      {/* 2. Treatment Progress Section */}
      <motion.section
        id="progress"
        custom={1}
        variants={fade}
        initial="hidden"
        animate="show"
        className="mb-8 grid gap-6 lg:grid-cols-[1fr_1.1fr]"
      >
        <div
          className={cn(
            "flex flex-col items-center justify-center rounded-2xl border border-white/80 bg-gradient-to-br from-white/80 to-ortho-lavender/50 p-6 shadow-card backdrop-blur-2xl md:p-8",
            isRTL && "text-center",
          )}
        >
          {dashLoading ? (
            <Loader2 className="h-10 w-10 animate-spin text-ortho-purple" />
          ) : (
            <>
              <ProgressRing
                value={isLoggedIn ? (total > 0 ? progressPct : 12) : 68}
                label={t("progressLabel")}
              />
              <div className="mt-5 w-full max-w-sm rounded-2xl border border-ortho-purple/10 bg-white/60 px-4 py-3 text-center backdrop-blur">
                <p className="text-[10px] font-bold uppercase tracking-wider text-ortho-slate/45">
                  {t("stage")}
                </p>
                <p className="mt-1 text-sm font-semibold text-ortho-slate">
                  {isLoggedIn && total > 0
                    ? t("stageLive", { completed, total })
                    : t("stageName")}
                </p>
                <p className="mt-2 flex items-center justify-center gap-1.5 text-xs text-ortho-slate/55">
                  <Clock className="h-3.5 w-3.5 text-ortho-aqua" />
                  {t("nextVisit")}: {nextVisitLabel}
                </p>
              </div>
            </>
          )}
        </div>

        <div
          className={cn(
            "grid gap-3 sm:grid-cols-3 lg:grid-cols-1 lg:gap-4",
            isRTL && "text-right",
          )}
        >
          {statsRow.map((s) => (
            <div
              key={s.l}
              className="rounded-2xl border border-white/70 bg-white/50 px-4 py-5 text-center shadow-sm backdrop-blur-md lg:flex lg:items-center lg:justify-between lg:text-start"
            >
              <p className="text-[10px] font-semibold uppercase tracking-wide text-ortho-slate/45 md:text-xs">
                {s.l}
              </p>
              <p className="text-xl font-bold text-ortho-slate md:text-2xl lg:mt-0">{s.v}</p>
            </div>
          ))}
          <div className="rounded-2xl border border-ortho-aqua/20 bg-ortho-aqua/5 px-4 py-5 sm:col-span-3 lg:col-span-1">
            <div className={cn("flex items-center justify-between gap-4", isRTL && "flex-row-reverse")}>
              <div>
                <p className="text-[10px] font-semibold uppercase tracking-wide text-ortho-slate/45">
                  {t("remainingStages")}
                </p>
                <p className="mt-1 text-xl font-bold text-ortho-slate">{remainingStages}</p>
              </div>
              <div className={cn("text-end", isRTL && "text-start")}>
                <p className="text-[10px] font-semibold uppercase tracking-wide text-ortho-slate/45">
                  {t("estimatedCompletion")}
                </p>
                <p className="mt-1 text-sm font-bold text-ortho-purple">
                  {t("estimatedCompletionValue")}
                </p>
              </div>
            </div>
          </div>
        </div>
      </motion.section>

      {/* 3. Treatment Journey Timeline */}
      <motion.section
        custom={2}
        variants={fade}
        initial="hidden"
        animate="show"
        className="mb-8 rounded-2xl border border-white/80 bg-white/45 p-5 shadow-card backdrop-blur-2xl md:p-6"
      >
        <div className={cn("mb-5 flex items-center justify-between", isRTL && "flex-row-reverse")}>
          <div className={isRTL ? "text-right" : ""}>
            <h2 className="text-lg font-bold text-ortho-slate">{t("journeyTitle")}</h2>
            <p className="mt-1 text-sm text-ortho-slate/55">{t("journeySubtitle")}</p>
          </div>
          <Link
            href={href("/orthoflow/journey")}
            className={cn(
              "inline-flex shrink-0 items-center gap-1 text-xs font-bold text-ortho-purple transition hover:opacity-80",
              isRTL && "flex-row-reverse",
            )}
          >
            <span>{t("fullJourney")}</span>
            <ChevronRight className={cn("h-4 w-4", isRTL && "rotate-180")} />
          </Link>
        </div>
        <JourneyTimeline currentIndex={CURRENT_STAGE_INDEX} variant="responsive" />
      </motion.section>

      {/* 4 & 5. Appointments + Milestones */}
      <div className="mb-8 grid gap-8 lg:grid-cols-2">
        <motion.section
          custom={3}
          variants={fade}
          initial="hidden"
          animate="show"
          className="rounded-2xl border border-white/80 bg-white/45 p-5 shadow-card backdrop-blur-2xl md:p-6"
        >
          <div className={cn("mb-4 flex items-center justify-between", isRTL && "flex-row-reverse")}>
            <h2 className="text-lg font-bold text-ortho-slate">{t("appointments")}</h2>
            {isLoggedIn && (
              <Link
                href={href("/patient-portal/appointments")}
                className="text-xs font-bold text-ortho-purple hover:underline"
              >
                {t("viewAllPortal")}
              </Link>
            )}
          </div>
          {dashLoading ? (
            <div className="flex justify-center py-10">
              <Loader2 className="h-8 w-8 animate-spin text-ortho-purple" />
            </div>
          ) : upcoming.length === 0 ? (
            <p className={cn("text-sm text-ortho-slate/55", isRTL && "text-right")}>
              {t("noUpcomingList")}
            </p>
          ) : (
            <ul className="space-y-3">
              {upcoming.map((a) => {
                const d = a.date ? parseISO(a.date) : new Date();
                return (
                  <li key={a.id}>
                    <Link
                      href={href("/patient-portal/appointments")}
                      className={cn(
                        "group flex items-center gap-4 rounded-2xl border border-white/80 bg-white/60 p-4 transition hover:border-ortho-purple/20 hover:shadow-md",
                        isRTL && "flex-row-reverse text-right",
                      )}
                    >
                      <div className="flex h-12 w-12 shrink-0 flex-col items-center justify-center rounded-xl bg-gradient-to-br from-ortho-purple/10 to-ortho-aqua/10 text-xs font-bold text-ortho-purple">
                        <span>{format(d, "MMM", { locale: dateLocale }).toUpperCase()}</span>
                        <span className="text-lg leading-none text-ortho-slate">{format(d, "d")}</span>
                      </div>
                      <div className="min-w-0 flex-1">
                        <p className="font-semibold text-ortho-slate">
                          {a.service?.title ?? t("visitDefault")}
                        </p>
                        <p className="mt-0.5 text-xs text-ortho-slate/55">
                          {a.date_label ?? format(d, "PPP", { locale: dateLocale })} · {a.start_time}
                        </p>
                        <p className="mt-1 text-[11px] text-ortho-slate/40">{a.doctor?.name}</p>
                      </div>
                      <ChevronRight
                        className={cn(
                          "h-5 w-5 shrink-0 text-ortho-slate/25 transition group-hover:translate-x-0.5 group-hover:text-ortho-purple",
                          isRTL && "rotate-180 group-hover:-translate-x-0.5",
                        )}
                      />
                    </Link>
                  </li>
                );
              })}
            </ul>
          )}
        </motion.section>

        <MilestoneCards compact />
      </div>

      {/* 6. Treatment Summary Cards */}
      <motion.section
        custom={4}
        variants={fade}
        initial="hidden"
        animate="show"
        className="grid gap-6 md:grid-cols-2"
      >
        <div className="relative overflow-hidden rounded-2xl border border-white/80 bg-ortho-slate p-6 text-white shadow-ortho-glow md:p-8">
          <div className="absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(91,63,255,0.45),transparent_55%),radial-gradient(circle_at_80%_80%,rgba(0,194,255,0.35),transparent_50%)]" />
          <div className="relative">
            <p className="text-xs font-bold uppercase tracking-wider text-white/50">
              {t("summaryTitle")}
            </p>
            <div className={cn("mt-3 flex items-center gap-2", isRTL && "flex-row-reverse")}>
              <span className="rounded-full bg-white/15 p-2 ring-1 ring-white/25">
                <Sparkles className="h-4 w-4 text-ortho-aqua" />
              </span>
              <h3 className="text-lg font-bold">{t("aiPreview")}</h3>
            </div>
            <p className="mt-3 max-w-md text-sm leading-relaxed text-white/75">{t("aiPreviewHint")}</p>
            <div className="relative mt-6 flex aspect-[16/10] max-h-48 items-center justify-center rounded-2xl border border-white/20 bg-white/5 backdrop-blur-sm">
              <motion.div
                className="h-24 w-24 rounded-full bg-gradient-to-tr from-ortho-purple via-white/30 to-ortho-aqua opacity-90 blur-xl"
                animate={{ scale: [1, 1.08, 1], rotate: [0, 6, 0] }}
                transition={{ duration: 6, repeat: Infinity, ease: "easeInOut" }}
              />
              <p className="absolute text-xs font-semibold uppercase tracking-widest text-white/50">
                {t("livePreview")}
              </p>
            </div>
          </div>
        </div>

        <div
          className={cn(
            "rounded-2xl border border-white/80 bg-white/50 p-6 shadow-card backdrop-blur-2xl md:p-8",
            isRTL && "text-right",
          )}
        >
          <h3 className="text-lg font-bold text-ortho-slate">{t("beforeAfter")}</h3>
          <div className="mt-5 grid grid-cols-2 gap-4">
            {[
              { k: "before" as const, from: "#e8e0ff", to: "#dce8ff" },
              { k: "after" as const, from: "#5B3FFF", to: "#00C2FF" },
            ].map((b) => (
              <div key={b.k} className="overflow-hidden rounded-2xl border border-white shadow-inner">
                <div
                  className="aspect-[4/5] w-full"
                  style={{
                    background: `linear-gradient(145deg, ${b.from}, ${b.to})`,
                  }}
                />
                <p className="bg-white/90 px-3 py-2 text-center text-xs font-bold text-ortho-slate">
                  {t(b.k)}
                </p>
              </div>
            ))}
          </div>
        </div>
      </motion.section>
    </div>
  );
}
