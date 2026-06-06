/** @type {import('next').NextConfig} */
const withNextIntl = require('next-intl/plugin')('./src/i18n.ts');

const nextConfig = {
  images: {
    remotePatterns: [
      { protocol: 'https', hostname: 'dentalcenter.gridsapps.com', pathname: '/**' },
      { protocol: 'https', hostname: 'dental.gridsapps.com',    pathname: '/**' },
      { protocol: 'https', hostname: '**.gridsapps.com',         pathname: '/**' },
      { protocol: 'https', hostname: 'images.unsplash.com',      pathname: '/**' },
      { protocol: 'https', hostname: 'via.placeholder.com',      pathname: '/**' },
    ],
  },
  async headers() {
    return [
      {
        source: '/(.*)',
        headers: [
          { key: 'X-Frame-Options',           value: 'DENY'                       },
          { key: 'X-Content-Type-Options',     value: 'nosniff'                   },
          { key: 'Referrer-Policy',            value: 'strict-origin-when-cross-origin' },
        ],
      },
    ];
  },
};

module.exports = withNextIntl(nextConfig);
