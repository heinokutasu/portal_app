@extends('layouts.app')
@section('page-title', 'Attendance')
@section('content')

<style>
    /* ── Core Style ── */
    .warning-page {
        font-family: 'Inter', sans-serif;
        -webkit-font-smoothing: antialiased;
        background-color: #fff;
        background-image: radial-gradient(#e8e8e8 1px, transparent 1px);
        background-size: 26px 26px;
        background-attachment: fixed;
    }

    .font-serif-header { font-family: 'Playfair Display', serif; }

    /* ── Components ── */
    .warning-card {
        background: #fff;
        border: 1px solid #EFEFEF;
        border-radius: 1.25rem;
        box-shadow: 0 10px 30px -12px rgba(0,0,0,0.05);
    }

    .list-container {
        background: #F7F7F7;
        border-radius: 1rem;
        border: 1px solid #EFEFEF;
    }

    /* ── Buttons ── */
    .btn-replace {
        background: #111;
        color: #fff;
        transition: all 0.2s ease;
    }
    .btn-replace:hover { background: #000; transform: translateY(-1px); }
    
    .btn-cancel {
        background: #fff;
        color: #666;
        border: 1px solid #EFEFEF;
        transition: all 0.2s ease;
    }
    .btn-cancel:hover { background: #F7F7F7; color: #111; }

    /* ── Animations ── */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .reveal { animation: fadeUp 0.6s cubic-bezier(0.22, 1, 0.36, 1) both; }
</style>

<div class="warning-page min-h-screen flex items-center justify-center px-6 py-12">
    <div class="max-w-md w-full space-y-8 reveal">
        
        <div class="text-center">
            <div class="inline-flex items-center justify-center w-14 h-14 bg-amber-50 rounded-2xl mb-6">
                <svg class="w-7 h-7 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h1 class="font-serif-header text-4xl text-gray-900">Duplicate Entries</h1>
            <p class="text-sm text-gray-400 mt-3">
                We found <strong>{{ $duplicateInfo['count'] }}</strong> existing record(s) for this period.
            </p>
        </div>

        <div class="warning-card p-8">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">Affected Employees</p>
            
            <div class="list-container max-h-48 overflow-y-auto mb-8 p-2">
                <ul class="divide-y divide-gray-200/50">
                    @foreach($duplicateInfo['employees'] as $item)
                        <li class="px-4 py-3 text-sm text-gray-700 font-medium">
                            {{ $item }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <form method="POST" action="{{ route('attendance.upload.confirmed') }}" class="space-y-3">
                @csrf
                <p class="text-xs text-center text-gray-500 mb-6 px-4">
                    Replacing these will overwrite any manual adjustments or reasons previously saved for these specific entries.
                </p>
                
                <div class="flex flex-col gap-3">
                    <button type="submit" name="action" value="replace" class="btn-replace w-full py-4 text-xs font-bold rounded-xl shadow-lg shadow-gray-200">
                        Yes, Replace Entries
                    </button>
                    <button type="submit" name="action" value="cancel" class="btn-cancel w-full py-4 text-xs font-bold rounded-xl">
                        Cancel Upload
                    </button>
                </div>
            </form>
        </div>

        <p class="text-center text-[11px] text-gray-400">
            This action cannot be undone once confirmed.
        </p>
    </div>
</div>

@endsection