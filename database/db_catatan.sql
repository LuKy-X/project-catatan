-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 19, 2025 at 03:42 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_catatan`
--

-- --------------------------------------------------------

--
-- Table structure for table `catatan_pelajaran`
--

CREATE TABLE `catatan_pelajaran` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `created_at` date DEFAULT NULL,
  `created_by` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `kategori_id` int DEFAULT NULL,
  `pin_catatan` tinyint(1) DEFAULT '0',
  `publish` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `catatan_pelajaran`
--

INSERT INTO `catatan_pelajaran` (`id`, `title`, `content`, `created_at`, `created_by`, `kategori_id`, `pin_catatan`, `publish`) VALUES
(38, 'gambar', '<h1 style=\"text-align:center;\">GAMBAR</h1><figure class=\"image image_resized\" style=\"width:50%;\" data-ckbox-resource-id=\"7WKqUk_zk2zy\"><picture><source srcset=\"https://ckbox.cloud/6_gSETXk80lEhotSL_vt/assets/7WKqUk_zk2zy/images/80.webp 80w,https://ckbox.cloud/6_gSETXk80lEhotSL_vt/assets/7WKqUk_zk2zy/images/160.webp 160w,https://ckbox.cloud/6_gSETXk80lEhotSL_vt/assets/7WKqUk_zk2zy/images/240.webp 240w,https://ckbox.cloud/6_gSETXk80lEhotSL_vt/assets/7WKqUk_zk2zy/images/320.webp 320w,https://ckbox.cloud/6_gSETXk80lEhotSL_vt/assets/7WKqUk_zk2zy/images/400.webp 400w,https://ckbox.cloud/6_gSETXk80lEhotSL_vt/assets/7WKqUk_zk2zy/images/480.webp 480w,https://ckbox.cloud/6_gSETXk80lEhotSL_vt/assets/7WKqUk_zk2zy/images/560.webp 560w,https://ckbox.cloud/6_gSETXk80lEhotSL_vt/assets/7WKqUk_zk2zy/images/640.webp 640w,https://ckbox.cloud/6_gSETXk80lEhotSL_vt/assets/7WKqUk_zk2zy/images/708.webp 708w\" sizes=\"(max-width: 708px) 100vw, 708px\" type=\"image/webp\"><img src=\"https://ckbox.cloud/6_gSETXk80lEhotSL_vt/assets/7WKqUk_zk2zy/images/708.jpeg\" width=\"708\" height=\"725\"></picture></figure>', '2024-12-14', 'LuKy', 5, 0, 1),
(43, 'Perpangkatan', '<h1>Perpangkatan</h1>', '2024-12-15', 'wisnu', 1, 0, 1),
(50, 'Siklus Hidrosfer dan Atmosfer', '<figure class=\"image image_resized\" style=\"width:50%;\" data-ckbox-resource-id=\"6fAPAX5lAM8o\"><picture><source srcset=\"https://ckbox.cloud/6_gSETXk80lEhotSL_vt/assets/6fAPAX5lAM8o/images/80.webp 80w,https://ckbox.cloud/6_gSETXk80lEhotSL_vt/assets/6fAPAX5lAM8o/images/160.webp 160w,https://ckbox.cloud/6_gSETXk80lEhotSL_vt/assets/6fAPAX5lAM8o/images/240.webp 240w,https://ckbox.cloud/6_gSETXk80lEhotSL_vt/assets/6fAPAX5lAM8o/images/320.webp 320w,https://ckbox.cloud/6_gSETXk80lEhotSL_vt/assets/6fAPAX5lAM8o/images/400.webp 400w,https://ckbox.cloud/6_gSETXk80lEhotSL_vt/assets/6fAPAX5lAM8o/images/480.webp 480w,https://ckbox.cloud/6_gSETXk80lEhotSL_vt/assets/6fAPAX5lAM8o/images/560.webp 560w,https://ckbox.cloud/6_gSETXk80lEhotSL_vt/assets/6fAPAX5lAM8o/images/640.webp 640w,https://ckbox.cloud/6_gSETXk80lEhotSL_vt/assets/6fAPAX5lAM8o/images/720.webp 720w,https://ckbox.cloud/6_gSETXk80lEhotSL_vt/assets/6fAPAX5lAM8o/images/768.webp 768w\" type=\"image/webp\" sizes=\"(max-width: 768px) 100vw, 768px\"><img src=\"https://ckbox.cloud/6_gSETXk80lEhotSL_vt/assets/6fAPAX5lAM8o/images/768.jpeg\" width=\"768\" height=\"432\"></picture></figure><p>Hidrosfer dan atmosfer adalah dua komponen penting dalam sistem Bumi yang saling berinteraksi satu sama lain. Kedua sistem ini memainkan peran yang sangat besar dalam mendukung kehidupan di bumi. Dalam materi ini, kita akan mempelajari tentang siklus hidrosfer dan atmosfer yang berperan dalam proses-proses alam seperti hujan, penguapan, dan perputaran air di bumi.</p><p>1. Pengertian Hidrosfer dan Atmosfer<br>a. Hidrosfer<br>Hidrosfer adalah bagian dari bumi yang terdiri dari seluruh air yang ada, baik itu air di permukaan bumi, dalam tubuh bumi, maupun di atmosfer. Air di hidrosfer bisa berada dalam bentuk cair, gas (uap air), dan padat (es). Hidrosfer mencakup laut, sungai, danau, air tanah, es di kutub, serta uap air yang ada di atmosfer.</p><p>b. Atmosfer<br>Atmosfer adalah lapisan gas yang menyelubungi bumi. Gas utama yang membentuk atmosfer adalah nitrogen (sekitar 78%), oksigen (sekitar 21%), dan gas-gas lainnya seperti argon, karbon dioksida, dan uap air. Atmosfer berfungsi melindungi bumi dari radiasi matahari yang berbahaya, mengatur suhu bumi, serta menyediakan oksigen yang diperlukan untuk kehidupan.</p><p>2. Siklus Hidrosfer<br>Siklus hidrosfer adalah perputaran air yang terus-menerus di antara berbagai komponen bumi. Air dalam siklus ini bergerak dalam bentuk cair, gas, dan padat melalui beberapa tahap yang disebut siklus air atau siklus hidrologi. Siklus hidrosfer mencakup beberapa proses utama:</p><p>a. Evaporasi (Penguapan)<br>Proses penguapan adalah peristiwa ketika air dari permukaan laut, sungai, dan danau, serta dari tanah dan vegetasi, berubah menjadi uap air karena pemanasan oleh sinar matahari. Proses ini juga dikenal dengan istilah evaporasi. Evaporasi ini sebagian besar terjadi di permukaan laut karena luasnya area permukaan laut.</p><p>b. Transpirasi<br>Transpirasi adalah proses pelepasan uap air oleh tanaman melalui stomata pada daun mereka. Proses ini mirip dengan penguapan, tetapi hanya terjadi di tumbuhan. Keduanya, penguapan dan transpirasi, berperan besar dalam memasukkan uap air ke atmosfer.</p><p>c. Kondensasi<br>Setelah uap air naik ke atmosfer, ia mengalami pendinginan dan berubah kembali menjadi cairan, membentuk awan. Proses ini dikenal dengan kondensasi. Uap air yang terkondensasi membentuk tetesan-tetesan kecil air yang membentuk awan. Suhu udara yang lebih dingin di ketinggian lebih tinggi memungkinkan proses ini terjadi.</p><p>d. Presipitasi (Hujan, Salju, atau Hujan Es)<br>Presipitasi adalah proses turunnya air dari atmosfer ke permukaan bumi dalam bentuk hujan, salju, atau hujan es. Tetesan air yang terkumpul di awan semakin besar dan akhirnya jatuh ke permukaan bumi karena gaya gravitasi. Jika suhu atmosfer cukup dingin, air akan jatuh dalam bentuk salju atau hujan es.</p><p>e. Infiltrasi dan Perkolasi<br>Infiltrasi adalah proses masuknya air ke dalam tanah. Sebagian air yang jatuh sebagai presipitasi akan diserap oleh tanah dan menjadi air tanah. Perkolasi adalah proses lanjutan, di mana air tanah bergerak lebih dalam ke lapisan tanah yang lebih dalam. Air yang masuk ke dalam tanah ini kemudian dapat digunakan oleh tanaman atau disalurkan ke sungai dan danau.</p><p>f. Aliran Permukaan (Runoff)<br>Air yang tidak diserap oleh tanah atau yang tidak tertahan dalam bentuk salju akan mengalir di permukaan bumi sebagai aliran permukaan. Aliran ini mengalir menuju sungai, danau, atau laut. Aliran permukaan ini merupakan salah satu cara air kembali ke lautan atau sungai.</p><p>g. Penyimpanan Air<br>Air yang mengalir di permukaan bumi bisa terperangkap dalam danau, sungai, atau bahkan disimpan dalam es di kutub. Selain itu, air juga dapat terkumpul dalam bentuk air tanah yang berada di lapisan bawah permukaan bumi.</p><p>3. Siklus Atmosfer<br>Siklus atmosfer melibatkan pergerakan udara di atmosfer dan interaksi udara dengan bumi, termasuk proses-proses yang menyebabkan cuaca dan iklim. Siklus atmosfer memiliki beberapa komponen utama yang saling terkait dengan siklus hidrosfer.</p><p>a. Pergerakan Udara<br>Udara di atmosfer bergerak karena perbedaan suhu dan tekanan udara yang menyebabkan angin. Udara yang lebih panas cenderung naik ke atas (konveksi), sementara udara yang lebih dingin akan turun (subsiden). Pergerakan udara ini menciptakan pola cuaca dan iklim di seluruh dunia.</p><p>b. Pembentukan Awan<br>Pembentukan awan dimulai dengan uap air yang naik ke atmosfer dan mengalami kondensasi. Uap air yang terkumpul membentuk awan yang memiliki berbagai jenis, seperti awan cumulus, stratus, atau cirrus. Jenis awan ini berhubungan erat dengan jenis cuaca yang akan terjadi.</p><p>c. Proses Kecepatan Angin dan Suhu<br>Angin bergerak dari daerah dengan tekanan udara tinggi menuju daerah dengan tekanan udara rendah. Proses ini sangat dipengaruhi oleh suhu, karena perbedaan suhu menyebabkan perbedaan tekanan udara. Sebagai contoh, angin muson yang terjadi di Asia Timur Tenggara adalah akibat perbedaan suhu antara daratan dan lautan yang besar.</p><p>d. Pemanasan Global<br>Pemanasan global adalah fenomena yang terjadi karena peningkatan konsentrasi gas rumah kaca (seperti karbon dioksida) di atmosfer. Gas-gas ini menahan panas di atmosfer, yang menyebabkan suhu bumi meningkat. Pemanasan global memengaruhi siklus atmosfer dengan mengubah pola cuaca dan menyebabkan perubahan iklim yang ekstrim.</p><p>4. Interaksi antara Siklus Hidrosfer dan Atmosfer<br>Siklus hidrosfer dan atmosfer saling berinteraksi dan memengaruhi satu sama lain dalam proses-proses alam yang terjadi di bumi. Berikut adalah beberapa contoh interaksi tersebut:</p><p>Evaporasi dan Transpirasi (siklus hidrosfer) mengirimkan uap air ke atmosfer (siklus atmosfer).<br>Kondensasi (atmosfer) menghasilkan awan yang menjadi tempat air dapat turun kembali ke permukaan bumi sebagai presipitasi.<br>Proses infiltrasi (siklus hidrosfer) dan aliran permukaan (siklus hidrosfer) mengarahkan air yang jatuh ke tanah menuju sumber daya air yang akan menguap kembali ke atmosfer.<br>5. Kesimpulan<br>Siklus hidrosfer dan atmosfer merupakan bagian dari siklus alam yang sangat penting bagi kehidupan di bumi. Air yang mengalir melalui siklus ini membantu menjaga keseimbangan ekosistem dan mendukung berbagai aktivitas manusia. Proses-proses ini berperan dalam mengatur cuaca, memelihara sumber daya air, dan mendukung keberlangsungan kehidupan.</p>', '2024-12-15', 'LuKy', 2, 0, 1),
(51, 'Teks LHO', '<p>Teks LHO adalah jenis teks yang berisi laporan hasil observasi atau pengamatan terhadap objek tertentu yang bersifat faktual dan objektif. Laporan ini biasanya dibuat berdasarkan hasil pengamatan langsung terhadap objek atau fenomena yang diamati.</p><h4><strong>Ciri-ciri Teks LHO</strong></h4><ul><li><strong>Faktual</strong>: Mengandung informasi yang berdasarkan pada kenyataan yang teramati.</li><li><strong>Objektif</strong>: Tidak memihak dan bebas dari pendapat pribadi.</li><li><strong>Tersusun dengan jelas</strong>: Menggunakan struktur yang teratur, biasanya terdiri dari pendahuluan, isi laporan, dan penutup.</li><li><strong>Menggunakan bahasa ilmiah</strong>: Cenderung menggunakan istilah yang baku dan tepat sesuai dengan fenomena yang diamati.</li><li><strong>Menggunakan kalimat deskriptif</strong>: Memberikan gambaran yang jelas tentang objek yang diamati.</li><li><strong>Tertuju pada pembaca umum</strong>: Informasi disampaikan dengan cara yang mudah dimengerti oleh pembaca.</li></ul><h4><strong>Struktur Teks LHO</strong></h4><p>Teks LHO umumnya terdiri dari 3 bagian utama:</p><ol><li><p><strong>Pernyataan Umum (Pendahuluan)</strong><br>Pada bagian ini, dijelaskan tentang objek yang akan diamati, misalnya mengenai tujuan observasi dan informasi dasar mengenai objek yang diamati.</p><p>Contoh:<br>\"Observasi kali ini bertujuan untuk mengetahui berbagai jenis burung yang ada di kawasan hutan kota.\"</p></li><li><p><strong>Deskripsi Bagian atau Proses (Isi)</strong><br>Pada bagian ini, dijelaskan secara rinci mengenai objek yang diamati, baik itu ciri-ciri fisik, kebiasaan, atau proses yang terjadi.</p><p>Contoh:<br>\"Burung merpati memiliki warna tubuh abu-abu dengan bercak putih di sayapnya. Mereka sering terlihat berkelompok di area terbuka.\"</p></li><li><p><strong>Penutup</strong><br>Pada bagian ini, disimpulkan hasil observasi atau diberikan kesimpulan dari hasil pengamatan yang dilakukan.</p><p>Contoh:<br>\"Secara keseluruhan, pengamatan ini menunjukkan bahwa hutan kota menjadi habitat yang baik bagi berbagai jenis burung, khususnya merpati.\"</p></li></ol><h4><strong>Contoh Teks LHO</strong></h4><p><strong>Judul</strong>: Laporan Hasil Observasi Burung di Hutan Kota</p><p><strong>Pernyataan Umum</strong><br>Observasi ini bertujuan untuk mengetahui jenis-jenis burung yang ada di kawasan hutan kota. Hutan kota memiliki berbagai jenis tumbuhan yang menjadi habitat alami bagi berbagai jenis burung.</p><p><strong>Deskripsi Bagian atau Proses</strong><br>Dalam pengamatan yang dilakukan, ditemukan berbagai jenis burung seperti merpati, pipit, dan kutilang. Merpati yang ditemukan berwarna abu-abu dengan bercak putih di sayapnya. Selain itu, terlihat pula burung pipit yang memiliki tubuh kecil dengan warna coklat kekuningan, dan burung kutilang yang sering kali terbang berkelompok di sekitar pohon tinggi.</p><p><strong>Penutup</strong><br>Hasil observasi ini menunjukkan bahwa kawasan hutan kota memiliki beragam spesies burung yang hidup di sana. Pengamatan ini bermanfaat untuk mengetahui jenis-jenis burung yang menjadi penghuni hutan kota dan untuk menjaga kelestariannya.</p><h4><strong>Tips Menulis Teks LHO</strong></h4><ul><li><strong>Tentukan objek yang jelas</strong>: Pilih objek atau fenomena yang bisa diamati dengan jelas dan mudah dijelaskan.</li><li><strong>Gunakan bahasa yang tepat</strong>: Pastikan menggunakan bahasa yang deskriptif dan sesuai dengan objek yang diamati.</li><li><strong>Tuliskan fakta</strong>: Hindari menyisipkan opini pribadi dalam laporan. Fokus pada fakta yang ditemukan selama observasi.</li><li><strong>Organisir dengan baik</strong>: Susun laporan dengan urutan yang jelas agar pembaca mudah mengikuti informasi yang disampaikan.</li></ul>', '2024-12-16', 'LuKy', 5, 0, 1),
(52, 'Hikayat', '<p>Hikayat adalah salah satu jenis karya sastra lama dalam bentuk prosa yang menceritakan sebuah cerita atau kisah, baik yang bersifat sejarah, legenda, maupun fiksi. Hikayat sering kali mengandung nilai-nilai moral, pengajaran, dan kadang-kadang berbau mistis atau magis. Biasanya, hikayat menyajikan cerita yang berhubungan dengan kehidupan para tokoh yang dianggap luar biasa atau memiliki kekuatan tertentu.</p><h4><strong>Ciri-ciri Hikayat</strong></h4><ul><li><strong>Berupa cerita prosa</strong>: Hikayat ditulis dalam bentuk narasi atau cerita panjang, dengan alur yang jelas.</li><li><strong>Mengandung unsur fiksi dan fantasi</strong>: Beberapa hikayat berisi unsur-unsur fantasi, seperti pertempuran dengan makhluk gaib, kekuatan supranatural, dan keajaiban.</li><li><strong>Karakter tokoh yang kuat</strong>: Biasanya tokoh utama dalam hikayat memiliki sifat luar biasa atau keistimewaan tertentu, seperti pahlawan, raja, atau orang bijak.</li><li><strong>Berbentuk narasi atau cerita panjang</strong>: Hikayat tidak hanya mengisahkan satu kejadian, melainkan serangkaian kejadian atau peristiwa yang terkait.</li><li><strong>Berisi nilai moral atau pengajaran</strong>: Banyak hikayat mengandung pesan moral yang bertujuan untuk mendidik pembaca atau pendengarnya.</li><li><strong>Sering melibatkan mitos, legenda, atau sejarah</strong>: Hikayat dapat berhubungan dengan peristiwa sejarah atau legenda yang berkembang di masyarakat.</li></ul><h4><strong>Struktur Hikayat</strong></h4><ol><li><p><strong>Pendahuluan (Orientasi)</strong><br>Bagian ini memperkenalkan tokoh utama, latar belakang cerita, dan kondisi awal sebelum peristiwa besar terjadi.</p><p>Contoh:<br>\"Pada zaman dahulu, di sebuah kerajaan yang jauh, hiduplah seorang raja yang bijaksana...\"</p></li><li><p><strong>Peristiwa Utama (Komplikasi)</strong><br>Bagian ini berisi rangkaian peristiwa yang mengarah pada konflik utama dalam cerita. Biasanya ada perjuangan, petualangan, atau masalah yang harus dipecahkan oleh tokoh utama.</p><p>Contoh:<br>\"Raja tersebut menghadapi ancaman dari makhluk gaib yang menguasai negeri tetangga, yang menguji keberanian dan kebijaksanaannya.\"</p></li><li><p><strong>Penyelesaian (Resolusi)</strong><br>Pada bagian ini, konflik atau permasalahan yang ada dalam cerita diselesaikan, biasanya dengan kemenangan atau keberhasilan tokoh utama.</p><p>Contoh:<br>\"Setelah berjuang keras, raja berhasil mengalahkan makhluk gaib tersebut dengan bantuan seorang pertapa bijaksana.\"</p></li><li><p><strong>Penutup</strong><br>Bagian ini berisi kesimpulan atau pesan moral yang dapat diambil dari cerita tersebut. Hikayat sering kali berakhir dengan pesan atau pengajaran yang mendalam.</p><p>Contoh:<br>\"Dari kisah ini, kita belajar bahwa kebijaksanaan dan keberanian akan selalu membawa kemenangan.\"</p></li></ol><h4><strong>Contoh Hikayat</strong></h4><p><strong>Judul</strong>: Hikayat Raja dan Singa</p><p><strong>Pendahuluan</strong><br>Di sebuah kerajaan yang jauh, hiduplah seorang raja yang terkenal bijaksana dan adil. Pada suatu hari, ada seekor singa besar yang datang ke kerajaan dan mengancam seluruh penduduk.</p><p><strong>Peristiwa Utama</strong><br>Raja yang bijaksana memerintahkan prajuritnya untuk menangkap singa itu. Namun, seorang bijak bestari berkata bahwa singa tersebut hanya bisa dijinakkan dengan kebijaksanaan, bukan dengan kekuatan. Raja pun memutuskan untuk menemui singa itu sendiri, tanpa senjata.</p><p><strong>Penyelesaian</strong><br>Dengan ketenangan dan kebijaksanaan, raja berhasil berbicara dengan singa tersebut, yang ternyata hanyalah singa yang kehilangan anaknya dan merasa terancam. Raja menawarkan bantuan untuk menemukan anak singa tersebut, dan setelah berhasil, singa pun meninggalkan kerajaan dengan damai.</p><p><strong>Penutup</strong><br>Dari kisah ini, kita belajar bahwa dalam menghadapi masalah, kebijaksanaan lebih penting daripada kekuatan fisik.</p><h4><strong>Jenis-jenis Hikayat</strong></h4><ul><li><strong>Hikayat Sejarah</strong>: Menceritakan tentang peristiwa sejarah atau kejadian nyata yang terjadi di masa lampau, misalnya <i>Hikayat Hang Tuah</i>.</li><li><strong>Hikayat Legenda</strong>: Berkisah tentang tokoh atau peristiwa yang dianggap mitos atau legenda, seperti <i>Hikayat Siti Zubaidah</i>.</li><li><strong>Hikayat Fiksi</strong>: Menceritakan cerita imajinasi atau fantasi yang penuh dengan unsur magis atau supernatural.</li></ul><h4><strong>Nilai-nilai dalam Hikayat</strong></h4><ul><li><strong>Kebijaksanaan</strong>: Tokoh utama sering digambarkan sebagai pribadi yang bijaksana dan mampu menyelesaikan masalah dengan kepala dingin.</li><li><strong>Keberanian</strong>: Banyak hikayat yang mengajarkan tentang pentingnya keberanian untuk menghadapi berbagai rintangan dan tantangan.</li><li><strong>Keadilan</strong>: Keadilan sering kali menjadi tema utama dalam hikayat, dengan tokoh utama yang berjuang untuk menegakkan kebenaran.</li><li><strong>Kesetiaan</strong>: Kesetiaan kepada teman, negara, atau pemimpin adalah tema yang sering muncul dalam hikayat.</li></ul><h4><strong>Contoh Hikayat Lainnya</strong></h4><ul><li><strong>Hikayat Malin Kundang</strong>: Sebuah cerita tentang seorang anak yang durhaka kepada ibunya dan mendapat hukuman dari Tuhan dengan dikutuk menjadi batu.</li><li><strong>Hikayat Nabi Sulaiman</strong>: Cerita tentang kebijaksanaan dan kemampuan Nabi Sulaiman dalam memimpin umat manusia dan berbicara dengan binatang.</li></ul><h4><strong>Tips Menulis Hikayat</strong></h4><ul><li><strong>Bangun karakter yang kuat</strong>: Tokoh utama dalam hikayat biasanya memiliki sifat atau kemampuan luar biasa. Bangun karakter yang unik dan menarik.</li><li><strong>Ciptakan alur yang menarik</strong>: Pastikan cerita memiliki alur yang memikat, dengan konflik yang menantang dan penyelesaian yang memuaskan.</li><li><strong>Gunakan bahasa yang indah dan deskriptif</strong>: Hikayat sering kali menggunakan bahasa yang lebih puitis dan deskriptif untuk menggambarkan keadaan atau peristiwa.</li></ul>', '2024-12-16', 'LuKy', 5, 0, 1),
(53, 'Bumi dan Antariksa', '<h4><strong>Pengertian Bumi dan Antariksa</strong></h4><ul><li><strong>Bumi</strong> adalah planet ketiga dari Matahari yang merupakan satu-satunya planet yang diketahui memiliki kehidupan. Bumi memiliki atmosfer yang mendukung kehidupan, serta memiliki air dalam bentuk cair yang penting bagi makhluk hidup.</li><li><strong>Antariksa</strong> adalah ruang yang sangat luas di luar atmosfer Bumi yang tidak berisi udara dan materi dalam jumlah besar. Antariksa juga dikenal dengan istilah ruang angkasa dan terdiri dari berbagai objek langit seperti bintang, planet, asteroid, komet, dan galaksi.</li></ul><h4><strong>Bumi: Planet yang Mendukung Kehidupan</strong></h4><ol><li><strong>Struktur Bumi</strong> Bumi terdiri dari beberapa lapisan:<ul><li><strong>Lapisan Terluar (Kulit Bumi)</strong>: Ini adalah lapisan padat yang terbagi menjadi kerak benua dan kerak samudra.</li><li><strong>Lapisan Mantel</strong>: Terletak di bawah kerak, lapisan ini terbuat dari batuan cair dan padat. Bagian bawah mantel ini lebih padat dan berbentuk cair.</li><li><strong>Lapisan Inti</strong>: Terbagi menjadi inti luar yang cair dan inti dalam yang padat. Inti Bumi terdiri dari besi dan nikel.</li></ul></li><li><strong>Gerakan Bumi</strong><ul><li><strong>Rotasi</strong>: Bumi berputar pada porosnya dari arah barat ke timur, yang menyebabkan pergantian siang dan malam. Rotasi ini memakan waktu sekitar 24 jam.</li><li><strong>Revolusi</strong>: Bumi mengelilingi Matahari dalam orbit elips, yang memakan waktu sekitar 365,25 hari. Gerakan ini menyebabkan terjadinya pergantian musim.</li></ul></li><li><strong>Atmosfer Bumi</strong> Atmosfer Bumi terdiri dari berbagai gas, terutama nitrogen (78%), oksigen (21%), dan karbon dioksida, uap air, serta gas-gas lainnya dalam jumlah kecil. Atmosfer ini melindungi Bumi dari radiasi matahari yang berbahaya dan juga memungkinkan adanya cuaca serta kehidupan.</li><li><strong>Sistem Tata Surya</strong><ul><li>Bumi adalah salah satu planet yang termasuk dalam sistem Tata Surya, yang terdiri dari Matahari dan berbagai benda langit yang mengelilinginya. Planet-planet lain dalam sistem Tata Surya antara lain Merkurius, Venus, Mars, Jupiter, Saturnus, Uranus, dan Neptunus.</li></ul></li></ol><h4><strong>Antariksa: Alam Semesta yang Tak Terbatas</strong></h4><ol><li><strong>Apa itu Antariksa?</strong> Antariksa adalah ruang yang tidak terisi oleh materi atau udara, namun penuh dengan berbagai benda langit seperti bintang, planet, asteroid, dan komet. Suhu di antariksa sangat dingin, dan ruangnya hampir kosong (vakum).</li><li><strong>Benda-benda Langit</strong><ul><li><strong>Bintang</strong>: Bola gas raksasa yang bersinar akibat reaksi nuklir di inti bintang. Matahari adalah bintang terdekat dengan Bumi.</li><li><strong>Planet</strong>: Objek besar yang mengorbit bintang (seperti Matahari) dan memiliki gravitasi cukup besar untuk mempertahankan bentuk bulat. Contoh planet dalam sistem Tata Surya adalah Bumi, Mars, Jupiter, dan Saturnus.</li><li><strong>Asteroid dan Komet</strong>: Asteroid adalah batuan besar yang mengorbit Matahari, sementara komet terdiri dari es dan debu, dan sering kali memiliki ekor yang terlihat ketika mendekati Matahari.</li><li><strong>Galaksi</strong>: Kumpulan bintang, gas, dan debu yang terikat oleh gravitasi. Milky Way (Bima Sakti) adalah galaksi tempat Bumi berada.</li></ul></li><li><strong>Jarak dan Ukuran di Antariksa</strong><ul><li>Jarak antar objek di antariksa sangat jauh. Misalnya, jarak dari Bumi ke Matahari sekitar 93 juta mil (150 juta kilometer).</li><li><strong>Satuan Ukur</strong>: Untuk mengukur jarak di antariksa, digunakan satuan <strong>tahun cahaya</strong>, yang merupakan jarak yang dapat ditempuh oleh cahaya dalam satu tahun (sekitar 9,46 triliun kilometer).</li></ul></li><li><strong>Fenomena Alam di Antariksa</strong><ul><li><strong>Gerhana</strong>: Terjadi ketika satu benda langit, seperti Bulan, berada di antara Matahari dan Bumi, menyebabkan bayangan yang menghalangi cahaya Matahari.</li><li><strong>Lubang Hitam</strong>: Daerah di ruang angkasa yang memiliki gravitasi sangat kuat sehingga tidak ada yang bisa lolos, termasuk cahaya. Lubang hitam terbentuk dari runtuhnya bintang besar.</li><li><strong>Supernova</strong>: Ledakan dahsyat yang terjadi ketika bintang besar kehabisan bahan bakar dan meledak. Ledakan ini dapat menghasilkan elemen-elemen berat yang tersebar di antariksa.</li><li><strong>Komet dan Meteor</strong>: Komet adalah benda langit yang terdiri dari es dan debu, sedangkan meteor adalah benda kecil yang masuk ke atmosfer Bumi dan terbakar, menciptakan cahaya yang kita sebut meteor atau bintang jatuh.</li></ul></li></ol><h4><strong>Eksplorasi Antariksa</strong></h4><p>Eksplorasi antariksa dimulai pada abad ke-20 dan terus berkembang hingga kini. Beberapa pencapaian penting dalam eksplorasi antariksa antara lain:</p><ul><li><strong>Pendaratan Manusia di Bulan</strong>: Pada tahun 1969, astronaut Neil Armstrong menjadi manusia pertama yang mendarat di Bulan melalui misi Apollo 11.</li><li><strong>Satelit</strong>: Satelit buatan seperti <i>Sputnik</i> (yang diluncurkan oleh Uni Soviet pada 1957) dan <i>Hubble Space Telescope</i> membantu kita memahami alam semesta.</li><li><strong>Rover di Mars</strong>: NASA telah mengirim berbagai rover ke Mars untuk menjelajahi permukaan planet tersebut dan mencari tanda-tanda kehidupan di masa lalu.</li><li><strong>Teleskop dan Stasiun Luar Angkasa</strong>: Teleskop seperti <i>Hubble</i> telah memberikan gambar-gambar luar biasa dari objek jauh di luar angkasa, sementara stasiun luar angkasa seperti <i>ISS (International Space Station)</i> menjadi tempat penelitian tentang kehidupan di luar Bumi.</li></ul><h4><strong>Peran Bumi di Alam Semesta</strong></h4><p>Bumi merupakan planet yang unik karena keberadaan kehidupan yang ada di atasnya. Meskipun hanya merupakan titik kecil di alam semesta yang sangat luas, keberadaan Bumi sangat penting bagi kehidupan manusia dan makhluk hidup lainnya.</p><h4><strong>Fenomena Luar Angkasa yang Memengaruhi Bumi</strong></h4><ul><li><strong>Siklus Matahari</strong>: Aktivitas Matahari dapat mempengaruhi Bumi, seperti dalam fenomena cuaca luar angkasa yang dapat menyebabkan gangguan pada satelit komunikasi atau sistem GPS.</li><li><strong>Radiasi Kosmik</strong>: Partikel berenergi tinggi yang datang dari luar angkasa dapat memengaruhi kesehatan astronot dan teknologi di Bumi.</li><li><strong>Gravitasi</strong>: Gravitasi Bumi bekerja dengan tarik menarik terhadap benda langit lain, seperti bulan yang menyebabkan terjadinya pasang surut air laut.</li></ul><h4><strong>Kesimpulan</strong></h4><p>Bumi adalah planet yang mendukung kehidupan dengan berbagai keunikannya. Antariksa, meskipun begitu luas dan penuh dengan benda langit yang misterius, memberikan kita kesempatan untuk mengeksplorasi dan memahami lebih dalam tentang alam semesta yang lebih besar dari apa yang dapat kita lihat sehari-hari.</p>', '2024-12-16', 'root', 2, 0, 1),
(54, 'Logaritma', '<p>&nbsp;</p><p>Berikut adalah materi mengenai <strong>Logaritma</strong> untuk catatan Anda:</p><h3><strong>Logaritma</strong></h3><h4><strong>Pengertian Logaritma</strong></h4><p>Logaritma adalah operasi matematika yang merupakan kebalikan dari operasi perpangkatan (eksponen). Dalam logaritma, kita mencari angka yang harus dipangkatkan untuk mendapatkan hasil tertentu. Secara lebih formal, jika bx=yb^x = ybx=y, maka logaritma yyy dengan basis bbb adalah xxx, yang ditulis sebagai:</p><p>log⁡b(y)=x\\log_b (y) = xlogb​(y)=x</p><p>Artinya, logaritma dari yyy dengan basis bbb adalah eksponen yang harus dipakai untuk memperoleh yyy dari bbb.</p><h4><strong>Notasi Logaritma</strong></h4><ul><li><p><strong>Notasi umum</strong>:</p><p>log⁡b(y)=x\\log_b (y) = xlogb​(y)=x</p><p>Artinya: \"Logaritma dari yyy dengan basis bbb adalah xxx.\"</p></li><li><p><strong>Contoh</strong>:</p><p>log⁡2(8)=3\\log_2 (8) = 3log2​(8)=3</p><p>Karena 23=82^3 = 823=8, maka logaritma dari 8 dengan basis 2 adalah 3.</p></li><li><p><strong>Logaritma Natural</strong>:<br>Logaritma dengan basis eee (bilangan Euler, sekitar 2,718) disebut <strong>logaritma natural</strong>, yang ditulis sebagai ln⁡(y)\\ln(y)ln(y).</p><p>ln⁡(ex)=x\\ln(e^x) = xln(ex)=x</p></li><li><p><strong>Logaritma Common</strong>:<br>Logaritma dengan basis 10 disebut <strong>logaritma common</strong>, yang ditulis sebagai log⁡(y)\\log(y)log(y) atau log⁡10(y)\\log_{10}(y)log10​(y).</p><p>log⁡10(100)=2\\log_{10} (100) = 2log10​(100)=2</p><p>Karena 102=10010^2 = 100102=100.</p></li></ul><h4><strong>Sifat-sifat Logaritma</strong></h4><p>Logaritma memiliki beberapa sifat yang sangat berguna dalam perhitungan dan penyederhanaan ekspresi matematika:</p><ol><li><p><strong>Sifat Perkalian</strong>:</p><p>log⁡b(x⋅y)=log⁡b(x)+log⁡b(y)\\log_b (x \\cdot y) = \\log_b (x) + \\log_b (y)logb​(x⋅y)=logb​(x)+logb​(y)</p><p>Artinya, logaritma dari perkalian dua angka sama dengan jumlah logaritma dari angka-angka tersebut.</p><p><strong>Contoh</strong>:</p><p>log⁡2(8⋅4)=log⁡2(8)+log⁡2(4)\\log_2 (8 \\cdot 4) = \\log_2 (8) + \\log_2 (4)log2​(8⋅4)=log2​(8)+log2​(4) log⁡2(32)=3+2=5\\log_2 (32) = 3 + 2 = 5log2​(32)=3+2=5</p><p>Karena 25=322^5 = 3225=32.</p></li><li><p><strong>Sifat Pembagian</strong>:</p><p>log⁡b(xy)=log⁡b(x)−log⁡b(y)\\log_b \\left( \\frac{x}{y} \\right) = \\log_b (x) - \\log_b (y)logb​(yx​)=logb​(x)−logb​(y)</p><p>Artinya, logaritma dari pembagian dua angka sama dengan selisih logaritma dari angka-angka tersebut.</p><p><strong>Contoh</strong>:</p><p>log⁡2(84)=log⁡2(8)−log⁡2(4)\\log_2 \\left( \\frac{8}{4} \\right) = \\log_2 (8) - \\log_2 (4)log2​(48​)=log2​(8)−log2​(4) log⁡2(2)=3−2=1\\log_2 (2) = 3 - 2 = 1log2​(2)=3−2=1</p><p>Karena 21=22^1 = 221=2.</p></li><li><p><strong>Sifat Pemangkatan</strong>:</p><p>log⁡b(xn)=n⋅log⁡b(x)\\log_b (x^n) = n \\cdot \\log_b (x)logb​(xn)=n⋅logb​(x)</p><p>Artinya, logaritma dari sebuah angka yang dipangkatkan sama dengan eksponen dikalikan dengan logaritma angka tersebut.</p><p><strong>Contoh</strong>:</p><p>log⁡2(82)=2⋅log⁡2(8)\\log_2 (8^2) = 2 \\cdot \\log_2 (8)log2​(82)=2⋅log2​(8) log⁡2(64)=2⋅3=6\\log_2 (64) = 2 \\cdot 3 = 6log2​(64)=2⋅3=6</p><p>Karena 26=642^6 = 6426=64.</p></li><li><p><strong>Logaritma dari 1</strong>:</p><p>log⁡b(1)=0\\log_b (1) = 0logb​(1)=0</p><p>Karena b0=1b^0 = 1b0=1 untuk setiap nilai bbb yang lebih besar dari 0.</p></li><li><p><strong>Logaritma dari Basis</strong>:</p><p>log⁡b(b)=1\\log_b (b) = 1logb​(b)=1</p><p>Karena b1=bb^1 = bb1=b.</p></li><li><p><strong>Perubahan Basis Logaritma</strong>: Untuk mengubah basis logaritma, kita dapat menggunakan rumus perubahan basis:</p><p>log⁡b(x)=log⁡c(x)log⁡c(b)\\log_b (x) = \\frac{\\log_c (x)}{\\log_c (b)}logb​(x)=logc​(b)logc​(x)​</p><p>Di mana ccc adalah basis baru yang diinginkan (biasanya 10 atau eee).</p></li></ol><h4><strong>Contoh-contoh Perhitungan Logaritma</strong></h4><ol><li><strong>Contoh 1</strong>:<br>Tentukan log⁡2(32)\\log_2 (32)log2​(32). Karena 25=322^5 = 3225=32, maka log⁡2(32)=5\\log_2 (32) = 5log2​(32)=5.</li><li><strong>Contoh 2</strong>:<br>Tentukan log⁡3(81)\\log_3 (81)log3​(81). Karena 34=813^4 = 8134=81, maka log⁡3(81)=4\\log_3 (81) = 4log3​(81)=4.</li><li><strong>Contoh 3</strong>:<br>Tentukan log⁡10(1000)\\log_{10} (1000)log10​(1000). Karena 103=100010^3 = 1000103=1000, maka log⁡10(1000)=3\\log_{10} (1000) = 3log10​(1000)=3.</li></ol><h4><strong>Aplikasi Logaritma</strong></h4><p>Logaritma banyak digunakan dalam berbagai bidang, di antaranya:</p><ol><li><strong>Ilmu Komputer</strong>: Logaritma digunakan dalam algoritma pencarian, pemrosesan data, dan kriptografi.</li><li><strong>Ekonomi dan Keuangan</strong>: Logaritma digunakan untuk menghitung pertumbuhan eksponensial, seperti dalam perhitungan bunga majemuk atau inflasi.</li><li><strong>Fisika</strong>: Dalam fisika, logaritma sering digunakan dalam perhitungan pH dalam kimia, skala Richter untuk gempa bumi, dan hukum peluruhan radioaktif.</li><li><strong>Biologi</strong>: Logaritma digunakan untuk memodelkan pertumbuhan populasi atau proses biologis lainnya yang mengikuti pola eksponensial.</li></ol><h4><strong>Penyelesaian Persamaan Logaritma</strong></h4><ol><li><p><strong>Contoh Persamaan 1</strong>:<br>Selesaikan log⁡2(x)=5\\log_2 (x) = 5log2​(x)=5. Menyelesaikannya dengan mengubah bentuk logaritma ke bentuk eksponensial:</p><p>25=x2^5 = x25=x x=32x = 32x=32</p></li><li><p><strong>Contoh Persamaan 2</strong>:<br>Selesaikan log⁡3(x)=4\\log_3 (x) = 4log3​(x)=4. Menyelesaikannya dengan mengubah bentuk logaritma ke bentuk eksponensial:</p><p>34=x3^4 = x34=x x=81x = 81x=81</p></li></ol><h4><strong>Kesimpulan</strong></h4><p>Logaritma adalah alat penting dalam matematika untuk menyederhanakan perhitungan yang melibatkan eksponen. Dengan memahami sifat-sifat logaritma dan cara penggunaannya, kita dapat memecahkan berbagai masalah matematika dan aplikasi praktis dalam banyak bidang ilmu.</p>', '2024-12-16', 'root', 1, 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int NOT NULL,
  `nama` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama`) VALUES
(5, 'Bhs. Indonesia'),
(7, 'Bhs. Inggris'),
(2, 'IPA'),
(3, 'IPS'),
(1, 'Matematika'),
(8, 'PAI'),
(4, 'PKN'),
(9, 'PPLG');

-- --------------------------------------------------------

--
-- Table structure for table `komentar`
--

CREATE TABLE `komentar` (
  `id` int NOT NULL,
  `catatan_id` int NOT NULL,
  `user_id` int NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `komentar`
--

INSERT INTO `komentar` (`id`, `catatan_id`, `user_id`, `comment`, `created_at`) VALUES
(1, 52, 1, 'hry', '2025-01-08 07:16:36'),
(2, 52, 1, 'mmm', '2025-01-08 07:18:47'),
(3, 52, 1, 'halo man teman', '2025-01-08 07:20:48'),
(4, 52, 1, 'kksajkjk', '2025-01-08 07:51:36');

-- --------------------------------------------------------

--
-- Table structure for table `pin_catatan`
--

CREATE TABLE `pin_catatan` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `catatan_id` int NOT NULL,
  `pinned` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pin_catatan`
--

INSERT INTO `pin_catatan` (`id`, `user_id`, `catatan_id`, `pinned`, `created_at`) VALUES
(7, 3, 38, 1, '2024-12-15 02:54:49'),
(12, 5, 53, 1, '2024-12-16 08:29:49'),
(13, 1, 52, 1, '2024-12-17 02:03:03'),
(18, 4, 51, 1, '2025-01-09 05:22:52');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `bio` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `foto_profile` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `role` enum('penulis','admin') DEFAULT 'penulis'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `bio`, `foto_profile`, `created_at`, `role`) VALUES
(1, 'LuKy', '$2y$10$kMP2pGN.57aE/E/MHBE8yuk1atcbWUkjNHbtKhsurKoMgHEhYtfkG', 'mmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmm', 'profile_675d8047eae6e7.81962872.jpg', '2024-11-24 14:57:47', 'penulis'),
(3, 'root', '$2y$10$p58GNwyKvK0.3OR36EeYgOeEbjctsjnJ7consmRHa.0IK4VeqKWL6', '', NULL, '2024-11-30 07:12:43', 'penulis'),
(4, 'wisnu', '$2y$10$VYwuujKlCpwE26/z7GnLdOQY7UWpouaeYFz9xmf97rcTtB0Mg2JdS', NULL, NULL, '2024-12-11 15:29:04', 'penulis'),
(5, 'saya', '$2y$10$5WVLRtYRNGVIrWvE0.tnZOiQAxz9mrfWAPSmb28USOq/WTObA2AMm', NULL, NULL, '2024-12-16 08:22:12', 'penulis'),
(6, 'admin', '$2y$10$/2k/3YMweuDa0ZnFE1BdtuTsEn5XkYEQhhtcSwvX5nFGHuzQ6b/m6', NULL, NULL, '2025-01-07 02:28:54', 'admin'),
(7, 'penulis', '$2y$10$M8rYxcos2HY0TIXUrBXRceNoVe0HWu1xYqFPZskrzhjEYEdJSOdvi', NULL, NULL, '2025-01-09 14:12:47', 'penulis'),
(8, 'my', '$2y$10$ZkJpuOdwo/CJ5/uWyGdxXORFu6r/oylbY5dKtwUBxWIue7tLnbbk.', NULL, NULL, '2025-01-15 06:14:55', 'penulis'),
(9, 'ardi', '$2y$10$XOQqSYnIspcpKRAw/KyjIO3.EBwxQOhd6n.P5.6X4FZs7qB3w389i', NULL, NULL, '2025-01-15 07:21:08', 'penulis'),
(10, 'guest', 'password123', NULL, NULL, '2025-08-19 03:34:42', 'penulis'),
(12, 'guest1', '$2y$10$HxKHzqWdiliq92qyaNI7eunzGGHBjk/o6oMVCSKJN6.OkQciw6uae', NULL, NULL, '2025-08-19 03:40:09', 'penulis');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `catatan_pelajaran`
--
ALTER TABLE `catatan_pelajaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_kategori` (`kategori_id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama` (`nama`);

--
-- Indexes for table `komentar`
--
ALTER TABLE `komentar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `catatan_id` (`catatan_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `pin_catatan`
--
ALTER TABLE `pin_catatan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `catatan_id` (`catatan_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `catatan_pelajaran`
--
ALTER TABLE `catatan_pelajaran`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `komentar`
--
ALTER TABLE `komentar`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pin_catatan`
--
ALTER TABLE `pin_catatan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `catatan_pelajaran`
--
ALTER TABLE `catatan_pelajaran`
  ADD CONSTRAINT `fk_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `komentar`
--
ALTER TABLE `komentar`
  ADD CONSTRAINT `komentar_ibfk_1` FOREIGN KEY (`catatan_id`) REFERENCES `catatan_pelajaran` (`id`),
  ADD CONSTRAINT `komentar_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `pin_catatan`
--
ALTER TABLE `pin_catatan`
  ADD CONSTRAINT `pin_catatan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `pin_catatan_ibfk_2` FOREIGN KEY (`catatan_id`) REFERENCES `catatan_pelajaran` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
