"use client";

import { useLocale, useTranslations } from "next-intl";
import { useQuery } from "@tanstack/react-query";
import { motion } from "framer-motion";
import { isAxiosError } from "axios";
import {
  Activity,
  Brain,
  Calendar,
  FileScan,
  ImageIcon,
  Loader2,
  Users,
} from "lucide-react";
import { fetchOrthoFlowClinical } from "@/lib/api";
import { cn } from "@/lib/utils";

const KPI_ICONS = [Users, Activity, ImageIcon, Users] as const;

export default function DoctorDashboard() {
  const t = useTranslations("orthoflow.doctor");
  const locale = useLocale();
  const isRTL = locale === "ar";

  const { data, isLoading, isError, error, refetch, isFetching } = useQuery({
    queryKey: ["orthoflow-clinical"],
    queryFn: () => fetchOrthoFlowClinical(),
  });

  const clinical = data?.payload;
  const isDemo = data?.isDemo ?? false;

  const kpis = clinical?.kpis ?? [];
  const bars = clinical?.bars ?? [];
  const aiItems = clinical?.ai_suggestions ?? [];
  const schedule = clinical?.today_schedule ?? [];
  const activeCases = clinical?.active_cases ?? [];
  const imagingQueue = clinical?.imaging_queue ?? [];

  return (
    <div className="mx-auto max-w-6xl px-4 pb-12 md:px-6">
      <div className={cn("mb-8", isRTL && "text-right")}>
        <h1 className="text-3xl font-bold tracking-tight text-ortho-slate md:text-4xl">{t("title")}</h1>
        <p className="mt-2 max-w-2xl text-sm text-ortho-slate/60 md:text-base">{t("subtitle")}</p>
      </div>

      {isDemo && !isLoading && (
        <div
          className={cn(
            "mb-6 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-950",
            isRTL && "text-right",
          )}
        >
          <p className="font-semibold">{t("demoBannerTitle")}</p>
          <p className="mt-1 text-xs opacity-90">{t("demoBannerBody")}</p>
        </div>
      )}

      {isLoading && (
        <div className="flex justify-center py-20">
          <Loader2 className="h-10 w-10 animate-spin text-ortho-purple" />
        </div>
      )}

      {isError && (
        <div className="rounded-2xl border border-red-200 bg-red-50 px-4 py-4 text-sm text-red-900">
          <p className="font-semibold">{t("loadError")}</p>
          <p className="mt-2 font-mono text-xs opacity-90">
            {isAxiosError(error)
              ? [error.message, error.response?.status, error.config?.baseURL, error.config?.url]
                  .filter(Boolean)
                  .join(" · ")
              : String(error)}
          </p>
          <button
            type="button"
            onClick={() => refetch()}
            className="mt-3 rounded-lg bg-red-800 px-3 py-1.5 text-xs font-bold text-white hover:bg-red-900 disabled:opacity-50"
            disabled={isFetching}
          >
            {t("retry")}
          </button>
        </div>
      )}

      {!isLoading && !isError && (
        <>
          <div className="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            {kpis.map((w, i) => {
              const Icon = KPI_ICONS[i % KPI_ICONS.length];
              return (
                <motion.div
                  key={w.key + String(i)}
                  initial={{ opacity: 0, y: 12 }}
                  animate={{ opacity: 1, y: 0 }}
                  transition={{ delay: 0.05 * i }}
                  className="rounded-2xl border border-white/80 bg-white/55 p-5 shadow-ortho-card backdrop-blur-xl"
                >
                  <Icon className="h-5 w-5 text-ortho-purple" />
                  <p className="mt-3 text-2xl font-bold text-ortho-slate">{w.value}</p>
                  <p className="mt-1 text-xs font-semibold uppercase tracking-wide text-ortho-slate/45">{w.delta}</p>
                </motion.div>
              );
            })}
          </div>

          <section className="mb-8">
            <div className={cn("mb-4", isRTL && "text-right")}>
              <h2 className="text-lg font-bold text-ortho-slate">{t("trackingTitle")}</h2>
              <p className="mt-1 text-xs text-ortho-slate/55 md:text-sm">{t("trackingSubtitle")}</p>
            </div>
            <div className="flex snap-x snap-mandatory gap-4 overflow-x-auto pb-2 md:grid md:grid-cols-3 md:overflow-visible">
              {activeCases.length === 0 ? (
                <p className="text-sm text-ortho-slate/55">{t("noCases")}</p>
              ) : (
                activeCases.map((c, i) => (
                  <motion.article
                    key={c.appointment_id}
                    initial={{ opacity: 0, y: 10 }}
                    animate={{ opacity: 1, y: 0 }}
                    transition={{ delay: 0.04 * i }}
                    className="min-w-[min(100%,17rem)] shrink-0 snap-start rounded-2xl border border-white/80 bg-white/55 p-5 shadow-ortho-card backdrop-blur-xl md:min-w-0"
                  >
                    <div className={cn("flex items-start justify-between gap-2", isRTL && "flex-row-reverse")}>
                      <div className={cn(isRTL && "text-right")}>
                        <p className="text-xs font-bold uppercase tracking-wide text-ortho-purple/80">{c.phase}</p>
                        <p className="mt-1 text-lg font-bold text-ortho-slate">{c.name}</p>
                      </div>
                      <span className="rounded-full bg-ortho-lavender px-2.5 py-1 text-[10px] font-bold text-ortho-purple">
                        {t("caseProgress")} {c.pct}%
                      </span>
                    </div>
                    <p className={cn("mt-3 text-xs leading-relaxed text-ortho-slate/55", isRTL && "text-right")}>
                      <span className="font-semibold text-ortho-slate/45">{t("nextAction")}: </span>
                      {c.next}
                    </p>
                    <div className="mt-4 h-2 overflow-hidden rounded-full bg-ortho-slate/10">
                      <motion.div
                        className="h-full rounded-full bg-gradient-to-r from-ortho-purple to-ortho-aqua"
                        initial={{ width: 0 }}
                        animate={{ width: `${c.pct}%` }}
                        transition={{ duration: 0.9, delay: 0.1 * i, ease: [0.22, 1, 0.36, 1] }}
                      />
                    </div>
                  </motion.article>
                ))
              )}
            </div>
          </section>

          <div className="grid gap-8 lg:grid-cols-5">
            <section className="lg:col-span-3 rounded-3xl border border-white/80 bg-white/50 p-6 shadow-ortho-card backdrop-blur-2xl">
              <div className={cn("mb-6 flex items-center justify-between", isRTL && "flex-row-reverse")}>
                <h2 className="text-lg font-bold text-ortho-slate">{t("analytics")}</h2>
                <span className="rounded-full bg-ortho-lavender px-3 py-1 text-[10px] font-bold uppercase tracking-wide text-ortho-purple">
                  {t("live")}
                </span>
              </div>
              <div className={cn("flex h-48 items-end gap-3 overflow-hidden", isRTL && "flex-row-reverse")}>
                {bars.map((b, bi) => (
                  <div key={b.label + String(bi)} className="flex h-full flex-1 flex-col items-center justify-end gap-2">
                    <motion.div
                      className="w-full max-w-[3rem] rounded-t-lg bg-gradient-to-t from-ortho-purple to-ortho-aqua opacity-90"
                      initial={{ height: 0 }}
                      animate={{ height: (b.v / 100) * 140 }}
                      transition={{ duration: 0.85, delay: 0.06 * bi, ease: [0.22, 1, 0.36, 1] }}
                    />
                    <span className="text-[10px] font-bold text-ortho-slate/40">{b.label}</span>
                  </div>
                ))}
              </div>
              <p className="mt-4 text-xs text-ortho-slate/50">{t("analyticsHint")}</p>
            </section>

            <section className="lg:col-span-2 rounded-3xl border border-white/80 bg-ortho-slate p-6 text-white shadow-ortho-glow">
              <div className={cn("mb-4 flex items-center gap-2", isRTL && "flex-row-reverse")}>
                <Brain className="h-5 w-5 text-ortho-aqua" />
                <h2 className="text-lg font-bold">{t("aiInsights")}</h2>
              </div>
              <ul className="space-y-3">
                {aiItems.map((line) => (
                  <li
                    key={line}
                    className="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs leading-relaxed text-white/85"
                  >
                    {line}
                  </li>
                ))}
              </ul>
            </section>

            <section
              className={cn(
                "lg:col-span-5 rounded-3xl border border-white/80 bg-white/50 p-6 shadow-ortho-card backdrop-blur-2xl",
                isRTL && "text-right",
              )}
            >
              <div className={cn("mb-4 flex flex-wrap items-center justify-between gap-3", isRTL && "flex-row-reverse")}>
                <div className={cn("flex items-center gap-2", isRTL && "flex-row-reverse")}>
                  <FileScan className="h-5 w-5 text-ortho-aqua" />
                  <div>
                    <h2 className="text-lg font-bold text-ortho-slate">{t("imagingTitle")}</h2>
                    <p className="text-xs text-ortho-slate/50">{t("imagingSubtitle")}</p>
                  </div>
                </div>
              </div>
              <ul className="divide-y divide-ortho-slate/5">
                {imagingQueue.length === 0 ? (
                  <li className="py-4 text-sm text-ortho-slate/55">{t("noImaging")}</li>
                ) : (
                  imagingQueue.map((row) => (
                    <li
                      key={row.id}
                      className={cn(
                        "flex flex-wrap items-center gap-4 py-4 first:pt-0 last:pb-0",
                        isRTL && "flex-row-reverse",
                      )}
                    >
                      <span className="rounded-lg bg-ortho-slate/5 px-2 py-1 text-[10px] font-bold text-ortho-slate/50">
                        {row.tag}
                      </span>
                      <div className="min-w-0 flex-1">
                        <p className="font-semibold text-ortho-slate">{row.title}</p>
                        <p className="text-xs text-ortho-slate/45">{row.sub}</p>
                      </div>
                      <div className={cn("flex gap-2", isRTL && "flex-row-reverse")}>
                        <span className="rounded-full border border-ortho-slate/10 bg-white/80 px-3 py-1 text-xs font-bold text-ortho-slate/50">
                          {t("viewStudy")}
                        </span>
                        <span className="rounded-full border border-ortho-purple/20 bg-ortho-lavender/80 px-3 py-1 text-xs font-bold text-ortho-purple">
                          {t("assignRead")}
                        </span>
                      </div>
                    </li>
                  ))
                )}
              </ul>
            </section>

            <section
              className={cn(
                "lg:col-span-5 rounded-3xl border border-white/80 bg-white/50 p-6 shadow-ortho-card backdrop-blur-2xl",
                isRTL && "text-right",
              )}
            >
              <div className={cn("mb-4 flex items-center gap-2", isRTL && "flex-row-reverse")}>
                <Calendar className="h-5 w-5 text-ortho-purple" />
                <h2 className="text-lg font-bold text-ortho-slate">{t("appointments")}</h2>
              </div>
              <div className="divide-y divide-ortho-slate/5">
                {schedule.length === 0 ? (
                  <p className="py-4 text-sm text-ortho-slate/55">{t("noSchedule")}</p>
                ) : (
                  schedule.map((row) => (
                    <div
                      key={row.appointment_id}
                      className={cn(
                        "flex flex-wrap items-center gap-4 py-4 first:pt-0 last:pb-0",
                        isRTL && "flex-row-reverse",
                      )}
                    >
                      <span className="w-16 shrink-0 text-sm font-bold text-ortho-purple">{row.time}</span>
                      <div className="min-w-0 flex-1">
                        <p className="font-semibold text-ortho-slate">{row.line}</p>
                        <p className="text-xs text-ortho-slate/45">{row.type}</p>
                      </div>
                      <span className="rounded-full border border-ortho-slate/10 bg-white/80 px-3 py-1 text-xs font-bold text-ortho-slate/50">
                        #{row.appointment_id}
                      </span>
                    </div>
                  ))
                )}
              </div>
            </section>
          </div>
        </>
      )}
    </div>
  );
}
