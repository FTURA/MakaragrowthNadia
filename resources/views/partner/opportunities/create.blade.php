<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Buka Rekrutmen / Proyek Industri Baru</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4">
            <form method="POST" action="{{ route('partner.opportunities.store') }}"
                  class="bg-white rounded-xl p-6 shadow-sm space-y-4">
                @csrf

                <div>
                    <x-input-label for="category" value="Kategori Kesempatan" />
                    <select id="category" name="category" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm">
                        @foreach ($categories as $key => $label)
                            <option value="{{ $key }}" @selected(old('category') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('category')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="title" value="Judul Posisi / Program" />
                    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                                  :value="old('title')" required placeholder="Contoh: UI/UX Designer Intern" />
                    <x-input-error :messages="$errors->get('title')" class="mt-1" />
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <x-input-label for="organization" value="Nama Perusahaan / Penyelenggara" />
                        <x-text-input id="organization" name="organization" type="text" class="mt-1 block w-full"
                                      :value="old('organization', auth()->user()->name)" required />
                        <x-input-error :messages="$errors->get('organization')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="location" value="Lokasi / Sistem Kerja" />
                        <x-text-input id="location" name="location" type="text" class="mt-1 block w-full"
                                      :value="old('location')" placeholder="Jakarta / Hybrid / Remote" />
                    </div>
                </div>

                <div>
                    <x-input-label for="deadline" value="Batas Akhir Pendaftaran" />
                    <x-text-input id="deadline" name="deadline" type="date" class="mt-1 block w-full"
                                  :value="old('deadline')" />
                </div>

                <div>
                    <x-input-label for="description" value="Deskripsi Pekerjaan / Proyek" />
                    <textarea id="description" name="description" rows="4" required
                              class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm">{{ old('description') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="requirements" value="Kualifikasi Pelamar" />
                    <textarea id="requirements" name="requirements" rows="3"
                              class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm">{{ old('requirements') }}</textarea>
                </div>

                <div class="pt-2 flex items-center gap-3">
                    <x-primary-button>Publikasikan Peluang</x-primary-button>
                    <a href="{{ route('partner.talents') }}" class="text-sm text-gray-500">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>