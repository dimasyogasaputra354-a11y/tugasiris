-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 29 Sep 2023 pada 18.16
-- Versi server: 10.4.21-MariaDB
-- Versi PHP: 7.3.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `erapormadrasah`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `absen`
--

CREATE TABLE `absen` (
  `id_absen` int(10) NOT NULL,
  `absen` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `absen`
--

INSERT INTO `absen` (`id_absen`, `absen`) VALUES
(1, 'Sakit'),
(2, 'Izin'),
(3, 'Tanpa Berita');

-- --------------------------------------------------------

--
-- Struktur dari tabel `bentuk_sekolah`
--

CREATE TABLE `bentuk_sekolah` (
  `id_bentuk_sekolah` int(10) NOT NULL,
  `bentuk` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `bentuk_sekolah`
--

INSERT INTO `bentuk_sekolah` (`id_bentuk_sekolah`, `bentuk`) VALUES
(1, 'Negeri'),
(2, 'Swasta');

-- --------------------------------------------------------

--
-- Struktur dari tabel `dimensi`
--

CREATE TABLE `dimensi` (
  `id_dimensi` int(10) NOT NULL,
  `kode` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `dimensi` text COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `dimensi`
--

INSERT INTO `dimensi` (`id_dimensi`, `kode`, `dimensi`) VALUES
(1, 'DM-01', 'Beriman, Bertakwa Kepada Tuhan Yang Maha Esa, dan Berakhlak Mulia '),
(2, 'DM-02', 'Berkebhinekaan Global'),
(3, 'DM-03', 'Bergotong-Royong'),
(4, 'DM-04', 'Mandiri'),
(5, 'DM-05', 'Bernalar Kritis'),
(6, 'DM-06', 'Kreatif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `elemen`
--

CREATE TABLE `elemen` (
  `id_elemen` int(10) NOT NULL,
  `id_dimensi` int(10) NOT NULL,
  `kode_elemen` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `elemen` text COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `elemen`
--

INSERT INTO `elemen` (`id_elemen`, `id_dimensi`, `kode_elemen`, `elemen`) VALUES
(1, 1, '1.1', 'Akhlak Beragama'),
(2, 1, '1.2', 'Akhlak Pribadi'),
(3, 1, '1.3', 'Akhlak Kepada Manusia'),
(4, 1, '1.4', 'Akhlak Kepada Alam'),
(5, 1, '1.5', 'Akhlak Bernegara'),
(6, 2, '2.1', 'Mengenal dan menghargai budaya'),
(7, 2, '2.2', 'Komunikasi dan interaksi antar budaya'),
(8, 2, '2.3', 'Refleksi dan bertanggung jawab terhadap pengalaman kebinekaan'),
(9, 2, '2.4', 'Berkeadilan Sosial'),
(10, 3, '3.1', 'Kolaborasi'),
(11, 3, '3.2', 'Kepedulian'),
(12, 3, '3.3', 'Berbagi'),
(13, 4, '4.1', 'Pemahaman diri dan situasi yang dihadapi'),
(14, 4, '4.2', 'Regulasi Diri'),
(15, 5, '5.1', 'Memperoleh dan memproses informasi dan gagasan'),
(16, 5, '5.2', 'Menganalisis dan mengevaluasi penalaran dan prosedurnya'),
(17, 5, '5.3', 'Refleksi pemikiran dan proses berpikir'),
(18, 6, '6.1', 'Menghasilkan gagasan yang orisinal'),
(19, 6, '6.2', 'Menghasilkan karya dan tindakan yang orisinal'),
(20, 6, '6.3', 'Memiliki keluwesan berpikir dalam mencari alternatif solusi permasalahan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `eskul`
--

CREATE TABLE `eskul` (
  `id_eskul` int(10) NOT NULL,
  `id_sekolah` int(10) NOT NULL,
  `nama_eskul` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `eskul`
--

INSERT INTO `eskul` (`id_eskul`, `id_sekolah`, `nama_eskul`) VALUES
(5, 8, 'Pramuka');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenjang`
--

CREATE TABLE `jenjang` (
  `id_jenjang` int(10) NOT NULL,
  `jenjang` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `jenjang`
--

INSERT INTO `jenjang` (`id_jenjang`, `jenjang`) VALUES
(1, 'SD'),
(2, 'SMP');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kelas`
--

CREATE TABLE `kelas` (
  `id_kelas` int(10) NOT NULL,
  `id_sekolah` int(10) NOT NULL,
  `tahun` int(10) NOT NULL,
  `semester` int(10) NOT NULL,
  `id_tingkat` int(10) NOT NULL,
  `nama_kelas` text NOT NULL,
  `id_user` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `kelas`
--

INSERT INTO `kelas` (`id_kelas`, `id_sekolah`, `tahun`, `semester`, `id_tingkat`, `nama_kelas`, `id_user`) VALUES
(3, 8, 1, 1, 7, '7', 20);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kelompok_mapel`
--

CREATE TABLE `kelompok_mapel` (
  `id_kelompok` int(10) NOT NULL,
  `kelompok` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `kelompok_mapel`
--

INSERT INTO `kelompok_mapel` (`id_kelompok`, `kelompok`) VALUES
(1, 'Umum'),
(2, 'Pilihan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kepala_sekolah`
--

CREATE TABLE `kepala_sekolah` (
  `id_kepala_sekolah` int(10) NOT NULL,
  `id_sekolah` int(10) NOT NULL,
  `tahun` int(10) NOT NULL,
  `semester` int(10) NOT NULL,
  `nama` text NOT NULL,
  `nip` text NOT NULL,
  `nuptk` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `kepala_sekolah`
--

INSERT INTO `kepala_sekolah` (`id_kepala_sekolah`, `id_sekolah`, `tahun`, `semester`, `nama`, `nip`, `nuptk`) VALUES
(1, 3, 1, 1, 'Ama B. Mohamad', '-', '-'),
(2, 8, 1, 1, 'Ama B. Mohamad', '-', '-');

-- --------------------------------------------------------

--
-- Struktur dari tabel `level`
--

CREATE TABLE `level` (
  `id_level` int(10) NOT NULL,
  `level` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `level`
--

INSERT INTO `level` (`id_level`, `level`) VALUES
(1, 'Kepala Madrasah'),
(2, 'Wali Kelas'),
(3, 'Guru Mata Pelajaran'),
(4, 'Operator Sekolah');

-- --------------------------------------------------------

--
-- Struktur dari tabel `mapel`
--

CREATE TABLE `mapel` (
  `id_mapel` int(10) NOT NULL,
  `id_sekolah` int(10) NOT NULL,
  `id_kelompok` int(10) NOT NULL,
  `nama_mapel` text NOT NULL,
  `s_mapel` text NOT NULL,
  `urut` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `mapel`
--

INSERT INTO `mapel` (`id_mapel`, `id_sekolah`, `id_kelompok`, `nama_mapel`, `s_mapel`, `urut`) VALUES
(1, 8, 1, 'Pendidikan Agama Islam dan Budi Pekerti', 'PAI', 1),
(3, 8, 1, 'Pendidikan Agama Kristen dan Budi Pekerti', 'PAKRIS', 3),
(4, 8, 1, 'Pendidikan Agama Hindu dan Budi Pekerti', 'PAHIN', 4),
(5, 8, 1, 'Pendidikan Agama Budha dan Budi Pekerti', 'PABUD', 5),
(6, 8, 1, 'Pendidikan Agama Kong Hu Chu dan Budi Pekerti', 'PAKONG', 6),
(7, 8, 1, 'Bahasa Indonesia', 'BINDO', 7),
(8, 8, 1, 'Pendidikan Pancasila dan Kewarganegaraan', 'PPKn', 8),
(9, 8, 1, 'Bahasa Inggris', 'BING', 9),
(10, 8, 1, 'Matematika', 'MTK', 10),
(11, 8, 1, 'Sejarah', 'SEJ', 11),
(12, 8, 2, 'Seni Musik', 'SENMUS', 12),
(13, 8, 2, 'Seni Tari', 'SENTAR', 13),
(14, 8, 2, 'Seni Suara', 'SENSUA', 14),
(15, 8, 2, 'Seni Rupa', 'SENRU', 15),
(16, 8, 1, 'Prakarya dan Kewirausahaan', 'PRAKARYA', 16),
(17, 8, 2, 'Budi Daya', 'BUDIDAYA', 17),
(18, 8, 2, 'Kerajinan', 'KERAJINAN', 18),
(19, 8, 2, 'Rekayasana', 'REKAYASA', 19),
(20, 8, 2, 'Pengolahan', 'PENGOLAHAN', 20),
(21, 8, 1, 'Pendidikan Jasmani Olahraga dan Kesehatan', 'PJOK', 21),
(22, 8, 1, 'Matematika Tingkat Lanjut', 'MTK L', 22),
(23, 8, 2, 'Kimia', 'KIM', 23),
(24, 8, 2, 'Fisika', 'FIS', 24),
(25, 8, 2, 'Biologi', 'BIO', 25),
(26, 8, 2, 'Ekonomi', 'EKON', 26),
(27, 8, 2, 'Geografi', 'GEO', 27),
(28, 8, 2, 'Sosiologi', 'SOSIO', 28),
(29, 8, 2, 'Antropologi', 'ANTRO', 29),
(30, 8, 2, 'Bahasa Indonesia Tingkat Lanjut', 'BINDO L', 30),
(31, 8, 2, 'Bahasa Inggris Tingkat Lanjut', 'BING L', 31),
(32, 8, 2, 'Bahasa Jerman', 'BAJER', 32),
(33, 8, 2, 'Bahasa Korea', 'KAKOR', 33),
(34, 8, 2, 'Bahasa Arab', 'BARAB', 34),
(35, 8, 2, 'Bahasa Mandarin', 'BAMAN', 35),
(36, 8, 2, 'Bahasa Jepang', 'BAJEP', 36),
(37, 8, 2, 'Bahasa Perancis', 'BAPRAN', 37),
(38, 8, 1, 'Muatan Lokal', 'MULOK', 38);

-- --------------------------------------------------------

--
-- Struktur dari tabel `mapel_kelas`
--

CREATE TABLE `mapel_kelas` (
  `id_mapel_kelas` int(10) NOT NULL,
  `tahun` int(10) NOT NULL,
  `semester` int(10) NOT NULL,
  `id_kelas` int(10) NOT NULL,
  `id_mapel` int(10) NOT NULL,
  `id_user` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `mapel_kelas`
--

INSERT INTO `mapel_kelas` (`id_mapel_kelas`, `tahun`, `semester`, `id_kelas`, `id_mapel`, `id_user`) VALUES
(29, 1, 1, 1, 1, 0),
(30, 1, 1, 1, 39, 0),
(31, 1, 1, 1, 7, 14),
(32, 1, 1, 1, 8, 0),
(33, 1, 1, 1, 10, 0),
(34, 1, 1, 1, 12, 14),
(35, 1, 1, 1, 13, 0),
(36, 1, 1, 1, 16, 0),
(37, 1, 1, 1, 17, 0),
(38, 1, 1, 1, 18, 0),
(39, 1, 1, 1, 21, 0),
(41, 1, 1, 1, 38, 0),
(48, 1, 1, 3, 1, 0),
(49, 1, 1, 3, 7, 20),
(50, 1, 1, 3, 8, 0),
(51, 1, 1, 3, 12, 20),
(52, 1, 1, 3, 13, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `mapel_siswa`
--

CREATE TABLE `mapel_siswa` (
  `id_mapel_siswa` int(10) NOT NULL,
  `tahun` int(10) NOT NULL,
  `semester` int(10) NOT NULL,
  `id_kelas` int(10) NOT NULL,
  `id_mapel` int(10) NOT NULL,
  `id_siswa` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `mapel_siswa`
--

INSERT INTO `mapel_siswa` (`id_mapel_siswa`, `tahun`, `semester`, `id_kelas`, `id_mapel`, `id_siswa`) VALUES
(11, 1, 1, 3, 12, 14);

-- --------------------------------------------------------

--
-- Struktur dari tabel `nilai_as`
--

CREATE TABLE `nilai_as` (
  `id_nilai_as` int(10) NOT NULL,
  `tahun` int(10) NOT NULL,
  `semester` int(10) NOT NULL,
  `id_kelas` int(10) NOT NULL,
  `id_mapel` int(10) NOT NULL,
  `id_siswa` int(10) NOT NULL,
  `nilai` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `nilai_as`
--

INSERT INTO `nilai_as` (`id_nilai_as`, `tahun`, `semester`, `id_kelas`, `id_mapel`, `id_siswa`, `nilai`) VALUES
(18, 1, 1, 1, 7, 7, 80),
(19, 1, 1, 1, 7, 9, 90),
(20, 1, 1, 1, 7, 10, 90),
(21, 1, 1, 1, 7, 12, 85),
(22, 1, 1, 3, 7, 14, 85),
(23, 1, 1, 3, 12, 14, 90);

-- --------------------------------------------------------

--
-- Struktur dari tabel `nilai_assesmen_ppra`
--

CREATE TABLE `nilai_assesmen_ppra` (
  `id_nilai_assesmen_ppra` int(10) NOT NULL,
  `id_proyek_kelas` int(10) NOT NULL,
  `id_nilai_ppra` int(10) NOT NULL,
  `id_sub_nilai_ppra` int(10) NOT NULL,
  `id_siswa` int(10) NOT NULL,
  `nilai` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `nilai_assesmen_ppra`
--

INSERT INTO `nilai_assesmen_ppra` (`id_nilai_assesmen_ppra`, `id_proyek_kelas`, `id_nilai_ppra`, `id_sub_nilai_ppra`, `id_siswa`, `nilai`) VALUES
(1, 1, 20, 1, 7, 2),
(2, 1, 20, 1, 8, 3),
(3, 1, 20, 1, 10, 2),
(4, 1, 20, 6, 7, 1),
(5, 1, 20, 6, 8, 2),
(6, 1, 20, 6, 10, 1),
(7, 1, 21, 9, 7, 4),
(8, 1, 21, 9, 8, 4),
(9, 1, 21, 9, 10, 3),
(10, 1, 21, 10, 7, 4),
(11, 1, 21, 10, 8, 4),
(12, 1, 21, 10, 10, 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `nilai_assesmen_subelemen`
--

CREATE TABLE `nilai_assesmen_subelemen` (
  `id_nilai_assesmen_subelemen` int(10) NOT NULL,
  `id_proyek_kelas` int(10) NOT NULL,
  `id_dimensi` int(10) NOT NULL,
  `id_elemen` int(10) NOT NULL,
  `id_sub_elemen` int(10) NOT NULL,
  `id_siswa` int(10) NOT NULL,
  `nilai` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `nilai_assesmen_subelemen`
--

INSERT INTO `nilai_assesmen_subelemen` (`id_nilai_assesmen_subelemen`, `id_proyek_kelas`, `id_dimensi`, `id_elemen`, `id_sub_elemen`, `id_siswa`, `nilai`) VALUES
(18, 6, 1, 1, 3, 14, 3),
(19, 6, 1, 3, 6, 14, 2),
(20, 6, 2, 6, 12, 14, 1),
(21, 6, 2, 7, 15, 14, 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `nilai_formatif`
--

CREATE TABLE `nilai_formatif` (
  `id_nilai_formatif` int(10) NOT NULL,
  `tahun` int(10) NOT NULL,
  `semester` int(10) NOT NULL,
  `id_kelas` int(10) NOT NULL,
  `id_mapel` int(10) NOT NULL,
  `id_tujuan` int(10) NOT NULL,
  `id_siswa` int(10) NOT NULL,
  `nilai` int(10) NOT NULL,
  `middle` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `nilai_formatif`
--

INSERT INTO `nilai_formatif` (`id_nilai_formatif`, `tahun`, `semester`, `id_kelas`, `id_mapel`, `id_tujuan`, `id_siswa`, `nilai`, `middle`) VALUES
(1, 1, 1, 1, 7, 3, 7, 75, 1),
(2, 1, 1, 1, 7, 3, 9, 80, 1),
(3, 1, 1, 1, 7, 3, 10, 85, 1),
(4, 1, 1, 1, 7, 3, 12, 90, 1),
(5, 1, 1, 1, 7, 4, 7, 75, 1),
(6, 1, 1, 1, 7, 4, 9, 80, 1),
(7, 1, 1, 1, 7, 4, 10, 80, 1),
(8, 1, 1, 1, 7, 4, 12, 80, 1),
(9, 1, 1, 1, 7, 5, 7, 80, 1),
(10, 1, 1, 1, 7, 5, 9, 80, 1),
(11, 1, 1, 1, 7, 5, 10, 80, 1),
(12, 1, 1, 1, 7, 5, 12, 80, 1),
(13, 1, 1, 1, 7, 6, 7, 80, 1),
(14, 1, 1, 1, 7, 6, 9, 65, 1),
(15, 1, 1, 1, 7, 6, 10, 75, 1),
(16, 1, 1, 1, 7, 6, 12, 80, 1),
(17, 1, 1, 3, 7, 12, 14, 90, 1),
(18, 1, 1, 3, 7, 13, 14, 95, 1),
(19, 1, 1, 3, 7, 14, 14, 85, 1),
(20, 1, 1, 3, 12, 18, 14, 80, 1),
(21, 1, 1, 3, 12, 19, 14, 95, 1),
(22, 1, 1, 3, 12, 20, 14, 80, 1),
(23, 1, 1, 3, 12, 21, 14, 90, 0),
(24, 1, 1, 3, 12, 22, 14, 90, 0),
(25, 1, 1, 3, 12, 23, 14, 90, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `nilai_kelas`
--

CREATE TABLE `nilai_kelas` (
  `id_nilai_kelas` int(10) NOT NULL,
  `tahun` int(10) NOT NULL,
  `semester` int(10) NOT NULL,
  `id_kelas` int(10) NOT NULL,
  `id_siswa` int(10) NOT NULL,
  `nilai` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `nilai_kelas`
--

INSERT INTO `nilai_kelas` (`id_nilai_kelas`, `tahun`, `semester`, `id_kelas`, `id_siswa`, `nilai`) VALUES
(25, 1, 1, 3, 14, 31);

-- --------------------------------------------------------

--
-- Struktur dari tabel `nilai_mapel`
--

CREATE TABLE `nilai_mapel` (
  `id_nilai_mapel` int(10) NOT NULL,
  `tahun` int(10) NOT NULL,
  `semester` int(10) NOT NULL,
  `id_kelas` int(10) NOT NULL,
  `id_mapel` int(10) NOT NULL,
  `id_siswa` int(10) NOT NULL,
  `nilai` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `nilai_mapel`
--

INSERT INTO `nilai_mapel` (`id_nilai_mapel`, `tahun`, `semester`, `id_kelas`, `id_mapel`, `id_siswa`, `nilai`) VALUES
(202, 1, 1, 3, 7, 14, 65),
(204, 1, 1, 3, 12, 14, 89);

-- --------------------------------------------------------

--
-- Struktur dari tabel `nilai_mid`
--

CREATE TABLE `nilai_mid` (
  `id_nilai_mid` int(10) NOT NULL,
  `tahun` int(10) NOT NULL,
  `semester` int(10) NOT NULL,
  `id_kelas` int(10) NOT NULL,
  `id_mapel` int(10) NOT NULL,
  `id_siswa` int(10) NOT NULL,
  `nilai` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `nilai_mid`
--

INSERT INTO `nilai_mid` (`id_nilai_mid`, `tahun`, `semester`, `id_kelas`, `id_mapel`, `id_siswa`, `nilai`) VALUES
(10, 1, 1, 1, 7, 7, 80),
(11, 1, 1, 1, 7, 9, 90),
(12, 1, 1, 1, 7, 10, 90),
(13, 1, 1, 1, 7, 12, 85),
(14, 1, 1, 3, 7, 14, 90),
(15, 1, 1, 3, 12, 14, 90);

-- --------------------------------------------------------

--
-- Struktur dari tabel `nilai_ppra`
--

CREATE TABLE `nilai_ppra` (
  `id_nilai_ppra` int(10) NOT NULL,
  `ppra` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `nilai_ppra`
--

INSERT INTO `nilai_ppra` (`id_nilai_ppra`, `ppra`) VALUES
(1, 'Berkeadaban (Ta`addub)'),
(2, 'Keteladanan (Qudwah)'),
(3, 'Kesetaraan (Musawah)'),
(4, 'Dinamis dan inovatif (Tathawwur wa Ibtikar)'),
(5, 'Kewarganegaraan dan kebangsaan (Muwatanah)'),
(6, 'Musyawarah (Syura)'),
(7, 'Adil dan Konsisten (i`tidal)'),
(8, 'Toleransi (Tasamuh)');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembina_eskul`
--

CREATE TABLE `pembina_eskul` (
  `id_pembina` int(10) NOT NULL,
  `tahun` int(10) NOT NULL,
  `semester` int(10) NOT NULL,
  `id_eskul` int(10) NOT NULL,
  `id_user` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `pembina_eskul`
--

INSERT INTO `pembina_eskul` (`id_pembina`, `tahun`, `semester`, `id_eskul`, `id_user`) VALUES
(1, 1, 1, 2, 14),
(3, 1, 1, 5, 20);

-- --------------------------------------------------------

--
-- Struktur dari tabel `presensi`
--

CREATE TABLE `presensi` (
  `id_presensi` int(10) NOT NULL,
  `tahun` int(10) NOT NULL,
  `semester` int(10) NOT NULL,
  `id_kelas` int(10) NOT NULL,
  `id_siswa` int(10) NOT NULL,
  `id_absen` int(10) NOT NULL,
  `jumlah` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `presensi`
--

INSERT INTO `presensi` (`id_presensi`, `tahun`, `semester`, `id_kelas`, `id_siswa`, `id_absen`, `jumlah`) VALUES
(10, 1, 1, 3, 7, 1, 2),
(11, 1, 1, 3, 7, 2, 1),
(12, 1, 1, 3, 7, 3, 1),
(13, 1, 1, 3, 8, 1, 2),
(14, 1, 1, 3, 8, 2, 2),
(15, 1, 1, 3, 8, 3, 2),
(34, 1, 1, 3, 14, 1, 3),
(35, 1, 1, 3, 14, 2, 2),
(36, 1, 1, 3, 14, 3, 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `proyek_kelas`
--

CREATE TABLE `proyek_kelas` (
  `id_proyek_kelas` int(10) NOT NULL,
  `id_sekolah` int(10) NOT NULL,
  `kode` varchar(10) NOT NULL,
  `tahun` int(10) NOT NULL,
  `semester` int(10) NOT NULL,
  `id_kelas` int(10) NOT NULL,
  `id_tema` int(10) NOT NULL,
  `judul` text NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `proyek_kelas`
--

INSERT INTO `proyek_kelas` (`id_proyek_kelas`, `id_sekolah`, `kode`, `tahun`, `semester`, `id_kelas`, `id_tema`, `judul`, `deskripsi`) VALUES
(6, 8, 'EOX5H4', 1, 1, 3, 1, 'asas', 'saasasas');

-- --------------------------------------------------------

--
-- Struktur dari tabel `proyek_mapel`
--

CREATE TABLE `proyek_mapel` (
  `id_proyek_mapel` int(10) NOT NULL,
  `id_proyek_kelas` int(10) NOT NULL,
  `id_mapel` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `proyek_mapel`
--

INSERT INTO `proyek_mapel` (`id_proyek_mapel`, `id_proyek_kelas`, `id_mapel`) VALUES
(36, 4, 1),
(37, 4, 39),
(38, 4, 7),
(39, 4, 8),
(40, 4, 10),
(41, 4, 12),
(42, 5, 7),
(43, 5, 8),
(44, 5, 12),
(45, 6, 1),
(46, 6, 7),
(47, 6, 12),
(48, 0, 1),
(49, 0, 7),
(50, 0, 12);

-- --------------------------------------------------------

--
-- Struktur dari tabel `proyek_subelemen`
--

CREATE TABLE `proyek_subelemen` (
  `id_proyek_subelemen` int(10) NOT NULL,
  `id_proyek_kelas` int(10) NOT NULL,
  `id_dimensi` int(10) NOT NULL,
  `id_elemen` int(10) NOT NULL,
  `id_sub_elemen` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `proyek_subelemen`
--

INSERT INTO `proyek_subelemen` (`id_proyek_subelemen`, `id_proyek_kelas`, `id_dimensi`, `id_elemen`, `id_sub_elemen`) VALUES
(1, 4, 1, 1, 1),
(2, 4, 1, 3, 6),
(3, 4, 2, 7, 14),
(4, 4, 2, 9, 20),
(5, 4, 3, 10, 22),
(6, 4, 3, 10, 25),
(7, 4, 4, 14, 31),
(8, 4, 4, 14, 34),
(9, 4, 5, 16, 38),
(10, 4, 5, 17, 39),
(11, 4, 6, 19, 41),
(12, 6, 1, 1, 3),
(13, 6, 1, 3, 6),
(14, 6, 2, 6, 12),
(15, 6, 2, 7, 15),
(16, 6, 3, 10, 22),
(17, 6, 3, 11, 26),
(18, 6, 4, 14, 32),
(19, 6, 5, 15, 36),
(20, 6, 5, 15, 37),
(21, 6, 6, 19, 41);

-- --------------------------------------------------------

--
-- Struktur dari tabel `proyek_tema`
--

CREATE TABLE `proyek_tema` (
  `id_tema` int(10) NOT NULL,
  `tema` text COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `proyek_tema`
--

INSERT INTO `proyek_tema` (`id_tema`, `tema`) VALUES
(1, 'Gaya Hidup Berkelanjutan'),
(2, 'Kearifan Lokal'),
(3, 'Bhinneka Tunggal Ika'),
(4, 'Bangunlah Jiwa dan Raganya'),
(5, 'Suara Demokrasi'),
(6, 'Rekayasa dan Teknologi'),
(7, 'Kewirausahaan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sekolah`
--

CREATE TABLE `sekolah` (
  `id_sekolah` int(10) NOT NULL,
  `npsn` text NOT NULL,
  `nama` text NOT NULL,
  `id_jenjang` int(10) NOT NULL,
  `bentuk_sekolah` int(10) NOT NULL,
  `yayasan` text NOT NULL,
  `website` text NOT NULL,
  `alamat` text NOT NULL,
  `email` text NOT NULL,
  `kontak` text NOT NULL,
  `desa` text NOT NULL,
  `kecamatan` text NOT NULL,
  `kabupaten` text NOT NULL,
  `provinsi` text NOT NULL,
  `tahun` int(10) NOT NULL,
  `semester` int(10) NOT NULL,
  `logo` text NOT NULL,
  `kop` text NOT NULL,
  `lokasi_ttd_dokumen` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `sekolah`
--

INSERT INTO `sekolah` (`id_sekolah`, `npsn`, `nama`, `id_jenjang`, `bentuk_sekolah`, `yayasan`, `website`, `alamat`, `email`, `kontak`, `desa`, `kecamatan`, `kabupaten`, `provinsi`, `tahun`, `semester`, `logo`, `kop`, `lokasi_ttd_dokumen`) VALUES
(3, '50301884', 'Madrasah Ibtidaiyah Daruttaqwa Witihama', 1, 1, 'YAYASAN DARUTTAQWA WITIHAMA', 'mistithama.sch.id', 'Jln. Taman Siswa No. 01', 'miswitihama@gmail.com', '081288348595', 'Pledo', 'Witihama', 'Flores Timur', 'Nusa Tenggara Timur', 1, 1, '50301884-logo_kemenag.png', '50301884-contoh kop2.jpg', 2),
(8, '50301889', 'SMP Contoh', 2, 1, '', '-', '-', 'smpcontoh@gmail.com', '-', '-', '-', '-', '-', 1, 1, '50301889-DINAS.png', '', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `semester`
--

CREATE TABLE `semester` (
  `id_semester` int(10) NOT NULL,
  `semester` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `semester`
--

INSERT INTO `semester` (`id_semester`, `semester`) VALUES
(1, 'Ganjil'),
(2, 'Genap');

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` int(10) NOT NULL,
  `id_sekolah` int(10) NOT NULL,
  `nama_siswa` text NOT NULL,
  `nis` text NOT NULL,
  `nisn` text NOT NULL,
  `kelamin` int(10) DEFAULT NULL,
  `agama` int(10) DEFAULT NULL,
  `tempat_lahir` text NOT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text NOT NULL,
  `kontak_siswa` text NOT NULL,
  `hub_keluarga` int(10) NOT NULL,
  `jumlah_saudara` int(10) NOT NULL,
  `anak_ke` int(10) NOT NULL,
  `nama_ayah` text NOT NULL,
  `nama_ibu` text NOT NULL,
  `alamat_ortu` text NOT NULL,
  `kontak_ortu` text NOT NULL,
  `pekerjaan_ayah` text NOT NULL,
  `pekerjaan_ibu` text NOT NULL,
  `nama_wali` text NOT NULL,
  `alamat_wali` text NOT NULL,
  `pekerjaan_wali` text NOT NULL,
  `kontak_wali` text NOT NULL,
  `sekolah_asal` text NOT NULL,
  `terima_kelas` int(10) NOT NULL,
  `terima_tanggal` date DEFAULT NULL,
  `username` text NOT NULL,
  `pass` text NOT NULL,
  `password` varchar(250) NOT NULL,
  `foto` text NOT NULL,
  `aktif` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `siswa`
--

INSERT INTO `siswa` (`id_siswa`, `id_sekolah`, `nama_siswa`, `nis`, `nisn`, `kelamin`, `agama`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `kontak_siswa`, `hub_keluarga`, `jumlah_saudara`, `anak_ke`, `nama_ayah`, `nama_ibu`, `alamat_ortu`, `kontak_ortu`, `pekerjaan_ayah`, `pekerjaan_ibu`, `nama_wali`, `alamat_wali`, `pekerjaan_wali`, `kontak_wali`, `sekolah_asal`, `terima_kelas`, `terima_tanggal`, `username`, `pass`, `password`, `foto`, `aktif`) VALUES
(7, 3, 'Contoh 1', '0034', '0009281839', 1, 1, 'Lahad Datu', '2012-10-21', 'Desa Sukutokan, Kec. Kelubagolit', '081288348595', 1, 3, 2, 'Ayah Contoh 1', 'Ibu Contoh 1', 'Alamat Ortu Contoh 1', '081288348595', 'Pekerjaan Ayah Contoh 1', 'Pekerjaan Ibu Contoh 1', '-', '-', '-', '-', 'SMP NEGERI 1 CONTOH 1', 0, '0000-00-00', '0009281839', '2012-10-21', '$2y$10$8tjNrSE94DFZI.fJifl.NOuSkX22CVZylSrgYjYVoWG.5ciyuECi6', '', 1),
(8, 3, 'Contoh 2', '0035', '0009281840', 1, 1, 'Lahad Datu', '2012-10-21', 'Desa Sukutokan, Kec. Kelubagolit', '081288348595', 1, 3, 2, 'Ayah Contoh 1', 'Ibu Contoh 1', 'Alamat Ortu Contoh 1', '081288348595', 'Pekerjaan Ayah Contoh 1', 'Pekerjaan Ibu Contoh 1', '-', '-', '-', '-', 'SMP NEGERI 1 CONTOH 1', 0, '0000-00-00', '0009281840', '2012-10-21', '$2y$10$00u1POnEQICBAfgKhggEnOxmKEnO.sfeyHT6jDM05VJzWo9pEsyfO', '', 1),
(9, 3, 'Contoh 3', '0036', '0009281841', 2, 1, 'Lahad Datu', '2012-10-21', 'Desa Sukutokan, Kec. Kelubagolit', '081288348595', 1, 3, 2, 'Ayah Contoh 1', 'Ibu Contoh 1', 'Alamat Ortu Contoh 1', '081288348595', 'Pekerjaan Ayah Contoh 1', 'Pekerjaan Ibu Contoh 1', '-', '-', '-', '-', 'SMP NEGERI 1 CONTOH 1', 0, '0000-00-00', '0009281841', '2012-10-21', '$2y$10$8E5.5bXWBA1GQeTv3ntlQueMGb9hbCZrWqPrDS4bq4i1vp2UEFdme', '', 1),
(10, 3, 'Contoh 4', '0037', '0009281842', 1, 2, 'Lahad Datu', '2012-10-21', 'Desa Sukutokan, Kec. Kelubagolit', '081288348595', 1, 3, 2, 'Ayah Contoh 1', 'Ibu Contoh 1', 'Alamat Ortu Contoh 1', '081288348595', 'Pekerjaan Ayah Contoh 1', 'Pekerjaan Ibu Contoh 1', '-', '-', '-', '-', 'SMP NEGERI 1 CONTOH 1', 0, '0000-00-00', '0009281842', '2012-10-21', '$2y$10$Y06p5f2wg3LN06Yr/Ee12.v1bEEQu2aVdQvzU.uiNb18ZbEWfj9We', '', 1),
(11, 3, 'Contoh 5', '0038', '0009281843', 1, 1, 'Lahad Datu', '2012-10-21', 'Desa Sukutokan, Kec. Kelubagolit', '081288348595', 1, 3, 2, 'Ayah Contoh 1', 'Ibu Contoh 1', 'Alamat Ortu Contoh 1', '081288348595', 'Pekerjaan Ayah Contoh 1', 'Pekerjaan Ibu Contoh 1', '-', '-', '-', '-', 'SMP NEGERI 1 CONTOH 1', 0, '0000-00-00', '0009281843', '2012-10-21', '$2y$10$qXMM3ehTu6v2xwofxJHUwuCJDzvLm//pM1.xBMSIDUoZ7y7SMEAQK', '', 1),
(12, 3, 'Contoh Siswa 1', '0213', '00082193189', 1, 1, 'Tempat Lahir Contoh 1', '2018-06-28', 'Alamat Siswa 1', '081288348595', 1, 2, 1, 'Ayah Siswa 1', 'Ibu Siswa 1', 'Alamat Orang Tua Siswa 1', '081288348595', 'Pekerjaan Ayah Siswa 1', 'Pekerjaan Ibu Siswa 1', '-', '-', '--', '-', '-', 1, '2023-07-07', '00082193189', '2018-06-28', '$2y$10$fh2Jclo45fiNL0K.8XL7d.jNLwFwHzCl.yfeR9aRyxgwXnfGt2V26', '', 1),
(13, 3, 'Contoh 6', '0034', '0009281862', 1, 1, 'Lahad Datu', '2012-10-21', 'Desa Sukutokan, Kec. Kelubagolit', '081288348595', 1, 3, 2, 'Ayah Contoh 1', 'Ibu Contoh 1', 'Alamat Ortu Contoh 1', '081288348595', 'Pekerjaan Ayah Contoh 1', 'Pekerjaan Ibu Contoh 1', '-', '-', '-', '-', 'SMP NEGERI 1 CONTOH 1', 0, '0000-00-00', '0009281862', '2012-10-21', '$2y$10$5vK3VxsdiW5b63Ev3AjeleB/VEVdYkWTZDW5opUQZ0TVVOONz.TvG', '', 1),
(14, 8, 'Contoh 6', '0034', '0009281862', 1, 1, 'Lahad Datu', '2012-10-21', 'Desa Sukutokan, Kec. Kelubagolit', '081288348595', 1, 3, 2, 'Ayah Contoh 1', 'Ibu Contoh 1', 'Alamat Ortu Contoh 1', '081288348595', 'Pekerjaan Ayah Contoh 1', 'Pekerjaan Ibu Contoh 1', '-', '-', '-', '-', 'SMP NEGERI 1 CONTOH 1', 1, '2023-09-29', '0009281862', '2012-10-21', '$2y$10$Unjieylj3BljBPZsDqX8Y..2hiQBoIsvHbwZhRGDwdKNd0Zn4f.Bi', '', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa_eskul`
--

CREATE TABLE `siswa_eskul` (
  `id_siswa_eskul` int(10) NOT NULL,
  `tahun` int(10) NOT NULL,
  `semester` int(10) NOT NULL,
  `id_eskul` int(10) NOT NULL,
  `id_siswa` int(10) NOT NULL,
  `predikat` int(10) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `siswa_eskul`
--

INSERT INTO `siswa_eskul` (`id_siswa_eskul`, `tahun`, `semester`, `id_eskul`, `id_siswa`, `predikat`, `keterangan`) VALUES
(10, 1, 1, 2, 7, 0, ''),
(11, 1, 1, 2, 9, 0, ''),
(12, 1, 1, 2, 10, 0, ''),
(14, 1, 1, 2, 12, 0, ''),
(16, 1, 1, 5, 14, 0, '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa_kelas`
--

CREATE TABLE `siswa_kelas` (
  `id_siswa_kelas` int(10) NOT NULL,
  `tahun` int(10) NOT NULL,
  `semester` int(10) NOT NULL,
  `id_kelas` int(10) NOT NULL,
  `id_siswa` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `siswa_kelas`
--

INSERT INTO `siswa_kelas` (`id_siswa_kelas`, `tahun`, `semester`, `id_kelas`, `id_siswa`) VALUES
(4, 1, 1, 1, 7),
(5, 1, 1, 1, 9),
(6, 1, 1, 1, 10),
(7, 1, 1, 1, 12),
(10, 1, 1, 3, 14);

-- --------------------------------------------------------

--
-- Struktur dari tabel `sub_elemen`
--

CREATE TABLE `sub_elemen` (
  `id_sub_elemen` int(10) NOT NULL,
  `id_dimensi` int(10) NOT NULL,
  `id_elemen` int(10) NOT NULL,
  `kode` text NOT NULL,
  `sub_elemen` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `sub_elemen`
--

INSERT INTO `sub_elemen` (`id_sub_elemen`, `id_dimensi`, `id_elemen`, `kode`, `sub_elemen`) VALUES
(1, 1, 1, '01.01.01', 'Mengenal dan Mencintai Tuhan Yang Maha Esa'),
(2, 1, 1, '01.01.02', 'Pemahaman Agama/Kepercayaan'),
(3, 1, 1, '01.01.03', 'Pelaksanaan Ritual Ibadah'),
(4, 1, 2, '01.02.01', 'Integritas'),
(5, 1, 2, '01.02.02', 'Merawat Diri secara Fisik, Mental dan Spiritual'),
(6, 1, 3, '01.03.01', 'Mengutamakan persamaan dengan orang lain dan menghargai perbedaan'),
(7, 1, 3, '01.03.02', 'Berempati kepada orang lain'),
(8, 1, 4, '01.04.01', 'Memahami Keterhubungan Ekosistem Bumi'),
(9, 1, 4, '01.04.02', 'Menjaga Lingkungan Alam Sekitar'),
(10, 1, 5, '01.05.01', 'Melaksanakan Hak dan Kewajiban sebagai Warga Negara Indonesia'),
(11, 2, 6, '02.06.01', 'Mendalami budaya dan identitas budaya'),
(12, 2, 6, '02.06.02', 'Mengeksplorasi dan membandingkan pengetahuan budaya, kepercayaan, serta praktiknya'),
(13, 2, 6, '02.06.03', 'Menumbuhkan rasa menghormati terhadap keanekaragaman budaya'),
(14, 2, 7, '02.07.01', 'Berkomunikasi antar budaya'),
(15, 2, 7, '02.07.02', 'Mempertimbangkan dan menumbuhkan berbagai perspektif'),
(16, 2, 8, '02.08.01', 'Refleksi terhadap pengalaman kebinekaan'),
(17, 2, 8, '02.08.02', 'Menghilangkan stereotip dan prasangka'),
(18, 2, 8, '02.08.03', 'Menyelaraskan perbedaan budaya'),
(19, 2, 9, '02.09.01', 'Aktif membangun masyarakat yang inklusif, adil, dan berkelanjutan'),
(20, 2, 9, '02.09.02', 'Berpartisipasi dalam proses pengambilan keputusan bersama'),
(21, 2, 9, '02.09.03', 'Memahami peran individu dalam demokrasi'),
(22, 3, 10, '03.10.01', 'Kerja sama'),
(23, 3, 10, '03.10.02', 'Komunikasi untuk mencapai tujuan bersama'),
(24, 3, 10, '03.10.03', 'Saling-ketergantungan positif'),
(25, 3, 10, '03.10.04', 'Koordinasi Sosial'),
(26, 3, 11, '03.11.01', 'Tanggap terhadap lingkungan Sosial'),
(27, 3, 11, '03.11.02', 'Persepsi sosial'),
(28, 3, 12, '03.12.01', 'Berbagi'),
(29, 4, 13, '04.13.01', 'Mengenali kualitas dan minat diri serta tantangan yang dihadapi'),
(30, 4, 13, '04.13.02', 'Mengembangkan refleksi diri'),
(31, 4, 14, '04.14.01', 'Regulasi emosi'),
(32, 4, 14, '04.14.02', 'Penetapan tujuan belajar, prestasi, dan pengembangan diri serta rencana strategis untuk mencapainya'),
(33, 4, 14, '04.14.03', 'Menunjukkan inisiatif dan bekerja secara mandiri'),
(34, 4, 14, '04.14.04', 'Mengembangkan pengendalian dan disiplin diri'),
(35, 4, 14, '04.14.05', 'Percaya diri, tangguh (resilient), dan adaptif'),
(36, 5, 15, '05.15.01', 'Mengajukan pertanyaan'),
(37, 5, 15, '05.15.02', 'Mengidentifikasi, mengklarifikasi, dan mengolah informasi dan gagasan'),
(38, 5, 16, '05.16.01', 'Menganalisis dan mengevaluasi penalaran dan prosedurnya'),
(39, 5, 17, '05.17.01', 'Merefleksi dan mengevaluasi pemikirannya sendiri'),
(40, 6, 18, '06.18.01', 'Menghasilkan gagasan yang orisinal'),
(41, 6, 19, '06.19.01', 'Menghasilkan karya dan tindakan yang orisinal'),
(42, 6, 20, '06.20.01', 'Memiliki keluwesan berpikir dalam mencari alternatif solusi permasalahan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sub_nilai_ppra`
--

CREATE TABLE `sub_nilai_ppra` (
  `id_sub_nilai_ppra` int(10) NOT NULL,
  `id_nilai_ppra` int(10) NOT NULL,
  `sub_nilai` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tahun_pelajaran`
--

CREATE TABLE `tahun_pelajaran` (
  `id_tahun_pelajaran` int(10) NOT NULL,
  `tahun_pelajaran` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tahun_pelajaran`
--

INSERT INTO `tahun_pelajaran` (`id_tahun_pelajaran`, `tahun_pelajaran`) VALUES
(1, '2023-2024'),
(2, '2024-2025'),
(3, '2025-2026'),
(4, '2026-2027');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tgl_raport`
--

CREATE TABLE `tgl_raport` (
  `id_tgl_raport` int(10) NOT NULL,
  `id_sekolah` int(10) NOT NULL,
  `tahun` int(10) NOT NULL,
  `semester` int(10) NOT NULL,
  `tgl_mid` date NOT NULL,
  `tgl_semester` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tgl_raport`
--

INSERT INTO `tgl_raport` (`id_tgl_raport`, `id_sekolah`, `tahun`, `semester`, `tgl_mid`, `tgl_semester`) VALUES
(1, 8, 1, 1, '2023-10-18', '2023-12-20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tingkat`
--

CREATE TABLE `tingkat` (
  `id_tingkat` int(10) NOT NULL,
  `id_jenjang` int(10) NOT NULL,
  `tingkat` text NOT NULL,
  `fase` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tingkat`
--

INSERT INTO `tingkat` (`id_tingkat`, `id_jenjang`, `tingkat`, `fase`) VALUES
(1, 1, '1', 'A'),
(2, 1, '2', 'A'),
(3, 1, '3', 'B'),
(4, 1, '4', 'B'),
(5, 1, '5', 'C'),
(6, 1, '6', 'C'),
(7, 2, '7', 'D'),
(8, 2, '8', 'D'),
(9, 2, '9', 'D'),
(10, 3, '10', 'E'),
(11, 3, '11', 'F'),
(12, 3, '12', 'F');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tujuan_pembelajaran`
--

CREATE TABLE `tujuan_pembelajaran` (
  `id_tujuan` int(10) NOT NULL,
  `tahun` int(10) NOT NULL,
  `semester` int(10) NOT NULL,
  `id_kelas` int(10) NOT NULL,
  `id_mapel` int(10) NOT NULL,
  `urutan` int(10) NOT NULL,
  `tujuan` text NOT NULL,
  `kktp` int(10) NOT NULL,
  `mid` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tujuan_pembelajaran`
--

INSERT INTO `tujuan_pembelajaran` (`id_tujuan`, `tahun`, `semester`, `id_kelas`, `id_mapel`, `urutan`, `tujuan`, `kktp`, `mid`) VALUES
(3, 1, 1, 1, 7, 1, 'Tujuan Pembelajaran 1 Mapel Bindo 1A', 75, 1),
(4, 1, 1, 1, 7, 2, 'Tujuan Pembelajaran 2 Mapel Bindo 1A', 75, 1),
(5, 1, 1, 1, 7, 3, 'Tujuan Pembelajaran 3 Mapel Bindo 1A', 70, 1),
(6, 1, 1, 1, 7, 4, 'Contoh TP PAI kelas 1 nomor 4', 70, 1),
(7, 1, 1, 1, 7, 5, 'Contoh TP PAI kelas 5 nomor 6', 70, 0),
(8, 1, 1, 1, 7, 6, 'Contoh TP PAI kelas 5 nomor 7', 75, 0),
(9, 1, 1, 1, 7, 7, 'Contoh TP PAI kelas 5 nomor 8', 75, 0),
(10, 1, 1, 1, 7, 8, 'Contoh TP PAI kelas 5 nomor 9', 75, 0),
(11, 1, 1, 1, 7, 9, 'Contoh TP PAI kelas 5 nomor 10', 75, 0),
(12, 1, 1, 3, 7, 1, 'Contoh TP PAI kelas 5 nomor 5', 70, 1),
(13, 1, 1, 3, 7, 2, 'Contoh TP PAI kelas 5 nomor 6', 70, 1),
(14, 1, 1, 3, 7, 3, 'Contoh TP PAI kelas 5 nomor 7', 75, 1),
(15, 1, 1, 3, 7, 7, 'Contoh TP PAI kelas 5 nomor 8', 75, 0),
(16, 1, 1, 3, 7, 4, 'Contoh TP PAI kelas 5 nomor 9', 75, 0),
(17, 1, 1, 3, 7, 9, 'Contoh TP PAI kelas 5 nomor 10', 75, 0),
(18, 1, 1, 3, 12, 1, 'Contoh TP PAI kelas 5 nomor 5', 70, 1),
(19, 1, 1, 3, 12, 2, 'Contoh TP PAI kelas 5 nomor 6', 70, 1),
(20, 1, 1, 3, 12, 3, 'Contoh TP PAI kelas 5 nomor 7', 75, 1),
(21, 1, 1, 3, 12, 4, 'Contoh TP PAI kelas 5 nomor 8', 75, 0),
(22, 1, 1, 3, 12, 5, 'Contoh TP PAI kelas 5 nomor 9', 75, 0),
(23, 1, 1, 3, 12, 6, 'Contoh TP PAI kelas 5 nomor 10', 75, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(10) NOT NULL,
  `id_sekolah` int(10) NOT NULL,
  `jabatan` int(10) NOT NULL,
  `nama` text NOT NULL,
  `nip` text NOT NULL,
  `nuptk` text NOT NULL,
  `username` text NOT NULL,
  `kontak` text NOT NULL,
  `pass` text NOT NULL,
  `password` varchar(250) NOT NULL,
  `foto` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `id_sekolah`, `jabatan`, `nama`, `nip`, `nuptk`, `username`, `kontak`, `pass`, `password`, `foto`) VALUES
(1, 3, 4, 'Ama B. Mohamad', '-', '-', 'admin1@gmail.com', '081288348595', 'admin1', '$2y$10$6SEVjqPJsvJTsaai/XaDyesQyRUV5MWk7UnyrhaxfVdGlNJIqp93O', ''),
(14, 3, 3, 'NUR AFNI, S.Pd', '-', '-', 'nurafni@gmail.com', '081288348595', '5OP3S1', '$2y$10$DXMCrF9tBS9rMmUWGHApm.jMnCbsyYTLEF1i/r11XyDD4/dZH38qa', ''),
(15, 3, 3, 'Yusuf Al Faribi', '-', '-', 'yusuf@gmail.com', '081288348595', 'yusuf1', '$2y$10$MAi4sdfZ9DR6YVSwDIB2WOx4ArZHkZHxTFj3CRIODiTn4rwuiYCJe', ''),
(18, 8, 4, 'Operator SMP', '-', '-', 'smpcontoh@gmail.com', '', 'JQRBQD', '$2y$10$XN192224NmkfEG6d9X14GeSzfhPgtyiDjKhe6loydNg7wXO5MMP3G', ''),
(19, 0, 9, 'Ama B. Mohamad', '-', '-', 'admin@gmail.com', '081288348595', 'admin1', '$2y$10$6SEVjqPJsvJTsaai/XaDyesQyRUV5MWk7UnyrhaxfVdGlNJIqp93O', ''),
(20, 8, 3, 'ST. RAHMAH, S.Pd.', '-', '-', 'strahmah@gmail.com', '081288348595', 'V536MV', '$2y$10$jVPSBGzaxlpo2wPIsicUkO0LtPJl723r1jf5LmGb6oH1TwP1InVMm', '');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `absen`
--
ALTER TABLE `absen`
  ADD PRIMARY KEY (`id_absen`);

--
-- Indeks untuk tabel `bentuk_sekolah`
--
ALTER TABLE `bentuk_sekolah`
  ADD PRIMARY KEY (`id_bentuk_sekolah`);

--
-- Indeks untuk tabel `dimensi`
--
ALTER TABLE `dimensi`
  ADD PRIMARY KEY (`id_dimensi`);

--
-- Indeks untuk tabel `elemen`
--
ALTER TABLE `elemen`
  ADD PRIMARY KEY (`id_elemen`);

--
-- Indeks untuk tabel `eskul`
--
ALTER TABLE `eskul`
  ADD PRIMARY KEY (`id_eskul`);

--
-- Indeks untuk tabel `jenjang`
--
ALTER TABLE `jenjang`
  ADD PRIMARY KEY (`id_jenjang`);

--
-- Indeks untuk tabel `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id_kelas`);

--
-- Indeks untuk tabel `kelompok_mapel`
--
ALTER TABLE `kelompok_mapel`
  ADD PRIMARY KEY (`id_kelompok`);

--
-- Indeks untuk tabel `kepala_sekolah`
--
ALTER TABLE `kepala_sekolah`
  ADD PRIMARY KEY (`id_kepala_sekolah`);

--
-- Indeks untuk tabel `level`
--
ALTER TABLE `level`
  ADD PRIMARY KEY (`id_level`);

--
-- Indeks untuk tabel `mapel`
--
ALTER TABLE `mapel`
  ADD PRIMARY KEY (`id_mapel`);

--
-- Indeks untuk tabel `mapel_kelas`
--
ALTER TABLE `mapel_kelas`
  ADD PRIMARY KEY (`id_mapel_kelas`);

--
-- Indeks untuk tabel `mapel_siswa`
--
ALTER TABLE `mapel_siswa`
  ADD PRIMARY KEY (`id_mapel_siswa`);

--
-- Indeks untuk tabel `nilai_as`
--
ALTER TABLE `nilai_as`
  ADD PRIMARY KEY (`id_nilai_as`);

--
-- Indeks untuk tabel `nilai_assesmen_ppra`
--
ALTER TABLE `nilai_assesmen_ppra`
  ADD PRIMARY KEY (`id_nilai_assesmen_ppra`);

--
-- Indeks untuk tabel `nilai_assesmen_subelemen`
--
ALTER TABLE `nilai_assesmen_subelemen`
  ADD PRIMARY KEY (`id_nilai_assesmen_subelemen`);

--
-- Indeks untuk tabel `nilai_formatif`
--
ALTER TABLE `nilai_formatif`
  ADD PRIMARY KEY (`id_nilai_formatif`);

--
-- Indeks untuk tabel `nilai_kelas`
--
ALTER TABLE `nilai_kelas`
  ADD PRIMARY KEY (`id_nilai_kelas`);

--
-- Indeks untuk tabel `nilai_mapel`
--
ALTER TABLE `nilai_mapel`
  ADD PRIMARY KEY (`id_nilai_mapel`);

--
-- Indeks untuk tabel `nilai_mid`
--
ALTER TABLE `nilai_mid`
  ADD PRIMARY KEY (`id_nilai_mid`);

--
-- Indeks untuk tabel `nilai_ppra`
--
ALTER TABLE `nilai_ppra`
  ADD PRIMARY KEY (`id_nilai_ppra`);

--
-- Indeks untuk tabel `pembina_eskul`
--
ALTER TABLE `pembina_eskul`
  ADD PRIMARY KEY (`id_pembina`);

--
-- Indeks untuk tabel `presensi`
--
ALTER TABLE `presensi`
  ADD PRIMARY KEY (`id_presensi`);

--
-- Indeks untuk tabel `proyek_kelas`
--
ALTER TABLE `proyek_kelas`
  ADD PRIMARY KEY (`id_proyek_kelas`);

--
-- Indeks untuk tabel `proyek_mapel`
--
ALTER TABLE `proyek_mapel`
  ADD PRIMARY KEY (`id_proyek_mapel`);

--
-- Indeks untuk tabel `proyek_subelemen`
--
ALTER TABLE `proyek_subelemen`
  ADD PRIMARY KEY (`id_proyek_subelemen`);

--
-- Indeks untuk tabel `proyek_tema`
--
ALTER TABLE `proyek_tema`
  ADD PRIMARY KEY (`id_tema`);

--
-- Indeks untuk tabel `sekolah`
--
ALTER TABLE `sekolah`
  ADD PRIMARY KEY (`id_sekolah`);

--
-- Indeks untuk tabel `semester`
--
ALTER TABLE `semester`
  ADD PRIMARY KEY (`id_semester`);

--
-- Indeks untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id_siswa`);

--
-- Indeks untuk tabel `siswa_eskul`
--
ALTER TABLE `siswa_eskul`
  ADD PRIMARY KEY (`id_siswa_eskul`);

--
-- Indeks untuk tabel `siswa_kelas`
--
ALTER TABLE `siswa_kelas`
  ADD PRIMARY KEY (`id_siswa_kelas`);

--
-- Indeks untuk tabel `sub_elemen`
--
ALTER TABLE `sub_elemen`
  ADD PRIMARY KEY (`id_sub_elemen`);

--
-- Indeks untuk tabel `sub_nilai_ppra`
--
ALTER TABLE `sub_nilai_ppra`
  ADD PRIMARY KEY (`id_sub_nilai_ppra`);

--
-- Indeks untuk tabel `tahun_pelajaran`
--
ALTER TABLE `tahun_pelajaran`
  ADD PRIMARY KEY (`id_tahun_pelajaran`);

--
-- Indeks untuk tabel `tgl_raport`
--
ALTER TABLE `tgl_raport`
  ADD PRIMARY KEY (`id_tgl_raport`);

--
-- Indeks untuk tabel `tingkat`
--
ALTER TABLE `tingkat`
  ADD PRIMARY KEY (`id_tingkat`);

--
-- Indeks untuk tabel `tujuan_pembelajaran`
--
ALTER TABLE `tujuan_pembelajaran`
  ADD PRIMARY KEY (`id_tujuan`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `absen`
--
ALTER TABLE `absen`
  MODIFY `id_absen` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `bentuk_sekolah`
--
ALTER TABLE `bentuk_sekolah`
  MODIFY `id_bentuk_sekolah` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `dimensi`
--
ALTER TABLE `dimensi`
  MODIFY `id_dimensi` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `elemen`
--
ALTER TABLE `elemen`
  MODIFY `id_elemen` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `eskul`
--
ALTER TABLE `eskul`
  MODIFY `id_eskul` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `jenjang`
--
ALTER TABLE `jenjang`
  MODIFY `id_jenjang` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id_kelas` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `kelompok_mapel`
--
ALTER TABLE `kelompok_mapel`
  MODIFY `id_kelompok` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `kepala_sekolah`
--
ALTER TABLE `kepala_sekolah`
  MODIFY `id_kepala_sekolah` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `level`
--
ALTER TABLE `level`
  MODIFY `id_level` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `mapel`
--
ALTER TABLE `mapel`
  MODIFY `id_mapel` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT untuk tabel `mapel_kelas`
--
ALTER TABLE `mapel_kelas`
  MODIFY `id_mapel_kelas` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT untuk tabel `mapel_siswa`
--
ALTER TABLE `mapel_siswa`
  MODIFY `id_mapel_siswa` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `nilai_as`
--
ALTER TABLE `nilai_as`
  MODIFY `id_nilai_as` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `nilai_assesmen_ppra`
--
ALTER TABLE `nilai_assesmen_ppra`
  MODIFY `id_nilai_assesmen_ppra` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `nilai_assesmen_subelemen`
--
ALTER TABLE `nilai_assesmen_subelemen`
  MODIFY `id_nilai_assesmen_subelemen` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `nilai_formatif`
--
ALTER TABLE `nilai_formatif`
  MODIFY `id_nilai_formatif` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `nilai_kelas`
--
ALTER TABLE `nilai_kelas`
  MODIFY `id_nilai_kelas` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `nilai_mapel`
--
ALTER TABLE `nilai_mapel`
  MODIFY `id_nilai_mapel` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=206;

--
-- AUTO_INCREMENT untuk tabel `nilai_mid`
--
ALTER TABLE `nilai_mid`
  MODIFY `id_nilai_mid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `nilai_ppra`
--
ALTER TABLE `nilai_ppra`
  MODIFY `id_nilai_ppra` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `pembina_eskul`
--
ALTER TABLE `pembina_eskul`
  MODIFY `id_pembina` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `presensi`
--
ALTER TABLE `presensi`
  MODIFY `id_presensi` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT untuk tabel `proyek_kelas`
--
ALTER TABLE `proyek_kelas`
  MODIFY `id_proyek_kelas` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `proyek_mapel`
--
ALTER TABLE `proyek_mapel`
  MODIFY `id_proyek_mapel` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT untuk tabel `proyek_subelemen`
--
ALTER TABLE `proyek_subelemen`
  MODIFY `id_proyek_subelemen` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `proyek_tema`
--
ALTER TABLE `proyek_tema`
  MODIFY `id_tema` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `sekolah`
--
ALTER TABLE `sekolah`
  MODIFY `id_sekolah` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `semester`
--
ALTER TABLE `semester`
  MODIFY `id_semester` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id_siswa` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `siswa_eskul`
--
ALTER TABLE `siswa_eskul`
  MODIFY `id_siswa_eskul` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `siswa_kelas`
--
ALTER TABLE `siswa_kelas`
  MODIFY `id_siswa_kelas` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `sub_elemen`
--
ALTER TABLE `sub_elemen`
  MODIFY `id_sub_elemen` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT untuk tabel `sub_nilai_ppra`
--
ALTER TABLE `sub_nilai_ppra`
  MODIFY `id_sub_nilai_ppra` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `tahun_pelajaran`
--
ALTER TABLE `tahun_pelajaran`
  MODIFY `id_tahun_pelajaran` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tgl_raport`
--
ALTER TABLE `tgl_raport`
  MODIFY `id_tgl_raport` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `tingkat`
--
ALTER TABLE `tingkat`
  MODIFY `id_tingkat` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `tujuan_pembelajaran`
--
ALTER TABLE `tujuan_pembelajaran`
  MODIFY `id_tujuan` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
