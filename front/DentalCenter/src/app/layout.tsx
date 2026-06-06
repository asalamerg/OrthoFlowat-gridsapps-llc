import type { Metadata } from 'next';

export const metadata: Metadata = {
  title:       'Dental Center',
  description: 'World-class dental care',
};

// Root layout — minimal, just wraps the locale layout
export default function RootLayout({
  children,
}: {
  children: React.ReactNode;
}) {
  return children;
}
