@if(session('success'))
    <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3.5 flex items-start gap-3 text-sm text-emerald-900 shadow-2xs">
        <i data-lucide="circle-check" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5"></i>
        <div class="font-medium">{{ session('success') }}</div>
    </div>
@endif

@if(session('error'))
    <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3.5 flex items-start gap-3 text-sm text-rose-900 shadow-2xs">
        <i data-lucide="circle-x" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5"></i>
        <div class="font-medium">{{ session('error') }}</div>
    </div>
@endif

@if($errors->any())
    <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3.5 text-sm text-rose-900 shadow-2xs">
        <div class="flex items-center gap-2 font-semibold mb-1.5">
            <i data-lucide="triangle-alert" class="w-4 h-4 text-rose-600"></i>
            <span>Please correct the following errors:</span>
        </div>
        <ul class="list-disc list-inside space-y-0.5 text-rose-800 text-xs sm:text-sm">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif
