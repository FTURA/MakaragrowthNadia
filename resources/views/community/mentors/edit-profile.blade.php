<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Profil Mentor & Kontributor Alumni</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4">
            <form method="POST" action="{{ route('mentors.profile.update') }}"
                  class="bg-white rounded-xl p-6 shadow-sm space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="current_role" value="Jabatan / Peran Saat Ini" />
                    <x-text-input id="current_role" name="current_role" type="text" class="mt-1 block w-full"
                                  :value="old('current_role', $profile->current_role)" required />
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <x-input-label for="company" value="Perusahaan / Institusi" />
                        <x-text-input id="company" name="company" type="text" class="mt-1 block w-full"
                                      :value="old('company', $profile->company)" required />
                    </div>
                    <div>
                        <x-input-label for="alumni_batch" value="Afiliasi Alumni / Angkatan" />
                        <x-text-input id="alumni_batch" name="alumni_batch" type="text" class="mt-1 block w-full"
                                      :value="old('alumni_batch', $profile->alumni_batch)" placeholder="ILUNI FASILKOM 2020" />
                    </div>
                </div>

                <div>
                    <x-input-label for="expertise" value="Bidang Keahlian Mentoring" />
                    <x-text-input id="expertise" name="expertise" type="text" class="mt-1 block w-full"
                                  :value="old('expertise', $profile->expertise)" required
                                  placeholder="Product Management, UI/UX, Persiapan Beasiswa" />
                </div>

                <div>
                    <x-input-label for="bio" value="Bio Singkat & Topik Bimbingan" />
                    <textarea id="bio" name="bio" rows="4"
                              class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm">{{ old('bio', $profile->bio) }}</textarea>
                </div>

                <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="is_available" value="1"
                           @checked(old('is_available', $profile->exists ? $profile->is_available : true))
                           class="rounded border-gray-300 text-blue-950">
                    Tersedia menerima jadwal bimbingan mahasiswa
                </label>

                <div class="pt-2 flex items-center gap-3">
                    <x-primary-button>Simpan Profil Mentor</x-primary-button>
                    <a href="{{ route('mentors.index') }}" class="text-sm text-gray-500">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>