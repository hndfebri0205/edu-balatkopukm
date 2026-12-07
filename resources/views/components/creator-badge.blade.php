@props(['creator' => null])

@if ($creator)
    @php
        $isAdminCreator = $creator->role === 'admin';
        $roleLabel = $isAdminCreator ? 'Admin' : ($creator->role === 'mentor' ? 'Mentor' : ucfirst($creator->role));
        $badgeClasses = $isAdminCreator
            ? 'bg-amber-200 text-slate-950'
            : 'bg-emerald-200 text-slate-950';
    @endphp
    <span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full border border-slate-900 {$badgeClasses} px-2.5 py-0.5 text-[10px] font-black"]) }}>
        Dibuat oleh {{ $roleLabel }}: {{ $creator->name }}
    </span>
@endif
