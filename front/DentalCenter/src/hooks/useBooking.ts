import { useState, useCallback } from 'react';
import type { Service, Doctor, TimeSlot } from '@/types';

export interface BookingState {
  step:     number;
  service:  Service | null;
  doctor:   Doctor | 'any';
  date:     string;
  slot:     TimeSlot | null;
  form:     { name: string; phone: string; email: string; notes: string };
}

const addDays = (days: number) => {
  const d = new Date();
  d.setDate(d.getDate() + days);
  return d.toISOString().split('T')[0];
};

const initial: BookingState = {
  step:    1,
  service: null,
  doctor:  'any',
  date:    addDays(1),
  slot:    null,
  form:    { name: '', phone: '', email: '', notes: '' },
};

export function useBooking() {
  const [state, setState] = useState<BookingState>(initial);

  const setStep    = useCallback((step: number)           => setState(s => ({ ...s, step })),    []);
  const setService = useCallback((service: Service | null) => setState(s => ({ ...s, service, slot: null })), []);
  const setDoctor  = useCallback((doctor: Doctor | 'any')  => setState(s => ({ ...s, doctor, slot: null })), []);
  const setDate    = useCallback((date: string)            => setState(s => ({ ...s, date, slot: null })), []);
  const setSlot    = useCallback((slot: TimeSlot | null)   => setState(s => ({ ...s, slot })),   []);
  const setForm    = useCallback((form: Partial<BookingState['form']>) =>
    setState(s => ({ ...s, form: { ...s.form, ...form } })), []);
  const reset      = useCallback(() => setState({ ...initial, date: addDays(1) }), []);

  return { state, setStep, setService, setDoctor, setDate, setSlot, setForm, reset };
}
