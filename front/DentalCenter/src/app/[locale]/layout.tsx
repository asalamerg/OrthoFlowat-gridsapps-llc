import type { Metadata } from "next";
import { Inter, Cairo, Outfit } from "next/font/google";
import { NextIntlClientProvider } from "next-intl";
import { getMessages } from "next-intl/server";
import { notFound } from "next/navigation";
import { locales } from "@/i18n";
import { AuthProvider } from "@/lib/auth-context";
import { Providers } from "../providers";
import "@/styles/globals.css";

export const dynamic = "force-dynamic";

const inter = Inter({
  subsets: ["latin"],
  variable: "--font-inter",
  display: "swap",
});

const cairo = Cairo({
  subsets: ["arabic", "latin"],
  variable: "--font-cairo",
  display: "swap",
});

const outfit = Outfit({
  subsets: ["latin"],
  variable: "--font-outfit",
  display: "swap",
});

export async function generateMetadata({
  params: { locale },
}: {
  params: { locale: string };
}): Promise<Metadata> {
  return {
    title: {
      default: "Dental Center",
      template: "%s | Dental Center",
    },
    description: "World-class dental care — Dental Center",
    metadataBase: new URL(
      process.env.NEXT_PUBLIC_SITE_URL || "https://dentalcenter.com",
    ),
    openGraph: {
      type: "website",
      locale: locale === "ar" ? "ar_PS" : "en_US",
      siteName: "Dental Center",
    },
    robots: {
      index: true,
      follow: true,
    },
  };
}

export default async function LocaleLayout({
  children,
  params: { locale },
}: {
  children: React.ReactNode;
  params: { locale: string };
}) {
  if (!locales.includes(locale as any)) notFound();

  const messages = await getMessages();
  const isRTL = locale === "ar";

  return (
    <html
      lang={locale}
      dir={isRTL ? "rtl" : "ltr"}
      className={`${inter.variable} ${cairo.variable} ${outfit.variable}`}
      suppressHydrationWarning
    >
      <head>
        {/* Cormorant Garamond for serif display headings */}
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link
          rel="preconnect"
          href="https://fonts.gstatic.com"
          crossOrigin="anonymous"
        />
        <link
          href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&display=swap"
          rel="stylesheet"
        />
      </head>
      <body
        className={`antialiased bg-dental-surface text-gray-900 ${isRTL ? "font-arabic" : "font-sans"}`}
      >
        <NextIntlClientProvider messages={messages} locale={locale}>
          <Providers>
            <AuthProvider>{children}</AuthProvider>
          </Providers>
        </NextIntlClientProvider>
      </body>
    </html>
  );
}
