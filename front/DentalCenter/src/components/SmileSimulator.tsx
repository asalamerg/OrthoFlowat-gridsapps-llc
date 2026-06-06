'use client';

import { useState, useRef, useCallback, useEffect } from 'react';
import Link from 'next/link';
import { useLocale } from 'next-intl';
import { motion, AnimatePresence } from 'framer-motion';
import {
  Upload, SlidersHorizontal, Download, RefreshCw,
  Calendar, ChevronLeft, ChevronRight, Eye, EyeOff
} from 'lucide-react';
import { cn } from '@/lib/utils';

// ── Veneer shade options ──────────────────────────────────────────────────
const VENEER_SHADES = [
  { id: 'none',  label: 'Natural',   color: 'transparent' },
  { id: 'a1',    label: 'A1',        color: 'rgba(255,248,220,0.35)' },
  { id: 'b1',    label: 'B1',        color: 'rgba(255,253,230,0.42)' },
  { id: 'bleach',label: 'Bleach',    color: 'rgba(255,255,255,0.50)' },
  { id: 'ultra', label: 'Ultra White', color: 'rgba(255,255,255,0.65)' },
] as const;

type ShadeId = typeof VENEER_SHADES[number]['id'];

export default function SmileSimulator() {
  const locale = useLocale();
  const isRTL  = locale === 'ar';
  const href   = (p: string) => isRTL ? `/ar${p}` : p;

  // ── State ────────────────────────────────────────────────────────────
  const [image,       setImage]       = useState<string | null>(null);
  const [fileName,    setFileName]    = useState('');
  const [whitening,   setWhitening]   = useState(0);     // 0–100
  const [brightness,  setBrightness]  = useState(0);     // -50–50
  const [shade,       setShade]       = useState<ShadeId>('none');
  const [showSplit,   setShowSplit]   = useState(false);
  const [splitPos,    setSplitPos]    = useState(50);    // %
  const [rendered,    setRendered]    = useState<string | null>(null);
  const [isDragging,  setIsDragging]  = useState(false);
  const [processing,  setProcessing]  = useState(false);

  const canvasRef     = useRef<HTMLCanvasElement>(null);
  const origCanvasRef = useRef<HTMLCanvasElement>(null);
  const splitRef      = useRef<HTMLDivElement>(null);
  const fileRef       = useRef<HTMLInputElement>(null);

  // ── Load image onto hidden canvas ─────────────────────────────────
  const loadImage = useCallback((src: string) => {
    const img = new window.Image();
    img.onload = () => {
      // Original (untouched)
      const oc  = origCanvasRef.current!;
      oc.width  = img.width;
      oc.height = img.height;
      oc.getContext('2d')!.drawImage(img, 0, 0);

      // Working canvas
      const wc  = canvasRef.current!;
      wc.width  = img.width;
      wc.height = img.height;
      wc.getContext('2d')!.drawImage(img, 0, 0);

      applyEffects(img);
    };
    img.src = src;
  }, []); // eslint-disable-line

  useEffect(() => { if (image) loadImage(image); }, [image, loadImage]);

  // ── Re-render whenever sliders change ─────────────────────────────
  useEffect(() => {
    if (!image) return;
    const img = new window.Image();
    img.onload = () => applyEffects(img);
    img.src    = image;
  }, [whitening, brightness, shade, image]); // eslint-disable-line

  const applyEffects = (img: HTMLImageElement) => {
    const canvas = canvasRef.current;
    if (!canvas) return;
    setProcessing(true);

    const ctx  = canvas.getContext('2d')!;
    canvas.width  = img.width;
    canvas.height = img.height;

    // 1. Draw original
    ctx.drawImage(img, 0, 0);

    // 2. Brightness via globalAlpha overlay approach
    if (brightness !== 0) {
      ctx.globalCompositeOperation = brightness > 0 ? 'screen' : 'multiply';
      const v = Math.abs(brightness) / 100;
      ctx.fillStyle = brightness > 0
        ? `rgba(255,255,255,${v * 0.35})`
        : `rgba(0,0,0,${v * 0.35})`;
      ctx.globalAlpha = 1;
      ctx.fillRect(0, 0, canvas.width, canvas.height);
      ctx.globalCompositeOperation = 'source-over';
    }

    // 3. Whitening — lighten the central lower third (approximate teeth region)
    if (whitening > 0) {
      const teethY  = Math.floor(canvas.height * 0.45);
      const teethH  = Math.floor(canvas.height * 0.30);
      const teethX  = Math.floor(canvas.width  * 0.25);
      const teethW  = Math.floor(canvas.width  * 0.50);
      const alpha   = (whitening / 100) * 0.55;

      ctx.save();
      // Soft oval gradient over the teeth zone
      const grd = ctx.createRadialGradient(
        canvas.width / 2, teethY + teethH / 2, teethH * 0.1,
        canvas.width / 2, teethY + teethH / 2, teethW * 0.55
      );
      grd.addColorStop(0,   `rgba(255,255,255,${alpha})`);
      grd.addColorStop(0.7, `rgba(255,255,255,${alpha * 0.4})`);
      grd.addColorStop(1,   'rgba(255,255,255,0)');

      ctx.globalCompositeOperation = 'screen';
      ctx.fillStyle = grd;
      ctx.fillRect(teethX, teethY, teethW, teethH);
      ctx.restore();
      ctx.globalCompositeOperation = 'source-over';
    }

    // 4. Veneer shade overlay on same teeth region
    const selectedShade = VENEER_SHADES.find(s => s.id === shade);
    if (selectedShade && selectedShade.color !== 'transparent') {
      const teethY = Math.floor(canvas.height * 0.46);
      const teethH = Math.floor(canvas.height * 0.25);
      const teethX = Math.floor(canvas.width  * 0.28);
      const teethW = Math.floor(canvas.width  * 0.44);

      ctx.save();
      const grd2 = ctx.createRadialGradient(
        canvas.width / 2, teethY + teethH / 2, teethH * 0.05,
        canvas.width / 2, teethY + teethH / 2, teethW * 0.5
      );
      grd2.addColorStop(0,   selectedShade.color);
      grd2.addColorStop(0.6, selectedShade.color);
      grd2.addColorStop(1,   'rgba(255,255,255,0)');

      ctx.globalCompositeOperation = 'screen';
      ctx.fillStyle = grd2;
      ctx.fillRect(teethX, teethY, teethW, teethH);
      ctx.restore();
      ctx.globalCompositeOperation = 'source-over';
    }

    setRendered(canvas.toDataURL('image/jpeg', 0.92));
    setProcessing(false);
  };

  // ── File input handler ─────────────────────────────────────────────
  const handleFile = (file: File) => {
    if (!file.type.startsWith('image/')) return;
    setFileName(file.name);
    const reader = new FileReader();
    reader.onload = (e) => {
      setImage(e.target?.result as string);
      setWhitening(0);
      setBrightness(0);
      setShade('none');
      setShowSplit(false);
    };
    reader.readAsDataURL(file);
  };

  // ── Split slider drag ──────────────────────────────────────────────
  const handleSplitDrag = (clientX: number) => {
    if (!splitRef.current) return;
    const rect = splitRef.current.getBoundingClientRect();
    const pct  = Math.max(5, Math.min(95, ((clientX - rect.left) / rect.width) * 100));
    setSplitPos(pct);
  };

  // ── Download ───────────────────────────────────────────────────────
  const download = () => {
    if (!rendered) return;
    const a    = document.createElement('a');
    a.href     = rendered;
    a.download = 'my-smile-simulation.jpg';
    a.click();
  };

  // ── Reset ──────────────────────────────────────────────────────────
  const reset = () => {
    setWhitening(0);
    setBrightness(0);
    setShade('none');
    setShowSplit(false);
    setSplitPos(50);
  };

  const hasEffect = whitening > 0 || brightness !== 0 || shade !== 'none';

  return (
    <div className="min-h-screen bg-dental-surface">

      {/* Hero */}
      <section
        className="py-16 text-white text-center relative overflow-hidden"
        style={{ background: 'linear-gradient(135deg, #17324D, #0a3d6b, #0D5C9F)' }}
      >
        <div className="absolute inset-0 opacity-[0.06]"
          style={{ backgroundImage: 'radial-gradient(circle,rgba(255,255,255,.9) 1px,transparent 1px)', backgroundSize: '32px 32px' }} />
        <div className="max-w-3xl mx-auto px-4 relative z-10">
          <span className="inline-block bg-white/15 text-white text-xs font-semibold tracking-widest uppercase
                           px-4 py-1.5 rounded-full border border-white/20 mb-5">
            {isRTL ? 'محاكاة الابتسامة' : 'Smile Simulation'}
          </span>
          <h1
            className="text-3xl md:text-4xl font-bold mb-4"
            style={{ fontFamily: 'Cormorant Garamond, serif' }}
          >
            {isRTL ? 'شاهد ابتسامتك الجديدة قبل العلاج' : 'See Your New Smile Before Treatment'}
          </h1>
          <p className="text-white/75 text-base max-w-xl mx-auto">
            {isRTL
              ? 'ارفع صورتك، اضبط درجة التبييض، وشاهد كيف ستبدو ابتسامتك بعد العلاج.'
              : 'Upload your photo, adjust whitening and veneer shade, and preview how your smile could look.'}
          </p>
        </div>
      </section>

      {/* Editor */}
      <section className="py-10 px-4">
        <div className="max-w-5xl mx-auto">
          <div className="grid lg:grid-cols-5 gap-8">

            {/* ── Left: Upload + Controls ─────────────────────────────── */}
            <div className="lg:col-span-2 space-y-5">

              {/* Upload */}
              <div
                className={cn(
                  'bg-white rounded-2xl border-2 border-dashed p-6 text-center cursor-pointer transition-colors',
                  image ? 'border-primary/40 bg-soft-blue/30' : 'border-gray-200 hover:border-primary/50'
                )}
                onClick={() => fileRef.current?.click()}
                onDragOver={(e) => e.preventDefault()}
                onDrop={(e) => { e.preventDefault(); const f = e.dataTransfer.files[0]; if (f) handleFile(f); }}
              >
                <input
                  ref={fileRef}
                  type="file"
                  accept="image/*"
                  className="hidden"
                  onChange={(e) => e.target.files?.[0] && handleFile(e.target.files[0])}
                />
                {image ? (
                  <div>
                    <div className="text-green-600 text-2xl mb-2">✓</div>
                    <div className="text-sm font-semibold text-dark-text truncate">{fileName}</div>
                    <div className="text-xs text-gray-400 mt-1">
                      {isRTL ? 'انقر لتغيير الصورة' : 'Click to change photo'}
                    </div>
                  </div>
                ) : (
                  <div>
                    <Upload size={32} className="mx-auto mb-3 text-gray-300" />
                    <div className="font-semibold text-dark-text text-sm mb-1">
                      {isRTL ? 'ارفع صورتك' : 'Upload Your Photo'}
                    </div>
                    <div className="text-xs text-gray-400">
                      {isRTL ? 'اسحب وأفلت أو انقر للاختيار — JPG, PNG' : 'Drag & drop or click — JPG, PNG'}
                    </div>
                  </div>
                )}
              </div>

              {image && (
                <>
                  {/* Whitening slider */}
                  <div className="bg-white rounded-2xl border border-gray-100 p-5 shadow-card space-y-4">
                    <h3 className={cn('font-bold text-deep-blue flex items-center gap-2', isRTL && 'flex-row-reverse')}>
                      <SlidersHorizontal size={16} className="text-primary" />
                      {isRTL ? 'ضبط التأثيرات' : 'Adjust Effects'}
                    </h3>

                    {/* Whitening */}
                    <div>
                      <div className={cn('flex justify-between text-xs font-medium text-gray-500 mb-1.5', isRTL && 'flex-row-reverse')}>
                        <span>☀️ {isRTL ? 'تبييض الأسنان' : 'Teeth Whitening'}</span>
                        <span className="font-bold text-primary">{whitening}%</span>
                      </div>
                      <input
                        type="range" min={0} max={100} step={1}
                        value={whitening}
                        onChange={e => setWhitening(Number(e.target.value))}
                        className="w-full accent-primary"
                      />
                      <div className={cn('flex justify-between text-[10px] text-gray-300 mt-0.5', isRTL && 'flex-row-reverse')}>
                        <span>{isRTL ? 'بدون تأثير' : 'Natural'}</span>
                        <span>{isRTL ? 'أقصى درجة' : 'Max White'}</span>
                      </div>
                    </div>

                    {/* Brightness */}
                    <div>
                      <div className={cn('flex justify-between text-xs font-medium text-gray-500 mb-1.5', isRTL && 'flex-row-reverse')}>
                        <span>🌟 {isRTL ? 'السطوع' : 'Brightness'}</span>
                        <span className="font-bold text-primary">{brightness > 0 ? `+${brightness}` : brightness}</span>
                      </div>
                      <input
                        type="range" min={-50} max={50} step={1}
                        value={brightness}
                        onChange={e => setBrightness(Number(e.target.value))}
                        className="w-full accent-primary"
                      />
                    </div>

                    {/* Veneer shade */}
                    <div>
                      <div className="text-xs font-medium text-gray-500 mb-2">
                        💎 {isRTL ? 'درجة القشور' : 'Veneer Shade'}
                      </div>
                      <div className="flex gap-1.5 flex-wrap">
                        {VENEER_SHADES.map(s => (
                          <button
                            key={s.id}
                            onClick={() => setShade(s.id)}
                            className={cn(
                              'px-3 py-1.5 rounded-full text-xs font-semibold border-2 transition-all',
                              shade === s.id
                                ? 'border-primary bg-soft-blue text-primary'
                                : 'border-gray-200 text-gray-500 hover:border-primary/50'
                            )}
                          >
                            {s.label}
                          </button>
                        ))}
                      </div>
                    </div>
                  </div>

                  {/* Actions */}
                  <div className="space-y-2">
                    <button
                      onClick={() => setShowSplit(!showSplit)}
                      className="w-full flex items-center justify-center gap-2 bg-white border border-primary
                                 text-primary font-semibold py-2.5 rounded-xl hover:bg-soft-blue transition-colors text-sm"
                    >
                      {showSplit ? <EyeOff size={15} /> : <Eye size={15} />}
                      {showSplit
                        ? (isRTL ? 'إخفاء المقارنة' : 'Hide Comparison')
                        : (isRTL ? 'مقارنة قبل/بعد' : 'Compare Before / After')
                      }
                    </button>

                    <div className="grid grid-cols-2 gap-2">
                      <button
                        onClick={download}
                        disabled={!rendered || !hasEffect}
                        className="flex items-center justify-center gap-1.5 bg-primary text-white
                                   font-semibold py-2.5 rounded-xl hover:bg-primary-700 transition-colors
                                   text-sm disabled:opacity-40 disabled:cursor-not-allowed"
                      >
                        <Download size={14} />
                        {isRTL ? 'حفظ' : 'Save'}
                      </button>
                      <button
                        onClick={reset}
                        className="flex items-center justify-center gap-1.5 bg-gray-100 text-gray-600
                                   font-semibold py-2.5 rounded-xl hover:bg-gray-200 transition-colors text-sm"
                      >
                        <RefreshCw size={14} />
                        {isRTL ? 'إعادة' : 'Reset'}
                      </button>
                    </div>

                    <Link
                      href={href('/booking')}
                      className="flex items-center justify-center gap-2 w-full bg-gold text-deep-blue
                                 font-bold py-3 rounded-xl hover:bg-amber-400 transition-colors text-sm"
                    >
                      <Calendar size={16} />
                      {isRTL ? 'احجز لتحقيق هذه الابتسامة' : 'Book to Achieve This Smile'}
                    </Link>
                  </div>
                </>
              )}

              {/* Disclaimer */}
              <div className="bg-amber-50 border border-amber-200 rounded-xl p-3 text-xs text-amber-700 leading-relaxed">
                {isRTL
                  ? '⚠️ هذه المحاكاة تقريبية للأغراض التعليمية فقط. النتائج الفعلية تختلف بحسب الحالة السريرية لكل مريض.'
                  : '⚠️ This simulation is approximate and for educational purposes only. Actual results vary based on each patient\'s clinical situation.'}
              </div>
            </div>

            {/* ── Right: Preview Canvas ────────────────────────────────── */}
            <div className="lg:col-span-3">
              {!image ? (
                <div className="bg-white rounded-2xl border-2 border-dashed border-gray-200
                                flex flex-col items-center justify-center text-center p-12 h-full min-h-80">
                  <div className="text-6xl mb-4">😁</div>
                  <h3 className="font-bold text-deep-blue text-xl mb-2"
                      style={{ fontFamily: 'Cormorant Garamond, serif' }}>
                    {isRTL ? 'ارفع صورتك لتبدأ' : 'Upload a photo to begin'}
                  </h3>
                  <p className="text-gray-400 text-sm max-w-xs">
                    {isRTL
                      ? 'صورة سيلفي واضحة مع ابتسامة عريضة تعطي أفضل النتائج'
                      : 'A clear selfie with a wide smile gives the best results'}
                  </p>
                </div>
              ) : (
                <div className="bg-white rounded-2xl shadow-card border border-gray-100 overflow-hidden">

                  {/* Canvas header */}
                  <div className={cn(
                    'px-4 py-3 border-b border-gray-100 flex items-center justify-between',
                    isRTL && 'flex-row-reverse'
                  )}>
                    <div className="text-sm font-semibold text-dark-text">
                      {showSplit
                        ? (isRTL ? 'مقارنة: قبل ← → بعد' : 'Comparison: Before ← → After')
                        : (isRTL ? 'معاينة المحاكاة' : 'Simulation Preview')
                      }
                    </div>
                    {processing && (
                      <span className="text-xs text-primary flex items-center gap-1">
                        <span className="w-2 h-2 bg-primary rounded-full animate-pulse" />
                        {isRTL ? 'معالجة...' : 'Processing...'}
                      </span>
                    )}
                  </div>

                  {/* Split comparison view */}
                  <AnimatePresence>
                    {showSplit && image && rendered && (
                      <motion.div
                        initial={{ height: 0 }}
                        animate={{ height: 'auto' }}
                        exit={{ height: 0 }}
                        className="overflow-hidden"
                      >
                        <div
                          ref={splitRef}
                          className="relative select-none cursor-col-resize overflow-hidden"
                          onMouseMove={e => isDragging && handleSplitDrag(e.clientX)}
                          onMouseDown={() => setIsDragging(true)}
                          onMouseUp={() => setIsDragging(false)}
                          onMouseLeave={() => setIsDragging(false)}
                          onTouchMove={e => handleSplitDrag(e.touches[0].clientX)}
                        >
                          {/* After (base) */}
                          <img src={rendered} alt="After" className="w-full block" />

                          {/* Before (clipped) */}
                          <div
                            className="absolute inset-0 overflow-hidden"
                            style={{ clipPath: `inset(0 ${100 - splitPos}% 0 0)` }}
                          >
                            <img src={image} alt="Before" className="w-full block" />
                          </div>

                          {/* Divider */}
                          <div
                            className="absolute top-0 bottom-0 w-0.5 bg-white shadow-xl"
                            style={{ left: `${splitPos}%` }}
                          >
                            <div className="absolute top-1/2 -translate-y-1/2 -translate-x-1/2
                                            w-10 h-10 bg-white rounded-full shadow-xl
                                            flex items-center justify-center border-2 border-primary/20">
                              <ChevronLeft size={10} className="text-primary" />
                              <ChevronRight size={10} className="text-primary" />
                            </div>
                          </div>

                          {/* Labels */}
                          <span className="absolute top-3 left-3 bg-black/60 text-white
                                           text-[10px] font-bold px-2 py-1 rounded-full tracking-wider">
                            {isRTL ? 'قبل' : 'BEFORE'}
                          </span>
                          <span className="absolute top-3 right-3 bg-primary text-white
                                           text-[10px] font-bold px-2 py-1 rounded-full tracking-wider">
                            {isRTL ? 'بعد' : 'AFTER'}
                          </span>
                        </div>
                        <p className="text-center text-xs text-gray-400 py-2">
                          {isRTL ? '← اسحب للمقارنة →' : '← Drag to compare →'}
                        </p>
                      </motion.div>
                    )}
                  </AnimatePresence>

                  {/* Single preview */}
                  {!showSplit && (
                    <div className="relative">
                      {rendered
                        ? <img src={rendered} alt="Simulation" className="w-full block" />
                        : <img src={image}    alt="Original"   className="w-full block" />
                      }
                      {!hasEffect && (
                        <div className="absolute inset-0 flex items-center justify-center bg-black/20">
                          <div className="bg-white/90 backdrop-blur-sm rounded-xl px-4 py-2 text-sm font-semibold text-dark-text">
                            {isRTL ? 'اضبط السلايدرات لمشاهدة التأثيرات' : 'Adjust the sliders to see effects'}
                          </div>
                        </div>
                      )}
                    </div>
                  )}
                </div>
              )}
            </div>
          </div>
        </div>
      </section>

      {/* Hidden canvases for processing */}
      <canvas ref={canvasRef}     className="hidden" />
      <canvas ref={origCanvasRef} className="hidden" />
    </div>
  );
}
