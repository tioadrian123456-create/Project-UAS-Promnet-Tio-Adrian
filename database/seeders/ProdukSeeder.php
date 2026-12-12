<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $daftarProduk = [
            ['Beras Pandan Wangi Cianjur 5 Kg', 'Beras & Karbohidrat', 76000, 24, 'Sak', 'Beras pulen aromatik asli Cianjur dengan kualitas bulir utuh, tanpa pemutih dan tanpa pengawet.', 'produk/beras_pandan_wangi.jpg'],
            ['Minyak Goreng Tropical Pouch 2 Liter', 'Minyak & Lemak', 38500, 35, 'Pouch', 'Minyak goreng kelapa sawit dengan 2 kali penyaringan, jernih dan menjaga kerenyahan masakan.', 'produk/minyak_tropical.jpg'],
            ['Gula Pasir Gulaku Tebu Murni 1 Kg', 'Gula & Pemanis', 18000, 50, 'Bungkus', 'Gula kristal putih alami dari tebu pilihan berkualitas tinggi, cocok untuk minuman dan aneka olahan kue.', 'produk/gulaku_tebu.jpg'],
            ['Telur Ayam Ras Negeri Segar 1 Kg', 'Telur & Protein', 29000, 40, 'Kg', 'Telur ayam segar langsung dari peternakan, cangkang kokoh, kuning telur pekat dan kaya nutrisi.', 'produk/telur_ayam.jpg'],
            ['Tepung Terigu Segitiga Biru 1 Kg', 'Tepung & Olahan', 12500, 30, 'Bungkus', 'Tepung terigu protein sedang serbaguna, ideal untuk membuat martabak, bakwan, kue, dan gorengan.', 'produk/terigu_segitiga_biru.jpg'],
            ['Mie Instan Indomie Goreng Spesial', 'Makanan Instan', 3200, 150, 'Bungkus', 'Mie instan goreng legendaris dengan paduan bumbu minyak bawang, kecap manis, cabai, dan bawang goreng renyah.', 'produk/indomie_goreng.jpg'],
            ['Kopi Bubuk Kapal Api Spesial 165g', 'Kopi & Teh', 15500, 45, 'Bungkus', 'Paduan biji kopi robusta pilihan dengan aroma mantap dan rasa khas kopi tubruk sejati.', 'produk/kopi_kapal_api.jpg'],
            ['Susu Kental Manis Frisian Flag 370g', 'Susu & Olahan', 12500, 28, 'Kaleng', 'Susu kental manis kaya vitamin dan mineral, pelengkap sempurna untuk roti, kopi, teh, dan aneka minuman.', 'produk/susu_frisian_flag.jpg'],
            ['Kecap Manis Bango Botol 275 ml', 'Bumbu Dapur', 16500, 32, 'Botol', 'Kecap manis kental dari kedelai hitam mallika berkualitas, menghadirkan rasa gurih manis meresap.', 'produk/kecap_bango.jpg'],
            ['Garam Beryodium Cap Daun Sendok 250g', 'Bumbu Dapur', 3500, 60, 'Bungkus', 'Garam meja beryodium halus, bersih putih dan higienis untuk menyempurnakan rasa setiap hidangan dapur.', 'produk/garam_daun_sendok.jpg'],
        ];

        foreach ($daftarProduk as $p) {
            Produk::create([
                'nama_produk' => $p[0],
                'kategori'    => $p[1],
                'harga'       => $p[2],
                'stok'        => $p[3],
                'satuan'      => $p[4],
                'deskripsi'   => $p[5],
                'gambar'      => $p[6],
            ]);
        }
    }
}