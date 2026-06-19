<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rooms = [
            [
                'nama' => 'Kamar Premium',
                'slug' => 'kamar-premium',
                'deskripsi' => 'Kamar premium dengan fasilitas terbaik. AC, WiFi, Kamar Mandi Dalam, TV LED 32 inci, dan kulkas mini. Cocok untuk profesional yang menginginkan kenyamanan maksimal.',
                'harga' => 3500000,
                'gambar' => 'kamar1.JPEG',
                'status' => 'Tersedia',
            ],
            [
                'nama' => 'Kamar Deluxe',
                'slug' => 'kamar-deluxe',
                'deskripsi' => 'Kamar deluxe nyaman dan luas dengan AC, WiFi, dan Kamar Mandi Dalam. Pilihan tepat untuk kenyamanan dengan harga bersahabat.',
                'harga' => 1800000,
                'gambar' => 'kamar2.JPEG',
                'status' => 'Tersedia',
            ],
            [
                'nama' => 'Kamar Standar',
                'slug' => 'kamar-standar',
                'deskripsi' => 'Kamar standar dengan harga terjangkau. Dilengkapi WiFi, meja belajar, lemari, dan spring bed. Cocok untuk pelajar atau pekerja.',
                'harga' => 850000,
                'gambar' => 'kamar3.JPEG',
                'status' => 'Tersedia',
            ],
            [
                'nama' => 'Kamar Premium Plus',
                'slug' => 'kamar-premium-plus',
                'deskripsi' => 'Kamar premium plus dengan pemandangan kota. Dilengkapi AC, TV LED 43 inci, kulkas besar, kamar mandi dalam dengan shower air panas, dan balkon pribadi.',
                'harga' => 3200000,
                'gambar' => 'kamar1.JPEG',
                'status' => 'Tersedia',
            ],
            [
                'nama' => 'Kamar Deluxe Double',
                'slug' => 'kamar-deluxe-double',
                'deskripsi' => 'Kamar deluxe untuk dua orang dengan dua tempat tidur single. Cocok untuk teman sekamar atau pasangan. Dilengkapi AC, WiFi, dan TV.',
                'harga' => 2500000,
                'gambar' => 'kamar2.JPEG',
                'status' => 'Tersedia',
            ],
            [
                'nama' => 'Kamar Ekonomis',
                'slug' => 'kamar-ekonomis',
                'deskripsi' => 'Kamar ekonomis dengan harga paling hemat. Fasilitas: kipas angin, WiFi, meja belajar, dan lemari. Cocok untuk budget terbatas.',
                'harga' => 700000,
                'gambar' => 'kamar3.JPEG',
                'status' => 'Tersedia',
            ],
            [
                'nama' => 'Kamar VIP',
                'slug' => 'kamar-vip',
                'deskripsi' => 'Kamar VIP eksklusif dengan interior mewah. AC, TV LED 50 inci, kulkas besar, kamar mandi dalam dengan bathtub, ruang tamu pribadi, dan akses rooftop.',
                'harga' => 3500000,
                'gambar' => 'kamar1.JPEG',
                'status' => 'Tersedia',
            ],
            [
                'nama' => 'Kamar Deluxe Corner',
                'slug' => 'kamar-deluxe-corner',
                'deskripsi' => 'Kamar deluxe di pojok dengan jendela besar dua sisi. Pencahayaan alami maksimal. AC, WiFi, TV, kamar mandi dalam.',
                'harga' => 2200000,
                'gambar' => 'kamar2.JPEG',
                'status' => 'Tidak Tersedia',
            ],
            [
                'nama' => 'Kamar Standar Plus',
                'slug' => 'kamar-standar-plus',
                'deskripsi' => 'Kamar standar dengan tambahan AC. Nyaman untuk pekerja kantoran. WiFi, meja belajar, lemari, spring bed.',
                'harga' => 1200000,
                'gambar' => 'kamar3.JPEG',
                'status' => 'Tersedia',
            ],
            [
                'nama' => 'Kamar Premium Suite',
                'slug' => 'kamar-premium-suite',
                'deskripsi' => 'Kamar premium suite dengan ruang tamu terpisah. Dua kamar tidur, satu kamar mandi. Cocok untuk keluarga kecil. AC, TV, kulkas, WiFi.',
                'harga' => 3000000,
                'gambar' => 'kamar1.JPEG',
                'status' => 'Tersedia',
            ],
            [
                'nama' => 'Kamar Deluxe VIP',
                'slug' => 'kamar-deluxe-vip',
                'deskripsi' => 'Kamar deluxe dengan akses VIP ke lounge dan gym. AC, TV, WiFi, kamar mandi dalam, sofa santai. Harga sudah termasuk listrik dan air.',
                'harga' => 3000000,
                'gambar' => 'kamar2.JPEG',
                'status' => 'Tersedia',
            ],
            [
                'nama' => 'Kamar Standar Ekonomi',
                'slug' => 'kamar-standar-ekonomi',
                'deskripsi' => 'Kamar standar ekonomi dengan kipas angin. WiFi, meja belajar, lemari. Cocok untuk mahasiswa dengan budget minimal.',
                'harga' => 750000,
                'gambar' => 'kamar3.JPEG',
                'status' => 'Tersedia',
            ],
            [
                'nama' => 'Kamar Premium Executive',
                'slug' => 'kamar-premium-executive',
                'deskripsi' => 'Kamar premium untuk eksekutif. Dilengkapi meja kerja besar, kursi ergonomis, AC, TV LED, kulkas, kamar mandi dalam, dan akses internet high-speed.',
                'harga' => 2800000,
                'gambar' => 'kamar1.JPEG',
                'status' => 'Tersedia',
            ],
            [
                'nama' => 'Kamar Deluxe Family',
                'slug' => 'kamar-deluxe-family',
                'deskripsi' => 'Kamar deluxe untuk keluarga dengan satu king bed dan satu single bed. AC, TV, WiFi, kamar mandi dalam, lemari besar.',
                'harga' => 2800000,
                'gambar' => 'kamar2.JPEG',
                'status' => 'Tidak Tersedia',
            ],
            [
                'nama' => 'Kamar Premium Studio',
                'slug' => 'kamar-premium-studio',
                'deskripsi' => 'Kamar studio premium dengan dapur kecil. AC, TV LED, kulkas, kamar mandi dalam, kitchen set, WiFi. Cocok untuk pasangan muda.',
                'harga' => 2600000,
                'gambar' => 'kamar1.JPEG',
                'status' => 'Tersedia',
            ],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}
