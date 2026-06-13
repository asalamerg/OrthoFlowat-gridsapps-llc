import { isAxiosError } from "axios";
import { format, addDays } from "date-fns";
import { getAvailability, getAvailableDates, checkSlot } from "@/lib/api";
import type { TimeSlot } from "@/types";

export function todayYmd(): string {
  return format(new Date(), "yyyy-MM-dd");
}

export function addCalendarDays(ymd: string, n: number): string {
  const d = new Date(`${ymd}T12:00:00`);
  return format(addDays(d, n), "yyyy-MM-dd");
}

/** Legacy API responses may omit `available`; treat missing as available. */
export function normalizeAvailableSlots(slots: TimeSlot[] | undefined): TimeSlot[] {
  return (slots ?? []).filter((s) => s.available !== false);
}

export async function fetchAvailableDates(params: {
  resource_type: "doctor" | "consultant";
  resource_id: number;
  minDays?: number;
  maxDays?: number;
}): Promise<string[]> {
  const minDays = params.minDays ?? 1;
  const maxDays = params.maxDays ?? 30;
  const span = Math.max(1, Math.min(maxDays - minDays + 1, 21));

  try {
    const r = await getAvailableDates({
      resource_type: params.resource_type,
      resource_id: params.resource_id,
    });
    const apiDates = Array.isArray(r.data?.data) ? (r.data.data as string[]) : [];
    if (apiDates.length > 0) {
      return apiDates;
    }
  } catch {
    /* endpoint may not exist on older deployments — discover client-side */
  }

  const base = todayYmd();
  const dates = Array.from({ length: span }, (_, i) => addCalendarDays(base, minDays + i));

  const results = await Promise.all(
    dates.map(async (date) => {
      try {
        const r = await getAvailability({
          resource_type: params.resource_type,
          resource_id: params.resource_id,
          date,
        });
        const slots = normalizeAvailableSlots(
          (r.data?.data as { slots?: TimeSlot[] } | undefined)?.slots,
        );
        return slots.length > 0 ? date : null;
      } catch {
        return null;
      }
    }),
  );

  return results.filter((d): d is string => Boolean(d));
}

export type SlotCheckParams = {
  resource_type: "doctor" | "consultant";
  resource_id: number;
  date: string;
  start_time: string;
  end_time: string;
};

/** Returns false only when API explicitly says slot is taken; skips check if route missing (404). */
export async function verifySlotAvailable(params: SlotCheckParams): Promise<boolean> {
  try {
    const cs = await checkSlot(params);
    const body = cs.data as { available?: boolean; status?: boolean };
    if (typeof body.available === "boolean") {
      return body.available;
    }
    return body.status !== false;
  } catch (error) {
    if (isAxiosError(error) && (error.response?.status === 404 || error.response?.status === 405)) {
      return true;
    }
    throw error;
  }
}

export function isBookingAuthRequired(error: unknown): boolean {
  return isAxiosError(error) && error.response?.status === 401;
}
