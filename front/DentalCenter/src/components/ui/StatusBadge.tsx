import { cn } from '@/lib/utils';

const STATUS_STYLES: Record<string, string> = {
  // Appointment statuses
  pending:        'bg-amber-50  text-amber-800  border-amber-200',
  confirmed:      'bg-blue-50   text-blue-800   border-blue-200',
  completed:      'bg-green-50  text-green-800  border-green-200',
  cancelled:      'bg-red-50    text-red-800    border-red-200',
  no_show:        'bg-slate-50  text-slate-600  border-slate-200',
  rescheduled:    'bg-purple-50 text-purple-800 border-purple-200',
  // Invoice statuses
  draft:          'bg-slate-50  text-slate-500  border-slate-200',
  issued:         'bg-blue-50   text-blue-800   border-blue-200',
  partially_paid: 'bg-amber-50  text-amber-800  border-amber-200',
  paid:           'bg-green-50  text-green-800  border-green-200',
};

const STATUS_DOTS: Record<string, string> = {
  pending:        'bg-amber-400',
  confirmed:      'bg-blue-500',
  completed:      'bg-green-500',
  cancelled:      'bg-red-500',
  no_show:        'bg-slate-400',
  rescheduled:    'bg-purple-500',
  draft:          'bg-slate-400',
  issued:         'bg-blue-500',
  partially_paid: 'bg-amber-400',
  paid:           'bg-green-500',
};

interface StatusBadgeProps {
  status: string;
  label:  string;
  className?: string;
  showDot?: boolean;
}

export function StatusBadge({ status, label, className, showDot = true }: StatusBadgeProps) {
  const style = STATUS_STYLES[status] || 'bg-gray-50 text-gray-600 border-gray-200';
  const dot   = STATUS_DOTS[status]   || 'bg-gray-400';

  return (
    <span className={cn(
      'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border',
      style,
      className
    )}>
      {showDot && <span className={cn('w-1.5 h-1.5 rounded-full', dot)} />}
      {label}
    </span>
  );
}
