import type { Metadata } from "next";
import Image from "next/image";
import Link from "next/link";
import { getLocale } from "next-intl/server";
import { CheckCircle, Award, Users, Clock, Shield } from "lucide-react";
import { getSettings } from "@/lib/api";
import PublicLayout from "@/components/layout/PublicLayout";

export const metadata: Metadata = { title: "About Us" };

export default async function AboutPage() {
  const locale = await getLocale();
  const isRTL = locale === "ar";
  const href = (p: string) => (isRTL ? `/ar${p}` : p);

  let settings: Record<string, string> = {};
  try {
    const res = await getSettings();
    settings = res.data?.data ?? {};
  } catch {}

  const stats = [
    { value: "2010", label: isRTL ? "تأسست" : "Founded" },
    { value: "12K+", label: isRTL ? "مريض عولج" : "Patients Treated" },
    { value: "5", label: isRTL ? "أطباء متخصصون" : "Specialist Doctors" },
    { value: "15+", label: isRTL ? "سنة تميز" : "Years of Excellence" },
  ];

  const values = [
    {
      icon: "🎯",
      title_en: "Patient-First",
      title_ar: "المريض أولاً",
      text_en:
        "Every decision we make starts with one question: what is best for the patient?",
      text_ar: "كل قرار نتخذه يبدأ بسؤال واحد: ما هو الأفضل للمريض؟",
    },
    {
      icon: "🔬",
      title_en: "Clinical Excellence",
      title_ar: "التميز السريري",
      text_en:
        "We invest in the latest technology and ongoing education to deliver consistently outstanding outcomes.",
      text_ar: "نستثمر في أحدث التقنيات والتعليم المستمر لتحقيق نتائج متميزة.",
    },
    {
      icon: "💎",
      title_en: "Transparency",
      title_ar: "الشفافية",
      text_en: "Clear pricing, honest communication, and no surprises — ever.",
      text_ar: "أسعار واضحة وتواصل صادق وبدون مفاجآت — أبداً.",
    },
    {
      icon: "🤝",
      title_en: "Genuine Care",
      title_ar: "الرعاية الحقيقية",
      text_en:
        "We treat patients like family — with warmth, empathy, and real attention.",
      text_ar: "نعامل مرضانا كأسرة — بدفء وتعاطف واهتمام حقيقي.",
    },
  ];

  const certifications = [
    "JCI Accredited",
    "ISO 9001 Certified",
    "AACD Member",
    "ITI Fellow Doctors",
  ];

  return (
    <PublicLayout>
      <div>
        {/* ── Hero ── */}
        <section className="relative h-96 overflow-hidden">
          <Image
            src="https://images.unsplash.com/photo-1629909613654-28e377c37b09?w=1400&h=600&fit=crop"
            alt="Clinic"
            fill
            className="object-cover"
            sizes="100vw"
            priority
          />
          <div className="absolute inset-0 bg-gradient-to-r from-deep-blue/90 to-primary/70 flex items-center">
            <div
              className={`max-w-7xl mx-auto px-4 text-white ${isRTL ? "text-right" : ""}`}
            >
              <span
                className="inline-block bg-white/20 text-white text-xs font-semibold tracking-widest uppercase
                               px-4 py-1.5 rounded-full border border-white/20 mb-4"
              >
                {isRTL ? "من نحن" : "About Us"}
              </span>
              <h1
                className="text-4xl md:text-5xl font-bold mb-4"
                style={{ fontFamily: "Cormorant Garamond, serif" }}
              >
                {isRTL ? "قصتنا في التميز" : "Our Story of Excellence"}
              </h1>
              <p className="text-white/80 text-lg max-w-xl leading-relaxed">
                {isRTL
                  ? "عقد ونصف من تحويل الابتسامات وبناء الثقة وإعادة تعريف رعاية الأسنان المتميزة."
                  : "A decade and a half of transforming smiles, building confidence, and redefining what premium dental care looks like."}
              </p>
            </div>
          </div>
        </section>

        {/* ── Story ── */}
        <section className="py-16 bg-white">
          <div className="max-w-7xl mx-auto px-4">
            <div
              className={`grid lg:grid-cols-2 gap-16 items-center ${isRTL ? "lg:flex-row-reverse" : ""}`}
            >
              <div className={isRTL ? "text-right" : ""}>
                <span className="inline-block bg-soft-blue text-primary text-xs font-bold px-3 py-1 rounded-full mb-4">
                  {isRTL ? "قصتنا" : "Our Story"}
                </span>
                <h2
                  className="text-3xl font-bold text-deep-blue mb-6"
                  style={{ fontFamily: "Cormorant Garamond, serif" }}
                >
                  {isRTL
                    ? "بُنيت على شغف الابتسامات المثالية"
                    : "Built on a Passion for Perfect Smiles"}
                </h2>
                <p className="text-gray-500 leading-relaxed mb-4">
                  {isRTL
                    ? `تأسس ${settings.app_name || "مركز الأسنان"} برؤية واحدة: إنشاء مركز أسنان يضع معياراً جديداً لتجربة المرضى والتميز السريري والنتائج الدائمة.`
                    : `${settings.app_name || "Dental Center"} was founded with a singular vision: to create a dental center that would set a new standard for patient experience, clinical excellence, and lasting results.`}
                </p>
                <p className="text-gray-500 leading-relaxed mb-8">
                  {isRTL
                    ? "على مدار أكثر من عقد، نمونا لنصبح مركز أسنان متعدد التخصصات يعالج مرضى من فلسطين والمنطقة. كل ترقية وكل تقنية جديدة وكل متخصص أضفناه كان مدفوعاً بهدف واحد: منحك أفضل نتيجة ممكنة."
                    : "Over a decade, we've grown into a full multi-specialty dental center serving patients across Palestine and the region. Every upgrade, every new technology, every specialist we've added has been driven by one goal: giving you the best possible outcome."}
                </p>
                {/* Stat row */}
                <div className="grid grid-cols-4 gap-4">
                  {stats.map((s) => (
                    <div
                      key={s.label}
                      className={`text-center p-3 bg-dental-surface rounded-xl ${isRTL ? "" : ""}`}
                    >
                      <div className="text-xl font-bold text-primary">
                        {s.value}
                      </div>
                      <div className="text-[10px] text-gray-400 mt-0.5 font-medium">
                        {s.label}
                      </div>
                    </div>
                  ))}
                </div>
              </div>
              <div>
                <Image
                  src="https://images.unsplash.com/photo-1582750433449-648ed127bb54?w=600&h=500&fit=crop"
                  alt="Clinic interior"
                  width={600}
                  height={500}
                  className="w-full h-96 object-cover rounded-3xl shadow-xl"
                />
              </div>
            </div>
          </div>
        </section>

        {/* ── Values ── */}
        <section className="py-16 bg-dental-surface">
          <div className="max-w-7xl mx-auto px-4">
            <div className="text-center mb-12">
              <h2
                className="text-3xl font-bold text-deep-blue"
                style={{ fontFamily: "Cormorant Garamond, serif" }}
              >
                {isRTL ? "قيمنا الأساسية" : "Our Core Values"}
              </h2>
              <div className="w-14 h-1 bg-primary rounded-full mx-auto mt-4" />
            </div>
            <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
              {values.map((v) => (
                <div
                  key={v.title_en}
                  className="bg-white rounded-2xl p-6 border border-gray-100 shadow-card"
                >
                  <div className="text-4xl mb-4">{v.icon}</div>
                  <h3 className="font-bold text-deep-blue text-lg mb-2">
                    {isRTL ? v.title_ar : v.title_en}
                  </h3>
                  <p
                    className={`text-gray-500 text-sm leading-relaxed ${isRTL ? "text-right" : ""}`}
                  >
                    {isRTL ? v.text_ar : v.text_en}
                  </p>
                </div>
              ))}
            </div>
          </div>
        </section>

        {/* ── Certifications ── */}
        <section className="py-14 bg-white">
          <div className="max-w-7xl mx-auto px-4 text-center">
            <h3 className="text-xl font-bold text-deep-blue mb-8">
              {isRTL
                ? "اعتماداتنا وشهاداتنا"
                : "Our Accreditations & Certifications"}
            </h3>
            <div
              className={`flex flex-wrap items-center justify-center gap-4 ${isRTL ? "flex-row-reverse" : ""}`}
            >
              {certifications.map((cert) => (
                <div
                  key={cert}
                  className="flex items-center gap-2 bg-dental-surface border border-gray-200 rounded-full px-5 py-2.5"
                >
                  <Award size={15} className="text-gold" />
                  <span className="text-sm font-semibold text-dark-text">
                    {cert}
                  </span>
                </div>
              ))}
            </div>
          </div>
        </section>

        {/* ── CTA ── */}
        <section className="py-16 bg-deep-blue text-white text-center">
          <div className="max-w-7xl mx-auto px-4">
            <h2
              className="text-3xl font-bold mb-4"
              style={{ fontFamily: "Cormorant Garamond, serif" }}
            >
              {isRTL
                ? "هل أنت مستعد لتجربة الفرق؟"
                : "Ready to Experience the Difference?"}
            </h2>
            <p className="text-white/70 mb-8 max-w-lg mx-auto">
              {isRTL
                ? "احجز استشارتك المجانية اليوم."
                : "Book your free consultation today."}
            </p>
            <Link
              href={href("/booking")}
              className="inline-block bg-primary hover:bg-sky-blue text-white font-bold
                         px-12 py-4 rounded-2xl transition-colors shadow-primary"
            >
              {isRTL ? "احجز الآن" : "Book Your Appointment"}
            </Link>
          </div>
        </section>
      </div>
    </PublicLayout>
  );
}
