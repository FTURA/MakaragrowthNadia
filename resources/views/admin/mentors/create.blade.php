<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">Tambah Mentor Baru</h2>
            <a href="{{ route('mentors.index') }}" class="text-sm font-medium text-blue-700 hover:underline">
                ← Kembali ke Daftar Mentor
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4">
            <form method="POST" action="{{ route('admin.mentors.store') }}" class="bg-white rounded-xl p-6 shadow-sm space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Lengkap & Gelar</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           placeholder="Contoh: Raka Pratama, S.Kom."
                           class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm">
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email Login</label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               placeholder="mentor@makaragrowth.test"
                               class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm">
                        @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Password Awal</label>
                        <input type="password" name="password" required
                               placeholder="Minimal 8 karakter"
                               class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm">
                        @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Afiliasi Alumni (ILUNI)</label>
                    <input type="text" name="alumni_batch" value="{{ old('alumni_batch') }}"
                           placeholder="Contoh: ILUNI Fasilkom UI 2018"
                           class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm">
                    @error('alumni_batch') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Jabatan / Posisi</label>
                        <input type="text" name="current_role" value="{{ old('current_role') }}" required
                               placeholder="Contoh: Senior Product Manager"
                               class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm">
                        @error('current_role') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Perusahaan / Instansi</label>
                        <input type="text" name="company" value="{{ old('company') }}" required
                               placeholder="Contoh: PT GoTo Gojek Tokopedia"
                               class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm">
                        @error('company') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Keahlian</label>
                    <input type="text" name="expertise" value="{{ old('expertise') }}" required
                           placeholder="Contoh: Product Management, Karier Tech, Review CV & Portofolio"
                           class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm">
                    @error('expertise') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Bio Singkat</label>
                    <textarea name="bio" rows="3"
                              placeholder="Jelaskan pengalaman dan topik bimbingan yang ditawarkan..."
                              class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm">{{ old('bio') }}</textarea>
                    @error('bio') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="pt-2 flex justify-end gap-3">
                    <a href="{{ route('mentors.index') }}"
                       class="rounded-md border border-gray-300 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50">
                        Batal
                    </a>
                    <button type="submit"
                            class="rounded-md bg-blue-950 px-5 py-2 text-xs font-semibold text-white hover:bg-blue-900">
                        Simpan Mentor
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>