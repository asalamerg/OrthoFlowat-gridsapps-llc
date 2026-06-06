'use client';

import { useState, useRef, useEffect, useCallback } from 'react';
import Link from 'next/link';
import { useLocale } from 'next-intl';
import { motion, AnimatePresence } from 'framer-motion';
import { MessageCircle, X, Send, Bot, Loader2, Calendar } from 'lucide-react';
import { cn } from '@/lib/utils';

interface Message {
  id:      number;
  text:    string;
  from:    'user' | 'bot';
  intent?: 'book' | null;
}

const CLINIC_SYSTEM = `You are the AI assistant for a premium dental center in Ramallah, Palestine.
Reply in the same language the user writes in (Arabic or English). Be warm, concise (2–4 sentences max).

SERVICES & PRICES: Dental Implants ₪850+, Hollywood Smile ₪2,400+, Porcelain Veneers ₪350+/tooth, Orthodontics ₪3,500+, Whitening ₪180+, Pediatric Dentistry, Root Canal, Gum Treatment.
DOCTORS: Dr. Hassan Al-Masri (Orthodontics 12yr), Dr. Muna Barakat (Implantology 9yr), Dr. Laila Nasser (Pediatric 7yr), Dr. Khalid Mansour (Cosmetic 11yr).
HOURS: Sun–Thu 8AM–7PM, Sat 9AM–4PM, Fri emergency only. Location: Ramallah, Palestine.

RULES:
- Never diagnose. For any symptom question → recommend booking a clinical assessment.
- If user asks about booking, prices, or starting treatment → end reply with exactly: [SHOW_BOOKING_CTA]
- Do not fabricate specific doctor availability or exact wait times.`;

export default function FloatingWidgets({
  whatsapp,
  settings,
}: {
  whatsapp?:  string;
  settings?:  Record<string, string>;
}) {
  const locale = useLocale();
  const isRTL  = locale === 'ar';
  const href   = (p: string) => isRTL ? `/ar${p}` : p;

  const [chatOpen, setChatOpen] = useState(false);
  const [loading,  setLoading]  = useState(false);
  const [input,    setInput]    = useState('');
  const [messages, setMessages] = useState<Message[]>([{
    id:   1,
    text: isRTL
      ? '👋 مرحباً! أنا المساعد الذكي لمركز الأسنان. كيف يمكنني مساعدتك اليوم؟'
      : "👋 Hello! I'm the Dental Center AI assistant. How can I help you today?",
    from: 'bot',
  }]);

  const history    = useRef<{ role: 'user' | 'assistant'; content: string }[]>([]);
  const bottomRef  = useRef<HTMLDivElement>(null);

  useEffect(() => { bottomRef.current?.scrollIntoView({ behavior: 'smooth' }); }, [messages]);

  const quickReplies = isRTL
    ? ['احجز استشارة', 'كم تكلفة الزراعة؟', 'هل التقويم مؤلم؟', 'أوقات العمل']
    : ['Book a consultation', 'Implant costs?', 'Is braces painful?', 'Opening hours'];

  const send = useCallback(async (text: string) => {
    if (!text.trim() || loading) return;
    setInput('');
    const userMsg: Message = { id: Date.now(), text, from: 'user' };
    setMessages(p => [...p, userMsg]);
    history.current.push({ role: 'user', content: text });
    setLoading(true);

    try {
      const res  = await fetch('https://api.anthropic.com/v1/messages', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          model:      'claude-sonnet-4-20250514',
          max_tokens: 1000,
          system:     CLINIC_SYSTEM,
          messages:   history.current,
        }),
      });
      if (!res.ok) throw new Error('api');
      const data      = await res.json();
      const raw       = data.content?.[0]?.text ?? '';
      const hasCTA    = raw.includes('[SHOW_BOOKING_CTA]');
      const cleanText = raw.replace('[SHOW_BOOKING_CTA]', '').trim();
      history.current.push({ role: 'assistant', content: cleanText });
      setMessages(p => [...p, { id: Date.now() + 1, text: cleanText, from: 'bot', intent: hasCTA ? 'book' : null }]);
    } catch {
      const fallback = isRTL
        ? 'عذراً، حدث خطأ مؤقت. تواصل معنا عبر واتساب.'
        : 'Sorry, a temporary error occurred. Please reach us via WhatsApp.';
      setMessages(p => [...p, { id: Date.now() + 1, text: fallback, from: 'bot' }]);
    } finally {
      setLoading(false);
    }
  }, [loading, isRTL]);

  const waLink = whatsapp ? `https://wa.me/${whatsapp.replace(/\D/g, '')}` : 'https://wa.me/';
  const side   = isRTL ? 'left-4 lg:left-6' : 'right-4 lg:right-6';

  return (
    <div className={`fixed bottom-20 lg:bottom-8 ${side} z-40 flex flex-col items-end gap-3`}>
      <AnimatePresence>
        {chatOpen && (
          <motion.div
            initial={{ opacity: 0, scale: 0.88, y: 16 }}
            animate={{ opacity: 1, scale: 1, y: 0 }}
            exit={{ opacity: 0, scale: 0.88, y: 16 }}
            transition={{ duration: 0.2 }}
            className="w-80 bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden mb-2"
            dir={isRTL ? 'rtl' : 'ltr'}
          >
            {/* Header */}
            <div className="bg-primary px-4 py-3 flex items-center justify-between">
              <div className="flex items-center gap-3">
                <div className="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                  <Bot size={16} className="text-white" />
                </div>
                <div>
                  <div className="text-white font-semibold text-sm">
                    {isRTL ? 'مساعد مركز الأسنان' : 'Dental Center AI'}
                  </div>
                  <div className="flex items-center gap-1 text-white/70 text-xs">
                    <span className="w-2 h-2 bg-green-400 rounded-full animate-pulse" />
                    {isRTL ? 'متاح الآن' : 'Online now'}
                  </div>
                </div>
              </div>
              <button onClick={() => setChatOpen(false)} className="text-white/70 hover:text-white">
                <X size={18} />
              </button>
            </div>

            {/* Disclaimer */}
            <div className="bg-amber-50 px-3 py-1.5 text-xs text-amber-700 border-b border-amber-100">
              {isRTL ? '⚠️ لا يغني هذا عن التشخيص الطبي.' : '⚠️ AI guidance does not replace clinical diagnosis.'}
            </div>

            {/* Messages */}
            <div className="h-60 overflow-y-auto p-4 flex flex-col gap-3 bg-gray-50/50">
              {messages.map(msg => (
                <div key={msg.id} className={cn('flex flex-col gap-1', msg.from === 'user' ? 'items-end' : 'items-start')}>
                  <div className={cn(
                    'max-w-[85%] rounded-2xl px-3 py-2 text-sm leading-relaxed',
                    msg.from === 'user'
                      ? 'bg-primary text-white rounded-br-sm'
                      : 'bg-white text-dark-text rounded-bl-sm shadow-sm border border-gray-100'
                  )}>
                    {msg.text}
                  </div>
                  {msg.intent === 'book' && (
                    <motion.div
                      initial={{ opacity: 0, y: 6 }} animate={{ opacity: 1, y: 0 }}
                      className="w-full bg-soft-blue rounded-xl p-3 border border-primary/20"
                    >
                      <p className="text-xs text-primary font-medium mb-2">
                        {isRTL ? '📅 هل تريد حجز موعد؟' : '📅 Ready to book?'}
                      </p>
                      <div className="flex gap-2">
                        <Link href={href('/booking')} onClick={() => setChatOpen(false)}
                          className="flex-1 flex items-center justify-center gap-1.5 bg-primary text-white text-xs font-semibold py-2 rounded-lg hover:bg-primary-700 transition-colors">
                          <Calendar size={12} />{isRTL ? 'احجز الآن' : 'Book Now'}
                        </Link>
                        <a href={waLink} target="_blank" rel="noreferrer"
                          className="flex-1 flex items-center justify-center gap-1.5 bg-green-500 text-white text-xs font-semibold py-2 rounded-lg hover:bg-green-600 transition-colors">
                          <MessageCircle size={12} />WhatsApp
                        </a>
                      </div>
                    </motion.div>
                  )}
                </div>
              ))}
              {loading && (
                <div className="flex items-start">
                  <div className="bg-white rounded-2xl rounded-bl-sm px-3 py-2 shadow-sm border border-gray-100 flex items-center gap-1.5">
                    <Loader2 size={13} className="text-primary animate-spin" />
                    <span className="text-xs text-gray-400">{isRTL ? 'يكتب...' : 'Typing...'}</span>
                  </div>
                </div>
              )}
              <div ref={bottomRef} />
            </div>

            {/* Quick replies */}
            <div className="px-3 py-2 flex flex-wrap gap-1.5 border-t border-gray-100 bg-white">
              {quickReplies.map(qr => (
                <button key={qr} onClick={() => send(qr)} disabled={loading}
                  className="text-xs bg-soft-blue hover:bg-primary hover:text-white text-primary px-2.5 py-1.5 rounded-full transition-colors disabled:opacity-50">
                  {qr}
                </button>
              ))}
            </div>

            {/* Input */}
            <div className="px-3 py-2.5 border-t border-gray-100 bg-white flex gap-2">
              <input value={input} onChange={e => setInput(e.target.value)}
                onKeyDown={e => e.key === 'Enter' && !e.shiftKey && send(input)}
                disabled={loading}
                placeholder={isRTL ? 'اكتب رسالتك...' : 'Ask me anything...'}
                className="flex-1 text-sm border border-gray-200 rounded-xl px-3 py-2 outline-none focus:border-primary transition-colors disabled:opacity-50"
              />
              <button onClick={() => send(input)} disabled={loading || !input.trim()}
                className="w-9 h-9 bg-primary rounded-xl flex items-center justify-center text-white hover:bg-primary-700 transition-colors disabled:opacity-40">
                {loading ? <Loader2 size={14} className="animate-spin" /> : <Send size={14} />}
              </button>
            </div>
          </motion.div>
        )}
      </AnimatePresence>

      <a href={waLink} target="_blank" rel="noreferrer"
        className="w-12 h-12 bg-green-500 hover:bg-green-600 rounded-full flex items-center justify-center shadow-lg transition-all hover:scale-110">
        <MessageCircle size={22} className="text-white" />
      </a>

      <motion.button onClick={() => setChatOpen(!chatOpen)}
        whileHover={{ scale: 1.05 }} whileTap={{ scale: 0.95 }}
        className="w-12 h-12 bg-primary hover:bg-primary-700 rounded-full flex items-center justify-center shadow-lg transition-colors">
        {chatOpen ? <X size={22} className="text-white" /> : <Bot size={22} className="text-white" />}
      </motion.button>
    </div>
  );
}
