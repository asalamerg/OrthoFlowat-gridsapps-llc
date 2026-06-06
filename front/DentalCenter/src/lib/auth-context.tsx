'use client';

import React, { createContext, useContext, useState, useEffect, useCallback } from 'react';
import Cookies from 'js-cookie';
import { patientLogin, patientLogout, patientRegister } from '@/lib/api';
import type { Patient } from '@/types';

interface AuthContextType {
  patient:    Patient | null;
  token:      string | null;
  isLoading:  boolean;
  isLoggedIn: boolean;
  login:      (login: string, password: string) => Promise<void>;
  register:   (data: RegisterData) => Promise<void>;
  logout:     () => Promise<void>;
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
    const { token: newToken, patient: newPatient } = res.data.data;

    // Store in cookies — 7 day expiry
    Cookies.set(TOKEN_KEY,   newToken,                      { expires: 7, sameSite: 'lax' });
    Cookies.set(PATIENT_KEY, JSON.stringify(newPatient),    { expires: 7, sameSite: 'lax' });

    setToken(newToken);
    setPatient(newPatient);
  }, []);

  const register = useCallback(async (data: RegisterData) => {
    const res = await patientRegister(data);
    const { token: newToken, patient: newPatient } = res.data.data;

    Cookies.set(TOKEN_KEY,   newToken,                      { expires: 7, sameSite: 'lax' });
    Cookies.set(PATIENT_KEY, JSON.stringify(newPatient),    { expires: 7, sameSite: 'lax' });

    setToken(newToken);
    setPatient(newPatient);
  }, []);

  const logout = useCallback(async () => {
    try { await patientLogout(); } catch { /* ignore */ }
    Cookies.remove(TOKEN_KEY);
    Cookies.remove(PATIENT_KEY);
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
