<x-app-layout>
    <div class="fade-in">
        <!-- Back Button & Title Bar -->
        <div class="px-6 py-4 flex items-center gap-4 border-b border-slate-100">
            <a href="{{ route('members.index') }}" class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center text-slate-600 hover:bg-slate-200 transition-colors">
                <i class="ph ph-arrow-left text-xl"></i>
            </a>
            <h1 class="text-lg font-bold text-slate-900">Detail Anggota</h1>
        </div>

        <!-- Profile Header -->
        <div class="flex flex-col items-center py-8 px-6 border-b border-slate-100">
            <div class="w-24 h-24 rounded-full bg-slate-200 border-4 border-white shadow-xl mb-4 overflow-hidden">
                <img src="{{ $member->avatar_url }}" alt="{{ $member->full_name }}" class="w-full h-full object-cover">
            </div>
            <h2 class="text-xl font-bold text-slate-900">{{ $member->full_name }}</h2>
            <span class="px-3 py-1 bg-{{ $member->status_color }}-100 text-{{ $member->status_color }}-700 rounded-full text-xs font-bold mt-2">
                {{ ucfirst($member->status) }}
            </span>
        </div>

        <!-- Content -->
        <div class="p-6 space-y-4">
            <div class="bg-slate-50 p-4 rounded-2xl flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-primary shadow-sm">
                    <i class="ph ph-identification-card text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-bold uppercase">Nomor Tanda Anggota</p>
                    <p class="font-semibold text-slate-800">{{ $member->member_number }}</p>
                </div>
            </div>

            <div class="bg-slate-50 p-4 rounded-2xl flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-primary shadow-sm">
                    <i class="ph ph-tent text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-bold uppercase">Gugus Depan / Unit</p>
                    <p class="font-semibold text-slate-800">{{ $member->unit->name ?? '-' }}</p>
                </div>
            </div>

            <div class="bg-slate-50 p-4 rounded-2xl flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-primary shadow-sm">
                    <i class="ph ph-users-three text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-bold uppercase">Regu / Sangga</p>
                    <p class="font-semibold text-slate-800">{{ $member->group->name ?? '-' }}</p>
                </div>
            </div>

            <div class="bg-slate-50 p-4 rounded-2xl flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-primary shadow-sm">
                    <i class="ph ph-medal-military text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-bold uppercase">Tingkatan</p>
                    <p class="font-semibold text-slate-800">{{ $member->ranks->first()?->name ?? 'Belum ada tingkatan' }}</p>
                </div>
            </div>

            <div class="bg-slate-50 p-4 rounded-2xl flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-primary shadow-sm">
                    <i class="ph ph-cake text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-bold uppercase">Tempat, Tanggal Lahir</p>
                    <p class="font-semibold text-slate-800">{{ $member->birth_place }}, {{ $member->birth_date->format('d F Y') }}</p>
                </div>
            </div>

            <div class="bg-slate-50 p-4 rounded-2xl flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-primary shadow-sm">
                    <i class="ph ph-gender-intersex text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-bold uppercase">Jenis Kelamin</p>
                    <p class="font-semibold text-slate-800">{{ $member->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                </div>
            </div>

            <div class="bg-slate-50 p-4 rounded-2xl flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-primary shadow-sm">
                    <i class="ph ph-map-pin text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-bold uppercase">Alamat</p>
                    <p class="font-semibold text-slate-800">{{ $member->address }}</p>
                </div>
            </div>

            @if($member->phone)
            <div class="bg-slate-50 p-4 rounded-2xl flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-primary shadow-sm">
                    <i class="ph ph-phone text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-bold uppercase">Kontak</p>
                    <p class="font-semibold text-slate-800">{{ $member->phone }}</p>
                </div>
            </div>
            @endif

            @if($member->email)
            <div class="bg-slate-50 p-4 rounded-2xl flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-primary shadow-sm">
                    <i class="ph ph-envelope text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-bold uppercase">Email</p>
                    <p class="font-semibold text-slate-800">{{ $member->email }}</p>
                </div>
            </div>
            @endif

            <div class="bg-slate-50 p-4 rounded-2xl flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-primary shadow-sm">
                    <i class="ph ph-calendar text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-bold uppercase">Tanggal Bergabung</p>
                    <p class="font-semibold text-slate-800">{{ $member->joined_date->format('d F Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="px-6 pb-8 space-y-3">
            <a href="{{ route('members.edit', $member) }}" class="w-full py-3 border border-primary text-primary rounded-xl font-bold hover:bg-primary hover:text-white transition-colors flex items-center justify-center gap-2">
                <i class="ph ph-pencil-simple"></i>
                Edit Profil
            </a>
            
            <form action="{{ route('members.destroy', $member) }}" method="POST" 
                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus anggota ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full py-3 border border-red-500 text-red-500 rounded-xl font-bold hover:bg-red-500 hover:text-white transition-colors flex items-center justify-center gap-2">
                    <i class="ph ph-trash"></i>
                    Hapus Anggota
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
