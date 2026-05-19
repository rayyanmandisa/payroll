<div class="space-y-8">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 animate-fade-in-up">
        <div>
            <h1 class="text-2xl font-bold text-white flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-accent-500/15 flex items-center justify-center">
                    <svg class="w-5 h-5 text-accent-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                </div>
                Data Karyawan
            </h1>
            <p class="text-gray-500 mt-1 ml-[52px]">Kelola data karyawan perusahaan</p>
        </div>
        <div class="badge-purple">
            <svg class="w-3.5 h-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
            {{ $employees->count() }} Karyawan
        </div>
    </div>

    {{-- Flash Message --}}
    @if (session()->has('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="flex items-center gap-3 px-5 py-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-300">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Form Card --}}
    <div class="glass-card p-6 lg:p-8 animate-fade-in-up" style="opacity:0; animation-delay:.1s">
        <h2 class="text-lg font-semibold text-white mb-6 flex items-center gap-2">
            @if($isEditMode)
                <svg class="w-5 h-5 text-neon-orange" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                <span>Edit Karyawan</span>
            @else
                <svg class="w-5 h-5 text-accent-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                <span>Tambah Karyawan Baru</span>
            @endif
        </h2>

        <form wire:submit.prevent="store">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="modern-label">NIK</label>
                    <input type="text" wire:model="nik" class="modern-input" placeholder="Masukkan NIK...">
                    @error('nik') <p class="mt-1.5 text-xs text-red-400 animate-fade-in">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="modern-label">Nama Lengkap</label>
                    <input type="text" wire:model="name" class="modern-input" placeholder="Masukkan nama...">
                    @error('name') <p class="mt-1.5 text-xs text-red-400 animate-fade-in">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="modern-label">No. Telepon</label>
                    <input type="text" wire:model="phone" class="modern-input" placeholder="08xx-xxxx-xxxx">
                    @error('phone') <p class="mt-1.5 text-xs text-red-400 animate-fade-in">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="modern-label">Jabatan</label>
                    <input type="text" wire:model="position" class="modern-input" placeholder="Masukkan jabatan...">
                    @error('position') <p class="mt-1.5 text-xs text-red-400 animate-fade-in">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center gap-3 mt-6">
                <button type="submit" class="btn-gradient text-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        @if($isEditMode)
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182M2.985 19.644l3.181-3.182"/>
                        @else
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                        @endif
                    </svg>
                    {{ $isEditMode ? 'Update Data' : 'Simpan Data' }}
                </button>
                @if($isEditMode)
                    <button type="button" wire:click="resetForm" class="px-5 py-3 rounded-xl text-sm font-medium text-gray-400 bg-white/5 border border-white/10 hover:bg-white/10 hover:text-white transition-all duration-200">
                        Batal
                    </button>
                @endif
            </div>
        </form>
    </div>

    {{-- Search & Table --}}
    <div class="glass-card overflow-hidden animate-fade-in-up" style="opacity:0; animation-delay:.2s">
        {{-- Search Bar --}}
        <div class="p-6 border-b border-white/5">
            <div class="relative max-w-md">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
                <input type="text" wire:model.live.debounce.300ms="search" class="modern-input pl-11" placeholder="Cari karyawan...">
            </div>
        </div>

        {{-- Table --}}
        @if($employees->count() > 0)
            <div class="overflow-x-auto">
                <table class="modern-table">
                    <thead>
                        <tr class="border-b border-white/5">
                            <th>#</th>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Telepon</th>
                            <th>Jabatan</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $i => $emp)
                            <tr class="group" wire:key="emp-{{ $emp->id }}">
                                <td>
                                    <span class="text-gray-500 text-xs font-mono">{{ $i + 1 }}</span>
                                </td>
                                <td>
                                    <span class="font-mono text-accent-300 bg-accent-500/10 px-2 py-1 rounded-lg text-xs">{{ $emp->nik }}</span>
                                </td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-accent-500 to-neon-blue flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                            {{ strtoupper(substr($emp->name, 0, 1)) }}
                                        </div>
                                        <span class="font-medium text-white">{{ $emp->name }}</span>
                                    </div>
                                </td>
                                <td class="text-gray-400">{{ $emp->phone }}</td>
                                <td><span class="badge-green">{{ $emp->position }}</span></td>
                                <td>
                                    <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                        <button wire:click="edit({{ $emp->id }})" class="p-2 rounded-lg text-neon-blue hover:bg-neon-blue/10 transition-all duration-200" title="Edit">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                        </button>
                                        <button wire:click="delete({{ $emp->id }})" wire:confirm="Yakin ingin menghapus data {{ $emp->name }}?" class="p-2 rounded-lg text-red-400 hover:bg-red-500/10 transition-all duration-200" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            {{-- Empty State --}}
            <div class="flex flex-col items-center justify-center py-16 px-6">
                <div class="w-20 h-20 rounded-full bg-white/5 flex items-center justify-center mb-4">
                    <svg class="w-10 h-10 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-400">Belum ada data karyawan</h3>
                <p class="text-sm text-gray-600 mt-1">Mulai tambahkan karyawan menggunakan form di atas</p>
            </div>
        @endif
    </div>
</div>