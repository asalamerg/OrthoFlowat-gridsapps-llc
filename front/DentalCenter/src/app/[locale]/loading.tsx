export default function Loading() {
  return (
    <div className="min-h-[60vh] flex items-center justify-center bg-dental-surface">
      <div className="flex flex-col items-center gap-4">
        <div className="w-12 h-12 border-2 border-primary border-t-transparent rounded-full animate-spin" />
        <div className="text-sm text-gray-400 font-medium">Loading...</div>
      </div>
    </div>
  );
}
