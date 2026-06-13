import axios, { AxiosInstance, AxiosResponse, isAxiosError } from "axios";
import Cookies from "js-cookie";

declare module "axios" {
  export interface AxiosRequestConfig {
    skipAuthRedirect?: boolean;
  }
}

const isBrowser = typeof window !== "undefined";

const readCookie = (key: string) => {
  if (!isBrowser) return undefined;
  return Cookies.get(key);
};

const removeCookie = (key: string) => {
  if (!isBrowser) return;
  Cookies.remove(key);
};

const PATIENT_TOKEN_KEY = "patient_token";
const PATIENT_DATA_KEY = "patient_data";

const clearPatientSession = () => {
  removeCookie(PATIENT_TOKEN_KEY);
  removeCookie(PATIENT_DATA_KEY);
  if (isBrowser) {
    Cookies.remove(PATIENT_TOKEN_KEY, { path: "/" });
    Cookies.remove(PATIENT_DATA_KEY, { path: "/" });
  }
};

const shouldSkipAuthRedirect = (config?: { url?: string; skipAuthRedirect?: boolean }) => {
  if (config?.skipAuthRedirect) return true;
  const url = config?.url ?? "";
  // Never redirect on auth endpoints (failed login must show an error, not reload).
  if (url.includes("/patient/auth/")) return true;
  return (
    url.includes("/patient/booking/submit") ||
    url.includes("/patient/booking/check-slot") ||
    url.includes("/patient/booking/attempt") ||
    url.includes("/patient/appointments/book")
  );
};

const isPortalLoginPath = () => {
  if (!isBrowser) return false;
  const path = window.location.pathname.replace(/\/$/, "");
  return path === "/patient-portal" || path === "/ar/patient-portal";
};
const API_URL = process.env.NEXT_PUBLIC_API_URL || "http://127.0.0.1:8000/api/v1";

const api: AxiosInstance = axios.create({
  baseURL: API_URL,
  headers: {
    "Content-Type": "application/json",
    Accept: "application/json",
  },
  // Must be false when the API sends `Access-Control-Allow-Origin: *` — otherwise the browser
  // blocks cross-origin responses (e.g. Next on :3000 → Laravel on :8000). Patient auth uses
  // the Authorization header from cookies, not cross-site cookies to the API.
  withCredentials: false,
});

// ── Request interceptor — attach patient token ────────────────────────────
api.interceptors.request.use((config) => {
  const token = readCookie("patient_token");
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  // Forward Accept-Language header
  if (isBrowser) {
    const locale = readCookie("NEXT_LOCALE") || "en";
    config.headers["Accept-Language"] = locale;
  }
  return config;
});

// ── Response interceptor — handle auth errors ─────────────────────────────
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401 && !shouldSkipAuthRedirect(error.config)) {
      const hadSession = !!readCookie(PATIENT_TOKEN_KEY);
      clearPatientSession();
      // Only force redirect when an existing session expired — not during login attempts.
      if (isBrowser && hadSession && !isPortalLoginPath()) {
        const locale = readCookie("NEXT_LOCALE");
        const prefix = locale === "ar" ? "/ar" : "";
        window.location.href = `${prefix}/patient-portal`;
      }
    }
    return Promise.reject(error);
  },
);

// ── Type definitions ──────────────────────────────────────────────────────

export interface ApiResponse<T> {
  status?: boolean;
  success?: boolean;
  message: string;
  data: T;
}

export interface PaginatedResponse<T> {
  data: T[];
  pagination: {
    current_page: number;
    last_page: number;
    total: number;
    per_page: number;
  };
}

// ── Public API endpoints ──────────────────────────────────────────────────

// Settings (clinic name, phone, address, colors)
export const getSettings = () =>
  api.get<ApiResponse<Record<string, string>>>("/settings");

export const getSetting = (key: string) =>
  api.get<ApiResponse<string>>(`/setting/${key}`);

// Services
export const getServices = (params?: { category_id?: number }) =>
  api.get("/services", { params });

export const getServiceDetail = (id: number | string) =>
  api.get(`/services/${id}`);

// Doctors
export const getDoctors = (params?: { service_id?: number }) =>
  api.get("/doctors", { params });

export const getDoctorDetail = (id: number | string) =>
  api.get(`/doctors/${id}`);

// Testimonials
export const getTestimonials = () => api.get("/testimonials");

export const getFeaturedTestimonials = () => api.get("/testimonials/featured");

// Before & After
export const getBeforeAfters = () => api.get("/before_afters");

// Blog
export const getBlogs = (params?: { page?: number }) =>
  api.get("/blogs", { params });

export const getBlogDetail = (id: number | string) => api.get(`/blogs/${id}`);

// FAQs
export const getFaqs = () => api.get("/faqs");

// Sliders
export const getSliders = () => api.get("/sliders");

// Sections (CMS page sections)
export const getSections = (type: string) => api.get(`/sections/${type}`);

// Branches
export const getBranches = () => api.get("/branches");

// Contact
export const sendContact = (data: {
  name: string;
  email?: string;
  phone: string;
  message: string;
}) =>
  api.post("/contacts", {
    name: data.name,
    email: data.email,
    phone_number: data.phone,
    message: data.message,
  });

// Partners
export const getPartners = () => api.get("/partners");

// Videos
export const getVideos = () => api.get("/videos");

// Menus
export const getMenus = () => api.get("/menus");

// Teams
export const getTeams = () => api.get("/teams");

// Pages & categories
export const getPages = () => api.get("/pages");
export const getPageDetail = (id: number | string) => api.get(`/pages/${id}`);
export const getCategories = () => api.get("/categories");

// Galleries & languages
export const getGalleries = () => api.get("/galleries");
export const getLanguages = () => api.get("/languages");

// Forms
export const sendRequestQuote = (data: {
  name?: string;
  phone_number?: string;
  email?: string;
  preferred_method?: "phone" | "whatsapp" | "email";
  type?: string;
  budget?: string;
  deadline?: string;
  details?: string;
  whatsapp_number?: string;
}) => api.post("/request_quotes", data);

export const subscribeNewsletter = (data: { email: string }) =>
  api.post("/newsletter", data);

// Surveys
export const getSurveys = () => api.get("/surveys");
export const getSurveyBySlug = (slug: string) => api.get(`/surveys/${slug}`);
export const submitSurveyResponse = (slug: string, data: Record<string, any>) =>
  api.post(`/surveys/${slug}/respond`, data);
export const uploadSurveyFile = (slug: string, formData: FormData) =>
  api.post(`/surveys/${slug}/upload`, formData, {
    headers: { "Content-Type": "multipart/form-data" },
  });

// Products & commerce
export const getProductCategories = () => api.get("/productCategories");
export const getProducts = (params?: { page?: number }) =>
  api.get("/products", { params });
export const getProductDetail = (id: number | string) =>
  api.get(`/products/${id}`);
export const getCoupons = () => api.get("/coupons");
export const getShippingOptions = () => api.get("/shipping");

// Events & courses
export const getEventsCategories = () => api.get("/eventsCategories");
export const getEvents = (params?: { page?: number }) =>
  api.get("/events", { params });
export const getEventDetail = (id: number | string) => api.get(`/events/${id}`);

export const getCoursesCategories = () => api.get("/coursesCategories");
export const getCourses = (params?: { page?: number }) =>
  api.get("/courses", { params });
export const getCourseDetail = (id: number | string) =>
  api.get(`/courses/${id}`);

// Jobs
export const getJobCategories = () => api.get("/jobCategories");
export const getJobs = (params?: { page?: number }) =>
  api.get("/jobs", { params });
export const getJobDetail = (id: number | string) => api.get(`/jobs/${id}`);

// Authenticated actions in provided Laravel routes
export const bookEvent = (data: Record<string, any>) =>
  api.post("/event/booking", data);
export const bookCourse = (data: Record<string, any>) =>
  api.post("/course/booking", data);
export const applyJob = (formData: FormData) =>
  api.post("/jobs/apply", formData, {
    headers: { "Content-Type": "multipart/form-data" },
  });

// ── Booking API endpoints ─────────────────────────────────────────────────

export const getBookingConfig = () => api.get("/patient/booking/config");

export const getBookingServices = () => api.get("/patient/booking/services");

export const getBookingResources = (params: {
  type: "doctor" | "consultant";
  service_id?: number;
}) => api.get("/patient/booking/resources", { params });

export const getAvailability = (params: {
  resource_type: "doctor" | "consultant";
  resource_id: number;
  date: string; // YYYY-MM-DD
}) => api.get("/patient/booking/availability", { params });

export const getAvailableDates = (params: {
  resource_type: "doctor" | "consultant";
  resource_id: number;
}) => api.get("/patient/booking/available-dates", { params });

export const checkSlot = (data: {
  resource_type: "doctor" | "consultant";
  resource_id: number;
  date: string;
  start_time: string;
  end_time: string;
}) => api.post("/patient/booking/check-slot", data, { skipAuthRedirect: true });

export type SubmitBookingPayload = {
  client_name?: string;
  client_phone?: string;
  client_email?: string;
  patient_id?: number;
  resource_type: "doctor" | "consultant";
  resource_id: number;
  related_service_id?: number;
  date: string;
  start_time: string;
  end_time: string;
  notes?: string;
  branch_id?: number;
};

/** Guest + logged-in booking. Logged-in patients use the authenticated route when available. */
export const submitBooking = async (data: SubmitBookingPayload) => {
  const opts = { skipAuthRedirect: true };
  const hasToken = !!readCookie(PATIENT_TOKEN_KEY);

  if (hasToken) {
    try {
      return await api.post("/patient/appointments/book", data, opts);
    } catch (error) {
      if (
        isAxiosError(error) &&
        (error.response?.status === 404 ||
          error.response?.status === 405 ||
          error.response?.status === 401)
      ) {
        return api.post("/patient/booking/submit", data, opts);
      }
      throw error;
    }
  }

  return api.post("/patient/booking/submit", data, opts);
};

export type OrthoFlowClinicalOverview = {
  kpis: { key: string; value: string; delta: string }[];
  bars: { label: string; v: number }[];
  ai_suggestions: string[];
  today_schedule: {
    appointment_id: number;
    time: string;
    patient_ref: string;
    line: string;
    type: string;
  }[];
  active_cases: {
    appointment_id: number;
    name: string;
    phase: string;
    next: string;
    pct: number;
  }[];
  imaging_queue: { id: string; title: string; sub: string; tag: string }[];
};

const ORTHOFLOW_CLINICAL_FALLBACK: OrthoFlowClinicalOverview = {
  kpis: [
    { key: "active", value: "12", delta: "Upcoming bookings" },
    { key: "chair", value: "6.0h", delta: "Visits today (est.)" },
    { key: "imaging", value: "3", delta: "Linked to services" },
    { key: "doctors", value: "4", delta: "Bookable doctors" },
  ],
  bars: [
    { label: "Sun", v: 42 },
    { label: "Mon", v: 58 },
    { label: "Tue", v: 71 },
    { label: "Wed", v: 65 },
    { label: "Thu", v: 54 },
  ],
  ai_suggestions: [
    "12 patients have future appointments — review confirmations.",
    "Today's slate has 8 visits — balance chair time.",
  ],
  today_schedule: [
    {
      appointment_id: 1,
      time: "09:00",
      patient_ref: "S·",
      line: "S· Aligner check · Dr. Sami",
      type: "Orthodontics",
    },
    {
      appointment_id: 2,
      time: "10:30",
      patient_ref: "M·",
      line: "M· IPR session · Dr. Lina",
      type: "Clinical",
    },
  ],
  active_cases: [
    {
      appointment_id: 1,
      name: "S.",
      phase: "Monthly refinement",
      next: "Thu 12 Jun · 09:00",
      pct: 68,
    },
    {
      appointment_id: 2,
      name: "M.",
      phase: "Aligner series 14",
      next: "Mon 16 Jun · 11:00",
      pct: 54,
    },
  ],
  imaging_queue: [
    {
      id: "demo-1",
      title: "CBCT — Dr. Sami",
      sub: "2026-06-06 · Scheduled capture",
      tag: "CBCT",
    },
  ],
};

export type OrthoFlowClinicalResult = {
  payload: OrthoFlowClinicalOverview;
  isDemo: boolean;
};

/** Live clinical overview; falls back to demo data when the API route is not deployed (404). */
export const fetchOrthoFlowClinical = async (): Promise<OrthoFlowClinicalResult> => {
  try {
    const r = await api.get<ApiResponse<OrthoFlowClinicalOverview>>("/orthoflow/clinical");
    const body = r.data as unknown as Record<string, unknown>;
    const payload = (body?.data ?? body) as OrthoFlowClinicalOverview | undefined;
    if (payload && Array.isArray(payload.kpis)) {
      return { payload, isDemo: false };
    }
    return { payload: ORTHOFLOW_CLINICAL_FALLBACK, isDemo: true };
  } catch (error) {
    if (isAxiosError(error) && error.response?.status === 404) {
      return { payload: ORTHOFLOW_CLINICAL_FALLBACK, isDemo: true };
    }
    throw error;
  }
};

/** @deprecated Use fetchOrthoFlowClinical */
export const getOrthoFlowClinical = () =>
  api.get<ApiResponse<OrthoFlowClinicalOverview>>("/orthoflow/clinical");

export const recordBookingAttempt = async (data: {
  resource_type?: "doctor" | "consultant";
  resource_id?: number;
  service_id?: number;
  branch_id?: number;
  requested_date?: string;
  requested_start_time?: string;
  requested_end_time?: string;
  patient_name?: string;
  patient_phone?: string;
  patient_email?: string;
  failure_reason?: string;
  notes?: string;
  source?: string;
}) => {
  try {
    return await api.post("/patient/booking/attempt", data, { skipAuthRedirect: true });
  } catch (error) {
    if (isAxiosError(error) && error.response?.status === 404) {
      return null;
    }
    throw error;
  }
};

export const rescheduleBooking = (
  id: number,
  data: {
    date: string;
    start_time: string;
    end_time: string;
  },
) => api.put(`/patient/booking/${id}/reschedule`, data);

// ── Patient Auth endpoints ────────────────────────────────────────────────

export const patientLogin = (data: { login: string; password: string }) =>
  api.post("/patient/auth/login", data);

export const patientRegister = (data: {
  name: string;
  phone: string;
  email?: string;
  password: string;
}) => api.post("/patient/auth/register", data);

export const patientLogout = () => api.post("/patient/auth/logout");

export const patientActivate = (data: {
  token: string;
  email: string;
}) => api.post("/patient/auth/activate", data);

export const resendPatientActivation = (data: { email: string }) =>
  api.post("/patient/auth/resend-activation", data);

// ── Patient Portal endpoints (auth required) ──────────────────────────────

export const getPatientDashboard = () => api.get("/patient/dashboard");

export const getPatientAppointments = (params?: {
  status?: string;
  from?: string;
  to?: string;
  page?: number;
  per_page?: number;
}) => api.get("/patient/appointments", { params });

export const claimPatientAppointment = (id: number) =>
  api.post(`/patient/appointments/${id}/claim`);

export const getPatientAppointmentDetail = (id: number) =>
  api.get(`/patient/appointments/${id}`);

export const getPatientInvoices = (params?: {
  status?: string;
  page?: number;
  per_page?: number;
}) => api.get("/patient/invoices", { params });

export const getPatientInvoiceDetail = (id: number) =>
  api.get(`/patient/invoices/${id}`);

export const downloadPatientInvoicePdf = async (id: number): Promise<Blob> => {
  const response = await api.get(`/patient/invoices/${id}/pdf`, {
    responseType: "blob",
  });
  return response.data as Blob;
};

export const getPatientRewards = () => api.get("/patient/rewards");

export const updatePatientProfile = (data: {
  name?: string;
  email?: string;
  preferred_language?: "en" | "ar";
}) => api.put("/patient/profile", data);

/** OrthoFlow orthodontic UI bootstrap (palette, stages) — public. */
export const getOrthoFlowBootstrap = () =>
  api.get<
    ApiResponse<{
      brand: string;
      palette: Record<string, string>;
      treatmentStages: { key: string; order: number }[];
      demo: { clinicIds: string[]; bookingLeadHours: number };
    }>
  >("/orthoflow/bootstrap");

export default api;
