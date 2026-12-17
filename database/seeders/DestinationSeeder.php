<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use Illuminate\Database\Seeder;

class DestinationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Pantai', 'slug' => 'pantai', 'description' => 'Destinasi pesisir dan pantai di Bulukumba.', 'sort_order' => 1],
            ['name' => 'Budaya', 'slug' => 'budaya', 'description' => 'Warisan budaya dan tradisi masyarakat Bulukumba.', 'sort_order' => 2],
            ['name' => 'Alam', 'slug' => 'alam', 'description' => 'Destinasi alam dan bentang alam Bulukumba.', 'sort_order' => 3],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                $category,
            );
        }

        $destinations = [
            [
                'category' => 'pantai',
                'name' => 'Tanjung Bira',
                'slug' => 'tanjung-bira',
                'summary' => 'Pasir putih lembut dan laut jernih jadi alasan untuk tinggal lebih lama.',
                'location' => 'Kecamatan Bonto Bahari, Kabupaten Bulukumba, Sulawesi Selatan',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Tanjung+Bira+Bulukumba',
                'image_url' => 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=1400&q=85',
                'image_alt' => 'Air laut biru bergradasi dengan ombak kecil di tepi pantai',
                'image_credit' => 'Foto ilustrasi dari Unsplash.',
                'image_license' => 'Unsplash License',
                'image_status' => 'illustration',
                'display_order' => 1,
            ],
            [
                'category' => 'alam',
                'name' => 'Tebing Apparalang',
                'slug' => 'tebing-apparalang',
                'summary' => 'Panorama laut lepas dan tebing karang yang memikat.',
                'location' => 'Kecamatan Bonto Bahari, Kabupaten Bulukumba, Sulawesi Selatan',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Tebing+Apparalang+Bulukumba',
                'image_url' => 'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=1000&q=85',
                'image_alt' => 'Pemandangan garis pantai tropis dari atas tebing',
                'image_credit' => 'Foto ilustrasi dari Unsplash.',
                'image_license' => 'Unsplash License',
                'image_status' => 'illustration',
                'display_order' => 2,
            ],
            [
                'category' => 'alam',
                'name' => 'Wisata Donggia',
                'slug' => 'wisata-donggia',
                'summary' => 'Kenali destinasi Donggia di Kindang. Pastikan akses dan informasi kunjungan terkini kepada warga setempat.',
                'location' => 'Kecamatan Kindang, Kabupaten Bulukumba, Sulawesi Selatan',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Wisata+Donggia+Kindang+Bulukumba',
                'image_url' => null,
                'image_alt' => null,
                'image_credit' => null,
                'image_license' => null,
                'image_status' => 'missing',
                'display_order' => 3,
            ],
            [
                'category' => 'pantai',
                'name' => 'Pantai Bara',
                'slug' => 'pantai-bara',
                'summary' => 'Suasana pesisir yang teduh untuk menikmati hari dengan lebih pelan.',
                'location' => 'Kecamatan Bonto Bahari, Kabupaten Bulukumba, Sulawesi Selatan',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Pantai+Bara+Bulukumba',
                'image_url' => 'https://images.unsplash.com/photo-1506953823976-52e1fdc0149a?auto=format&fit=crop&w=1000&q=85',
                'image_alt' => 'Pantai tenang dengan pasir cerah dan air laut biru',
                'image_credit' => 'Foto ilustrasi dari Unsplash.',
                'image_license' => 'Unsplash License',
                'image_status' => 'illustration',
                'display_order' => 4,
            ],
            [
                'category' => 'budaya',
                'name' => 'Ammatoa Kajang',
                'slug' => 'ammatoa-kajang',
                'summary' => 'Mengenal kearifan lokal dan tradisi masyarakat adat Kajang.',
                'location' => 'Kecamatan Kajang, Kabupaten Bulukumba, Sulawesi Selatan',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Kawasan+Adat+Ammatoa+Kajang+Bulukumba',
                'image_url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/8/84/Kawasan_Adat_Wisata_Kajang_Ammatoa_03.jpg/1280px-Kawasan_Adat_Wisata_Kajang_Ammatoa_03.jpg',
                'image_alt' => 'Papan informasi kawasan adat Tanatoa Kajang di antara rumah adat dan rumpun bambu',
                'image_credit' => 'Sekar Jarwo Soekarno / Wikimedia Commons',
                'image_credit_url' => 'https://commons.wikimedia.org/wiki/File:Kawasan_Adat_Wisata_Kajang_Ammatoa_03.jpg',
                'image_license' => 'CC BY-SA 4.0',
                'image_status' => 'verified',
                'display_order' => 5,
            ],
            [
                'category' => 'budaya',
                'name' => 'Kapal Phinisi',
                'slug' => 'kapal-phinisi',
                'summary' => 'Saksikan tradisi pembuatan kapal kayu warisan para pelaut.',
                'location' => 'Pesisir Tanaberu, Kabupaten Bulukumba, Sulawesi Selatan',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Pembuatan+Perahu+Phinisi+Tanaberu+Bulukumba',
                'image_url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/4/4a/Bengkel_Pinisi.jpg/1280px-Bengkel_Pinisi.jpg',
                'image_alt' => 'Kapal Pinisi yang sedang diselesaikan pengrajin di pesisir Tanaberu, Bulukumba',
                'image_credit' => 'Muhammad Imam Adly / Wikimedia Commons',
                'image_credit_url' => 'https://commons.wikimedia.org/wiki/File:Bengkel_Pinisi.jpg',
                'image_license' => 'CC BY-SA 4.0',
                'image_status' => 'verified',
                'display_order' => 6,
            ],
        ];

        foreach ($destinations as $destination) {
            $categorySlug = $destination['category'];
            unset($destination['category']);

            $category = Category::query()->where('slug', $categorySlug)->firstOrFail();
            Destination::query()->updateOrCreate(
                ['slug' => $destination['slug']],
                [...$destination, 'category_id' => $category->id, 'is_published' => true],
            );
        }
    }
}
