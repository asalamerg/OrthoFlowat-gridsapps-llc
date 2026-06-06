import Link from 'next/link';
import { cn } from '@/lib/utils';

interface EmptyStateProps {
  icon?:    string;
  title:    string;
  message?: string;
  href?:    string;
  action?:  string;
  className?: string;
}

export function EmptyState({
  icon    = '📋',
  title,
  message,
  href,
  action,
  className,
}: EmptyStateProps) {
  return (
    <div className={cn('text-center py-14', className)}>
      <div className="text-5xl mb-4 opacity-40">{icon}</div>
      <h3 className="font-bold text-dark-text text-lg mb-2">{title}</h3>
      {message && (
        <p className="text-gray-400 text-sm max-w-xs mx-auto leading-relaxed">{message}</p>
      )}
      {href && action && (
        <Link
          href={href}
          className="mt-5 inline-block bg-primary text-white font-semibold
                     px-6 py-2.5 rounded-xl text-sm hover:bg-primary-700 transition-colors"
        >
          {action}
        </Link>
      )}
    </div>
  );
}
