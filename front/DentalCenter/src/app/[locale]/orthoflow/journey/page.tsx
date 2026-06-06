import type { Metadata } from "next";
import { getTranslations } from "next-intl/server";
import JourneyTimeline from "../_components/JourneyTimeline";

export async function generateMetadata({
  params: { locale },
}: {
  params: { locale: string };
}): Promise<Metadata> {
  const t = await getTranslations({ locale, namespace: "orthoflow.journey" });
  return {
    title: `${t("title")} | OrthoFlow`,
    description: t("subtitle"),
  };
}

export default async function OrthoFlowJourneyPage({
  params: { locale },
}: {
  params: { locale: string };
}) {
  const t = await getTranslations({ locale, namespace: "orthoflow.journey" });

  return (
    <div className="mx-auto max-w-3xl px-4 pb-16 md:px-6">
      <header className="mb-10 text-balance text-center">
        <h1 className="text-3xl font-bold tracking-tight text-ortho-slate md:text-4xl">
          {t("title")}
        </h1>
        <p className="mx-auto mt-3 max-w-xl text-sm text-ortho-slate/65 md:text-base">
          {t("subtitle")}
        </p>
      </header>
      <div className="rounded-3xl border border-white/80 bg-white/50 p-6 shadow-ortho-card backdrop-blur-2xl md:p-10">
        <JourneyTimeline currentIndex={4} variant="vertical" />
      </div>
    </div>
  );
}
