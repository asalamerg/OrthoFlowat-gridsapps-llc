import type { MetadataRoute } from 'next';

const BASE_URL = process.env.NEXT_PUBLIC_SITE_URL || 'https://dentalcenter.com';

export default function sitemap(): MetadataRoute.Sitemap {
  const staticPages = [
    '',
    '/services',
    '/doctors',
    '/blog',
    '/about',
    '/contact',
    '/before-after',
    '/booking',
    '/smile-simulation',
  ];

  const enPages = staticPages.map((page) => ({
    url:          `${BASE_URL}${page}`,
    lastModified: new Date(),
    changeFrequency: 'weekly' as const,
    priority: page === '' ? 1 : 0.8,
  }));

  const arPages = staticPages.map((page) => ({
    url:          `${BASE_URL}/ar${page}`,
    lastModified: new Date(),
    changeFrequency: 'weekly' as const,
    priority: page === '' ? 0.9 : 0.7,
  }));

  return [...enPages, ...arPages];
}
