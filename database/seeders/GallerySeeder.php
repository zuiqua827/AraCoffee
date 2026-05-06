<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gallery;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $galleries = [
            ['title' => 'Cozy Corner', 'category' => 'interior', 'caption' => 'Spot favorit untuk membaca atau bekerja.'],
            ['title' => 'Bar Area', 'category' => 'interior', 'caption' => 'Tempat para barista meracik kopi terbaik.'],
            ['title' => 'Outdoor Seating', 'category' => 'interior', 'caption' => 'Nikmati sore di area outdoor yang sejuk.'],
            ['title' => 'Latte Art', 'category' => 'drinks', 'caption' => 'Seni di setiap cangkir kopi Anda.'],
            ['title' => 'Pour Over', 'category' => 'drinks', 'caption' => 'Proses manual brew dengan biji kopi pilihan.'],
            ['title' => 'Fresh Beans', 'category' => 'drinks', 'caption' => 'Biji kopi yang kami sangrai sendiri.'],
            ['title' => 'Croissant', 'category' => 'food', 'caption' => 'Pastry renyah yang dipanggang segar setiap hari.'],
            ['title' => 'Coffee & Book', 'category' => 'lifestyle', 'caption' => 'Kombinasi sempurna di akhir pekan.'],
            ['title' => 'Night Vibe', 'category' => 'interior', 'caption' => 'Suasana cafe yang hangat di malam hari.'],
        ];

        foreach ($galleries as $index => $item) {
            Gallery::create([
                'title' => $item['title'],
                'image' => 'https://picsum.photos/seed/gallery' . $index . '/800/800',
                'caption' => $item['caption'],
                'category' => $item['category'],
                'sort_order' => $index,
            ]);
        }
    }
}
