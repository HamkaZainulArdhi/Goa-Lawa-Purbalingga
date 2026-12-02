<?php

namespace Modules\Blog\Database\Seeders;

use Modules\Blog\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Panduan Lengkap Wisata Jakarta',
                'description' => 'Jakarta sebagai ibu kota Indonesia menawarkan berbagai destinasi wisata menarik. Dari wisata sejarah di Kota Tua hingga wisata modern di kawasan Sudirman. Artikel ini akan membahas tempat-tempat wisata terbaik yang wajib dikunjungi saat berada di Jakarta.',
                'image' => 'jakarta-tourism.jpg'
            ],
            [
                'title' => 'Kuliner Khas Jakarta yang Wajib Dicoba',
                'description' => 'Jakarta terkenal dengan keragaman kulinernya. Mulai dari kerak telor, soto Betawi, hingga gado-gado Jakarta. Setiap hidangan memiliki cita rasa yang unik dan mencerminkan budaya Betawi yang kaya. Mari jelajahi kuliner autentik Jakarta.',
                'image' => 'jakarta-food.jpg'
            ],
            [
                'title' => 'Tips Menggunakan Transportasi Umum di Jakarta',
                'description' => 'Sistem transportasi umum Jakarta semakin berkembang dengan adanya MRT, LRT, TransJakarta, dan KRL. Artikel ini memberikan panduan lengkap cara menggunakan berbagai moda transportasi umum untuk berkeliling Jakarta dengan efisien dan hemat.',
                'image' => 'jakarta-transport.jpg'
            ],
            [
                'title' => 'Sejarah Singkat Kota Jakarta',
                'description' => 'Jakarta memiliki sejarah panjang sejak era Kerajaan Sunda hingga menjadi ibu kota Indonesia. Dari Sunda Kelapa, Jayakarta, Batavia, hingga Jakarta. Setiap periode meninggalkan jejak bersejarah yang masih dapat kita saksikan hingga kini.',
                'image' => 'jakarta-history.jpg'
            ],
            [
                'title' => 'Mall dan Pusat Perbelanjaan Terbaik di Jakarta',
                'description' => 'Jakarta adalah surga berbelanja dengan berbagai mall dan pusat perbelanjaan kelas dunia. Grand Indonesia, Plaza Indonesia, Senayan City, dan masih banyak lagi. Setiap mall menawarkan pengalaman berbelanja yang unik dengan brand-brand ternama.',
                'image' => 'jakarta-malls.jpg'
            ],
            [
                'title' => 'Kehidupan Malam Jakarta yang Meriah',
                'description' => 'Jakarta tidak pernah tidur. Kehidupan malam Jakarta sangat meriah dengan berbagai pilihan hiburan. Dari rooftop bar dengan pemandangan kota, klub malam eksklusif, hingga kafe 24 jam. Nikmati gemerlap Jakarta di malam hari.',
                'image' => 'jakarta-nightlife.jpg'
            ],
            [
                'title' => 'Museum Terbaik di Jakarta untuk Edukasi',
                'description' => 'Jakarta memiliki banyak museum berkualitas yang cocok untuk edukasi dan rekreasi keluarga. Museum Nasional, Museum Bank Indonesia, Museum Fatahillah, dan lainnya menyimpan koleksi berharga tentang sejarah dan budaya Indonesia.',
                'image' => 'jakarta-museums.jpg'
            ],
            [
                'title' => 'Taman dan Ruang Hijau di Jakarta',
                'description' => 'Meski dikenal sebagai kota metropolitan yang padat, Jakarta memiliki berbagai taman dan ruang hijau yang asri. Taman Suropati, Taman Menteng, Monas, hingga Ragunan Zoo menjadi oasis hijau di tengah hiruk pikuk kota.',
                'image' => 'jakarta-parks.jpg'
            ],
            [
                'title' => 'Festival dan Event Tahunan Jakarta',
                'description' => 'Jakarta mengadakan berbagai festival dan event menarik sepanjang tahun. Jakarta Fair, Festival Kota Tua, Jakarta Fashion Week, hingga perayaan HUT Jakarta. Setiap event menampilkan sisi berbeda dari kebudayaan dan kreativitas Jakarta.',
                'image' => 'jakarta-festivals.jpg'
            ],
            [
                'title' => 'Arsitektur Modern vs Klasik Jakarta',
                'description' => 'Jakarta menampilkan perpaduan unik antara arsitektur modern dan klasik. Gedung pencakar langit modern berdiri berdampingan dengan bangunan kolonial Belanda. Kontras ini menciptakan skyline Jakarta yang khas dan menarik.',
                'image' => 'jakarta-architecture.jpg'
            ],
            [
                'title' => 'Panduan Lengkap Liburan Keluarga di Jakarta',
                'description' => 'Jakarta menawarkan banyak destinasi ramah keluarga. Ancol Dreamland dengan Dufan dan SeaWorld, Taman Mini Indonesia Indah, KidZania, hingga berbagai playground di mall. Rencanakan liburan keluarga yang menyenangkan di Jakarta.',
                'image' => 'jakarta-family.jpg'
            ],
            [
                'title' => 'Startup dan Ekosistem Teknologi Jakarta',
                'description' => 'Jakarta adalah pusat ekosistem teknologi Indonesia. Banyak startup unicorn lahir dari Jakarta seperti Gojek, Tokopedia, dan Traveloka. Artikel ini membahas perkembangan industri teknologi dan peluang karir di sektor digital Jakarta.',
                'image' => 'jakarta-tech.jpg'
            ],
            [
                'title' => 'Cuaca dan Iklim Jakarta Sepanjang Tahun',
                'description' => 'Jakarta memiliki iklim tropis dengan dua musim utama: kemarau dan hujan. Suhu rata-rata berkisar 26-30°C sepanjang tahun. Memahami pola cuaca Jakarta penting untuk merencanakan aktivitas dan berpakaian yang tepat.',
                'image' => 'jakarta-weather.jpg'
            ],
            [
                'title' => 'Komunitas dan Organisasi Sosial di Jakarta',
                'description' => 'Jakarta memiliki banyak komunitas aktif yang bergerak di berbagai bidang. Dari komunitas lingkungan, seni, olahraga, hingga teknologi. Bergabung dengan komunitas adalah cara terbaik untuk bersosialisasi dan berkontribusi pada masyarakat Jakarta.',
                'image' => 'jakarta-community.jpg'
            ],
            [
                'title' => 'Olahraga dan Fasilitas Fitness di Jakarta',
                'description' => 'Jakarta menyediakan berbagai fasilitas olahraga modern. Gym premium, lapangan tenis, kolam renang, hingga track lari di taman kota. Gaya hidup sehat semakin mudah dijalani dengan lengkapnya fasilitas olahraga di Jakarta.',
                'image' => 'jakarta-sports.jpg'
            ],
            [
                'title' => 'Pendidikan Tinggi Terbaik di Jakarta',
                'description' => 'Jakarta adalah pusat pendidikan tinggi Indonesia dengan universitas-universitas terkemuka. Universitas Indonesia, Universitas Trisakti, UPN Veteran Jakarta, dan lainnya menawarkan program studi berkualitas internasional.',
                'image' => 'jakarta-education.jpg'
            ],
            [
                'title' => 'Properti dan Investasi Real Estate Jakarta',
                'description' => 'Pasar properti Jakarta terus berkembang dengan berbagai pilihan investasi menarik. Dari apartemen mewah di kawasan Sudirman hingga rumah di area suburban. Pahami tren dan peluang investasi properti di Jakarta.',
                'image' => 'jakarta-property.jpg'
            ],
            [
                'title' => 'Seni dan Budaya Kontemporer Jakarta',
                'description' => 'Jakarta adalah pusat seni dan budaya kontemporer Indonesia. Galeri seni, teater, pusat kebudayaan, dan festival seni rutin digelar. Seniman Jakarta terus berinovasi menciptakan karya yang mendunia.',
                'image' => 'jakarta-arts.jpg'
            ],
            [
                'title' => 'Bisnis dan Peluang Usaha di Jakarta',
                'description' => 'Sebagai pusat ekonomi Indonesia, Jakarta menawarkan berbagai peluang bisnis. Dari UMKM hingga korporasi multinasional. Ekosistem bisnis yang matang dan akses ke pasar yang luas membuat Jakarta menjadi destinasi investasi utama.',
                'image' => 'jakarta-business.jpg'
            ],
            [
                'title' => 'Tips Hidup Hemat dan Nyaman di Jakarta',
                'description' => 'Hidup di Jakarta tidak harus mahal jika tahu triknya. Manfaatkan transportasi umum, cari tempat makan murah tapi enak, dan pilih tempat tinggal yang strategis. Dengan perencanaan yang baik, hidup di Jakarta bisa hemat dan nyaman.',
                'image' => 'jakarta-tips.jpg'
            ]
        ];

        foreach ($posts as $post) {
            Post::create($post);
        }
    }
}