<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard ' . ucfirst(trim(Auth::user()->role))) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            
            @if(session('success'))
                @php
                    $msgLower = strtolower(session('success'));
                    $isRejectedOrFailed = str_contains($msgLower, 'tolak') || str_contains($msgLower, 'gagal');
                @endphp

                @if($isRejectedOrFailed)
                    <div class="mb-4 p-4 rounded-lg shadow-md font-bold flex items-center gap-2" style="background-color: #dc2626; color: #ffffff; border: 1px solid #b91c1c;">
                        <div>{{ session('success') }}</div>
                    </div>
                @else
                    <div class="mb-4 p-4 rounded-lg shadow-md font-bold flex items-center gap-2" style="background-color: #16a34a; color: #ffffff; border: 1px solid #15803d;">
                        <div>{{ session('success') }}</div>
                    </div>
                @endif
            @endif

            @if(session('error'))
                <div class="mb-4 p-4 rounded-lg shadow-md font-bold flex items-center gap-2" style="background-color: #dc2626; color: #ffffff; border: 1px solid #b91c1c;">
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Selamat Datang, {{ Auth::user()->name }}!</h3>
                        <p class="text-sm text-gray-500">Berikut adalah daftar pengajuan transaksi.</p>
                    </div>
                    @if(trim(strtolower(Auth::user()->role)) == 'staff')
                        <a href="/submissions/create" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-md shadow-sm transition">
                            ➕ Buat Pengajuan Baru
                        </a>
                    @endif
                </div>

                <div class="overflow-x-auto mt-4">
                    <table class="min-w-full divide-y divide-gray-200 border border-gray-100">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengaju</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul & Deskripsi Pengajuan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nominal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lampiran</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($submissions ?? [] as $key => $item)
                                @php
                                    $cleanStatus = strtolower(trim($item->status));
                                    $cleanRole = strtolower(trim(Auth::user()->role));
                                    
                                    
                                    $isYourTurn = false;
                                    if ($cleanRole === 'spv' && $cleanStatus === 'waiting spv approval') {
                                        $isYourTurn = true;
                                    } elseif ($cleanRole === 'manager' && $cleanStatus === 'waiting manager approval') {
                                        $isYourTurn = true;
                                    } elseif (($cleanRole === 'direktur' || $cleanRole === 'director') && $cleanStatus === 'waiting director approval') {
                                        $isYourTurn = true;
                                    } elseif ($cleanRole === 'finance' && str_contains($cleanStatus, 'finance')) {
                                        $isYourTurn = true;
                                    }
                                @endphp
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $key + 1 }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->user->name ?? 'Staff' }}</td>
                                    
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        <div class="font-bold text-gray-900">{{ $item->title }}</div>
                                        <div class="text-xs text-gray-500 mt-1 whitespace-normal max-w-xs leading-relaxed italic">
                                            "{{ $item->description ?? 'Tidak ada deskripsi' }}"
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                            {{ $item->category }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp {{ number_format($item->amount, 0, ',', '.') }}</td>
                                    
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if($item->attachment)
                                            <a href="{{ asset('storage/' . $item->attachment) }}" target="_blank" 
                                               class="inline-flex items-center px-2.5 py-1.5 rounded text-xs font-bold bg-gray-100 text-blue-600 border border-gray-300 hover:bg-blue-50 transition">
                                                📄 Lihat Berkas
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-400 italic">Tanpa Nota</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if($cleanStatus === 'paid')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                Paid
                                            </span>
                                        @elseif($cleanStatus === 'rejected')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                Rejected
                                            </span>
                                        @elseif(str_contains($cleanStatus, 'finance'))
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-cyan-100 text-cyan-800">
                                                Waiting Finance
                                            </span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                {{ $item->status }}
                                            </span>
                                        @endif
                                    </td>
                                    
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex flex-col gap-2">
                                            
                                            <div class="bg-blue-50 p-2 text-[10px] rounded border border-blue-200 text-blue-700 font-mono leading-tight w-fit">
                                                Role: "{{ Auth::user()->role }}" <br>
                                                Status: "{{ $item->status }}"
                                            </div>

                                            <div class="flex gap-2">
                                                
                                                @if($isYourTurn)
                                                    <form action="/submissions/{{ $item->id }}/approve" method="POST" onsubmit="return confirm('Yakin ingin memproses pengajuan ini?')">
                                                        @csrf
                                                        @if($cleanRole === 'finance')
                                                            <button type="submit" style="background-color: #2563eb; color: #ffffff;" class="px-4 py-2 rounded text-xs font-extrabold shadow-md transition duration-150 inline-block text-center whitespace-nowrap hover:opacity-90">
                                                                💰 BAYAR
                                                            </button>
                                                        @else
                                                            <button type="submit" style="background-color: #16a34a; color: #ffffff;" class="px-4 py-2 rounded text-xs font-extrabold shadow-md transition duration-150 inline-block text-center whitespace-nowrap hover:opacity-90">
                                                                SETUJUI
                                                            </button>
                                                        @endif
                                                    </form>
                                                    
                                                    <form action="/submissions/{{ $item->id }}/reject" method="POST" onsubmit="return confirm('Yakin ingin menolak?')">
                                                        @csrf
                                                        <button type="submit" style="background-color: #dc2626; color: #ffffff;" class="px-4 py-2 rounded text-xs font-extrabold shadow-md transition duration-150 inline-block text-center whitespace-nowrap hover:opacity-90">
                                                            TOLAK
                                                        </button>
                                                    </form>
                                                @else
                                                    
                                                    @if($cleanStatus === 'paid')
                                                        <span class="inline-flex items-center px-2.5 py-1 rounded text-xs font-bold bg-green-50 text-green-700 border border-green-300">
                                                            💸 Selesai Dibayar (Lunas)
                                                        </span>
                                                    @elseif($cleanStatus === 'rejected')
                                                        <span class="inline-flex items-center px-2.5 py-1 rounded text-xs font-bold bg-red-50 text-red-700 border border-red-300">
                                                            ❌ Transaksi Telah Ditolak
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center px-2.5 py-1 rounded text-xs font-medium bg-gray-100 text-gray-600 border border-gray-300 italic">
                                                            ✓ Sudah Diproses
                                                        </span>
                                                    @endif
                                                @endif
                                            </div>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-10 text-center text-sm text-gray-400">
                                        Belum ada data pengajuan untuk diproses.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>