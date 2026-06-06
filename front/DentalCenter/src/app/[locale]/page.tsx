import type { Metadata } from "next";
import { getTranslations } from "next-intl/server";
import {
  getSliders,
  getServices,
  getDoctors,
  getFeaturedTestimonials,
  getBeforeAfters,
  getBlogs,
  getSettings,
} from "@/lib/api";
import PublicLayout from "@/components/layout/PublicLayout";
import HeroSection from "@/components/sections/HeroSection";
import ServicesSection from "@/components/sections/ServicesSection";
import DoctorsSection from "@/components/sections/DoctorsSection";
import TestimonialsSection from "@/components/sections/TestimonialsSection";
import BeforeAfterSection from "@/components/sections/BeforeAfterSection";
import BookingCTASection from "@/components/sections/BookingCTASection";
import BlogPreviewSection from "@/components/sections/BlogPreviewSection";

export async function generateMetadata({
  params: { locale },
}: {
  params: { locale: string };
}): Promise<Metadata> {
  const t = await getTranslations({ locale, namespace: "hero" });
  return {
    title: "Dental Center — " + t("tagline"),
    description: t("subheadline"),
  };
}

// Fetch all home page data in parallel, handle errors gracefully
async function fetchHomeData() {
  const settled = await Promise.allSettled([
    getSettings(), // 0
    getSliders(), // 1
    getServices(), // 2
    getDoctors(), // 3
    getFeaturedTestimonials(), // 4
    getBeforeAfters(), // 5
    getBlogs({ page: 1 }), // 6
  ]);

  const extract = (r: PromiseSettledResult<any>, path: string[]): any[] => {
    if (r.status === "rejected") return [];
    let val = r.value?.data;
    for (const key of path) val = val?.[key];
    return Array.isArray(val) ? val : (val?.data ?? []);
  };

  const settings: Record<string, string> =
    settled[0].status === "fulfilled"
      ? (settled[0].value?.data?.data ?? {})
      : {};

  return {
    settings,
    sliders: extract(settled[1], ["data"]),
    services: extract(settled[2], ["data"]),
    doctors: extract(settled[3], ["data"]),
    testimonials: extract(settled[4], ["data"]),
    beforeAfters: extract(settled[5], ["data"]),
    blogs: extract(settled[6], ["data", "data"]),
  };
}

export default async function HomePage() {
  const {
    settings,
    sliders,
    services,
    doctors,
    testimonials,
    beforeAfters,
    blogs,
  } = await fetchHomeData();

  return (
    <PublicLayout>
      {/* 1 — Hero slider */}
      <HeroSection sliders={sliders} />

      {/* 2 — Services grid */}
      <ServicesSection services={services} />

      {/* 3 — Doctors */}
      <DoctorsSection doctors={doctors} />

      {/* 4 — Before & After */}
      <BeforeAfterSection cases={beforeAfters} />

      {/* 5 — Testimonials */}
      <TestimonialsSection testimonials={testimonials} />

      {/* 6 — Blog preview */}
      <BlogPreviewSection posts={blogs} />

      {/* 7 — Booking CTA */}
      <BookingCTASection whatsapp={settings?.whatsapp || settings?.phone} />
    </PublicLayout>
  );
}
