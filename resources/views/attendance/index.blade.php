@extends('layouts.app')
@section('page-title', 'Attendance')
@section('content')
<style>
    .upload-page {
    font-family: 'DM Sans', sans-serif;
    -webkit-font-smoothing: antialiased;
    min-height: 100vh;
    background-color: #fff;
    background-image: radial-gradient(#e8e8e8 1px, transparent 1px);
    background-size: 26px 26px;
    background-attachment: fixed;
    position: relative;
    }
    .upload-page::before {
    content: '';
    position: fixed; inset: 0;
    pointer-events: none; z-index: 0;
    }
    .upload-page > * { position: relative; z-index: 1; }
    .font-serif-header { font-family: 'Playfair Display', serif; }
    .section-label {
    font-size: 10px; font-weight: 600; letter-spacing: .12em;
    text-transform: uppercase; color: #aaa;
    }
    /* Keyframes */
    @keyframes fadeUp {
    from { opacity: 0; transform: translateY(28px); }
    to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes headerDrop {
    from { opacity: 0; transform: translateY(-12px); }
    to   { opacity: 1; transform: translateY(0); }
    }
    .reveal       { animation: fadeUp .7s cubic-bezier(.22,.68,0,1.2) both; }
    .reveal-1     { animation-delay: .10s; }
    .reveal-2     { animation-delay: .24s; }
    .reveal-3     { animation-delay: .38s; }
    .page-header  { animation: headerDrop .6s ease both; }
    /* Upload card */
    .upload-card {
    background: #fff;
    border: 1px solid #EFEFEF;
    border-radius: 1rem;
    box-shadow: 0 1px 3px rgba(0,0,0,.04);
    transition: box-shadow .2s ease, border-color .2s ease;
    }
    .upload-card:hover { box-shadow: 0 6px 20px -4px rgba(0,0,0,.08); border-color: #ddd; }
    /* Drop zone */
    .drop-zone {
    border: 1.5px dashed #E0E0E0;
    border-radius: .75rem;
    transition: border-color .18s ease, background .18s ease;
    }
    .drop-zone:hover, .drop-zone.dragover {
    border-color: #111;
    background: #F7F7F7;
    }
    /* Table rows */
    .history-row { transition: background .15s ease; }
    .history-row:hover { background: #FAFAFA; }
    /* Action buttons */
    .btn-view {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 11px; font-weight: 500;
    color: #555; background: #F4F4F4;
    border: 1px solid #EFEFEF;
    padding: 5px 10px; border-radius: 8px;
    text-decoration: none;
    transition: background .15s ease, color .15s ease, transform .15s cubic-bezier(.34,1.56,.64,1);
    }
    .btn-view:hover { background: #EBEBEB; color: #111; transform: translateY(-1px); }
    .btn-delete {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 11px; font-weight: 500;
    color: #EF4444; background: #FEF2F2;
    border: 1px solid #FECACA;
    padding: 5px 10px; border-radius: 8px;
    cursor: pointer;
    transition: background .15s ease, transform .15s cubic-bezier(.34,1.56,.64,1);
    }
    .btn-delete:hover { background: #FEE2E2; transform: translateY(-1px); }
    /* Scrollbar */
    ::-webkit-scrollbar { width: 5px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #ddd; border-radius: 10px; }
</style>
<div class="upload-page px-6 sm:px-10 lg:px-14 pt-0 md:pt-10 pb-10">
    <div class="max-w-4xl mx-auto space-y-10">
        {{-- ── Page Header ── --}}
        <div class="page-header hidden md:block">
            <div class="flex items-center gap-2 mb-2">
                <a href="{{ route('attendance.index') }}" class="section-label hover:text-black transition-colors">Attendance</a>
                <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="section-label text-gray-600">Uploads</span>
            </div>
            <div>
                <h1 class="font-serif-header text-2xl md:text-3xl leading-tight">Attendance</h1>
                <p class="text-sm text-gray-400 mt-3">Upload your attendance machine export file to generate a report.</p>
            </div>
        </div>
        {{-- ── Flash Messages ── --}}
        @if (session('success'))
        <div class="reveal reveal-1 flex items-center gap-3 border border-green-100 bg-green-50 text-green-700 text-sm px-4 py-3 rounded-2xl">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            {{ session('success') }}
        </div>
        @endif
        @if ($errors->any())
        <div class="reveal reveal-1 flex items-start gap-3 border border-red-100 bg-red-50 text-red-600 text-sm px-4 py-3 rounded-2xl">
            <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        {{-- ── Upload Card ── --}}
        <div class="reveal reveal-1 upload-card p-6">
            <div class="flex items-start gap-5">
                {{-- Icon --}}
                <div class="flex-shrink-0 w-10 h-10 bg-[#F4F4F4] rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <h2 class="text-sm font-semibold text-gray-800">Upload Attendance File</h2>
                    <p class="text-xs text-gray-400 mt-0.5">
                        Accepted: <span class="font-medium text-gray-600">.xls</span> or
                        <span class="font-medium text-gray-600">.xlsx</span> from your attendance machine.
                    </p>
                    <form action="{{ route('attendance.upload.store') }}" method="POST"
                        enctype="multipart/form-data"
                        class="mt-5 flex flex-col sm:flex-row gap-3 items-start sm:items-center">
                        @csrf
                        {{-- File Input --}}
                        <label class="flex-1 w-full cursor-pointer">
                            <div class="drop-zone flex items-center gap-3 px-4 py-3">
                                <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                </svg>
                                <span class="text-sm text-gray-400" id="file-label">Choose file or drag here</span>
                            </div>
                            <input type="file" name="attendance_file" accept=".xls,.xlsx" required class="hidden"
                                onchange="document.getElementById('file-label').textContent = this.files[0]?.name ?? 'Choose file'">
                        </label>
                        {{-- Submit — dark button matching "New doc" in Workspace --}}
                        <button type="submit"
                            class="flex items-center gap-2 bg-gray-900 hover:bg-black text-white text-xs font-semibold px-5 py-3 rounded-xl transition-colors whitespace-nowrap active:scale-95 shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            Upload record
                        </button>
                    </form>
                </div>
            </div>
        </div>
        {{-- ── Upload History ── --}}
        @if ($uploads->isNotEmpty())
        <div class="reveal reveal-2">
            <div class="flex items-center justify-between mb-4">
                <p class="section-label">Upload History</p>
                <span class="text-[11px] text-gray-400">{{ $uploads->count() }} {{ Str::plural('upload', $uploads->count()) }}</span>
            </div>
            <div class="upload-card overflow-auto max-h-[480px]">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-[#EFEFEF]">
                            <th class="text-left px-5 py-3.5 text-[10px] font-semibold uppercase tracking-widest text-gray-400">File</th>
                            <th class="text-left px-4 py-3.5 text-[10px] font-semibold uppercase tracking-widest text-gray-400 hidden sm:table-cell">Period</th>
                            <th class="text-left px-4 py-3.5 text-[10px] font-semibold uppercase tracking-widest text-gray-400 hidden md:table-cell">Employees</th>
                            <th class="text-left px-4 py-3.5 text-[10px] font-semibold uppercase tracking-widest text-gray-400">Uploaded</th>
                            <th class="text-right px-5 py-3.5 text-[10px] font-semibold uppercase tracking-widest text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EFEFEF]">
                        @foreach ($uploads as $upload)
                        <tr class="history-row">
                            {{-- Filename --}}
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-[#F4F4F4] rounded-lg flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <span class="font-medium text-gray-800 truncate max-w-[180px] text-sm">
                                    {{ $upload->original_filename }}
                                    </span>
                                </div>
                            </td>
                            {{-- Period --}}
                            <td class="px-4 py-3.5 text-gray-500 whitespace-nowrap text-sm hidden sm:table-cell">
                                {{ $upload->period_start->format('d M Y') }}
                                <span class="text-gray-300 mx-1">–</span>
                                {{ $upload->period_end->format('d M Y') }}
                            </td>
                            {{-- Employees --}}
                            <td class="px-4 py-3.5 hidden md:table-cell">
                                <span class="text-[11px] font-semibold bg-[#F4F4F4] text-gray-600 px-2.5 py-1 rounded-full">
                                {{ $upload->total_employees }} employees
                                </span>
                            </td>
                            {{-- Uploaded at --}}
                            <td class="px-4 py-3.5 text-gray-400 text-xs whitespace-nowrap">
                                {{ $upload->created_at->diffForHumans() }}
                            </td>
                            {{-- Actions --}}
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('attendance.show', $upload) }}" class="btn-view">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        View
                                    </a>
                                    <form action="{{ route('attendance.upload.destroy', $upload) }}" method="POST"
                                        onsubmit="return confirm('Delete this upload and all its data?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
        {{-- ── Empty State ── --}}
        <div class="reveal reveal-2 upload-card py-20 flex flex-col items-center justify-center text-center">
            <div class="w-12 h-12 bg-[#F4F4F4] rounded-2xl flex items-center justify-center mb-4">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <p class="text-sm font-semibold text-gray-700">No uploads yet</p>
            <p class="text-xs text-gray-400 mt-1">Upload your first attendance file to get started.</p>
        </div>
        @endif
    </div>
</div>
@endsection
