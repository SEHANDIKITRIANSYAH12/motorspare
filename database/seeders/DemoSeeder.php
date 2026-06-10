<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Sparepart;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\Supplier;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedCategories();
        $this->seedSuppliers();
        $this->seedSpareparts();
        $this->seedStockMovements();
    }

    private function seedCategories(): void
    {
        $categories = [
            'Mesin',
            'Transmisi',
            'Rem',
            'Kelistrikan',
            'Body & Rangka',
            'Ban & Velg',
            'Oli & Pelumas',
            'Suspensi',
            'Aksesoris',
        ];

        foreach ($categories as $nama) {
            Category::create(['nama' => $nama]);
        }
    }

    private function seedSuppliers(): void
    {
        $suppliers = [
            ['nama' => 'PT Sumber Sparepart Jaya', 'telepon' => '021-5551234', 'alamat' => 'Jl. Industri Raya No. 12, Jakarta Utara'],
            ['nama' => 'CV Mitra Motor Parts', 'telepon' => '031-7778899', 'alamat' => 'Jl. Raya Darmo 45, Surabaya'],
            ['nama' => 'UD Berkah Onderdil', 'telepon' => '022-3334455', 'alamat' => 'Jl. Soekarno Hatta 88, Bandung'],
            ['nama' => 'PT Nusantara Otomotif', 'telepon' => '024-8899001', 'alamat' => 'Jl. Pemuda 21, Semarang'],
            ['nama' => 'Toko Jaya Motor', 'telepon' => '0274-556677', 'alamat' => 'Jl. Malioboro 5, Yogyakarta'],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }

    private function seedSpareparts(): void
    {
        $spareparts = [
            ['kode' => 'SP-001', 'nama' => 'Kampas Rem Depan', 'category_id' => 3, 'supplier_id' => 1, 'harga' => 85000],
            ['kode' => 'SP-002', 'nama' => 'Kampas Rem Belakang', 'category_id' => 3, 'supplier_id' => 1, 'harga' => 75000],
            ['kode' => 'SP-003', 'nama' => 'Oli Mesin 1L Shell Advance', 'category_id' => 7, 'supplier_id' => 2, 'harga' => 45000],
            ['kode' => 'SP-004', 'nama' => 'Oli Mesin 1L Yamalube', 'category_id' => 7, 'supplier_id' => 2, 'harga' => 52000],
            ['kode' => 'SP-005', 'nama' => 'Busi NGK CPR8EA', 'category_id' => 1, 'supplier_id' => 1, 'harga' => 15000],
            ['kode' => 'SP-006', 'nama' => 'Busi Denso U24ESR-N', 'category_id' => 1, 'supplier_id' => 4, 'harga' => 18000],
            ['kode' => 'SP-007', 'nama' => 'Rantai Motor 428H', 'category_id' => 2, 'supplier_id' => 3, 'harga' => 120000],
            ['kode' => 'SP-008', 'nama' => 'Gear Set Depan', 'category_id' => 2, 'supplier_id' => 3, 'harga' => 185000],
            ['kode' => 'SP-009', 'nama' => 'Ban Dalam 17"', 'category_id' => 6, 'supplier_id' => 2, 'harga' => 35000],
            ['kode' => 'SP-010', 'nama' => 'Ban Luar 80/90-17', 'category_id' => 6, 'supplier_id' => 2, 'harga' => 195000],
            ['kode' => 'SP-011', 'nama' => 'Kabel Gas', 'category_id' => 4, 'supplier_id' => 3, 'harga' => 25000],
            ['kode' => 'SP-012', 'nama' => 'Kabel Kopling', 'category_id' => 4, 'supplier_id' => 3, 'harga' => 22000],
            ['kode' => 'SP-013', 'nama' => 'Filter Udara', 'category_id' => 1, 'supplier_id' => 1, 'harga' => 55000],
            ['kode' => 'SP-014', 'nama' => 'Filter Oli', 'category_id' => 1, 'supplier_id' => 1, 'harga' => 18000],
            ['kode' => 'SP-015', 'nama' => 'Lampu Depan LED', 'category_id' => 4, 'supplier_id' => 2, 'harga' => 95000],
            ['kode' => 'SP-016', 'nama' => 'Lampu Senja Belakang', 'category_id' => 4, 'supplier_id' => 5, 'harga' => 35000],
            ['kode' => 'SP-017', 'nama' => 'Kampas Kopling', 'category_id' => 2, 'supplier_id' => 3, 'harga' => 65000],
            ['kode' => 'SP-018', 'nama' => 'Shockbreaker Belakang', 'category_id' => 8, 'supplier_id' => 4, 'harga' => 275000],
            ['kode' => 'SP-019', 'nama' => 'Per CVT', 'category_id' => 2, 'supplier_id' => 4, 'harga' => 45000],
            ['kode' => 'SP-020', 'nama' => 'Roller CVT 8gr', 'category_id' => 2, 'supplier_id' => 4, 'harga' => 85000],
            ['kode' => 'SP-021', 'nama' => 'Spion Kanan', 'category_id' => 9, 'supplier_id' => 5, 'harga' => 28000],
            ['kode' => 'SP-022', 'nama' => 'Spion Kiri', 'category_id' => 9, 'supplier_id' => 5, 'harga' => 28000],
            ['kode' => 'SP-023', 'nama' => 'Cover Body Kanan', 'category_id' => 5, 'supplier_id' => 1, 'harga' => 320000],
            ['kode' => 'SP-024', 'nama' => 'Kampas Rem Cakram', 'category_id' => 3, 'supplier_id' => 1, 'harga' => 125000],
            ['kode' => 'SP-025', 'nama' => 'Minyak Rem DOT 4', 'category_id' => 7, 'supplier_id' => 2, 'harga' => 32000],
        ];

        foreach ($spareparts as $sparepart) {
            Sparepart::create([...$sparepart, 'stok' => 0]);
        }
    }

    private function seedStockMovements(): void
    {
        $today = Carbon::today();
        $adminId = 1;
        $staffId = 2;

        $stockIns = [
            // --- Barang masuk hari ini (untuk dashboard) ---
            ['tanggal' => $today, 'sparepart_id' => 1, 'jumlah' => 20, 'user_id' => $staffId, 'keterangan' => 'Restock dari supplier PT Sumber Sparepart Jaya'],
            ['tanggal' => $today, 'sparepart_id' => 3, 'jumlah' => 30, 'user_id' => $staffId, 'keterangan' => 'Pembelian rutin oli mesin'],
            ['tanggal' => $today, 'sparepart_id' => 5, 'jumlah' => 50, 'user_id' => $adminId, 'keterangan' => 'Stok busi NGK habis, pesanan darurat'],
            ['tanggal' => $today, 'sparepart_id' => 13, 'jumlah' => 15, 'user_id' => $staffId, 'keterangan' => 'Penerimaan PO-2026-0610'],
            ['tanggal' => $today, 'sparepart_id' => 10, 'jumlah' => 8, 'user_id' => $staffId, 'keterangan' => 'Ban luar masuk dari CV Mitra Motor Parts'],

            // --- Riwayat 7 hari terakhir ---
            ['tanggal' => $today->copy()->subDays(1), 'sparepart_id' => 7, 'jumlah' => 10, 'user_id' => $staffId, 'keterangan' => 'Restock rantai motor'],
            ['tanggal' => $today->copy()->subDays(1), 'sparepart_id' => 17, 'jumlah' => 12, 'user_id' => $staffId, 'keterangan' => 'Kampas kopling masuk'],
            ['tanggal' => $today->copy()->subDays(2), 'sparepart_id' => 15, 'jumlah' => 8, 'user_id' => $adminId, 'keterangan' => 'Lampu LED restock'],
            ['tanggal' => $today->copy()->subDays(2), 'sparepart_id' => 9, 'jumlah' => 25, 'user_id' => $staffId, 'keterangan' => 'Ban dalam ukuran 17'],
            ['tanggal' => $today->copy()->subDays(3), 'sparepart_id' => 18, 'jumlah' => 5, 'user_id' => $adminId, 'keterangan' => 'Shockbreaker premium'],
            ['tanggal' => $today->copy()->subDays(4), 'sparepart_id' => 2, 'jumlah' => 18, 'user_id' => $staffId, 'keterangan' => 'Kampas rem belakang'],
            ['tanggal' => $today->copy()->subDays(5), 'sparepart_id' => 20, 'jumlah' => 10, 'user_id' => $staffId, 'keterangan' => 'Roller CVT 8gr'],
            ['tanggal' => $today->copy()->subDays(6), 'sparepart_id' => 4, 'jumlah' => 24, 'user_id' => $staffId, 'keterangan' => 'Oli Yamalube'],
            ['tanggal' => $today->copy()->subDays(7), 'sparepart_id' => 14, 'jumlah' => 30, 'user_id' => $staffId, 'keterangan' => 'Filter oli'],
            ['tanggal' => $today->copy()->subDays(7), 'sparepart_id' => 25, 'jumlah' => 20, 'user_id' => $staffId, 'keterangan' => 'Minyak rem DOT 4'],

            // --- Riwayat lebih lama (2-4 minggu) ---
            ['tanggal' => $today->copy()->subDays(10), 'sparepart_id' => 8, 'jumlah' => 6, 'user_id' => $adminId, 'keterangan' => 'Gear set depan'],
            ['tanggal' => $today->copy()->subDays(12), 'sparepart_id' => 11, 'jumlah' => 20, 'user_id' => $staffId, 'keterangan' => 'Kabel gas'],
            ['tanggal' => $today->copy()->subDays(12), 'sparepart_id' => 12, 'jumlah' => 20, 'user_id' => $staffId, 'keterangan' => 'Kabel kopling'],
            ['tanggal' => $today->copy()->subDays(14), 'sparepart_id' => 6, 'jumlah' => 40, 'user_id' => $staffId, 'keterangan' => 'Busi Denso'],
            ['tanggal' => $today->copy()->subDays(16), 'sparepart_id' => 19, 'jumlah' => 15, 'user_id' => $staffId, 'keterangan' => 'Per CVT'],
            ['tanggal' => $today->copy()->subDays(18), 'sparepart_id' => 21, 'jumlah' => 10, 'user_id' => $staffId, 'keterangan' => 'Spion kanan'],
            ['tanggal' => $today->copy()->subDays(18), 'sparepart_id' => 22, 'jumlah' => 10, 'user_id' => $staffId, 'keterangan' => 'Spion kiri'],
            ['tanggal' => $today->copy()->subDays(20), 'sparepart_id' => 24, 'jumlah' => 8, 'user_id' => $adminId, 'keterangan' => 'Kampas rem cakram'],
            ['tanggal' => $today->copy()->subDays(22), 'sparepart_id' => 16, 'jumlah' => 12, 'user_id' => $staffId, 'keterangan' => 'Lampu senja belakang'],
            ['tanggal' => $today->copy()->subDays(25), 'sparepart_id' => 23, 'jumlah' => 3, 'user_id' => $adminId, 'keterangan' => 'Cover body kanan (barang langka)'],
        ];

        $stockOuts = [
            // --- Barang keluar hari ini (untuk dashboard) ---
            ['tanggal' => $today, 'sparepart_id' => 3, 'jumlah' => 8, 'user_id' => $staffId, 'keterangan' => 'Service motor customer — Pak Budi'],
            ['tanggal' => $today, 'sparepart_id' => 5, 'jumlah' => 4, 'user_id' => $staffId, 'keterangan' => 'Ganti busi Vario 125'],
            ['tanggal' => $today, 'sparepart_id' => 1, 'jumlah' => 6, 'user_id' => $staffId, 'keterangan' => 'Service rem depan Beat'],
            ['tanggal' => $today, 'sparepart_id' => 14, 'jumlah' => 3, 'user_id' => $staffId, 'keterangan' => 'Ganti filter oli NMAX'],
            ['tanggal' => $today, 'sparepart_id' => 11, 'jumlah' => 2, 'user_id' => $staffId, 'keterangan' => 'Perbaikan kabel gas Scoopy'],

            // --- Riwayat 7 hari terakhir ---
            ['tanggal' => $today->copy()->subDays(1), 'sparepart_id' => 7, 'jumlah' => 3, 'user_id' => $staffId, 'keterangan' => 'Ganti rantai Supra X'],
            ['tanggal' => $today->copy()->subDays(1), 'sparepart_id' => 10, 'jumlah' => 2, 'user_id' => $staffId, 'keterangan' => 'Ganti ban luar PCX'],
            ['tanggal' => $today->copy()->subDays(2), 'sparepart_id' => 15, 'jumlah' => 2, 'user_id' => $staffId, 'keterangan' => 'Upgrade lampu LED Vixion'],
            ['tanggal' => $today->copy()->subDays(2), 'sparepart_id' => 17, 'jumlah' => 4, 'user_id' => $staffId, 'keterangan' => 'Ganti kampas kopling Mio'],
            ['tanggal' => $today->copy()->subDays(3), 'sparepart_id' => 9, 'jumlah' => 5, 'user_id' => $staffId, 'keterangan' => 'Ban dalam bocor — customer walk-in'],
            ['tanggal' => $today->copy()->subDays(4), 'sparepart_id' => 2, 'jumlah' => 4, 'user_id' => $staffId, 'keterangan' => 'Service rem belakang'],
            ['tanggal' => $today->copy()->subDays(5), 'sparepart_id' => 20, 'jumlah' => 2, 'user_id' => $staffId, 'keterangan' => 'Tune-up CVT Aerox'],
            ['tanggal' => $today->copy()->subDays(6), 'sparepart_id' => 4, 'jumlah' => 6, 'user_id' => $staffId, 'keterangan' => 'Ganti oli service berkala'],
            ['tanggal' => $today->copy()->subDays(7), 'sparepart_id' => 13, 'jumlah' => 3, 'user_id' => $staffId, 'keterangan' => 'Ganti filter udara'],
            ['tanggal' => $today->copy()->subDays(7), 'sparepart_id' => 25, 'jumlah' => 2, 'user_id' => $staffId, 'keterangan' => 'Isi ulang minyak rem'],

            // --- Riwayat lebih lama ---
            ['tanggal' => $today->copy()->subDays(10), 'sparepart_id' => 8, 'jumlah' => 1, 'user_id' => $staffId, 'keterangan' => 'Ganti gear set'],
            ['tanggal' => $today->copy()->subDays(12), 'sparepart_id' => 11, 'jumlah' => 5, 'user_id' => $staffId, 'keterangan' => 'Stok bengkel cabang'],
            ['tanggal' => $today->copy()->subDays(14), 'sparepart_id' => 6, 'jumlah' => 8, 'user_id' => $staffId, 'keterangan' => 'Ganti busi Denso'],
            ['tanggal' => $today->copy()->subDays(16), 'sparepart_id' => 19, 'jumlah' => 3, 'user_id' => $staffId, 'keterangan' => 'Per CVT aus'],
            ['tanggal' => $today->copy()->subDays(18), 'sparepart_id' => 21, 'jumlah' => 2, 'user_id' => $staffId, 'keterangan' => 'Spion pecah'],
            ['tanggal' => $today->copy()->subDays(20), 'sparepart_id' => 24, 'jumlah' => 2, 'user_id' => $staffId, 'keterangan' => 'Rem cakram CBR'],
            ['tanggal' => $today->copy()->subDays(22), 'sparepart_id' => 18, 'jumlah' => 1, 'user_id' => $adminId, 'keterangan' => 'Ganti shockbreaker'],
            ['tanggal' => $today->copy()->subDays(25), 'sparepart_id' => 23, 'jumlah' => 1, 'user_id' => $adminId, 'keterangan' => 'Body repair customer'],
        ];

        foreach ($stockIns as $data) {
            StockIn::create($data);
            Sparepart::where('id', $data['sparepart_id'])->increment('stok', $data['jumlah']);
        }

        foreach ($stockOuts as $data) {
            StockOut::create($data);
            Sparepart::where('id', $data['sparepart_id'])->decrement('stok', $data['jumlah']);
        }
    }
}
