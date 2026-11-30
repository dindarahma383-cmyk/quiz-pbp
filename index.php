<?php

// Bikin class induk untuk semua anggota sekolah
class AnggotaSekolah
{
    // Nilai tetap tahun ajaran, nggak bisa diubah-ubah
    public const TAHUN_AJARAN = '2026/2027';

    // Nama dibikin private biar nggak bisa diakses atau diubah sembarangan dari luar class
    private string $nama;
    // Properti protected biar tetap aman dari luar, tapi masih bisa dipakai sama class turunannya
    protected string $nis;         // properti bisa diturunkan ke kelas turunannya
    protected string $kodeJurusan; // properti bisa diturunkan ke kelas turunannya
    protected string $statusAkun;  // properti bisa diturunkan ke kelas turunananya

    // bikin objek baru untuk ngisi data awal anggota
    public function __construct(string $nis, string $nama, string $kodeJurusan, string $statusAkun = 'Reguler')
    {
        $this->nis = $nis; // mengisi properti dari paramenter
        $this->setNama($nama); // Fungi nya buat ngeLewatin validasi  biar namanya dipastikan nggak kosong
        $this->kodeJurusan = $kodeJurusan; // menyimpan kode jurusan
        $this->statusAkun = $statusAkun; // menyimpan status akun ke properti
    }

    // Method khusus buat mengatur  mengubah nama dan mengecek biar nggak kosong
    public function setNama(string $nama): void
    {
        $inputBersih = trim($nama); // fungsi untuk menghapus spasi 
        if ($inputBersih === '') { // fungsi untuk mengecek setelah di hapus 
            throw new InvalidArgumentException("Nama tidak boleh kosong.");  // kalau masih kosong akan ada pesan eror 
        }
        $this->nama = $inputBersih; // setelah isi nama akan disimpan ke sebuah properti
    }

    // Kumpulan buat ngambil data properti yang (private/protected)
    public function getNama(): string { return $this->nama; }  //mengambil nilai nama dari properti
    public function getNis(): string { return $this->nis; }   // mengambil  nilai nis dari properti
    public function getKodeJurusan(): string { return $this->kodeJurusan; } // mengambil nilai kode jurusan dari properti
    public function getStatusAkun(): string { return $this->statusAkun; }  // mengambil nila status akun dari properti

    // manggil constant TAHUN_AJARAN 
    public function infoSingkat(): string
    {
        return sprintf("[%s] %s (%s) | %s | TA %s", $this->nis, $this->nama, $this->statusAkun, $this->kodeJurusan, self::TAHUN_AJARAN); // menggagbungkan data pada objek
    }

    // panggil objek yang udah selesai/dihapus dari memori
    public function __destruct() {}
}

// ini fungsi Class turunan yang mewarisi semua sifat dan method dari AnggotaSekolah
class PesertaDidik extends AnggotaSekolah
{
    // Tambahkan properti yang punya  PesertaDidik
    private string $keterangan;

    // Constructor turunan menerima data lengkap  data umum ke constructor induk
    public function __construct(string $nis, string $nama, string $kodeJurusan, string $statusAkun, string $keterangan)
    {
        parent::__construct($nis, $nama, $kodeJurusan, $statusAkun); // fungsi nya untuk memanggil construstor dengan class induk dan langsung terisi
        $this->keterangan = $keterangan;// mengisi properti pada turunan
    }

    // Getter itu buat mengambil isi keterangan pada siswa
    public function getKeterangan(): string { return $this->keterangan; }   // mengambil nilai keterangan

    // meNulis ulang method induk biar  ditambahin keterangan kelas/asal sekolah
    public function infoSingkat(): string
    {
        return parent::infoSingkat() . " | " . $this->keterangan; //menampilkan infosingkat dari class induk
    }
}

// Class kumpulan data sekolah (pakai static biar bisa langsung dipanggil tanpa bikin objek baru)
class DataSekolah
{
    // Daftar  jurusan yang tersedia
    public static array $jurusan = [
        'IPA' => 'ILMU PENGETAHUAN ALAM', // Fungsinya buat mengisi data jurusan
        'IPS' => 'ILMU PENGETAHUAN SOSIAL', // Fungsinya buat mengisi data jurusan
    ];
    // Wadah buat menampung daftar siswa dan nilai pada memori
    public static array $siswa = []; // menampung data siswa di memori
    public static array $nilai = []; // menampung data nilai di memori

    // untuk mengosongkan ulang isi data siswa dan nilai sebelum diisi data terbaru
    public static function resetWadah(): void
    {
        self::$siswa = [];  // menghapus data siswa
        self::$nilai = [];  // mengahapus dta nilai 
    }

    // mengisi objek PesertaDidik data $siswa dan mengecek jurusannya valid atau tidaknya
    public static function catatSiswa(PesertaDidik $peserta): void
    {
        $kode = $peserta->getKodeJurusan(); // fungsi nya buat mengambil kode jurusan dari objeknya
        if (!isset(self::$jurusan[$kode])) {  // mengecek apakah kode jurusan sudah ada
            throw new InvalidArgumentException("Kode jurusan '$kode' tidak terdaftar."); // kalau belum ada akan ada keterangan eror
        }
        self::$siswa[$peserta->getNis()] = [  // fungsinya untuk menyimpan data nis
            'nis'        => $peserta->getNis(), // mengisi data nis dari method 
            'nama'       => $peserta->getNama(), // mengisi data nama dari method
            'status'     => $peserta->getStatusAkun(), // mengisi data staus dari method
            'jurusan'    => $kode,                     // mengisi data jurusan dari variabelnya
            'keterangan' => $peserta->getKeterangan(), // mengisi data keterangan dari method
            'ta'         => PesertaDidik::TAHUN_AJARAN, // meNgambil constant lewat nama class turunan dari tahun ajarannya
        ];
    }

    // mengisi nilai mapel ke isi $nilai kalau NIS siswanya memang terdaftar
    public static function catatNilai(string $nis, string $mapel, int $angka): void
    {
        if (!isset(self::$siswa[$nis])) { // mengecek nis nya sudah terdaftar atau belum 
            throw new InvalidArgumentException("NIS '$nis' belum terdaftar."); // kalau belum terdaftar akan eror nilai tidak di temukan
        }
        self::$nilai[] = ['nis' => $nis, 'mapel' => $mapel, 'nilai' => $angka]; // fungsi buat nambahkan satu baris nilai
    }

    // mengambil semua daftar nilai yang cocok dengan sama NIS siswa tertentu
    public static function ambilNilaiSiswa(string $nis): array
    {
        return array_values(array_filter(self::$nilai, fn($item) => $item['nis'] === $nis)); // buat menampilan nilai nis yang sudah cocok
    } 

    // fungsi dari  kode jurusan jadi nama kepanjangannya misalnya IPA (ILMU PENGETAHUAN ALAM)
    public static function namaJurusan(string $kode): string
    {
        return self::$jurusan[$kode] ?? '-'; // Menampilkan dan mengambil nama jurusan, jika kosong akan ada tanda strip
    }
}

// Class turunan dari DataSekolah khusus buat ngatur warna status aksi CRUD
class TampilanWarnaCrud extends DataSekolah
{
    // Nentuin kode warna teks sesuai status aksi terakhir yang baru dilakukan
    public static function warnaAksi(string $aksi): string
    {
        return match (strtoupper($aksi)) {
            'CREATE' => '#2e7d32', //menambahkan data
            'UPDATE' => '#b26a00', // memperbarui data
            'DELETE' => '#b71c1c', // menghapus data
            'RESET'  => '#006978', // meriset data
            default  => '#5d4037', // selain data itu akan menampilkan data
        };
    }
}

$berkasJson = __DIR__ . '/penyimpanan_siswa.json';
$dataStandar = [
    'siswa' => [
        ['nis' => '202601', 'nama' => 'Alya',  'jurusan' => 'IPA', 'status' => 'Reguler',  'keterangan' => 'Kelas XI MIPA 2'],
        ['nis' => '202602', 'nama' => 'Bagas', 'jurusan' => 'IPS', 'status' => 'Pindahan', 'keterangan' => 'Asal SMK Negeri 1'],
    ],
    'nilai' => [
        ['nis' => '202601', 'mapel' => 'PBO',        'nilai' => 88],
        ['nis' => '202601', 'mapel' => 'Basis Data', 'nilai' => 85],
    ],
];

if (!file_exists($berkasJson)) {
    file_put_contents($berkasJson, json_encode($dataStandar, JSON_PRETTY_PRINT));
}

$db = json_decode((string)file_get_contents($berkasJson), true);
if (!is_array($db) || !isset($db['siswa'], $db['nilai'])) {
    $db = $dataStandar;
}

$cariIndeksSiswa = function (array $daftar, string $nis): int {
    foreach ($daftar as $i => $baris) {
        if ($baris['nis'] === $nis) {
            return $i;
        }
    }
    return -1;
};

$pesanGagal = '';
$statusAksi = $_GET['status'] ?? 'INFO';
$nisEdit = trim($_GET['edit'] ?? '');
$idxEdit = $nisEdit !== '' ? $cariIndeksSiswa($db['siswa'], $nisEdit) : -1;
$dataEdit = $idxEdit >= 0 ? $db['siswa'][$idxEdit] : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    try {
        if ($aksi === 'tambah_siswa') {
            $statusAksi = 'CREATE';
            $nis = trim($_POST['nis'] ?? '');
            $nama = trim($_POST['nama'] ?? '');
            $jurusan = trim($_POST['jurusan'] ?? 'RPL');
            if ($nis === '' || $nama === '') {
                throw new InvalidArgumentException("NIS dan Nama wajib diisi.");
            }
            if ($cariIndeksSiswa($db['siswa'], $nis) >= 0) {
                throw new InvalidArgumentException("NIS '$nis' sudah dipakai.");
            }
            if (!isset(TampilanWarnaCrud::$jurusan[$jurusan])) {
                throw new InvalidArgumentException("Jurusan tidak valid.");
            }

            $db['siswa'][] = [
                'nis'        => $nis,
                'nama'       => $nama,
                'jurusan'    => $jurusan,
                'status'     => trim($_POST['status'] ?? 'Reguler'),
                'keterangan' => trim($_POST['keterangan'] ?? ''),
            ];
        } elseif ($aksi === 'ubah_siswa') {
            $statusAksi = 'UPDATE';
            $lama = trim($_POST['nis_lama'] ?? '');
            $baru = trim($_POST['nis_baru'] ?? '');
            $jurusan = trim($_POST['jurusan'] ?? 'RPL');
            $pos = $cariIndeksSiswa($db['siswa'], $lama);
            if ($pos < 0 || $baru === '') {
                throw new InvalidArgumentException("Data ubah siswa tidak valid.");
            }
            if ($lama !== $baru && $cariIndeksSiswa($db['siswa'], $baru) >= 0) {
                throw new InvalidArgumentException("NIS '$baru' sudah dipakai.");
            }

            $db['siswa'][$pos] = [
                'nis'        => $baru,
                'nama'       => trim($_POST['nama'] ?? ''),
                'jurusan'    => $jurusan,
                'status'     => trim($_POST['status'] ?? 'Reguler'),
                'keterangan' => trim($_POST['keterangan'] ?? ''),
            ];
            if ($lama !== $baru) {
                foreach ($db['nilai'] as $k => $n) {
                    if ($n['nis'] === $lama) {
                        $db['nilai'][$k]['nis'] = $baru;
                    }
                }
            }
        } elseif ($aksi === 'hapus_siswa') {
            $statusAksi = 'DELETE';
            $nis = trim($_POST['nis'] ?? '');
            $db['siswa'] = array_values(array_filter($db['siswa'], fn($s) => $s['nis'] !== $nis));
            $db['nilai'] = array_values(array_filter($db['nilai'], fn($n) => $n['nis'] !== $nis));
        } elseif ($aksi === 'tambah_nilai') {
            $statusAksi = 'CREATE';
            $nis = trim($_POST['nis'] ?? '');
            $mapel = trim($_POST['mapel'] ?? '');
            $nilai = (int)($_POST['nilai'] ?? 0);
            if ($mapel === '' || $cariIndeksSiswa($db['siswa'], $nis) < 0) {
                throw new InvalidArgumentException("Pilih siswa valid dan isi nama mapel.");
            }
            $db['nilai'][] = ['nis' => $nis, 'mapel' => $mapel, 'nilai' => $nilai];
        } elseif ($aksi === 'reset_data') {
            $statusAksi = 'RESET';
            $db = $dataStandar;
        }

        file_put_contents($berkasJson, json_encode($db, JSON_PRETTY_PRINT));
        header("Location: " . $_SERVER['PHP_SELF'] . "?status=" . urlencode($statusAksi));
        exit;
    } catch (Throwable $e) {
        $pesanGagal = $e->getMessage();
    }
}

// Kosongin wadah static dulu sebelum diisi ulang dari data JSON
TampilanWarnaCrud::resetWadah();
$koleksiObjek = [];
foreach ($db['siswa'] as $s) {
    // Bikin objek PesertaDidik baru dari tiap baris data siswa (instansiasi)
    $obj = new PesertaDidik($s['nis'], $s['nama'], $s['jurusan'], $s['status'], $s['keterangan']);
    // Masukin objek siswa tadi ke wadah static class
    TampilanWarnaCrud::catatSiswa($obj);
    $koleksiObjek[] = $obj;
}
foreach ($db['nilai'] as $n) {
    // Masukin tiap data nilai ke wadah static class
    TampilanWarnaCrud::catatNilai($n['nis'], $n['mapel'], (int)$n['nilai']);
}

// Ambil kode warna status terakhir lewat method static di class turunan
$warnaStatus = TampilanWarnaCrud::warnaAksi($statusAksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Quiz PBO - OOP &amp; CRUD</title>
    <style>
        body { font-family: "Times New Roman", Times, serif; margin: 18px 24px; color: #2b2118; background: #fdfaf5; }
        h1 { font-size: 32px; margin: 0 0 12px 0; color: #3d2817; }
        h2 { font-size: 20px; margin: 18px 0 8px 0; color: #5c3a21; border-bottom: 1px solid #dccbb8; padding-bottom: 3px; display: inline-block; }
        .badge-aksi { font-size: 13px; font-weight: bold; color: <?= htmlspecialchars($warnaStatus) ?>; margin-bottom: 12px; }
        table { border-collapse: collapse; margin-top: 6px; margin-bottom: 18px; background: #fffdf9; }
        th, td { border: 1px solid #9c8268; padding: 5px 10px; text-align: left; }
        th { text-align: center; background: #f4e8d8; color: #3d2817; }
        tr:nth-child(even) td { background: #faf3e8; }
        input, select, button { font-family: inherit; padding: 3px 6px; border: 1px solid #9c8268; background: #fff; color: #2b2118; }
        button { background: #efe0cc; cursor: pointer; }
        button:hover { background: #e3ccb0; }
        a { color: #7a4b1e; }
        .form-row { margin-bottom: 8px; }
        .inline-form { display: inline; }
        .kosong { font-style: italic; color: #7a6a58; }
        .error-box { color: #b71c1c; background: #fdecec; border: 1px solid #e5a9a9; padding: 6px 10px; margin: 8px 0 14px 0; }
    </style>
</head>
<body>

<h1>Quiz PBO - OOP &amp; CRUD</h1>
<div class="badge-aksi">Status Terakhir: <?= htmlspecialchars($statusAksi) ?></div>

<?php if ($pesanGagal !== ''): ?>
    <div class="error-box"><?= htmlspecialchars($pesanGagal) ?></div>
<?php endif; ?>

<?php if ($dataEdit !== null): ?>
    <h2>Edit Siswa (NIS: <?= htmlspecialchars($dataEdit['nis']) ?>)</h2>
    <form method="POST" action="">
        <div class="form-row">
            <input type="hidden" name="aksi" value="ubah_siswa">
            <input type="hidden" name="nis_lama" value="<?= htmlspecialchars($dataEdit['nis']) ?>">
            <input type="text" name="nis_baru" value="<?= htmlspecialchars($dataEdit['nis']) ?>" placeholder="NIS" required>
            <input type="text" name="nama" value="<?= htmlspecialchars($dataEdit['nama']) ?>" placeholder="Nama" required>
            <select name="jurusan">
                <?php foreach (TampilanWarnaCrud::$jurusan as $kode => $namaJur): ?>
                    <option value="<?= htmlspecialchars($kode) ?>" <?= $dataEdit['jurusan'] === $kode ? 'selected' : '' ?>><?= htmlspecialchars($kode) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="status">
                <option value="Reguler" <?= $dataEdit['status'] === 'Reguler' ? 'selected' : '' ?>>Reguler</option>
                <option value="Pindahan" <?= $dataEdit['status'] === 'Pindahan' ? 'selected' : '' ?>>Pindahan</option>
            </select>
            <input type="text" name="keterangan" value="<?= htmlspecialchars($dataEdit['keterangan']) ?>" placeholder="Kelas / Asal Sekolah">
            <button type="submit">Update</button>
            <a href="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">Batal</a>
        </div>
    </form>
<?php else: ?>
    <h2>Tambah Siswa</h2>
    <form method="POST" action="">
        <div class="form-row">
            <input type="hidden" name="aksi" value="tambah_siswa">
            <input type="text" name="nis" placeholder="NIS" required>
            <input type="text" name="nama" placeholder="Nama" required>
            <select name="jurusan">
                <?php foreach (TampilanWarnaCrud::$jurusan as $kode => $namaJur): ?>
                    <option value="<?= htmlspecialchars($kode) ?>"><?= htmlspecialchars($kode) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="status">
                <option value="Reguler">Reguler</option>
                <option value="Pindahan">Pindahan</option>
            </select>
            <input type="text" name="keterangan" placeholder="Kelas / Asal Sekolah">
            <button type="submit">Simpan</button>
        </div>
    </form>
    <form method="POST" action="" class="form-row">
        <input type="hidden" name="aksi" value="reset_data">
        <button type="submit">Reset</button>
    </form>
<?php endif; ?>

<h2>Tambah Nilai</h2>
<form method="POST" action="">
    <div class="form-row">
        <input type="hidden" name="aksi" value="tambah_nilai">
        <select name="nis" required>
            <?php foreach (TampilanWarnaCrud::$siswa as $nis => $row): ?>
                <option value="<?= htmlspecialchars($nis) ?>"><?= htmlspecialchars($nis . ' - ' . $row['nama']) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="mapel" placeholder="Mapel" required>
        <input type="number" name="nilai" placeholder="Nilai" min="0" max="100" required>
        <button type="submit">Simpan Nilai</button>
    </div>
</form>

<h2>Data Siswa</h2>
<table>
    <thead>
        <tr>
            <th>NIS</th><th>Nama</th><th>Status</th><th>Jurusan</th><th>Keterangan</th><th>TA</th><th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach (TampilanWarnaCrud::$siswa as $nis => $row): ?>
            <tr>
                <td><?= htmlspecialchars($nis) ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['status'] === 'Pindahan' ? 'Siswa Pindahan' : 'Siswa Reguler') ?></td>
                <td><?= htmlspecialchars($row['jurusan'] . ' - ' . TampilanWarnaCrud::namaJurusan($row['jurusan'])) ?></td>
                <td><?= htmlspecialchars($row['keterangan']) ?></td>
                <td><?= htmlspecialchars($row['ta']) ?></td>
                <td>
                    <a href="?edit=<?= urlencode($nis) ?>">Edit</a>
                    <form method="POST" action="" class="inline-form">
                        <input type="hidden" name="aksi" value="hapus_siswa">
                        <input type="hidden" name="nis" value="<?= htmlspecialchars($nis) ?>">
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h2>Relasi Tabel (jurusan.kode -&gt; siswa.kode_jurusan -&gt; nilai_mapel.nis)</h2>
<table>
    <thead>
        <tr>
            <th>NIS</th><th>Nama</th><th>Jurusan (FK-&gt;PK)</th><th>Nilai</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach (TampilanWarnaCrud::$siswa as $nis => $row): ?>
            <?php
            $daftarNilai = array_map(
                fn($n) => $n['mapel'] . ': ' . $n['nilai'],
                TampilanWarnaCrud::ambilNilaiSiswa($nis)
            );
            ?>
            <tr>
                <td><?= htmlspecialchars($nis) ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['jurusan'] . ' - ' . TampilanWarnaCrud::namaJurusan($row['jurusan'])) ?></td>
                <td>
                    <?php if (empty($daftarNilai)): ?>
                        <span class="kosong">belum ada</span>
                    <?php else: ?>
                        <?= htmlspecialchars(implode(', ', $daftarNilai)) ?>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
