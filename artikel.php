<?php
// artikel.php
session_start();

// --- KONEKSI DATABASE ---
$host = "localhost";
$user = "root";
$pass = "";
$db   = "mindher_db"; 

$conn = mysqli_connect($host,$user, $pass,$db);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// --- DAFTAR 20 KATEGORI LENGKAP ---
$categories = [
    'Independent Woman', 'Self-Awareness', 'Calm Energy', 'Self Love',
    'Relationships', 'Parenting', 'Parenting Prep', 'Positive Parenting',
    'Family Dynamics', 'Mindfulness', 'Emotional Health', 'Career & Ambition',
    'Social & Friendship', 'Digital Wellbeing', 'Healing & Recovery',
    'Communication & Assertiveness', 'Financial Literacy', 'Healthy Habits & Routine',
    'Self-Expression & Identity', 'Academic Life'
];

// --- FILTER KATEGORI ARTIKEL ---
$kategori = isset($_GET['kategori']) ? trim($_GET['kategori']) : '';$kategori_escaped = mysqli_real_escape_string($conn,$kategori);

$query = "SELECT * FROM artikel WHERE 1=1";
if ($kategori_escaped !== '') {$query .= " AND LOWER(TRIM(kategori)) = LOWER(TRIM('$kategori_escaped'))";
}
$query .= " ORDER BY id DESC";
$result = mysqli_query($conn,$query);

$articles_list = [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel & Rekomendasi Buku 💜 - RuangPuan</title>

    <!-- Tailwind CSS & Lucide Icons -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Quicksand:wght@500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body { font-family: 'Quicksand', sans-serif; background-color: #FAF8FC; }
        h1, h2, h3, h4, .font-cute { font-family: 'Fredoka', cursive; }
        .bouncy-hover { transition: all 0.25s ease-in-out; }
        .bouncy-hover:hover { transform: translateY(-3px); }
        .custom-scroll::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #C084FC; border-radius: 10px; }
        .custom-scroll::-webkit-scrollbar-track { background: #F3E8FF; }
    </style>
</head>
<body class="text-slate-700 min-h-screen">

    <main class="p-6 md:p-8 max-w-6xl mx-auto space-y-8">
        
        <!-- HEADER UTAMA -->
        <header class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="inline-block bg-purple-100 text-purple-600 font-bold px-3 py-1 rounded-full text-xs mb-2">
                    ✨ RUANG BACA & PSIKOEDUKASI
                </div>
                <h1 class="text-2xl md:text-3xl font-bold text-slate-800 mb-1">Eksplorasi Artikel 📖</h1>
                <p class="text-slate-500 font-medium text-sm">Temukan berbagai bacaan psikoedukasi dan pengembangan diri terbaik.</p>
            </div>

            <!-- CARD KECIL: Tombol Pemicu Menuju Tampilan Rekomendasi Buku -->
            <div onclick="openBookPageView()" class="bouncy-hover bg-gradient-to-r from-purple-600 to-indigo-600 text-white p-4 rounded-2xl shadow-md cursor-pointer flex items-center gap-4 border border-purple-400/30 group">
                <div class="bg-white/20 p-2.5 rounded-xl backdrop-blur-sm group-hover:scale-110 transition-transform">
                    <i data-lucide="book-open" class="w-6 h-6 text-white"></i>
                </div>
                <div>
                    <span class="text-[10px] bg-white/20 px-2 py-0.5 rounded font-bold uppercase tracking-wider">Spesial Pilihan</span>
                    <h3 class="font-bold text-sm mt-0.5">Rekomendasi Bacaan Buku</h3>
                    <p class="text-[11px] text-purple-200">Klik untuk melihat daftar buku 📚</p>
                </div>
                <i data-lucide="chevron-right" class="w-5 h-5 ml-2 text-purple-200 group-hover:translate-x-1 transition-transform"></i>
            </div>
        </header>

        <!-- FILTER KATEGORI HORIZONTAL -->
        <div class="flex items-center gap-2 overflow-x-auto pb-2 custom-scroll">
            <a href="artikel.php" class="whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-bold transition-all border <?= $kategori == '' ? 'bg-purple-600 text-white border-purple-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-purple-50' ?>">
                Semua Topik
            </a>
            <?php foreach($categories as$c_item): ?>
                <?php $active = (strtolower(trim($kategori)) == strtolower(trim($c_item))); ?>
                <a href="artikel.php?kategori=<?= urlencode($c_item); ?>" 
                   class="whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-bold transition-all border <?= $active ? 'bg-purple-600 text-white border-purple-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-purple-50' ?>">
                    <?= htmlspecialchars($c_item); ?>
                </a>
            <?php endforeach; ?>
        </div>


        <!-- ================= SEKSI: KATALOG ARTIKEL ================= -->
        <section>
            <div class="flex items-center gap-2 mb-4">
                <i data-lucide="newspaper" class="text-purple-600 w-5 h-5"></i>
                <h2 class="text-xl font-bold text-slate-800">Artikel Psikoedukasi</h2>
            </div>

            <?php if($result && mysqli_num_rows($result) > 0): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <?php 
                            $articles_list[(string)$row['id']] =$row;
                            $id =$row['id'];
                        ?>
                        <div class="bouncy-hover bg-white border border-slate-100 rounded-2xl p-5 flex flex-col justify-between shadow-sm hover:shadow-md relative overflow-hidden group">
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <span class="bg-purple-50 text-purple-600 font-bold px-2.5 py-0.5 rounded-full text-[11px] border border-purple-100">
                                        <?= htmlspecialchars($row['kategori']); ?>
                                    </span>
                                    <div class="flex items-center gap-1 text-slate-400 text-xs font-medium">
                                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                                        <span><?= (int)$row['baca_menit']; ?> mnt</span>
                                    </div>
                                </div>

                                <h3 class="text-base font-bold text-slate-800 leading-snug mb-2 group-hover:text-purple-600 transition-colors cursor-pointer" onclick="openArticleModal(<?= $id; ?>)">
                                    <?= htmlspecialchars($row['judul']); ?>
                                </h3>

                                <p class="text-slate-500 text-xs line-clamp-3 mb-5 font-medium leading-relaxed">
                                    <?= htmlspecialchars($row['ringkasan']); ?>
                                </p>
                            </div>

                            <button onclick="openArticleModal(<?= $id; ?>)" class="w-full bg-purple-50 hover:bg-purple-600 text-purple-600 hover:text-white font-bold py-2 rounded-xl transition-all flex items-center justify-center gap-2 text-xs">
                                <span>Baca Artikel</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="bg-white border border-slate-100 rounded-2xl p-8 text-center max-w-sm mx-auto shadow-sm">
                    <div class="text-4xl mb-2">🔍</div>
                    <h3 class="text-base font-bold text-slate-700 mb-1">Artikel Belum Tersedia</h3>
                    <p class="text-slate-400 text-xs mb-4">Belum ada artikel untuk kategori ini.</p>
                    <a href="artikel.php" class="inline-block bg-purple-600 text-white font-bold px-4 py-2 rounded-xl text-xs">
                        Tampilkan Semua
                    </a>
                </div>
            <?php endif; ?>
        </section>

    </main>


    <!-- ================= TAMPILAN BARU / HALAMAN KHUSUS REKOMENDASI BUKU (FULL VIEW OVERLAY) ================= -->
    <div id="bookPageView" class="fixed inset-0 bg-[#FAF8FC] z-50 hidden flex flex-col overflow-y-auto custom-scroll">
        <!-- Header Halaman Buku -->
        <div class="bg-gradient-to-r from-purple-900 via-indigo-900 to-slate-900 text-white p-6 md:p-10 shadow-lg">
            <div class="max-w-6xl mx-auto flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <button onclick="closeBookPageView()" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 text-purple-200 px-3.5 py-1.5 rounded-full text-xs font-bold mb-4 transition-all backdrop-blur-sm">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Artikel
                    </button>
                    <div class="inline-flex items-center gap-1.5 bg-purple-500/30 text-purple-200 px-3 py-1 rounded-full text-xs font-bold mb-2 ml-2">
                        ✨ PUSTAKA PILIHAN
                    </div>
                    <h2 class="text-2xl md:text-3xl font-bold">Rekomendasi Buku Bacaan 📚</h2>
                    <p class="text-purple-200 text-xs md:text-sm mt-1 max-w-xl">Pilihan buku psikoedukasi dan pengembangan diri terbaik untuk menemani perjalanan tumbuh kembangmu.</p>
                </div>
            </div>
        </div>

        <!-- Grid Daftar Buku Lengkap -->
        <div class="max-w-6xl mx-auto p-6 md:p-8 w-full flex-1">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" id="fullBookGrid">
                <!-- Diisi secara dinamis melalui JavaScript -->
            </div>
        </div>
    </div>


    <!-- ================= MODAL 1: BACA ARTIKEL ================= -->
    <div id="articleModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white border border-purple-100 rounded-2xl max-w-2xl w-full max-h-[88vh] flex flex-col shadow-2xl overflow-hidden">
            <div class="bg-purple-50 p-5 border-b border-purple-100 flex justify-between items-start">
                <div>
                    <span id="mKategori" class="inline-block bg-purple-600 text-white text-[11px] font-bold px-2.5 py-0.5 rounded-full mb-1.5"></span>
                    <h2 id="mJudul" class="text-lg md:text-xl font-bold text-slate-800 leading-tight"></h2>
                    <div class="flex items-center gap-1.5 text-purple-600 text-xs font-bold mt-2">
                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                        <span id="mWaktu"></span>
                    </div>
                </div>
                <button onclick="closeArticleModal()" class="bg-white text-slate-400 hover:text-purple-600 p-1.5 rounded-lg shadow-sm">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <div class="p-6 overflow-y-auto custom-scroll flex-1">
                <div class="bg-purple-50/60 border border-purple-100 rounded-xl p-4 mb-5 text-purple-900 text-xs font-medium italic flex items-start gap-2.5 leading-relaxed">
                    <span class="text-base">💡</span>
                    <p id="mRingkasan" class="mt-0.5"></p>
                </div>
                
                <div id="mKonten" class="text-slate-700 leading-relaxed font-medium text-sm space-y-4"></div>
            </div>

            <div class="bg-slate-50 p-3.5 border-t border-slate-100 text-center flex justify-between items-center px-6">
                <span class="text-[11px] font-semibold text-purple-500">✨ RuangPuan Psikoedukasi</span>
                <button onclick="closeArticleModal()" class="bg-purple-600 hover:bg-purple-700 text-white font-bold px-6 py-2 rounded-xl text-xs">
                    Tutup Artikel
                </button>
            </div>
        </div>
    </div>


    <!-- ================= MODAL 2: DETAIL ULASAN BUKU ================= -->
    <div id="bookModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full shadow-2xl overflow-hidden border border-purple-100 animate-in fade-in zoom-in duration-200">
            
            <div class="bg-gradient-to-r from-purple-600 to-indigo-600 p-6 text-white relative">
                <button onclick="closeBookModal()" class="absolute right-4 top-4 bg-white/20 hover:bg-white/30 text-white p-1.5 rounded-full transition-all">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
                <span id="bmCategory" class="bg-white/20 text-purple-100 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider inline-block mb-2"></span>
                <h3 id="bmTitle" class="text-xl font-bold leading-snug"></h3>
                <p id="bmAuthor" class="text-xs text-purple-200 font-medium mt-1 flex items-center gap-1">
                    <i data-lucide="user" class="w-3 h-3"></i> <span id="bmAuthorName"></span>
                </p>
            </div>

            <div class="p-6 space-y-5 max-h-[70vh] overflow-y-auto custom-scroll">
                <div>
                    <h4 class="text-xs font-bold text-purple-600 uppercase tracking-wider mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="sparkles" class="w-4 h-4"></i> Kenapa Kamu Harus Baca Buku Ini?
                    </h4>
                    <p id="bmReason" class="text-xs md:text-sm text-slate-600 leading-relaxed font-medium bg-purple-50/50 p-3.5 rounded-2xl border border-purple-100"></p>
                </div>

                <div>
                    <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5 flex items-center gap-1.5">
                        <i data-lucide="book-open-check" class="w-4 h-4 text-purple-500"></i> Gambaran Singkat Isi Buku
                    </h4>
                    <p id="bmOverview" class="text-xs md:text-sm text-slate-600 leading-relaxed font-medium bg-slate-50 p-3.5 rounded-2xl border border-slate-200"></p>
                </div>

                <div class="bg-amber-50/60 border border-amber-200/60 p-4 rounded-2xl relative">
                    <span class="text-[10px] font-bold text-amber-700 uppercase tracking-wider block mb-1">💬 Kutipan Inspiratif</span>
                    <blockquote id="bmQuote" class="text-xs text-slate-700 italic font-serif leading-relaxed"></blockquote>
                </div>
            </div>

            <div class="bg-slate-50 p-4 border-t border-slate-100 flex justify-end">
                <button onclick="closeBookModal()" class="bg-slate-800 hover:bg-slate-900 text-white font-bold px-5 py-2 rounded-xl text-xs">
                    Tutup Ulasan
                </button>
            </div>
        </div>
    </div>


    <!-- ================= JAVASCRIPT ================= -->
    <script>
        const articlesData = <?= json_encode($articles_list, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;

        const bookData = [
            {
                category: 'Independent Woman',
                title: 'Women Who Run with the Wolves',
                author: 'Clarissa Pinkola Estés',
                reason: 'Membantu perempuan menggali kembali kekuatan intuitif, ketangguhan emosional, dan keberanian untuk mandiri secara autentik.',
                overview: 'Buku ini membedah berbagai mitos, dongeng, dan cerita rakyat untuk menjelaskan naluri alami perempuan yang sering tertekan oleh ekspektasi sosial. Mengajarkan cara memulihkan kepercayaan diri dan jiwa yang bebas.',
                quote: '"Ketika seorang perempuan terhubung kembali dengan dirinya yang jujur dan autentik, ia tidak lagi memerlukan validasi orang lain untuk berdiri tegak."'
            },
            {
                category: 'Self-Awareness',
                title: 'Insight',
                author: 'Tasha Eurich',
                reason: 'Sangat cocok untuk belajar melihat diri sendiri secara objektif, memahami pola emosi, dan menyadari persepsi orang lain.',
                overview: 'Mengulas penelitian mendalam tentang bagaimana kesadaran diri (internal dan eksternal) menjadi kunci utama kesuksesan karier, hubungan, dan kebahagiaan pribadi.',
                quote: '"Mengenal diri sendiri bukan berarti mencari kesalahan diri, melainkan memahami kekuatan serta hal-hal yang perlu kita kembangkan dengan penuh kasih."'
            },
            {
                category: 'Calm Energy',
                title: 'Filosofi Teras',
                author: 'Henry Manampiring',
                reason: 'Panduan praktis menjaga kedamaian pikiran dengan menerapkan prinsip stoisisme dalam kehidupan sehari-hari.',
                overview: 'Buku ini menjelaskan ajaran filsafat Stoa dengan gaya bahasa yang santai dan relevan untuk mengatasi cemas, emosi negatif, dan overthinking.',
                quote: '"Kamu tidak bisa mengendalikan tindakan orang lain atau kejadian di sekitarmu, tetapi kamu memegang kendali penuh atas pikiran dan reaksi emosimu sendiri."'
            },
            {
                category: 'Self Love',
                title: 'Mencintai Diri Sendiri',
                author: 'Alvi Syahrin',
                reason: 'Memberikan ruang yang hangat untuk belajar menerima ketidaksempurnaan dan berdamai dengan ekspetasi tinggi yang membebani.',
                overview: 'Berisi kumpulan refleksi singkat dan hangat tentang rasa tertekan, rasa tidak cukup, serta petunjuk praktis untuk memperlakukan diri sendiri dengan ramah.',
                quote: '"Tidak apa-apa jika harimu tidak berjalan sempurna. Yang terpenting adalah kamu tidak menyerah pada dirimu sendiri."'
            },
            {
                category: 'Relationships',
                title: 'The 5 Love Languages',
                author: 'Gary Chapman',
                reason: 'Membuka wawasan tentang cara unik setiap orang menyampaikan dan menerima kasih sayang agar tidak ada kesalahpahaman.',
                overview: 'Menjelaskan 5 bentuk bahasa kasih (kata-kata pujian, waktu berkualitas, hadiah, pelayanan, dan sentuhan fisik) untuk memperbaiki kualitas komunikasi antar pasangan maupun sahabat.',
                quote: '"Bukan karena mereka tidak mencintaimu, melainkan karena mereka menyampaikannya lewat bahasa emosional yang berbeda denganmu."'
            },
            {
                category: 'Parenting',
                title: 'The Book You Wish Your Parents Had Read',
                author: 'Philippa Perry',
                reason: 'Memahami bagaimana hubungan pengasuhan terbentuk dan cara mengelola ikatan emosional tanpa membebankan luka lama.',
                overview: 'Buku ini berfokus pada pentingnya hubungan emosional antara orang tua dan anak, serta cara memecahkan lingkaran pola pengasuhan beracun dari generasi sebelumnya.',
                quote: '"Anak-anak tidak membutuhkan orang tua yang sempurna, mereka hanya membutuhkan orang tua yang hadir secara emosional dan mau mendengarkan."'
            },
            {
                category: 'Parenting Prep',
                title: 'What to Expect Before You\'re Expecting',
                author: 'Heidi Murkoff',
                reason: 'Memberikan kesiapan mental, emosional, serta pengetahuan praktis sebelum melangkah ke jenjang pengasuhan.',
                overview: 'Panduan menyeluruh mencakup persiapan fisik, nutrisi, kesehatan mental, hingga kesiapan finansial dan emosional bagi calon orang tua.',
                quote: '"Persiapan terbaik dalam mengasuh bukan sekadar kesiapan finansial, melainkan kesiapan emosional untuk tumbuh bersama buah hati."'
            },
            {
                category: 'Positive Parenting',
                title: 'No-Drama Discipline',
                author: 'Daniel J. Siegel & Tina Payne Bryson',
                reason: 'Mengajarkan cara mengarahkan anak tanpa emosi meledak-ledak, sambil membangun ikatan emosional yang sehat.',
                overview: 'Menjelaskan perkembangan otak anak dan bagaimana merespons kemarahan atau ketidakpatuhan anak dengan pendekatan yang tenang namun tetap tegas.',
                quote: '"Tujuan disiplin bukanlah memberi hukuman, melainkan mengajarkan regulasi emosi dan pemahaman diri pada anak."'
            },
            {
                category: 'Family Dynamics',
                title: 'Adult Children of Emotionally Immature Parents',
                author: 'Lindsay C. Gibson',
                reason: 'Membantu menyembuhkan rasa cemas atau bersalah akibat dinamika keluarga yang kurang stabil secara emosional.',
                overview: 'Membahas cara mengenali orang tua yang tidak matang secara emosional, memahami dampaknya pada kepribadian kita saat dewasa, serta cara memulihkan batas emosi yang sehat.',
                quote: '"Menetapkan batasan emosional dengan keluarga bukanlah tanda tidak sayang, melainkan bentuk perlindungan atas kesehatan mentalmu."'
            },
            {
                category: 'Mindfulness',
                title: 'Peace Is Every Step',
                author: 'Thich Nhat Hanh',
                reason: 'Sangat menenangkan untuk dibaca saat merasa overwhelmed oleh hiruk-pikuk tugas dan pikiran harian.',
                overview: 'Mengajarkan cara menemukan kedamaian dalam aktivitas sehari-hari, seperti saat bernapas, berjalan, atau bahkan saat mencuci piring.',
                quote: '"Kedamaian bukanlah hal yang harus kamu cari di tempat jauh; kedamaian ada di setiap napas dan langkah yang kamu ambil dengan sadar."'
            },
            {
                category: 'Emotional Health',
                title: 'Emotional First Aid',
                author: 'Guy Winch',
                reason: 'Memberikan penanganan praktis saat mengalami penolakan, rasa bersalah, atau kegagalan emosional.',
                overview: 'Membahas 7 luka emosional sehari-hari (seperti penolakan, kesepian, kehilangan) dan memberikan strategi pertolongan pertama layaknya mengobati luka fisik.',
                quote: '"Sebagaimana kita merawat luka fisik, luka emosional juga membutuhkan perhatian dan perawatan yang lembut agar tidak infeksi."'
            },
            {
                category: 'Career & Ambition',
                title: 'Grit: The Power of Passion and Perseverance',
                author: 'Angela Duckworth',
                reason: 'Menjelaskan bahwa keberhasilan karier bukan hanya soal bakat alami, melainkan ketekunan dan daya tahan emosi.',
                overview: 'Berdasarkan riset mendalam, buku ini membuktikan bahwa kombinasi antara minat yang kuat dan ketabahan pantang menyerah adalah penentu utama pencapaian jangka panjang.',
                quote: '"Bakat itu penting, tetapi ketekunan dan semangat pantang menyerah adalah kunci utama yang membawamu sampai ke tujuan."'
            },
            {
                category: 'Social & Friendship',
                title: 'How to Win Friends and Influence People',
                author: 'Dale Carnegie',
                reason: 'Panduan abadi untuk membangun hubungan pertemanan yang hangat, tulus, dan saling menghargai.',
                overview: 'Prinsip-prinsip dasar komunikasi empati, cara mendengarkan secara aktif, serta seni membuat orang lain merasa dihargai tanpa kepalsuan.',
                quote: '"Kamu bisa mendapatkan lebih banyak teman dalam dua bulan dengan menjadi tertarik pada orang lain daripada dua tahun berusaha membuat orang lain tertarik padamu."'
            },
            {
                category: 'Digital Wellbeing',
                title: 'Digital Minimalism',
                author: 'Cal Newport',
                reason: 'Mengajarkan cara mengurangi kelelahan mental akibat paparan media sosial berlebihan.',
                overview: 'Strategi pembersihan digital (digital detox) untuk mengembalikan fokus, waktu luang, dan interaksi nyata yang bermakna tanpa terdistraksi gadget.',
                quote: '"Teknologi adalah alat yang hebat jika digunakan secara sadar, tetapi bisa menjadi beban jika menguasai perhatian harianmu."'
            },
            {
                category: 'Healing & Recovery',
                title: 'The Body Keeps the Score',
                author: 'Bessel van der Kolk',
                reason: 'Membantu memahami bagaimana emosi dan ingatan masa lalu berdampak pada tubuh dan cara memulihkannya.',
                overview: 'Mengulas neurosains di balik trauma emosional dan bagaimana tubuh menyimpan memori tersebut, serta metode terapi modern untuk memulihkan tubuh dan pikiran.',
                quote: '"Pemulihan emosional dimulai ketika kita berani merasakan apa yang selama ini kita sembunyikan dari diri sendiri."'
            },
            {
                category: 'Communication & Assertiveness',
                title: 'Nonviolent Communication',
                author: 'Marshall B. Rosenberg',
                reason: 'Melatih kemampuan mengekspresikan perasaan dan kebutuhan secara tegas tanpa menyakiti orang lain.',
                overview: 'Metode komunikasi 4 langkah (Observasi, Perasaan, Kebutuhan, Permintaan) untuk menyelesaikan konflik secara damai dan saling memahami.',
                quote: '"Di balik setiap kritik dan amarah, selalu ada kebutuhan emosional yang belum terpenuhi dan ingin didengarkan."'
            },
            {
                category: 'Financial Literacy',
                title: 'The Psychology of Money',
                author: 'Morgan Housel',
                reason: 'Mengupas bagaimana keputusan keuangan sangat dipengaruhi oleh persepsi, emosi, dan pola pikir kita.',
                overview: '19 cerita singkat yang memperlihatkan bahwa keberhasilan finansial lebih banyak ditentukan oleh perilaku dan kestabilan emosi daripada rumus matematika.',
                quote: '"Mengelola keuangan dengan baik bukan soal seberapa pintar kamu, melainkan seberapa baik kamu mengendalikan perilaku dan emosimu."'
            },
            {
                category: 'Healthy Habits & Routine',
                title: 'Atomic Habits',
                author: 'James Clear',
                reason: 'Sangat efektif untuk membentuk rutinitas harian positif secara bertahap tanpa merasa tertekan.',
                overview: 'Kerangka kerja praktis tentang bagaimana perubahan kecil 1% setiap hari dapat terakumulasi menjadi hasil yang luar biasa dalam jangka panjang.',
                quote: '"Kamu tidak naik ke tingkat tujuanmu, melainkan jatuh ke tingkat sistem dan kebiasaan harian yang kamu bangun."'
            },
            {
                category: 'Self-Expression & Identity',
                title: 'The Artist\'s Way',
                author: 'Julia Cameron',
                reason: 'Panduan untuk membebaskan keaslian diri, mengekspresikan ide, dan mengatasi rasa takut akan penilaian orang.',
                overview: 'Program 12 minggu untuk memulihkan kreativitas, mengatasi hambatan mental (writer\'s block), dan menemukan keberanian untuk berekspresi.',
                quote: '"Mengekspresikan jati diri yang autentik membutuhkan keberanian untuk menerima proses tanpa harus langsung sempurna."'
            },
            {
                category: 'Academic Life',
                title: 'Deep Work',
                author: 'Cal Newport',
                reason: 'Membantu melatih fokus mendalam di tengah distraksi saat menyelesaikan kuliah, riset, atau tugas akhir.',
                overview: 'Aturan dan pola kerja berfokus tinggi tanpa gangguan untuk menyelesaikan pekerjaan rumit dalam waktu yang lebih cepat dengan hasil maksimal.',
                quote: '"Kemampuan untuk fokus tanpa terdistraksi adalah keterampilan langka yang akan memberikan nilai luar biasa pada hasil kerjamu."'
            }
        ];

        // Render Buku ke Halaman Khusus Buku
        function renderFullBookPage() {
            const container = document.getElementById('fullBookGrid');
            container.innerHTML = '';

            bookData.forEach((book, index) => {
                const card = document.createElement('div');
                card.className = "bg-white border border-slate-100 p-5 rounded-2xl shadow-sm hover:shadow-md cursor-pointer transition-all bouncy-hover flex flex-col justify-between group";
                card.onclick = () => openBookModal(index);

                card.innerHTML = `
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="bg-purple-50 text-purple-600 font-bold px-2.5 py-0.5 rounded-full text-[11px] border border-purple-100">
                                ${book.category}
                            </span>
                        </div>
                        <h3 class="font-bold text-base text-slate-800 group-hover:text-purple-600 transition-colors leading-snug mb-1">
                            ${book.title}
                        </h3>
                        <p class="text-xs text-slate-400 font-medium mb-3 flex items-center gap-1">
                            <i data-lucide="user" class="w-3 h-3"></i> ${book.author}
                        </p>
                        <p class="text-xs text-slate-500 line-clamp-3 font-medium leading-relaxed mb-4">
                            ${book.reason}
                        </p>
                    </div>
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-purple-600">
                        <span>Lihat Ulasan Buku</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                    </div>
                `;
                container.appendChild(card);
            });

            lucide.createIcons();
        }

        // Navigasi Tampilan Halaman Buku
        function openBookPageView() {
            document.getElementById('bookPageView').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            renderFullBookPage();
        }

        function closeBookPageView() {
            document.getElementById('bookPageView').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Buka Modal Detail Buku (Pop-up Ulasan)
        function openBookModal(index) {
            const book = bookData[index];
            if (!book) return;

            document.getElementById('bmCategory').innerText = book.category;
            document.getElementById('bmTitle').innerText = book.title;
            document.getElementById('bmAuthorName').innerText = book.author;
            document.getElementById('bmReason').innerText = book.reason;
            document.getElementById('bmOverview').innerText = book.overview;
            document.getElementById('bmQuote').innerText = book.quote;

            document.getElementById('bookModal').classList.remove('hidden');
            lucide.createIcons();
        }

        function closeBookModal() {
            document.getElementById('bookModal').classList.add('hidden');
        }

        // Buka Modal Artikel
        function openArticleModal(id) {
            const data = articlesData[id];
            if (!data) return;

            document.getElementById('mJudul').innerText = data.judul;
            document.getElementById('mKategori').innerText = data.kategori;
            document.getElementById('mWaktu').innerText = data.baca_menit + ' Menit Estimasi Membaca';
            document.getElementById('mRingkasan').innerText = data.ringkasan;
            
            const mKontenContainer = document.getElementById('mKonten');
            mKontenContainer.innerHTML = ''; 

            const paragraphs = data.konten.split(/\r?\n+/);
            paragraphs.forEach(paragraphText => {
                if (paragraphText.trim() !== '') {
                    const p = document.createElement('p');
                    p.innerText = paragraphText.trim();
                    p.className = 'leading-relaxed mb-4 text-justify';
                    mKontenContainer.appendChild(p);
                }
            });

            document.getElementById('articleModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            lucide.createIcons();
        }

        function closeArticleModal() {
            document.getElementById('articleModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        document.addEventListener("DOMContentLoaded", function() {
            lucide.createIcons();
        });
    </script>
</body>
</html>