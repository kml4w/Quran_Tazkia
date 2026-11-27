<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        Quiz::truncate();
        Question::truncate();
        $this->seedTajwid();
        $this->seedMufradat();
        $this->seedTebakAyat();
    }

    private function seedTajwid(): void
    {
        $topics = $this->tajwidTopics();
        $globalLevel = 1;
        foreach ($topics as $topicName => $levels) {
            foreach ($levels as $levelIdx => $questions) {
                $levelNum = $levelIdx + 1;
                $quiz = Quiz::create([
                    'title' => "{$topicName} - Level {$levelNum}",
                    'category' => 'Hukum Tajwid',
                    'description' => "Latihan soal {$topicName} level {$levelNum} dengan contoh dari ayat Al-Quran.",
                    'points' => 20 + ($globalLevel * 5),
                    'duration_minutes' => 7,
                    'level_required' => $globalLevel,
                    'type' => 'tajwid',
                    'icon' => 'fa-graduation-cap',
                    'game_type' => 'tajwid',
                    'tajwid_topic' => $topicName,
                    'surah_id' => null,
                    'surah_name' => null,
                ]);
                foreach ($questions as $q) {
                    Question::create([
                        'quiz_id' => $quiz->id,
                        'question_text' => $q['q'],
                        'options' => $q['o'],
                        'correct_answer' => $q['a'],
                    ]);
                }
                $globalLevel++;
            }
        }
    }

    private function tajwidTopics(): array
    {
        return [
            'Nun Mati & Tanwin: Izhar Halqi' => [[
                ['q' => 'Izhar Halqi terjadi ketika Nun Mati/Tanwin bertemu dengan...', 'o' => ['6 huruf halqi (ا ح خ ع غ ه)', 'Huruf Ba', 'Huruf Mim', 'Huruf Ya'], 'a' => '6 huruf halqi (ا ح خ ع غ ه)'],
                ['q' => 'Cara membaca Izhar Halqi adalah...', 'o' => ['Jelas tanpa dengung', 'Samar-samar', 'Dengung sempurna', 'Memasukkan huruf berikutnya'], 'a' => 'Jelas tanpa dengung'],
                ['q' => 'Kata "مِنْ أَهْلٍ" dibaca dengan hukum...', 'o' => ['Izhar Halqi', 'Iqlab', 'Ikhfa Haqiqi', 'Idgham Bighunnah'], 'a' => 'Izhar Halqi'],
                ['q' => 'Mengapa disebut Izhar HALQI? Karena huruf-hurufnya keluar dari...', 'o' => ['Tenggorokan (Halq)', 'Bibir', 'Ujung lidah', 'Pangkal lidah'], 'a' => 'Tenggorokan (Halq)'],
                ['q' => 'Jumlah huruf Izhar Halqi ada...', 'o' => ['6 huruf', '15 huruf', '4 huruf', '2 huruf'], 'a' => '6 huruf'],
                ['q' => 'Huruf Ha (ه) termasuk huruf Izhar Halqi karena makhrajnya di...', 'o' => ['Akhir tenggorokan', 'Ujung lidah', 'Bibir atas', 'Pangkal lidah'], 'a' => 'Akhir tenggorokan'],
                ['q' => 'Tanwin Dhommah yang bertemu huruf Ghain dibaca...', 'o' => ['Izhar Halqi', 'Iqlab', 'Ikhfa', 'Idgham Bilaghunnah'], 'a' => 'Izhar Halqi'],
                ['q' => 'سَمِيعٌ عَلِيمٌ — hukum Nun Sukun/Tanwin sebelum Ain adalah...', 'o' => ['Izhar Halqi', 'Ikhfa', 'Idgham', 'Iqlab'], 'a' => 'Izhar Halqi'],
                ['q' => 'Huruf Kha (خ) dalam hukum Nun Mati termasuk kelompok...', 'o' => ['Izhar Halqi', 'Ikhfa Haqiqi', 'Idgham', 'Iqlab'], 'a' => 'Izhar Halqi'],
                ['q' => 'Tanwin sebelum huruf Ha (ح) dibaca dengan cara...', 'o' => ['Jelas tanpa dengung (Izhar Halqi)', 'Samar (Ikhfa)', 'Masuk (Idgham)', 'Ganti Mim (Iqlab)'], 'a' => 'Jelas tanpa dengung (Izhar Halqi)'],
            ]],
            'Nun Mati & Tanwin: Idgham' => [[
                ['q' => 'Huruf Idgham Bighunnah ada 4, yaitu...', 'o' => ['Ya Nun Mim Waw', 'Lam Ra', 'Ba Mim Waw Nun', 'Alif Ha Kha Ain Ghain Ha'], 'a' => 'Ya Nun Mim Waw'],
                ['q' => 'Cara membaca Idgham Bighunnah adalah...', 'o' => ['Memasukkan dengan dengung', 'Jelas tanpa dengung', 'Mengganti dengan Mim', 'Samar-samar'], 'a' => 'Memasukkan dengan dengung'],
                ['q' => '"مِنْ وَلِيٍّ" dibaca dengan hukum...', 'o' => ['Idgham Bighunnah', 'Izhar Halqi', 'Iqlab', 'Ikhfa Haqiqi'], 'a' => 'Idgham Bighunnah'],
                ['q' => 'Idgham Bilaghunnah hurufnya adalah...', 'o' => ['Lam dan Ra', 'Waw dan Ya', 'Mim dan Nun', 'Ba saja'], 'a' => 'Lam dan Ra'],
                ['q' => '"مِنْ رَبِّكَ" dibaca dengan hukum...', 'o' => ['Idgham Bilaghunnah', 'Idgham Bighunnah', 'Izhar Halqi', 'Ikhfa'], 'a' => 'Idgham Bilaghunnah'],
                ['q' => 'Perbedaan Idgham Bighunnah dan Bilaghunnah terletak pada...', 'o' => ['Ada tidaknya dengung', 'Jumlah hurufnya', 'Panjang bacaannya', 'Cara keluarnya nafas'], 'a' => 'Ada tidaknya dengung'],
                ['q' => 'Tanwin sebelum huruf Lam dibaca...', 'o' => ['Idgham Bilaghunnah (masuk tanpa dengung)', 'Idgham Bighunnah', 'Izhar', 'Ikhfa'], 'a' => 'Idgham Bilaghunnah (masuk tanpa dengung)'],
                ['q' => '"مِنْ نَاعِمَةٍ" — Tanwin sebelum Nun bertasydid dibaca...', 'o' => ['Idgham Bighunnah', 'Izhar', 'Ikhfa', 'Iqlab'], 'a' => 'Idgham Bighunnah'],
                ['q' => 'Mengapa Idgham Bighunnah menggunakan dengung?', 'o' => ['Huruf-hurufnya termasuk huruf ghunnah asli', 'Huruf halqi', 'Huruf shafawi', 'Huruf lisan'], 'a' => 'Huruf-hurufnya termasuk huruf ghunnah asli'],
                ['q' => '"مَنْ يَعْمَلْ" — Nun Mati sebelum Ya dibaca...', 'o' => ['Idgham Bighunnah', 'Izhar Halqi', 'Ikhfa', 'Iqlab'], 'a' => 'Idgham Bighunnah'],
            ]],
            'Nun Mati & Tanwin: Iqlab' => [[
                ['q' => 'Iqlab terjadi ketika Nun Mati/Tanwin bertemu huruf...', 'o' => ['Ba (ب)', 'Mim (م)', 'Waw (و)', 'Ya (ي)'], 'a' => 'Ba (ب)'],
                ['q' => 'Cara membaca Iqlab adalah...', 'o' => ['Mengganti Nun menjadi Mim dengan dengung', 'Membaca jelas', 'Memasukkan tanpa dengung', 'Membaca samar'], 'a' => 'Mengganti Nun menjadi Mim dengan dengung'],
                ['q' => '"مِنْ بَعْدِ" dibaca dengan hukum...', 'o' => ['Iqlab', 'Ikhfa', 'Izhar', 'Idgham'], 'a' => 'Iqlab'],
                ['q' => 'Iqlab artinya secara bahasa adalah...', 'o' => ['Mengganti / Membalik', 'Memasukkan', 'Menyembunyikan', 'Menjelaskan'], 'a' => 'Mengganti / Membalik'],
                ['q' => 'سَمِيعٌ بَصِيرٌ — hukum Tanwin sebelum Ba adalah...', 'o' => ['Iqlab', 'Izhar Halqi', 'Ikhfa', 'Idgham'], 'a' => 'Iqlab'],
                ['q' => 'Huruf Iqlab hanya ada...', 'o' => ['1 huruf (Ba)', '2 huruf', '4 huruf', '6 huruf'], 'a' => '1 huruf (Ba)'],
                ['q' => 'Dengung pada Iqlab panjangnya...', 'o' => ['2 harakat (1 alif)', '4 harakat', '6 harakat', '1 harakat'], 'a' => '2 harakat (1 alif)'],
                ['q' => 'Tanda Iqlab dalam mushaf biasanya ditulis dengan huruf kecil...', 'o' => ['Mim kecil (م)', 'Nun kecil (ن)', 'Ba kecil (ب)', 'Qaf kecil (ق)'], 'a' => 'Mim kecil (م)'],
                ['q' => 'Saat membaca Iqlab, bibir dalam posisi...', 'o' => ['Menutup rapat seperti membaca Mim', 'Terbuka lebar', 'Setengah terbuka', 'Tidak bergerak'], 'a' => 'Menutup rapat seperti membaca Mim'],
                ['q' => 'Iqlab terjadi pada berapa huruf pemicu?', 'o' => ['1 huruf saja yaitu Ba', '2 huruf', '4 huruf', '15 huruf'], 'a' => '1 huruf saja yaitu Ba'],
            ]],
            'Nun Mati & Tanwin: Ikhfa Haqiqi' => [[
                ['q' => 'Ikhfa Haqiqi terjadi apabila Nun Mati/Tanwin bertemu dengan...', 'o' => ['15 huruf selain huruf Izhar, Idgham, Iqlab', 'Huruf Ba', 'Huruf Lam dan Ra', '6 huruf halqi'], 'a' => '15 huruf selain huruf Izhar, Idgham, Iqlab'],
                ['q' => 'Cara membaca Ikhfa adalah...', 'o' => ['Samar-samar dengan dengung', 'Jelas tanpa dengung', 'Masuk sempurna', 'Ganti dengan Mim'], 'a' => 'Samar-samar dengan dengung'],
                ['q' => '"مِنْ قَبْلُ" dibaca dengan hukum...', 'o' => ['Ikhfa Haqiqi', 'Izhar', 'Idgham', 'Iqlab'], 'a' => 'Ikhfa Haqiqi'],
                ['q' => 'Ikhfa Haqiqi artinya secara bahasa adalah...', 'o' => ['Menyamarkan yang sesungguhnya', 'Menjelaskan', 'Memasukkan', 'Membalikkan'], 'a' => 'Menyamarkan yang sesungguhnya'],
                ['q' => '"إِنْ كُنْتُمْ" dibaca dengan hukum...', 'o' => ['Ikhfa Haqiqi', 'Izhar Halqi', 'Iqlab', 'Idgham Bighunnah'], 'a' => 'Ikhfa Haqiqi'],
                ['q' => 'Jumlah huruf Ikhfa Haqiqi ada...', 'o' => ['15 huruf', '6 huruf', '4 huruf', '1 huruf'], 'a' => '15 huruf'],
                ['q' => 'أَنْتُمْ — Nun Mati sebelum Ta dibaca...', 'o' => ['Ikhfa Haqiqi', 'Izhar', 'Idgham', 'Iqlab'], 'a' => 'Ikhfa Haqiqi'],
                ['q' => 'Pada Ikhfa, posisi lidah dalam keadaan...', 'o' => ['Siap mengucapkan huruf berikutnya', 'Tertutup rapat', 'Terbuka lebar', 'Tidak bergerak'], 'a' => 'Siap mengucapkan huruf berikutnya'],
                ['q' => '"خَيْرٌ فَأُولَٰئِكَ" — Tanwin sebelum Fa dibaca...', 'o' => ['Ikhfa Haqiqi', 'Izhar', 'Idgham Bighunnah', 'Iqlab'], 'a' => 'Ikhfa Haqiqi'],
                ['q' => '"مَنْ ذَا الَّذِي" — Nun Mati sebelum Dzal dibaca...', 'o' => ['Ikhfa Haqiqi', 'Izhar Halqi', 'Iqlab', 'Idgham'], 'a' => 'Ikhfa Haqiqi'],
            ]],
            'Hukum Mim Mati' => [[
                ['q' => 'Ikhfa Syafawi terjadi ketika Mim Mati bertemu huruf...', 'o' => ['Ba (ب)', 'Mim (م)', 'Waw (و)', 'Fa (ف)'], 'a' => 'Ba (ب)'],
                ['q' => 'Idgham Mimi terjadi ketika Mim Mati bertemu huruf...', 'o' => ['Mim (م)', 'Ba (ب)', 'Fa (ف)', 'Waw (و)'], 'a' => 'Mim (م)'],
                ['q' => 'Izhar Syafawi terjadi ketika Mim Mati bertemu...', 'o' => ['Semua huruf selain Ba dan Mim', 'Ba (ب)', 'Mim (م)', '6 huruf halqi'], 'a' => 'Semua huruf selain Ba dan Mim'],
                ['q' => '"وَهُمْ بِالْآخِرَةِ" dibaca dengan hukum...', 'o' => ['Ikhfa Syafawi', 'Izhar Syafawi', 'Idgham Mimi', 'Izhar Halqi'], 'a' => 'Ikhfa Syafawi'],
                ['q' => '"عَلَيْهِمْ وَلَا" — Mim Mati sebelum Waw dibaca...', 'o' => ['Izhar Syafawi', 'Ikhfa Syafawi', 'Idgham Mimi', 'Idgham Bighunnah'], 'a' => 'Izhar Syafawi'],
                ['q' => 'Cara membaca Ikhfa Syafawi adalah...', 'o' => ['Samar dengan dengung', 'Jelas tanpa dengung', 'Masuk sempurna', 'Ganti huruf'], 'a' => 'Samar dengan dengung'],
                ['q' => 'Cara membaca Izhar Syafawi adalah...', 'o' => ['Jelas tanpa dengung', 'Samar dengan dengung', 'Masuk sempurna', 'Ganti huruf'], 'a' => 'Jelas tanpa dengung'],
                ['q' => 'Disebut Syafawi karena makhraj Ba dan Mim sama-sama di...', 'o' => ['Kedua bibir (Syafah)', 'Tenggorokan', 'Ujung lidah', 'Pangkal hidung'], 'a' => 'Kedua bibir (Syafah)'],
                ['q' => 'Idgham Mimi disebut juga...', 'o' => ['Idgham Mutamatsilain Shaghir', 'Idgham Bighunnah', 'Ikhfa Haqiqi', 'Iqlab'], 'a' => 'Idgham Mutamatsilain Shaghir'],
                ['q' => '"لَهُمْ فِيهَا" — Mim Mati sebelum Fa dibaca...', 'o' => ['Izhar Syafawi', 'Ikhfa Syafawi', 'Idgham Mimi', 'Iqlab'], 'a' => 'Izhar Syafawi'],
            ]],
            'Ghunnah: Nun & Mim Bertasydid' => [[
                ['q' => 'Ghunnah wajib dibaca ketika ada...', 'o' => ['Nun atau Mim bertasydid', 'Alif Maddah', 'Waw sukun', 'Ya sukun'], 'a' => 'Nun atau Mim bertasydid'],
                ['q' => 'Ghunnah artinya secara bahasa adalah...', 'o' => ['Dengung dari pangkal hidung', 'Jelas', 'Samar', 'Panjang'], 'a' => 'Dengung dari pangkal hidung'],
                ['q' => '"إِنَّ" dibaca dengan...', 'o' => ['Ghunnah karena Nun bertasydid', 'Izhar', 'Ikhfa', 'Iqlab'], 'a' => 'Ghunnah karena Nun bertasydid'],
                ['q' => 'Panjang dengung Ghunnah adalah...', 'o' => ['2 harakat', '4 harakat', '6 harakat', '1 harakat'], 'a' => '2 harakat'],
                ['q' => '"عَمَّ" dibaca dengan...', 'o' => ['Ghunnah karena Mim bertasydid', 'Izhar', 'Ikhfa', 'Mad'], 'a' => 'Ghunnah karena Mim bertasydid'],
                ['q' => 'Tempat keluarnya suara Ghunnah adalah...', 'o' => ['Rongga hidung (Al-Khaishum)', 'Bibir', 'Tenggorokan', 'Ujung lidah'], 'a' => 'Rongga hidung (Al-Khaishum)'],
                ['q' => '"ثُمَّ" (kemudian) dibaca dengan...', 'o' => ['Ghunnah karena Mim bertasydid', 'Izhar Syafawi', 'Ikhfa', 'Idgham'], 'a' => 'Ghunnah karena Mim bertasydid'],
                ['q' => '"لَٰكِنَّ" dibaca ghunnah karena...', 'o' => ['Ada Nun bertasydid', 'Ada Mad', 'Ada Qalqalah', 'Ada Waqaf'], 'a' => 'Ada Nun bertasydid'],
                ['q' => 'Ghunnah termasuk sifat huruf yang...', 'o' => ['Lazimah (tetap tidak hilang)', 'Aridah (sementara)', 'Boleh dihilangkan', 'Tidak berlaku'], 'a' => 'Lazimah (tetap tidak hilang)'],
                ['q' => '"مِمَّا" dibaca dengan Ghunnah karena...', 'o' => ['Mim bertasydid', 'Alif Maddah', 'Nun sukun', 'Qalqalah'], 'a' => 'Mim bertasydid'],
            ]],
            'Hukum Mad Thabii' => [[
                ['q' => 'Mad Thabii terjadi ketika ada...', 'o' => ['Alif setelah fathah / Waw setelah dhommah / Ya setelah kasrah', 'Nun sukun bertemu huruf idgham', 'Dua hamzah berurutan', 'Tasydid dan mad'], 'a' => 'Alif setelah fathah / Waw setelah dhommah / Ya setelah kasrah'],
                ['q' => 'Panjang Mad Thabii adalah...', 'o' => ['2 harakat (1 alif)', '4 harakat', '6 harakat', '1 harakat'], 'a' => '2 harakat (1 alif)'],
                ['q' => 'Mad Thabii disebut juga...', 'o' => ['Mad Asli', 'Mad Fari', 'Mad Lazim', 'Mad Wajib'], 'a' => 'Mad Asli'],
                ['q' => 'Kata "قَالَ" — mad pada Alif setelah Qaf panjangnya...', 'o' => ['2 harakat', '4-6 harakat', '6 harakat', '1 harakat'], 'a' => '2 harakat'],
                ['q' => 'Kata "يَقُولُ" — Waw setelah dhommah adalah...', 'o' => ['Mad Thabii 2 harakat', 'Mad Jaiz 2-6 harakat', 'Mad Wajib 4-5 harakat', 'Tidak ada mad'], 'a' => 'Mad Thabii 2 harakat'],
                ['q' => 'الرَّحِيمِ — Ya setelah kasrah adalah...', 'o' => ['Mad Thabii 2 harakat', 'Mad Wajib 4-5 harakat', 'Mad Lazim 6 harakat', 'Tidak ada mad'], 'a' => 'Mad Thabii 2 harakat'],
                ['q' => 'Kenapa Mad Thabii disebut asli?', 'o' => ['Mad ini tidak berubah, selalu 2 harakat', 'Hanya ada di surah tertentu', 'Memerlukan waqaf', 'Hanya di akhir ayat'], 'a' => 'Mad ini tidak berubah, selalu 2 harakat'],
                ['q' => 'Harakat yang mendahului huruf mad harus...', 'o' => ['Sesuai: fathah-alif, dhommah-waw, kasrah-ya', 'Boleh semua harakat', 'Hanya fathah', 'Hanya kasrah'], 'a' => 'Sesuai: fathah-alif, dhommah-waw, kasrah-ya'],
                ['q' => 'Kata "آدَمَ" — Alif setelah huruf pada kata ini adalah contoh...', 'o' => ['Mad Thabii', 'Mad Lazim', 'Mad Wajib', 'Mad Aridh'], 'a' => 'Mad Thabii'],
                ['q' => 'Mad Fari adalah mad yang...', 'o' => ['Turunan dari Mad Thabii (lebih panjang)', 'Sama dengan Mad Thabii', 'Lebih pendek dari Mad Thabii', 'Tidak ada hubungannya'], 'a' => 'Turunan dari Mad Thabii (lebih panjang)'],
            ]],
            'Hukum Mad Fari' => [[
                ['q' => 'Mad Wajib Muttasil terjadi ketika mad bertemu Hamzah dalam...', 'o' => ['Satu kata', 'Dua kata berbeda', 'Akhir ayat', 'Awal surah'], 'a' => 'Satu kata'],
                ['q' => 'Panjang Mad Wajib Muttasil adalah...', 'o' => ['4-5 harakat', '2 harakat', '6 harakat', '1 harakat'], 'a' => '4-5 harakat'],
                ['q' => 'Mad Jaiz Munfashil terjadi ketika mad bertemu Hamzah di...', 'o' => ['Dua kata yang terpisah', 'Dalam satu kata', 'Akhir ayat', 'Sebelum tasydid'], 'a' => 'Dua kata yang terpisah'],
                ['q' => 'Kata "جَاءَ" — mad pada kata ini adalah...', 'o' => ['Mad Wajib Muttasil (alif bertemu hamzah)', 'Mad Thabii', 'Mad Jaiz', 'Mad Lazim'], 'a' => 'Mad Wajib Muttasil (alif bertemu hamzah)'],
                ['q' => 'Muttasil artinya...', 'o' => ['Bersambung/dalam satu kata', 'Terpisah/dua kata', 'Lazim/wajib panjang', 'Boleh pilih'], 'a' => 'Bersambung/dalam satu kata'],
                ['q' => 'Munfashil artinya...', 'o' => ['Terpisah/dua kata berbeda', 'Bersambung', 'Wajib', 'Sunnah'], 'a' => 'Terpisah/dua kata berbeda'],
                ['q' => 'Panjang Mad Jaiz Munfashil adalah...', 'o' => ['2-5 harakat (boleh pilih)', '6 harakat wajib', '2 harakat pasti', '4 harakat pasti'], 'a' => '2-5 harakat (boleh pilih)'],
                ['q' => '"إِنَّا أَعْطَيْنَاكَ" — mad pada "na" sebelum hamzah adalah...', 'o' => ['Mad Jaiz Munfashil', 'Mad Wajib Muttasil', 'Mad Thabii', 'Mad Lazim'], 'a' => 'Mad Jaiz Munfashil'],
                ['q' => '"السَّمَاءِ" — mad pada "maa" bertemu Hamzah di akhir kata adalah...', 'o' => ['Mad Wajib Muttasil', 'Mad Jaiz Munfashil', 'Mad Thabii', 'Mad Lazim'], 'a' => 'Mad Wajib Muttasil'],
                ['q' => '"يَشَاءُ" dibaca Mad Wajib karena...', 'o' => ['Alif mad bertemu hamzah dalam satu kata', 'Hamzah di kata berikutnya', 'Ada tasydid setelah mad', 'Waqaf di akhir ayat'], 'a' => 'Alif mad bertemu hamzah dalam satu kata'],
            ]],
            'Qalqalah' => [[
                ['q' => 'Huruf Qalqalah ada 5, yaitu...', 'o' => ['Qaf Tha Ba Jim Dal', 'Alif Ha Kha Ain Ghain Ha', 'Ya Nun Mim Waw', 'Lam Ra'], 'a' => 'Qaf Tha Ba Jim Dal'],
                ['q' => 'Cara membaca Qalqalah adalah...', 'o' => ['Memantul/bergetar', 'Panjang dengung', 'Samar', 'Jelas tanpa getar'], 'a' => 'Memantul/bergetar'],
                ['q' => 'Qalqalah Kubra terjadi apabila huruf Qalqalah ada di...', 'o' => ['Akhir kata saat waqaf', 'Tengah kata', 'Awal kata', 'Setelah huruf mad'], 'a' => 'Akhir kata saat waqaf'],
                ['q' => 'Qalqalah Sughra terjadi apabila huruf Qalqalah ada di...', 'o' => ['Tengah kata (sukun asli)', 'Akhir kata saat waqaf', 'Awal kata', 'Setelah tasydid'], 'a' => 'Tengah kata (sukun asli)'],
                ['q' => 'Pantulan Qalqalah Kubra lebih besar dari Sughra karena...', 'o' => ['Terjadi saat waqaf sehingga lebih jelas', 'Hurufnya lebih banyak', 'Ada tasydid', 'Lebih panjang'], 'a' => 'Terjadi saat waqaf sehingga lebih jelas'],
                ['q' => 'Qalqalah artinya secara bahasa adalah...', 'o' => ['Gerak/guncangan', 'Panjang', 'Dengung', 'Jelas'], 'a' => 'Gerak/guncangan'],
                ['q' => 'Kata "يَلِدْ" (QS Al-Ikhlas) — huruf Qalqalah Kubra saat waqaf adalah...', 'o' => ['Dal (د) di akhir kata', 'Qaf (ق)', 'Ba (ب)', 'Jim (ج)'], 'a' => 'Dal (د) di akhir kata'],
                ['q' => 'ق ط ب ج د — ini adalah huruf-huruf...', 'o' => ['Qalqalah', 'Izhar Halqi', 'Ikhfa Haqiqi', 'Idgham Bilaghunnah'], 'a' => 'Qalqalah'],
                ['q' => 'Dalam surah Al-Falaq, huruf Qalqalah Sughra ada pada...', 'o' => ['Ba sukun di tengah kata', 'Qaf di akhir', 'Lam di akhir', 'Tidak ada'], 'a' => 'Ba sukun di tengah kata'],
                ['q' => 'Kata "تَبَّ" — huruf Qalqalah Kubra saat waqaf adalah...', 'o' => ['Ba (ب) di akhir kata', 'Tha (ث)', 'Alif', 'Tidak ada'], 'a' => 'Ba (ب) di akhir kata'],
            ]],
            'Tafkhim & Tarqiq' => [[
                ['q' => 'Ra dibaca Tafkhim (tebal) apabila...', 'o' => ['Ra berharakat fathah/dhommah, atau sukun setelah fathah', 'Ra berharakat kasrah', 'Ra bertasydid kasrah', 'Ra setelah Ya sukun'], 'a' => 'Ra berharakat fathah/dhommah, atau sukun setelah fathah'],
                ['q' => 'Ra dibaca Tarqiq (tipis) apabila...', 'o' => ['Ra berharakat kasrah atau sukun setelah kasrah', 'Ra fathah', 'Ra dhommah', 'Ra sukun setelah fathah'], 'a' => 'Ra berharakat kasrah atau sukun setelah kasrah'],
                ['q' => 'Tafkhim artinya secara bahasa adalah...', 'o' => ['Tebal/penuh/besar', 'Tipis/kecil', 'Dengung', 'Panjang'], 'a' => 'Tebal/penuh/besar'],
                ['q' => 'Tarqiq artinya secara bahasa adalah...', 'o' => ['Tipis/ringan/kecil', 'Tebal', 'Dengung', 'Samar'], 'a' => 'Tipis/ringan/kecil'],
                ['q' => 'رَبِّ الْعَالَمِينَ — Ra pada Rabb dibaca...', 'o' => ['Tafkhim (tebal) karena fathah', 'Tarqiq (tipis)', 'Bergantian', 'Tidak berlaku'], 'a' => 'Tafkhim (tebal) karena fathah'],
                ['q' => 'كَرِيمٌ — Ra pada kata ini dibaca...', 'o' => ['Tarqiq karena kasrah', 'Tafkhim karena fathah', 'Tafkhim karena dhommah', 'Tidak berlaku'], 'a' => 'Tarqiq karena kasrah'],
                ['q' => 'فِرْعَوْنَ — Ra sukun setelah kasrah dibaca...', 'o' => ['Tarqiq (tipis)', 'Tafkhim (tebal)', 'Bergantian', 'Qalqalah'], 'a' => 'Tarqiq (tipis)'],
                ['q' => 'يُرْزَقُونَ — Ra sukun setelah dhommah dibaca...', 'o' => ['Tafkhim (tebal)', 'Tarqiq (tipis)', 'Qalqalah', 'Mad'], 'a' => 'Tafkhim (tebal)'],
                ['q' => 'Huruf yang SELALU Tafkhim (selain Ra) adalah...', 'o' => ['Huruf Istila: Shad Dhad Tha Zha Kha Ghain Qaf', 'Semua huruf Arab', 'Hanya Lam', 'Huruf Halqi'], 'a' => 'Huruf Istila: Shad Dhad Tha Zha Kha Ghain Qaf'],
                ['q' => 'Lafazh ALLAH dibaca tafkhim jika huruf sebelumnya berharakat...', 'o' => ['Fathah atau dhommah', 'Kasrah', 'Sukun', 'Tanwin'], 'a' => 'Fathah atau dhommah'],
            ]],
        ];
    }

    private function seedMufradat(): void
    {
        $surahs = $this->surahData();
        foreach ($surahs as $surah) {
            $words = $surah['words'];
            if (count($words) < 4) {
                continue;
            }
            $chunks = array_chunk($words, 10);
            foreach ($chunks as $levelIdx => $chunk) {
                if (count($chunk) < 4) {
                    continue;
                }
                $levelNum = $levelIdx + 1;
                $quiz = Quiz::create([
                    'title' => "Mufradat {$surah['name']} - Level {$levelNum}",
                    'category' => 'Kosakata Mufradat',
                    'description' => "Pelajari kosakata per kata dari QS. {$surah['name']} level {$levelNum}.",
                    'points' => 25 + ($levelIdx * 5),
                    'duration_minutes' => 5,
                    'level_required' => 1,
                    'type' => 'mufradat',
                    'icon' => 'fa-language',
                    'game_type' => 'mufradat',
                    'tajwid_topic' => null,
                    'surah_id' => $surah['id'],
                    'surah_name' => $surah['name'],
                ]);
                $allWords = $surah['words'];
                $questions = [];
                foreach ($chunk as $qi => $word) {
                    $others = array_values(array_filter($allWords, fn ($w) => $w['ar'] !== $word['ar']));
                    if (count($others) < 3) {
                        continue;
                    }
                    shuffle($others);
                    $wrongs = array_slice($others, 0, 3);
                    if ($qi % 2 === 0) {
                        $correctOpt = $word['id'];
                        $wrongOpts = array_map(fn ($w) => $w['id'], $wrongs);
                        $options = array_merge([$correctOpt], $wrongOpts);
                        shuffle($options);
                        $questions[] = ['q' => 'Apa arti kata Arab: '.$word['ar'], 'o' => $options, 'a' => $correctOpt];
                    } else {
                        $correctOpt = $word['ar'];
                        $wrongOpts = array_map(fn ($w) => $w['ar'], $wrongs);
                        $options = array_merge([$correctOpt], $wrongOpts);
                        shuffle($options);
                        $questions[] = ['q' => 'Pilih kata Arab yang berarti: "'.$word['id'].'"', 'o' => $options, 'a' => $correctOpt];
                    }
                }
                foreach ($questions as $q) {
                    Question::create([
                        'quiz_id' => $quiz->id,
                        'question_text' => $q['q'],
                        'options' => $q['o'],
                        'correct_answer' => $q['a'],
                    ]);
                }
            }
        }
    }

    private function seedTebakAyat(): void
    {
        $surahs = $this->surahData();
        foreach ($surahs as $surah) {
            $verses = $surah['verses'];
            if (count($verses) < 2) {
                continue;
            }
            $allWords = [];
            foreach ($verses as $verse) {
                foreach ($verse as $w) {
                    $allWords[] = $w['ar'];
                }
            }
            $allWords = array_unique(array_values($allWords));
            $questions = [];
            foreach ($verses as $verse) {
                if (count($verse) < 2) {
                    continue;
                }
                $hideIdx = array_rand($verse);
                $hidden = $verse[$hideIdx];
                $displayed = array_map(fn ($w) => $w['ar'] === $hidden['ar'] ? '___' : $w['ar'], $verse);
                $verseDisplay = implode(' ', $displayed);
                $wrongPool = array_values(array_filter($allWords, fn ($w) => $w !== $hidden['ar']));
                if (count($wrongPool) < 3) {
                    continue;
                }
                shuffle($wrongPool);
                $wrongs = array_slice($wrongPool, 0, 3);
                $options = array_merge([$hidden['ar']], $wrongs);
                shuffle($options);
                $questions[] = ['q' => "Lengkapi ayat QS. {$surah['name']}: \"{$verseDisplay}\"", 'o' => $options, 'a' => $hidden['ar']];
                if (count($questions) >= 20) {
                    break;
                }
            }
            if (count($questions) < 4) {
                continue;
            }
            $chunks = array_chunk($questions, 10);
            foreach ($chunks as $levelIdx => $chunk) {
                $levelNum = $levelIdx + 1;
                $quiz = Quiz::create([
                    'title' => "Tebak Ayat {$surah['name']} - Level {$levelNum}",
                    'category' => 'Tebak Ayat',
                    'description' => "Lengkapi potongan ayat dari QS. {$surah['name']} level {$levelNum}.",
                    'points' => 30 + ($levelIdx * 5),
                    'duration_minutes' => 7,
                    'level_required' => 1,
                    'type' => 'tebak_ayat',
                    'icon' => 'fa-puzzle-piece',
                    'game_type' => 'tebak_ayat',
                    'tajwid_topic' => null,
                    'surah_id' => $surah['id'],
                    'surah_name' => $surah['name'],
                ]);
                foreach ($chunk as $q) {
                    Question::create([
                        'quiz_id' => $quiz->id,
                        'question_text' => $q['q'],
                        'options' => $q['o'],
                        'correct_answer' => $q['a'],
                    ]);
                }
            }
        }
    }

    private function surahData(): array
    {
        $surahFile = base_path('quran_surah_1.json');
        $fatihahVerses = [];
        $fatihahWords = [];
        if (file_exists($surahFile)) {
            $data = json_decode(file_get_contents($surahFile), true);
            foreach ($data['verses'] ?? [] as $verse) {
                $verseWords = [];
                foreach ($verse['words'] ?? [] as $word) {
                    if ($word['char_type_name'] !== 'word') {
                        continue;
                    }
                    $ar = $word['text'] ?? '';
                    $id = $word['translation']['text'] ?? '';
                    if ($ar && $id && ! str_contains($id, '(')) {
                        $fatihahWords[] = ['ar' => $ar, 'id' => $id, 'punct' => false];
                        $verseWords[] = ['ar' => $ar, 'id' => $id, 'punct' => false];
                    }
                }
                if (! empty($verseWords)) {
                    $fatihahVerses[] = $verseWords;
                }
            }
        }
        if (empty($fatihahWords)) {
            $fatihahWords = [
                ['ar' => 'بِسۡمِ', 'id' => 'dengan nama', 'punct' => false], ['ar' => 'ٱللَّهِ', 'id' => 'Allah', 'punct' => false],
                ['ar' => 'ٱلرَّحۡمَٰنِ', 'id' => 'Maha Pengasih', 'punct' => false], ['ar' => 'ٱلرَّحِيمِ', 'id' => 'Maha Penyayang', 'punct' => false],
                ['ar' => 'ٱلۡحَمۡدُ', 'id' => 'segala puji', 'punct' => false], ['ar' => 'لِلَّهِ', 'id' => 'bagi Allah', 'punct' => false],
                ['ar' => 'رَبِّ', 'id' => 'Tuhan', 'punct' => false], ['ar' => 'ٱلۡعَٰلَمِينَ', 'id' => 'semesta alam', 'punct' => false],
                ['ar' => 'مَٰلِكِ', 'id' => 'Penguasa', 'punct' => false], ['ar' => 'يَوۡمِ', 'id' => 'hari', 'punct' => false],
                ['ar' => 'ٱلدِّينِ', 'id' => 'pembalasan', 'punct' => false], ['ar' => 'إِيَّاكَ', 'id' => 'hanya kepada-Mu', 'punct' => false],
                ['ar' => 'نَعۡبُدُ', 'id' => 'kami menyembah', 'punct' => false], ['ar' => 'نَسۡتَعِينُ', 'id' => 'kami mohon pertolongan', 'punct' => false],
                ['ar' => 'ٱهۡدِنَا', 'id' => 'tunjukkan kami', 'punct' => false], ['ar' => 'ٱلصِّرَٰطَ', 'id' => 'jalan', 'punct' => false],
                ['ar' => 'ٱلۡمُسۡتَقِيمَ', 'id' => 'lurus', 'punct' => false], ['ar' => 'أَنۡعَمۡتَ', 'id' => 'Engkau beri nikmat', 'punct' => false],
                ['ar' => 'عَلَيۡهِمۡ', 'id' => 'kepada mereka', 'punct' => false], ['ar' => 'غَيۡرِ', 'id' => 'bukan', 'punct' => false],
                ['ar' => 'ٱلۡمَغۡضُوبِ', 'id' => 'yang dimurkai', 'punct' => false], ['ar' => 'وَلَا', 'id' => 'dan tidak', 'punct' => false],
                ['ar' => 'ٱلضَّآلِّينَ', 'id' => 'yang sesat', 'punct' => false],
            ];
            $fatihahVerses = [
                [['ar' => 'بِسۡمِ', 'id' => 'dengan nama', 'punct' => false], ['ar' => 'ٱللَّهِ', 'id' => 'Allah', 'punct' => false], ['ar' => 'ٱلرَّحۡمَٰنِ', 'id' => 'Maha Pengasih', 'punct' => false], ['ar' => 'ٱلرَّحِيمِ', 'id' => 'Maha Penyayang', 'punct' => false]],
                [['ar' => 'ٱلۡحَمۡدُ', 'id' => 'segala puji', 'punct' => false], ['ar' => 'لِلَّهِ', 'id' => 'bagi Allah', 'punct' => false], ['ar' => 'رَبِّ', 'id' => 'Tuhan', 'punct' => false], ['ar' => 'ٱلۡعَٰلَمِينَ', 'id' => 'semesta alam', 'punct' => false]],
                [['ar' => 'ٱلرَّحۡمَٰنِ', 'id' => 'Maha Pengasih', 'punct' => false], ['ar' => 'ٱلرَّحِيمِ', 'id' => 'Maha Penyayang', 'punct' => false]],
                [['ar' => 'مَٰلِكِ', 'id' => 'Penguasa', 'punct' => false], ['ar' => 'يَوۡمِ', 'id' => 'hari', 'punct' => false], ['ar' => 'ٱلدِّينِ', 'id' => 'pembalasan', 'punct' => false]],
                [['ar' => 'إِيَّاكَ', 'id' => 'hanya kepada-Mu', 'punct' => false], ['ar' => 'نَعۡبُدُ', 'id' => 'kami menyembah', 'punct' => false], ['ar' => 'نَسۡتَعِينُ', 'id' => 'kami mohon pertolongan', 'punct' => false]],
                [['ar' => 'ٱهۡدِنَا', 'id' => 'tunjukkan kami', 'punct' => false], ['ar' => 'ٱلصِّرَٰطَ', 'id' => 'jalan', 'punct' => false], ['ar' => 'ٱلۡمُسۡتَقِيمَ', 'id' => 'lurus', 'punct' => false]],
                [['ar' => 'أَنۡعَمۡتَ', 'id' => 'Engkau beri nikmat', 'punct' => false], ['ar' => 'عَلَيۡهِمۡ', 'id' => 'kepada mereka', 'punct' => false], ['ar' => 'غَيۡرِ', 'id' => 'bukan', 'punct' => false], ['ar' => 'ٱلۡمَغۡضُوبِ', 'id' => 'yang dimurkai', 'punct' => false], ['ar' => 'وَلَا', 'id' => 'dan tidak', 'punct' => false], ['ar' => 'ٱلضَّآلِّينَ', 'id' => 'yang sesat', 'punct' => false]],
            ];
        }

        return array_merge(
            [['id' => 1, 'name' => 'Al-Fatihah', 'words' => $fatihahWords, 'verses' => $fatihahVerses]],
            $this->otherSurahsData()
        );
    }

    private function otherSurahsData(): array
    {
        return [
            ['id' => 108, 'name' => 'Al-Kautsar', 'words' => [['ar' => 'إِنَّآ', 'id' => 'sesungguhnya Kami', 'punct' => false], ['ar' => 'أَعۡطَيۡنَٰكَ', 'id' => 'memberimu', 'punct' => false], ['ar' => 'ٱلۡكَوۡثَرَ', 'id' => 'Al-Kautsar', 'punct' => false], ['ar' => 'فَصَلِّ', 'id' => 'maka shalatlah', 'punct' => false], ['ar' => 'لِرَبِّكَ', 'id' => 'kepada Tuhanmu', 'punct' => false], ['ar' => 'وَٱنۡحَرۡ', 'id' => 'dan berkurbanlah', 'punct' => false], ['ar' => 'إِنَّ', 'id' => 'sesungguhnya', 'punct' => false], ['ar' => 'شَانِئَكَ', 'id' => 'orang yang membencimu', 'punct' => false], ['ar' => 'هُوَ', 'id' => 'dia', 'punct' => false], ['ar' => 'ٱلۡأَبۡتَرُ', 'id' => 'yang terputus', 'punct' => false]], 'verses' => [[['ar' => 'إِنَّآ', 'id' => 'sesungguhnya Kami', 'punct' => false], ['ar' => 'أَعۡطَيۡنَٰكَ', 'id' => 'memberimu', 'punct' => false], ['ar' => 'ٱلۡكَوۡثَرَ', 'id' => 'Al-Kautsar', 'punct' => false]], [['ar' => 'فَصَلِّ', 'id' => 'maka shalatlah', 'punct' => false], ['ar' => 'لِرَبِّكَ', 'id' => 'kepada Tuhanmu', 'punct' => false], ['ar' => 'وَٱنۡحَرۡ', 'id' => 'dan berkurbanlah', 'punct' => false]], [['ar' => 'إِنَّ', 'id' => 'sesungguhnya', 'punct' => false], ['ar' => 'شَانِئَكَ', 'id' => 'orang yang membencimu', 'punct' => false], ['ar' => 'هُوَ', 'id' => 'dia', 'punct' => false], ['ar' => 'ٱلۡأَبۡتَرُ', 'id' => 'yang terputus', 'punct' => false]]]],
            ['id' => 109, 'name' => 'Al-Kafirun', 'words' => [['ar' => 'قُلۡ', 'id' => 'katakanlah', 'punct' => false], ['ar' => 'يَٰٓأَيُّهَا', 'id' => 'wahai', 'punct' => false], ['ar' => 'ٱلۡكَٰفِرُونَ', 'id' => 'orang-orang kafir', 'punct' => false], ['ar' => 'لَآ', 'id' => 'aku tidak', 'punct' => false], ['ar' => 'أَعۡبُدُ', 'id' => 'menyembah', 'punct' => false], ['ar' => 'مَا', 'id' => 'apa yang', 'punct' => false], ['ar' => 'تَعۡبُدُونَ', 'id' => 'kamu sembah', 'punct' => false], ['ar' => 'لَكُمۡ', 'id' => 'bagimu', 'punct' => false], ['ar' => 'دِينُكُمۡ', 'id' => 'agamamu', 'punct' => false], ['ar' => 'وَلِيَ', 'id' => 'dan bagiku', 'punct' => false], ['ar' => 'دِينِ', 'id' => 'agamaku', 'punct' => false]], 'verses' => [[['ar' => 'قُلۡ', 'id' => 'katakanlah', 'punct' => false], ['ar' => 'يَٰٓأَيُّهَا', 'id' => 'wahai', 'punct' => false], ['ar' => 'ٱلۡكَٰفِرُونَ', 'id' => 'orang-orang kafir', 'punct' => false]], [['ar' => 'لَآ', 'id' => 'aku tidak', 'punct' => false], ['ar' => 'أَعۡبُدُ', 'id' => 'menyembah', 'punct' => false], ['ar' => 'مَا', 'id' => 'apa yang', 'punct' => false], ['ar' => 'تَعۡبُدُونَ', 'id' => 'kamu sembah', 'punct' => false]], [['ar' => 'لَكُمۡ', 'id' => 'bagimu', 'punct' => false], ['ar' => 'دِينُكُمۡ', 'id' => 'agamamu', 'punct' => false], ['ar' => 'وَلِيَ', 'id' => 'dan bagiku', 'punct' => false], ['ar' => 'دِينِ', 'id' => 'agamaku', 'punct' => false]]]],
            ['id' => 110, 'name' => 'An-Nasr', 'words' => [['ar' => 'إِذَا', 'id' => 'apabila', 'punct' => false], ['ar' => 'جَآءَ', 'id' => 'datang', 'punct' => false], ['ar' => 'نَصۡرُ', 'id' => 'pertolongan', 'punct' => false], ['ar' => 'ٱللَّهِ', 'id' => 'Allah', 'punct' => false], ['ar' => 'وَٱلۡفَتۡحُ', 'id' => 'dan kemenangan', 'punct' => false], ['ar' => 'وَرَأَيۡتَ', 'id' => 'dan engkau melihat', 'punct' => false], ['ar' => 'ٱلنَّاسَ', 'id' => 'manusia', 'punct' => false], ['ar' => 'يَدۡخُلُونَ', 'id' => 'masuk berbondong-bondong', 'punct' => false], ['ar' => 'دِينِ', 'id' => 'agama', 'punct' => false], ['ar' => 'فَسَبِّحۡ', 'id' => 'maka bertasbihlah', 'punct' => false]], 'verses' => [[['ar' => 'إِذَا', 'id' => 'apabila', 'punct' => false], ['ar' => 'جَآءَ', 'id' => 'datang', 'punct' => false], ['ar' => 'نَصۡرُ', 'id' => 'pertolongan', 'punct' => false], ['ar' => 'ٱللَّهِ', 'id' => 'Allah', 'punct' => false], ['ar' => 'وَٱلۡفَتۡحُ', 'id' => 'dan kemenangan', 'punct' => false]], [['ar' => 'وَرَأَيۡتَ', 'id' => 'dan engkau melihat', 'punct' => false], ['ar' => 'ٱلنَّاسَ', 'id' => 'manusia', 'punct' => false], ['ar' => 'يَدۡخُلُونَ', 'id' => 'masuk berbondong-bondong', 'punct' => false], ['ar' => 'دِينِ', 'id' => 'agama', 'punct' => false], ['ar' => 'ٱللَّهِ', 'id' => 'Allah', 'punct' => false]]]],
            ['id' => 111, 'name' => 'Al-Masad', 'words' => [['ar' => 'تَبَّتۡ', 'id' => 'binasalah', 'punct' => false], ['ar' => 'يَدَآ', 'id' => 'kedua tangan', 'punct' => false], ['ar' => 'أَبِي', 'id' => 'Abu', 'punct' => false], ['ar' => 'لَهَبٖ', 'id' => 'Lahab', 'punct' => false], ['ar' => 'وَتَبَّ', 'id' => 'dan dia pun binasa', 'punct' => false], ['ar' => 'مَآ', 'id' => 'tidak', 'punct' => false], ['ar' => 'أَغۡنَىٰ', 'id' => 'berguna', 'punct' => false], ['ar' => 'مَالُهُۥ', 'id' => 'hartanya', 'punct' => false], ['ar' => 'كَسَبَ', 'id' => 'yang diusahakannya', 'punct' => false]], 'verses' => [[['ar' => 'تَبَّتۡ', 'id' => 'binasalah', 'punct' => false], ['ar' => 'يَدَآ', 'id' => 'kedua tangan', 'punct' => false], ['ar' => 'أَبِي', 'id' => 'Abu', 'punct' => false], ['ar' => 'لَهَبٖ', 'id' => 'Lahab', 'punct' => false], ['ar' => 'وَتَبَّ', 'id' => 'dan dia pun binasa', 'punct' => false]], [['ar' => 'مَآ', 'id' => 'tidak', 'punct' => false], ['ar' => 'أَغۡنَىٰ', 'id' => 'berguna', 'punct' => false], ['ar' => 'مَالُهُۥ', 'id' => 'hartanya', 'punct' => false], ['ar' => 'كَسَبَ', 'id' => 'yang diusahakannya', 'punct' => false]]]],
            ['id' => 112, 'name' => 'Al-Ikhlas', 'words' => [['ar' => 'قُلۡ', 'id' => 'katakanlah', 'punct' => false], ['ar' => 'هُوَ', 'id' => 'Dia', 'punct' => false], ['ar' => 'ٱللَّهُ', 'id' => 'Allah', 'punct' => false], ['ar' => 'أَحَدٌ', 'id' => 'Maha Esa', 'punct' => false], ['ar' => 'ٱلصَّمَدُ', 'id' => 'tempat bergantung', 'punct' => false], ['ar' => 'لَمۡ', 'id' => 'tidak', 'punct' => false], ['ar' => 'يَلِدۡ', 'id' => 'beranak', 'punct' => false], ['ar' => 'يُولَدۡ', 'id' => 'diperanakkan', 'punct' => false], ['ar' => 'يَكُن', 'id' => 'ada', 'punct' => false], ['ar' => 'كُفُوًا', 'id' => 'setara', 'punct' => false], ['ar' => 'أَحَدٌۢ', 'id' => 'seseorangpun', 'punct' => false]], 'verses' => [[['ar' => 'قُلۡ', 'id' => 'katakanlah', 'punct' => false], ['ar' => 'هُوَ', 'id' => 'Dia', 'punct' => false], ['ar' => 'ٱللَّهُ', 'id' => 'Allah', 'punct' => false], ['ar' => 'أَحَدٌ', 'id' => 'Maha Esa', 'punct' => false]], [['ar' => 'ٱللَّهُ', 'id' => 'Allah', 'punct' => false], ['ar' => 'ٱلصَّمَدُ', 'id' => 'tempat bergantung', 'punct' => false]], [['ar' => 'لَمۡ', 'id' => 'tidak', 'punct' => false], ['ar' => 'يَلِدۡ', 'id' => 'beranak', 'punct' => false], ['ar' => 'يُولَدۡ', 'id' => 'diperanakkan', 'punct' => false]], [['ar' => 'يَكُن', 'id' => 'ada', 'punct' => false], ['ar' => 'كُفُوًا', 'id' => 'setara', 'punct' => false], ['ar' => 'أَحَدٌۢ', 'id' => 'seseorangpun', 'punct' => false]]]],
            ['id' => 113, 'name' => 'Al-Falaq', 'words' => [['ar' => 'قُلۡ', 'id' => 'katakanlah', 'punct' => false], ['ar' => 'أَعُوذُ', 'id' => 'aku berlindung', 'punct' => false], ['ar' => 'بِرَبِّ', 'id' => 'dengan Tuhan', 'punct' => false], ['ar' => 'ٱلۡفَلَقِ', 'id' => 'waktu subuh', 'punct' => false], ['ar' => 'مِن', 'id' => 'dari', 'punct' => false], ['ar' => 'شَرِّ', 'id' => 'kejahatan', 'punct' => false], ['ar' => 'مَا', 'id' => 'apa', 'punct' => false], ['ar' => 'خَلَقَ', 'id' => 'yang diciptakan', 'punct' => false], ['ar' => 'غَاسِقٍ', 'id' => 'malam gelap', 'punct' => false], ['ar' => 'وَقَبَ', 'id' => 'tiba', 'punct' => false]], 'verses' => [[['ar' => 'قُلۡ', 'id' => 'katakanlah', 'punct' => false], ['ar' => 'أَعُوذُ', 'id' => 'aku berlindung', 'punct' => false], ['ar' => 'بِرَبِّ', 'id' => 'dengan Tuhan', 'punct' => false], ['ar' => 'ٱلۡفَلَقِ', 'id' => 'waktu subuh', 'punct' => false]], [['ar' => 'مِن', 'id' => 'dari', 'punct' => false], ['ar' => 'شَرِّ', 'id' => 'kejahatan', 'punct' => false], ['ar' => 'مَا', 'id' => 'apa', 'punct' => false], ['ar' => 'خَلَقَ', 'id' => 'yang diciptakan', 'punct' => false]]]],
            ['id' => 114, 'name' => 'An-Nas', 'words' => [['ar' => 'قُلۡ', 'id' => 'katakanlah', 'punct' => false], ['ar' => 'أَعُوذُ', 'id' => 'aku berlindung', 'punct' => false], ['ar' => 'بِرَبِّ', 'id' => 'kepada Tuhan', 'punct' => false], ['ar' => 'ٱلنَّاسِ', 'id' => 'manusia', 'punct' => false], ['ar' => 'مَلِكِ', 'id' => 'Raja', 'punct' => false], ['ar' => 'إِلَٰهِ', 'id' => 'Tuhan sembahan', 'punct' => false], ['ar' => 'مِن', 'id' => 'dari', 'punct' => false], ['ar' => 'شَرِّ', 'id' => 'kejahatan', 'punct' => false], ['ar' => 'ٱلۡوَسۡوَاسِ', 'id' => 'pembisik', 'punct' => false], ['ar' => 'ٱلۡخَنَّاسِ', 'id' => 'yang bersembunyi', 'punct' => false], ['ar' => 'يُوَسۡوِسُ', 'id' => 'membisikkan', 'punct' => false], ['ar' => 'صُدُورِ', 'id' => 'dada', 'punct' => false]], 'verses' => [[['ar' => 'قُلۡ', 'id' => 'katakanlah', 'punct' => false], ['ar' => 'أَعُوذُ', 'id' => 'aku berlindung', 'punct' => false], ['ar' => 'بِرَبِّ', 'id' => 'kepada Tuhan', 'punct' => false], ['ar' => 'ٱلنَّاسِ', 'id' => 'manusia', 'punct' => false]], [['ar' => 'مَلِكِ', 'id' => 'Raja', 'punct' => false], ['ar' => 'ٱلنَّاسِ', 'id' => 'manusia', 'punct' => false]], [['ar' => 'إِلَٰهِ', 'id' => 'Tuhan', 'punct' => false], ['ar' => 'ٱلنَّاسِ', 'id' => 'manusia', 'punct' => false]], [['ar' => 'مِن', 'id' => 'dari', 'punct' => false], ['ar' => 'شَرِّ', 'id' => 'kejahatan', 'punct' => false], ['ar' => 'ٱلۡوَسۡوَاسِ', 'id' => 'pembisik', 'punct' => false], ['ar' => 'ٱلۡخَنَّاسِ', 'id' => 'yang bersembunyi', 'punct' => false]]]],
        ];
    }
}
