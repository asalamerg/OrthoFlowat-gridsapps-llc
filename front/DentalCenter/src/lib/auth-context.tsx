'use client';

import React, { createContext, useContext, useState, useEffect, useCallback } from 'react';
import Cookies from 'js-cookie';
import { patientLogin, patientLogout, patientRegister } from '@/lib/api';
import type { Patient } from '@/types';

interface AuthContextType {
  patient:       Patient | null;
  token:         string | null;
  isLoading:     boolean;
  isLoggedIn:    boolean;
  login:         (login: string, password: string) => Promise<void>;
  register:      (data: RegisterData) => Promise<{ needsActivation: boolean }>;
  logout:        () => Promise<void>;
  setPatient:    (patient: Patient) => void;
}

interface RegisterData {
  name:      string;
  phone:     string;
  email?:    string;
  password:  string;
}

const AuthContext = createContext<AuthContextType | null>(null);

const TOKEN_KEY   = 'patient_token';
const PATIENT_KEY = 'patient_data';
const COOKIE_OPTS = { expires: 7, sameSite: 'lax' as const, path: '/' };

export function AuthProvider({ children }: { children: React.ReactNode }) {
  const [patient,   setPatient]   = useState<Patient | null>(null);
  const [token,     setToken]     = useState<string | null>(null);
  const [isLoading, setIsLoading] = useState(true);

  // Rehydrate from cookies on mount
  useEffect(() => {
    const savedToken   = Cookies.get(TOKEN_KEY);
    const savedPatient = Cookies.get(PATIENT_KEY);

    if (savedToken && savedPatient) {
      try {
        setToken(savedToken);
        setPatient(JSON.parse(savedPatient));
      } catch {
        Cookies.remove(TOKEN_KEY);
        Cookies.remove(PATIENT_KEY);
      }
    }
    setIsLoading(false);
  }, []);

  const login = useCallback(async (loginId: string, password: string) => {
    const res = await patientLogin({ login: loginId, password });
    const payload = res.data?.data;
    const newToken = payload?.token;
    const newPatient = payload?.patient;

    if (!newToken || !newPatient) {
      throw new Error('Login response missing token or patient data');
    }

    Cookies.set(TOKEN_KEY,   newToken,                   COOKIE_OPTS);
    Cookies.set(PATIENT_KEY, JSON.stringify(newPatient), COOKIE_OPTS);

    setToken(newToken);
    setPatient(newPatient);
  }, []);

  const register = useCallback(async (data: RegisterData) => {
    const res = await patientRegister(data);
    const { token: newToken, patient: newPatient } = res.data.data;

    // Activation flow: if no token is returned, user must activate via email
    if (!newToken) {
      // Store patient data temporarily for post-registration UI
      if (newPatient) {
        Cookies.set(PATIENT_KEY, JSON.stringify(newPatient), { expires: 1, sameSite: 'lax' });
        setPatient(newPatient);
      }
      return { needsActivation: true };
    }

    // Legacy: immediate login (token returned)
    Cookies.set(TOKEN_KEY,   newToken,                   COOKIE_OPTS);
    Cookies.set(PATIENT_KEY, JSON.stringify(newPatient), COOKIE_OPTS);

    setToken(newToken);
    setPatient(newPatient);
    return { needsActivation: false };
  }, []);

  const logout = useCallback(async () => {
    try { await patientLogout(); } catch { /* ignore */ }
    Cookies.remove(TOKEN_KEY, { path: '/' });
    Cookies.remove(PATIENT_KEY, { path: '/' });
    setToken(null);
    setPatient(null);
  }, []);

  return (
    <AuthContext.Provider value={{
      patient,
      token,
      isLoading,
      isLoggedIn: !!token,
      login,
      register,
      logout,
      setPatient,
    }}>
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth(): AuthContextType {
  const ctx = useContext(AuthContext);
  if (!ctx) throw new Error('useAuth must be used inside AuthProvider');
  return ctx;
}
