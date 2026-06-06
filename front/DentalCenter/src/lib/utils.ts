import { clsx, type ClassValue } from 'clsx';
import { twMerge } from 'tailwind-merge';
import { format, parseISO } from 'date-fns';
import { ar, enUS } from 'date-fns/locale';

// ── Class merger ──────────────────────────────────────────────────────────
export function cn(...inputs: ClassValue[]) {
  return twMerge(clsx(inputs));
}

// ── Currency formatter ────────────────────────────────────────────────────
export function formatCurrency(
  amount: number,
  currency = 'ILS',
  locale   = 'en'
): string {
  if (currency === 'ILS') {
    return locale === 'ar'
      ? `${amount.toFixed(2)} ₪`
      : `₪${amount.toFixed(2)}`;
  }
  return new Intl.NumberFormat(locale === 'ar' ? 'ar-PS' : 'en-US', {
    style:    'currency',
    currency,
  }).format(amount);
}

// ── Date formatter ────────────────────────────────────────────────────────
export function formatDate(
  date:    string | Date,
  pattern  = 'dd MMM yyyy',
  locale   = 'en'
): string {
  try {
    const d         = typeof date === 'string' ? parseISO(date) : date;
    const dateFnsLocale = locale === 'ar' ? ar : enUS;
    return format(d, pattern, { locale: dateFnsLocale });
  } catch {
    return String(date);
  }
}

// ── Time formatter ─────────────────────────────────────────────────────────
export function formatTime(time: string): string {
  // Convert "09:00" → "9:00 AM"
  const [h, m] = time.split(':').map(Number);
  const period = h >= 12 ? 'PM' : 'AM';
  const hour12 = h % 12 || 12;
  return `${hour12}:${String(m).padStart(2, '0')} ${period}`;
}

// ── RTL direction helper ──────────────────────────────────────────────────
export function isRTL(locale: string): boolean {
  return locale === 'ar';
}

export function dir(locale: string): 'rtl' | 'ltr' {
  return locale === 'ar' ? 'rtl' : 'ltr';
}

// ── Status color map ──────────────────────────────────────────────────────
export const statusColors: Record<string, string> = {
  pending:        'bg-amber-50  text-amber-800  border-amber-200',
  confirmed:      'bg-blue-50   text-blue-800   border-blue-200',
  completed:      'bg-green-50  text-green-800  border-green-200',
  cancelled:      'bg-red-50    text-red-800    border-red-200',
  no_show:        'bg-slate-50  text-slate-600  border-slate-200',
  rescheduled:    'bg-purple-50 text-purple-800 border-purple-200',
  draft:          'bg-slate-50  text-slate-600  border-slate-200',
  issued:         'bg-blue-50   text-blue-800   border-blue-200',
  partially_paid: 'bg-amber-50  text-amber-800  border-amber-200',
  paid:           'bg-green-50  text-green-800  border-green-200',
};

// ── Truncate text ─────────────────────────────────────────────────────────
export function truncate(str: string, length: number): string {
  if (str.length <= length) return str;
  return str.slice(0, length) + '…';
}

// ── WhatsApp link ─────────────────────────────────────────────────────────
export function whatsappLink(phone: string, message = ''): string {
  const cleaned = phone.replace(/\D/g, '');
  const encoded = encodeURIComponent(message);
  return `https://wa.me/${cleaned}${message ? `?text=${encoded}` : ''}`;
}

// ── Image URL builder ─────────────────────────────────────────────────────
export function imageUrl(path: string | null | undefined, fallback = '/images/placeholder.jpg'): string {
  if (!path) return fallback;
  if (path.startsWith('http')) return path;
  const base = process.env.NEXT_PUBLIC_STORAGE_URL || 'https://dentalcenter.gridsapps.com/storage';
  return `${base}/${path.replace(/^\//, '')}`;
}

// ── Generate calendar link ────────────────────────────────────────────────
export function googleCalendarLink(appointment: {
  date:       string;
  start_time: string;
  end_time:   string;
  doctor?:    { name: string };
  service?:   { title: string };
}): string {
  const dateStr = appointment.date.replace(/-/g, '');
  const startStr = (appointment.start_time || '09:00').replace(':', '') + '00';
  const endStr   = (appointment.end_time   || '10:00').replace(':', '') + '00';

  const title   = encodeURIComponent(`Dental Appointment — ${appointment.doctor?.name || ''}`);
  const details = encodeURIComponent(appointment.service?.title || 'Dental appointment');

  return `https://calendar.google.com/calendar/render?action=TEMPLATE&text=${title}&details=${details}&dates=${dateStr}T${startStr}/${dateStr}T${endStr}`;
}
