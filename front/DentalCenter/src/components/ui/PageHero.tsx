import { cn } from '@/lib/utils';

interface PageHeroProps {
  tagline?:    string;
  title:       string;
  subtitle?:   string;
  variant?:    'deep' | 'primary' | 'gradient';
  dotPattern?: boolean;
  children?:   React.ReactNode;
  className?:  string;
  align?:      'left' | 'center';
}

export function PageHero({
  tagline,
  title,
  subtitle,
  variant    = 'deep',
  dotPattern = true,
  children,
  className,
  align      = 'center',
}: PageHeroProps) {
  const bg = {
    deep:     'bg-gradient-to-br from-[#17324D] via-[#0e406e] to-[#0D5C9F]',
    primary:  'bg-gradient-to-r from-primary-600 to-sky-blue',
    gradient: 'bg-gradient-to-br from-[#17324D] to-primary',
  }[variant];

  return (
    <section className={cn('py-20 text-white relative overflow-hidden', bg, className)}>
      {dotPattern && (
        <div
          className="absolute inset-0 opacity-[0.06]"
          style={{
            backgroundImage:  'radial-gradient(circle, rgba(255,255,255,0.9) 1px, transparent 1px)',
            backgroundSize:   '36px 36px',
          }}
        />
      )}
      <div className={cn(
        'max-w-7xl mx-auto px-4 relative z-10',
        align === 'center' ? 'text-center' : ''
      )}>
        {tagline && (
          <span className="inline-block text-xs font-semibold tracking-widest uppercase
                           bg-white/15 text-white px-4 py-1.5 rounded-full mb-5 border border-white/20">
            {tagline}
          </span>
        )}
        <h1
          className="text-4xl md:text-5xl font-bold mb-5 leading-tight"
          style={{ fontFamily: 'Cormorant Garamond, serif' }}
        >
          {title}
        </h1>
        {subtitle && (
          <p className={cn(
            'text-white/75 text-lg leading-relaxed',
            align === 'center' ? 'max-w-2xl mx-auto' : 'max-w-xl'
          )}>
            {subtitle}
          </p>
        )}
        {children}
      </div>
      {/* Gold accent line at bottom */}
      <div className="absolute bottom-0 left-1/2 -translate-x-1/2 w-20 h-1 bg-gold rounded-full opacity-60" />
    </section>
  );
}
