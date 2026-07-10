<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Pengajuan Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Formulir Pengajuan Transaksi</h3>
                        <p class="text-sm text-gray-500">Silakan isi data di bawah ini dengan lengkap dan benar.</p>
                    </div>
                    <a href="/dashboard" class="text-sm font-semibold text-blue-600 hover:text-blue-800 transition flex items-center gap-1">
                        ← Kembali ke Dashboard
                    </a>
                </div>

               
                <form action="/submissions" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Judul Pengajuan</label>
                        <input type="text" name="title" required placeholder="Contoh: Pembelian Laptop Kantor, ATK, dll" 
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm p-2.5">
                    </div>

                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Kategori Pengajuan</label>
                            <select name="category" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm p-2.5">
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Non-PO">Non-PO</option>
                                <option value="PO Produk">PO Produk</option>
                                <option value="Marketing">Marketing</option>
                                <option value="Operational">Operational</option>
                            </select>
                        </div>

                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Nominal Uang (Rp)</label>
                            <input type="number" name="amount" required placeholder="Contoh: 1500000" min="0"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm p-2.5">
                        </div>
                    </div>

                   
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Deskripsi / Keperluan</label>
                        <textarea name="description" rows="4" required placeholder="Jelaskan detail pengeluaran..." 
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm p-2.5"></textarea>
                    </div>

                  
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Upload Lampiran (Opsional)</label>
                        <input type="file" name="attachment" accept="image/*,.pdf"
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200 cursor-pointer">
                    </div>

                   
                    <div class="flex justify-end pt-4">
                        <button type="submit" 
                                style="background-color: #16a34a; color: #ffffff; padding: 10px 28px; font-size: 14px; font-weight: 800; border-radius: 6px; border: 1px solid #15803d; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);"
                                class="transition duration-150 tracking-wider hover:opacity-90 active:scale-95 transform">
                            AJUKAN
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>