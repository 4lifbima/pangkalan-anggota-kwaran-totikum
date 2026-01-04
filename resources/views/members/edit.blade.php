<x-app-layout>
    <div class="p-6 space-y-6 fade-in">
        <!-- Back Button & Title -->
        <div class="flex items-center gap-4">
            <a href="{{ route('members.show', $member) }}" class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center text-slate-600 hover:bg-slate-200 transition-colors">
                <i class="ph ph-arrow-left text-xl"></i>
            </a>
            <h2 class="text-xl font-bold text-slate-900">Edit Anggota</h2>
        </div>
        
        <form action="{{ route('members.update', $member) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            
            <!-- Photo Upload Placeholder -->
            <div class="flex flex-col items-center justify-center p-6 border-2 border-dashed border-slate-200 rounded-3xl bg-slate-50">
                <img src="{{ $member->avatar_url }}" class="w-16 h-16 rounded-full object-cover mb-2">
                <span class="text-xs font-bold text-primary">Ubah Foto</span>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama Lengkap</label>
                <input 
                    type="text" 
                    name="full_name"
                    value="{{ old('full_name', $member->full_name) }}"
                    class="w-full p-4 bg-slate-50 rounded-2xl border border-slate-200 focus:border-primary focus:ring-1 focus:ring-primary outline-none text-sm font-medium"
                    required
                >
                <x-input-error :messages="$errors->get('full_name')" class="mt-2" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">NTA</label>
                    <input 
                        type="text" 
                        name="member_number"
                        value="{{ old('member_number', $member->member_number) }}"
                        class="w-full p-4 bg-slate-50 rounded-2xl border border-slate-200 focus:border-primary outline-none text-sm font-medium"
                        required
                    >
                    <x-input-error :messages="$errors->get('member_number')" class="mt-2" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Tanggal Lahir</label>
                    <input 
                        type="date" 
                        name="birth_date"
                        value="{{ old('birth_date', $member->birth_date->format('Y-m-d')) }}"
                        class="w-full p-4 bg-slate-50 rounded-2xl border border-slate-200 focus:border-primary outline-none text-sm font-medium text-slate-500"
                        required
                    >
                    <x-input-error :messages="$errors->get('birth_date')" class="mt-2" />
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Tempat Lahir</label>
                    <input 
                        type="text" 
                        name="birth_place"
                        value="{{ old('birth_place', $member->birth_place) }}"
                        class="w-full p-4 bg-slate-50 rounded-2xl border border-slate-200 focus:border-primary outline-none text-sm font-medium"
                        required
                    >
                    <x-input-error :messages="$errors->get('birth_place')" class="mt-2" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Jenis Kelamin</label>
                    <select 
                        name="gender"
                        class="w-full p-4 bg-slate-50 rounded-2xl border border-slate-200 focus:border-primary outline-none text-sm font-medium text-slate-700"
                        required
                    >
                        <option value="L" {{ old('gender', $member->gender) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('gender', $member->gender) == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    <x-input-error :messages="$errors->get('gender')" class="mt-2" />
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Alamat</label>
                <textarea 
                    name="address"
                    rows="2"
                    class="w-full p-4 bg-slate-50 rounded-2xl border border-slate-200 focus:border-primary outline-none text-sm font-medium resize-none"
                    required
                >{{ old('address', $member->address) }}</textarea>
                <x-input-error :messages="$errors->get('address')" class="mt-2" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">No. Telepon</label>
                    <input 
                        type="text" 
                        name="phone"
                        value="{{ old('phone', $member->phone) }}"
                        class="w-full p-4 bg-slate-50 rounded-2xl border border-slate-200 focus:border-primary outline-none text-sm font-medium"
                    >
                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Email</label>
                    <input 
                        type="email" 
                        name="email"
                        value="{{ old('email', $member->email) }}"
                        class="w-full p-4 bg-slate-50 rounded-2xl border border-slate-200 focus:border-primary outline-none text-sm font-medium"
                    >
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Tingkatan</label>
                <select 
                    name="unit_id"
                    class="w-full p-4 bg-slate-50 rounded-2xl border border-slate-200 focus:border-primary outline-none text-sm font-medium text-slate-700"
                    required
                >
                    @foreach($units as $unit)
                    <option value="{{ $unit->id }}" {{ old('unit_id', $member->unit_id) == $unit->id ? 'selected' : '' }}>{{ $unit->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('unit_id')" class="mt-2" />
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Regu / Sangga / Ambalan</label>
                <select 
                    name="group_id"
                    class="w-full p-4 bg-slate-50 rounded-2xl border border-slate-200 focus:border-primary outline-none text-sm font-medium text-slate-700"
                >
                    <option value="">Tidak ada regu</option>
                    @foreach($groups as $group)
                    <option value="{{ $group->id }}" {{ old('group_id', $member->group_id) == $group->id ? 'selected' : '' }}>{{ $group->name }} - {{ $group->unit->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('group_id')" class="mt-2" />
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Status</label>
                <select 
                    name="status"
                    class="w-full p-4 bg-slate-50 rounded-2xl border border-slate-200 focus:border-primary outline-none text-sm font-medium text-slate-700"
                    required
                >
                    <option value="active" {{ old('status', $member->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ old('status', $member->status) == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    <option value="graduate" {{ old('status', $member->status) == 'graduate' ? 'selected' : '' }}>Lulus</option>
                    <option value="resign" {{ old('status', $member->status) == 'resign' ? 'selected' : '' }}>Mengundurkan Diri</option>
                </select>
                <x-input-error :messages="$errors->get('status')" class="mt-2" />
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full py-4 bg-primary text-white rounded-2xl font-bold shadow-lg shadow-primary/30 active:scale-95 transition-transform">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
