<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Tambah portofolio</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto px-4">
            <form method="POST" action="{{ route('portfolio.store') }}" enctype="multipart/form-data"
                  class="bg-white rounded-xl p-6 shadow-sm space-y-5">
                @csrf

                <div>
                    <x-input-label for="type" value="Jenis" />
                    <select id="type" name="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @foreach ($types as $value => $label)
                            <option value="{{ $value }}" @selected(old('type') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('type')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="title" value="Judul" />
                    <x-text-input id="title" name="title" class="mt-1 block w-full" :value="old('title')" required />
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="issuer" value="Penerbit / penyelenggara" />
                    <x-text-input id="issuer" name="issuer" class="mt-1 block w-full" :value="old('issuer')" />
                    <x-input-error :messages="$errors->get('issuer')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="completed_at" value="Tanggal selesai" />
                    <x-text-input id="completed_at" name="completed_at" type="date" class="mt-1 block w-full"
                                  :value="old('completed_at')" />
                    <x-input-error :messages="$errors->get('completed_at')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="description" value="Deskripsi singkat" />
                    <textarea id="description" name="description" rows="3"
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('description') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="file" value="Bukti (PDF/JPG/PNG, maks. 2 MB)" />
                    <input id="file" name="file" type="file" accept=".pdf,.jpg,.jpeg,.png" class="mt-1 block w-full text-sm">
                    <x-input-error :messages="$errors->get('file')" class="mt-2" />
                </div>

                <div class="flex items-center gap-3">
                    <x-primary-button>Simpan</x-primary-button>
                    <a href="{{ route('portfolio.index') }}" class="text-sm underline text-gray-600">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>