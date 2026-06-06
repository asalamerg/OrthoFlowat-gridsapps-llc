"use client";

import { useLocale, useTranslations } from "next-intl";
import { motion } from "framer-motion";
import { Award, Scan, Sparkles, Syringe } from "lucide-react";
import { cn } from "@/lib/utils";

const ICONS = [Scan, Award, Syringe, Sparkles] as const;
const KEYS = ["scan", "aligner", "ipr", "refinement"] as const;

export default function MilestoneCards({ compact = false }: { compact?: boolean }) {
  const t = useTranslations("orthoflow.patient.milestoneCards");
  const locale = useLocale();
  const isRTL = locale === "ar";

  return (
    <motion.section
      initial={{ opacity: 0, y: 16 }}
      animate={{ opacity: 1, y: 0 }}
      transition={{ delay: 0.2, duration: 0.45, ease: [0.22, 1, 0.36, 1] }}
      className={compact ? "" : "mb-8"}
    >
      <h2 className={cn("mb-4 text-lg font-bold text-ortho-slate", isRTL && "text-right")}>
        {t("title")}
      </h2>
      <div className={cn("grid gap-3", compact ? "grid-cols-1" : "sm:grid-cols-2 lg:grid-cols-4")}>
        {KEYS.map((key, i) => {
          const Icon = ICONS[i];
          return (
            <motion.article
              key={key}
              initial={{ opacity: 0, y: 12 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ delay: 0.08 * i, duration: 0.4, ease: [0.22, 1, 0.36, 1] }}
              whileHover={{ y: -4, transition: { duration: 0.22 } }}
              className={cn(
                "group relative overflow-hidden rounded-2xl border border-white/80 bg-white/50 p-4 shadow-ortho-card backdrop-blur-xl",
                isRTL && "text-right",
              )}
            >
              <div className="pointer-events-none absolute -end-8 -top-8 h-24 w-24 rounded-full bg-gradient-to-br from-ortho-purple/20 to-ortho-aqua/10 blur-2xl transition-opacity group-hover:opacity-100" />
              <div className={cn("relative flex items-start gap-3", isRTL && "flex-row-reverse")}>
                <span className="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-ortho-lavender to-white ring-1 ring-ortho-purple/10">
                  <Icon className="h-5 w-5 text-ortho-purple" strokeWidth={2} />
                </span>
                <div className="min-w-0 flex-1">
                  <p className="text-[10px] font-bold uppercase tracking-wider text-ortho-aqua">
                    {t(`${key}.badge`)}
                  </p>
                  <p className="mt-1 font-semibold text-ortho-slate">{t(`${key}.title`)}</p>
                  <p className="mt-1 text-xs leading-relaxed text-ortho-slate/55">{t(`${key}.body`)}</p>
                </div>
              </div>
            </motion.article>
          );
        })}
      </div>
    </motion.section>
  );
}
