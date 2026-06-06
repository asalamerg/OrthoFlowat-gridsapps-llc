"use client";

import { useLocale, useTranslations } from "next-intl";
import { motion } from "framer-motion";
import {
  Stethoscope,
  Scan,
  Map,
  Smile,
  Sparkles,
  Shield,
  Star,
} from "lucide-react";
import { cn } from "@/lib/utils";

const KEYS = [
  "consultation",
  "scans",
  "planning",
  "fitting",
  "refinements",
  "retention",
  "result",
] as const;

const ICONS = [Stethoscope, Scan, Map, Smile, Sparkles, Shield, Star];

type Props = {
  currentIndex: number;
  variant?: "horizontal" | "vertical" | "responsive";
  className?: string;
};

function StepNode({
  keyName,
  index,
  currentIndex,
  isRTL,
  compact,
}: {
  keyName: (typeof KEYS)[number];
  index: number;
  currentIndex: number;
  isRTL: boolean;
  compact?: boolean;
}) {
  const t = useTranslations("orthoflow.timeline");
  const done = index < currentIndex;
  const active = index === currentIndex;
  const Icon = ICONS[index];

  return (
    <div
      className={cn(
        "relative flex flex-col items-center",
        compact ? "w-24 shrink-0" : "w-full",
      )}
    >
      <div
        className={cn(
          "relative z-10 flex items-center justify-center rounded-2xl border backdrop-blur-md transition",
          compact ? "h-10 w-10" : "h-11 w-11",
          done &&
            "border-ortho-aqua/40 bg-white text-ortho-aqua shadow-md shadow-ortho-aqua/15",
          active &&
            "border-ortho-purple/45 bg-gradient-to-br from-white to-ortho-lavender text-ortho-purple shadow-ortho-glow ring-2 ring-ortho-purple/10",
          !done &&
            !active &&
            "border-white/70 bg-white/50 text-ortho-slate/35",
        )}
        aria-current={active ? "step" : undefined}
      >
        <Icon className="h-4 w-4" strokeWidth={2.2} />
      </div>
      <p
        className={cn(
          "mt-2 text-center font-semibold leading-snug text-ortho-slate",
          compact ? "text-[10px]" : "text-sm",
          isRTL && "text-right md:text-center",
          !done && !active && "text-ortho-slate/45",
        )}
      >
        {t(keyName)}
      </p>
      {(done || active) && (
        <span
          className={cn(
            "mt-1 rounded-full px-2 py-0.5 text-[9px] font-bold uppercase tracking-wide",
            done && "bg-ortho-aqua/10 text-ortho-aqua",
            active && "bg-ortho-purple/10 text-ortho-purple",
          )}
        >
          {done ? t("statusDone") : t("statusCurrent")}
        </span>
      )}
    </div>
  );
}

export default function JourneyTimeline({
  currentIndex,
  variant = "vertical",
  className,
}: Props) {
  const locale = useLocale();
  const isRTL = locale === "ar";

  if (variant === "horizontal" || variant === "responsive") {
    const horizontalOnly = variant === "horizontal";

    return (
      <div className={cn("w-full", className)}>
        {/* Desktop horizontal timeline */}
        <div
          className={cn(
            horizontalOnly ? "block" : "hidden md:block",
            "overflow-x-auto pb-2",
          )}
        >
          <div className="relative flex min-w-max items-start px-2">
            <div
              className={cn(
                "absolute top-5 h-0.5 bg-gradient-to-r from-ortho-aqua/50 via-ortho-purple/30 to-ortho-slate/10",
                isRTL ? "right-12 left-12" : "left-12 right-12",
              )}
              aria-hidden
            />
            {KEYS.map((key, i) => (
              <motion.div
                key={key}
                initial={{ opacity: 0, y: 8 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{ delay: i * 0.05 }}
                className="relative flex flex-1 flex-col items-center px-1"
              >
                <StepNode
                  keyName={key}
                  index={i}
                  currentIndex={currentIndex}
                  isRTL={isRTL}
                  compact
                />
              </motion.div>
            ))}
          </div>
        </div>

        {/* Mobile vertical timeline */}
        {!horizontalOnly && (
          <div className="md:hidden">
            <VerticalTimeline currentIndex={currentIndex} isRTL={isRTL} />
          </div>
        )}
      </div>
    );
  }

  return (
    <div className={cn("relative", className)}>
      <VerticalTimeline currentIndex={currentIndex} isRTL={isRTL} />
    </div>
  );
}

function VerticalTimeline({
  currentIndex,
  isRTL,
}: {
  currentIndex: number;
  isRTL: boolean;
}) {
  const t = useTranslations("orthoflow.timeline");

  return (
    <div className="relative space-y-0">
      <div
        className={cn(
          "absolute top-3 bottom-3 w-px bg-gradient-to-b from-ortho-purple/40 via-ortho-aqua/30 to-ortho-purple/10",
          isRTL ? "right-5" : "left-5",
        )}
        aria-hidden
      />
      {KEYS.map((key, i) => {
        const done = i < currentIndex;
        const active = i === currentIndex;
        const Icon = ICONS[i];
        return (
          <motion.div
            key={key}
            initial={{ opacity: 0, x: isRTL ? 12 : -12 }}
            whileInView={{ opacity: 1, x: 0 }}
            viewport={{ once: true }}
            transition={{ delay: i * 0.06 }}
            className={cn(
              "relative flex gap-4",
              isRTL ? "flex-row-reverse pe-1" : "ps-1",
            )}
          >
            <div
              className={cn(
                "relative z-10 flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl border backdrop-blur-md",
                done &&
                  "border-ortho-aqua/40 bg-white text-ortho-aqua shadow-md shadow-ortho-aqua/15",
                active &&
                  "border-ortho-purple/45 bg-gradient-to-br from-white to-ortho-lavender text-ortho-purple shadow-ortho-glow",
                !done &&
                  !active &&
                  "border-white/70 bg-white/50 text-ortho-slate/35",
              )}
              aria-current={active ? "step" : undefined}
            >
              <Icon className="h-4 w-4" strokeWidth={2.2} />
            </div>
            <div
              className={cn(
                "mb-6 flex-1 rounded-2xl border px-4 py-3 backdrop-blur-md",
                active
                  ? "border-ortho-purple/25 bg-white/80 shadow-ortho-card"
                  : done
                    ? "border-ortho-aqua/20 bg-white/70"
                    : "border-white/60 bg-white/45",
                isRTL && "text-right",
              )}
            >
              <p className="text-sm font-semibold text-ortho-slate">{t(key)}</p>
              {(done || active) && (
                <p
                  className={cn(
                    "mt-1 text-xs font-medium",
                    done ? "text-ortho-aqua" : "text-ortho-purple",
                  )}
                >
                  {done ? t("statusCompleted") : t("statusCurrentStage")}
                </p>
              )}
            </div>
          </motion.div>
        );
      })}
    </div>
  );
}
