<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MstCarBrand>
 */
class ApiPandawaTestimoniPenilaianSkpFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = array_merge(
            array_fill(0, 5, '1'),
            array_fill(0, 10, '2'),
            array_fill(0, 85, '3')
        );

        $puas  = [
            'Gue pikir bakal ribet, ternyata pake API Pandawa malah lebih simpel dari yang dibayangin',
            'Udah nyobain sistemnya, enak juga. Ga ribet kyk dlu mesti antri segala',
            'Awal2 sempet bingung, tp setelah coba 2-3x, malah ngerasa ini sistemnya ngebantu bgt',
            'Keren sih, lapor pajak daerah skrng udah bisa online. Hemat waktu bgt',
            'Ini bener2 solusi buat yg kerjaannya numpuk tapi tetep harus lapor pajak',
            'Cocok bgt buat UKM kyk usaha gw. Prosesnya cepet dan gampang dimengerti',
            'Mending pake Pandawa drpd ngurus manual. Udah beda banget feel-nya',
            'Baru nyoba minggu ini, dan langsung paham alurnya. Interface-nya bersahabat',
            'Tadinya males bgt urusan pajak, tp skrng malah jd semangat lapor krn gk ribet lg',
            'Harusnya sih sistem kyk gini dr dlu ada. Baru skrg ngerasa dimudahin',
            'Stlh pake Pandawa, gw jd gk pernah telat lapor lg. Dulu sering lupa krn ribet',
            'Ada fitur validasi otomatis yg bantu bgt biar data gak salah input. Suka!',
            'Lapor PDL skrng tinggal buka browser, masukin data, submit. Gampang pol',
            'Gw udah rekomendasiin ke temen2 di komunitas UMKM, pada suka juga',
            'Sistemnya ringan dan bisa diakses dr HP. Ga semua sistem kyk gitu',
            'Data kita langsung ke-record dan bisa dicek ulang',
            'Lapor pajak skrng lebih tenang, soalnya prosesnya transparan',
            'Satu hal yg gw suka, sistemnya bantu validasi dan tracking juga',
            'Gw yg biasanya males ngurus pajak, jd lebih rajin berkat sistem ini',
            'Cepet bgt prosesnya. Ga nyangka, 10 menit udah kelar semua',
            'Pandawa ini bukti klo digitalisasi pajak itu bisa bener2 jalan',
            'Sering liat sistem lain lemot, tapi Pandawa ini stabil dan jarang ngadat',
            'Gak perlu nunggu kantor buka, lapor bisa kapan aja. Nolong bgt buat kerjaan',
            'Desainnya simpel, navigasi enak, orang awam pun bisa ngerti',
            'Gw udah pake hampir 6 bulan, sejauh ini no complain',
            'Cocok buat yg ogah ribet. Tinggal isi, upload, submit. Udah gitu aja',
            'Dari semua aplikasi perpajakan yg gw coba, ini salah satu yg paling logis dan rapi',
            'Skrng bisa fokus ke usaha. Soal pajak, tinggal pake Pandawa',
        ];

        $netral = [
            'Walaupun ada typo kecil di label form, tp prosesnya lancar. Masih wajar lah',
            'Walaupun pertama agak loading lama, tp keseluruhan sistem oke kok',
            'Klo bisa sih ada panduan singkat pas pertama buka. Gw sempet bingung awalnya',
            'Baru tau soal Pandawa dr info kecamatan. Ternyata emang berguna',
            'Pernah ngalamin eror di tahap submit, tp tim supportnya cepet bantuin',
            'Fitur API-nya keren, tim IT kantor gw bilang gampang integrasinya',
            'Ada bbrp istilah yg awam blm ngerti sih, tp bisa dipelajarin pelan2',
            'Brpa kali nyobain dan hasilnya tetep konsisten. Stabil lah sistemnya',
            'Semoga sistem ini terus dikembangin. Potensinya besar bgt buat bantu warga',
            'Satu saran, tampilan mobile-nya msh bisa diperbaiki dikit biar makin enak',
            'Kadang tampilannya masih bbrp bug di browser tertentu. Tapi ga sampe ganggu',
            'Pernah input salah, tp untung bisa diedit sebelum dikunci. Aman',
            'API Pandawa emang bukan yg paling canggih, tp paling relevan buat kebutuhan lapangan',
            'Ada fitur yg bisa bantu rekap laporan lama juga. Itu kepake banget',
            'Klo disuruh nilai dari 1–10, gw kasih 9. Udah bantu bgt sejauh ini',
        ];

        $tidak_puas = [
            'Ada bagian field yg sempet ngga muncul pas klik, tp refresh udh beres',
            'Tampilan mobile-nya kadang aneh, jadi kurang nyaman kalo akses dari HP',
            'Satu saran, disediain video tutorial pendek, biar makin gampang adaptasi',
            'Pernah error sekali pas submit dan sempat panik, untung bisa fix cepat',
            'Ada typo di form, bikin salah input awalnya',
            'Gw sempet frustrasi pas awal pake, soalnya loading-nya lama banget waktu buka form pertama',
            'Beberapa istilah di sistem agak teknis. Temen gw yg gaptek sempet bingung banget',
        ];

        $nilai  = $this->faker->randomElement($status);

        switch ($nilai) {
            case '1':
                $pesan  = $this->faker->randomElement($tidak_puas);
                break;

            case '2':
                $pesan  = $this->faker->randomElement($netral);
                break;

            default:
                $pesan  = $this->faker->randomElement($puas);
                break;
        }


        $tgl_awal   = '2025-01-01';
        $tgl_akhir  = '2025-08-14';
        // $tgl_awal   = '2024-01-01';
        // $tgl_akhir  = '2024-12-31';
        $waktu      = $this->faker->dateTimeBetween($tgl_awal, $tgl_akhir . '23:59:59');

        return [
            'create_uid'    => '1',
            'write_uid'     => '1',
            'name'          => $this->faker->name(),
            'nilai'         => $nilai,
            'pesan'         => $pesan,
            'waktu'         => $waktu,
            'create_date'   => $waktu,
            'write_date'    => $waktu,
        ];
    }
}
