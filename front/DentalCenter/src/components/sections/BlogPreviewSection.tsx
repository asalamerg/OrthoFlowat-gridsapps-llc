'use client';

import Link from 'next/link';
import Image from 'next/image';
import { useLocale } from 'next-intl';
import { motion } from 'framer-motion';
import { ArrowRight, ArrowLeft, Clock, Eye } from 'lucide-react';
import { cn, imageUrl, formatDate, truncate } from '@/lib/utils';
import type { Blog } from '@/types';

const stagger = { hidden: {}, visible: { transition: { staggerChildren: 0.1 } } };
const fadeInUp = {
  hidden:  { opacity: 0, y: 24 },
  visible: { opacity: 1, y: 0, transition: { duration: 0.5 } },
};

export default function BlogPreviewSection({ posts }: { posts: Blog[] }) {
  const locale = useLocale();
  const isRTL  = locale === 'ar';
  const href   = (p: string) => isRTL ? `/ar${p}` : p;

  if (!posts.length) return null;

  const displayed = posts.slice(0, 3);

  return (
    <section className="py-20 md:py-28 bg-dental-surface">
      <div className="max-w-7xl mx-auto px-4">

        {/* Header */}
        <motion.div
          initial={{ opacity: 0, y: 20 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true }}
          className="text-center mb-14"
        >
          <span className="inline-block text-xs font-semibold tracking-widest uppercase
                           bg-soft-blue text-primary px-4 py-1.5 rounded-full mb-5">
            {isRTL ? 'مدونتنا' : 'Our Blog'}
          </span>
          <h2
            className="text-3xl md:text-4xl lg:text-5xl font-bold text-deep-blue mb-5"
            style={{ fontFamily: 'Cormorant Garamond, serif' }}
          >
            {isRTL ? 'أحدث المقالات والنصائح' : 'Latest Articles & Tips'}
          </h2>
          <div className="w-14 h-1 bg-primary rounded-full mx-auto mt-4" />
        </motion.div>

        {/* Posts grid */}
        <motion.div
          initial="hidden"
          whileInView="visible"
          viewport={{ once: true }}
          variants={stagger}
          className="grid grid-cols-1 md:grid-cols-3 gap-6"
        >
          {displayed.map((post) => (
            <motion.div key={post.id} variants={fadeInUp}>
              <Link
                href={href(`/blog/${post.id}`)}
                className="group block bg-white rounded-2xl shadow-card hover:shadow-card-hover
                           transition-all duration-300 hover:-translate-y-1 overflow-hidden"
              >
                {/* Image */}
                <div className="relative h-48 bg-soft-blue overflow-hidden">
                  {post.image ? (
                    <Image
                      src={imageUrl(post.image)}
                      alt={post.title}
                      fill
                      className="object-cover group-hover:scale-105 transition-transform duration-500"
                      sizes="(max-width: 768px) 100vw, 33vw"
                    />
                  ) : (
                    <div className="absolute inset-0 flex items-center justify-center">
                      <span className="text-5xl">📝</span>
                    </div>
                  )}
                </div>

                {/* Content */}
                <div className="p-5">
                  <div className={cn(
                    'flex items-center gap-3 text-xs text-gray-400 mb-3',
                    isRTL && 'flex-row-reverse'
                  )}>
                    <span className="flex items-center gap-1">
                      <Clock size={11} />
                      {formatDate(post.created_at, 'dd MMM yyyy', locale)}
                    </span>
                    {post.views > 0 && (
                      <span className="flex items-center gap-1">
                        <Eye size={11} />
                        {post.views}
                      </span>
                    )}
                  </div>

                  <h3 className={cn(
                    'font-bold text-deep-blue text-base mb-2 leading-snug line-clamp-2',
                    'group-hover:text-primary transition-colors',
                    isRTL && 'text-right'
                  )}>
                    {post.title}
                  </h3>

                  <p className={cn(
                    'text-gray-500 text-sm leading-relaxed line-clamp-2',
                    isRTL && 'text-right'
                  )}>
                    {truncate(post.description, 100)}
                  </p>

                  <div className={cn(
                    'mt-4 flex items-center gap-2 text-primary font-semibold text-sm',
                    'group-hover:gap-3 transition-all',
                    isRTL && 'flex-row-reverse'
                  )}>
                    <span>{isRTL ? 'اقرأ المزيد' : 'Read More'}</span>
                    {isRTL
                      ? <ArrowLeft size={14} className="group-hover:-translate-x-1 transition-transform" />
                      : <ArrowRight size={14} className="group-hover:translate-x-1 transition-transform" />
                    }
                  </div>
                </div>
              </Link>
            </motion.div>
          ))}
        </motion.div>

        {/* View all */}
        <div className="text-center mt-12">
          <Link
            href={href('/blog')}
            className="inline-flex items-center gap-2 border-2 border-primary text-primary
                       hover:bg-primary hover:text-white font-semibold px-8 py-3.5 rounded-xl
                       transition-all duration-200"
          >
            {isRTL ? 'عرض جميع المقالات' : 'View All Articles'}
            {isRTL ? <ArrowLeft size={16} /> : <ArrowRight size={16} />}
          </Link>
        </div>

      </div>
    </section>
  );
}
