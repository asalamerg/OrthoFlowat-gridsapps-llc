import Link from 'next/link';

export default function NotFound() {
  return (
    <div className="min-h-screen bg-dental-surface flex items-center justify-center px-4">
      <div className="text-center max-w-md">
        <div
          className="text-8xl font-bold text-primary/20 mb-6 leading-none"
          style={{ fontFamily: 'Cormorant Garamond, serif' }}
        >
          404
        </div>
        <div className="text-4xl mb-4">🦷</div>
        <h1
          className="text-2xl font-bold text-deep-blue mb-3"
          style={{ fontFamily: 'Cormorant Garamond, serif' }}
        >
          Page Not Found
        </h1>
        <p className="text-gray-500 text-sm mb-8 leading-relaxed">
          The page you're looking for doesn't exist or has been moved.
          Let's get you back on track.
        </p>
        <div className="flex gap-3 justify-center">
          <Link
            href="/"
            className="bg-primary hover:bg-primary-700 text-white font-semibold
                       px-6 py-3 rounded-xl transition-colors text-sm"
          >
            Go Home
          </Link>
          <Link
            href="/booking"
            className="border border-primary text-primary hover:bg-soft-blue font-semibold
                       px-6 py-3 rounded-xl transition-colors text-sm"
          >
            Book Appointment
          </Link>
        </div>
      </div>
    </div>
  );
}
