"use client";

import Link from "next/link";
import { useLocale, useTranslations } from "next-intl";
import { motion } from "framer-motion";
import { CalendarPlus } from "lucide-react";

export default function OrthoFlowFab() {
  const locale = useLocale();
  const t = useTranslations("orthoflow.nav");
  const isRTL = locale === "ar";
  const href = (isRTL ? "/ar" : "") + "/orthoflow/book";

  return (
    <motion.div
      initial={{ scale: 0, opacity: 0 }}
      animate={{ scale: 1, opacity: 1 }}
      transition={{ delay: 0.35, type: "spring", stiffness: 260, damping: 18 }}
      className={`fixed bottom-6 z-40 md:bottom-8 ${isRTL ? "left-6 md:left-8" : "right-6 md:right-8"}`}
    >
      <Link
        href={href}
        className="group flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-ortho-purple to-[#4330CC] text-white shadow-ortho-glow ring-4 ring-white/80 transition hover:scale-105 hover:shadow-lg md:h-16 md:w-16"
        aria-label={t("appointments")}
      >
        <CalendarPlus className="h-6 w-6 transition group-hover:rotate-6 md:h-7 md:w-7" />
      </Link>
    </motion.div>
  );
}
