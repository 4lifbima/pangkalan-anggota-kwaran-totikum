<x-app-layout>
    <div class="p-6 space-y-6 fade-in">
        <!-- Search & Filter -->
        <div class="sticky top-0 bg-white z-10 py-2 space-y-3">
            <form action="{{ route('members.index') }}" method="GET" class="relative">
                <i class="ph ph-magnifying-glass absolute left-4 top-3.5 text-slate-400 text-lg"></i>
                <input 
                    type="text" 
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari Nama / NTA..." 
                    class="w-full bg-slate-50 border border-slate-200 rounded-2xl py-3 pl-12 pr-4 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all"
                >
            </form>
            <div class="flex gap-2 overflow-x-auto no-scrollbar pb-1">
                <a href="{{ route('members.index') }}" 
                   class="px-4 py-2 {{ !request('unit') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'bg-slate-50 text-slate-500 border border-slate-100' }} rounded-xl text-xs font-bold shrink-0">
                    Semua
                </a>
                @foreach($units as $unit)
                <a href="{{ route('members.index', ['unit' => $unit->id]) }}" 
                   class="px-4 py-2 {{ request('unit') == $unit->id ? 'bg-primary text-white shadow-md shadow-primary/20' : 'bg-slate-50 text-slate-500 border border-slate-100' }} rounded-xl text-xs font-bold shrink-0">
                    {{ $unit->name }}
                </a>
                @endforeach
            </div>
        </div>

        <!-- List Container -->
        <div class="space-y-3">
            @forelse($members as $member)
            <a href="{{ route('members.show', $member) }}" 
               class="bg-white p-4 rounded-2xl border border-slate-100 flex items-center gap-4 shadow-sm active:scale-[0.98] transition-transform block">
                <div class="relative">
                    <img src="{{ $member->avatar_url }}" class="w-12 h-12 rounded-full object-cover">
                    <span class="absolute bottom-0 right-0 w-3 h-3 bg-{{ $member->status_color }}-500 border-2 border-white rounded-full"></span>
                </div>
                <div class="flex-1">
                    <h4 class="font-bold text-slate-800 text-sm">{{ $member->full_name }}</h4>
                    <p class="text-xs text-slate-500">
                        {{ $member->ranks->first()?->name ?? 'Belum ada tingkatan' }} • {{ $member->unit->name ?? '-' }}
                    </p>
                </div>
                <i class="ph ph-caret-right text-slate-300"></i>
            </a>
            @empty
            <div class="text-center py-16">
                <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="ph ph-users text-3xl text-slate-400"></i>
                </div>
                <h3 class="font-bold text-slate-600 mb-1">Belum ada anggota</h3>
                <p class="text-sm text-slate-400">Mulai tambahkan anggota baru</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($members->hasPages())
        <div class="py-4">
            {{ $members->links() }}
        </div>
        @endif
    </div>
</x-app-layout>
