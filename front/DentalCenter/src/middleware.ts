import createMiddleware from 'next-intl/middleware';
import { locales, defaultLocale } from './i18n';

export default createMiddleware({
  locales,
  defaultLocale,
  // Don't show /en/ prefix — only /ar/ for Arabic
  localePrefix: 'as-needed',
});

export const config = {
  matcher: [
    // Match all pathnames except API routes, static files, _next
    '/((?!api|_next/static|_next/image|favicon.ico|images|icons|.*\\..*).*)',
  ],
};
