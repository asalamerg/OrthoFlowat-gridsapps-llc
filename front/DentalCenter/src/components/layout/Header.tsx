"use client";

import { useState, useEffect } from "react";
import Link from "next/link";
import { usePathname } from "next/navigation";
import { useTranslations, useLocale } from "next-intl";
import { motion, AnimatePresence } from "framer-motion";
import {
  Menu,
  X,
  Phone,
  MessageCircle,
  ChevronDown,
  User,
  Globe,
} from "lucide-react";
import { useAuth } from "@/lib/auth-context";
import { cn } from "@/lib/utils";

export default function Header({
  settings,
}: {
  settings?: Record<string, string>;
}) {
  const t = useTranslations("nav");
  const locale = useLocale();
  const pathname = usePathname();
  const { isLoggedIn } = useAuth();

  const [scrolled, setScrolled] = useState(false);
  const [mobileOpen, setMobileOpen] = useState(false);
  const [activeDropdown, setActiveDropdown] = useState<string | null>(null);

  const isRTL = locale === "ar";
  const altLocale = isRTL ? "en" : "ar";
  const phone = settings?.phone || "+970-2-XXX-XXXX";
  const whatsapp = settings?.whatsapp || phone;
  const clinicName = settings?.app_name || "Dental Center";

  // Locale-prefixed href helper
  const href = (path: string) => (isRTL ? `/ar${path}` : path);

  const patientPortalLinks = [
    { label: t("portalDashboard"), path: "/orthoflow" },
    { label: t("portalJourney"), path: "/orthoflow/journey" },
    { label: t("portalProgress"), path: "/orthoflow#progress" },
    { label: t("portalAppointments"), path: "/orthoflow/book" },
    { label: t("portalRewards"), path: "/patient-portal/rewards" },
    { label: t("portalTreatmentPlan"), path: "/orthoflow/journey" },
    { label: t("portalDocuments"), path: "/patient-portal/invoices" },
    { label: t("portalDoctorTeam"), path: "/orthoflow/doctor" },
  ];

  const navLinks = [
    { label: t("home"), path: "/" },
    { label: t("services"), path: "/services" },
    { label: t("doctors"), path: "/doctors" },
    {
      label: isRTL ? "محاكاة الابتسامة" : "😁 Smile Sim",
      path: "/smile-simulation",
    },
    { label: t("blog"), path: "/blog" },
    { label: t("about"), path: "/about" },
    { label: t("contact"), path: "/contact" },
  ];

  const isOrthoFlowActive =
    pathname === href("/orthoflow") ||
    pathname.startsWith(href("/orthoflow/")) ||
    pathname.startsWith(href("/patient-portal"));

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 20);
    window.addEventListener("scroll", onScroll);
    return () => window.removeEventListener("scroll", onScroll);
  }, []);

  useEffect(() => {
    setMobileOpen(false);
  }, [pathname]);

  return (
    <>
      {/* ── Top Bar ──────────────────────────────────────────────────────── */}
      <div className="bg-deep-blue text-white py-2 px-4 hidden md:block">
        <div className="max-w-7xl mx-auto flex items-center justify-between text-sm">
          <div
            className={cn(
              "flex items-center gap-6",
              isRTL && "flex-row-reverse",
            )}
          >
            <a
              href={`tel:${phone}`}
              className="flex items-center gap-2 hover:text-gold transition-colors"
            >
              <Phone size={13} />
              <span>{phone}</span>
            </a>
            <a
              href={`https://wa.me/${whatsapp.replace(/\D/g, "")}`}
              target="_blank"
              rel="noreferrer"
              className="flex items-center gap-2 hover:text-gold transition-colors"
            >
              <MessageCircle size={13} />
              <span>{t("contact")}</span>
            </a>
          </div>
          <div
            className={cn(
              "flex items-center gap-4",
              isRTL && "flex-row-reverse",
            )}
          >
            {/* Locale switcher */}
            <Link
              href={pathname.replace(
                `/${locale}`,
                altLocale === "en" ? "" : `/${altLocale}`,
              )}
              className="flex items-center gap-1 hover:text-gold transition-colors text-white/70"
            >
              <Globe size={13} />
              <span>{altLocale === "ar" ? "عربي" : "EN"}</span>
            </Link>
            {/* Patient portal */}
            <Link
              href={href("/patient-portal")}
              className="flex items-center gap-1 hover:text-gold transition-colors"
            >
              <User size={13} />
              <span>{isLoggedIn ? t("myPortal") : t("login")}</span>
            </Link>
          </div>
        </div>
      </div>

      {/* ── Main Header ───────────────────────────────────────────────────── */}
      <header
        className={cn(
          "sticky top-0 z-50 transition-all duration-300",
          scrolled
            ? "bg-white shadow-lg shadow-black/[0.07]"
            : "bg-white/96 backdrop-blur-md border-b border-transparent",
        )}
      >
        <div className="max-w-7xl mx-auto px-4">
          <div
            className={cn(
              "flex items-center justify-between h-16 md:h-20",
              isRTL && "flex-row-reverse",
            )}
          >
            {/* Logo */}
            <Link href={href("/")} className="flex items-center gap-3">
              <div className="w-10 h-10 bg-primary rounded-xl flex items-center justify-center shadow-md">
                <span
                  className="text-white font-bold text-xl"
                  style={{ fontFamily: "Cormorant Garamond, serif" }}
                >
                  D
                </span>
              </div>
              <div>
                <div
                  className="font-bold text-deep-blue text-lg leading-tight"
                  style={{ fontFamily: "Cormorant Garamond, serif" }}
                >
                  {clinicName}
                </div>
                <div className="text-[10px] text-muted-foreground tracking-wider uppercase">
                  {isRTL ? "مركز طب الأسنان" : "Premium Dental Center"}
                </div>
              </div>
            </Link>

            {/* Desktop Nav */}
            <nav
              className={cn(
                "hidden lg:flex items-center gap-1",
                isRTL && "flex-row-reverse",
              )}
            >
              {navLinks.slice(0, 4).map((link) => {
                const isActive =
                  pathname === href(link.path) ||
                  (link.path !== "/" && pathname.startsWith(href(link.path)));

                return (
                  <Link
                    key={link.path}
                    href={href(link.path)}
                    className={cn(
                      "px-3 py-2 text-sm font-medium rounded-lg transition-colors",
                      isActive
                        ? "text-primary bg-soft-blue"
                        : "text-dark-text hover:text-primary hover:bg-soft-blue",
                    )}
                  >
                    {link.label}
                  </Link>
                );
              })}

              {/* Patient Portal dropdown */}
              <div
                className="relative"
                onMouseEnter={() => setActiveDropdown("patientPortal")}
                onMouseLeave={() => setActiveDropdown(null)}
              >
                <button
                  type="button"
                  className={cn(
                    "flex items-center gap-1 px-3 py-2 text-sm font-medium rounded-lg transition-colors",
                    isOrthoFlowActive
                      ? "text-primary bg-soft-blue"
                      : "text-dark-text hover:text-primary hover:bg-soft-blue",
                    isRTL && "flex-row-reverse",
                  )}
                  aria-expanded={activeDropdown === "patientPortal"}
                  aria-haspopup="true"
                >
                  {t("orthoflow")}
                  <ChevronDown
                    size={14}
                    className={cn(
                      "transition-transform",
                      activeDropdown === "patientPortal" && "rotate-180",
                    )}
                  />
                </button>
                <AnimatePresence>
                  {activeDropdown === "patientPortal" && (
                    <motion.div
                      initial={{ opacity: 0, y: 8 }}
                      animate={{ opacity: 1, y: 0 }}
                      exit={{ opacity: 0, y: 8 }}
                      transition={{ duration: 0.15 }}
                      className={cn(
                        "absolute top-full mt-1 min-w-[220px] rounded-xl border border-gray-100 bg-white py-2 shadow-card-hover z-50",
                        isRTL ? "right-0" : "left-0",
                      )}
                    >
                      {patientPortalLinks.map((item) => {
                        const itemPath = item.path.split("#")[0];
                        const isActive =
                          pathname === href(itemPath) ||
                          pathname.startsWith(`${href(itemPath)}/`);
                        return (
                          <Link
                            key={item.path}
                            href={href(item.path)}
                            className={cn(
                              "block px-4 py-2.5 text-sm transition-colors",
                              isActive
                                ? "bg-soft-blue text-primary font-medium"
                                : "text-dark-text hover:bg-soft-blue hover:text-primary",
                              isRTL && "text-right",
                            )}
                          >
                            {item.label}
                          </Link>
                        );
                      })}
                    </motion.div>
                  )}
                </AnimatePresence>
              </div>

              {navLinks.slice(4).map((link) => {
                const isActive =
                  pathname === href(link.path) ||
                  (link.path !== "/" && pathname.startsWith(href(link.path)));

                return (
                  <Link
                    key={link.path}
                    href={href(link.path)}
                    className={cn(
                      "px-3 py-2 text-sm font-medium rounded-lg transition-colors",
                      isActive
                        ? "text-primary bg-soft-blue"
                        : "text-dark-text hover:text-primary hover:bg-soft-blue",
                    )}
                  >
                    {link.label}
                  </Link>
                );
              })}
            </nav>

            {/* Desktop CTAs */}
            <div
              className={cn(
                "hidden lg:flex items-center gap-3",
                isRTL && "flex-row-reverse",
              )}
            >
              <a
                href={`https://wa.me/${whatsapp.replace(/\D/, "")}`}
                target="_blank"
                rel="noreferrer"
                className="flex items-center gap-2 px-4 py-2 text-sm font-medium text-green-700 bg-green-50 hover:bg-green-100 rounded-xl transition-colors border border-green-200"
              >
                <MessageCircle size={15} />
                <span>WhatsApp</span>
              </a>
              <Link
                href={href(isLoggedIn ? "/patient-portal/book" : "/booking")}
                className="inline-flex items-center gap-2 bg-primary hover:bg-primary-700 text-white font-semibold px-5 py-2.5 rounded-xl transition-colors shadow-primary text-sm"
              >
                {t("bookNow")}
              </Link>
            </div>

            {/* Mobile toggle */}
            <button
              className="lg:hidden p-2 rounded-lg text-dark-text hover:bg-soft-blue"
              onClick={() => setMobileOpen(!mobileOpen)}
              aria-label="Menu"
            >
              {mobileOpen ? <X size={24} /> : <Menu size={24} />}
            </button>
          </div>
        </div>

        {/* Mobile menu */}
        <AnimatePresence>
          {mobileOpen && (
            <motion.div
              initial={{ opacity: 0, height: 0 }}
              animate={{ opacity: 1, height: "auto" }}
              exit={{ opacity: 0, height: 0 }}
              className="lg:hidden bg-white border-t border-gray-100 overflow-hidden"
            >
              <div className="max-w-7xl mx-auto px-4 py-4 flex flex-col gap-1">
                {navLinks.map((link) => (
                  <Link
                    key={link.path}
                    href={href(link.path)}
                    className="px-4 py-3 text-sm font-medium text-dark-text hover:bg-soft-blue hover:text-primary rounded-xl transition-colors"
                  >
                    {link.label}
                  </Link>
                ))}
                <div className="mt-2 border-t border-gray-100 pt-2">
                  <p
                    className={cn(
                      "px-4 py-2 text-xs font-semibold uppercase tracking-wider text-gray-400",
                      isRTL && "text-right",
                    )}
                  >
                    {t("orthoflow")}
                  </p>
                  {patientPortalLinks.map((item) => (
                    <Link
                      key={item.path}
                      href={href(item.path)}
                      className={cn(
                        "block px-4 py-2.5 text-sm font-medium text-dark-text hover:bg-soft-blue hover:text-primary rounded-xl transition-colors",
                        isRTL && "text-right",
                      )}
                    >
                      {item.label}
                    </Link>
                  ))}
                </div>
                <div className="mt-4 flex flex-col gap-3 pt-3 border-t border-gray-100">
                  <Link
                    href={href(isLoggedIn ? "/patient-portal/book" : "/booking")}
                    className="w-full text-center bg-primary text-white font-semibold px-5 py-3 rounded-xl"
                  >
                    {t("bookNow")}
                  </Link>
                  <Link
                    href={href("/patient-portal")}
                    className="text-center text-sm text-primary font-medium py-2"
                  >
                    {isLoggedIn ? t("myPortal") : t("login")}
                  </Link>
                  {/* Locale switcher mobile */}
                  <Link
                    href={pathname.replace(
                      `/${locale}`,
                      altLocale === "en" ? "" : `/${altLocale}`,
                    )}
                    className="text-center text-xs text-gray-400 py-1"
                  >
                    {altLocale === "ar" ? "عربي" : "English"}
                  </Link>
                </div>
              </div>
            </motion.div>
          )}
        </AnimatePresence>
      </header>

      {/* ── Mobile sticky bottom bar ───────────────────────────────────── */}
      <div className="lg:hidden fixed bottom-0 left-0 right-0 z-50 bg-white border-t border-gray-100 shadow-xl">
        <div className="flex">
          <a
            href={`tel:${phone}`}
            className="flex-1 flex flex-col items-center py-3 text-gray-400 hover:text-primary transition-colors"
          >
            <Phone size={18} />
            <span className="text-[10px] mt-0.5">
              {isRTL ? "اتصل" : "Call"}
            </span>
          </a>
          <a
            href={`https://wa.me/${whatsapp.replace(/\D/, "")}`}
            target="_blank"
            rel="noreferrer"
            className="flex-1 flex flex-col items-center py-3 text-green-600"
          >
            <MessageCircle size={18} />
            <span className="text-[10px] mt-0.5">WhatsApp</span>
          </a>
          <Link
            href={href(isLoggedIn ? "/patient-portal/book" : "/booking")}
            className="flex-1 flex flex-col items-center py-3 bg-primary text-white"
          >
            <span className="text-sm font-bold">{isRTL ? "احجز" : "BOOK"}</span>
            <span className="text-[10px]">{isRTL ? "موعد" : "Now"}</span>
          </Link>
          <Link
            href={href("/patient-portal")}
            className="flex-1 flex flex-col items-center py-3 text-gray-400 hover:text-primary transition-colors"
          >
            <User size={18} />
            <span className="text-[10px] mt-0.5">
              {isRTL ? "بوابتي" : "Portal"}
            </span>
          </Link>
        </div>
      </div>
    </>
  );
}
