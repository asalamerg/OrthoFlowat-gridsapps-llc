import { getRequestConfig } from 'next-intl/server';
import { notFound } from 'next/navigation';

// Supported locales — EN is default
export const locales  = ['en', 'ar'] as const;
export const defaultLocale = 'en' as const;

export type Locale = (typeof locales)[number];

export default getRequestConfig(async ({ locale }) => {
  // Validate locale
  if (!locales.includes(locale as Locale)) notFound();

  return {
    messages: (await import(`../messages/${locale}.json`)).default,
    // RTL for Arabic
    timeZone: 'Asia/Jerusalem',
  };
});
