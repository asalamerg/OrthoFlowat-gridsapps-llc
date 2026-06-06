'use client';

import { useEffect } from 'react';
import Link from 'next/link';

export default function Error({
  error,
  reset,
}: {
  error: Error & { digest?: string };
  reset: () => void;
}) {
  useEffect(() => {
    console.error(error);
  }, [error]);

  return (
    <div className="min-h-screen bg-dental-surface flex items-center justify-center px-4">
      <div className="text-center max-w-md">
        <div className="text-5xl mb-4">⚠️</div>
        <h1
          className="text-2xl font-bold text-deep-blue mb-3"
          style={{ fontFamily: 'Cormorant Garamond, serif' }}
        >
          Something Went Wrong
        </h1>
        <p className="text-gray-500 text-sm mb-8 leading-relaxed">
          We encountered an unexpected error. Our team has been notified.
          Please try again or contact us if the problem persists.
        </p>
        <div className="flex gap-3 justify-center">
          <button
            onClick={reset}
            className="bg-primary hover:bg-primary-700 text-white font-semibold
                       px-6 py-3 rounded-xl transition-colors text-sm"
          >
            Try Again
          </button>
          <Link
            href="/"
            className="border border-gray-200 text-gray-600 hover:bg-gray-50 font-semibold
                       px-6 py-3 rounded-xl transition-colors text-sm"
          >
            Go Home
          </Link>
        </div>
      </div>
    </div>
  );
}
