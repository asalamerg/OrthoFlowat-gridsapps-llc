import { Plus_Jakarta_Sans } from "next/font/google";
import { getLocale } from "next-intl/server";
import { getSettings } from "@/lib/api";
import Header from "@/components/layout/Header";
import Footer from "@/components/layout/Footer";
import FloatingWidgets from "@/components/layout/FloatingWidgets";
import OrthoFlowFab from "./_components/OrthoFlowFab";

const jakarta = Plus_Jakarta_Sans({
  subsets: ["latin"],
  variable: "--font-orthoflow",
  display: "swap",
});

export default async function OrthoFlowLayout({
  children,
}: {
  children: React.ReactNode;
}) {
  const locale = await getLocale();
  const fontClass = locale === "ar" ? "font-arabic" : "font-orthoflow";

  let settings: Record<string, string> = {};
  try {
    const res = await getSettings();
    settings = res.data?.data || {};
  } catch {
    // Use fallback values if API unavailable
  }

  return (
    <div
      className={`${jakarta.variable} ${fontClass} flex min-h-screen flex-col text-ortho-slate antialiased selection:bg-ortho-purple/25`}
      style={{
        background:
          "radial-gradient(120% 90% at 100% -20%, rgba(91,63,255,0.16) 0%, transparent 55%), radial-gradient(90% 70% at -10% 30%, rgba(0,194,255,0.12) 0%, transparent 50%), linear-gradient(180deg, #F0EDFF 0%, #FFFFFF 38%, #f5f9ff 100%)",
      }}
    >
      <Header settings={settings} />
      <main className="relative flex-1 pb-28 pt-6 md:pb-12 md:pt-8">
        {children}
      </main>
      <Footer settings={settings} />
      <FloatingWidgets whatsapp={settings?.whatsapp || settings?.phone} />
      <OrthoFlowFab />
    </div>
  );
}
