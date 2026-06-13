// ── Settings ─────────────────────────────────────────────────────────────
export interface ClinicSettings {
  app_name:       string;
  phone:          string;
  whatsapp:       string;
  email:          string;
  address:        string;
  primary_color:  string;
  logo:           string;
  favicon:        string;
  facebook?:      string;
  instagram?:     string;
  google_map?:    string;
  working_hours?: string;
}

// ── Service ───────────────────────────────────────────────────────────────
export interface Service {
  id:                number;
  slug:              string;
  image:             string;
  status:            boolean;
  is_bookable:       boolean;
  price?:            number;
  duration_minutes?: number;
  order:             number;
  // Translated fields
  title:             string;
  short_description: string;
  description:       string;
  features?:         string;
  faq?:              FAQ[];
  icon?:             string;
}

// ── Doctor ────────────────────────────────────────────────────────────────
export interface Doctor {
  id:                    number;
  slug:                  string;
  image:                 string;
  experience_years:      number;
  consultation_duration: number;
  is_bookable:           boolean;
  status:                boolean;
  // Translated
  name:                  string;
  title:                 string;
  specialty:             string;
  bio:                   string;
  education?:            string;
  certifications?:       string;
  languages?:            string[];
}

// ── Availability ──────────────────────────────────────────────────────────
export interface TimeSlot {
  start_time: string;  // "09:00"
  end_time:   string;  // "09:45"
  available?: boolean;
  blocked_by?: 'booked' | 'vacation';
}

export interface AvailabilityResponse {
  date:             string;
  resource_type:    string;
  resource_id:      number;
  total_slots:      number;
  available_slots:  number;
  slots:            TimeSlot[];
}

// ── Appointment ───────────────────────────────────────────────────────────
export type AppointmentStatus =
  | 'pending'
  | 'confirmed'
  | 'completed'
  | 'cancelled'
  | 'no_show'
  | 'rescheduled';

export interface Appointment {
  id:           number;
  reference:    string;
  date:         string;
  date_label:   string;
  start_time:   string;
  end_time:     string;
  status:       AppointmentStatus;
  status_label: string;
  status_color: string;
  doctor?:      { id: number; name: string; specialty: string; image: string };
  service?:     { id: number; title: string };
  notes?:       string;
}

// ── Invoice ───────────────────────────────────────────────────────────────
export type InvoiceStatus =
  | 'draft'
  | 'issued'
  | 'partially_paid'
  | 'paid'
  | 'cancelled';

export interface InvoiceItem {
  id:          number;
  description: string;
  quantity:    number;
  unit_price:  number;
  discount:    number;
  total:       number;
  service?:    { id: number; title: string };
}

export interface Payment {
  id:           number;
  amount:       number;
  payment_date: string;
  method:       string;
  reference?:   string;
}

export interface Invoice {
  id:               number;
  invoice_number:   string;
  patient_id:       number;
  subtotal:         number;
  discount_amount:  number;
  tax_amount:       number;
  total:            number;
  paid_amount:      number;
  remaining_balance: number;
  status:           InvoiceStatus;
  currency:         string;
  due_date?:        string;
  notes?:           string;
  created_at:       string;
  items?:           InvoiceItem[];
  payments?:        Payment[];
}

// ── Rewards ───────────────────────────────────────────────────────────────
export interface RewardTransaction {
  id:           number;
  points:       number;
  balance_after: number;
  type:         'earn' | 'redeem' | 'adjustment';
  notes?:       string;
  created_at:   string;
}

// ── Testimonial ───────────────────────────────────────────────────────────
export interface Testimonial {
  id:      number;
  image?:  string;
  rating:  number;
  name:    string;
  content: string;
  job?:    string;
}

// ── Before & After ────────────────────────────────────────────────────────
export interface BeforeAfter {
  id:               number;
  // API returns image_before / image_after
  image_before:     string;
  image_after:      string;
  title?:           string;
  description?:     string;
  duration?:        string;
  consent_status?:  boolean;
  visibility?:      string;
  // service can be a plain string or an object from the API
  service?:         string | { id: number; title: string };
  doctor?:          { id: number; name: string };
}

// ── Blog ──────────────────────────────────────────────────────────────────
export interface Blog {
  id:          number;
  image:       string;
  views:       number;
  created_at:  string;
  title:       string;
  description: string;
  content?:    string;
  meta_keywords?: string;
}

// ── FAQ ───────────────────────────────────────────────────────────────────
export interface FAQ {
  question: string;
  answer:   string;
}

// ── Slider ────────────────────────────────────────────────────────────────
export interface Slider {
  id:          number;
  image:       string;
  link?:       string;
  title?:      string;
  description?: string;
}

// ── Patient (portal) ──────────────────────────────────────────────────────
export interface Patient {
  id:           number;
  name:         string;
  phone:        string;
  email?:       string;
  total_points: number;
  gender?:      'male' | 'female';
  birth_date?:  string;
  status?:      'pending' | 'active' | 'rejected';
  activated_at?: string;
}

// ── Activation ────────────────────────────────────────────────────────────
export interface ActivationResponse {
  activated: boolean;
  message:   string;
}

// ── Booking form state ────────────────────────────────────────────────────
export interface BookingFormData {
  service_id?:    number;
  service?:       Service;
  resource_type:  'doctor';
  resource_id?:   number;
  doctor?:        Doctor;
  date?:          string;
  slot?:          TimeSlot;
  client_name:    string;
  client_phone:   string;
  client_email?:  string;
  notes?:         string;
}

export interface BookingAttemptPayload {
  resource_type?: 'doctor' | 'consultant';
  resource_id?: number;
  service_id?: number;
  branch_id?: number;
  requested_date?: string;
  requested_start_time?: string;
  requested_end_time?: string;
  patient_name?: string;
  patient_phone?: string;
  patient_email?: string;
  failure_reason?: 'no_slots' | 'slot_taken' | 'error';
  notes?: string;
  source?: string;
}

export interface BookingConfirmation {
  id:          number;
  reference:   string;
  date:        string;
  start_time:  string;
  end_time:    string;
  status:      string;
  doctor_name?: string;
  service_name?: string;
  patient_name?: string;
}
