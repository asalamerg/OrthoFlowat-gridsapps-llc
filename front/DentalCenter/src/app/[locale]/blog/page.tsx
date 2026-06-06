import type { Metadata } from 'next';
import Image from 'next/image';
import Link from 'next/link';
import { getLocale } from 'next-intl/server';
import { Clock, Eye } from 'lucide-react';
import { getBlogs } from '@/lib/api';
import { imageUrl, formatDate, truncate } from '@/lib/utils';
import PublicLayout from '@/components/layout/PublicLayout';

export const metadata: Metadata = { title: 'Blog & Articles' };

export default async function BlogPage() {
  const locale = await getLocale();
  const isRTL  = locale === 'ar';
  const href   = (p: string) => isRTL ? `/ar${p}` : p;

  let posts: any[] = [];
  try {
    const res = await getBlogs();
    let raw: unknown = res.data?.data;
    while (
      raw != null &&
      typeof raw === 'object' &&
      !Array.isArray(raw) &&
      'data' in raw &&
      (raw as { data: unknown }).data !== undefined
    ) {
      raw = (raw as { data: unknown }).data;
    }
    posts = Array.isArray(raw) ? raw : [];
  } catch {}

  const [featured, ...rest] = posts;

  return (
    <PublicLayout>
      <div>
        {/* Hero */}
        <section
          className="py-20 text-white text-center"
          style={{ background: 'linear-gradient(135deg, #17324D, #0D5C9F)' }}
        >
          <div className="max-w-7xl mx-auto px-4">
            <span className="inline-block bg-white/15 text-white text-xs font-semibold tracking-widest uppercase
                             px-4 py-1.5 rounded-full border border-white/20 mb-5">
              {isRTL ? 'مدونة طب الأسنان' : 'Dental Health Blog'}
            </span>
            <h1
              className="text-4xl md:text-5xl font-bold mb-5"
              style={{ fontFamily: 'Cormorant Garamond, serif' }}
            >
              {isRTL ? 'رؤى وأدلة ونصائح خبراء' : 'Insights, Guides & Expert Advice'}
            </h1>
            <p className="text-white/75 text-lg max-w-2xl mx-auto">
              {isRTL
                ? 'ابقَ على اطلاع بمقالات صحة الأسنان المستندة إلى الأدلة من أطبائنا المتخصصين.'
                : 'Stay informed with evidence-based dental health articles written by our specialist doctors.'}
            </p>
          </div>
        </section>

        {/* Posts */}
        <section className="py-16 bg-dental-surface">
          <div className="max-w-7xl mx-auto px-4">

            {/* Featured post */}
            {featured && (
              <Link
                href={href(`/blog/${featured.id}`)}
                className="group block bg-white rounded-3xl overflow-hidden border border-gray-100
                           shadow-card hover:shadow-card-hover transition-all mb-10"
              >
                <div className={`grid md:grid-cols-2 ${isRTL ? 'md:flex-row-reverse' : ''}`}>
                  <div className="relative h-64 md:h-auto overflow-hidden">
                    {featured.image ? (
                      <Image
                        src={imageUrl(featured.image)}
                        alt={featured.title}
                        fill
                        className="object-cover group-hover:scale-105 transition-transform duration-500"
                        sizes="50vw"
                      />
                    ) : (
                      <div className="absolute inset-0 bg-soft-blue flex items-center justify-center text-6xl">📝</div>
                    )}
                  </div>
                  <div className={`p-8 flex flex-col justify-center ${isRTL ? 'text-right' : ''}`}>
                    <span className="inline-block bg-soft-blue text-primary text-xs font-bold px-3 py-1 rounded-full mb-4 w-fit">
                      {isRTL ? 'مقال مميز' : 'Featured'}
                    </span>
                    <h2
                      className="text-2xl font-bold text-deep-blue mb-3 group-hover:text-primary transition-colors"
                      style={{ fontFamily: 'Cormorant Garamond, serif' }}
                    >
                      {featured.title}
                    </h2>
                    <p className="text-gray-500 text-sm leading-relaxed mb-4 line-clamp-3">
                      {truncate(featured.description, 180)}
                    </p>
                    <div className={`flex items-center justify-between text-xs text-gray-400 ${isRTL ? 'flex-row-reverse' : ''}`}>
                      <span>{formatDate(featured.created_at, 'dd MMM yyyy', locale)}</span>
                      {featured.views > 0 && (
                        <span className="flex items-center gap-1"><Eye size={11} /> {featured.views}</span>
                      )}
                    </div>
                  </div>
                </div>
              </Link>
            )}

            {/* Rest grid */}
            {rest.length > 0 && (
              <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                {rest.map((post) => (
                  <Link
                    key={post.id}
                    href={href(`/blog/${post.id}`)}
                    className="group bg-white rounded-2xl overflow-hidden border border-gray-100
                               shadow-card hover:shadow-card-hover transition-all hover:-translate-y-1"
                  >
                    <div className="relative h-48 overflow-hidden bg-soft-blue">
                      {post.image ? (
                        <Image
                          src={imageUrl(post.image)}
                          alt={post.title}
                          fill
                          className="object-cover group-hover:scale-105 transition-transform duration-500"
                          sizes="(max-width: 768px) 100vw, 33vw"
                        />
                      ) : (
                        <div className="absolute inset-0 flex items-center justify-center text-4xl">📝</div>
                      )}
                    </div>
                    <div className={`p-5 ${isRTL ? 'text-right' : ''}`}>
                      <div className={`flex items-center gap-3 text-xs text-gray-400 mb-3 ${isRTL ? 'flex-row-reverse' : ''}`}>
                        <span className="flex items-center gap-1">
                          <Clock size={11} /> {formatDate(post.created_at, 'dd MMM yyyy', locale)}
                        </span>
                        {post.views > 0 && (
                          <span className="flex items-center gap-1"><Eye size={11} /> {post.views}</span>
                        )}
                      </div>
                      <h3
                        className="font-bold text-deep-blue text-base mb-2 line-clamp-2 group-hover:text-primary transition-colors"
                        style={{ fontFamily: 'Cormorant Garamond, serif' }}
                      >
                        {post.title}
                      </h3>
                      <p className="text-gray-500 text-xs leading-relaxed line-clamp-2">
                        {truncate(post.description, 100)}
                      </p>
                    </div>
                  </Link>
                ))}
              </div>
            )}

            {posts.length === 0 && (
              <div className="text-center py-20 text-gray-400">
                <p>{isRTL ? 'لا توجد مقالات بعد' : 'No articles yet'}</p>
              </div>
            )}
          </div>
        </section>
      </div>
    </PublicLayout>
  );
}
