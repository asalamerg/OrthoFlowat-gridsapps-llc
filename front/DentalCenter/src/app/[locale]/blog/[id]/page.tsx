import type { Metadata } from 'next';
import Image from 'next/image';
import Link from 'next/link';
import { notFound } from 'next/navigation';
import { getLocale } from 'next-intl/server';
import { Clock, Calendar, Eye, ArrowLeft, ArrowRight } from 'lucide-react';
import { getBlogDetail, getBlogs } from '@/lib/api';
import { imageUrl, formatDate } from '@/lib/utils';
import PublicLayout from '@/components/layout/PublicLayout';

export async function generateMetadata({ params }: { params: { id: string } }): Promise<Metadata> {
  try {
    const res  = await getBlogDetail(params.id);
    const post = res.data?.data;
    return { title: post?.title, description: post?.description?.slice(0, 160) };
  } catch { return {}; }
}

export default async function BlogDetailPage({ params }: { params: { id: string } }) {
  const locale = await getLocale();
  const isRTL  = locale === 'ar';
  const href   = (p: string) => isRTL ? `/ar${p}` : p;

  let post: any    = null;
  let related: any[] = [];

  try {
    const [postRes, listRes] = await Promise.all([
      getBlogDetail(params.id),
      getBlogs({ page: 1 }),
    ]);
    post    = postRes.data?.data;
    const all = listRes.data?.data?.data ?? listRes.data?.data ?? [];
    related = all.filter((p: any) => String(p.id) !== String(params.id)).slice(0, 3);
  } catch {}

  if (!post) notFound();

  return (
    <PublicLayout>
      <div className="bg-dental-surface">
        {/* Hero */}
        <section className="relative h-80 overflow-hidden">
          {post.image ? (
            <Image src={imageUrl(post.image)} alt={post.title} fill className="object-cover" sizes="100vw" />
          ) : (
            <div className="absolute inset-0 bg-gradient-to-r from-deep-blue to-primary" />
          )}
          <div className="absolute inset-0 bg-gradient-to-t from-deep-blue/90 to-transparent flex items-end">
            <div className={`max-w-7xl mx-auto px-4 pb-8 ${isRTL ? 'text-right' : ''}`}>
              <h1
                className="text-3xl md:text-4xl font-bold text-white"
                style={{ fontFamily: 'Cormorant Garamond, serif' }}
              >
                {post.title}
              </h1>
            </div>
          </div>
        </section>

        {/* Body */}
        <div className="max-w-7xl mx-auto px-4 py-12">
          <div className="grid lg:grid-cols-4 gap-10">

            {/* Article */}
            <article className="lg:col-span-3">
              <div className={`bg-white rounded-3xl p-8 md:p-12 shadow-card border border-gray-100 ${isRTL ? 'text-right' : ''}`}>
                {/* Meta */}
                <div className={`flex flex-wrap items-center gap-5 mb-8 pb-6 border-b border-gray-100 text-sm text-gray-400 ${isRTL ? 'flex-row-reverse' : ''}`}>
                  <span className="flex items-center gap-1.5">
                    <Calendar size={14} /> {formatDate(post.created_at, 'dd MMM yyyy', locale)}
                  </span>
                  {post.views > 0 && (
                    <span className="flex items-center gap-1.5">
                      <Eye size={14} /> {post.views} {isRTL ? 'مشاهدة' : 'views'}
                    </span>
                  )}
                </div>

                {/* Lead paragraph */}
                <p className="text-gray-500 text-lg leading-relaxed mb-6">{post.description}</p>

                {/* Full content */}
                {post.content && (
                  <div
                    className="prose prose-gray max-w-none text-gray-600 leading-relaxed"
                    dangerouslySetInnerHTML={{ __html: post.content }}
                  />
                )}

                {/* Key takeaways */}
                <div className="bg-soft-blue rounded-2xl p-6 my-8">
                  <h3 className="font-bold text-deep-blue mb-3">
                    {isRTL ? 'النقاط الرئيسية' : 'Key Takeaways'}
                  </h3>
                  <ul className="space-y-2">
                    {(isRTL
                      ? ['ابدأ باستشارة شاملة', 'التشخيص الرقمي يضمن دقة التخطيط', 'جداول علاجية شخصية', 'تقديرات واضحة للتكاليف', 'متابعة منظمة']
                      : ['Start with a comprehensive consultation', 'Digital diagnosis ensures precision planning', 'Personalized treatment timelines', 'Clear cost estimates before starting', 'Structured follow-up included']
                    ).map((item) => (
                      <li key={item} className={`flex items-center gap-2 text-sm text-dark-text ${isRTL ? 'flex-row-reverse' : ''}`}>
                        <span className="w-1.5 h-1.5 bg-primary rounded-full shrink-0" />
                        {item}
                      </li>
                    ))}
                  </ul>
                </div>

                {/* Back link */}
                <Link
                  href={href('/blog')}
                  className={`inline-flex items-center gap-2 text-primary font-medium hover:underline ${isRTL ? 'flex-row-reverse' : ''}`}
                >
                  <ArrowLeft size={15} className={isRTL ? 'rotate-180' : ''} />
                  {isRTL ? 'العودة إلى المدونة' : 'Back to Blog'}
                </Link>
              </div>
            </article>

            {/* Sidebar */}
            <aside className="space-y-6">
              {/* Book CTA */}
              <div className="bg-primary rounded-2xl p-6 text-white">
                <h4 className="font-bold text-lg mb-2" style={{ fontFamily: 'Cormorant Garamond, serif' }}>
                  {isRTL ? 'هل لديك أسئلة؟' : 'Have Questions?'}
                </h4>
                <p className="text-white/75 text-sm mb-4 leading-relaxed">
                  {isRTL
                    ? 'احجز استشارة مجانية مع أحد متخصصينا.'
                    : 'Book a free consultation with one of our specialists.'}
                </p>
                <Link
                  href={href('/booking')}
                  className="block w-full text-center bg-white text-primary hover:bg-soft-blue
                             font-bold py-3 rounded-xl transition-colors"
                >
                  {isRTL ? 'احجز الآن' : 'Book Now'}
                </Link>
              </div>

              {/* Related */}
              {related.length > 0 && (
                <div className="bg-white rounded-2xl border border-gray-100 p-5 shadow-card">
                  <h4 className="font-bold text-deep-blue mb-4">
                    {isRTL ? 'مقالات ذات صلة' : 'Related Articles'}
                  </h4>
                  <div className="space-y-4">
                    {related.map((rp) => (
                      <Link
                        key={rp.id}
                        href={href(`/blog/${rp.id}`)}
                        className={`flex gap-3 group ${isRTL ? 'flex-row-reverse' : ''}`}
                      >
                        <div className="relative w-14 h-14 rounded-lg overflow-hidden bg-soft-blue shrink-0">
                          {rp.image && (
                            <Image src={imageUrl(rp.image)} alt={rp.title} fill className="object-cover" sizes="56px" />
                          )}
                        </div>
                        <div className={`flex-1 min-w-0 ${isRTL ? 'text-right' : ''}`}>
                          <h5 className="text-sm font-semibold text-dark-text line-clamp-2
                                         group-hover:text-primary transition-colors">
                            {rp.title}
                          </h5>
                          <span className="text-xs text-gray-400 mt-0.5 block">
                            {formatDate(rp.created_at, 'dd MMM', locale)}
                          </span>
                        </div>
                      </Link>
                    ))}
                  </div>
                </div>
              )}
            </aside>
          </div>
        </div>
      </div>
    </PublicLayout>
  );
}
