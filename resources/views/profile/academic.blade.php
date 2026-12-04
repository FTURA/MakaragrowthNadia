<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Profil akademik</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto px-4">
            <form method="POST" action="{{ route('academic.update') }}"
                  class="bg-white rounded-xl p-6 shadow-sm space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="nim" value="NIM" />
                    <x-text-input id="nim" name="nim" class="mt-1 block w-full"
                                  :value="old('nim', $profile->nim)" />
                    <x-input-error :messages="$errors->get('nim')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="jurusan" value="Jurusan" />
                    <select id="jurusan" name="jurusan"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        <option value="">Pilih jurusan</option>
                        @foreach ($jurusanList as $j)
                            <option value="{{ $j }}" @selected(old('jurusan', $profile->jurusan) === $j)>{{ $j }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('jurusan')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="angkatan" value="Angkatan (tahun masuk)" />
                    <x-text-input id="angkatan" name="angkatan" type="number" class="mt-1 block w-full"
                                  :value="old('angkatan', $profile->angkatan)" />
                    <x-input-error :messages="$errors->get('angkatan')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="minat" value="Minat (pisahkan dengan koma)" />
                    <x-text-input id="minat" name="minat" class="mt-1 block w-full"
                                  placeholder="data, web, bisnis"
                                  :value="old('minat', implode(', ', $profile->minat ?? []))" />
                    <x-input-error :messages="$errors->get('minat')" class="mt-2" />
                </div>

                <x-primary-button>Simpan profil</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>