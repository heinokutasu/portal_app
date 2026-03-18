@extends('layouts.app')
 
@section('page-title', 'Dashboard')
 
@section('content')
<main class="flex-1 overflow-y-auto pb-28 md:pb-12">
  <div class="max-w-4xl mx-auto px-6 sm:px-10 lg:px-14 py-10 space-y-12">
 
    {{-- ── PAGE HEADER ────────────────────────── --}}
    <div class="reveal reveal-1 flex items-start justify-between gap-4 flex-wrap">
      <div>
        <h2 class="text-4xl sm:text-5xl font-serif-header leading-tight mb-10">{{ $greeting ?? 'Hello' }}, </br><em>{{ auth()->user()->name ?? 'Alex' }}.</em></h2>
        <p class="text-gray-500 text-base sm:text-lg">You have no pending work today.</p>
      </div>
    </div>
 
  </div>
</main>
@endsection
 
@section('scripts')
/* ── Animate progress bars on load ─────── */
const progressObserver = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.querySelectorAll('.progress-fill').forEach(bar => {
        const w = bar.dataset.width;
        bar.style.transition = 'transform 1.1s cubic-bezier(.22,.68,0,1.2)';
        bar.style.transform = `scaleX(${w})`;
      });
      progressObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.3 });
 
document.querySelectorAll('.progress-fill').forEach(b => {
  b.style.transform = 'scaleX(0)';
});
document.querySelectorAll('.reveal').forEach(el => progressObserver.observe(el));

@endsection