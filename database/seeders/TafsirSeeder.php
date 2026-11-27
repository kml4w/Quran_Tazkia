<?php

namespace Database\Seeders;

use App\Models\Tafsir;
use Illuminate\Database\Seeder;

class TafsirSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tafsirs = [
            // ==========================================
            // 1. TAFSIR IBNU KATSIR / KEMENAG (kemenag)
            // ==========================================
            [
                'surah_id' => 1,
                'ayah_number' => 1,
                'tafsir_key' => 'kemenag',
                'language' => 'id',
                'author_name' => 'Tafsir Ibnu Katsir',
                'text' => '<p class="font-arabic text-xl text-right text-tazkia-navy dark:text-blue-300 font-bold mb-3 leading-loose" dir="rtl">بِسْمِ ٱللَّهِ ٱلرَّحْمَـٰنِ ٱلرَّحِيمِ</p>
<p>Para sahabat memulai bacaan Kitabullah dengan basmalah, dan para ulama sepakat bahwa basmalah merupakan salah satu ayat dari surat An-Naml (ayat 30). Kemudian mereka berselisih pendapat apakah basmalah merupakan ayat tersendiri pada permulaan tiap-tiap surat, ataukah hanya ditulis pada tiap-tiap permulaan surat saja. Atau apakah basmalah merupakan sebagian dari satu ayat pada tiap-tiap surat, atau memang demikian dalam surat Al-Fatihah, tidak pada yang lainnya; ataukah basmalah sengaja ditulis untuk memisahkan antara satu surat dengan yang lainnya, sedangkan ia sendiri bukan merupakan suatu ayat. Mengenai masalah ini banyak pendapat yang dikatakan oleh ulama, baik Salaf maupun Khalaf.</p>
<p class="font-bold mt-3 mb-1 text-tazkia-navy dark:text-blue-300">Hadits Pertama (Qira\'ah Basmalah Tanpa Jahar / Sirr):</p>
<p>Dari Anas bin Malik radhiyallahu \'anhu, ia berkata:</p>
<p class="font-arabic text-lg text-right text-tazkia-navy dark:text-blue-300 my-2 leading-loose bg-blue-50/50 dark:bg-gray-800 p-3 rounded-xl border-r-4 border-tazkia-navy dark:border-blue-400" dir="rtl">عَنْ أَنَسِ بْنِ مَالِكٍ أَنَّ النَّبِيَّ صَلَّى اللَّهُ عَلَيْهِ وَسَلَّمَ وَأَبَا بَكْرٍ وَعُمَرَ وَعُثْمَانَ رَضِيَ اللَّهُ عَنْهُمْ كَانُوا يَفْتَتِحُونَ الصَّلاَةَ بِـ { الْحَمْدُ لِلَّهِ رَبِّ الْعَالَمِينَ }</p>
<p><i>"Saya shalat di belakang Nabi SAW, Abu Bakar, Umar, dan Utsman. Mereka memulai shalat dengan \'Al-Hamdulillahi Rabbil \'Alamin\' tanpa menyuarakan Bismillahirrahmanirrahim di awal bacaan maupun di akhirnya."</i> (HR. Al-Bukhari & Muslim).</p>
<p class="font-bold mt-3 mb-1 text-tazkia-navy dark:text-blue-300">Hadits Kedua (Qira\'ah Basmalah Jahar):</p>
<p>Dari Ummu Salamah radhiyallahu \'anha, ia berkata:</p>
<p class="font-arabic text-lg text-right text-tazkia-navy dark:text-blue-300 my-2 leading-loose bg-blue-50/50 dark:bg-gray-800 p-3 rounded-xl border-r-4 border-tazkia-navy dark:border-blue-400" dir="rtl">عَنْ أُمِّ سَلَمَةَ قَالَتْ: كَانَ رَسُولُ اللَّهِ صَلَّى اللَّهُ عَلَيْهِ وَسَلَّمَ يُقَطِّعُ قِرَاءَتَهُ: { بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ } ، { الْحَمْدُ لِلَّهِ رَبِّ الْعَالَمِينَ } ، { الرَّحْمَنِ الرَّحِيمِ } ، { مَالِكِ يَوْمِ الدِّينِ }</p>
<p><i>"Rasulullah SAW membaca Al-Qur\'an ayat demi ayat: \'Bismillahirrahmanirrahim\', \'Alhamdulillahi Rabbil \'alamin\', \'Ar-Rahmanir-Rahim\', \'Maliki Yaumiddin\'."</i> (HR. Ahmad, Abu Dawud, dan At-Tirmidzi).</p>
<p class="font-bold mt-3 mb-1 text-tazkia-navy dark:text-blue-300">Makna Ism (Allah, Ar-Rahman, Ar-Rahim):</p>
<p>Kata <b>Allah</b> adalah nama bagi Dzat yang Maha Suci, Yang Wajib Adanya (Wajib al-Wujud), yang berhak disembah dengan sebenar-benarnya. Adapun <b>Ar-Rahman</b> dan <b>Ar-Rahim</b> adalah dua nama yang diambil dari kata <i>Ar-Rahmah</i> (kasih sayang). Ar-Rahman menunjukkan rahmat yang maha luas untuk seluruh makhluk di dunia, sedangkan Ar-Rahim khusus untuk orang-orang yang beriman kelak di akhirat.</p>',
            ],
            [
                'surah_id' => 1,
                'ayah_number' => 2,
                'tafsir_key' => 'kemenag',
                'language' => 'id',
                'author_name' => 'Tafsir Ibnu Katsir',
                'text' => '<p class="font-arabic text-xl text-right text-tazkia-navy dark:text-blue-300 font-bold mb-3 leading-loose" dir="rtl">ٱلْحَمْدُ لِلَّهِ رَبِّ ٱلْعَـٰلَمِينَ</p>
<p>Para ahli qira\'at yang tujuh telah sepakat membaca <b>Al-Hamdu</b> dengan rafa\' (dammah pada huruf dal), menjadikannya sebagai mubtada\', sedangkan khabarnya ialah <b>Lillahi</b>. Maknanya adalah segala bentuk pujian dan sanjungan hanya milik Allah semata, bukan untuk selain-Nya dari makhluk-makhluk yang diciptakan-Nya.</p>
<p class="font-bold mt-3 mb-1 text-tazkia-navy dark:text-blue-300">Keutamaan Lafazh Al-Hamdulillah (Hadits):</p>
<p>Diriwayatkan dari Ibnu Umar radhiyallahu \'anhuma, bahwa Rasulullah SAW bersabda:</p>
<p class="font-arabic text-lg text-right text-tazkia-navy dark:text-blue-300 my-2 leading-loose bg-blue-50/50 dark:bg-gray-800 p-3 rounded-xl border-r-4 border-tazkia-navy dark:border-blue-400" dir="rtl">عَنْ ابْنِ عُمَرَ أَنَّ رَسُولَ اللَّهِ صَلَّى اللَّهُ عَلَيْهِ وَسَلَّمَ حَدَّثَهُمْ أَنَّ عَبْدًا مِنْ عِبَادِ اللَّهِ قَالَ: يَا رَبِّ لَكَ الْحَمْدُ كَمَا يَنْبَغِي لِجَلاَلِ وَجْهِكَ وَلِعَظِيمِ سُلْطَانِكَ</p>
<p><i>"Bahwasanya seorang hamba membaca: \'Ya Rabbi, lakal hamdu kama yanbaghi lijalali wajhika wa \'azhimi sulthanik\' (Wahai Tuhanku, bagi-Mu segala puji sebagaimana yang layak bagi keagungan wajah-Mu dan keagungan kekuasaan-Mu). Dua malaikat merasa kesulitan mencatat pahalanya, lalu Allah berfirman: Tulislah sebagaimana yang diucapkan hamba-Ku itu hingga dia menemui-Ku dan Aku sendiri yang membalasnya."</i> (HR. Ibnu Majah).</p>
<p class="font-bold mt-3 mb-1 text-tazkia-navy dark:text-blue-300">Makna Al-\'Alamin:</p>
<p><b>Rabb</b> berarti Penguasa, Pemilik, dan Pengatur. Sedangkan <b>Al-\'Alamin</b> adalah bentuk jamak dari <i>\'alam</i>, yaitu segala sesuatu yang ada selain Allah SWT. Setiap jenis makhluk dinamakan satu alam (alam manusia, alam malaikat, alam jin, alam hewan, dan alam tumbuh-tumbuhan).</p>',
            ],
            [
                'surah_id' => 1,
                'ayah_number' => 3,
                'tafsir_key' => 'kemenag',
                'language' => 'id',
                'author_name' => 'Tafsir Ibnu Katsir',
                'text' => '<p class="font-arabic text-xl text-right text-tazkia-navy dark:text-blue-300 font-bold mb-3 leading-loose" dir="rtl">ٱلرَّحْمَـٰنِ ٱلرَّحِيمِ</p>
<p>Allah SWT mengulangi penyebutan <b>Ar-Rahman Ar-Rahim</b> setelah <b>Rabbil \'Alamin</b> untuk menegaskan bahwa Penguasa alam semesta ini mengatur makhluk-makhluk-Nya dengan kasih sayang dan rahmat, bukan dengan kesewenang-wenangan.</p>
<p class="font-bold mt-3 mb-1 text-tazkia-navy dark:text-blue-300">Perbedaan Ar-Rahman dan Ar-Rahim dalam Hadits:</p>
<p>Diriwayatkan dalam sebuah hadits marfu\':</p>
<p class="font-arabic text-lg text-right text-tazkia-navy dark:text-blue-300 my-2 leading-loose bg-blue-50/50 dark:bg-gray-800 p-3 rounded-xl border-r-4 border-tazkia-navy dark:border-blue-400" dir="rtl">الرَّحْمَنُ رَحْمَنُ الدُّنْيَا وَالْآخِرَةِ ، وَالرَّحِيمُ رَحِيمُ الْآخِرَةِ</p>
<p><i>"Ar-Rahman adalah Yang Maha Pengasih di dunia dan akhirat, sedangkan Ar-Rahim adalah Yang Maha Penyayang di akhirat."</i></p>',
            ],
            [
                'surah_id' => 1,
                'ayah_number' => 4,
                'tafsir_key' => 'kemenag',
                'language' => 'id',
                'author_name' => 'Tafsir Ibnu Katsir',
                'text' => '<p class="font-arabic text-xl text-right text-tazkia-navy dark:text-blue-300 font-bold mb-3 leading-loose" dir="rtl">مَـٰلِكِ يَوْمِ ٱلدِّينِ</p>
<p>Sebagian qari membacanya <b>Maaliki</b> (dengan alif panjang) yang berarti Pemilik, dan sebagian qari membacanya <b>Maliki</b> (dengan alif pendek) yang berarti Raja. Kedua qira\'at ini shahih dan mutawatir.</p>
<p class="font-bold mt-3 mb-1 text-tazkia-navy dark:text-blue-300">Makna Yaumid-Din (Hari Pembalasan):</p>
<p><b>Ad-Din</b> di sini berarti pembalasan dan perhitungan amal perbuatan. Allah berfirman:</p>
<p class="font-arabic text-lg text-right text-tazkia-navy dark:text-blue-300 my-2 leading-loose bg-blue-50/50 dark:bg-gray-800 p-3 rounded-xl border-r-4 border-tazkia-navy dark:border-blue-400" dir="rtl">يَوْمَئِذٍ يُوَفِّيهِمُ اللَّهُ دِينَهُمُ الْحَقَّ</p>
<p><i>"Pada hari itu Allah membalas mereka menurut pembalasan yang setimpal dan sebenarnya."</i> (QS. An-Nur: 25).</p>
<p class="font-bold mt-3 mb-1 text-tazkia-navy dark:text-blue-300">Hadits Kepemilikan Hari Kiamat:</p>
<p>Dari Abu Hurairah radhiyallahu \'anhu, Nabi SAW bersabda:</p>
<p class="font-arabic text-lg text-right text-tazkia-navy dark:text-blue-300 my-2 leading-loose bg-blue-50/50 dark:bg-gray-800 p-3 rounded-xl border-r-4 border-tazkia-navy dark:border-blue-400" dir="rtl">يَقْبِضُ اللَّهُ الْأَرْضَ وَيَطْوِي السَّمَاءَ بِيَمِينِهِ ثُمَّ يَقُولُ: أَنَا الْمَلِكُ أَيْنَ مُلُوكُ الْأَرْضِ؟</p>
<p><i>"Allah menggenggam bumi dan melipat langit dengan tangan kanan-Nya, kemudian berfirman: Akulah Raja! Di manakah raja-raja bumi?"</i> (HR. Al-Bukhari & Muslim).</p>',
            ],
            [
                'surah_id' => 1,
                'ayah_number' => 5,
                'tafsir_key' => 'kemenag',
                'language' => 'id',
                'author_name' => 'Tafsir Ibnu Katsir',
                'text' => '<p class="font-arabic text-xl text-right text-tazkia-navy dark:text-blue-300 font-bold mb-3 leading-loose" dir="rtl">إِيَّاكَ نَعْبُدُ وَإِيَّاكَ نَسْتَعِينُ</p>
<p>Bentuk peralihan dari kata ganti orang ketiga (Ghaib) ke kata ganti orang kedua (Mukhatab/Tawajjuh) menunjukkan kedekatan hamba dengan Tuhannya. <b>Iyyaka Na\'budu</b> berarti hanya kepada-Mu kami beribadah, dan <b>Iyyaka Nasta\'in</b> berarti hanya kepada-Mu kami memohon pertolongan.</p>
<p class="font-bold mt-3 mb-1 text-tazkia-navy dark:text-blue-300">Hadits Qudsi Pembagian Shalat Antara Allah dan Hamba-Nya:</p>
<p>Dari Abu Hurairah radhiyallahu \'anhu, Rasulullah SAW bersabda bahwa Allah SWT berfirman:</p>
<p class="font-arabic text-lg text-right text-tazkia-navy dark:text-blue-300 my-2 leading-loose bg-blue-50/50 dark:bg-gray-800 p-3 rounded-xl border-r-4 border-tazkia-navy dark:border-blue-400" dir="rtl">قَسَمْتُ الصَّلاَةَ بَيْنِي وَبَيْنَ عَبْدِي نِصْفَيْنِ وَلِعَبْدِي مَا سَأَلَ، فَإِذَا قَالَ الْعَبْدُ: { الْحَمْدُ لِلَّهِ رَبِّ الْعَالَمِينَ } ، قَالَ اللَّهُ: حَمِدَنِي عَبْدِي... وَإِذَا قَالَ: { إِيَّاكَ نَعْبُدُ وَإِيَّاكَ نَسْتَعِينُ } ، قَالَ: هَذَا بَيْنِي وَبَيْنَ عَبْدِي وَلِعَبْدِي مَا سَأَلَ</p>
<p><i>"Aku membagi shalat antara Aku dan hamba-Ku menjadi dua bagian. Apabila hamba-Ku membaca \'Alhamdulillahi Rabbil \'Alamin\', Allah berfirman: Hamba-Ku telah memuji-Ku... Dan apabila ia membaca \'Iyyaka Na\'budu wa Iyyaka Nasta\'in\', Allah berfirman: Ini adalah antara Aku dan hamba-Ku, dan bagi hamba-Ku apa yang ia minta."</i> (HR. Muslim).</p>',
            ],
            [
                'surah_id' => 1,
                'ayah_number' => 6,
                'tafsir_key' => 'kemenag',
                'language' => 'id',
                'author_name' => 'Tafsir Ibnu Katsir',
                'text' => '<p class="font-arabic text-xl text-right text-tazkia-navy dark:text-blue-300 font-bold mb-3 leading-loose" dir="rtl">ٱهْدِنَا ٱلصِّرَٰطَ ٱلْمُسْتَقِيمَ</p>
<p>Hidayah di sini mengandung arti bimbingan (<i>Taufik</i>) dan ketetapan di atas jalan yang lurus. Yang dimaksud dengan <b>As-Sirath Al-Mustaqim</b> adalah agama Islam, Al-Qur\'an, dan jalan Rasulullah SAW beserta para sahabatnya.</p>
<p class="font-bold mt-3 mb-1 text-tazkia-navy dark:text-blue-300">Hadits Perumpamaan As-Sirath Al-Mustaqim:</p>
<p>Dari An-Nawwas bin Sam\'an radhiyallahu \'anhu, Rasulullah SAW membuat perumpamaan:</p>
<p class="font-arabic text-lg text-right text-tazkia-navy dark:text-blue-300 my-2 leading-loose bg-blue-50/50 dark:bg-gray-800 p-3 rounded-xl border-r-4 border-tazkia-navy dark:border-blue-400" dir="rtl">ضَرَبَ اللَّهُ مَثَلًا صِرَاطًا مُسْتَقِيمًا، وَعَلَى جَنْبَتَيِ الصِّرَاطِ سُورَانِ فِيهِمَا أَبْوَابٌ مُفَتَّحَةٌ، وَعَلَى الْأَبْوَابِ سُتُورٌ مُرْخَاةٌ، وَعَلَى بَابِ الصِّرَاطِ دَاعٍ يَقُولُ: أَيُّهَا النَّاسُ ادْخُلُوا الصِّرَاطَ جَمِيعًا وَلَا تَتَعَوَّجُوا</p>
<p><i>"Allah membuat perumpamaan jalan yang lurus. Di kedua sisi jalan terdapat dua tembok yang memiliki pintu-pintu yang terbuka, dan pada pintu-pintu itu terdapat tirai yang tergerai. Di pintu jalan ada penyeru yang berkata: Wahai manusia, masuklah kalian semua ke dalam jalan ini dan janganlah menyimpang!"</i> (HR. Ahmad & At-Tirmidzi).</p>',
            ],
            [
                'surah_id' => 1,
                'ayah_number' => 7,
                'tafsir_key' => 'kemenag',
                'language' => 'id',
                'author_name' => 'Tafsir Ibnu Katsir',
                'text' => '<p class="font-arabic text-xl text-right text-tazkia-navy dark:text-blue-300 font-bold mb-3 leading-loose" dir="rtl">صِرَٰطَ ٱلَّذِينَ أَنْعَمْتَ عَلَيْهِمْ غَيْرِ ٱلْمَغْضُوبِ عَلَيْهِمْ وَلَا ٱلضَّآلِّينَ</p>
<p>Orang-orang yang telah diberi nikmat oleh Allah adalah sebagaimana disebutkan dalam Surat An-Nisa ayat 69, yaitu para Nabi, Shiddiqin, Syuhada, dan orang-orang Shalih. Adapun <b>Al-Maghdhubi \'Alaihim</b> (yang dimurkai) adalah orang-orang yang mengetahui kebenaran tetapi tidak mengamalkannya (seperti kaum Yahudi), sedangkan <b>Adh-Dhallin</b> (orang-orang sesat) adalah orang-orang yang beramal tanpa ilmu (seperti kaum Nasrani).</p>
<p class="font-bold mt-3 mb-1 text-tazkia-navy dark:text-blue-300">Hadits Penjelasan Al-Maghdhubi \'Alaihim dan Adh-Dhallin:</p>
<p>Dari \'Adi bin Hatim radhiyallahu \'anhu, Rasulullah SAW bersabda:</p>
<p class="font-arabic text-lg text-right text-tazkia-navy dark:text-blue-300 my-2 leading-loose bg-blue-50/50 dark:bg-gray-800 p-3 rounded-xl border-r-4 border-tazkia-navy dark:border-blue-400" dir="rtl">الْيَهُودُ مَغْضُوبٌ عَلَيْهِمْ وَالنَّصَارَى ضُلاَّلٌ</p>
<p><i>"Kaum Yahudi adalah orang-orang yang dimurkai (Al-Maghdhubi \'Alaihim), dan kaum Nasrani adalah orang-orang yang sesat (Adh-Dhallin)."</i> (HR. Ahmad & At-Tirmidzi, Shahih).</p>
<p class="font-bold mt-3 mb-1 text-tazkia-navy dark:text-blue-300">Sunnah Membaca Aamiiin Setelah Surah Al-Fatihah:</p>
<p>Dari Abu Hurairah radhiyallahu \'anhu, Rasulullah SAW bersabda:</p>
<p class="font-arabic text-lg text-right text-tazkia-navy dark:text-blue-300 my-2 leading-loose bg-blue-50/50 dark:bg-gray-800 p-3 rounded-xl border-r-4 border-tazkia-navy dark:border-blue-400" dir="rtl">إِذَا أَمَّنَ الإِمَامُ فَأَمِّنُوا، فَإِنَّهُ مَنْ وَافَقَ تَأْمِينُهُ تَأْمِينَ المَلاَئِكَةِ غُفِرَ لَهُ مَا تَقَدَّمَ مِنْ ذَنْبِهِ</p>
<p><i>"Apabila imam mengucapkan \'Aamiiin\', maka ucapkanlah \'Aamiiin\'. Karena barangsiapa yang ucapan aminnya bersamaan dengan ucapan amin para malaikat, diampuni dosa-dosanya yang telah lalu."</i> (HR. Al-Bukhari & Muslim).</p>',
            ],

            // ==========================================
            // 2. TAFSIR MUYASSAR (muyassar)
            // ==========================================
            [
                'surah_id' => 1,
                'ayah_number' => 1,
                'tafsir_key' => 'muyassar',
                'language' => 'id',
                'author_name' => 'Tafsir Muyassar',
                'text' => '<p class="font-arabic text-xl text-right text-tazkia-navy dark:text-blue-300 font-bold mb-3 leading-loose" dir="rtl">بِسْمِ ٱللَّهِ ٱلرَّحْمَـٰنِ ٱلرَّحِيمِ</p>
<p>Saya memulai membaca Al-Qur\'an dengan menyebut nama Allah, seraya memohon pertolongan kepada-Nya. (<b>Allah</b>) adalah nama bagi Tuhan yang Maha Suci, Yang berhak disembah dengan sebenar-benarnya tanpa sekutu bagi-Nya. (<b>Ar-Rahman</b>) Yang memiliki rahmat yang maha luas mencakup seluruh makhluk. (<b>Ar-Rahim</b>) Yang Maha Penyayang kepada orang-orang yang beriman.</p>
<p class="font-bold mt-3 mb-1 text-tazkia-navy dark:text-blue-300">Hadits Anjuran Membaca Basmalah:</p>
<p>Dari Abu Hurairah radhiyallahu \'anhu, Rasulullah SAW bersabda:</p>
<p class="font-arabic text-lg text-right text-tazkia-navy dark:text-blue-300 my-2 leading-loose bg-blue-50/50 dark:bg-gray-800 p-3 rounded-xl border-r-4 border-tazkia-navy dark:border-blue-400" dir="rtl">كُلُّ أَمْرٍ ذِي بَالٍ لاَ يُبْدَأُ فِيهِ بِـ { بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ } فَهُوَ أَبْتَرُ</p>
<p><i>"Setiap perbuatan penting yang tidak dimulai dengan \'Bismillahirrahmanirrahim\' maka perbuatan tersebut terputus dari keberkahan."</i> (HR. Ar-Rahawi & Ibnu Majah).</p>',
            ],
            [
                'surah_id' => 1,
                'ayah_number' => 2,
                'tafsir_key' => 'muyassar',
                'language' => 'id',
                'author_name' => 'Tafsir Muyassar',
                'text' => '<p class="font-arabic text-xl text-right text-tazkia-navy dark:text-blue-300 font-bold mb-3 leading-loose" dir="rtl">ٱلْحَمْدُ لِلَّهِ رَبِّ ٱلْعَـٰلَمِينَ</p>
<p>Segala puji hanya milik Allah semata atas segala nikmat yang telah dikurniakan-Nya kepada hamba-hamba-Nya. Dialah Pencipta, Pemilik, dan Pengatur seluruh alam semesta (alam manusia, jin, malaikat, hewan, dan tumbuhan).</p>
<p class="font-bold mt-3 mb-1 text-tazkia-navy dark:text-blue-300">Hadits Keutamaan Tahmid:</p>
<p>Dari Anas bin Malik radhiyallahu \'anhu, Rasulullah SAW bersabda:</p>
<p class="font-arabic text-lg text-right text-tazkia-navy dark:text-blue-300 my-2 leading-loose bg-blue-50/50 dark:bg-gray-800 p-3 rounded-xl border-r-4 border-tazkia-navy dark:border-blue-400" dir="rtl">إِنَّ اللَّهَ لَيَرْضَى عَنِ الْعَبْدِ أَنْ يَأْكُلَ الأَكْلَةَ فَيَحْمَدَهُ عَلَيْهَا أَوْ يَشْرَبَ الشَّرْبَةَ فَيَحْمَدَهُ عَلَيْهَا</p>
<p><i>"Sesungguhnya Allah ridha kepada seorang hamba yang memakan makanan lalu memuji-Nya atas makanan itu, atau meminum minuman lalu memuji-Nya atas minuman itu."</i> (HR. Muslim).</p>',
            ],
            [
                'surah_id' => 1,
                'ayah_number' => 3,
                'tafsir_key' => 'muyassar',
                'language' => 'id',
                'author_name' => 'Tafsir Muyassar',
                'text' => '<p class="font-arabic text-xl text-right text-tazkia-navy dark:text-blue-300 font-bold mb-3 leading-loose" dir="rtl">ٱلرَّحْمَـٰنِ ٱلرَّحِيمِ</p>
<p>Allah Maha Pengasih yang rahmat-Nya meliputi seluruh makhluk di dunia, dan Maha Penyayang khusus bagi orang-orang mukmin pada hari kiamat kelak.</p>',
            ],
            [
                'surah_id' => 1,
                'ayah_number' => 4,
                'tafsir_key' => 'muyassar',
                'language' => 'id',
                'author_name' => 'Tafsir Muyassar',
                'text' => '<p class="font-arabic text-xl text-right text-tazkia-navy dark:text-blue-300 font-bold mb-3 leading-loose" dir="rtl">مَـٰلِكِ يَوْمِ ٱلدِّينِ</p>
<p>Dialah Penguasa tunggal pada Hari Pembalasan (Hari Kiamat), di mana tidak ada seorang pun yang memiliki kekuasaan selain Allah SWT.</p>',
            ],
            [
                'surah_id' => 1,
                'ayah_number' => 5,
                'tafsir_key' => 'muyassar',
                'language' => 'id',
                'author_name' => 'Tafsir Muyassar',
                'text' => '<p class="font-arabic text-xl text-right text-tazkia-navy dark:text-blue-300 font-bold mb-3 leading-loose" dir="rtl">إِيَّاكَ نَعْبُدُ وَإِيَّاكَ نَسْتَعِينُ</p>
<p>Hanya kepada-Mu kami beribadah dan mengesakan-Mu dalam ketaatan, dan hanya kepada-Mu kami memohon pertolongan dalam seluruh urusan kami.</p>',
            ],
            [
                'surah_id' => 1,
                'ayah_number' => 6,
                'tafsir_key' => 'muyassar',
                'language' => 'id',
                'author_name' => 'Tafsir Muyassar',
                'text' => '<p class="font-arabic text-xl text-right text-tazkia-navy dark:text-blue-300 font-bold mb-3 leading-loose" dir="rtl">ٱهْدِنَا ٱلصِّرَٰطَ ٱلْمُسْتَقِيمَ</p>
<p>Bimbinglah kami, teguhkanlah kami, dan tunjukilah kami jalan lurus yang tidak ada kebingungan di dalamnya, yaitu agama Islam yang dibawa oleh Nabi Muhammad SAW.</p>',
            ],
            [
                'surah_id' => 1,
                'ayah_number' => 7,
                'tafsir_key' => 'muyassar',
                'language' => 'id',
                'author_name' => 'Tafsir Muyassar',
                'text' => '<p class="font-arabic text-xl text-right text-tazkia-navy dark:text-blue-300 font-bold mb-3 leading-loose" dir="rtl">صِرَٰطَ ٱلَّذِينَ أَنْعَمْتَ عَلَيْهِمْ غَيْرِ ٱلْمَغْضُوبِ عَلَيْهِمْ وَلَا ٱلضَّآلِّينَ</p>
<p>Yaitu jalan orang-orang yang telah Engkau beri nikmat petunjuk dari para Nabi, Shiddiqin, Syuhada, dan orang-orang Shalih; bukan jalan orang-orang yang dimurkai (seperti Yahudi) dan bukan jalan orang-orang yang sesat (seperti Nasrani).</p>',
            ],

            // ==========================================
            // 3. TAFSIR JALALAIN (jalalain)
            // ==========================================
            [
                'surah_id' => 1,
                'ayah_number' => 1,
                'tafsir_key' => 'jalalain',
                'language' => 'id',
                'author_name' => 'Tafsir Jalalain',
                'text' => '<p class="font-arabic text-xl text-right text-tazkia-navy dark:text-blue-300 font-bold mb-3 leading-loose" dir="rtl">بِسْمِ ٱللَّهِ ٱلرَّحْمَـٰنِ ٱلرَّحِيمِ</p>
<p><b>Tafsir Jalalain (Karya Imam Jalaluddin Al-Mahalli & Imam Jalaluddin As-Suyuthi):</b> (<i>Bismillahirrahmanirrahim</i>) Aku memulai dengan menyebut nama Allah. Kata <b>Allah</b> adalah nama bagi Dzat yang berhak disembah. (<b>Ar-Rahman</b>) artinya Yang memiliki rahmat yang luas, yaitu memberikan kenikmatan-kenikmatan besar di dunia dan akhirat. (<b>Ar-Rahim</b>) artinya Yang memberikan kenikmatan-kenikmatan halus/khusus bagi hamba-Nya yang beriman di akhirat.</p>
<p class="font-bold mt-3 mb-1 text-tazkia-navy dark:text-blue-300">Keterangan Hukum Basmalah:</p>
<p>Basmalah menurut Imam Asy-Syafi\'i adalah salah satu ayat dari Al-Fatihah yang dibaca keras (jahar) dalam shalat. Rasulullah SAW bersabda:</p>
<p class="font-arabic text-lg text-right text-tazkia-navy dark:text-blue-300 my-2 leading-loose bg-blue-50/50 dark:bg-gray-800 p-3 rounded-xl border-r-4 border-tazkia-navy dark:border-blue-400" dir="rtl">إِذَا قَرَأْتُمُ { الْحَمْدُ لِلَّهِ } فَاقْرَءُوا { بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ } إِنَّهَا أُمُّ الْقُرْآنِ وَالسَّبْعُ الْمَثَانِي وَ { بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ } إِحْدَى آيَاتِهَا</p>
<p><i>"Apabila kalian membaca \'Al-Hamdulillah\' (Al-Fatihah), maka bacalah \'Bismillahirrahmanirrahim\'. Karena sesungguhnya Al-Fatihah adalah Ummul Qur\'an dan As-Sab\'ul Mathani, dan \'Bismillahirrahmanirrahim\' adalah salah satu dari ayat-ayatnya."</i> (HR. Ad-Daruqutni & Al-Baihaqi, Shahih).</p>',
            ],
            [
                'surah_id' => 1,
                'ayah_number' => 2,
                'tafsir_key' => 'jalalain',
                'language' => 'id',
                'author_name' => 'Tafsir Jalalain',
                'text' => '<p class="font-arabic text-xl text-right text-tazkia-navy dark:text-blue-300 font-bold mb-3 leading-loose" dir="rtl">ٱلْحَمْدُ لِلَّهِ رَبِّ ٱلْعَـٰلَمِينَ</p>
<p>(<b>Al-Hamdulillah</b>) Segala puji bagi Allah, merupakan kalimat berita yang dimaksudkan untuk mengagungkan Allah SWT. (<b>Rabbil \'Alamin</b>) Yang Memiliki dan Mengatur seluruh alam semesta, yaitu segala yang ada selain Allah.</p>',
            ],
            [
                'surah_id' => 1,
                'ayah_number' => 3,
                'tafsir_key' => 'jalalain',
                'language' => 'id',
                'author_name' => 'Tafsir Jalalain',
                'text' => '<p class="font-arabic text-xl text-right text-tazkia-navy dark:text-blue-300 font-bold mb-3 leading-loose" dir="rtl">ٱلرَّحْمَـٰنِ ٱلرَّحِيمِ</p>
<p>(<b>Ar-Rahman Ar-Rahim</b>) Yang Maha Pengasih lagi Maha Penyayang, yaitu Dzat yang memiliki Rahmat (kasih sayang).</p>',
            ],
            [
                'surah_id' => 1,
                'ayah_number' => 4,
                'tafsir_key' => 'jalalain',
                'language' => 'id',
                'author_name' => 'Tafsir Jalalain',
                'text' => '<p class="font-arabic text-xl text-right text-tazkia-navy dark:text-blue-300 font-bold mb-3 leading-loose" dir="rtl">مَـٰلِكِ يَوْمِ ٱلدِّينِ</p>
<p>(<b>Maliki Yaumid-Din</b>) Yang menguasai Hari Pembalasan, yaitu hari kiamat. Diikhtisarkan penyebutannya pada hari kiamat karena pada hari itu tidak ada pembalasan dan kekuasaan bagi selain-Nya.</p>',
            ],
            [
                'surah_id' => 1,
                'ayah_number' => 5,
                'tafsir_key' => 'jalalain',
                'language' => 'id',
                'author_name' => 'Tafsir Jalalain',
                'text' => '<p class="font-arabic text-xl text-right text-tazkia-navy dark:text-blue-300 font-bold mb-3 leading-loose" dir="rtl">إِيَّاكَ نَعْبُدُ وَإِيَّاكَ نَسْتَعِينُ</p>
<p>(<b>Iyyaka Na\'budu</b>) Hanya kepada-Engkau kami menyembah dan mengesakan. (<b>Wa Iyyaka Nasta\'in</b>) Dan hanya kepada-Engkau kami memohon pertolongan dalam beribadah dan urusan lainnya.</p>',
            ],
            [
                'surah_id' => 1,
                'ayah_number' => 6,
                'tafsir_key' => 'jalalain',
                'language' => 'id',
                'author_name' => 'Tafsir Jalalain',
                'text' => '<p class="font-arabic text-xl text-right text-tazkia-navy dark:text-blue-300 font-bold mb-3 leading-loose" dir="rtl">ٱهْدِنَا ٱلصِّرَٰطَ ٱلْمُسْتَقِيمَ</p>
<p>(<b>Ihdinas-Siratal-Mustaqim</b>) Tunjukilah kami jalan yang lurus, artinya bimbinglah kami ke jalan agama Islam yang lurus.</p>',
            ],
            [
                'surah_id' => 1,
                'ayah_number' => 7,
                'tafsir_key' => 'jalalain',
                'language' => 'id',
                'author_name' => 'Tafsir Jalalain',
                'text' => '<p class="font-arabic text-xl text-right text-tazkia-navy dark:text-blue-300 font-bold mb-3 leading-loose" dir="rtl">صِرَٰطَ ٱلَّذِينَ أَنْعَمْتَ عَلَيْهِمْ غَيْرِ ٱلْمَغْضُوبِ عَلَيْهِمْ وَلَا ٱلضَّآلِّينَ</p>
<p>(<b>Siratal-Ladzina An\'amta \'Alaihim</b>) Yaitu jalan orang-orang yang telah Engkau beri nikmat berupa petunjuk. (<b>Ghairil Maghdhubi \'Alaihim</b>) Bukan jalan orang-orang yang dimurkai, yaitu kaum Yahudi. (<b>Wa Lad-Dhallin</b>) Dan bukan pula jalan orang-orang yang sesat, yaitu kaum Nasrani. Amin.</p>',
            ],
        ];

        foreach ($tafsirs as $data) {
            Tafsir::updateOrCreate(
                [
                    'surah_id' => $data['surah_id'],
                    'ayah_number' => $data['ayah_number'],
                    'tafsir_key' => $data['tafsir_key'],
                ],
                $data
            );
        }
    }
}
