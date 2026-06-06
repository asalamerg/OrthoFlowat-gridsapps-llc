"use client";

import { useLocale, useTranslations } from "next-intl";
import { useQuery } from "@tanstack/react-query";
import { Download, Loader2, FileText } from "lucide-react";
import { downloadPatientInvoicePdf, getPatientInvoices } from "@/lib/api";
import toast from "react-hot-toast";
import { cn, formatCurrency, formatDate, statusColors } from "@/lib/utils";
import PortalLayout from "@/components/portal/PortalLayout";

export default function InvoicesPage() {
  const t = useTranslations("portal");
  const locale = useLocale();
  const isRTL = locale === "ar";

  const { data, isLoading } = useQuery({
    queryKey: ["patient-invoices"],
    queryFn: () =>
      getPatientInvoices({ per_page: 30 }).then((r) => r.data?.data),
  });

  const invoices = data?.invoices ?? [];
  const summary = data?.summary ?? {};

  const handlePdfDownload = async (
    invoiceId: number,
    invoiceNumber?: string,
  ) => {
    try {
      const blob = await downloadPatientInvoicePdf(invoiceId);
      const url = window.URL.createObjectURL(blob);
      const link = document.createElement("a");
      link.href = url;
      link.download = `${invoiceNumber || `invoice-${invoiceId}`}.pdf`;
      document.body.appendChild(link);
      link.click();
      link.remove();
      window.URL.revokeObjectURL(url);
    } catch (error: any) {
      const message =
        error?.response?.data?.message ||
        (isRTL ? "فشل تحميل الفاتورة" : "Failed to download invoice");
      toast.error(message);
    }
  };

  return (
    <PortalLayout>
      <div className="space-y-6">
        <h1
          className="text-2xl font-bold text-deep-blue"
          style={{ fontFamily: "Cormorant Garamond, serif" }}
        >
          {t("invoices")}
        </h1>

        {/* Summary cards */}
        <div className="grid grid-cols-3 gap-4">
          {[
            {
              label: isRTL ? "إجمالي الفواتير" : "Total Billed",
              value: summary.total_invoiced,
              color: "text-dark-text",
            },
            {
              label: isRTL ? "إجمالي المدفوع" : "Total Paid",
              value: summary.total_paid,
              color: "text-green-600",
            },
            {
              label: isRTL ? "الرصيد المستحق" : "Outstanding",
              value: summary.outstanding_balance,
              color: "text-red-600",
            },
          ].map((item) => (
            <div
              key={item.label}
              className="bg-white rounded-2xl p-5 border border-gray-100 shadow-card text-center"
            >
              {isLoading ? (
                <div className="h-7 bg-gray-100 rounded animate-pulse mb-2" />
              ) : (
                <div className={`text-2xl font-bold ${item.color}`}>
                  {formatCurrency(item.value ?? 0, "ILS", locale)}
                </div>
              )}
              <div className="text-xs text-gray-400 mt-1">{item.label}</div>
            </div>
          ))}
        </div>

        {/* Invoice list */}
        <div className="bg-white rounded-2xl border border-gray-100 shadow-card p-6">
          <h2 className="font-bold text-deep-blue mb-5">
            {isRTL ? "جميع الفواتير" : "All Invoices"}
          </h2>

          {isLoading ? (
            <div className="flex justify-center py-12">
              <Loader2 className="animate-spin text-primary" size={32} />
            </div>
          ) : invoices.length === 0 ? (
            <div className="text-center py-12">
              <FileText size={40} className="mx-auto mb-3 text-gray-300" />
              <p className="text-gray-400 text-sm">
                {isRTL ? "لا توجد فواتير" : "No invoices found"}
              </p>
            </div>
          ) : (
            <div className="space-y-4">
              {invoices.map((inv: any) => (
                <div
                  key={inv.id}
                  className="border border-gray-100 rounded-2xl p-5 hover:border-primary/20 transition-colors"
                >
                  {/* Invoice header */}
                  <div
                    className={cn(
                      "flex items-start justify-between mb-4",
                      isRTL && "flex-row-reverse",
                    )}
                  >
                    <div className={isRTL ? "text-right" : ""}>
                      <div className="font-bold text-dark-text">
                        {inv.invoice_number}
                      </div>
                      <div className="text-sm text-gray-400 mt-0.5">
                        {formatDate(inv.created_at, "dd MMM yyyy", locale)}
                      </div>
                    </div>
                    <span
                      className={cn(
                        "status-badge text-xs",
                        statusColors[inv.status] || "",
                      )}
                    >
                      {t(`invoiceStatus.${inv.status}` as any)}
                    </span>
                  </div>

                  {/* Line items */}
                  {inv.items?.length > 0 && (
                    <div className="space-y-2 mb-4 border-t border-gray-100 pt-4">
                      {inv.items.map((item: any) => (
                        <div
                          key={item.id}
                          className={cn(
                            "flex justify-between text-sm",
                            isRTL && "flex-row-reverse",
                          )}
                        >
                          <span className="text-gray-500">
                            {item.description} × {item.quantity}
                          </span>
                          <span className="text-dark-text font-medium">
                            {formatCurrency(item.total, inv.currency, locale)}
                          </span>
                        </div>
                      ))}
                    </div>
                  )}

                  {/* Totals */}
                  <div className="border-t border-gray-100 pt-4">
                    <div
                      className={cn(
                        "grid grid-cols-3 gap-3 text-sm",
                        isRTL && "text-right",
                      )}
                    >
                      <div>
                        <div className="text-xs text-gray-400 mb-0.5">
                          {isRTL ? "الإجمالي" : "Total"}
                        </div>
                        <div className="font-bold text-dark-text">
                          {formatCurrency(inv.total, inv.currency, locale)}
                        </div>
                      </div>
                      <div>
                        <div className="text-xs text-gray-400 mb-0.5">
                          {isRTL ? "المدفوع" : "Paid"}
                        </div>
                        <div className="font-bold text-green-600">
                          {formatCurrency(
                            inv.paid_amount,
                            inv.currency,
                            locale,
                          )}
                        </div>
                      </div>
                      <div>
                        <div className="text-xs text-gray-400 mb-0.5">
                          {isRTL ? "المتبقي" : "Remaining"}
                        </div>
                        <div
                          className={`font-bold ${inv.remaining_balance > 0 ? "text-red-600" : "text-green-600"}`}
                        >
                          {formatCurrency(
                            inv.remaining_balance ?? 0,
                            inv.currency,
                            locale,
                          )}
                        </div>
                      </div>
                    </div>
                  </div>

                  {/* Actions */}
                  <div
                    className={cn(
                      "flex gap-2 mt-4",
                      isRTL && "flex-row-reverse",
                    )}
                  >
                    <button
                      type="button"
                      onClick={() =>
                        handlePdfDownload(inv.id, inv.invoice_number)
                      }
                      className="flex items-center gap-1.5 text-xs border border-gray-200 text-gray-600
                                 font-medium px-3 py-1.5 rounded-lg hover:border-red-300 hover:text-red-600 transition-colors"
                    >
                      <Download size={13} />
                      {t("download")}
                    </button>
                  </div>
                </div>
              ))}
            </div>
          )}
        </div>
      </div>
    </PortalLayout>
  );
}
