import type { Metadata } from "next";
import { getTranslations } from "next-intl/server";
import DoctorDashboard from "../_components/DoctorDashboard";

export async function generateMetadata({
  params: { locale },
}: {
  params: { locale: string };
}): Promise<Metadata> {
  const t = await getTranslations({ locale, namespace: "orthoflow.doctor" });
  return {
    title: `${t("title")} | OrthoFlow`,
    description: t("subtitle"),
  };
}

export default function OrthoFlowDoctorPage() {
  return <DoctorDashboard />;
}
