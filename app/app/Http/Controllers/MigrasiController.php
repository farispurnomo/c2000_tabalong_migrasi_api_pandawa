<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class MigrasiController extends Controller
{
    public function master()
    {

        $queries    = [];
        $queries[]  = 'BEGIN;';

        $gen_sql = function ($tahun, $kode = null, $tipe = null, $kelompok = null, $jenis = null, $objek = null, $rincian = null, $s1 = null, $s2 = null, $s3 = null, $uraian = null, $level = 1) use (&$queries) {
            $sql        = "INSERT INTO cdn_pajak_base_ref_rekening (tahun, kode, tipe, kelompok, jenis, objek, rincian, s1, s2, s3, uraian, level) VALUES (':tahun', ':kode', :tipe, :kelompok, :jenis, :objek, :rincian, :s1, :s2, :s3, ':uraian', :level);";
            $sql        = preg_replace('/:tahun/',    $tahun,                           $sql, 1);
            $sql        = preg_replace('/:kode/',     $kode ? "$kode" : 'NULL',         $sql, 1);
            $sql        = preg_replace('/:tipe/',     $tipe ? "$tipe" : 'NULL',         $sql, 1);
            $sql        = preg_replace('/:kelompok/', $kelompok ? "$kelompok" : 'NULL', $sql, 1);
            $sql        = preg_replace('/:jenis/',    $jenis ? "$jenis" : 'NULL',       $sql, 1);
            $sql        = preg_replace('/:objek/',    $objek ? "$objek" : 'NULL',       $sql, 1);
            $sql        = preg_replace('/:rincian/',  $rincian ? "$rincian" : 'NULL',   $sql, 1);
            $sql        = preg_replace('/:s1/',       $s1 ? "$s1" : 'NULL',             $sql, 1);
            $sql        = preg_replace('/:s2/',       $s2 ? "$s2" : 'NULL',             $sql, 1);
            $sql        = preg_replace('/:s3/',       $s3 ? "$s3" : 'NULL',             $sql, 1);
            $sql        = preg_replace('/:uraian/',   $uraian ? "$uraian" : 'NULL',     $sql, 1);
            $sql        = preg_replace('/:level/',    $level,                           $sql, 1);
            $queries[]  = $sql;

            $sql        = 'INSERT INTO cdn_simpada_ref_rekening (rekening_id, is_pendapatan, is_denda, is_bunga, is_kenaikan) VALUES (:rekening_id, :is_pendapatan, :is_denda, :is_bunga, :is_kenaikan);';
            $sql        = preg_replace('/:rekening_id/',    "(SELECT currval('cdn_pajak_base_ref_rekening_id_seq'))",    $sql, 1);
            $sql        = preg_replace('/:is_pendapatan/',  'true',    $sql, 1);
            $sql        = preg_replace('/:is_denda/',       'true',    $sql, 1);
            $sql        = preg_replace('/:is_bunga/',       'true',    $sql, 1);
            $sql        = preg_replace('/:is_kenaikan/',    'true',    $sql, 1);
            $queries[]  = $sql;
        };

        // rekening
        $lv1s       = DB::table('Ref_Rek_1')->get();
        foreach ($lv1s as $v) {
            $kode       = "$v->Kd_Rek_1";
            // $gen_sql(tahun: $v->tahun . '-01-01', kode: $kode, tipe: $v->kdrek1, uraian: $v->nmrek1, level: 1);
            $gen_sql(tahun: '2025' . '-01-01', kode: $kode, tipe: $v->Kd_Rek_1, uraian: $v->Nm_Rek_1, level: 1);
        }

        $lv2s       = DB::table('Ref_Rek_2')->get();
        foreach ($lv2s as $v) {
            $kode       = "$v->Kd_Rek_1.$v->Kd_Rek_2";
            // $gen_sql(tahun: $v->tahun . '-01-01', kode: $kode, tipe: $v->kdrek1, kelompok: $v->kdrek2, uraian: $v->nmrek2, level: 2);
            $gen_sql(tahun: '2025' . '-01-01', kode: $kode, tipe: $v->Kd_Rek_1, kelompok: $v->Kd_Rek_2, uraian: $v->Nm_Rek_2, level: 2);
        }

        $lv3s       = DB::table('Ref_Rek_3')->get();
        foreach ($lv3s as $v) {
            $kode       = "$v->Kd_Rek_1.$v->Kd_Rek_2.$v->Kd_Rek_3";
            // $gen_sql(tahun: $v->tahun . '-01-01', kode: $kode, tipe: $v->kdrek1, kelompok: $v->kdrek2, jenis: $v->kdrek3, uraian: $v->nmrek3, level: 3);
            $gen_sql(tahun: '2025' . '-01-01', kode: $kode, tipe: $v->Kd_Rek_1, kelompok: $v->Kd_Rek_2, jenis: $v->Kd_Rek_3, uraian: $v->Nm_Rek_3, level: 3);
        }

        $lv4s       = DB::table('Ref_Rek_4')->get();
        foreach ($lv4s as $v) {
            $kode       = "$v->Kd_Rek_1.$v->Kd_Rek_2.$v->Kd_Rek_3.$v->Kd_Rek_4";
            // $gen_sql(tahun: $v->tahun . '-01-01', kode: $kode, tipe: $v->kdrek1, kelompok: $v->kdrek2, jenis: $v->kdrek3, objek: $v->kdrek4, uraian: $v->nmrek4, level: 4);
            $gen_sql(tahun: '2025' . '-01-01', kode: $kode, tipe: $v->Kd_Rek_1, kelompok: $v->Kd_Rek_2, jenis: $v->Kd_Rek_3, objek: $v->Kd_Rek_4, uraian: $v->Nm_Rek_4, level: 4);
        }

        $lv5s       = DB::table('Ref_Rek_5')->get();
        foreach ($lv5s as $v) {
            $kode       = "$v->Kd_Rek_1.$v->Kd_Rek_2.$v->Kd_Rek_3.$v->Kd_Rek_4.$v->Kd_Rek_5";
            // $gen_sql(tahun: $v->tahun . '-01-01', kode: $kode, tipe: $v->kdrek1, kelompok: $v->kdrek2, jenis: $v->kdrek3, objek: $v->kdrek4, rincian: $v->kdrek5, uraian: $v->nmrek5, level: 5);
            $gen_sql(tahun: '2025' . '-01-01', kode: $kode, tipe: $v->Kd_Rek_1, kelompok: $v->Kd_Rek_2, jenis: $v->Kd_Rek_3, objek: $v->Kd_Rek_4, rincian: $v->Kd_Rek_5, uraian: $v->Nm_Rek_5, level: 5);
        }

        $lv6s       = DB::table('Ref_Rek_6')->get();
        foreach ($lv6s as $v) {
            $kode       = "$v->Kd_Rek_1.$v->Kd_Rek_2.$v->Kd_Rek_3.$v->Kd_Rek_4.$v->Kd_Rek_5.$v->Kd_Rek_6";
            // $gen_sql(tahun: $v->tahun . '-01-01', kode: $kode, tipe: $v->kdrek1, kelompok: $v->kdrek2, jenis: $v->kdrek3, objek: $v->kdrek4, rincian: $v->kdrek5, s1: $v->kdrek6, uraian: $v->nmrek6, level: 6);
            $gen_sql(tahun: '2025' . '-01-01', kode: $kode, tipe: $v->Kd_Rek_1, kelompok: $v->Kd_Rek_2, jenis: $v->Kd_Rek_3, objek: $v->Kd_Rek_4, rincian: $v->Kd_Rek_5, s1: $v->Kd_Rek_6, uraian: $v->Nm_Rek_6, level: 6);
        }

        $queries[]  = "SELECT setval('cdn_pajak_base_ref_rekening_id_seq', (SELECT MAX(id) FROM cdn_pajak_base_ref_rekening) + 1, FALSE);";
        $queries[]  = "SELECT setval('cdn_simpada_ref_rekening_id_seq', (SELECT MAX(id) FROM cdn_simpada_ref_rekening) + 1, FALSE);";

        // Wilayah
        $records    = DB::table('dbo.Ref_Provinsi')->get();
        foreach ($records as $v) {
            $sql        = "INSERT INTO ref_provinsi (kode, name) VALUES (':kode', ':name');";
            $sql        = preg_replace('/:kode/',    $v->Kd_Prov,       $sql, 1);
            $sql        = preg_replace('/:name/',    $v->Nm_Provinsi,   $sql, 1);
            $queries[]  = $sql;
        }

        $records    = DB::table('dbo.Ref_Kab_Kota')->get();
        foreach ($records as $v) {
            $provinsi_id    = "(select id from ref_provinsi WHERE kode='$v->Kd_Prov' LIMIT 1)";
            $sql            = "INSERT INTO ref_kota (kode, name, provinsi_id) VALUES (':kode', ':name', :provinsi_id);";
            $sql            = preg_replace('/:kode/',           $v->Kd_Kab_Kota,    $sql, 1);
            $sql            = preg_replace('/:name/',           $v->Nm_Kab_Kota,    $sql, 1);
            $sql            = preg_replace('/:provinsi_id/',    $provinsi_id,       $sql, 1);
            $queries[]      = $sql;
        }

        $records    = DB::table('dbo.Ref_Kecamatan')->get();
        foreach ($records as $v) {
            $nama           = str_replace("'", "''", $v->Nm_Kec);
            $provinsi       = "(select id from ref_provinsi WHERE kode='99' LIMIT 1)";
            $kabupaten      = "(select ref_kota.id from ref_kota LEFT JOIN ref_provinsi ON ref_provinsi.id=ref_kota.provinsi_id WHERE ref_provinsi.kode='99' AND ref_kota.kode='99' LIMIT 1)";
            $sql            = "INSERT INTO ref_kecamatan (kode, name, provinsi_id, kota_id) VALUES (':kode', ':name', :provinsi_id, :kota_id);";
            $sql            = preg_replace('/:kode/',           $v->Kd_Kec,    $sql, 1);
            $sql            = preg_replace('/:name/',           $nama,         $sql, 1);
            $sql            = preg_replace('/:provinsi_id/',    $provinsi,     $sql, 1);
            $sql            = preg_replace('/:kota_id/',        $kabupaten,    $sql, 1);
            $queries[]      = $sql;
        }

        $records    = DB::table('dbo.Ref_Kelurahan')->get();
        foreach ($records as $v) {
            $nama           = str_replace("'", "''", $v->Nm_Kel);
            $provinsi       = "(select id from ref_provinsi WHERE kode='99' LIMIT 1)";
            $kabupaten      = "(select ref_kota.id from ref_kota LEFT JOIN ref_provinsi ON ref_provinsi.id=ref_kota.provinsi_id WHERE ref_provinsi.kode='99' AND ref_kota.kode='99' LIMIT 1)";
            $kecamatan      = "(SELECT id from ref_kecamatan WHERE provinsi_id=$provinsi AND kota_id=$kabupaten AND kode='$v->Kd_Kec' LIMIT 1)";
            $sql            = "INSERT INTO ref_desa (kode, name, provinsi_id, kota_id, kecamatan_id) VALUES (':kode', ':name', :provinsi_id, :kota_id, :kecamatan_id);";
            $sql            = preg_replace('/:kode/',           $v->Kd_Kel,    $sql, 1);
            $sql            = preg_replace('/:name/',           $nama,         $sql, 1);
            $sql            = preg_replace('/:provinsi_id/',    $provinsi,     $sql, 1);
            $sql            = preg_replace('/:kota_id/',        $kabupaten,    $sql, 1);
            $sql            = preg_replace('/:kecamatan_id/',   $kecamatan,    $sql, 1);
            $queries[]      = $sql;
        }

        $records    = DB::table('dbo.Ref_Volt_Listrik')->get();
        foreach ($records as $v) {
            $sql            = "INSERT INTO cdn_simpada_ref_voltase (kode, name) VALUES (':kode', ':name');";
            $sql            = preg_replace('/:kode/',           $v->Kd_Volt,    $sql, 1);
            $sql            = preg_replace('/:name/',           $v->Nm_Volt,    $sql, 1);
            $queries[]      = $sql;
        }

        $records    = DB::table('dbo.Ref_Gol_Tarif_Listrik')->get();
        foreach ($records as $v) {
            $sql            = "INSERT INTO cdn_simpada_ref_gol_tarif (kode, name) VALUES (':kode', ':name');";
            $sql            = preg_replace('/:kode/',           $v->Kd_Gol_Tarif,    $sql, 1);
            $sql            = preg_replace('/:name/',           $v->Nm_Gol_Tarif,    $sql, 1);
            $queries[]      = $sql;

            $queries[]      = "INSERT INTO cdn_simpada_ref_daya_listrik (gol_tarif_id, name, batas_bawah, batas_atas, biaya) VALUES ((SELECT id FROM cdn_simpada_ref_gol_tarif WHERE kode='$v->Kd_Gol_Tarif' LIMIT 1), '1', 0, 450, 0);";
            $queries[]      = "INSERT INTO cdn_simpada_ref_daya_listrik (gol_tarif_id, name, batas_bawah, batas_atas, biaya) VALUES ((SELECT id FROM cdn_simpada_ref_gol_tarif WHERE kode='$v->Kd_Gol_Tarif' LIMIT 1), '2', 451, 900, 0);";
            $queries[]      = "INSERT INTO cdn_simpada_ref_daya_listrik (gol_tarif_id, name, batas_bawah, batas_atas, biaya) VALUES ((SELECT id FROM cdn_simpada_ref_gol_tarif WHERE kode='$v->Kd_Gol_Tarif' LIMIT 1), '3', 901, 1200, 0);";
            $queries[]      = "INSERT INTO cdn_simpada_ref_daya_listrik (gol_tarif_id, name, batas_bawah, batas_atas, biaya) VALUES ((SELECT id FROM cdn_simpada_ref_gol_tarif WHERE kode='$v->Kd_Gol_Tarif' LIMIT 1), '4', 1201, 1600, 0);";
            $queries[]      = "INSERT INTO cdn_simpada_ref_daya_listrik (gol_tarif_id, name, batas_bawah, batas_atas, biaya) VALUES ((SELECT id FROM cdn_simpada_ref_gol_tarif WHERE kode='$v->Kd_Gol_Tarif' LIMIT 1), '5', 1601, 2200, 0);";
            $queries[]      = "INSERT INTO cdn_simpada_ref_daya_listrik (gol_tarif_id, name, batas_bawah, batas_atas, biaya) VALUES ((SELECT id FROM cdn_simpada_ref_gol_tarif WHERE kode='$v->Kd_Gol_Tarif' LIMIT 1), '6', 2201, 999999, 0);";
        }

        $queries[]  = "SELECT setval('ref_provinsi_id_seq', (SELECT MAX(id) FROM ref_provinsi) + 1, FALSE);";
        $queries[]  = "SELECT setval('ref_kota_id_seq', (SELECT MAX(id) FROM ref_kota) + 1, FALSE);";
        $queries[]  = "SELECT setval('ref_kecamatan_id_seq', (SELECT MAX(id) FROM ref_kecamatan) + 1, FALSE);";
        $queries[]  = "SELECT setval('ref_desa_id_seq', (SELECT MAX(id) FROM ref_desa) + 1, FALSE);";

        $queries[]  = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku (id, name, tgl_awal_berlaku, jns_usaha_id, denda_skpdkb, denda_telat_lapor) VALUES (1, 'PDRD', '1998-01-01', '1', 2, 50000);";
        $queries[]  = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku (id, name, tgl_awal_berlaku, jns_usaha_id, denda_skpdkb, denda_telat_lapor) VALUES (2, 'PDRD', '1998-01-01', '2', 2, 50000);";
        $queries[]  = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku (id, name, tgl_awal_berlaku, jns_usaha_id, denda_skpdkb, denda_telat_lapor) VALUES (3, 'PDRD', '1998-01-01', '3', 2, 50000);";
        $queries[]  = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku (id, name, tgl_awal_berlaku, jns_usaha_id, denda_skpdkb, denda_telat_lapor) VALUES (4, 'PDRD', '1998-01-01', '4', 2, 50000);";
        $queries[]  = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku (id, name, tgl_awal_berlaku, jns_usaha_id, denda_skpdkb, denda_telat_lapor) VALUES (5, 'PDRD', '1998-01-01', '5', 2, 50000);";
        $queries[]  = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku (id, name, tgl_awal_berlaku, jns_usaha_id, denda_skpdkb, denda_telat_lapor) VALUES (6, 'PDRD', '1998-01-01', '6', 2, 50000);";
        $queries[]  = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku (id, name, tgl_awal_berlaku, jns_usaha_id, denda_skpdkb, denda_telat_lapor) VALUES (7, 'PDRD', '1998-01-01', '7', 2, 50000);";
        $queries[]  = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku (id, name, tgl_awal_berlaku, jns_usaha_id, denda_skpdkb, denda_telat_lapor) VALUES (8, 'PDRD', '1998-01-01', '8', 2, 50000);";
        $queries[]  = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku (id, name, tgl_awal_berlaku, jns_usaha_id, denda_skpdkb, denda_telat_lapor) VALUES (9, 'PDRD', '1998-01-01', '9', 2, 50000);";

        $queries[]  = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku (id, name, tgl_awal_berlaku, jns_usaha_id, denda_skpdkb, denda_telat_lapor) VALUES (10, 'HKPD', '2024-01-01', '1', 2, 50000);";
        $queries[]  = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku (id, name, tgl_awal_berlaku, jns_usaha_id, denda_skpdkb, denda_telat_lapor) VALUES (11, 'HKPD', '2024-01-01', '2', 2, 50000);";
        $queries[]  = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku (id, name, tgl_awal_berlaku, jns_usaha_id, denda_skpdkb, denda_telat_lapor) VALUES (12, 'HKPD', '2024-01-01', '3', 2, 50000);";
        $queries[]  = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku (id, name, tgl_awal_berlaku, jns_usaha_id, denda_skpdkb, denda_telat_lapor) VALUES (13, 'HKPD', '2024-01-01', '4', 2, 50000);";
        $queries[]  = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku (id, name, tgl_awal_berlaku, jns_usaha_id, denda_skpdkb, denda_telat_lapor) VALUES (14, 'HKPD', '2024-01-01', '5', 2, 50000);";
        $queries[]  = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku (id, name, tgl_awal_berlaku, jns_usaha_id, denda_skpdkb, denda_telat_lapor) VALUES (15, 'HKPD', '2024-01-01', '6', 2, 50000);";
        $queries[]  = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku (id, name, tgl_awal_berlaku, jns_usaha_id, denda_skpdkb, denda_telat_lapor) VALUES (16, 'HKPD', '2024-01-01', '7', 2, 50000);";
        $queries[]  = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku (id, name, tgl_awal_berlaku, jns_usaha_id, denda_skpdkb, denda_telat_lapor) VALUES (17, 'HKPD', '2024-01-01', '8', 2, 50000);";
        $queries[]  = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku (id, name, tgl_awal_berlaku, jns_usaha_id, denda_skpdkb, denda_telat_lapor) VALUES (18, 'HKPD', '2024-01-01', '9', 2, 50000);";

        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (56, 12, 18, 9, 2, 2, 'Sarang Burung Walet', '1', 0.00, '2025-02-15 01:50:37.90788', '2025-02-15 01:50:37.90788', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (57, 12, 17, 8, 2, 2, 'AIr Tanah', '1', 0.00, '2025-02-15 01:51:26.678139', '2025-02-15 01:51:26.678139', 20, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (58, 12, 16, 7, 2, 2, 'Parkir', '1', 0.00, '2025-02-15 01:52:00.530778', '2025-02-15 01:52:00.530778', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (63, 12, 14, 5, 2, 2, 'Pajak Penerangan Jalan Dihasilkan Sendiri', '1', 0.00, '2025-02-15 01:56:29.235886', '2025-02-15 01:56:29.235886', 1.5, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (64, 12, 14, 5, 2, 2, 'Pajak Penerangan Jalan Sumber Lain', '2', 0.00, '2025-02-15 01:56:29.235886', '2025-02-15 01:56:29.235886', 3, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (65, 12, 10, 1, 2, 2, 'Hotel', '1', 0.00, '2025-02-15 02:03:01.34083', '2025-02-15 02:03:01.34083', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (66, 12, 10, 1, 2, 2, 'Hostel', '2', 0.00, '2025-02-15 02:03:01.34083', '2025-02-15 02:03:01.34083', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (67, 12, 10, 1, 2, 2, 'Vila', '3', 0.00, '2025-02-15 02:03:01.34083', '2025-02-15 02:03:01.34083', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (68, 12, 10, 1, 2, 2, 'Pondok Wisata', '4', 0.00, '2025-02-15 02:03:01.34083', '2025-02-15 02:03:01.34083', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (69, 12, 10, 1, 2, 2, 'Motel', '5', 0.00, '2025-02-15 02:03:01.34083', '2025-02-15 02:03:01.34083', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (70, 12, 10, 1, 2, 2, 'Losmen', '6', 0.00, '2025-02-15 02:03:01.34083', '2025-02-15 02:03:01.34083', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (71, 12, 10, 1, 2, 2, 'Wisma Pariwisata', '7', 0.00, '2025-02-15 02:03:01.34083', '2025-02-15 02:03:01.34083', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (72, 12, 10, 1, 2, 2, 'Pesanggrahan', '8', 0.00, '2025-02-15 02:03:01.34083', '2025-02-15 02:03:01.34083', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (59, 12, 15, 6, 2, 2, 'Batu gunung kuari besar', '1', 0.00, '2025-02-15 01:55:25.287876', '2025-02-17 02:32:48.240842', 20, 25);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (60, 12, 15, 6, 2, 2, 'Gamping', '2', 0.00, '2025-02-15 01:55:25.287876', '2025-02-17 02:32:48.240842', 20, 25);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (61, 12, 15, 6, 2, 2, 'Pasir Kuarsa / Silika', '3', 0.00, '2025-02-15 01:55:25.287876', '2025-02-17 02:32:48.240842', 20, 25);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (62, 12, 15, 6, 2, 2, 'Batu Gamping', '4', 0.00, '2025-02-15 01:55:25.287876', '2025-02-17 02:32:48.240842', 20, 25);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (73, 12, 10, 1, 2, 2, 'rumah penginapan / guesthouse / bungalo / resort / cottage', '9', 0.00, '2025-02-15 02:03:01.34083', '2025-02-15 02:03:01.34083', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (74, 12, 10, 1, 2, 2, 'tempat tinggal pribadi yang difungsikan sebagai hotel', '10', 0.00, '2025-02-15 02:03:01.34083', '2025-02-15 02:03:01.34083', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (75, 12, 10, 1, 2, 2, 'Glamping', '11', 0.00, '2025-02-15 02:03:01.34083', '2025-02-15 02:03:01.34083', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (76, 12, 11, 2, 2, 2, 'Rumah Makan', '1', 0.00, '2025-02-15 02:11:13.006767', '2025-02-15 02:11:13.006767', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (77, 12, 11, 2, 2, 2, 'Restoran', '2', 0.00, '2025-02-15 02:11:13.006767', '2025-02-15 02:11:13.006767', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (78, 12, 11, 2, 2, 2, 'Katering', '3', 0.00, '2025-02-15 02:11:13.006767', '2025-02-15 02:11:13.006767', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (79, 12, 11, 2, 2, 2, 'Warung', '4', 0.00, '2025-02-15 02:11:13.006767', '2025-02-15 02:11:13.006767', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (80, 12, 11, 2, 2, 2, 'Bar', '5', 0.00, '2025-02-15 02:11:13.006767', '2025-02-15 02:11:13.006767', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (81, 12, 11, 2, 2, 2, 'Cafe', '6', 0.00, '2025-02-15 02:11:13.006767', '2025-02-15 02:11:13.006767', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (82, 12, 11, 2, 2, 2, 'Jasa Boga', '7', 0.00, '2025-02-15 02:11:13.006767', '2025-02-15 02:11:13.006767', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (83, 12, 12, 3, 2, 2, 'Tontonan film atau bentuk tontonan audio visual lainnya yang dipertontonkan secara langsung di suatu lokasi tertentu', '1', 0.00, '2025-02-15 02:21:58.55544', '2025-02-15 02:21:58.55544', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (84, 12, 12, 3, 2, 2, 'pergelaran kesenian, musik, tari, dan/atau busana', '2', 0.00, '2025-02-15 02:21:58.55544', '2025-02-15 02:21:58.55544', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (85, 12, 12, 3, 2, 2, 'kontes kecantikan', '3', 0.00, '2025-02-15 02:21:58.55544', '2025-02-15 02:21:58.55544', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (86, 12, 12, 3, 2, 2, 'kontes binaraga', '4', 0.00, '2025-02-15 02:21:58.55544', '2025-02-15 02:21:58.55544', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (87, 12, 12, 3, 2, 2, 'pameran', '5', 0.00, '2025-02-15 02:21:58.55544', '2025-02-15 02:21:58.55544', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (88, 12, 12, 3, 2, 2, 'pertunjukan sirkus, akrobat, dan sulap', '6', 0.00, '2025-02-15 02:21:58.55544', '2025-02-15 02:21:58.55544', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (89, 12, 12, 3, 2, 2, 'pacuan kuda dan perlombaan kendaraan bermotor', '7', 0.00, '2025-02-15 02:21:58.55544', '2025-02-15 02:21:58.55544', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (90, 12, 12, 3, 2, 2, 'permainan ketangkasan', '8', 0.00, '2025-02-15 02:21:58.55544', '2025-02-15 02:21:58.55544', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (91, 12, 12, 3, 2, 2, 'olahraga permainan dengan menggunakan tempat/ruang dan/atau peralatan dan perlengkapan untuk olahraga dan kebugaran', '9', 0.00, '2025-02-15 02:21:58.55544', '2025-02-15 02:21:58.55544', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (92, 12, 12, 3, 2, 2, 'rekreasi wahana air, wahana ekologi, wahana pendidikan, wahana budaya, wahana salju, wahana permainan, pemancingan, agrowisata, dan kebun binatang', '10', 0.00, '2025-02-15 02:21:58.55544', '2025-02-15 02:21:58.55544', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (93, 12, 12, 3, 2, 2, 'panti pijat dan pijat refleksi', '11', 0.00, '2025-02-15 02:21:58.55544', '2025-02-15 02:21:58.55544', 10, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (94, 12, 12, 3, 2, 2, 'diskotek, karaoke, kelab malam, bar, dan mandi uap/spa', '12', 0.00, '2025-02-15 02:21:58.55544', '2025-02-15 02:21:58.55544', 75, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (95, 12, 13, 4, 2, 2, 'Reklame Kain, termasuk Plastik / Mika', '1', 6000.00, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 25, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (96, 12, 13, 4, 2, 2, 'Reklame Papan/Bill Board/Videotron/Megatron', '2', 60000.00, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 25, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (97, 12, 13, 4, 2, 2, 'Reklame Melekat/Stiker', '3', 15000.00, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 25, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (98, 12, 13, 4, 2, 2, 'Reklame Selebaran', '4', 50000.00, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 25, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (99, 12, 13, 4, 2, 2, 'Reklame berjalan, termasuk pada kendaraan', '5', 0.00, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 25, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (100, 12, 13, 4, 2, 2, 'Reklame Udara', '6', 60000.00, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 25, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (101, 12, 13, 4, 2, 2, 'Reklame Apung', '7', 35000.00, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 25, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (102, 12, 13, 4, 2, 2, 'Reklame Film/Slide', '8', 60000.00, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 25, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (103, 12, 13, 4, 2, 2, 'Reklame Peragaan', '9', 55000.00, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 25, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (id, currency_id, jns_usaha_berlaku_id, jns_usaha_id, create_uid, write_uid, name, kode, rek_harga_satuan, create_date, write_date, tarif, opsen_tarif) VALUES (104, 12, 13, 4, 2, 2, 'Reklame Suara', '11', 55000.00, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 25, 0);";
        // $queries[] = "INSERT INTO cdn_simpada_reklame_jangka_waktu (id, hari_awal, hari_akhir, create_uid, write_uid, keterangan, create_date, write_date, value) VALUES
        //             (1, 1, 15, 2, 2, NULL, '2025-02-15 01:48:08.521934', '2025-02-15 01:48:08.521934', 1.2),
        //             (2, 16, 90, 2, 2, NULL, '2025-02-15 01:48:15.215235', '2025-02-15 01:48:15.215235', 1.1),
        //             (3, 91, 365, 2, 2, NULL, '2025-02-15 01:48:21.984967', '2025-02-15 01:48:21.984967', 1);";

        // $queries[]  = "INSERT INTO cdn_simpada_reklame_koefisien (id, aturan_id, golongan_id, create_uid, write_uid, name, keterangan, create_date, write_date) VALUES
        //     (1, NULL, 95, 2, 2, 'Nilai Kawasan', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (2, NULL, 95, 2, 2, 'Nilai Sudut Pandang', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (3, NULL, 95, 2, 2, 'Nilai Kelas Jalan', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (4, NULL, 95, 2, 2, 'Nilai Ketinggian', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (5, NULL, 96, 2, 2, 'Nilai Kawasan', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (6, NULL, 96, 2, 2, 'Nilai Sudut Pandang', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (7, NULL, 96, 2, 2, 'Nilai Kelas Jalan', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (8, NULL, 96, 2, 2, 'Nilai Ketinggian', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (9, NULL, 97, 2, 2, 'Nilai Kawasan', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (10, NULL, 97, 2, 2, 'Nilai Sudut Pandang', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (11, NULL, 97, 2, 2, 'Nilai Kelas Jalan', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (12, NULL, 97, 2, 2, 'Nilai Ketinggian', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (13, NULL, 98, 2, 2, 'Nilai  Kawasan', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (14, NULL, 98, 2, 2, 'Nilai Kelas Jalan', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (15, NULL, 99, 2, 2, 'Nilai Kawasan', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (16, NULL, 99, 2, 2, 'Nilai Sudut Pandang', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (17, NULL, 99, 2, 2, 'Nilai Kelas Jalan', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (18, NULL, 100, 2, 2, 'Nilai Kawasan', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (19, NULL, 100, 2, 2, 'Nilai Sudut Pandang', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (20, NULL, 100, 2, 2, 'Nilai Kelas Jalan', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (21, NULL, 100, 2, 2, 'Nilai Ketinggian', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (22, NULL, 101, 2, 2, 'Nilai Kawasan', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (23, NULL, 101, 2, 2, 'Nilai Sudut Pandang', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (24, NULL, 101, 2, 2, 'Nilai Kelas Jalan', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (25, NULL, 101, 2, 2, 'Nilai Ketinggian', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (26, NULL, 102, 2, 2, 'Nilai Kawasan', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (27, NULL, 103, 2, 2, 'Nilai Kawasan', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125'),
        //     (28, NULL, 104, 2, 2, 'Nilai Kawasan', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125');";

        //         $queries[] = "INSERT INTO cdn_simpada_reklame_koefisien_lines (id, koefisien_id, create_uid, write_uid, name, keterangan, create_date, write_date, value) VALUES
        // (1, 1, 2, 2, 'A', '- Kawasan Perdagangan dan sekitarnya,
        // - Pasar Mabuun-Jin.By Pass
        // - Jir. Selongan-Jangkung. 
        // - Jln. Basuki Rahmat-simpang tiga Hikun
        // - Pasar Kelua.
        // - Pasar Wirang.
        // - Pasar Pamarangan, 
        // - Pasar. Muara Uya.', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (2, 1, 2, 2, 'B', 'Tanjung, Murung Pudak, 
        // Diluar klasifikasi A', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (3, 1, 2, 2, 'C', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        // (4, 2, 2, 2, 'Satu Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        // (5, 2, 2, 2, 'Dua Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (6, 2, 2, 2, 'Tiga Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (7, 2, 2, 2, 'Empat Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.3),
        // (8, 3, 2, 2, 'A', '- Kawasan Perdagangan dan sekitarnya,
        // - Pasar Mabuun-Jin.By Pass
        // - Jir. Selongan-Jangkung. 
        // - Jln. Basuki Rahmat-simpang tiga Hikun
        // - Pasar Kelua.
        // - Pasar Wirang.
        // - Pasar Pamarangan, 
        // - Pasar. Muara Uya.', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (9, 3, 2, 2, 'B', 'Tanjung, Murung Pudak', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (10, 3, 2, 2, 'C', 'Di luar klasifikasi A dan B', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        // (11, 4, 2, 2, '0 sampai 5m dari permukaan tanah', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (12, 4, 2, 2, '5m s/d 10m dari permukaan tanah', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (13, 4, 2, 2, '10m keatas dari permukaan tanah', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        // (14, 5, 2, 2, 'A', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (15, 5, 2, 2, 'B', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (16, 5, 2, 2, 'C', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        // (17, 6, 2, 2, 'Satu Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        // (18, 6, 2, 2, 'Dua Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (19, 6, 2, 2, 'Tiga Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (20, 6, 2, 2, 'Empat Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.3),
        // (21, 7, 2, 2, 'A', '- Kawasan Perdagangan dan sekitarnya,
        // - Pasar Mabuun-Jin.By Pass
        // - Jir. Selongan-Jangkung. 
        // - Jln. Basuki Rahmat-simpang tiga Hikun
        // - Pasar Kelua.
        // - Pasar Wirang.
        // - Pasar Pamarangan, 
        // - Pasar. Muara Uya.', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (22, 7, 2, 2, 'B', 'Tanjung, Murung Pudak', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (23, 7, 2, 2, 'C', 'Di luar klasifikasi A dan B', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        // (24, 8, 2, 2, '0 sampai 5m dari permukaan tanah', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (25, 8, 2, 2, '5m s/d 10m dari permukaan tanah', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (26, 8, 2, 2, '10m keatas dari permukaan tanah', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        // (27, 9, 2, 2, 'A', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (28, 9, 2, 2, 'B', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (29, 9, 2, 2, 'C', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        // (30, 10, 2, 2, 'Satu Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        // (31, 10, 2, 2, 'Dua Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (32, 10, 2, 2, 'Tiga Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (33, 10, 2, 2, 'Empat Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.3),
        // (34, 11, 2, 2, 'A', '- Kawasan Perdagangan dan sekitarnya,
        // - Pasar Mabuun-Jin.By Pass
        // - Jir. Selongan-Jangkung. 
        // - Jln. Basuki Rahmat-simpang tiga Hikun
        // - Pasar Kelua.
        // - Pasar Wirang.
        // - Pasar Pamarangan, 
        // - Pasar. Muara Uya.', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (35, 11, 2, 2, 'B', 'Tanjung, Murung Pudak', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (36, 11, 2, 2, 'C', 'Di luar klasifikasi A dan B', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        // (37, 12, 2, 2, '0 sampai 5m dari permukaan tanah', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (38, 12, 2, 2, '5m s/d 10m dari permukaan tanah', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (39, 12, 2, 2, '10m keatas dari permukaan tanah', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        // (40, 13, 2, 2, 'Tetap', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (41, 14, 2, 2, 'Tetap', 'Tanjung, Murung Pudak', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (42, 15, 2, 2, 'Tetap', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (43, 16, 2, 2, 'Satu Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        // (44, 16, 2, 2, 'Dua Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (45, 16, 2, 2, 'Tiga Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (46, 16, 2, 2, 'Empat Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.3),
        // (47, 17, 2, 2, 'Tetap', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (48, 18, 2, 2, 'A', '- Kawasan Perdagangan dan sekitarnya,
        // - Pasar Mabuun-Jin.By Pass
        // - Jir. Selongan-Jangkung. 
        // - Jln. Basuki Rahmat-simpang tiga Hikun
        // - Pasar Kelua.
        // - Pasar Wirang.
        // - Pasar Pamarangan, 
        // - Pasar. Muara Uya.', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (49, 18, 2, 2, 'B', 'Tanjung, Murung Pudak, 
        // Diluar klasifikasi A', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (50, 18, 2, 2, 'C', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        // (51, 19, 2, 2, 'Satu Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        // (52, 19, 2, 2, 'Dua Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (53, 19, 2, 2, 'Tiga Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (54, 19, 2, 2, 'Empat Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.3),
        // (55, 20, 2, 2, 'A', '- Kawasan Perdagangan dan sekitarnya,
        // - Pasar Mabuun-Jin.By Pass
        // - Jir. Selongan-Jangkung. 
        // - Jln. Basuki Rahmat-simpang tiga Hikun
        // - Pasar Kelua.
        // - Pasar Wirang.
        // - Pasar Pamarangan, 
        // - Pasar. Muara Uya.', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (56, 20, 2, 2, 'B', 'Tanjung, Murung Pudak', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (57, 20, 2, 2, 'C', 'Di luar klasifikasi A dan B', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        // (58, 21, 2, 2, '0 sampai 5m dari permukaan tanah', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (59, 21, 2, 2, '5m s/d 10m dari permukaan tanah', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (60, 21, 2, 2, '10m keatas dari permukaan tanah', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        // (61, 22, 2, 2, 'A', '- Kawasan Perdagangan dan sekitarnya,
        // - Pasar Mabuun-Jin.By Pass
        // - Jir. Selongan-Jangkung. 
        // - Jln. Basuki Rahmat-simpang tiga Hikun
        // - Pasar Kelua.
        // - Pasar Wirang.
        // - Pasar Pamarangan, 
        // - Pasar. Muara Uya.', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (62, 22, 2, 2, 'B', 'Tanjung, Murung Pudak, 
        // Diluar klasifikasi A', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (63, 22, 2, 2, 'C', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        // (64, 23, 2, 2, 'Satu Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        // (65, 23, 2, 2, 'Dua Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (66, 23, 2, 2, 'Tiga Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (67, 23, 2, 2, 'Empat Sisi', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.3),
        // (68, 24, 2, 2, 'A', '- Kawasan Perdagangan dan sekitarnya,
        // - Pasar Mabuun-Jin.By Pass
        // - Jir. Selongan-Jangkung. 
        // - Jln. Basuki Rahmat-simpang tiga Hikun
        // - Pasar Kelua.
        // - Pasar Wirang.
        // - Pasar Pamarangan, 
        // - Pasar. Muara Uya.', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (69, 24, 2, 2, 'B', 'Tanjung, Murung Pudak', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (70, 24, 2, 2, 'C', 'Di luar klasifikasi A dan B', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        // (71, 25, 2, 2, '0 sampai 5m dari permukaan tanah', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (72, 25, 2, 2, '5m s/d 10m dari permukaan tanah', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (73, 25, 2, 2, '10m keatas dari permukaan tanah', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        // (74, 26, 2, 2, 'A', '- Kawasan Perdagangan dan sekitarnya,
        // - Pasar Mabuun-Jin.By Pass
        // - Jir. Selongan-Jangkung. 
        // - Jln. Basuki Rahmat-simpang tiga Hikun
        // - Pasar Kelua.
        // - Pasar Wirang.
        // - Pasar Pamarangan, 
        // - Pasar. Muara Uya.', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (75, 26, 2, 2, 'B', 'Tanjung, Murung Pudak, 
        // Diluar klasifikasi A', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (76, 26, 2, 2, 'C', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        // (77, 27, 2, 2, 'A', '- Kawasan Perdagangan dan sekitarnya,
        // - Pasar Mabuun-Jin.By Pass
        // - Jir. Selongan-Jangkung. 
        // - Jln. Basuki Rahmat-simpang tiga Hikun
        // - Pasar Kelua.
        // - Pasar Wirang.
        // - Pasar Pamarangan, 
        // - Pasar. Muara Uya.', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (78, 27, 2, 2, 'B', 'Tanjung, Murung Pudak, 
        // Diluar klasifikasi A', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (79, 27, 2, 2, 'C', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        // (80, 28, 2, 2, 'A', '- Kawasan Perdagangan dan sekitarnya,
        // - Pasar Mabuun-Jin.By Pass
        // - Jir. Selongan-Jangkung. 
        // - Jln. Basuki Rahmat-simpang tiga Hikun
        // - Pasar Kelua.
        // - Pasar Wirang.
        // - Pasar Pamarangan, 
        // - Pasar. Muara Uya.', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        // (81, 28, 2, 2, 'B', 'Tanjung, Murung Pudak, 
        // Diluar klasifikasi A', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        // (82, 28, 2, 2, 'C', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1);";

        // $queries[]  = "INSERT INTO cdn_simpada_reklame_ukuran (id, golongan_id, create_uid, write_uid, name, keterangan, create_date, write_date, value) VALUES
        //             (1, 95, 2, 2, 'Dibawah 1m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.3),
        //             (2, 95, 2, 2, '1m² s/d 5m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        //             (3, 95, 2, 2, 'Lebih 5m² s/d 10m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        //             (4, 95, 2, 2, 'Diatas 10m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        //             (5, 96, 2, 2, 'Dibawah 1m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.3),
        //             (6, 96, 2, 2, '1m² s/d 5m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        //             (7, 96, 2, 2, 'Lebih 5m² s/d 10m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        //             (8, 96, 2, 2, 'Diatas 10m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        //             (9, 97, 2, 2, 'Di bawah 1m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.3),
        //             (10, 97, 2, 2, '1m² s/d 5m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        //             (11, 97, 2, 2, 'Lebih 5m² s/d 10m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        //             (12, 97, 2, 2, 'Diatas 10m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        //             (13, 98, 2, 2, 's/d 1000 lbr folio', 'Ukuran kurang dari satu folio dihitung satu folio', '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        //             (14, 98, 2, 2, 'diatas 100 lbr folio', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        //             (15, 99, 2, 2, 'Di bawah 1m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.3),
        //             (16, 99, 2, 2, '1m² s/d 5m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        //             (17, 99, 2, 2, 'Lebih 5m² s/d 10m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        //             (18, 99, 2, 2, 'Diatas 10m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        //             (19, 100, 2, 2, 'Di bawah 1m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.3),
        //             (20, 100, 2, 2, '1m² s/d 5m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        //             (21, 100, 2, 2, 'Lebih 5m² s/d 10m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        //             (22, 100, 2, 2, 'Di atas 10m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        //             (23, 101, 2, 2, 'Di bawah 1m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.3),
        //             (24, 101, 2, 2, '1m² s/d 5m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        //             (25, 101, 2, 2, 'Lebih 5m² s/d 10m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.1),
        //             (26, 101, 2, 2, 'Diatas 10m²', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1),
        //             (27, 102, 2, 2, 's/d 1 hari', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        //             (28, 102, 2, 2, '2 hari s/d 15 hari', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 3),
        //             (29, 102, 2, 2, 'Diatas 15 hari', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 5),
        //             (30, 103, 2, 2, 's/d 1 hari', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        //             (31, 103, 2, 2, '2 hari s/d 15 hari', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 3),
        //             (32, 103, 2, 2, 'Di atas 15 hari', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 5),
        //             (33, 104, 2, 2, 's/d 1 hari', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 1.2),
        //             (34, 104, 2, 2, '2 hari s/d 15 hari', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 3),
        //             (35, 104, 2, 2, 'Diatas 15 hari', NULL, '2025-02-15 03:10:31.797125', '2025-02-15 03:10:31.797125', 5);";

        // $queries[] = "INSERT INTO cdn_simpada_ref_voltase (id, create_uid, write_uid, name, kode, create_date, write_date) VALUES
        //                 (1, NULL, NULL, '110 Volt', '1', NULL, NULL),
        //                 (2, NULL, NULL, '220 Volt', '2', NULL, NULL),
        //                 (3, NULL, NULL, 'Lainnya', '3', NULL, NULL);";

        // $queries[]  = "INSERT INTO cdn_simpada_ref_gol_tarif (id, create_uid, write_uid, kode, name, create_date, write_date) VALUES
        //                 (1, NULL, NULL, '1', 'Industri/Bisnis', NULL, NULL),
        //                 (2, NULL, NULL, '2', 'Rumah Tangga', NULL, NULL),
        //                 (3, NULL, NULL, '3', 'Sosial', NULL, NULL),
        //                 (4, NULL, NULL, '4', 'Lainnya', NULL, NULL);";

        // $queries[] = "INSERT INTO cdn_simpada_mblb_harga (id, golongan_id, create_uid, write_uid, name, komoditas, satuan, harga, create_date, write_date) VALUES
        //                 (1, 59, 2, 2, 'Basecourse', 'batuan', 'm3', 62500.00, '2025-02-15 01:55:25.287876', '2025-02-15 01:55:25.287876'),
        //                 (2, 59, 2, 2, 'Batu Pondasi', 'batuan', 'm3', 100000.00, '2025-02-15 01:55:25.287876', '2025-02-15 01:55:25.287876'),
        //                 (3, 59, 2, 2, 'Split', 'batuan', 'm3', 225000.00, '2025-02-15 01:55:25.287876', '2025-02-15 01:55:25.287876'),
        //                 (4, 59, 2, 2, 'Abu Batu', 'batuan', 'm3', 100000.00, '2025-02-15 01:55:25.287876', '2025-02-15 01:55:25.287876'),
        //                 (5, 60, 2, 2, 'Basecourse', 'batuan', 'm3', 62500.00, '2025-02-15 01:55:25.287876', '2025-02-15 01:55:25.287876'),
        //                 (6, 60, 2, 2, 'Batu Pondasi', 'batuan', 'm3', 70000.00, '2025-02-15 01:55:25.287876', '2025-02-15 01:55:25.287876'),
        //                 (7, 60, 2, 2, 'Split', 'batuan', 'm3', 225000.00, '2025-02-15 01:55:25.287876', '2025-02-15 01:55:25.287876'),
        //                 (8, 60, 2, 2, 'Abu Batu', 'batuan', 'm3', 100000.00, '2025-02-15 01:55:25.287876', '2025-02-15 01:55:25.287876'),
        //                 (9, 61, 2, 2, 'Pasir Kuarsa', 'mblb', 'm3', 71000.00, '2025-02-15 01:55:25.287876', '2025-02-15 01:55:25.287876'),
        //                 (10, 62, 2, 2, 'Tanah lempung (Clay)', 'mblb', 'm3', 50000.00, '2025-02-15 01:55:25.287876', '2025-02-15 01:55:25.287876');";

        $queries[]  = "SELECT setval('cdn_simpada_ref_jns_usaha_berlaku_id_seq', (SELECT MAX(id) FROM cdn_simpada_ref_jns_usaha_berlaku) + 1, FALSE);";
        // $queries[]  = "SELECT setval('cdn_simpada_ref_jns_usaha_berlaku_golongan_id_seq', (SELECT MAX(id) FROM cdn_simpada_ref_jns_usaha_berlaku_golongan) + 1, FALSE);";
        // $queries[]  = "SELECT setval('cdn_simpada_reklame_jangka_waktu_id_seq', (SELECT MAX(id) FROM cdn_simpada_reklame_jangka_waktu) + 1, FALSE);";
        // $queries[]  = "SELECT setval('cdn_simpada_reklame_koefisien_id_seq', (SELECT MAX(id) FROM cdn_simpada_reklame_koefisien) + 1, FALSE);";
        // $queries[]  = "SELECT setval('cdn_simpada_reklame_koefisien_lines_id_seq', (SELECT MAX(id) FROM cdn_simpada_reklame_koefisien_lines) + 1, FALSE);";
        // $queries[]  = "SELECT setval('cdn_simpada_reklame_ukuran_id_seq', (SELECT MAX(id) FROM cdn_simpada_reklame_ukuran) + 1, FALSE);";
        // $queries[]  = "SELECT setval('cdn_simpada_ref_voltase_id_seq', (SELECT MAX(id) FROM cdn_simpada_ref_voltase) + 1, FALSE);";
        // $queries[]  = "SELECT setval('cdn_simpada_ref_gol_tarif_id_seq', (SELECT MAX(id) FROM cdn_simpada_ref_gol_tarif) + 1, FALSE);";
        // $queries[]  = "SELECT setval('cdn_simpada_mblb_harga_id_seq', (SELECT MAX(id) FROM cdn_simpada_mblb_harga) + 1, FALSE);";

        $queries[]  = 'COMMIT;';
        return $queries;
    }

    public function wp_op()
    {
        $queries    = [];
        $queries[]  = 'BEGIN;';

        $records    = DB::table('dbo.Ta_Wajib_Pajak')
            ->where('Jn_Wajib_Pajak', '=', '1')
            ->get();

        foreach ($records as $record) {
            $sql        = "INSERT INTO cdn_pajak_base_wajib_pajak (nik, name, provinsi_id, kabupaten_id, kecamatan_id, kelurahan_id, rt_rw, kodepos, alamat, email, no_telp, kewarganegaraan)
                SELECT ':nik', ':name', :provinsi_id, :kabupaten_id, :kecamatan_id, :kelurahan_id, ':rt_rw', ':kodepos', :alamat, ':email', :no_telp, ':kewarganegaraan'
                WHERE NOT EXISTS (
                    SELECT id, nik, name, provinsi_id, kabupaten_id, kecamatan_id, kelurahan_id, rt_rw, kodepos, alamat, email, no_telp, kewarganegaraan
                    FROM cdn_pajak_base_wajib_pajak
                    WHERE nik=':nik' AND name=':name' AND provinsi_id=:provinsi_id AND kabupaten_id=:kabupaten_id AND kecamatan_id=:kecamatan_id AND kelurahan_id=:kelurahan_id AND rt_rw=':rt_rw' AND kodepos=':kodepos' AND alamat=:alamat AND email=':email' AND no_telp=:no_telp AND kewarganegaraan=':kewarganegaraan'
                );";

            $sql        = preg_replace('/[ ]{2,}|[\t]/', ' ', trim($sql));
            $sql        = trim(preg_replace('/\s+/', ' ', $sql));

            $npwpds     = explode('.', $record->NPWP_Gab);

            $kd_kec     = trim($npwpds[count($npwpds) - 1]);
            $kd_kel     = trim($npwpds[count($npwpds) - 2]);

            $provinsi   = "(select id from ref_provinsi WHERE kode='99' LIMIT 1)";
            $kabupaten  = "(select ref_kota.id from ref_kota LEFT JOIN ref_provinsi ON ref_provinsi.id=ref_kota.provinsi_id WHERE ref_provinsi.kode='99' AND ref_kota.kode='99' LIMIT 1)";
            $kecamatan  = "(SELECT id from ref_kecamatan WHERE provinsi_id=$provinsi AND kota_id=$kabupaten AND kode='$kd_kec' LIMIT 1)";
            $kelurahan  = "(SELECT id from ref_desa WHERE provinsi_id=$provinsi AND kota_id=$kabupaten AND kecamatan_id=$kecamatan AND kode='$kd_kel' LIMIT 1)";
            $alamat     = 'null';
            $nama       = str_replace("'", "''", $record->Nama_WP);
            $no_telp    = 'null';
            $nik        = str_replace("'", "''", $record->No_Daftar);

            $sql        = str_replace(':nik',               $nik,               $sql);
            $sql        = str_replace(':name',              $nama,              $sql);
            $sql        = str_replace(':provinsi_id',       $provinsi,          $sql);
            $sql        = str_replace(':kabupaten_id',      $kabupaten,         $sql);
            $sql        = str_replace(':kecamatan_id',      $kecamatan,         $sql);
            $sql        = str_replace(':kelurahan_id',      $kelurahan,         $sql);
            $sql        = str_replace(':rt_rw',             '',                 $sql);
            $sql        = str_replace(':kodepos',           '',                 $sql);
            $sql        = str_replace(':alamat',            $alamat,            $sql);
            $sql        = str_replace(':email',             '',                 $sql);
            $sql        = str_replace(':no_telp',           $no_telp,           $sql);
            $sql        = str_replace(':kewarganegaraan',   'wni',              $sql);
            $queries[]  = $sql;

            $wp_id      = "(SELECT id FROM cdn_pajak_base_wajib_pajak WHERE nik='$nik' AND name='$nama' LIMIT 1)";
            $tanggal    = $record->Tgl_Aktif ? "'$record->Tgl_Aktif'" : "'" . date('Y-m-d') . "'";
            $sql        = "INSERT INTO cdn_simpada_wajib_pajak (nomor_npwpd, no_daftar, wp_id, jenis_wp, jns_identitas_wp, no_identitas_wp, tgl_daftar, state, keterangan_wp, status) VALUES (':nomor_npwpd', ':no_daftar', :wp_id, ':jenis_wp', 'KTP', ':no_identitas', :tgl_daftar, ':state', ':keterangan', true);";
            $sql        = preg_replace('/:nomor_npwpd/',    $record->NPWP_Gab,                                  $sql, 1);
            $sql        = preg_replace('/:no_daftar/',      $record->No_Daftar,                                 $sql, 1);
            $sql        = preg_replace('/:wp_id/',          $wp_id,                                             $sql, 1);
            $sql        = preg_replace('/:jenis_wp/', ($record->Jn_Wajib_Pajak == '1' ? 'pribadi' : 'badan'),   $sql, 1);
            $sql        = preg_replace('/:no_identitas/',   $nik,                                               $sql, 1);
            $sql        = preg_replace('/:tgl_daftar/',     $tanggal,                                           $sql, 1);
            $sql        = preg_replace('/:state/',          'selesai',                                          $sql, 1);
            $sql        = preg_replace('/:keterangan/',     trim(str_replace("'", "''", $record->Keterangan)),  $sql, 1);
            $queries[]  = $sql;
        }

        $records    = DB::table('dbo.Ta_Wajib_Pajak_Usaha')
            ->select(
                'dbo.Ta_Wajib_Pajak_Usaha.*',
                'dbo.Ta_Wajib_Pajak.NPWP_Gab AS WP_NPWP_Gab',
                'dbo.Ta_Wajib_Pajak.Tgl_Aktif AS WP_Tgl_Aktif',
                'dbo.Ta_Wajib_Pajak.No_Daftar AS WP_No_Daftar'
            )
            ->leftJoin('dbo.Ta_Wajib_Pajak', 'dbo.Ta_Wajib_Pajak.NPWP_Gab', '=', 'dbo.Ta_Wajib_Pajak_Usaha.No_Pokok_WP')
            // ->leftJoin('dbo.Ta_Wajib_Pajak_WB_PR', function ($join) {
            //     $join->on('dbo.Ta_Wajib_Pajak_WB_PR.No_Pokok_WP', 'dbo.Ta_Wajib_Pajak_Usaha.No_Pokok_WP');
            //     $join->on('dbo.Ta_Wajib_Pajak_WB_PR.Jn_Wajib_Pajak', 'dbo.Ta_Wajib_Pajak_Usaha.Jn_Wajib_Pajak');
            //     $join->on('dbo.Ta_Wajib_Pajak_WB_PR.Jn_Usaha_WP', 'dbo.Ta_Wajib_Pajak_Usaha.Jn_Usaha_WP');
            //     $join->on('dbo.Ta_Wajib_Pajak_WB_PR.Kd_Usaha', 'dbo.Ta_Wajib_Pajak_Usaha.Kd_Usaha');
            // })
            // ->leftJoin('dbo.Ref_Jenis_Pajak', 'dbo.Ref_Jenis_Pajak.Kd_Jenis', '=', 'dbo.Ta_Wajib_Pajak_WB_PR.Jn_Pajak')
            ->where('dbo.Ta_Wajib_Pajak_Usaha.Jn_Wajib_Pajak', '=', '1')
            ->where('dbo.Ta_Wajib_Pajak_Usaha.Jn_Usaha_WP', '!=', '10')
            ->get();

        foreach ($records as $record) {
            // $sql        = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan(name, kode, jns_usaha_berlaku_id, jns_usaha_id, tarif, opsen_tarif)
            //     SELECT ':name', ':kode', :jns_usaha_berlaku_id, :jns_usaha_id, :tarif, 0
            //     WHERE NOT EXISTS (
            //         SELECT name, kode, jns_usaha_berlaku_id, jns_usaha_id, tarif
            //         FROM cdn_simpada_ref_jns_usaha_berlaku_golongan
            //         WHERE name=':name' AND kode=':kode' AND jns_usaha_berlaku_id=:jns_usaha_berlaku_id AND jns_usaha_id=:jns_usaha_id AND tarif=:tarif
            //     );";

            // $sql        = preg_replace('/[ ]{2,}|[\t]/', ' ', trim($sql));
            // $sql        = trim(preg_replace('/\s+/', ' ', $sql));

            // $klasi      = $record->Klasifikasi_Usaha ?? '-';
            switch ($record->Jn_Usaha_WP) {
                case '1':
                    $kode_usaha  = '01';
                    break;

                case '2':
                    $kode_usaha  = '02';
                    break;

                case '3':
                    $kode_usaha  = '03';
                    break;

                case '4':
                    $kode_usaha  = '04';
                    break;

                case '5':
                    $kode_usaha  = '05';
                    break;

                case '6':
                    $kode_usaha  = '06';
                    break;

                case '7':
                    $kode_usaha  = '07';
                    break;

                case '8':
                    $kode_usaha  = '08';
                    break;

                case '9':
                    $kode_usaha  = '09';
                    break;

                default:
                    $kode_usaha  = '01';
                    break;
            }

            $jns_usaha  = "(SELECT id FROM cdn_simpada_ref_jns_usaha WHERE kode='$kode_usaha' LIMIT 1)";
            $tanggal    = $record->WP_Tgl_Aktif ? "'$record->WP_Tgl_Aktif'" : "'" . date('Y-m-d') . "'";
            $aturan     = "(SELECT cdn_simpada_ref_jns_usaha_berlaku.id FROM cdn_simpada_ref_jns_usaha_berlaku LEFT JOIN cdn_simpada_ref_jns_usaha ON cdn_simpada_ref_jns_usaha.id = cdn_simpada_ref_jns_usaha_berlaku.jns_usaha_id WHERE cdn_simpada_ref_jns_usaha.kode='$kode_usaha' AND cdn_simpada_ref_jns_usaha_berlaku.tgl_awal_berlaku <= $tanggal::DATE LIMIT 1)";
            // $golongan   = "(SELECT id FROM cdn_simpada_ref_jns_usaha_berlaku_golongan WHERE jns_usaha_berlaku_id=$aturan AND name='$klasi' LIMIT 1)";

            // $sql        = str_replace(':name',                   $klasi,                     $sql);
            // $sql        = str_replace(':kode',                   $kode_usaha,                $sql);
            // $sql        = str_replace(':jns_usaha_berlaku_id',   $aturan,                    $sql);
            // $sql        = str_replace(':jns_usaha_id',           $jns_usaha,                 $sql);
            // $sql        = str_replace(':tarif',                  0,                          $sql);
            // $queries[]  = $sql;

            $sql        = "INSERT INTO cdn_simpada_objek_pajak (no_registrasi, nomor_nopd, name, alamat_op, rt_rw_op, propinsi_op, kota_op, kecamatan_op, kelurahan_op, kodepos_op, no_telp_op, email_op, partner_id, tgl_terdaftar, jns_usaha_id, tipe_assessment, state, status_op, mode_sistem_pembayaran) VALUES (':no_registrasi', ':nomor_nopd', ':name', ':alamat_op', ':rt_rw_op', :propinsi_op, :kota_op, :kecamatan_op, :kelurahan_op, ':kodepos_op', ':no_telp_op', ':email_op', :partner_id, :tgl_terdaftar, :jns_usaha_id,':tipe_assessment', 'selesai', ':status_op', ':mode_bayar');";

            $kd_kec     = $record->Kd_Kec;
            $kd_kel     = $record->Kd_Kel;

            $provinsi   = "(select id from ref_provinsi WHERE kode='99' LIMIT 1)";
            $kabupaten  = "(select ref_kota.id from ref_kota LEFT JOIN ref_provinsi ON ref_provinsi.id=ref_kota.provinsi_id WHERE ref_provinsi.kode='99' AND ref_kota.kode='99' LIMIT 1)";
            $kecamatan  = "(SELECT id from ref_kecamatan WHERE provinsi_id=$provinsi AND kota_id=$kabupaten AND kode='$kd_kec' LIMIT 1)";
            $kelurahan  = "(SELECT id from ref_desa WHERE provinsi_id=$provinsi AND kota_id=$kabupaten AND kecamatan_id=$kecamatan AND kode='$kd_kel' LIMIT 1)";
            $alamat     = str_replace("'", "''", $record->Alamat_Usaha);
            $nama       = str_replace("'", "''", $record->Nm_Usaha);

            $wp_id      = "(SELECT id FROM cdn_simpada_wajib_pajak WHERE nomor_npwpd='$record->WP_NPWP_Gab')";

            $sql        = preg_replace('/:no_registrasi/',                  $record->WP_No_Daftar,    $sql, 1);
            $sql        = preg_replace('/:nomor_nopd/',                     $record->No_Pokok_WP,     $sql, 1);
            $sql        = preg_replace('/:name/',                           $nama,                    $sql, 1);
            $sql        = preg_replace('/:alamat_op/',                      $alamat,                  $sql, 1);
            $sql        = preg_replace('/:rt_rw_op/',                       '',                       $sql, 1);
            $sql        = preg_replace('/:propinsi_op/',                    $provinsi,                $sql, 1);
            $sql        = preg_replace('/:kota_op/',                        $kabupaten,               $sql, 1);
            $sql        = preg_replace('/:kecamatan_op/',                   $kecamatan,               $sql, 1);
            $sql        = preg_replace('/:kelurahan_op/',                   $kelurahan,               $sql, 1);
            $sql        = preg_replace('/:kodepos_op/',                     '',                       $sql, 1);
            $sql        = preg_replace('/:no_telp_op/',                     $record->No_HP,           $sql, 1);
            $sql        = preg_replace('/:email_op/',                       $record->Email,           $sql, 1);
            $sql        = preg_replace('/:partner_id/',                     $wp_id,                   $sql, 1);
            $sql        = preg_replace('/:tgl_terdaftar/',                  $tanggal,                 $sql, 1);
            $sql        = preg_replace('/:jns_usaha_id/',                   $jns_usaha,               $sql, 1);
            $sql        = preg_replace('/:tipe_assessment/',                'Official',               $sql, 1);
            $sql        = preg_replace('/:status_op/',                      'aktif',                  $sql, 1);
            $sql        = preg_replace('/:mode_bayar/',                     'computerized',           $sql, 1);
            $sql        = preg_replace('/:jns_usaha_berlaku_golongan_id/',  'null',                $sql, 1);
            $queries[]  = $sql;

            // $golongan   = "(SELECT cdn_simpada_ref_jns_usaha_berlaku_golongan.id FROM cdn_simpada_ref_jns_usaha_berlaku_golongan WHERE jns_usaha_berlaku_id=$aturan AND name='$klasi' LIMIT 1)";
            // $sql        = "INSERT INTO cdn_simpada_op_golongan_berlaku_rel(cdn_simpada_objek_pajak_id, cdn_simpada_ref_jns_usaha_berlaku_golongan_id) VALUES (:op_id, :golongan_id);";
            // $sql        = preg_replace('/:op_id/',          "(SELECT currval('cdn_simpada_objek_pajak_id_seq'))",   $sql, 1);
            // $sql        = preg_replace('/:golongan_id/',    $golongan,                                              $sql, 1);
            // $queries[]  = $sql;
        }

        $queries[]  = 'COMMIT;';
        return $queries;
    }

    public function sptpd()
    {
        $queries    = [];
        $queries[]  = 'BEGIN;';

        $gen_sptpd  = function (
            $no_sptpd,
            $no_skpd,
            $no_sspd,
            $tgl_terbit_sptpd,
            $tgl_terima,
            $masa_pajak,
            $tipe_assessment,
            $tarif,
            $kode_rekening,
            $nomor_nopd,
            $jml_ketetapan,
            $ketetapan,
            $dasar,
            $state = 'draft',
            $pembulatan = "0",
            $keterangan,
            $jns_usaha_id = null,
            $opsen_tarif = 0,
            $opsen_total = 0,
            $resto_jml_kursi = "null",
            $resto_jml_meja = "null",
            $resto_jml_pengunjung = "null",
            $parkir_lama = "null",
            $parkir_jml_kendaraan = "null",
            $parkir_tarif = "null",
            $galian_volume = "null",
            $galian_harga_dasar = "null",
            $galian_satuan = "null",
            $hiburan_jml_pertunjukan_rata_1 = "null",
            $hiburan_jml_pertunjukan_rata_2 = "null",
            $hiburan_jml_pengunjung_rata_1 = "null",
            $hiburan_jml_pengunjung_rata_2 = "null",
            $hiburan_htm = "null",
            $hiburan_jml_mesin = "null",
            $hiburan_tarif_meja = "null",
            $hiburan_rata_kegiatan = "null",
            $hiburan_jml_kamar = "null",
            $hiburan_is_free_tiket_tertentu = "null",
            $hiburan_jml_tiket = "null",
            $walet_volume = "null",
            $walet_harga_dasar = "null",
            $mblb_volume = "null",
            $mblb_harga_dasar = "null",
            $air_lokasi = 'null',
            $pat_volume = 'null',
            $pat_npa = 'null',
            $rek_start_date = 'null',
            $rek_end_date = 'null',
            $rek_judul = 'null',
            $rek_luas = 'null',
            $rek_jumlah = 'null',
            $rek_harga = 'null',
            $ppj_kva_terpasang = "null",
            $ppj_ref_gol_tarif = '',
            $ppj_ref_daya = '',
            $ppj_ref_voltase = '',
            $ppj_jmlh_kwh = "null",
            $ppj_tarif_kwh = "null",
            $ppj_faktor_daya = "null",
            $ppj_jam_operasi = "null",
        ) use (&$queries) {
            // if ($kode_rekening) {
            //     $rek        = explode('.', $kode_rekening);
            //     $sql        = "INSERT INTO cdn_pajak_base_ref_rekening (tahun, kode, tipe, kelompok, jenis, objek, rincian, s1, s2, s3, uraian, level) SELECT :tahun, ':kode', :tipe, :kelompok, :jenis, :objek, :rincian, :s1, :s2, :s3, ':uraian', :level WHERE NOT EXISTS (SELECT 1 FROM cdn_pajak_base_ref_rekening WHERE kode='$kode_rekening');";
            //     $sql        = preg_replace('/:tahun/',    "'2025-01-01'::DATE",                 $sql, 1);
            //     $sql        = preg_replace('/:kode/',     $kode_rekening,                       $sql, 1);
            //     $sql        = preg_replace('/:tipe/',     isset($rek[0]) ? "$rek[0]" : 'NULL',  $sql, 1);
            //     $sql        = preg_replace('/:kelompok/', isset($rek[1]) ? "$rek[1]" : 'NULL',  $sql, 1);
            //     $sql        = preg_replace('/:jenis/',    isset($rek[2]) ? "$rek[2]" : 'NULL',  $sql, 1);
            //     $sql        = preg_replace('/:objek/',    isset($rek[3]) ? "$rek[3]" : 'NULL',  $sql, 1);
            //     $sql        = preg_replace('/:rincian/',  isset($rek[4]) ? "$rek[4]" : 'NULL',  $sql, 1);
            //     $sql        = preg_replace('/:s1/',       isset($rek[5]) ? "$rek[5]" : 'NULL',  $sql, 1);
            //     $sql        = preg_replace('/:s2/',       isset($rek[6]) ? "$rek[6]" : 'NULL',  $sql, 1);
            //     $sql        = preg_replace('/:s3/',       isset($rek[7]) ? "$rek[7]" : 'NULL',  $sql, 1);
            //     $sql        = preg_replace('/:uraian/',   'NULL',                               $sql, 1);
            //     $sql        = preg_replace('/:level/',    count($rek),                          $sql, 1);
            //     $queries[]  = $sql;

            //     $sql        = 'INSERT INTO cdn_simpada_ref_rekening (rekening_id, is_pendapatan, is_denda, is_bunga, is_kenaikan) SELECT :rekening_id, :is_pendapatan, :is_denda, :is_bunga, :is_kenaikan WHERE NOT EXISTS (SELECT 1 FROM cdn_pajak_base_ref_rekening WHERE kode=\'' . $kode_rekening . '\');';
            //     $sql        = preg_replace('/:rekening_id/',    "(SELECT id FROM cdn_pajak_base_ref_rekening WHERE kode='$kode_rekening')",    $sql, 1);
            //     $sql        = preg_replace('/:is_pendapatan/',  'true',    $sql, 1);
            //     $sql        = preg_replace('/:is_denda/',       'true',    $sql, 1);
            //     $sql        = preg_replace('/:is_bunga/',       'true',    $sql, 1);
            //     $sql        = preg_replace('/:is_kenaikan/',    'true',    $sql, 1);
            //     $queries[]  = $sql;
            // }

            $sql        = "INSERT INTO cdn_simpada_sptpd_wp (
                    active,
                    no_sptpd,
                    no_skpd,
                    partner_id,
                    tgl_terima,
                    masa_pajak,
                    objek_pajak_id,
                    jns_usaha_id,
                    jns_usaha_berlaku_id,
                    golongan_berlaku_id,
                    tipe_assessment,
                    dasar_pajak,
                    tarif,
                    rekening_id,
                    rekening_kode,
                    rekening_denda_id,
                    ketetapan_aktual,
                    dasar_pajak_aktual,
                    pajak_terutang,
                    pajak_terutang_aktual,
                    pembulatan,
                    keterangan,
                    denda_sptpd,
                    bunga_sptpd,
                    kenaikan_sptpd,
                    opsen_tarif,
                    opsen_total,
                    no_sspd,
                    state,
                    tgl_terbit_sptpd,
                    is_agree,
                    wp_npwpd,
                    wp_nama,
                    wp_jenis,
                    wp_alamat,
                    hiburan_jml_pertunjukan_rata_1,
                    hiburan_jml_pertunjukan_rata_2,
                    hiburan_jml_pengunjung_rata_1,
                    hiburan_jml_pengunjung_rata_2,
                    hiburan_htm,
                    hiburan_jml_mesin,
                    hiburan_tarif_meja,
                    hiburan_rata_kegiatan,
                    hiburan_jml_kamar,
                    hiburan_is_free_tiket_tertentu,
                    hiburan_jml_tiket,
                    walet_volume,
                    walet_harga_dasar,
                    pat_tempat_pengambilan,
                    pat_tarif,
                    pat_volume_pemakaian,
                    rek_start_date,
                    rek_end_date,
                    rek_judul_reklame,
                    rek_harga,
                    rek_luas,
                    rek_jumlah,
                    ppj_ref_gol_tarif,
                    ppj_ref_daya,
                    ppj_ref_voltase,
                    ppj_kva_terpakai
                ) SELECT 
                    true,
                    ':no_sptpd',
                    ':no_skpd',
                    cdn_simpada_wajib_pajak.id,
                    ':tgl_terima',
                    ':masa_pajak',
                    cdn_simpada_objek_pajak.id,
                    :jns_usaha_id,
                    :jns_usaha_berlaku_id,
                    :golongan_berlaku_id,
                    ':tipe_assessment',
                    :dasar_pajak, 
                    :tarif,
                    :rekening_id,
                    :rekening_kode,
                    :rekening_denda_id,
                    :ketetapan_aktual,
                    :dasar_pajak_aktual,
                    :pajak_terutang,
                    :pajak_terutang_aktual,
                    :pembulatan,
                    ':keterangan',
                    0,
                    0,
                    0,
                    :opsen_tarif,
                    :opsen_total,
                    ':no_sspd',
                    ':state',
                    :tgl_terbit_sptpd,
                    true,
                    cdn_simpada_wajib_pajak.nomor_npwpd,
                    cdn_pajak_base_wajib_pajak.name,
                    cdn_simpada_wajib_pajak.jenis_wp,
                    cdn_pajak_base_wajib_pajak.alamat,
                    :hiburan_jml_pertunjukan_rata_1,
                    :hiburan_jml_pertunjukan_rata_2,
                    :hiburan_jml_pengunjung_rata_1,
                    :hiburan_jml_pengunjung_rata_2,
                    :hiburan_htm,
                    :hiburan_jml_mesin,
                    :hiburan_tarif_meja,
                    :hiburan_rata_kegiatan,
                    :hiburan_jml_kamar,
                    :hiburan_is_free_tiket_tertentu,
                    :hiburan_jml_tiket,
                    :walet_volume,
                    :walet_harga_dasar,
                    ':pat_tempat_pengambilan',
                    :pat_tarif,
                    :pat_volume_pemakaian,
                    :rek_start_date,
                    :rek_end_date,
                    ':rek_judul_reklame',
                    :rek_harga,
                    :rek_luas,
                    :rek_jumlah,
                    :ppj_ref_gol_tarif,
                    :ppj_ref_daya,
                    :ppj_ref_voltase,
                    :ppj_kva_terpakai
                FROM 
                    cdn_simpada_objek_pajak 
                LEFT JOIN cdn_simpada_wajib_pajak
                    ON cdn_simpada_wajib_pajak.id = cdn_simpada_objek_pajak.partner_id
                LEFT JOIN cdn_pajak_base_wajib_pajak 
                    ON cdn_pajak_base_wajib_pajak.id = cdn_simpada_wajib_pajak.wp_id
                LEFT JOIN cdn_simpada_ref_jns_usaha
                    ON cdn_simpada_ref_jns_usaha.id = cdn_simpada_objek_pajak.jns_usaha_id
                WHERE 
                    cdn_simpada_objek_pajak.nomor_nopd = ':nomor_nopd'
                    AND NOT EXISTS(SELECT 1 FROM cdn_simpada_sptpd_wp where no_sptpd=':no_sptpd')
                LIMIT 1;";
            $sql        = preg_replace('/[ ]{2,}|[\t]/', ' ', trim($sql));
            $sql        = trim(preg_replace('/\s+/', ' ', $sql));

            $gol_tarif  = $ppj_ref_gol_tarif ? "(SELECT id FROM cdn_simpada_ref_gol_tarif WHERE kode='$ppj_ref_gol_tarif' LIMIT 1)" : 'null';
            $daya       = $ppj_ref_daya ? "(SELECT id FROM cdn_simpada_ref_daya_listrik WHERE name='$ppj_ref_daya' AND gol_tarif_id=$gol_tarif LIMIT 1)" : 'null';
            $volt       = $ppj_ref_voltase ? "(SELECT id FROM cdn_simpada_ref_voltase WHERE kode='$ppj_ref_voltase' LIMIT 1)" : 'null';

            $tgl_terbit_sptpd   = $tgl_terbit_sptpd === 'null' ? null : $tgl_terbit_sptpd;
            $rek_start_date     = $rek_start_date === 'null' ? null : $rek_start_date;
            $rek_end_date       = $rek_end_date === 'null' ? null : $rek_end_date;

            $tgl_terbit_sptpd   = $tgl_terbit_sptpd ? "'$tgl_terbit_sptpd'" : 'null';
            $rek_start_date     = $rek_start_date ? "'$rek_start_date'" : 'null';
            $rek_end_date       = $rek_end_date ? "'$rek_end_date'" : 'null';
            $rek_judul          = $rek_judul ? str_replace("'", "''", $rek_judul) : null;
            $mblb_total         = floatval($mblb_volume) * floatval($mblb_harga_dasar);

            $aturan_id  = "(SELECT id FROM cdn_simpada_ref_jns_usaha_berlaku WHERE tgl_awal_berlaku <= '$masa_pajak'::DATE AND jns_usaha_id=cdn_simpada_objek_pajak.jns_usaha_id ORDER BY tgl_awal_berlaku DESC LIMIT 1)";

            $jns_usaha_id       = $jns_usaha_id ? $jns_usaha_id : 'cdn_simpada_objek_pajak.jns_usaha_id';
            $where              = "'$kode_rekening'";
            $rekening   = "(SELECT cdn_simpada_ref_rekening.id FROM cdn_simpada_ref_rekening LEFT JOIN cdn_pajak_base_ref_rekening ON cdn_pajak_base_ref_rekening.id=cdn_simpada_ref_rekening.rekening_id WHERE cdn_pajak_base_ref_rekening.kode IN($where) LIMIT 1)";

            if ($jml_ketetapan <= 0 && $state != 'selesai') {
                $state = 'selesai';
            }

            $keterangan = "$keterangan@@@@";

            $sql        = preg_replace('/:no_sptpd/',                           $no_sptpd,                          $sql, -1);
            $sql        = preg_replace('/:no_skpd/',                            $no_skpd,                           $sql, 1);
            $sql        = preg_replace('/:tgl_terima/',                         $tgl_terima,                        $sql, 1);
            $sql        = preg_replace('/:masa_pajak/',                         $masa_pajak,                        $sql, 1);
            $sql        = preg_replace('/:jns_usaha_id/',                       $jns_usaha_id,                      $sql, 1);
            $sql        = preg_replace('/:jns_usaha_berlaku_id/',               $aturan_id,                         $sql, 1);
            $sql        = preg_replace('/:golongan_berlaku_id/',                'null',                             $sql, 1);
            $sql        = preg_replace('/:tipe_assessment/',                    $tipe_assessment,                   $sql, 1);
            $sql        = preg_replace('/:dasar_pajak/',                        $dasar,                             $sql, 1);
            $sql        = preg_replace('/:tarif/',                              $tarif,                             $sql, 1);
            $sql        = preg_replace('/:rekening_id/',                        $rekening,                          $sql, 1);
            $sql        = preg_replace('/:rekening_kode/',                      "'$kode_rekening'",                 $sql, 1);
            $sql        = preg_replace('/:rekening_denda_id/',                  $rekening,                          $sql, 1);
            $sql        = preg_replace('/:ketetapan_aktual/',                   $ketetapan,                         $sql, 1);
            $sql        = preg_replace('/:dasar_pajak_aktual/',                 $dasar,                             $sql, 1);
            $sql        = preg_replace('/:pajak_terutang/',                     $jml_ketetapan,                     $sql, 1);
            $sql        = preg_replace('/:pajak_terutang_aktual/',              $jml_ketetapan,                     $sql, 1);
            $sql        = preg_replace('/:pembulatan/',                         floatval($pembulatan),              $sql, 1);
            $sql        = preg_replace('/:keterangan/',                         $keterangan,                        $sql, 1);
            $sql        = preg_replace('/:opsen_tarif/',                        $opsen_tarif,                       $sql, 1);
            $sql        = preg_replace('/:opsen_total/',                        $opsen_total,                       $sql, 1);
            $sql        = preg_replace('/:no_sspd/',                            $no_sspd,                           $sql, 1);
            $sql        = preg_replace('/:state/',                              $state,                             $sql, 1);
            $sql        = preg_replace('/:tgl_terbit_sptpd/',                   $tgl_terbit_sptpd,                  $sql, 1);
            $sql        = preg_replace('/:nomor_nopd/',                         $nomor_nopd,                        $sql, 1);
            // $sql        = preg_replace('/:parkir_jml_kendaraan/',               $parkir_jml_kendaraan,              $sql, 1);
            // $sql        = preg_replace('/:parkir_tarif/',                       $parkir_tarif,                      $sql, 1);
            // $sql        = preg_replace('/:galian_volume/',                      $galian_volume,                     $sql, 1);
            // $sql        = preg_replace('/:galian_harga_dasar/',                 $galian_harga_dasar,                $sql, 1);
            // $sql        = preg_replace('/:galian_satuan/',                      $galian_satuan,                     $sql, 1);
            $sql        = preg_replace('/:hiburan_jml_pertunjukan_rata_1/',     $hiburan_jml_pertunjukan_rata_1,    $sql, 1);
            $sql        = preg_replace('/:hiburan_jml_pertunjukan_rata_2/',     $hiburan_jml_pertunjukan_rata_2,    $sql, 1);
            $sql        = preg_replace('/:hiburan_jml_pengunjung_rata_1/',      $hiburan_jml_pengunjung_rata_1,     $sql, 1);
            $sql        = preg_replace('/:hiburan_jml_pengunjung_rata_2/',      $hiburan_jml_pengunjung_rata_2,     $sql, 1);
            $sql        = preg_replace('/:hiburan_htm/',                        $hiburan_htm,                       $sql, 1);
            $sql        = preg_replace('/:hiburan_jml_mesin/',                  $hiburan_jml_mesin,                 $sql, 1);
            $sql        = preg_replace('/:hiburan_tarif_meja/',                 $hiburan_tarif_meja,                $sql, 1);
            $sql        = preg_replace('/:hiburan_rata_kegiatan/',              $hiburan_rata_kegiatan,             $sql, 1);
            $sql        = preg_replace('/:hiburan_jml_kamar/',                  $hiburan_jml_kamar,                 $sql, 1);
            $sql        = preg_replace('/:hiburan_is_free_tiket_tertentu/',     $hiburan_is_free_tiket_tertentu,    $sql, 1);
            $sql        = preg_replace('/:hiburan_jml_tiket/',                  $hiburan_jml_tiket,                 $sql, 1);
            $sql        = preg_replace('/:walet_volume/',                       $walet_volume,                      $sql, 1);
            $sql        = preg_replace('/:walet_harga_dasar/',                  $walet_harga_dasar,                 $sql, 1);
            $sql        = preg_replace('/:pat_tempat_pengambilan/',             $air_lokasi,                        $sql, 1);
            $sql        = preg_replace('/:pat_tarif/',                          $pat_volume,                        $sql, 1);
            $sql        = preg_replace('/:pat_volume_pemakaian/',               $pat_npa,                           $sql, 1);
            $sql        = preg_replace('/:rek_start_date/',                     $rek_start_date,                    $sql, 1);
            $sql        = preg_replace('/:rek_end_date/',                       $rek_end_date,                      $sql, 1);
            $sql        = preg_replace('/:rek_harga/',                          $rek_luas,                          $sql, 1);
            $sql        = preg_replace('/:rek_judul_reklame/',                  $rek_judul,                         $sql, 1);
            $sql        = preg_replace('/:rek_luas/',                           $rek_jumlah,                        $sql, 1);
            $sql        = preg_replace('/:rek_jumlah/',                         $rek_harga,                         $sql, 1);
            $sql        = preg_replace('/:ppj_ref_gol_tarif/',                  $gol_tarif,                         $sql, 1);
            $sql        = preg_replace('/:ppj_ref_daya/',                       $daya,                              $sql, 1);
            $sql        = preg_replace('/:ppj_ref_voltase/',                    $volt,                              $sql, 1);
            $sql        = preg_replace('/:ppj_kva_terpakai/',                   $ppj_jmlh_kwh,                      $sql, 1);
            $sql        = preg_replace('/:ppj_tarif_kwh/',                      $ppj_tarif_kwh,                     $sql, 1);
            $queries[]  = $sql;
        };

        $gen_sptpd_line = function (
            $no_spt,
            $jml_ketetapan,
            $kode_rekening = '-',
            $jns_usaha_id,
            $parkir_jml_kendaraan = 0,
            $parkir_tarif = 0,
            $tarif = 0,
            $mblb_volume = 0,
            $mblb_harga_jual = 0
        ) use (&$queries) {
            $jns_usaha_berlaku_id   = intval($jns_usaha_id) + 9;

            $nama_rekening  = "(SELECT cdn_pajak_base_ref_rekening.uraian FROM cdn_pajak_base_ref_rekening WHERE cdn_pajak_base_ref_rekening.kode='$kode_rekening' LIMIT 1)";
            $rekening_id    = "(SELECT cdn_simpada_ref_rekening.id FROM cdn_simpada_ref_rekening LEFT JOIN cdn_pajak_base_ref_rekening ON cdn_pajak_base_ref_rekening.id=cdn_simpada_ref_rekening.rekening_id WHERE cdn_pajak_base_ref_rekening.kode='$kode_rekening' LIMIT 1)";
            $sql            = "INSERT INTO cdn_simpada_ref_jns_usaha_berlaku_golongan (name, jns_usaha_berlaku_id, tarif, opsen_tarif, rekening_id, rekening_denda_id) SELECT $nama_rekening, $jns_usaha_berlaku_id, $tarif, 0, :rekening_id, :rekening_denda_id WHERE NOT EXISTS(SELECT 1 FROM cdn_simpada_ref_jns_usaha_berlaku_golongan WHERE name=$nama_rekening AND jns_usaha_berlaku_id='$jns_usaha_berlaku_id' AND tarif='$tarif');";
            $sql            = preg_replace('/:rekening_id/',        $rekening_id,  $sql, 1);
            $sql            = preg_replace('/:rekening_denda_id/',  $rekening_id,  $sql, 1);
            $queries[]      = $sql;

            // if ($kode_rekening) {
            //     $rek        = explode('.', $kode_rekening);
            //     $sql        = "INSERT INTO cdn_pajak_base_ref_rekening (tahun, kode, tipe, kelompok, jenis, objek, rincian, s1, s2, s3, uraian, level) SELECT :tahun, ':kode', :tipe, :kelompok, :jenis, :objek, :rincian, :s1, :s2, :s3, ':uraian', :level WHERE NOT EXISTS (SELECT 1 FROM cdn_pajak_base_ref_rekening WHERE kode='$kode_rekening');";
            //     $sql        = preg_replace('/:tahun/',    "'2025-01-01'::DATE",                 $sql, 1);
            //     $sql        = preg_replace('/:kode/',     $kode_rekening,                       $sql, 1);
            //     $sql        = preg_replace('/:tipe/',     isset($rek[0]) ? "$rek[0]" : 'NULL',  $sql, 1);
            //     $sql        = preg_replace('/:kelompok/', isset($rek[1]) ? "$rek[1]" : 'NULL',  $sql, 1);
            //     $sql        = preg_replace('/:jenis/',    isset($rek[2]) ? "$rek[2]" : 'NULL',  $sql, 1);
            //     $sql        = preg_replace('/:objek/',    isset($rek[3]) ? "$rek[3]" : 'NULL',  $sql, 1);
            //     $sql        = preg_replace('/:rincian/',  isset($rek[4]) ? "$rek[4]" : 'NULL',  $sql, 1);
            //     $sql        = preg_replace('/:s1/',       isset($rek[5]) ? "$rek[5]" : 'NULL',  $sql, 1);
            //     $sql        = preg_replace('/:s2/',       isset($rek[6]) ? "$rek[6]" : 'NULL',  $sql, 1);
            //     $sql        = preg_replace('/:s3/',       isset($rek[7]) ? "$rek[7]" : 'NULL',  $sql, 1);
            //     $sql        = preg_replace('/:uraian/',   'NULL',                               $sql, 1);
            //     $sql        = preg_replace('/:level/',    count($rek),                          $sql, 1);
            //     $queries[]  = $sql;

            //     $sql        = 'INSERT INTO cdn_simpada_ref_rekening (rekening_id, is_pendapatan, is_denda, is_bunga, is_kenaikan) SELECT :rekening_id, :is_pendapatan, :is_denda, :is_bunga, :is_kenaikan WHERE NOT EXISTS (SELECT 1 FROM cdn_pajak_base_ref_rekening WHERE kode=\'' . $kode_rekening . '\');';
            //     $sql        = preg_replace('/:rekening_id/',    "(SELECT id FROM cdn_pajak_base_ref_rekening WHERE kode='$kode_rekening')",    $sql, 1);
            //     $sql        = preg_replace('/:is_pendapatan/',  'true',    $sql, 1);
            //     $sql        = preg_replace('/:is_denda/',       'true',    $sql, 1);
            //     $sql        = preg_replace('/:is_bunga/',       'true',    $sql, 1);
            //     $sql        = preg_replace('/:is_kenaikan/',    'true',    $sql, 1);
            //     $queries[]  = $sql;
            // }

            $where      = "'$kode_rekening'";
            $rekening   = "(SELECT cdn_simpada_ref_rekening.id FROM cdn_simpada_ref_rekening LEFT JOIN cdn_pajak_base_ref_rekening ON cdn_pajak_base_ref_rekening.id=cdn_simpada_ref_rekening.rekening_id WHERE cdn_pajak_base_ref_rekening.kode IN($where) LIMIT 1)";
            $nama_rekening   = "(SELECT cdn_pajak_base_ref_rekening.uraian FROM cdn_pajak_base_ref_rekening WHERE cdn_pajak_base_ref_rekening.kode IN($where) LIMIT 1)";

            $sql        = "INSERT INTO
                cdn_simpada_sptpd_wp_lines(
                    sptpd_id,
                    golongan_id,
                    rekening_id,
                    total,
                    parkir_jml_kendaraan,
                    parkir_tarif,
                    mblb_komoditas,
                    mblb_satuan,
                    mblb_volume,
                    mblb_harga_jual,
                    mblb_total_jual
                ) VALUES
                (
                    :sptpd_id,
                    :golongan_id,
                    :rekening_id,
                    :total,
                    :parkir_jml_kendaraan,
                    :parkir_tarif,
                    ':mblb_komoditas',
                    ':mblb_satuan',
                    :mblb_volume,
                    :mblb_harga_jual,
                    :mblb_total_jual
                );";

            $golongan   = "(SELECT id FROM cdn_simpada_ref_jns_usaha_berlaku_golongan WHERE jns_usaha_berlaku_id='$jns_usaha_berlaku_id' AND name=$nama_rekening LIMIT 1)";

            $sql        = preg_replace('/[ ]{2,}|[\t]/', ' ', trim($sql));
            $sql        = trim(preg_replace('/\s+/', ' ', $sql));

            $sptpd      = "(SELECT id FROM cdn_simpada_sptpd_wp WHERE no_sptpd='$no_spt' OR no_skpd='$no_spt' LIMIT 1)";
            $mblb_total_harga   = $mblb_harga_jual * $mblb_volume;

            $sql        = preg_replace('/:sptpd_id/',               $sptpd,                             $sql, 1);
            $sql        = preg_replace('/:golongan_id/',            $golongan,                          $sql, 1);
            $sql        = preg_replace('/:rekening_id/',            $rekening,                          $sql, 1);
            $sql        = preg_replace('/:total/',                  $jml_ketetapan,                     $sql, 1);
            $sql        = preg_replace('/:mblb_komoditas/',         'batuan',                           $sql, 1);
            $sql        = preg_replace('/:mblb_satuan/',            'm3',                               $sql, 1);
            $sql        = preg_replace('/:mblb_volume/',            $mblb_volume,                       $sql, 1);
            $sql        = preg_replace('/:parkir_jml_kendaraan/',   $parkir_jml_kendaraan,              $sql, 1);
            $sql        = preg_replace('/:parkir_tarif/',           $parkir_tarif,                      $sql, 1);
            $sql        = preg_replace('/:mblb_harga_jual/',        $mblb_harga_jual,                   $sql, 1);
            $sql        = preg_replace('/:mblb_total_jual/',        $mblb_total_harga,                  $sql, 1);

            $queries[]  = $sql;
        };

        $gen_nota = function ($no_spt, $no_referensi, $jml_ketetapan, $ketetapan, $dasar, $keterangan, $penetapan_nama = 'null', $penetapan_nip = 'null', $penetapan_jabatan = 'null', $perhitungan_nama = 'null', $perhitungan_nip = 'null', $perhitungan_jabatan = 'null') use (&$queries) {
            // $sql        = "INSERT INTO cdn_simpada_check_sptpd (
            //     name, 
            //     no_ref,
            //     ketetapan_aktual, 
            //     dasar_pajak_aktual,
            //     petugas_penetapan_nama,
            //     petugas_penetapan_nip,
            //     petugas_penetapan_jabatan,
            //     petugas_perhitungan_nama,
            //     petugas_perhitungan_nip,
            //     petugas_perhitungan_jabatan
            // ) VALUES (
            //     :name, 
            //     :no_ref,
            //     :ketetapan_aktual, 
            //     :dasar_pajak_aktual,
            //     :petugas_penetapan_nama,
            //     :petugas_penetapan_nip,
            //     :petugas_penetapan_jabatan,
            //     :petugas_perhitungan_nama,
            //     :petugas_perhitungan_nip,
            //     :petugas_perhitungan_jabatan
            // );";
            $sql        = "WITH sptpd_wp AS (
                SELECT id FROM cdn_simpada_sptpd_wp 
                    WHERE no_sptpd=:no_spt 
                        OR no_skpd=:no_spt 
                    LIMIT 1
                )
                INSERT INTO cdn_simpada_check_sptpd (
                    name, 
                    no_ref, 
                    ketetapan_aktual, 
                    dasar_pajak_aktual, 
                    petugas_penetapan_nama, 
                    petugas_penetapan_nip, 
                    petugas_penetapan_jabatan, 
                    petugas_perhitungan_nama, 
                    petugas_perhitungan_nip, 
                    petugas_perhitungan_jabatan,
                    active
                )
                SELECT
                    sptpd_wp.id, 
                    :no_ref,
                    :ketetapan_aktual,
                    :dasar_pajak_aktual,
                    :petugas_penetapan_nama,
                    :petugas_penetapan_nip,
                    :petugas_penetapan_jabatan,
                    :petugas_perhitungan_nama,
                    :petugas_perhitungan_nip,
                    :petugas_perhitungan_jabatan,
                    true
                FROM sptpd_wp
                WHERE NOT EXISTS (
                    SELECT 1 FROM cdn_simpada_check_sptpd WHERE name =sptpd_wp.id
                );";
            $sql        = preg_replace('/[ ]{2,}|[\t]/', ' ', trim($sql));
            $sql        = trim(preg_replace('/\s+/', ' ', $sql));

            // $sptpd      = "(SELECT id FROM cdn_simpada_sptpd_wp WHERE no_sptpd='$no_spt' OR no_skpd='$no_spt' LIMIT 1)";

            // $sql        = preg_replace('/:name/',                           $sptpd,                     $sql, 1);
            $sql        = preg_replace('/:no_spt/',                         "'$no_spt'",          $sql, -1);
            $sql        = preg_replace('/:no_ref/',                         "'$no_referensi'",          $sql, 1);
            $sql        = preg_replace('/:ketetapan_aktual/',               $ketetapan,                 $sql, 1);
            $sql        = preg_replace('/:dasar_pajak_aktual/',             $dasar,                     $sql, 1);
            $sql        = preg_replace('/:petugas_penetapan_nama/',         "'$penetapan_nama'",        $sql, 1);
            $sql        = preg_replace('/:petugas_penetapan_nip/',          "'$penetapan_nip'",         $sql, 1);
            $sql        = preg_replace('/:petugas_penetapan_jabatan/',      "'$penetapan_jabatan'",     $sql, 1);
            $sql        = preg_replace('/:petugas_perhitungan_nama/',       "'$perhitungan_nama'",      $sql, 1);
            $sql        = preg_replace('/:petugas_perhitungan_nip/',        "'$perhitungan_nip'",       $sql, 1);
            $sql        = preg_replace('/:petugas_perhitungan_jabatan/',    "'$perhitungan_jabatan'",   $sql, 1);

            $queries[]  = $sql;
        };

        $gen_billing = function ($no_spt) use (&$queries) {
            $sql        = "INSERT INTO cdn_pajak_base_billing (
                masa_pajak,
                name,
                wp_id,
                tgl_lunas,
                rekening_id,
                rekening_kode,
                rekening_nama,
                tagihan_pokok,
                tagihan_denda,
                tagihan_bunga,
                tagihan_kenaikan,
                tagihan_opsen,
                tagihan_total,
                tagihan_sisa,
                tagihan_potongan,
                description
            ) SELECT 
                cdn_simpada_sptpd_wp.masa_pajak,
                cdn_simpada_sptpd_wp.no_sptpd,
                cdn_simpada_sptpd_wp.partner_id,
                cdn_simpada_sptpd_wp.tgl_terima,
                cdn_simpada_ref_rekening.id,
                cdn_pajak_base_ref_rekening.kode,
                cdn_pajak_base_ref_rekening.uraian,
                cdn_simpada_sptpd_wp.dasar_pajak_aktual,
                cdn_simpada_sptpd_wp.denda_sptpd,
                cdn_simpada_sptpd_wp.bunga_sptpd,
                cdn_simpada_sptpd_wp.kenaikan_sptpd,
                cdn_simpada_sptpd_wp.opsen_total,
                cdn_simpada_sptpd_wp.pajak_terutang_aktual,
                0,
                0,
                '@@@@'
            FROM
                cdn_simpada_sptpd_wp
            LEFT JOIN cdn_simpada_ref_rekening
                ON cdn_simpada_ref_rekening.id = cdn_simpada_sptpd_wp.rekening_id
            LEFT JOIN cdn_pajak_base_ref_rekening
                ON cdn_pajak_base_ref_rekening.id = cdn_simpada_ref_rekening.rekening_id
            WHERE cdn_simpada_sptpd_wp.no_sptpd = '$no_spt';";
            $sql        = preg_replace('/[ ]{2,}|[\t]/', ' ', trim($sql));
            $sql        = trim(preg_replace('/\s+/', ' ', $sql));
            $queries[]  = $sql;

            $sql        = "INSERT INTO cdn_pajak_base_billing_detail (
                billing_id,
                tgl_bayar,
                total
            ) SELECT
                cdn_pajak_base_billing.id,
                cdn_pajak_base_billing.masa_pajak,
                CASE 
                    WHEN cdn_pajak_base_billing.tagihan_sisa > 0 THEN cdn_pajak_base_billing.tagihan_sisa 
                    ELSE cdn_pajak_base_billing.tagihan_total
                END
            FROM 
                cdn_pajak_base_billing
            WHERE 
                cdn_pajak_base_billing.id = (SELECT id FROM cdn_pajak_base_billing WHERE name='$no_spt' LIMIT 1);";
            $sql        = preg_replace('/[ ]{2,}|[\t]/', ' ', trim($sql));
            $sql        = trim(preg_replace('/\s+/', ' ', $sql));
            $queries[]  = $sql;

            $sql        = "WITH billing AS (
                SELECT id FROM cdn_pajak_base_billing WHERE name='$no_spt' LIMIT 1
            ), sptpd AS (
                SELECT id FROM cdn_simpada_sptpd_wp WHERE no_sptpd='$no_spt' OR no_skpd='$no_spt' LIMIT 1
            )
            INSERT INTO cdn_simpada_billing (
                billing_id,
                sptpd_id
            ) SELECT b.id, s.id
            FROM billing b CROSS JOIN sptpd s
            WHERE NOT EXISTS (
                SELECT 1 FROM cdn_simpada_billing cb
                    WHERE cb.billing_id = b.id AND cb.sptpd_id = s.id
            );";
            $sql        = preg_replace('/[ ]{2,}|[\t]/', ' ', trim($sql));
            $sql        = trim(preg_replace('/\s+/', ' ', $sql));
            $queries[]  = $sql;
        };

        // Restoran
        // $records    = DB::table('dbo.Ta_Kartu_Pajak_Restoran')
        //     ->select(
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Masa1',
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Keterangan',
        //         'dbo.Ta_Kartu_Pajak_Restoran.Kd_Rek_1',
        //         'dbo.Ta_Kartu_Pajak_Restoran.Kd_Rek_2',
        //         'dbo.Ta_Kartu_Pajak_Restoran.Kd_Rek_3',
        //         'dbo.Ta_Kartu_Pajak_Restoran.Kd_Rek_4',
        //         'dbo.Ta_Kartu_Pajak_Restoran.Kd_Rek_5',
        //         'dbo.Ta_Kartu_Pajak_Restoran.Kd_Rek_6',
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Restoran.DasarPengenaan, 0) AS DasarPengenaan'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Restoran.TarifPajak, 0) AS TarifPajak'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Restoran.PajakTerhutang, 0) AS PajakTerhutang'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Restoran.JmlMeja, 0) AS JmlMeja'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Restoran.JmlKursi, 0) AS JmlKursi'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Restoran.JmlPengunjung, 0) AS JmlPengunjung'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Restoran.Pembulatan, 0) AS Pembulatan'),
        //         'dbo.Ta_Nota.No_Nota',
        //         'dbo.Ta_Nota.Nm_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nip_ttd_Penetapan',
        //         'dbo.Ta_Nota.Jbt_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nm_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Nip_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Jbt_ttd_Perhitungan',
        //         'dbo.Ta_SKPD.No_Ketetapan',
        //         'dbo.Ta_SSPD.No_SSPD'
        //     )
        //     ->join('dbo.Ta_Kartu_Pajak_Pungut', function ($join) {
        //         $join->on('dbo.Ta_Kartu_Pajak_pungut.Tahun', 'dbo.Ta_Kartu_Pajak_Restoran.Tahun');
        //         $join->on('dbo.Ta_Kartu_Pajak_pungut.No_SPT', 'dbo.Ta_Kartu_Pajak_Restoran.No_SPT');
        //     })
        //     ->leftJoin('dbo.Ta_Nota_Rinc', function ($join) {
        //         $join->on('dbo.Ta_Nota_Rinc.Tahun', 'dbo.Ta_Kartu_Pajak_Pungut.Tahun');
        //         $join->on('dbo.Ta_Nota_Rinc.No_SPT', 'dbo.Ta_Kartu_Pajak_Pungut.No_SPT');
        //     })
        //     ->leftJoin('dbo.Ta_Nota', function ($join) {
        //         $join->on('dbo.Ta_Nota.Tahun', 'dbo.Ta_Nota_Rinc.Tahun');
        //         $join->on('dbo.Ta_Nota.No_Nota', 'dbo.Ta_Nota_Rinc.No_Nota');
        //     })
        //     ->leftJoin('dbo.Ta_SKPD', function ($join) {
        //         $join->on('dbo.Ta_SKPD.Tahun', 'dbo.Ta_Nota.Tahun');
        //         $join->on('dbo.Ta_SKPD.No_Nota', 'dbo.Ta_Nota.No_Nota');
        //     })
        //     ->leftJoin('dbo.Ta_SSPD', function ($join) {
        //         // $join->on('dbo.Ta_SSPD.Tahun', 'dbo.Ta_SKPD.Tahun');
        //         // $join->on('dbo.Ta_SSPD.No_Ketetapan', 'dbo.Ta_SKPD.No_Ketetapan');
        //         $join->on('dbo.Ta_SSPD.Tahun', 'dbo.Ta_Kartu_Pajak_Restoran.Tahun');
        //         $join->on('dbo.Ta_SSPD.No_Ketetapan', 'dbo.Ta_Kartu_Pajak_Restoran.No_SPT');
        //     })
        //     ->where('dbo.Ta_Kartu_Pajak_Pungut.Jn_Wajib_Pajak', '=', '1')
        //     ->groupBy(
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Masa1',
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Keterangan',
        //         'dbo.Ta_Kartu_Pajak_Restoran.Kd_Rek_1',
        //         'dbo.Ta_Kartu_Pajak_Restoran.Kd_Rek_2',
        //         'dbo.Ta_Kartu_Pajak_Restoran.Kd_Rek_3',
        //         'dbo.Ta_Kartu_Pajak_Restoran.Kd_Rek_4',
        //         'dbo.Ta_Kartu_Pajak_Restoran.Kd_Rek_5',
        //         'dbo.Ta_Kartu_Pajak_Restoran.Kd_Rek_6',
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Restoran.DasarPengenaan, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Restoran.TarifPajak, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Restoran.PajakTerhutang, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Restoran.JmlMeja, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Restoran.JmlKursi, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Restoran.JmlPengunjung, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Restoran.Pembulatan, 0)'),
        //         'dbo.Ta_Nota.No_Nota',
        //         'dbo.Ta_Nota.Nm_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nip_ttd_Penetapan',
        //         'dbo.Ta_Nota.Jbt_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nm_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Nip_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Jbt_ttd_Perhitungan',
        //         'dbo.Ta_SKPD.No_Ketetapan',
        //         'dbo.Ta_SSPD.No_SSPD'
        //     )
        //     ->get();

        $records    = DB::select("
                        select
                            [dbo].[Ta_Kartu_Pajak_Pungut].[No_SPT],
                            [dbo].[Ta_Kartu_Pajak_Pungut].[Tgl_SPT],
                            [dbo].[Ta_Kartu_Pajak_Pungut].[Masa1],
                            [dbo].[Ta_Kartu_Pajak_Pungut].[No_Pokok_WP],
                            [dbo].[Ta_Kartu_Pajak_Pungut].[Keterangan],
                            [dbo].[Ta_Kartu_Pajak_Restoran].[Kd_Rek_1],
                            [dbo].[Ta_Kartu_Pajak_Restoran].[Kd_Rek_2],
                            [dbo].[Ta_Kartu_Pajak_Restoran].[Kd_Rek_3],
                            [dbo].[Ta_Kartu_Pajak_Restoran].[Kd_Rek_4],
                            [dbo].[Ta_Kartu_Pajak_Restoran].[Kd_Rek_5],
                            [dbo].[Ta_Kartu_Pajak_Restoran].[Kd_Rek_6],
                            COALESCE(dbo.Ta_Kartu_Pajak_Restoran.DasarPengenaan, 0) AS DasarPengenaan,
                            COALESCE(dbo.Ta_Kartu_Pajak_Restoran.TarifPajak, 0) AS TarifPajak,
                            COALESCE(dbo.Ta_Kartu_Pajak_Restoran.PajakTerhutang, 0) AS PajakTerhutang,
                            COALESCE(dbo.Ta_Kartu_Pajak_Restoran.JmlMeja, 0) AS JmlMeja,
                            COALESCE(dbo.Ta_Kartu_Pajak_Restoran.JmlKursi, 0) AS JmlKursi,
                            COALESCE(dbo.Ta_Kartu_Pajak_Restoran.JmlPengunjung, 0) AS JmlPengunjung,
                            COALESCE(dbo.Ta_Kartu_Pajak_Restoran.Pembulatan, 0) AS Pembulatan,
                            [dbo].[Ta_Nota].[No_Nota],
                            [dbo].[Ta_Nota].[Nm_ttd_Penetapan],
                            [dbo].[Ta_Nota].[Nip_ttd_Penetapan],
                            [dbo].[Ta_Nota].[Jbt_ttd_Penetapan],
                            [dbo].[Ta_Nota].[Nm_ttd_Perhitungan],
                            [dbo].[Ta_Nota].[Nip_ttd_Perhitungan],
                            [dbo].[Ta_Nota].[Jbt_ttd_Perhitungan],
                            [dbo].[Ta_SKPD].[No_Ketetapan],
                            [dbo].[Ta_SSPD].[No_SSPD]
                        from
                            [dbo].[Ta_Kartu_Pajak_Restoran]
                            inner join [dbo].[Ta_Kartu_Pajak_Pungut] on [dbo].[Ta_Kartu_Pajak_pungut].[Tahun] = [dbo].[Ta_Kartu_Pajak_Restoran].[Tahun]
                            and [dbo].[Ta_Kartu_Pajak_pungut].[No_SPT] = [dbo].[Ta_Kartu_Pajak_Restoran].[No_SPT]
                            left join [dbo].[Ta_Nota_Rinc] on [dbo].[Ta_Nota_Rinc].[Tahun] = [dbo].[Ta_Kartu_Pajak_Pungut].[Tahun]
                            and [dbo].[Ta_Nota_Rinc].[No_SPT] = [dbo].[Ta_Kartu_Pajak_Pungut].[No_SPT]
                            left join [dbo].[Ta_Nota] on [dbo].[Ta_Nota].[Tahun] = [dbo].[Ta_Nota_Rinc].[Tahun]
                            and [dbo].[Ta_Nota].[No_Nota] = [dbo].[Ta_Nota_Rinc].[No_Nota]
                            left join [dbo].[Ta_SKPD] on [dbo].[Ta_SKPD].[Tahun] = [dbo].[Ta_Nota].[Tahun]
                            and [dbo].[Ta_SKPD].[No_Nota] = [dbo].[Ta_Nota].[No_Nota]
                            left join [dbo].[Ta_SSPD] on [dbo].[Ta_SSPD].[Tahun] = [dbo].[Ta_Kartu_Pajak_Restoran].[Tahun]
                            and [dbo].[Ta_SSPD].[No_Ketetapan] = [dbo].[Ta_Kartu_Pajak_Restoran].[No_SPT]
                        where
                            [dbo].[Ta_Kartu_Pajak_Pungut].[Jn_Wajib_Pajak] = '1'
                            -- AND [dbo].[Ta_Kartu_Pajak_Pungut].[Tahun] = '2025'
                            AND YEAR([dbo].[Ta_Kartu_Pajak_Pungut].[Masa1]) = '2024'
                        group by
                            [dbo].[Ta_Kartu_Pajak_Pungut].[No_SPT],
                            [dbo].[Ta_Kartu_Pajak_Pungut].[Tgl_SPT],
                            [dbo].[Ta_Kartu_Pajak_Pungut].[Masa1],
                            [dbo].[Ta_Kartu_Pajak_Pungut].[No_Pokok_WP],
                            [dbo].[Ta_Kartu_Pajak_Pungut].[Keterangan],
                            [dbo].[Ta_Kartu_Pajak_Restoran].[Kd_Rek_1],
                            [dbo].[Ta_Kartu_Pajak_Restoran].[Kd_Rek_2],
                            [dbo].[Ta_Kartu_Pajak_Restoran].[Kd_Rek_3],
                            [dbo].[Ta_Kartu_Pajak_Restoran].[Kd_Rek_4],
                            [dbo].[Ta_Kartu_Pajak_Restoran].[Kd_Rek_5],
                            [dbo].[Ta_Kartu_Pajak_Restoran].[Kd_Rek_6],
                            COALESCE(dbo.Ta_Kartu_Pajak_Restoran.DasarPengenaan, 0),
                            COALESCE(dbo.Ta_Kartu_Pajak_Restoran.TarifPajak, 0),
                            COALESCE(dbo.Ta_Kartu_Pajak_Restoran.PajakTerhutang, 0),
                            COALESCE(dbo.Ta_Kartu_Pajak_Restoran.JmlMeja, 0),
                            COALESCE(dbo.Ta_Kartu_Pajak_Restoran.JmlKursi, 0),
                            COALESCE(dbo.Ta_Kartu_Pajak_Restoran.JmlPengunjung, 0),
                            COALESCE(dbo.Ta_Kartu_Pajak_Restoran.Pembulatan, 0),
                            [dbo].[Ta_Nota].[No_Nota],
                            [dbo].[Ta_Nota].[Nm_ttd_Penetapan],
                            [dbo].[Ta_Nota].[Nip_ttd_Penetapan],
                            [dbo].[Ta_Nota].[Jbt_ttd_Penetapan],
                            [dbo].[Ta_Nota].[Nm_ttd_Perhitungan],
                            [dbo].[Ta_Nota].[Nip_ttd_Perhitungan],
                            [dbo].[Ta_Nota].[Jbt_ttd_Perhitungan],
                            [dbo].[Ta_SKPD].[No_Ketetapan],
                            [dbo].[Ta_SSPD].[No_SSPD]
        ");

        foreach ($records as $v) {
            $keterangan = str_replace("'", "''", $v->Keterangan);
            $keterangan = trim($keterangan);
            $keterangan = preg_replace('/[ ]{2,}|[\t]/', ' ', trim($keterangan));
            $keterangan = trim(preg_replace('/\s+/', ' ', $keterangan));

            $state      = 'draft';
            if ($v->No_SSPD) {
                $state  = 'selesai';
            } else {
                if (!$v->No_Nota) {
                    $state = 'diperiksa';
                } else {
                    $state = 'menunggu';
                }
            }

            $gen_sptpd(
                no_sptpd: $v->No_SPT,
                no_skpd: $v->No_Ketetapan,
                no_sspd: $v->No_SSPD,
                tgl_terbit_sptpd: $v->Tgl_SPT,
                tgl_terima: $v->Tgl_SPT,
                jns_usaha_id: '2',
                masa_pajak: date('Y-m-01', strtotime($v->Masa1)),
                tipe_assessment: 'Self',
                tarif: $v->TarifPajak,
                kode_rekening: "$v->Kd_Rek_1.$v->Kd_Rek_2.$v->Kd_Rek_3.$v->Kd_Rek_4.$v->Kd_Rek_5.$v->Kd_Rek_6",
                nomor_nopd: $v->No_Pokok_WP,
                jml_ketetapan: $v->PajakTerhutang,
                ketetapan: $v->PajakTerhutang,
                dasar: $v->DasarPengenaan,
                pembulatan: $v->Pembulatan,
                keterangan: $keterangan,
                state: $state,
                resto_jml_kursi: (string) $v->JmlMeja ?: '0',
                resto_jml_meja: (string) $v->JmlKursi ?: '0',
                resto_jml_pengunjung: (string) $v->JmlPengunjung ?: '0',
            );

            $gen_sptpd_line(
                jns_usaha_id: '2',
                tarif: $v->TarifPajak,
                no_spt: $v->No_SPT,
                jml_ketetapan: $v->DasarPengenaan,
                kode_rekening: "$v->Kd_Rek_1.$v->Kd_Rek_2.$v->Kd_Rek_3.$v->Kd_Rek_4.$v->Kd_Rek_5.$v->Kd_Rek_6",
            );

            $gen_nota(
                no_spt: $v->No_SPT,
                no_referensi: $v->No_Nota,
                jml_ketetapan: $v->PajakTerhutang,
                ketetapan: $v->PajakTerhutang,
                dasar: $v->DasarPengenaan,
                keterangan: $keterangan,
                penetapan_nama: $v->Nm_ttd_Penetapan,
                penetapan_nip: $v->Nip_ttd_Penetapan,
                penetapan_jabatan: $v->Jbt_ttd_Penetapan,
                perhitungan_nama: $v->Nm_ttd_Perhitungan,
                perhitungan_nip: $v->Nip_ttd_Perhitungan,
                perhitungan_jabatan: $v->Jbt_ttd_Perhitungan,
            );

            if ($v->No_SSPD) {
                $gen_billing($v->No_SPT);
            }
        }

        // Hotel
        // $records    = DB::table('dbo.Ta_Kartu_Pajak_Hotel')
        //     ->select(
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Masa1',
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Keterangan',
        //         'dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_1',
        //         'dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_2',
        //         'dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_3',
        //         'dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_4',
        //         'dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_5',
        //         'dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_6',
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hotel.DasarPengenaan, 0) AS DasarPengenaan'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hotel.TarifPajak, 0) AS TarifPajak'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hotel.Pembulatan, 0) AS Pembulatan'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hotel.PajakTerhutang, 0) AS PajakTerhutang'),
        //         'dbo.Ta_Nota.No_Nota',
        //         'dbo.Ta_Nota.Nm_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nip_ttd_Penetapan',
        //         'dbo.Ta_Nota.Jbt_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nm_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Nip_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Jbt_ttd_Perhitungan',
        //         'dbo.Ta_SKPD.No_Ketetapan',
        //         'dbo.Ta_SSPD.No_SSPD'
        //     )
        //     ->join('dbo.Ta_Kartu_Pajak_Pungut', function ($join) {
        //         $join->on('dbo.Ta_Kartu_Pajak_pungut.Tahun', 'dbo.Ta_Kartu_Pajak_Hotel.Tahun');
        //         $join->on('dbo.Ta_Kartu_Pajak_pungut.No_SPT', 'dbo.Ta_Kartu_Pajak_Hotel.No_SPT');
        //     })
        //     ->leftJoin('dbo.Ta_Nota_Rinc', function ($join) {
        //         $join->on('dbo.Ta_Nota_Rinc.Tahun', 'dbo.Ta_Kartu_Pajak_Pungut.Tahun');
        //         $join->on('dbo.Ta_Nota_Rinc.No_SPT', 'dbo.Ta_Kartu_Pajak_Pungut.No_SPT');
        //     })
        //     ->leftJoin('dbo.Ta_Nota', function ($join) {
        //         $join->on('dbo.Ta_Nota.Tahun', 'dbo.Ta_Nota_Rinc.Tahun');
        //         $join->on('dbo.Ta_Nota.No_Nota', 'dbo.Ta_Nota_Rinc.No_Nota');
        //     })
        //     ->leftJoin('dbo.Ta_SKPD', function ($join) {
        //         $join->on('dbo.Ta_SKPD.Tahun', 'dbo.Ta_Nota.Tahun');
        //         $join->on('dbo.Ta_SKPD.No_Nota', 'dbo.Ta_Nota.No_Nota');
        //     })
        //     ->leftJoin('dbo.Ta_SSPD', function ($join) {
        //         // $join->on('dbo.Ta_SSPD.Tahun', 'dbo.Ta_SKPD.Tahun');
        //         // $join->on('dbo.Ta_SSPD.No_Ketetapan', 'dbo.Ta_SKPD.No_Ketetapan');
        //         $join->on('dbo.Ta_SSPD.Tahun', 'dbo.Ta_Kartu_Pajak_Hotel.Tahun');
        //         $join->on('dbo.Ta_SSPD.No_Ketetapan', 'dbo.Ta_Kartu_Pajak_Hotel.No_SPT');
        //     })
        //     ->where('dbo.Ta_Kartu_Pajak_Pungut.Jn_Wajib_Pajak', '=', '1')
        //     ->groupBy(
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Masa1',
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Keterangan',
        //         'dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_1',
        //         'dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_2',
        //         'dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_3',
        //         'dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_4',
        //         'dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_5',
        //         'dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_6',
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hotel.DasarPengenaan, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hotel.TarifPajak, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hotel.Pembulatan, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hotel.PajakTerhutang, 0)'),
        //         'dbo.Ta_Nota.No_Nota',
        //         'dbo.Ta_Nota.Nm_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nip_ttd_Penetapan',
        //         'dbo.Ta_Nota.Jbt_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nm_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Nip_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Jbt_ttd_Perhitungan',
        //         'dbo.Ta_SKPD.No_Ketetapan',
        //         'dbo.Ta_SSPD.No_SSPD'
        //     )
        //     ->get();

        $records    = DB::select("
                        select
                            dbo.Ta_Kartu_Pajak_Pungut.No_SPT,
                            dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT,
                            dbo.Ta_Kartu_Pajak_Pungut.Masa1,
                            dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP,
                            dbo.Ta_Kartu_Pajak_Pungut.Keterangan,
                            dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_1,
                            dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_2,
                            dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_3,
                            dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_4,
                            dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_5,
                            dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_6,
                            COALESCE(dbo.Ta_Kartu_Pajak_Hotel.DasarPengenaan, 0) AS DasarPengenaan,
                            COALESCE(dbo.Ta_Kartu_Pajak_Hotel.TarifPajak, 0) AS TarifPajak,
                            COALESCE(dbo.Ta_Kartu_Pajak_Hotel.Pembulatan, 0) AS Pembulatan,
                            COALESCE(dbo.Ta_Kartu_Pajak_Hotel.PajakTerhutang, 0) AS PajakTerhutang,
                            dbo.Ta_Nota.No_Nota,
                            dbo.Ta_Nota.Nm_ttd_Penetapan,
                            dbo.Ta_Nota.Nip_ttd_Penetapan,
                            dbo.Ta_Nota.Jbt_ttd_Penetapan,
                            dbo.Ta_Nota.Nm_ttd_Perhitungan,
                            dbo.Ta_Nota.Nip_ttd_Perhitungan,
                            dbo.Ta_Nota.Jbt_ttd_Perhitungan,
                            dbo.Ta_SKPD.No_Ketetapan,
                            dbo.Ta_SSPD.No_SSPD
                        from
                            [dbo].[Ta_Kartu_Pajak_Hotel]
                            inner join [dbo].[Ta_Kartu_Pajak_Pungut] on [dbo].[Ta_Kartu_Pajak_pungut].[Tahun] = [dbo].[Ta_Kartu_Pajak_Hotel].[Tahun]
                            and [dbo].[Ta_Kartu_Pajak_pungut].[No_SPT] = [dbo].[Ta_Kartu_Pajak_Hotel].[No_SPT]
                            left join [dbo].[Ta_Nota_Rinc] on [dbo].[Ta_Nota_Rinc].[Tahun] = [dbo].[Ta_Kartu_Pajak_Pungut].[Tahun]
                            and [dbo].[Ta_Nota_Rinc].[No_SPT] = [dbo].[Ta_Kartu_Pajak_Pungut].[No_SPT]
                            left join [dbo].[Ta_Nota] on [dbo].[Ta_Nota].[Tahun] = [dbo].[Ta_Nota_Rinc].[Tahun]
                            and [dbo].[Ta_Nota].[No_Nota] = [dbo].[Ta_Nota_Rinc].[No_Nota]
                            left join [dbo].[Ta_SKPD] on [dbo].[Ta_SKPD].[Tahun] = [dbo].[Ta_Nota].[Tahun]
                            and [dbo].[Ta_SKPD].[No_Nota] = [dbo].[Ta_Nota].[No_Nota]
                            left join [dbo].[Ta_SSPD] on [dbo].[Ta_SSPD].[Tahun] = [dbo].[Ta_Kartu_Pajak_Hotel].[Tahun]
                            and [dbo].[Ta_SSPD].[No_Ketetapan] = [dbo].[Ta_Kartu_Pajak_Hotel].[No_SPT]
                        where
                            [dbo].[Ta_Kartu_Pajak_Pungut].[Jn_Wajib_Pajak] = '1'
                            -- AND [dbo].[Ta_Kartu_Pajak_Pungut].[Tahun] = '2025'
                            AND YEAR([dbo].[Ta_Kartu_Pajak_Pungut].[Masa1]) = '2024'
                        group by
                            dbo.Ta_Kartu_Pajak_Pungut.No_SPT,
                            dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT,
                            dbo.Ta_Kartu_Pajak_Pungut.Masa1,
                            dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP,
                            dbo.Ta_Kartu_Pajak_Pungut.Keterangan,
                            dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_1,
                            dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_2,
                            dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_3,
                            dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_4,
                            dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_5,
                            dbo.Ta_Kartu_Pajak_Hotel.Kd_Rek_6,
                            COALESCE(dbo.Ta_Kartu_Pajak_Hotel.DasarPengenaan, 0),
                            COALESCE(dbo.Ta_Kartu_Pajak_Hotel.TarifPajak, 0),
                            COALESCE(dbo.Ta_Kartu_Pajak_Hotel.Pembulatan, 0),
                            COALESCE(dbo.Ta_Kartu_Pajak_Hotel.PajakTerhutang, 0),
                            dbo.Ta_Nota.No_Nota,
                            dbo.Ta_Nota.Nm_ttd_Penetapan,
                            dbo.Ta_Nota.Nip_ttd_Penetapan,
                            dbo.Ta_Nota.Jbt_ttd_Penetapan,
                            dbo.Ta_Nota.Nm_ttd_Perhitungan,
                            dbo.Ta_Nota.Nip_ttd_Perhitungan,
                            dbo.Ta_Nota.Jbt_ttd_Perhitungan,
                            dbo.Ta_SKPD.No_Ketetapan,
                            dbo.Ta_SSPD.No_SSPD
        ");

        foreach ($records as $v) {
            $keterangan = str_replace("'", "''", $v->Keterangan);
            $keterangan = trim($keterangan);
            $keterangan = preg_replace('/[ ]{2,}|[\t]/', ' ', trim($keterangan));
            $keterangan = trim(preg_replace('/\s+/', ' ', $keterangan));

            $state      = 'draft';
            if ($v->No_SSPD) {
                $state  = 'selesai';
            } else {
                if (!$v->No_Nota) {
                    $state = 'diperiksa';
                } else {
                    $state = 'menunggu';
                }
            }

            $gen_sptpd(
                no_sptpd: $v->No_SPT,
                no_skpd: $v->No_Ketetapan,
                no_sspd: $v->No_SSPD,
                tgl_terbit_sptpd: $v->Tgl_SPT,
                tgl_terima: $v->Tgl_SPT,
                jns_usaha_id: '1',
                masa_pajak: date('Y-m-01', strtotime($v->Masa1)),
                tipe_assessment: 'Self',
                state: $state,
                tarif: $v->TarifPajak,
                kode_rekening: "$v->Kd_Rek_1.$v->Kd_Rek_2.$v->Kd_Rek_3.$v->Kd_Rek_4.$v->Kd_Rek_5.$v->Kd_Rek_6",
                nomor_nopd: $v->No_Pokok_WP,
                jml_ketetapan: $v->PajakTerhutang,
                ketetapan: $v->PajakTerhutang,
                pembulatan: $v->Pembulatan,
                dasar: $v->DasarPengenaan,
                keterangan: $keterangan,
            );

            $gen_sptpd_line(
                jns_usaha_id: '1',
                tarif: $v->TarifPajak,
                no_spt: $v->No_SPT,
                jml_ketetapan: $v->DasarPengenaan,
                kode_rekening: "$v->Kd_Rek_1.$v->Kd_Rek_2.$v->Kd_Rek_3.$v->Kd_Rek_4.$v->Kd_Rek_5.$v->Kd_Rek_6",
            );

            $gen_nota(
                no_spt: $v->No_SPT,
                no_referensi: $v->No_Nota,
                jml_ketetapan: $v->PajakTerhutang,
                ketetapan: $v->PajakTerhutang,
                dasar: $v->DasarPengenaan,
                keterangan: $keterangan,
                penetapan_nama: $v->Nm_ttd_Penetapan,
                penetapan_nip: $v->Nip_ttd_Penetapan,
                penetapan_jabatan: $v->Jbt_ttd_Penetapan,
                perhitungan_nama: $v->Nm_ttd_Perhitungan,
                perhitungan_nip: $v->Nip_ttd_Perhitungan,
                perhitungan_jabatan: $v->Jbt_ttd_Perhitungan,
            );

            if ($v->No_SSPD) {
                $gen_billing($v->No_SPT);
            }
        }

        // Hiburan
        // $records    = DB::table('dbo.Ta_Kartu_Pajak_Hiburan')
        //     ->select(
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Masa1',
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Keterangan',
        //         'dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_1',
        //         'dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_2',
        //         'dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_3',
        //         'dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_4',
        //         'dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_5',
        //         'dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_6',
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.DasarPengenaan, 0) AS DasarPengenaan'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.TarifPajak, 0) AS TarifPajak'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.PajakTerhutang, 0) AS PajakTerhutang'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Pembulatan, 0) AS Pembulatan'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Pertunjukan1, 0) AS Jml_Pertunjukan1'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Pertunjukan2, 0) AS Jml_Pertunjukan2'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Pengunjung1, 0) AS Jml_Pengunjung1'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Pengunjung2, 0) AS Jml_Pengunjung2'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.HTM, 0) AS HTM'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Mesin, 0) AS Jml_Mesin'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.TarifMeja, 0) AS TarifMeja'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.RataKegiatan, 0) AS RataKegiatan'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Ruangan, 0) AS Jml_Ruangan'),
        //         'dbo.Ta_Kartu_Pajak_Hiburan.Karcis_Bebas',
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Karcis_Bebas, 0) AS Jml_Karcis_Beba'),
        //         'dbo.Ta_Nota.No_Nota',
        //         'dbo.Ta_Nota.Nm_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nip_ttd_Penetapan',
        //         'dbo.Ta_Nota.Jbt_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nm_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Nip_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Jbt_ttd_Perhitungan',
        //         'dbo.Ta_SKPD.No_Ketetapan',
        //         'dbo.Ta_SSPD.No_SSPD'
        //     )
        //     ->join('dbo.Ta_Kartu_Pajak_Pungut', function ($join) {
        //         $join->on('dbo.Ta_Kartu_Pajak_pungut.Tahun', 'dbo.Ta_Kartu_Pajak_Hiburan.Tahun');
        //         $join->on('dbo.Ta_Kartu_Pajak_pungut.No_SPT', 'dbo.Ta_Kartu_Pajak_Hiburan.No_SPT');
        //     })
        //     ->leftJoin('dbo.Ta_Nota_Rinc', function ($join) {
        //         $join->on('dbo.Ta_Nota_Rinc.Tahun', 'dbo.Ta_Kartu_Pajak_Pungut.Tahun');
        //         $join->on('dbo.Ta_Nota_Rinc.No_SPT', 'dbo.Ta_Kartu_Pajak_Pungut.No_SPT');
        //     })
        //     ->leftJoin('dbo.Ta_Nota', function ($join) {
        //         $join->on('dbo.Ta_Nota.Tahun', 'dbo.Ta_Nota_Rinc.Tahun');
        //         $join->on('dbo.Ta_Nota.No_Nota', 'dbo.Ta_Nota_Rinc.No_Nota');
        //     })
        //     ->leftJoin('dbo.Ta_SKPD', function ($join) {
        //         $join->on('dbo.Ta_SKPD.Tahun', 'dbo.Ta_Nota.Tahun');
        //         $join->on('dbo.Ta_SKPD.No_Nota', 'dbo.Ta_Nota.No_Nota');
        //     })
        //     ->leftJoin('dbo.Ta_SSPD', function ($join) {
        //         // $join->on('dbo.Ta_SSPD.Tahun', 'dbo.Ta_SKPD.Tahun');
        //         // $join->on('dbo.Ta_SSPD.No_Ketetapan', 'dbo.Ta_SKPD.No_Ketetapan');
        //         $join->on('dbo.Ta_SSPD.Tahun', 'dbo.Ta_Kartu_Pajak_Hiburan.Tahun');
        //         $join->on('dbo.Ta_SSPD.No_Ketetapan', 'dbo.Ta_Kartu_Pajak_Hiburan.No_SPT');
        //     })
        //     ->where('dbo.Ta_Kartu_Pajak_Pungut.Jn_Wajib_Pajak', '=', '1')
        //     ->groupBy(
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Masa1',
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Keterangan',
        //         'dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_1',
        //         'dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_2',
        //         'dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_3',
        //         'dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_4',
        //         'dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_5',
        //         'dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_6',
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.DasarPengenaan, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.TarifPajak, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.PajakTerhutang, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Pembulatan, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Pertunjukan1, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Pertunjukan2, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Pengunjung1, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Pengunjung2, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.HTM, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Mesin, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.TarifMeja, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.RataKegiatan, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Ruangan, 0)'),
        //         'dbo.Ta_Kartu_Pajak_Hiburan.Karcis_Bebas',
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Karcis_Bebas, 0)'),
        //         'dbo.Ta_Nota.No_Nota',
        //         'dbo.Ta_Nota.Nm_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nip_ttd_Penetapan',
        //         'dbo.Ta_Nota.Jbt_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nm_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Nip_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Jbt_ttd_Perhitungan',
        //         'dbo.Ta_SKPD.No_Ketetapan',
        //         'dbo.Ta_SSPD.No_SSPD'
        //     )
        //     ->get();

        $records    = DB::select("
                    select
                        dbo.Ta_Kartu_Pajak_Pungut.No_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Masa1,
                        dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP,
                        dbo.Ta_Kartu_Pajak_Pungut.Keterangan,
                        dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_1,
                        dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_2,
                        dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_3,
                        dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_4,
                        dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_5,
                        dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_6,
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.DasarPengenaan, 0) AS DasarPengenaan,
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.TarifPajak, 0) AS TarifPajak,
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.PajakTerhutang, 0) AS PajakTerhutang,
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Pembulatan, 0) AS Pembulatan,
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Pertunjukan1, 0) AS Jml_Pertunjukan1,
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Pertunjukan2, 0) AS Jml_Pertunjukan2,
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Pengunjung1, 0) AS Jml_Pengunjung1,
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Pengunjung2, 0) AS Jml_Pengunjung2,
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.HTM, 0) AS HTM,
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Mesin, 0) AS Jml_Mesin,
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.TarifMeja, 0) AS TarifMeja,
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.RataKegiatan, 0) AS RataKegiatan,
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Ruangan, 0) AS Jml_Ruangan,
                        dbo.Ta_Kartu_Pajak_Hiburan.Karcis_Bebas,
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Karcis_Bebas, 0) AS Jml_Karcis_Beba,
                        dbo.Ta_Nota.No_Nota,
                        dbo.Ta_Nota.Nm_ttd_Penetapan,
                        dbo.Ta_Nota.Nip_ttd_Penetapan,
                        dbo.Ta_Nota.Jbt_ttd_Penetapan,
                        dbo.Ta_Nota.Nm_ttd_Perhitungan,
                        dbo.Ta_Nota.Nip_ttd_Perhitungan,
                        dbo.Ta_Nota.Jbt_ttd_Perhitungan,
                        dbo.Ta_SKPD.No_Ketetapan,
                        dbo.Ta_SSPD.No_SSPD
                    from
                        [dbo].[Ta_Kartu_Pajak_Hiburan]
                        inner join [dbo].[Ta_Kartu_Pajak_Pungut] on [dbo].[Ta_Kartu_Pajak_pungut].[Tahun] = [dbo].[Ta_Kartu_Pajak_Hiburan].[Tahun]
                        and [dbo].[Ta_Kartu_Pajak_pungut].[No_SPT] = [dbo].[Ta_Kartu_Pajak_Hiburan].[No_SPT]
                        left join [dbo].[Ta_Nota_Rinc] on [dbo].[Ta_Nota_Rinc].[Tahun] = [dbo].[Ta_Kartu_Pajak_Pungut].[Tahun]
                        and [dbo].[Ta_Nota_Rinc].[No_SPT] = [dbo].[Ta_Kartu_Pajak_Pungut].[No_SPT]
                        left join [dbo].[Ta_Nota] on [dbo].[Ta_Nota].[Tahun] = [dbo].[Ta_Nota_Rinc].[Tahun]
                        and [dbo].[Ta_Nota].[No_Nota] = [dbo].[Ta_Nota_Rinc].[No_Nota]
                        left join [dbo].[Ta_SKPD] on [dbo].[Ta_SKPD].[Tahun] = [dbo].[Ta_Nota].[Tahun]
                        and [dbo].[Ta_SKPD].[No_Nota] = [dbo].[Ta_Nota].[No_Nota]
                        left join [dbo].[Ta_SSPD] on [dbo].[Ta_SSPD].[Tahun] = [dbo].[Ta_Kartu_Pajak_Hiburan].[Tahun]
                        and [dbo].[Ta_SSPD].[No_Ketetapan] = [dbo].[Ta_Kartu_Pajak_Hiburan].[No_SPT]
                    where
                        [dbo].[Ta_Kartu_Pajak_Pungut].[Jn_Wajib_Pajak] = '1'
                        -- AND [dbo].[Ta_Kartu_Pajak_Pungut].[Tahun] = '2025'
                        AND YEAR([dbo].[Ta_Kartu_Pajak_Pungut].[Masa1]) = '2024'
                    group by
                        dbo.Ta_Kartu_Pajak_Pungut.No_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Masa1,
                        dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP,
                        dbo.Ta_Kartu_Pajak_Pungut.Keterangan,
                        dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_1,
                        dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_2,
                        dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_3,
                        dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_4,
                        dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_5,
                        dbo.Ta_Kartu_Pajak_Hiburan.Kd_Rek_6,
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.DasarPengenaan, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.TarifPajak, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.PajakTerhutang, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Pembulatan, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Pertunjukan1, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Pertunjukan2, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Pengunjung1, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Pengunjung2, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.HTM, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Mesin, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.TarifMeja, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.RataKegiatan, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Ruangan, 0),
                        dbo.Ta_Kartu_Pajak_Hiburan.Karcis_Bebas,
                        COALESCE(dbo.Ta_Kartu_Pajak_Hiburan.Jml_Karcis_Bebas, 0),
                        dbo.Ta_Nota.No_Nota,
                        dbo.Ta_Nota.Nm_ttd_Penetapan,
                        dbo.Ta_Nota.Nip_ttd_Penetapan,
                        dbo.Ta_Nota.Jbt_ttd_Penetapan,
                        dbo.Ta_Nota.Nm_ttd_Perhitungan,
                        dbo.Ta_Nota.Nip_ttd_Perhitungan,
                        dbo.Ta_Nota.Jbt_ttd_Perhitungan,
                        dbo.Ta_SKPD.No_Ketetapan,
                        dbo.Ta_SSPD.No_SSPD
        ");

        foreach ($records as $v) {
            $keterangan = str_replace("'", "''", $v->Keterangan);
            $keterangan = trim($keterangan);
            $keterangan = preg_replace('/[ ]{2,}|[\t]/', ' ', trim($keterangan));
            $keterangan = trim(preg_replace('/\s+/', ' ', $keterangan));

            $state      = 'draft';
            if ($v->No_SSPD) {
                $state  = 'selesai';
            } else {
                if (!$v->No_Nota) {
                    $state = 'diperiksa';
                } else {
                    $state = 'menunggu';
                }
            }

            $gen_sptpd(
                no_sptpd: $v->No_SPT,
                no_skpd: $v->No_Ketetapan,
                no_sspd: $v->No_SSPD,
                tgl_terbit_sptpd: $v->Tgl_SPT,
                tgl_terima: $v->Tgl_SPT,
                jns_usaha_id: '3',
                masa_pajak: date('Y-m-01', strtotime($v->Masa1)),
                tipe_assessment: 'Self',
                tarif: $v->TarifPajak,
                kode_rekening: "$v->Kd_Rek_1.$v->Kd_Rek_2.$v->Kd_Rek_3.$v->Kd_Rek_4.$v->Kd_Rek_5.$v->Kd_Rek_6",
                nomor_nopd: $v->No_Pokok_WP,
                jml_ketetapan: $v->PajakTerhutang,
                ketetapan: $v->PajakTerhutang,
                dasar: $v->DasarPengenaan,
                pembulatan: $v->Pembulatan,
                keterangan: $keterangan,
                state: $state,
                hiburan_jml_pertunjukan_rata_1: $v->Jml_Pertunjukan1 ?? 0,
                hiburan_jml_pertunjukan_rata_2: $v->Jml_Pertunjukan2 ?? 0,
                hiburan_jml_pengunjung_rata_1: $v->Jml_Pengunjung1 ?? 0,
                hiburan_jml_pengunjung_rata_2: $v->Jml_Pengunjung2 ?? 0,
                hiburan_htm: $v->HTM ?? 0,
                hiburan_jml_mesin: $v->Jml_Mesin ?? 0,
                hiburan_tarif_meja: $v->TarifMeja ?? 0,
                hiburan_rata_kegiatan: $v->RataKegiatan ?? 0,
                hiburan_jml_kamar: $v->Jml_Ruangan ?? 0,
                hiburan_is_free_tiket_tertentu: $v->Karcis_Bebas ? 'true' : 'false',
                hiburan_jml_tiket: $v->Jml_Karcis_Bebas ?? 0,
            );

            $gen_sptpd_line(
                jns_usaha_id: '3',
                tarif: $v->TarifPajak,
                no_spt: $v->No_SPT,
                jml_ketetapan: $v->DasarPengenaan,
                kode_rekening: "$v->Kd_Rek_1.$v->Kd_Rek_2.$v->Kd_Rek_3.$v->Kd_Rek_4.$v->Kd_Rek_5.$v->Kd_Rek_6",
            );

            $gen_nota(
                no_spt: $v->No_SPT,
                no_referensi: $v->No_Nota,
                jml_ketetapan: $v->PajakTerhutang,
                ketetapan: $v->PajakTerhutang,
                dasar: $v->DasarPengenaan,
                keterangan: $keterangan,
                penetapan_nama: $v->Nm_ttd_Penetapan,
                penetapan_nip: $v->Nip_ttd_Penetapan,
                penetapan_jabatan: $v->Jbt_ttd_Penetapan,
                perhitungan_nama: $v->Nm_ttd_Perhitungan,
                perhitungan_nip: $v->Nip_ttd_Perhitungan,
                perhitungan_jabatan: $v->Jbt_ttd_Perhitungan,
            );

            if ($v->No_SSPD) {
                $gen_billing($v->No_SPT);
            }
        }

        // Parkir
        // $records    = DB::table('dbo.Ta_Kartu_Pajak_Parkir')
        //     ->select(
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Masa1',
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Keterangan',
        //         'dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_1',
        //         'dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_2',
        //         'dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_3',
        //         'dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_4',
        //         'dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_5',
        //         'dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_6',
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Parkir.TarifPajak, 0) AS TarifPajak'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Parkir.PajakTerhutang, 0) AS PajakTerhutang'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Parkir.Pembulatan, 0) AS Pembulatan'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Parkir.JumlahKendaraan, 0) AS JumlahKendaraan'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Parkir.TarifParkir, 0) AS TarifParkir'),
        //         'dbo.Ta_Nota.No_Nota',
        //         'dbo.Ta_Nota.Nm_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nip_ttd_Penetapan',
        //         'dbo.Ta_Nota.Jbt_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nm_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Nip_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Jbt_ttd_Perhitungan',
        //         'dbo.Ta_SKPD.No_Ketetapan',
        //         'dbo.Ta_SSPD.No_SSPD'
        //     )
        //     ->join('dbo.Ta_Kartu_Pajak_Pungut', function ($join) {
        //         $join->on('dbo.Ta_Kartu_Pajak_pungut.Tahun', 'dbo.Ta_Kartu_Pajak_Parkir.Tahun');
        //         $join->on('dbo.Ta_Kartu_Pajak_pungut.No_SPT', 'dbo.Ta_Kartu_Pajak_Parkir.No_SPT');
        //     })
        //     ->leftJoin('dbo.Ta_Nota_Rinc', function ($join) {
        //         $join->on('dbo.Ta_Nota_Rinc.Tahun', 'dbo.Ta_Kartu_Pajak_Pungut.Tahun');
        //         $join->on('dbo.Ta_Nota_Rinc.No_SPT', 'dbo.Ta_Kartu_Pajak_Pungut.No_SPT');
        //     })
        //     ->leftJoin('dbo.Ta_Nota', function ($join) {
        //         $join->on('dbo.Ta_Nota.Tahun', 'dbo.Ta_Nota_Rinc.Tahun');
        //         $join->on('dbo.Ta_Nota.No_Nota', 'dbo.Ta_Nota_Rinc.No_Nota');
        //     })
        //     ->leftJoin('dbo.Ta_SKPD', function ($join) {
        //         $join->on('dbo.Ta_SKPD.Tahun', 'dbo.Ta_Nota.Tahun');
        //         $join->on('dbo.Ta_SKPD.No_Nota', 'dbo.Ta_Nota.No_Nota');
        //     })
        //     ->leftJoin('dbo.Ta_SSPD', function ($join) {
        //         // $join->on('dbo.Ta_SSPD.Tahun', 'dbo.Ta_SKPD.Tahun');
        //         // $join->on('dbo.Ta_SSPD.No_Ketetapan', 'dbo.Ta_SKPD.No_Ketetapan');
        //         $join->on('dbo.Ta_SSPD.Tahun', 'dbo.Ta_Kartu_Pajak_Parkir.Tahun');
        //         $join->on('dbo.Ta_SSPD.No_Ketetapan', 'dbo.Ta_Kartu_Pajak_Parkir.No_SPT');
        //     })
        //     ->where('dbo.Ta_Kartu_Pajak_Pungut.Jn_Wajib_Pajak', '=', '1')
        //     ->groupBy(
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Masa1',
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Keterangan',
        //         'dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_1',
        //         'dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_2',
        //         'dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_3',
        //         'dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_4',
        //         'dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_5',
        //         'dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_6',
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Parkir.TarifPajak, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Parkir.PajakTerhutang, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Parkir.Pembulatan, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Parkir.JumlahKendaraan, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Parkir.TarifParkir, 0)'),
        //         'dbo.Ta_Nota.No_Nota',
        //         'dbo.Ta_Nota.Nm_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nip_ttd_Penetapan',
        //         'dbo.Ta_Nota.Jbt_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nm_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Nip_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Jbt_ttd_Perhitungan',
        //         'dbo.Ta_SKPD.No_Ketetapan',
        //         'dbo.Ta_SSPD.No_SSPD'
        //     )
        //     ->get();

        $records    = DB::select("
                select
                    dbo.Ta_Kartu_Pajak_Pungut.No_SPT,
                    dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT,
                    dbo.Ta_Kartu_Pajak_Pungut.Masa1,
                    dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP,
                    dbo.Ta_Kartu_Pajak_Pungut.Keterangan,
                    dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_1,
                    dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_2,
                    dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_3,
                    dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_4,
                    dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_5,
                    dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_6,
                    COALESCE(dbo.Ta_Kartu_Pajak_Parkir.TarifPajak, 0) AS TarifPajak,
                    COALESCE(dbo.Ta_Kartu_Pajak_Parkir.PajakTerhutang, 0) AS PajakTerhutang,
                    COALESCE(dbo.Ta_Kartu_Pajak_Parkir.Pembulatan, 0) AS Pembulatan,
                    COALESCE(dbo.Ta_Kartu_Pajak_Parkir.JumlahKendaraan, 0) AS JumlahKendaraan,
                    COALESCE(dbo.Ta_Kartu_Pajak_Parkir.TarifParkir, 0) AS TarifParkir,
                    dbo.Ta_Nota.No_Nota,
                    dbo.Ta_Nota.Nm_ttd_Penetapan,
                    dbo.Ta_Nota.Nip_ttd_Penetapan,
                    dbo.Ta_Nota.Jbt_ttd_Penetapan,
                    dbo.Ta_Nota.Nm_ttd_Perhitungan,
                    dbo.Ta_Nota.Nip_ttd_Perhitungan,
                    dbo.Ta_Nota.Jbt_ttd_Perhitungan,
                    dbo.Ta_SKPD.No_Ketetapan,
                    dbo.Ta_SSPD.No_SSPD
                from
                    [dbo].[Ta_Kartu_Pajak_Parkir]
                    inner join [dbo].[Ta_Kartu_Pajak_Pungut] on [dbo].[Ta_Kartu_Pajak_pungut].[Tahun] = [dbo].[Ta_Kartu_Pajak_Parkir].[Tahun]
                    and [dbo].[Ta_Kartu_Pajak_pungut].[No_SPT] = [dbo].[Ta_Kartu_Pajak_Parkir].[No_SPT]
                    left join [dbo].[Ta_Nota_Rinc] on [dbo].[Ta_Nota_Rinc].[Tahun] = [dbo].[Ta_Kartu_Pajak_Pungut].[Tahun]
                    and [dbo].[Ta_Nota_Rinc].[No_SPT] = [dbo].[Ta_Kartu_Pajak_Pungut].[No_SPT]
                    left join [dbo].[Ta_Nota] on [dbo].[Ta_Nota].[Tahun] = [dbo].[Ta_Nota_Rinc].[Tahun]
                    and [dbo].[Ta_Nota].[No_Nota] = [dbo].[Ta_Nota_Rinc].[No_Nota]
                    left join [dbo].[Ta_SKPD] on [dbo].[Ta_SKPD].[Tahun] = [dbo].[Ta_Nota].[Tahun]
                    and [dbo].[Ta_SKPD].[No_Nota] = [dbo].[Ta_Nota].[No_Nota]
                    left join [dbo].[Ta_SSPD] on [dbo].[Ta_SSPD].[Tahun] = [dbo].[Ta_Kartu_Pajak_Parkir].[Tahun]
                    and [dbo].[Ta_SSPD].[No_Ketetapan] = [dbo].[Ta_Kartu_Pajak_Parkir].[No_SPT]
                where
                    [dbo].[Ta_Kartu_Pajak_Pungut].[Jn_Wajib_Pajak] = '1'
                    -- AND [dbo].[Ta_Kartu_Pajak_Pungut].[Tahun] = '2025'
                    AND YEAR([dbo].[Ta_Kartu_Pajak_Pungut].[Masa1]) = '2024'
                group by 
                    dbo.Ta_Kartu_Pajak_Pungut.No_SPT,
                    dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT,
                    dbo.Ta_Kartu_Pajak_Pungut.Masa1,
                    dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP,
                    dbo.Ta_Kartu_Pajak_Pungut.Keterangan,
                    dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_1,
                    dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_2,
                    dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_3,
                    dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_4,
                    dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_5,
                    dbo.Ta_Kartu_Pajak_Parkir.Kd_Rek_6,
                    COALESCE(dbo.Ta_Kartu_Pajak_Parkir.TarifPajak, 0),
                    COALESCE(dbo.Ta_Kartu_Pajak_Parkir.PajakTerhutang, 0),
                    COALESCE(dbo.Ta_Kartu_Pajak_Parkir.Pembulatan, 0),
                    COALESCE(dbo.Ta_Kartu_Pajak_Parkir.JumlahKendaraan, 0),
                    COALESCE(dbo.Ta_Kartu_Pajak_Parkir.TarifParkir, 0),
                    dbo.Ta_Nota.No_Nota,
                    dbo.Ta_Nota.Nm_ttd_Penetapan,
                    dbo.Ta_Nota.Nip_ttd_Penetapan,
                    dbo.Ta_Nota.Jbt_ttd_Penetapan,
                    dbo.Ta_Nota.Nm_ttd_Perhitungan,
                    dbo.Ta_Nota.Nip_ttd_Perhitungan,
                    dbo.Ta_Nota.Jbt_ttd_Perhitungan,
                    dbo.Ta_SKPD.No_Ketetapan,
                    dbo.Ta_SSPD.No_SSPD
        ");

        foreach ($records as $v) {
            $keterangan = str_replace("'", "''", $v->Keterangan);
            $keterangan = trim($keterangan);
            $keterangan = preg_replace('/[ ]{2,}|[\t]/', ' ', trim($keterangan));
            $keterangan = trim(preg_replace('/\s+/', ' ', $keterangan));

            $state      = 'draft';
            if ($v->No_SSPD) {
                $state  = 'selesai';
            } else {
                if (!$v->No_Nota) {
                    $state = 'diperiksa';
                } else {
                    $state = 'menunggu';
                }
            }

            $gen_sptpd(
                no_sptpd: $v->No_SPT,
                no_skpd: $v->No_Ketetapan,
                no_sspd: $v->No_SSPD,
                tgl_terbit_sptpd: $v->Tgl_SPT,
                tgl_terima: $v->Tgl_SPT,
                jns_usaha_id: '7',
                masa_pajak: date('Y-m-01', strtotime($v->Masa1)),
                tipe_assessment: 'Self',
                tarif: $v->TarifPajak,
                kode_rekening: "$v->Kd_Rek_1.$v->Kd_Rek_2.$v->Kd_Rek_3.$v->Kd_Rek_4.$v->Kd_Rek_5.$v->Kd_Rek_6",
                nomor_nopd: $v->No_Pokok_WP,
                jml_ketetapan: $v->PajakTerhutang,
                ketetapan: $v->PajakTerhutang,
                state: $state,
                dasar: $v->JumlahKendaraan * $v->TarifParkir,
                pembulatan: $v->Pembulatan,
                keterangan: $keterangan,
                parkir_jml_kendaraan: $v->JumlahKendaraan,
                parkir_tarif: $v->TarifParkir
            );

            $gen_sptpd_line(
                jns_usaha_id: '7',
                tarif: $v->TarifPajak,
                parkir_jml_kendaraan: $v->JumlahKendaraan,
                parkir_tarif: $v->TarifParkir,
                no_spt: $v->No_SPT,
                jml_ketetapan: $v->JumlahKendaraan * $v->TarifParkir,
                kode_rekening: "$v->Kd_Rek_1.$v->Kd_Rek_2.$v->Kd_Rek_3.$v->Kd_Rek_4.$v->Kd_Rek_5.$v->Kd_Rek_6",
            );

            $gen_nota(
                no_spt: $v->No_SPT,
                no_referensi: $v->No_Nota,
                jml_ketetapan: $v->PajakTerhutang,
                ketetapan: $v->PajakTerhutang,
                dasar: $v->JumlahKendaraan * $v->TarifParkir,
                keterangan: $keterangan,
                penetapan_nama: $v->Nm_ttd_Penetapan,
                penetapan_nip: $v->Nip_ttd_Penetapan,
                penetapan_jabatan: $v->Jbt_ttd_Penetapan,
                perhitungan_nama: $v->Nm_ttd_Perhitungan,
                perhitungan_nip: $v->Nip_ttd_Perhitungan,
                perhitungan_jabatan: $v->Jbt_ttd_Perhitungan,
            );

            if ($v->JumlahKendaraan * $v->TarifParkir > 0) {
                $gen_billing($v->No_SPT);
            }
        }

        // $records    = DB::select("
        //     select 
        //         *
        //     FROM 
        //         [dbo].[Ta_Kartu_Pajak_Pungut]
        //     where
        //         [dbo].[Ta_Kartu_Pajak_Pungut].[Jn_Wajib_Pajak] = '1'
        //         AND [dbo].[Ta_Kartu_Pajak_Pungut].[Tahun] = '2025'
        //         AND [dbo].[Ta_Kartu_Pajak_Pungut].[Jn_Pajak] = '7'
        // ");

        // foreach ($records as $v) {
        //     $total      = 0;
        //     $dasar      = 0;
        //     $parkirs    = DB::select("
        //         SELECT 
        //             * 
        //         FROM
        //             [dbo].[Ta_Kartu_Pajak_Parkir]
        //         WHERE
        //             [dbo].[Ta_Kartu_Pajak_Parkir].[No_SPT] = '$v->No_SPT'
        //             AND [dbo].[Ta_Kartu_Pajak_Parkir].[Tahun] = '2025'
        //     ");

        //     $sspd   =  DB::select("
        //         SELECT 
        //             *  
        //         FROM
        //             [dbo].[Ta_SSPD]
        //         WHERE
        //             [dbo].[Ta_SSPD].[No_Ketetapan] = '$v->No_SPT'
        //             AND [dbo].[Ta_SSPD].[Tahun] = '2025'
        //     ");

        //     foreach ($parkirs as $parkir) {
        //         $total += $parkir->PajakTerhutang;
        //         $dasar += $parkir->JumlahKendaraan * $parkir->TarifParkir;
        //     }

        //     $state      = 'draft';
        //     if ($sspd) {
        //         $state  = 'selesai';
        //     } else {
        //         // if (!$nota) {
        //         //     $state = 'diperiksa';
        //         // } else {
        //         $state = 'menunggu';
        //         // }
        //     }

        //     $keterangan = str_replace("'", "''", $v->Keterangan);
        //     $keterangan = trim($keterangan);
        //     $keterangan = preg_replace('/[ ]{2,}|[\t]/', ' ', trim($keterangan));
        //     $keterangan = trim(preg_replace('/\s+/', ' ', $keterangan));

        //     $gen_sptpd(
        //         no_sptpd: $v->No_SPT,
        //         no_skpd: null,
        //         no_sspd: $sspd[0]->No_SSPD ?? null,
        //         tgl_terbit_sptpd: $sspd->Tgl_SSPD ?? null,
        //         tgl_terima: $v->Tgl_SPT,
        //         jns_usaha_id: '7',
        //         masa_pajak: date('Y-m-01', strtotime($v->Masa1)),
        //         tipe_assessment: 'Self',
        //         tarif: 10,
        //         kode_rekening: null,
        //         nomor_nopd: $v->No_Pokok_WP,
        //         jml_ketetapan: $total,
        //         ketetapan: $total,
        //         dasar: $dasar,
        //         pembulatan: 0,
        //         keterangan: $keterangan,
        //         state: $state,
        //     );
        //     $gen_nota(
        //         no_spt: $v->No_SPT,
        //         no_referensi: null,
        //         jml_ketetapan: $total,
        //         ketetapan: $total,
        //         dasar: $dasar,
        //         keterangan: $keterangan,
        //     );

        //     foreach ($parkirs as $parkir) {
        //         $gen_sptpd_line(
        //             jns_usaha_id: '7',
        //             tarif: $parkir->TarifPajak,
        //             no_spt: $parkir->No_SPT,
        //             jml_ketetapan: $parkir->PajakTerhutang,
        //             kode_rekening: "$parkir->Kd_Rek_1.$parkir->Kd_Rek_2.$parkir->Kd_Rek_3.$parkir->Kd_Rek_4.$parkir->Kd_Rek_5.$parkir->Kd_Rek_6",
        //         );
        //     }

        //     if ($sspd) {
        //         $gen_billing($v->No_SPT);
        //     }

        //     // foreach ($parkirs as $parkir) {
        //     //     $sspd   = DB::select("
        //     //         SELECT 
        //     //             Ta_SSPD.No_SSPD 
        //     //         FROM
        //     //             Ta_SSPD
        //     //         LEFT JOIN
        //     //             Ta_SSPD_Rinc ON Ta_SSPD_Rinc.No_SSPD = Ta_SSPD.No_SSPD
        //     //         WHERE 
        //     //             Ta_SSPD.No_Ketetapan = '$parkir->No_SPT' AND Ta_SSPD_Rinc = '$parkir->PajakTerhutang'
        //     //             AND [dbo].[Ta_Kartu_Pajak_Pungut].[Tahun] = '2025'
        //     //     ");
        //     // }
        // }

        // Reklame
        // $records    = DB::table('dbo.Ta_Kartu_Pajak_Reklame')
        //     ->select(
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Masa1',
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Keterangan',
        //         'dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_1',
        //         'dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_2',
        //         'dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_3',
        //         'dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_4',
        //         'dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_5',
        //         'dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_6',
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Reklame.DasarPengenaan, 0) AS DasarPengenaan'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Reklame.TarifPajak, 0) AS TarifPajak'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Reklame.PajakTerhutang, 0) AS PajakTerhutang'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Reklame.Pembulatan, 0) AS Pembulatan'),
        //         'dbo.Ta_Kartu_Pajak_Reklame.Judul',
        //         'dbo.Ta_Kartu_Pajak_Reklame.Periode1',
        //         'dbo.Ta_Kartu_Pajak_Reklame.Periode2',
        //         'dbo.Ta_Kartu_Pajak_Reklame.Panjang',
        //         'dbo.Ta_Kartu_Pajak_Reklame.Lebar',
        //         'dbo.Ta_Kartu_Pajak_Reklame.Jumlah',
        //         'dbo.Ta_Kartu_Pajak_Reklame.NilaiJual',
        //         'dbo.Ta_Nota.No_Nota',
        //         'dbo.Ta_Nota.Nm_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nip_ttd_Penetapan',
        //         'dbo.Ta_Nota.Jbt_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nm_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Nip_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Jbt_ttd_Perhitungan',
        //         'dbo.Ta_SKPD.No_Ketetapan',
        //         'dbo.Ta_SSPD.No_SSPD'
        //     )
        //     ->join('dbo.Ta_Kartu_Pajak_Pungut', function ($join) {
        //         $join->on('dbo.Ta_Kartu_Pajak_pungut.Tahun', 'dbo.Ta_Kartu_Pajak_Reklame.Tahun');
        //         $join->on('dbo.Ta_Kartu_Pajak_pungut.No_SPT', 'dbo.Ta_Kartu_Pajak_Reklame.No_SPT');
        //     })
        //     ->leftJoin('dbo.Ta_Nota_Rinc', function ($join) {
        //         $join->on('dbo.Ta_Nota_Rinc.Tahun', 'dbo.Ta_Kartu_Pajak_Pungut.Tahun');
        //         $join->on('dbo.Ta_Nota_Rinc.No_SPT', 'dbo.Ta_Kartu_Pajak_Pungut.No_SPT');
        //     })
        //     ->leftJoin('dbo.Ta_Nota', function ($join) {
        //         $join->on('dbo.Ta_Nota.Tahun', 'dbo.Ta_Nota_Rinc.Tahun');
        //         $join->on('dbo.Ta_Nota.No_Nota', 'dbo.Ta_Nota_Rinc.No_Nota');
        //     })
        //     ->leftJoin('dbo.Ta_SKPD', function ($join) {
        //         $join->on('dbo.Ta_SKPD.Tahun', 'dbo.Ta_Nota.Tahun');
        //         $join->on('dbo.Ta_SKPD.No_Nota', 'dbo.Ta_Nota.No_Nota');
        //     })
        //     ->leftJoin('dbo.Ta_SSPD', function ($join) {
        //         // $join->on('dbo.Ta_SSPD.Tahun', 'dbo.Ta_SKPD.Tahun');
        //         // $join->on('dbo.Ta_SSPD.No_Ketetapan', 'dbo.Ta_SKPD.No_Ketetapan');
        //         $join->on('dbo.Ta_SSPD.Tahun', 'dbo.Ta_Kartu_Pajak_Reklame.Tahun');
        //         $join->on('dbo.Ta_SSPD.No_Ketetapan', 'dbo.Ta_Kartu_Pajak_Reklame.No_SPT');
        //     })
        //     ->where('dbo.Ta_Kartu_Pajak_Pungut.Jn_Wajib_Pajak', '=', '1')
        //     ->groupBy(
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Masa1',
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Keterangan',
        //         'dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_1',
        //         'dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_2',
        //         'dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_3',
        //         'dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_4',
        //         'dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_5',
        //         'dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_6',
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Reklame.DasarPengenaan, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Reklame.TarifPajak, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Reklame.PajakTerhutang, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Reklame.Pembulatan, 0)'),
        //         'dbo.Ta_Kartu_Pajak_Reklame.Judul',
        //         'dbo.Ta_Kartu_Pajak_Reklame.Periode1',
        //         'dbo.Ta_Kartu_Pajak_Reklame.Periode2',
        //         'dbo.Ta_Kartu_Pajak_Reklame.Panjang',
        //         'dbo.Ta_Kartu_Pajak_Reklame.Lebar',
        //         'dbo.Ta_Kartu_Pajak_Reklame.Jumlah',
        //         'dbo.Ta_Kartu_Pajak_Reklame.NilaiJual',
        //         'dbo.Ta_Nota.No_Nota',
        //         'dbo.Ta_Nota.Nm_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nip_ttd_Penetapan',
        //         'dbo.Ta_Nota.Jbt_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nm_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Nip_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Jbt_ttd_Perhitungan',
        //         'dbo.Ta_SKPD.No_Ketetapan',
        //         'dbo.Ta_SSPD.No_SSPD'
        //     )
        //     ->get();

        $records    = DB::select("
                    select
                        dbo.Ta_Kartu_Pajak_Pungut.No_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Masa1,
                        dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP,
                        dbo.Ta_Kartu_Pajak_Pungut.Keterangan,
                        dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_1,
                        dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_2,
                        dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_3,
                        dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_4,
                        dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_5,
                        dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_6,
                        COALESCE(dbo.Ta_Kartu_Pajak_Reklame.DasarPengenaan, 0) AS DasarPengenaan,
                        COALESCE(dbo.Ta_Kartu_Pajak_Reklame.TarifPajak, 0) AS TarifPajak,
                        COALESCE(dbo.Ta_Kartu_Pajak_Reklame.PajakTerhutang, 0) AS PajakTerhutang,
                        COALESCE(dbo.Ta_Kartu_Pajak_Reklame.Pembulatan, 0) AS Pembulatan,
                        dbo.Ta_Kartu_Pajak_Reklame.Judul,
                        dbo.Ta_Kartu_Pajak_Reklame.Periode1,
                        dbo.Ta_Kartu_Pajak_Reklame.Periode2,
                        dbo.Ta_Kartu_Pajak_Reklame.Panjang,
                        dbo.Ta_Kartu_Pajak_Reklame.Lebar,
                        dbo.Ta_Kartu_Pajak_Reklame.Jumlah,
                        dbo.Ta_Kartu_Pajak_Reklame.NilaiJual,
                        dbo.Ta_Nota.No_Nota,
                        dbo.Ta_Nota.Nm_ttd_Penetapan,
                        dbo.Ta_Nota.Nip_ttd_Penetapan,
                        dbo.Ta_Nota.Jbt_ttd_Penetapan,
                        dbo.Ta_Nota.Nm_ttd_Perhitungan,
                        dbo.Ta_Nota.Nip_ttd_Perhitungan,
                        dbo.Ta_Nota.Jbt_ttd_Perhitungan,
                        dbo.Ta_SKPD.No_Ketetapan,
                        dbo.Ta_SSPD.No_SSPD
                    from
                        [dbo].[Ta_Kartu_Pajak_Reklame]
                        inner join [dbo].[Ta_Kartu_Pajak_Pungut] on [dbo].[Ta_Kartu_Pajak_pungut].[Tahun] = [dbo].[Ta_Kartu_Pajak_Reklame].[Tahun]
                        and [dbo].[Ta_Kartu_Pajak_pungut].[No_SPT] = [dbo].[Ta_Kartu_Pajak_Reklame].[No_SPT]
                        left join [dbo].[Ta_Nota_Rinc] on [dbo].[Ta_Nota_Rinc].[Tahun] = [dbo].[Ta_Kartu_Pajak_Pungut].[Tahun]
                        and [dbo].[Ta_Nota_Rinc].[No_SPT] = [dbo].[Ta_Kartu_Pajak_Pungut].[No_SPT]
                        left join [dbo].[Ta_Nota] on [dbo].[Ta_Nota].[Tahun] = [dbo].[Ta_Nota_Rinc].[Tahun]
                        and [dbo].[Ta_Nota].[No_Nota] = [dbo].[Ta_Nota_Rinc].[No_Nota]
                        left join [dbo].[Ta_SKPD] on [dbo].[Ta_SKPD].[Tahun] = [dbo].[Ta_Nota].[Tahun]
                        and [dbo].[Ta_SKPD].[No_Nota] = [dbo].[Ta_Nota].[No_Nota]
                        left join [dbo].[Ta_SSPD] on [dbo].[Ta_SSPD].[Tahun] = [dbo].[Ta_Kartu_Pajak_Reklame].[Tahun]
                        and [dbo].[Ta_SSPD].[No_Ketetapan] = [dbo].[Ta_Kartu_Pajak_Reklame].[No_SPT]
                    where
                        [dbo].[Ta_Kartu_Pajak_Pungut].[Jn_Wajib_Pajak] = '1'
                        -- AND [dbo].[Ta_Kartu_Pajak_Pungut].[Tahun] = '2025'
                        AND YEAR([dbo].[Ta_Kartu_Pajak_Pungut].[Masa1]) = '2024'
                    group by 
                        dbo.Ta_Kartu_Pajak_Pungut.No_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Masa1,
                        dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP,
                        dbo.Ta_Kartu_Pajak_Pungut.Keterangan,
                        dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_1,
                        dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_2,
                        dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_3,
                        dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_4,
                        dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_5,
                        dbo.Ta_Kartu_Pajak_Reklame.Kd_Rek_6,
                        COALESCE(dbo.Ta_Kartu_Pajak_Reklame.DasarPengenaan, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Reklame.TarifPajak, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Reklame.PajakTerhutang, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Reklame.Pembulatan, 0),
                        dbo.Ta_Kartu_Pajak_Reklame.Judul,
                        dbo.Ta_Kartu_Pajak_Reklame.Periode1,
                        dbo.Ta_Kartu_Pajak_Reklame.Periode2,
                        dbo.Ta_Kartu_Pajak_Reklame.Panjang,
                        dbo.Ta_Kartu_Pajak_Reklame.Lebar,
                        dbo.Ta_Kartu_Pajak_Reklame.Jumlah,
                        dbo.Ta_Kartu_Pajak_Reklame.NilaiJual,
                        dbo.Ta_Nota.No_Nota,
                        dbo.Ta_Nota.Nm_ttd_Penetapan,
                        dbo.Ta_Nota.Nip_ttd_Penetapan,
                        dbo.Ta_Nota.Jbt_ttd_Penetapan,
                        dbo.Ta_Nota.Nm_ttd_Perhitungan,
                        dbo.Ta_Nota.Nip_ttd_Perhitungan,
                        dbo.Ta_Nota.Jbt_ttd_Perhitungan,
                        dbo.Ta_SKPD.No_Ketetapan,
                        dbo.Ta_SSPD.No_SSPD
        ");

        foreach ($records as $v) {
            $keterangan = str_replace("'", "''", $v->Keterangan);
            $keterangan = trim($keterangan);
            $keterangan = preg_replace('/[ ]{2,}|[\t]/', ' ', trim($keterangan));
            $keterangan = trim(preg_replace('/\s+/', ' ', $keterangan));

            $state      = 'draft';
            if ($v->No_SSPD) {
                $state  = 'selesai';
            } else {
                if (!$v->No_Nota) {
                    $state = 'diperiksa';
                } else {
                    $state = 'menunggu';
                }
            }

            $gen_sptpd(
                no_sptpd: $v->No_SPT,
                no_skpd: $v->No_Ketetapan,
                no_sspd: $v->No_SSPD,
                tgl_terbit_sptpd: $v->Tgl_SPT,
                tgl_terima: $v->Tgl_SPT,
                jns_usaha_id: '4',
                masa_pajak: date('Y-m-01', strtotime($v->Masa1)),
                tipe_assessment: 'Official',
                tarif: $v->TarifPajak,
                state: $state,
                kode_rekening: "$v->Kd_Rek_1.$v->Kd_Rek_2.$v->Kd_Rek_3.$v->Kd_Rek_4.$v->Kd_Rek_5.$v->Kd_Rek_6",
                nomor_nopd: $v->No_Pokok_WP,
                jml_ketetapan: $v->PajakTerhutang,
                ketetapan: $v->PajakTerhutang,
                dasar: $v->DasarPengenaan,
                pembulatan: $v->Pembulatan,
                keterangan: $keterangan,
                rek_start_date: $v->Periode1,
                rek_end_date: $v->Periode2,
                rek_judul: $v->Judul,
                rek_luas: $v->Panjang * $v->Lebar,
                rek_jumlah: $v->Jumlah,
                rek_harga: $v->NilaiJual,
            );

            $gen_sptpd_line(
                jns_usaha_id: '4',
                tarif: $v->TarifPajak,
                no_spt: $v->No_SPT,
                jml_ketetapan: $v->DasarPengenaan,
                kode_rekening: "$v->Kd_Rek_1.$v->Kd_Rek_2.$v->Kd_Rek_3.$v->Kd_Rek_4.$v->Kd_Rek_5.$v->Kd_Rek_6",
            );

            $gen_nota(
                no_spt: $v->No_SPT,
                no_referensi: $v->No_Nota,
                jml_ketetapan: $v->PajakTerhutang,
                ketetapan: $v->PajakTerhutang,
                dasar: $v->DasarPengenaan,
                keterangan: $keterangan,
                penetapan_nama: $v->Nm_ttd_Penetapan,
                penetapan_nip: $v->Nip_ttd_Penetapan,
                penetapan_jabatan: $v->Jbt_ttd_Penetapan,
                perhitungan_nama: $v->Nm_ttd_Perhitungan,
                perhitungan_nip: $v->Nip_ttd_Perhitungan,
                perhitungan_jabatan: $v->Jbt_ttd_Perhitungan,
            );

            if ($v->No_SSPD) {
                $gen_billing($v->No_SPT);
            }
        }

        // Air Tanah
        // $records    = DB::table('dbo.Ta_Kartu_Pajak_Air')
        //     ->select(
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Masa1',
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Keterangan',
        //         'dbo.Ta_Kartu_Pajak_Air.Kd_Rek_1',
        //         'dbo.Ta_Kartu_Pajak_Air.Kd_Rek_2',
        //         'dbo.Ta_Kartu_Pajak_Air.Kd_Rek_3',
        //         'dbo.Ta_Kartu_Pajak_Air.Kd_Rek_4',
        //         'dbo.Ta_Kartu_Pajak_Air.Kd_Rek_5',
        //         'dbo.Ta_Kartu_Pajak_Air.Kd_Rek_6',
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Air.NPA, 0) AS NPA'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Air.TarifPajak, 0) AS TarifPajak'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Air.PajakTerhutang, 0) AS PajakTerhutang'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Air.Volume, 0) AS Volume'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Air.NPA, 0) AS NPA'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Air.Pembulatan, 0) AS Pembulatan'),
        //         'dbo.Ta_Kartu_Pajak_Air.Lokasi',
        //         'dbo.Ta_Nota.No_Nota',
        //         'dbo.Ta_Nota.Nm_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nip_ttd_Penetapan',
        //         'dbo.Ta_Nota.Jbt_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nm_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Nip_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Jbt_ttd_Perhitungan',
        //         'dbo.Ta_SKPD.No_Ketetapan',
        //         'dbo.Ta_SSPD.No_SSPD'
        //     )
        //     ->join('dbo.Ta_Kartu_Pajak_Pungut', function ($join) {
        //         $join->on('dbo.Ta_Kartu_Pajak_pungut.Tahun', 'dbo.Ta_Kartu_Pajak_Air.Tahun');
        //         $join->on('dbo.Ta_Kartu_Pajak_pungut.No_SPT', 'dbo.Ta_Kartu_Pajak_Air.No_SPT');
        //     })
        //     ->leftJoin('dbo.Ta_Nota_Rinc', function ($join) {
        //         $join->on('dbo.Ta_Nota_Rinc.Tahun', 'dbo.Ta_Kartu_Pajak_Pungut.Tahun');
        //         $join->on('dbo.Ta_Nota_Rinc.No_SPT', 'dbo.Ta_Kartu_Pajak_Pungut.No_SPT');
        //     })
        //     ->leftJoin('dbo.Ta_Nota', function ($join) {
        //         $join->on('dbo.Ta_Nota.Tahun', 'dbo.Ta_Nota_Rinc.Tahun');
        //         $join->on('dbo.Ta_Nota.No_Nota', 'dbo.Ta_Nota_Rinc.No_Nota');
        //     })
        //     ->leftJoin('dbo.Ta_SKPD', function ($join) {
        //         $join->on('dbo.Ta_SKPD.Tahun', 'dbo.Ta_Nota.Tahun');
        //         $join->on('dbo.Ta_SKPD.No_Nota', 'dbo.Ta_Nota.No_Nota');
        //     })
        //     ->leftJoin('dbo.Ta_SSPD', function ($join) {
        //         // $join->on('dbo.Ta_SSPD.Tahun', 'dbo.Ta_SKPD.Tahun');
        //         // $join->on('dbo.Ta_SSPD.No_Ketetapan', 'dbo.Ta_SKPD.No_Ketetapan');
        //         $join->on('dbo.Ta_SSPD.Tahun', 'dbo.Ta_Kartu_Pajak_Air.Tahun');
        //         $join->on('dbo.Ta_SSPD.No_Ketetapan', 'dbo.Ta_Kartu_Pajak_Air.No_SPT');
        //     })
        //     ->where('dbo.Ta_Kartu_Pajak_Pungut.Jn_Wajib_Pajak', '=', '1')
        //     ->groupBy(
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Masa1',
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Keterangan',
        //         'dbo.Ta_Kartu_Pajak_Air.Kd_Rek_1',
        //         'dbo.Ta_Kartu_Pajak_Air.Kd_Rek_2',
        //         'dbo.Ta_Kartu_Pajak_Air.Kd_Rek_3',
        //         'dbo.Ta_Kartu_Pajak_Air.Kd_Rek_4',
        //         'dbo.Ta_Kartu_Pajak_Air.Kd_Rek_5',
        //         'dbo.Ta_Kartu_Pajak_Air.Kd_Rek_6',
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Air.NPA, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Air.TarifPajak, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Air.PajakTerhutang, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Air.Volume, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Air.NPA, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Air.Pembulatan, 0)'),
        //         'dbo.Ta_Kartu_Pajak_Air.Lokasi',
        //         'dbo.Ta_Nota.No_Nota',
        //         'dbo.Ta_Nota.Nm_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nip_ttd_Penetapan',
        //         'dbo.Ta_Nota.Jbt_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nm_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Nip_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Jbt_ttd_Perhitungan',
        //         'dbo.Ta_SKPD.No_Ketetapan',
        //         'dbo.Ta_SSPD.No_SSPD'
        //     )
        //     ->get();

        $records    = DB::select("
                    select
                        dbo.Ta_Kartu_Pajak_Pungut.No_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Masa1,
                        dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP,
                        dbo.Ta_Kartu_Pajak_Pungut.Keterangan,
                        dbo.Ta_Kartu_Pajak_Air.Kd_Rek_1,
                        dbo.Ta_Kartu_Pajak_Air.Kd_Rek_2,
                        dbo.Ta_Kartu_Pajak_Air.Kd_Rek_3,
                        dbo.Ta_Kartu_Pajak_Air.Kd_Rek_4,
                        dbo.Ta_Kartu_Pajak_Air.Kd_Rek_5,
                        dbo.Ta_Kartu_Pajak_Air.Kd_Rek_6,
                        COALESCE(dbo.Ta_Kartu_Pajak_Air.NPA, 0) AS NPA,
                        COALESCE(dbo.Ta_Kartu_Pajak_Air.TarifPajak, 0) AS TarifPajak,
                        COALESCE(dbo.Ta_Kartu_Pajak_Air.PajakTerhutang, 0) AS PajakTerhutang,
                        COALESCE(dbo.Ta_Kartu_Pajak_Air.Volume, 0) AS Volume,
                        COALESCE(dbo.Ta_Kartu_Pajak_Air.Pembulatan, 0) AS Pembulatan,
                        dbo.Ta_Kartu_Pajak_Air.Lokasi,
                        dbo.Ta_Nota.No_Nota,
                        dbo.Ta_Nota.Nm_ttd_Penetapan,
                        dbo.Ta_Nota.Nip_ttd_Penetapan,
                        dbo.Ta_Nota.Jbt_ttd_Penetapan,
                        dbo.Ta_Nota.Nm_ttd_Perhitungan,
                        dbo.Ta_Nota.Nip_ttd_Perhitungan,
                        dbo.Ta_Nota.Jbt_ttd_Perhitungan,
                        dbo.Ta_SKPD.No_Ketetapan,
                        dbo.Ta_SSPD.No_SSPD
                    from
                        [dbo].[Ta_Kartu_Pajak_Air]
                        inner join [dbo].[Ta_Kartu_Pajak_Pungut] on [dbo].[Ta_Kartu_Pajak_pungut].[Tahun] = [dbo].[Ta_Kartu_Pajak_Air].[Tahun]
                        and [dbo].[Ta_Kartu_Pajak_pungut].[No_SPT] = [dbo].[Ta_Kartu_Pajak_Air].[No_SPT]
                        left join [dbo].[Ta_Nota_Rinc] on [dbo].[Ta_Nota_Rinc].[Tahun] = [dbo].[Ta_Kartu_Pajak_Pungut].[Tahun]
                        and [dbo].[Ta_Nota_Rinc].[No_SPT] = [dbo].[Ta_Kartu_Pajak_Pungut].[No_SPT]
                        left join [dbo].[Ta_Nota] on [dbo].[Ta_Nota].[Tahun] = [dbo].[Ta_Nota_Rinc].[Tahun]
                        and [dbo].[Ta_Nota].[No_Nota] = [dbo].[Ta_Nota_Rinc].[No_Nota]
                        left join [dbo].[Ta_SKPD] on [dbo].[Ta_SKPD].[Tahun] = [dbo].[Ta_Nota].[Tahun]
                        and [dbo].[Ta_SKPD].[No_Nota] = [dbo].[Ta_Nota].[No_Nota]
                        left join [dbo].[Ta_SSPD] on [dbo].[Ta_SSPD].[Tahun] = [dbo].[Ta_Kartu_Pajak_Air].[Tahun]
                        and [dbo].[Ta_SSPD].[No_Ketetapan] = [dbo].[Ta_Kartu_Pajak_Air].[No_SPT]
                    where
                        [dbo].[Ta_Kartu_Pajak_Pungut].[Jn_Wajib_Pajak] = '1'
                        -- AND [dbo].[Ta_Kartu_Pajak_Pungut].[Tahun] = '2025'
                        AND YEAR([dbo].[Ta_Kartu_Pajak_Pungut].[Masa1]) = '2024'
                    group by
                        dbo.Ta_Kartu_Pajak_Pungut.No_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Masa1,
                        dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP,
                        dbo.Ta_Kartu_Pajak_Pungut.Keterangan,
                        dbo.Ta_Kartu_Pajak_Air.Kd_Rek_1,
                        dbo.Ta_Kartu_Pajak_Air.Kd_Rek_2,
                        dbo.Ta_Kartu_Pajak_Air.Kd_Rek_3,
                        dbo.Ta_Kartu_Pajak_Air.Kd_Rek_4,
                        dbo.Ta_Kartu_Pajak_Air.Kd_Rek_5,
                        dbo.Ta_Kartu_Pajak_Air.Kd_Rek_6,
                        COALESCE(dbo.Ta_Kartu_Pajak_Air.NPA, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Air.TarifPajak, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Air.PajakTerhutang, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Air.Volume, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Air.Pembulatan, 0),
                        dbo.Ta_Kartu_Pajak_Air.Lokasi,
                        dbo.Ta_Nota.No_Nota,
                        dbo.Ta_Nota.Nm_ttd_Penetapan,
                        dbo.Ta_Nota.Nip_ttd_Penetapan,
                        dbo.Ta_Nota.Jbt_ttd_Penetapan,
                        dbo.Ta_Nota.Nm_ttd_Perhitungan,
                        dbo.Ta_Nota.Nip_ttd_Perhitungan,
                        dbo.Ta_Nota.Jbt_ttd_Perhitungan,
                        dbo.Ta_SKPD.No_Ketetapan,
                        dbo.Ta_SSPD.No_SSPD
        ");

        foreach ($records as $v) {
            $keterangan = str_replace("'", "''", $v->Keterangan);
            $keterangan = trim($keterangan);
            $keterangan = preg_replace('/[ ]{2,}|[\t]/', ' ', trim($keterangan));
            $keterangan = trim(preg_replace('/\s+/', ' ', $keterangan));

            $state      = 'draft';
            if ($v->No_SSPD) {
                $state  = 'selesai';
            } else {
                if (!$v->No_Nota) {
                    $state = 'diperiksa';
                } else {
                    $state = 'menunggu';
                }
            }

            $gen_sptpd(
                no_sptpd: $v->No_SPT,
                no_skpd: $v->No_Ketetapan,
                no_sspd: $v->No_SSPD,
                tgl_terbit_sptpd: $v->Tgl_SPT,
                tgl_terima: $v->Tgl_SPT,
                jns_usaha_id: '8',
                masa_pajak: date('Y-m-01', strtotime($v->Masa1)),
                tipe_assessment: 'Official',
                tarif: $v->TarifPajak,
                state: $state,
                kode_rekening: "$v->Kd_Rek_1.$v->Kd_Rek_2.$v->Kd_Rek_3.$v->Kd_Rek_4.$v->Kd_Rek_5.$v->Kd_Rek_6",
                nomor_nopd: $v->No_Pokok_WP,
                jml_ketetapan: $v->PajakTerhutang,
                ketetapan: $v->PajakTerhutang,
                pembulatan: $v->Pembulatan,
                dasar: $v->NPA,
                keterangan: $keterangan,
                air_lokasi: $v->Lokasi,
                pat_volume: $v->Volume,
                pat_npa: $v->NPA
            );

            $gen_sptpd_line(
                jns_usaha_id: '8',
                tarif: $v->TarifPajak,
                no_spt: $v->No_SPT,
                jml_ketetapan: $v->NPA,
                kode_rekening: "$v->Kd_Rek_1.$v->Kd_Rek_2.$v->Kd_Rek_3.$v->Kd_Rek_4.$v->Kd_Rek_5.$v->Kd_Rek_6",
            );

            $gen_nota(
                no_spt: $v->No_SPT,
                no_referensi: $v->No_Nota,
                jml_ketetapan: $v->PajakTerhutang,
                ketetapan: $v->PajakTerhutang,
                dasar: $v->NPA,
                keterangan: $keterangan,
                penetapan_nama: $v->Nm_ttd_Penetapan,
                penetapan_nip: $v->Nip_ttd_Penetapan,
                penetapan_jabatan: $v->Jbt_ttd_Penetapan,
                perhitungan_nama: $v->Nm_ttd_Perhitungan,
                perhitungan_nip: $v->Nip_ttd_Perhitungan,
                perhitungan_jabatan: $v->Jbt_ttd_Perhitungan,
            );

            if ($v->No_SSPD) {
                $gen_billing($v->No_SPT);
            }
        }

        // PPJ
        // $records    = DB::table('dbo.Ta_Kartu_Pajak_PJalan')
        //     ->select(
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Masa1',
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Keterangan',
        //         'dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_1',
        //         'dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_2',
        //         'dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_3',
        //         'dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_4',
        //         'dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_5',
        //         'dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_6',
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_PJalan.DasarPengenaan, 0) AS DasarPengenaan'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_PJalan.TarifPajak, 0) AS TarifPajak'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_PJalan.PajakTerhutang, 0) AS PajakTerhutang'),
        //         'dbo.Ta_Kartu_Pajak_PJalan.Kd_Gol_Tarif',
        //         'dbo.Ta_Kartu_Pajak_PJalan.Kd_Volt',
        //         'dbo.Ta_Kartu_Pajak_PJalan.Kd_Daya',
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_PJalan.JmlKWH, 0) AS JmlKWH'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_PJalan.TarifKWH, 0) AS TarifKWH'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_PJalan.Faktor_Daya, 0) AS Faktor_Daya'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_PJalan.Jam_Operasi, 0) AS Jam_Operasi'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_PJalan.Jumlah_KWH, 0) AS Jumlah_KWH'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_PJalan.Pembulatan, 0) AS Pembulatan'),
        //         'dbo.Ta_Nota.No_Nota',
        //         'dbo.Ta_Nota.Nm_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nip_ttd_Penetapan',
        //         'dbo.Ta_Nota.Jbt_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nm_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Nip_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Jbt_ttd_Perhitungan',
        //         'dbo.Ta_SKPD.No_Ketetapan',
        //         'dbo.Ta_SSPD.No_SSPD'
        //     )
        //     ->join('dbo.Ta_Kartu_Pajak_Pungut', function ($join) {
        //         $join->on('dbo.Ta_Kartu_Pajak_pungut.Tahun', 'dbo.Ta_Kartu_Pajak_PJalan.Tahun');
        //         $join->on('dbo.Ta_Kartu_Pajak_pungut.No_SPT', 'dbo.Ta_Kartu_Pajak_PJalan.No_SPT');
        //     })
        //     ->leftJoin('dbo.Ta_Nota_Rinc', function ($join) {
        //         $join->on('dbo.Ta_Nota_Rinc.Tahun', 'dbo.Ta_Kartu_Pajak_Pungut.Tahun');
        //         $join->on('dbo.Ta_Nota_Rinc.No_SPT', 'dbo.Ta_Kartu_Pajak_Pungut.No_SPT');
        //     })
        //     ->leftJoin('dbo.Ta_Nota', function ($join) {
        //         $join->on('dbo.Ta_Nota.Tahun', 'dbo.Ta_Nota_Rinc.Tahun');
        //         $join->on('dbo.Ta_Nota.No_Nota', 'dbo.Ta_Nota_Rinc.No_Nota');
        //     })
        //     ->leftJoin('dbo.Ta_SKPD', function ($join) {
        //         $join->on('dbo.Ta_SKPD.Tahun', 'dbo.Ta_Nota.Tahun');
        //         $join->on('dbo.Ta_SKPD.No_Nota', 'dbo.Ta_Nota.No_Nota');
        //     })
        //     ->leftJoin('dbo.Ta_SSPD', function ($join) {
        //         // $join->on('dbo.Ta_SSPD.Tahun', 'dbo.Ta_SKPD.Tahun');
        //         // $join->on('dbo.Ta_SSPD.No_Ketetapan', 'dbo.Ta_SKPD.No_Ketetapan');
        //         $join->on('dbo.Ta_SSPD.Tahun', 'dbo.Ta_Kartu_Pajak_PJalan.Tahun');
        //         $join->on('dbo.Ta_SSPD.No_Ketetapan', 'dbo.Ta_Kartu_Pajak_PJalan.No_SPT');
        //     })
        //     ->where('dbo.Ta_Kartu_Pajak_Pungut.Jn_Wajib_Pajak', '=', '1')
        //     ->groupBy(
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Masa1',
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Keterangan',
        //         'dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_1',
        //         'dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_2',
        //         'dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_3',
        //         'dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_4',
        //         'dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_5',
        //         'dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_6',
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_PJalan.DasarPengenaan, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_PJalan.TarifPajak, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_PJalan.PajakTerhutang, 0)'),
        //         'dbo.Ta_Kartu_Pajak_PJalan.Kd_Gol_Tarif',
        //         'dbo.Ta_Kartu_Pajak_PJalan.Kd_Volt',
        //         'dbo.Ta_Kartu_Pajak_PJalan.Kd_Daya',
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_PJalan.JmlKWH, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_PJalan.TarifKWH, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_PJalan.Faktor_Daya, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_PJalan.Jam_Operasi, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_PJalan.Jumlah_KWH, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_PJalan.Pembulatan, 0)'),
        //         'dbo.Ta_Nota.No_Nota',
        //         'dbo.Ta_Nota.Nm_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nip_ttd_Penetapan',
        //         'dbo.Ta_Nota.Jbt_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nm_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Nip_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Jbt_ttd_Perhitungan',
        //         'dbo.Ta_SKPD.No_Ketetapan',
        //         'dbo.Ta_SSPD.No_SSPD'
        //     )
        //     ->get();

        $records    = DB::select("
                    select
                        dbo.Ta_Kartu_Pajak_Pungut.No_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Masa1,
                        dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP,
                        dbo.Ta_Kartu_Pajak_Pungut.Keterangan,
                        dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_1,
                        dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_2,
                        dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_3,
                        dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_4,
                        dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_5,
                        dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_6,
                        COALESCE(dbo.Ta_Kartu_Pajak_PJalan.DasarPengenaan, 0) AS DasarPengenaan,
                        COALESCE(dbo.Ta_Kartu_Pajak_PJalan.TarifPajak, 0) AS TarifPajak,
                        COALESCE(dbo.Ta_Kartu_Pajak_PJalan.PajakTerhutang, 0) AS PajakTerhutang,
                        dbo.Ta_Kartu_Pajak_PJalan.Kd_Gol_Tarif,
                        dbo.Ta_Kartu_Pajak_PJalan.Kd_Volt,
                        dbo.Ta_Kartu_Pajak_PJalan.Kd_Daya,
                        COALESCE(dbo.Ta_Kartu_Pajak_PJalan.JmlKWH, 0) AS JmlKWH,
                        COALESCE(dbo.Ta_Kartu_Pajak_PJalan.TarifKWH, 0) AS TarifKWH,
                        COALESCE(dbo.Ta_Kartu_Pajak_PJalan.Faktor_Daya, 0) AS Faktor_Daya,
                        COALESCE(dbo.Ta_Kartu_Pajak_PJalan.Jam_Operasi, 0) AS Jam_Operasi,
                        COALESCE(dbo.Ta_Kartu_Pajak_PJalan.Jumlah_KWH, 0) AS Jumlah_KWH,
                        COALESCE(dbo.Ta_Kartu_Pajak_PJalan.Pembulatan, 0) AS Pembulatan,
                        dbo.Ta_Nota.No_Nota,
                        dbo.Ta_Nota.Nm_ttd_Penetapan,
                        dbo.Ta_Nota.Nip_ttd_Penetapan,
                        dbo.Ta_Nota.Jbt_ttd_Penetapan,
                        dbo.Ta_Nota.Nm_ttd_Perhitungan,
                        dbo.Ta_Nota.Nip_ttd_Perhitungan,
                        dbo.Ta_Nota.Jbt_ttd_Perhitungan,
                        dbo.Ta_SKPD.No_Ketetapan,
                        dbo.Ta_SSPD.No_SSPD
                    from
                        [dbo].[Ta_Kartu_Pajak_PJalan]
                        inner join [dbo].[Ta_Kartu_Pajak_Pungut] on [dbo].[Ta_Kartu_Pajak_pungut].[Tahun] = [dbo].[Ta_Kartu_Pajak_PJalan].[Tahun]
                        and [dbo].[Ta_Kartu_Pajak_pungut].[No_SPT] = [dbo].[Ta_Kartu_Pajak_PJalan].[No_SPT]
                        left join [dbo].[Ta_Nota_Rinc] on [dbo].[Ta_Nota_Rinc].[Tahun] = [dbo].[Ta_Kartu_Pajak_Pungut].[Tahun]
                        and [dbo].[Ta_Nota_Rinc].[No_SPT] = [dbo].[Ta_Kartu_Pajak_Pungut].[No_SPT]
                        left join [dbo].[Ta_Nota] on [dbo].[Ta_Nota].[Tahun] = [dbo].[Ta_Nota_Rinc].[Tahun]
                        and [dbo].[Ta_Nota].[No_Nota] = [dbo].[Ta_Nota_Rinc].[No_Nota]
                        left join [dbo].[Ta_SKPD] on [dbo].[Ta_SKPD].[Tahun] = [dbo].[Ta_Nota].[Tahun]
                        and [dbo].[Ta_SKPD].[No_Nota] = [dbo].[Ta_Nota].[No_Nota]
                        left join [dbo].[Ta_SSPD] on [dbo].[Ta_SSPD].[Tahun] = [dbo].[Ta_Kartu_Pajak_PJalan].[Tahun]
                        and [dbo].[Ta_SSPD].[No_Ketetapan] = [dbo].[Ta_Kartu_Pajak_PJalan].[No_SPT]
                    where
                        [dbo].[Ta_Kartu_Pajak_Pungut].[Jn_Wajib_Pajak] = '1'
                        -- AND [dbo].[Ta_Kartu_Pajak_Pungut].[Tahun] = '2025']
                        AND YEAR([dbo].[Ta_Kartu_Pajak_Pungut].[Masa1]) = '2024'
                    group by
                        dbo.Ta_Kartu_Pajak_Pungut.No_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Masa1,
                        dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP,
                        dbo.Ta_Kartu_Pajak_Pungut.Keterangan,
                        dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_1,
                        dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_2,
                        dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_3,
                        dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_4,
                        dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_5,
                        dbo.Ta_Kartu_Pajak_PJalan.Kd_Rek_6,
                        COALESCE(dbo.Ta_Kartu_Pajak_PJalan.DasarPengenaan, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_PJalan.TarifPajak, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_PJalan.PajakTerhutang, 0),
                        dbo.Ta_Kartu_Pajak_PJalan.Kd_Gol_Tarif,
                        dbo.Ta_Kartu_Pajak_PJalan.Kd_Volt,
                        dbo.Ta_Kartu_Pajak_PJalan.Kd_Daya,
                        COALESCE(dbo.Ta_Kartu_Pajak_PJalan.JmlKWH, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_PJalan.TarifKWH, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_PJalan.Faktor_Daya, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_PJalan.Jam_Operasi, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_PJalan.Jumlah_KWH, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_PJalan.Pembulatan, 0),
                        dbo.Ta_Nota.No_Nota,
                        dbo.Ta_Nota.Nm_ttd_Penetapan,
                        dbo.Ta_Nota.Nip_ttd_Penetapan,
                        dbo.Ta_Nota.Jbt_ttd_Penetapan,
                        dbo.Ta_Nota.Nm_ttd_Perhitungan,
                        dbo.Ta_Nota.Nip_ttd_Perhitungan,
                        dbo.Ta_Nota.Jbt_ttd_Perhitungan,
                        dbo.Ta_SKPD.No_Ketetapan,
                        dbo.Ta_SSPD.No_SSPD
        ");

        foreach ($records as $v) {
            $keterangan = str_replace("'", "''", $v->Keterangan);
            $keterangan = trim($keterangan);
            $keterangan = preg_replace('/[ ]{2,}|[\t]/', ' ', trim($keterangan));
            $keterangan = trim(preg_replace('/\s+/', ' ', $keterangan));

            $state      = 'draft';
            if ($v->No_SSPD) {
                $state  = 'selesai';
            } else {
                if (!$v->No_Nota) {
                    $state = 'diperiksa';
                } else {
                    $state = 'menunggu';
                }
            }

            $gen_sptpd(
                no_sptpd: $v->No_SPT,
                no_skpd: $v->No_Ketetapan,
                no_sspd: $v->No_SSPD,
                tgl_terbit_sptpd: $v->Tgl_SPT,
                tgl_terima: $v->Tgl_SPT,
                jns_usaha_id: '5',
                masa_pajak: date('Y-m-01', strtotime($v->Masa1)),
                tipe_assessment: 'Self',
                tarif: $v->TarifPajak,
                state: $state,
                kode_rekening: "$v->Kd_Rek_1.$v->Kd_Rek_2.$v->Kd_Rek_3.$v->Kd_Rek_4.$v->Kd_Rek_5.$v->Kd_Rek_6",
                nomor_nopd: $v->No_Pokok_WP,
                jml_ketetapan: $v->PajakTerhutang,
                ketetapan: $v->PajakTerhutang,
                dasar: $v->DasarPengenaan,
                pembulatan: $v->Pembulatan,
                keterangan: $keterangan,
                ppj_kva_terpasang: $v->JmlKWH,
                ppj_ref_gol_tarif: $v->Kd_Gol_Tarif,
                ppj_ref_daya: $v->Kd_Daya,
                ppj_ref_voltase: $v->Kd_Volt,
                ppj_jmlh_kwh: $v->Jumlah_KWH,
                ppj_tarif_kwh: $v->TarifKWH,
                ppj_faktor_daya: $v->Faktor_Daya,
                ppj_jam_operasi: $v->Jam_Operasi,
            );

            $gen_sptpd_line(
                jns_usaha_id: '5',
                tarif: $v->TarifPajak,
                no_spt: $v->No_SPT,
                jml_ketetapan: $v->DasarPengenaan,
                kode_rekening: "$v->Kd_Rek_1.$v->Kd_Rek_2.$v->Kd_Rek_3.$v->Kd_Rek_4.$v->Kd_Rek_5.$v->Kd_Rek_6",
            );

            $gen_nota(
                no_spt: $v->No_SPT,
                no_referensi: $v->No_Nota,
                jml_ketetapan: $v->PajakTerhutang,
                ketetapan: $v->PajakTerhutang,
                dasar: $v->DasarPengenaan,
                keterangan: $keterangan,
                penetapan_nama: $v->Nm_ttd_Penetapan,
                penetapan_nip: $v->Nip_ttd_Penetapan,
                penetapan_jabatan: $v->Jbt_ttd_Penetapan,
                perhitungan_nama: $v->Nm_ttd_Perhitungan,
                perhitungan_nip: $v->Nip_ttd_Perhitungan,
                perhitungan_jabatan: $v->Jbt_ttd_Perhitungan,
            );

            if ($v->No_SSPD) {
                $gen_billing($v->No_SPT);
            }
        }

        // Mineral Non Logam
        // $records    = DB::table('dbo.Ta_Kartu_Pajak_Galian')
        //     ->select(
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Masa1',
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Keterangan',
        //         'dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_1',
        //         'dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_2',
        //         'dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_3',
        //         'dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_4',
        //         'dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_5',
        //         'dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_6',
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Galian.DasarPengenaan, 0) AS DasarPengenaan'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Galian.TarifPajak, 0) AS TarifPajak'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Galian.PajakTerhutang, 0) AS PajakTerhutang'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Galian.Pembulatan, 0) AS Pembulatan'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Galian.Volume, 0) AS Volume'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Galian.HargaDasar, 0) AS HargaDasar'),
        //         'dbo.Ta_Nota.No_Nota',
        //         'dbo.Ta_Nota.Nm_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nip_ttd_Penetapan',
        //         'dbo.Ta_Nota.Jbt_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nm_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Nip_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Jbt_ttd_Perhitungan',
        //         'dbo.Ta_SKPD.No_Ketetapan',
        //         'dbo.Ta_SSPD.No_SSPD'
        //     )
        //     ->join('dbo.Ta_Kartu_Pajak_Pungut', function ($join) {
        //         $join->on('dbo.Ta_Kartu_Pajak_pungut.Tahun', 'dbo.Ta_Kartu_Pajak_Galian.Tahun');
        //         $join->on('dbo.Ta_Kartu_Pajak_pungut.No_SPT', 'dbo.Ta_Kartu_Pajak_Galian.No_SPT');
        //     })
        //     ->leftJoin('dbo.Ta_Nota_Rinc', function ($join) {
        //         $join->on('dbo.Ta_Nota_Rinc.Tahun', 'dbo.Ta_Kartu_Pajak_Pungut.Tahun');
        //         $join->on('dbo.Ta_Nota_Rinc.No_SPT', 'dbo.Ta_Kartu_Pajak_Pungut.No_SPT');
        //     })
        //     ->leftJoin('dbo.Ta_Nota', function ($join) {
        //         $join->on('dbo.Ta_Nota.Tahun', 'dbo.Ta_Nota_Rinc.Tahun');
        //         $join->on('dbo.Ta_Nota.No_Nota', 'dbo.Ta_Nota_Rinc.No_Nota');
        //     })
        //     ->leftJoin('dbo.Ta_SKPD', function ($join) {
        //         $join->on('dbo.Ta_SKPD.Tahun', 'dbo.Ta_Nota.Tahun');
        //         $join->on('dbo.Ta_SKPD.No_Nota', 'dbo.Ta_Nota.No_Nota');
        //     })
        //     ->leftJoin('dbo.Ta_SSPD', function ($join) {
        //         // $join->on('dbo.Ta_SSPD.Tahun', 'dbo.Ta_SKPD.Tahun');
        //         // $join->on('dbo.Ta_SSPD.No_Ketetapan', 'dbo.Ta_SKPD.No_Ketetapan');
        //         $join->on('dbo.Ta_SSPD.Tahun', 'dbo.Ta_Kartu_Pajak_Galian.Tahun');
        //         $join->on('dbo.Ta_SSPD.No_Ketetapan', 'dbo.Ta_Kartu_Pajak_Galian.No_SPT');
        //     })
        //     ->where('dbo.Ta_Kartu_Pajak_Pungut.Jn_Wajib_Pajak', '=', '1')
        //     ->groupBy(
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Masa1',
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Keterangan',
        //         'dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_1',
        //         'dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_2',
        //         'dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_3',
        //         'dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_4',
        //         'dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_5',
        //         'dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_6',
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Galian.DasarPengenaan, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Galian.TarifPajak, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Galian.PajakTerhutang, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Galian.Pembulatan, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Galian.Volume, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Galian.HargaDasar, 0)'),
        //         'dbo.Ta_Nota.No_Nota',
        //         'dbo.Ta_Nota.Nm_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nip_ttd_Penetapan',
        //         'dbo.Ta_Nota.Jbt_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nm_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Nip_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Jbt_ttd_Perhitungan',
        //         'dbo.Ta_SKPD.No_Ketetapan',
        //         'dbo.Ta_SSPD.No_SSPD'
        //     )
        //     ->get();
        $records    = DB::select("
                    select
                        dbo.Ta_Kartu_Pajak_Pungut.No_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Masa1,
                        dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP,
                        dbo.Ta_Kartu_Pajak_Pungut.Keterangan,
                        dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_1,
                        dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_2,
                        dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_3,
                        dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_4,
                        dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_5,
                        dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_6,
                        COALESCE(dbo.Ta_Kartu_Pajak_Galian.DasarPengenaan, 0) AS DasarPengenaan,
                        COALESCE(dbo.Ta_Kartu_Pajak_Galian.TarifPajak, 0) AS TarifPajak,
                        COALESCE(dbo.Ta_Kartu_Pajak_Galian.PajakTerhutang, 0) AS PajakTerhutang,
                        COALESCE(dbo.Ta_Kartu_Pajak_Galian.Pembulatan, 0) AS Pembulatan,
                        COALESCE(dbo.Ta_Kartu_Pajak_Galian.Volume, 0) AS Volume,
                        COALESCE(dbo.Ta_Kartu_Pajak_Galian.HargaDasar, 0) AS HargaDasar,
                        dbo.Ta_Nota.No_Nota,
                        dbo.Ta_Nota.Nm_ttd_Penetapan,
                        dbo.Ta_Nota.Nip_ttd_Penetapan,
                        dbo.Ta_Nota.Jbt_ttd_Penetapan,
                        dbo.Ta_Nota.Nm_ttd_Perhitungan,
                        dbo.Ta_Nota.Nip_ttd_Perhitungan,
                        dbo.Ta_Nota.Jbt_ttd_Perhitungan,
                        dbo.Ta_SKPD.No_Ketetapan,
                        dbo.Ta_SSPD.No_SSPD
                    from
                        [dbo].[Ta_Kartu_Pajak_Galian]
                        inner join [dbo].[Ta_Kartu_Pajak_Pungut] on [dbo].[Ta_Kartu_Pajak_pungut].[Tahun] = [dbo].[Ta_Kartu_Pajak_Galian].[Tahun]
                        and [dbo].[Ta_Kartu_Pajak_pungut].[No_SPT] = [dbo].[Ta_Kartu_Pajak_Galian].[No_SPT]
                        left join [dbo].[Ta_Nota_Rinc] on [dbo].[Ta_Nota_Rinc].[Tahun] = [dbo].[Ta_Kartu_Pajak_Pungut].[Tahun]
                        and [dbo].[Ta_Nota_Rinc].[No_SPT] = [dbo].[Ta_Kartu_Pajak_Pungut].[No_SPT]
                        left join [dbo].[Ta_Nota] on [dbo].[Ta_Nota].[Tahun] = [dbo].[Ta_Nota_Rinc].[Tahun]
                        and [dbo].[Ta_Nota].[No_Nota] = [dbo].[Ta_Nota_Rinc].[No_Nota]
                        left join [dbo].[Ta_SKPD] on [dbo].[Ta_SKPD].[Tahun] = [dbo].[Ta_Nota].[Tahun]
                        and [dbo].[Ta_SKPD].[No_Nota] = [dbo].[Ta_Nota].[No_Nota]
                        left join [dbo].[Ta_SSPD] on [dbo].[Ta_SSPD].[Tahun] = [dbo].[Ta_Kartu_Pajak_Galian].[Tahun]
                        and [dbo].[Ta_SSPD].[No_Ketetapan] = [dbo].[Ta_Kartu_Pajak_Galian].[No_SPT]
                    where
                        [dbo].[Ta_Kartu_Pajak_Pungut].[Jn_Wajib_Pajak] = '1'
                        -- AND [dbo].[Ta_Kartu_Pajak_Pungut].[Tahun] = '2025'
                        AND YEAR([dbo].[Ta_Kartu_Pajak_Pungut].[Masa1]) = '2024'
                    group by 
                        dbo.Ta_Kartu_Pajak_Pungut.No_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Masa1,
                        dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP,
                        dbo.Ta_Kartu_Pajak_Pungut.Keterangan,
                        dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_1,
                        dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_2,
                        dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_3,
                        dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_4,
                        dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_5,
                        dbo.Ta_Kartu_Pajak_Galian.Kd_Rek_6,
                        COALESCE(dbo.Ta_Kartu_Pajak_Galian.DasarPengenaan, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Galian.TarifPajak, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Galian.PajakTerhutang, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Galian.Pembulatan, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Galian.Volume, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Galian.HargaDasar, 0),
                        dbo.Ta_Nota.No_Nota,
                        dbo.Ta_Nota.Nm_ttd_Penetapan,
                        dbo.Ta_Nota.Nip_ttd_Penetapan,
                        dbo.Ta_Nota.Jbt_ttd_Penetapan,
                        dbo.Ta_Nota.Nm_ttd_Perhitungan,
                        dbo.Ta_Nota.Nip_ttd_Perhitungan,
                        dbo.Ta_Nota.Jbt_ttd_Perhitungan,
                        dbo.Ta_SKPD.No_Ketetapan,
                        dbo.Ta_SSPD.No_SSPD
        ");

        foreach ($records as $v) {
            $keterangan = str_replace("'", "''", $v->Keterangan);
            $keterangan = trim($keterangan);
            $keterangan = preg_replace('/[ ]{2,}|[\t]/', ' ', trim($keterangan));
            $keterangan = trim(preg_replace('/\s+/', ' ', $keterangan));

            $state      = 'draft';
            if ($v->No_SSPD) {
                $state  = 'selesai';
            } else {
                if (!$v->No_Nota) {
                    $state = 'diperiksa';
                } else {
                    $state = 'menunggu';
                }
            }

            $gen_sptpd(
                no_sptpd: $v->No_SPT,
                no_skpd: $v->No_Ketetapan,
                no_sspd: $v->No_SSPD,
                tgl_terbit_sptpd: $v->Tgl_SPT,
                tgl_terima: $v->Tgl_SPT,
                jns_usaha_id: '6',
                masa_pajak: date('Y-m-01', strtotime($v->Masa1)),
                tipe_assessment: 'Self',
                state: $state,
                tarif: $v->TarifPajak,
                kode_rekening: "$v->Kd_Rek_1.$v->Kd_Rek_2.$v->Kd_Rek_3.$v->Kd_Rek_4.$v->Kd_Rek_5.$v->Kd_Rek_6",
                nomor_nopd: $v->No_Pokok_WP,
                jml_ketetapan: $v->PajakTerhutang,
                ketetapan: $v->PajakTerhutang,
                dasar: $v->DasarPengenaan,
                pembulatan: $v->Pembulatan,
                keterangan: $keterangan,
                mblb_volume: $v->Volume,
                mblb_harga_dasar: $v->HargaDasar,
            );

            $gen_sptpd_line(
                jns_usaha_id: '6',
                no_spt: $v->No_SPT,
                jml_ketetapan: $v->DasarPengenaan,
                mblb_volume: $v->Volume,
                mblb_harga_jual: $v->HargaDasar,
                kode_rekening: "$v->Kd_Rek_1.$v->Kd_Rek_2.$v->Kd_Rek_3.$v->Kd_Rek_4.$v->Kd_Rek_5.$v->Kd_Rek_6",
            );

            $gen_nota(
                no_spt: $v->No_SPT,
                no_referensi: $v->No_Nota,
                jml_ketetapan: $v->PajakTerhutang,
                ketetapan: $v->PajakTerhutang,
                dasar: $v->DasarPengenaan,
                keterangan: $keterangan,
                penetapan_nama: $v->Nm_ttd_Penetapan,
                penetapan_nip: $v->Nip_ttd_Penetapan,
                penetapan_jabatan: $v->Jbt_ttd_Penetapan,
                perhitungan_nama: $v->Nm_ttd_Perhitungan,
                perhitungan_nip: $v->Nip_ttd_Perhitungan,
                perhitungan_jabatan: $v->Jbt_ttd_Perhitungan,
            );

            if ($v->No_SSPD) {
                $gen_billing($v->No_SPT);
            }
        }


        /*

        $records    = DB::select("
            select 
                *
            FROM 
                [dbo].[Ta_Kartu_Pajak_Pungut]
            where
                [dbo].[Ta_Kartu_Pajak_Pungut].[Jn_Wajib_Pajak] = '1'
                AND [dbo].[Ta_Kartu_Pajak_Pungut].[Tahun] = '2025'
                AND [dbo].[Ta_Kartu_Pajak_Pungut].[Jn_Pajak] = '6'
        ");

        foreach ($records as $v) {
            $total      = 0;
            $dasar      = 0;
            $parkirs    = DB::select("
                SELECT 
                    * 
                FROM
                    [dbo].[Ta_Kartu_Pajak_Galian]
                WHERE
                    [dbo].[Ta_Kartu_Pajak_Galian].[No_SPT] = '$v->No_SPT'
                    AND [dbo].[Ta_Kartu_Pajak_Galian].[Tahun] = '2025'
            ");

            $sspd   =  DB::select("
                SELECT 
                    *  
                FROM
                    [dbo].[Ta_SSPD]
                WHERE
                    [dbo].[Ta_SSPD].[No_Ketetapan] = '$v->No_SPT'
                    AND [dbo].[Ta_SSPD].[Tahun] = '2025'
            ");

            foreach ($parkirs as $parkir) {
                // $total += $parkir->PajakTerhutang;
                $total += $parkir->Volume * $parkir->HargaDasar;
                $dasar += $parkir->DasarPengenaan;
            }

            $state      = 'draft';
            if ($sspd) {
                $state  = 'selesai';
            } else {
                // if (!$nota) {
                //     $state = 'diperiksa';
                // } else {
                $state = 'menunggu';
                // }
            }

            $keterangan = str_replace("'", "''", $v->Keterangan);
            $keterangan = trim($keterangan);
            $keterangan = preg_replace('/[ ]{2,}|[\t]/', ' ', trim($keterangan));
            $keterangan = trim(preg_replace('/\s+/', ' ', $keterangan));

            $gen_sptpd(
                no_sptpd: $v->No_SPT,
                no_skpd: null,
                no_sspd: $sspd[0]->No_SSPD ?? null,
                tgl_terbit_sptpd: $sspd->Tgl_SSPD ?? null,
                tgl_terima: $v->Tgl_SPT,
                jns_usaha_id: '6',
                masa_pajak: date('Y-m-01', strtotime($v->Masa1)),
                tipe_assessment: 'Self',
                tarif: 20,
                opsen_tarif: 5,
                opsen_total: $total * 5 / 100,
                kode_rekening: null,
                nomor_nopd: $v->No_Pokok_WP,
                jml_ketetapan: ($total * 20 / 100) + ($total * 5 / 100),
                ketetapan: ($total * 20 / 100) + ($total * 5 / 100),
                dasar: $dasar,
                pembulatan: 0,
                keterangan: $keterangan,
                state: $state,
            );
            $gen_nota(
                no_spt: $v->No_SPT,
                no_referensi: null,
                jml_ketetapan: $total,
                ketetapan: $total,
                dasar: $dasar,
                keterangan: $keterangan,
            );

            foreach ($parkirs as $parkir) {
                $gen_sptpd_line(
                    jns_usaha_id: '6',
                    tarif: $parkir->TarifPajak,
                    no_spt: $parkir->No_SPT,
                    jml_ketetapan: $parkir->Volume * $parkir->HargaDasar,
                    kode_rekening: "$parkir->Kd_Rek_1.$parkir->Kd_Rek_2.$parkir->Kd_Rek_3.$parkir->Kd_Rek_4.$parkir->Kd_Rek_5.$parkir->Kd_Rek_6",
                    mblb_volume: $parkir->Volume,
                    mblb_harga_jual: $parkir->HargaDasar
                );
            }

            if ($sspd) {
                $gen_billing($v->No_SPT);
            }

            // foreach ($parkirs as $parkir) {
            //     $sspd   = DB::select("
            //         SELECT 
            //             Ta_SSPD.No_SSPD 
            //         FROM
            //             Ta_SSPD
            //         LEFT JOIN
            //             Ta_SSPD_Rinc ON Ta_SSPD_Rinc.No_SSPD = Ta_SSPD.No_SSPD
            //         WHERE 
            //             Ta_SSPD.No_Ketetapan = '$parkir->No_SPT' AND Ta_SSPD_Rinc = '$parkir->PajakTerhutang'
            //             AND [dbo].[Ta_Kartu_Pajak_Pungut].[Tahun] = '2025'
            //     ");
            // }
        }

        */

        // Sarang Walet
        // $records    = DB::table('dbo.Ta_Kartu_Pajak_Walet')
        //     ->select(
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Masa1',
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Keterangan',
        //         'dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_1',
        //         'dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_2',
        //         'dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_3',
        //         'dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_4',
        //         'dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_5',
        //         'dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_6',
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Walet.DasarPengenaan, 0) AS DasarPengenaan'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Walet.TarifPajak, 0) AS TarifPajak'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Walet.PajakTerhutang, 0) AS PajakTerhutang'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Walet.Pembulatan, 0) AS Pembulatan'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Walet.Volume, 0) AS Volume'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Walet.HargaDasar, 0) AS HargaDasar'),
        //         'dbo.Ta_Nota.No_Nota',
        //         'dbo.Ta_Nota.Nm_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nip_ttd_Penetapan',
        //         'dbo.Ta_Nota.Jbt_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nm_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Nip_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Jbt_ttd_Perhitungan',
        //         'dbo.Ta_SKPD.No_Ketetapan',
        //         'dbo.Ta_SSPD.No_SSPD'
        //     )
        //     ->join('dbo.Ta_Kartu_Pajak_Pungut', function ($join) {
        //         $join->on('dbo.Ta_Kartu_Pajak_pungut.Tahun', 'dbo.Ta_Kartu_Pajak_Walet.Tahun');
        //         $join->on('dbo.Ta_Kartu_Pajak_pungut.No_SPT', 'dbo.Ta_Kartu_Pajak_Walet.No_SPT');
        //     })
        //     ->leftJoin('dbo.Ta_Nota_Rinc', function ($join) {
        //         $join->on('dbo.Ta_Nota_Rinc.Tahun', 'dbo.Ta_Kartu_Pajak_Pungut.Tahun');
        //         $join->on('dbo.Ta_Nota_Rinc.No_SPT', 'dbo.Ta_Kartu_Pajak_Pungut.No_SPT');
        //     })
        //     ->leftJoin('dbo.Ta_Nota', function ($join) {
        //         $join->on('dbo.Ta_Nota.Tahun', 'dbo.Ta_Nota_Rinc.Tahun');
        //         $join->on('dbo.Ta_Nota.No_Nota', 'dbo.Ta_Nota_Rinc.No_Nota');
        //     })
        //     ->leftJoin('dbo.Ta_SKPD', function ($join) {
        //         $join->on('dbo.Ta_SKPD.Tahun', 'dbo.Ta_Nota.Tahun');
        //         $join->on('dbo.Ta_SKPD.No_Nota', 'dbo.Ta_Nota.No_Nota');
        //     })
        //     ->leftJoin('dbo.Ta_SSPD', function ($join) {
        //         // $join->on('dbo.Ta_SSPD.Tahun', 'dbo.Ta_SKPD.Tahun');
        //         // $join->on('dbo.Ta_SSPD.No_Ketetapan', 'dbo.Ta_SKPD.No_Ketetapan');
        //         $join->on('dbo.Ta_SSPD.Tahun', 'dbo.Ta_Kartu_Pajak_Walet.Tahun');
        //         $join->on('dbo.Ta_SSPD.No_Ketetapan', 'dbo.Ta_Kartu_Pajak_Walet.No_SPT');
        //     })
        //     ->where('dbo.Ta_Kartu_Pajak_Pungut.Jn_Wajib_Pajak', '=', '1')
        //     ->groupBy(
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Masa1',
        //         'dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP',
        //         'dbo.Ta_Kartu_Pajak_Pungut.Keterangan',
        //         'dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_1',
        //         'dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_2',
        //         'dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_3',
        //         'dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_4',
        //         'dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_5',
        //         'dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_6',
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Walet.DasarPengenaan, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Walet.TarifPajak, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Walet.PajakTerhutang, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Walet.Pembulatan, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Walet.Volume, 0)'),
        //         DB::raw('COALESCE(dbo.Ta_Kartu_Pajak_Walet.HargaDasar, 0)'),
        //         'dbo.Ta_Nota.No_Nota',
        //         'dbo.Ta_Nota.Nm_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nip_ttd_Penetapan',
        //         'dbo.Ta_Nota.Jbt_ttd_Penetapan',
        //         'dbo.Ta_Nota.Nm_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Nip_ttd_Perhitungan',
        //         'dbo.Ta_Nota.Jbt_ttd_Perhitungan',
        //         'dbo.Ta_SKPD.No_Ketetapan',
        //         'dbo.Ta_SSPD.No_SSPD'
        //     )
        //     ->get();

        $records    = DB::select("
                    select
                        dbo.Ta_Kartu_Pajak_Pungut.No_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Masa1,
                        dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP,
                        dbo.Ta_Kartu_Pajak_Pungut.Keterangan,
                        dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_1,
                        dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_2,
                        dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_3,
                        dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_4,
                        dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_5,
                        dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_6,
                        COALESCE(dbo.Ta_Kartu_Pajak_Walet.DasarPengenaan, 0) AS DasarPengenaan,
                        COALESCE(dbo.Ta_Kartu_Pajak_Walet.TarifPajak, 0) AS TarifPajak,
                        COALESCE(dbo.Ta_Kartu_Pajak_Walet.PajakTerhutang, 0) AS PajakTerhutang,
                        COALESCE(dbo.Ta_Kartu_Pajak_Walet.Pembulatan, 0) AS Pembulatan,
                        COALESCE(dbo.Ta_Kartu_Pajak_Walet.Volume, 0) AS Volume,
                        COALESCE(dbo.Ta_Kartu_Pajak_Walet.HargaDasar, 0) AS HargaDasar,
                        dbo.Ta_Nota.No_Nota,
                        dbo.Ta_Nota.Nm_ttd_Penetapan,
                        dbo.Ta_Nota.Nip_ttd_Penetapan,
                        dbo.Ta_Nota.Jbt_ttd_Penetapan,
                        dbo.Ta_Nota.Nm_ttd_Perhitungan,
                        dbo.Ta_Nota.Nip_ttd_Perhitungan,
                        dbo.Ta_Nota.Jbt_ttd_Perhitungan,
                        dbo.Ta_SKPD.No_Ketetapan,
                        dbo.Ta_SSPD.No_SSPD
                    from
                        [dbo].[Ta_Kartu_Pajak_Walet]
                        inner join [dbo].[Ta_Kartu_Pajak_Pungut] on [dbo].[Ta_Kartu_Pajak_pungut].[Tahun] = [dbo].[Ta_Kartu_Pajak_Walet].[Tahun]
                        and [dbo].[Ta_Kartu_Pajak_pungut].[No_SPT] = [dbo].[Ta_Kartu_Pajak_Walet].[No_SPT]
                        left join [dbo].[Ta_Nota_Rinc] on [dbo].[Ta_Nota_Rinc].[Tahun] = [dbo].[Ta_Kartu_Pajak_Pungut].[Tahun]
                        and [dbo].[Ta_Nota_Rinc].[No_SPT] = [dbo].[Ta_Kartu_Pajak_Pungut].[No_SPT]
                        left join [dbo].[Ta_Nota] on [dbo].[Ta_Nota].[Tahun] = [dbo].[Ta_Nota_Rinc].[Tahun]
                        and [dbo].[Ta_Nota].[No_Nota] = [dbo].[Ta_Nota_Rinc].[No_Nota]
                        left join [dbo].[Ta_SKPD] on [dbo].[Ta_SKPD].[Tahun] = [dbo].[Ta_Nota].[Tahun]
                        and [dbo].[Ta_SKPD].[No_Nota] = [dbo].[Ta_Nota].[No_Nota]
                        left join [dbo].[Ta_SSPD] on [dbo].[Ta_SSPD].[Tahun] = [dbo].[Ta_Kartu_Pajak_Walet].[Tahun]
                        and [dbo].[Ta_SSPD].[No_Ketetapan] = [dbo].[Ta_Kartu_Pajak_Walet].[No_SPT]
                    where
                        [dbo].[Ta_Kartu_Pajak_Pungut].[Jn_Wajib_Pajak] = '1'
                        -- AND [dbo].[Ta_Kartu_Pajak_Pungut].[Tahun] = '2025'
                        AND YEAR([dbo].[Ta_Kartu_Pajak_Pungut].[Masa1]) = '2024'
                    group by
                        dbo.Ta_Kartu_Pajak_Pungut.No_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Tgl_SPT,
                        dbo.Ta_Kartu_Pajak_Pungut.Masa1,
                        dbo.Ta_Kartu_Pajak_Pungut.No_Pokok_WP,
                        dbo.Ta_Kartu_Pajak_Pungut.Keterangan,
                        dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_1,
                        dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_2,
                        dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_3,
                        dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_4,
                        dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_5,
                        dbo.Ta_Kartu_Pajak_Walet.Kd_Rek_6,
                        COALESCE(dbo.Ta_Kartu_Pajak_Walet.DasarPengenaan, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Walet.TarifPajak, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Walet.PajakTerhutang, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Walet.Pembulatan, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Walet.Volume, 0),
                        COALESCE(dbo.Ta_Kartu_Pajak_Walet.HargaDasar, 0),
                        dbo.Ta_Nota.No_Nota,
                        dbo.Ta_Nota.Nm_ttd_Penetapan,
                        dbo.Ta_Nota.Nip_ttd_Penetapan,
                        dbo.Ta_Nota.Jbt_ttd_Penetapan,
                        dbo.Ta_Nota.Nm_ttd_Perhitungan,
                        dbo.Ta_Nota.Nip_ttd_Perhitungan,
                        dbo.Ta_Nota.Jbt_ttd_Perhitungan,
                        dbo.Ta_SKPD.No_Ketetapan,
                        dbo.Ta_SSPD.No_SSPD
        ");

        foreach ($records as $v) {
            $keterangan = str_replace("'", "''", $v->Keterangan);
            $keterangan = trim($keterangan);
            $keterangan = preg_replace('/[ ]{2,}|[\t]/', ' ', trim($keterangan));
            $keterangan = trim(preg_replace('/\s+/', ' ', $keterangan));

            $state      = 'draft';
            if ($v->No_SSPD) {
                $state  = 'selesai';
            } else {
                if (!$v->No_Nota) {
                    $state = 'diperiksa';
                } else {
                    $state = 'menunggu';
                }
            }

            $gen_sptpd(
                no_sptpd: $v->No_SPT,
                no_skpd: $v->No_Ketetapan,
                no_sspd: $v->No_SSPD,
                tgl_terbit_sptpd: $v->Tgl_SPT,
                tgl_terima: $v->Tgl_SPT,
                jns_usaha_id: '9',
                masa_pajak: date('Y-m-01', strtotime($v->Masa1)),
                tipe_assessment: 'Self',
                tarif: $v->TarifPajak,
                state: $state,
                kode_rekening: "$v->Kd_Rek_1.$v->Kd_Rek_2.$v->Kd_Rek_3.$v->Kd_Rek_4.$v->Kd_Rek_5.$v->Kd_Rek_6",
                nomor_nopd: $v->No_Pokok_WP,
                jml_ketetapan: $v->PajakTerhutang,
                ketetapan: $v->PajakTerhutang,
                dasar: $v->DasarPengenaan,
                pembulatan: $v->Pembulatan,
                keterangan: $keterangan,
                walet_volume: $v->Volume,
                walet_harga_dasar: $v->HargaDasar,
            );

            $gen_sptpd_line(
                jns_usaha_id: '9',
                tarif: $v->TarifPajak,
                no_spt: $v->No_SPT,
                jml_ketetapan: $v->DasarPengenaan,
                kode_rekening: "$v->Kd_Rek_1.$v->Kd_Rek_2.$v->Kd_Rek_3.$v->Kd_Rek_4.$v->Kd_Rek_5.$v->Kd_Rek_6",
            );

            $gen_nota(
                no_spt: $v->No_SPT,
                no_referensi: $v->No_Nota,
                jml_ketetapan: $v->PajakTerhutang,
                ketetapan: $v->PajakTerhutang,
                dasar: $v->DasarPengenaan,
                keterangan: $keterangan,
                penetapan_nama: $v->Nm_ttd_Penetapan,
                penetapan_nip: $v->Nip_ttd_Penetapan,
                penetapan_jabatan: $v->Jbt_ttd_Penetapan,
                perhitungan_nama: $v->Nm_ttd_Perhitungan,
                perhitungan_nip: $v->Nip_ttd_Perhitungan,
                perhitungan_jabatan: $v->Jbt_ttd_Perhitungan,
            );

            if ($v->No_SSPD) {
                $gen_billing($v->No_SPT);
            }
        }

        $queries[]  = 'UPDATE cdn_simpada_sptpd_wp SET billing_id = (SELECT id FROM cdn_simpada_billing WHERE cdn_simpada_billing.sptpd_id = cdn_simpada_sptpd_wp.id LIMIT 1);';
        $queries[]  = 'COMMIT;';
        return $queries;
    }

    public function skpd()
    {
        //
    }

    public function jambong()
    {
        //
    }

    public function tbp()
    {
        //
    }

    private function findGolongan()
    {
        $sptpds = DB::connection('pgsql')->table('cdn_simpada_sptpd_wp')->get();
        foreach ($sptpds as $sptpd) {
        }
    }

    public function index()
    {
        $records    = DB::table('dbo.Ref_Volt_Listrik')->get();
        dd($records);
        exit;
        // $queries = $this->master();
        // file_put_contents(public_path('1.master.sql'), collect($queries)->implode("\n"));

        // $queries = $this->wp_op();
        // file_put_contents(public_path('2.wp_op.sql'), collect($queries)->implode("\n"));

        $queries = $this->sptpd();
        file_put_contents(public_path('3.sptpd.sql'), collect($queries)->implode("\n"));

        // $records = DB::connection('pgsql')->select('SELECT * FROM cdn_pajak_base_billing WHERE tagihan_total>0 AND EXISTS (SELECT 1 FROM cdn_pajak_base_billing_detail WHERE total=0 AND billing_id=cdn_pajak_base_billing.id)');
        // foreach ($records as $record) {
        //     DB::connection('pgsql')
        //         ->table('cdn_pajak_base_billing_detail')
        //         ->where('id', $record->id)
        //         ->update([
        //             'total' => $record->tagihan_total
        //         ]);
        // }

        // $this->findGolongan();

        // foreach ($sptpds as $sptpd) {
        //     # code...
        // }

        // $this->skpd();
        // $this->jambong();
        // $this->tbp();

        // psql -h localhost -p 5433 -U odoo -d v17_simpada -f "D:\developent\PHP\xampp_82\htdocs\migrasi_simpada_tabalong\public\2.wp_op.sql" -v ON_ERROR_STOP=1 -e
        // odoo17@2023

        // -------------------------------------------------------

        // INSERT INTO
        //     public.ref_provinsi (kode, name)
        // SELECT
        //     kd_prov, nm_provinsi
        // FROM
        //     backup.ref_provinsi

        // INSERT INTO
        //     public.ref_kota (provinsi_id, kode, name)
        // SELECT
        //     (
        //         SELECT
        //             id
        //         FROM
        //             public.ref_provinsi
        //         WHERE
        //             kode = kode
        //     ),
        //     kd_kab_kota,
        //     nm_kab_kota
        // FROM
        //     backup.ref_kab_kota

        // INSERT INTO
        //     public.ref_kecamatan(provinsi_id, kota_id, name, kode)
        // SELECT
        //     1,
        //     1,
        //     nm_kec,
        //     kd_kec
        // FROM
        //     backup.ref_kecamatan

        // INSERT INTO
        //     public.ref_desa (provinsi_id, kota_id, kecamatan_id, kode, name)
        // SELECT
        //     1,
        //     1,
        //     (
        //         SELECT
        //             id
        //         FROM
        //             public.ref_kecamatan
        //         WHERE
        //             kode = backup.ref_kelurahan.kd_kec::varchar
        //     ),
        //     kd_kel,
        //     nm_kel
        // FROM
        //     backup.ref_kelurahan
    }
}
