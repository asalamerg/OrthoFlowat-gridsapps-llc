import type { Metadata } from "next";
import { getTranslations } from "next-intl/server";
import OrthoFlowBookingWizard from "../_components/OrthoFlowBookingWizard";

export async function generateMetadata({
  params: { locale },
}: {
  params: { locale: string };
}): Promise<Metadata> {
  const t = await getTranslations({ locale, namespace: "orthoflow.booking" });
  return {
    title: `${t("title")} | OrthoFlow`,
    description: t("subtitle"),
  };
}

export default function OrthoFlowBookPage() {
  return <OrthoFlowBookingWizard />;
}
