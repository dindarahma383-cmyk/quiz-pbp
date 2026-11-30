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
        $this->nis = $nis; // mengisi nilai nis ke properti
        $this->setNama($nama); // Fungi nya buat mengecek dan mengisi nama lewat method yang udah di buat
        $this->kodeJurusan = $kodeJurusan; // mengisi nilai kode jurusan ke properti
        $this->statusAkun = $statusAkun; // mengisi nilai status akun ke properti
    }

    // Method khusus buat mengatur  mengubah nama dan mengecek biar nggak kosong
    public function setNama(string $nama): void
    {
        $inputBersih = trim($nama); // fungsi buat ngehapus spasi di awal dan akhir nama 
        if ($inputBersih === '') { // ini buat ngecek nama kosong atau tidak
            throw new InvalidArgumentException("Nama tidak boleh kosong.");  // kalau masih kosong akan ada pesan eror 
        }
        $this->nama = $inputBersih; // kalau nama sudah diisi akan di simpan ke properti
    }

    // Method getter buat ngambil data dari properti yang private/protected
    public function getNama(): string { return $this->nama; }  // mengambil nilai nama dari properti
    public function getNis(): string { return $this->nis; }   // mengambil  nilai nis dari properti
    public function getKodeJurusan(): string { return $this->kodeJurusan; } // mengambil nilai kode jurusan dari properti
    public function getStatusAkun(): string { return $this->statusAkun; }  // mengambil nilai status akun dari properti

    // Method buat menampilkan info singkat dari data anggota sekolah
    public function infoSingkat(): string
    {
        return sprintf("[%s] %s (%s) | %s | TA %s", $this->nis, $this->nama, $this->statusAkun, $this->kodeJurusan, self::TAHUN_AJARAN); // menggagbungkan data pada objek
    }

    // Destructor biar nggak ada eror kalau objek dihapus
    public function __destruct() {}
}

// Bikin class turunan dari AnggotaSekolah khusus buat data siswa
class PesertaDidik extends AnggotaSekolah 
{
    // Properti tambahan khusus buat siswa, misalnya kelas atau asal sekolah
    private string $keterangan;

    // Bikin objek baru buat ngisi data awal siswa, termasuk keterangan kelas/asal sekolah
    public function __construct(string $nis, string $nama, string $kodeJurusan, string $statusAkun, string $keterangan)
    {
        parent::__construct($nis, $nama, $kodeJurusan, $statusAkun); // memanggil constructor induk biar properti induk ikut terisi
        $this->keterangan = $keterangan;// mengisi nilai keterangan ke properti
    }

    // Method getter buat ngambil data keterangan dari properti yang private
    public function getKeterangan(): string { return $this->keterangan; }   // mengambil nilai keterangan dari properti
    
    // Method infoSingkat() di alihlkan biar bisa menampilkan keterangan kelas/asal sekolah juga
    public function infoSingkat(): string
    {
        return parent::infoSingkat() . " | " . $this->keterangan; //menampilkan  method infosingkat dari class induk
    }
}

// bikin class data sekolah khusus buat menampung data siswa dan nilai di memori
class DataSekolah 
{
    // Fungsi nya buat menampung daftar jurusan yang valid
    public static array $jurusan = [
        'IPA' => 'ILMU PENGETAHUAN ALAM', // Fungsinya buat mengisi data jurusan
        'IPS' => 'ILMU PENGETAHUAN SOSIAL', // Fungsinya buat mengisi data jurusan
    ];
    // Fungsi nya buat menampung data siswa dan nilai di memori
    public static array $siswa = []; // menampung data siswa di memori
    public static array $nilai = []; // menampung data nilai di memori

    // Fungsi nya buat menghapus semua data siswa dan nilai di memori
    public static function resetWadah(): void
    {
        self::$siswa = [];  // menghapus data siswa
        self::$nilai = [];  // mengahapus dta nilai 
    }

    // Fungsi nya buat menambahkan data siswa ke wadah static class
    public static function catatSiswa(PesertaDidik $peserta): void
    {
        $kode = $peserta->getKodeJurusan(); // mengambil nilai kode jurusan dari method getKodeJurusan
        if (!isset(self::$jurusan[$kode])) {  // ngecek kode jurusan sudah terdaftar atau belum
            throw new InvalidArgumentException("Kode jurusan '$kode' tidak terdaftar."); // kalau belum  akan ada keterangan eror
        }
        self::$siswa[$peserta->getNis()] = [  // mengisi data siswa ke static class
            'nis'        => $peserta->getNis(), // mengisi data nis dari method 
            'nama'       => $peserta->getNama(), // mengisi data nama dari method
            'status'     => $peserta->getStatusAkun(), // mengisi data staus dari method
            'jurusan'    => $kode,                     // mengisi data kode jurusan dari method
            'keterangan' => $peserta->getKeterangan(), // mengisi data keterangan dari method
            'ta'         => PesertaDidik::TAHUN_AJARAN, // mengisi data tahun ajaran dari method
        ];
    }

    // Fungsi nya buat menambahkan data nilai ke fungsi static class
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

// Bikin class turunan dari DataSekolah khusus buat menampilkan warna teks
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
        ['nis' => '202601', 'nama' => 'Alya',  'jurusan' => 'IPA', 'status' => 'Reguler',  'keterangan' => 'Kelas XI MIPA 2 '],
        ['nis' => '202602', 'nama' => 'Bagas', 'jurusan' => 'IPS', 'status' => 'Pindahan', 'keterangan' => 'Asal SMK Negeri 1'],
    ],
    'nilai' => [
        ['nis' => '202601', 'mapel' => 'PBO',        'nilai' => 88],
        ['nis' => '202601', 'mapel' => 'Basis Data', 'nilai' => 85],
    ],
];

if (!file_exists($berkasJson)) { // fungsi buat ngecek file json nya sudah ada atau belum, kalau belum akan di buatkan file json baru
    file_put_contents($berkasJson, json_encode($dataStandar, JSON_PRETTY_PRINT)); // fungsi buat bikin file json baru dan mengisi data standar ke dalamnya
}

$db = json_decode((string)file_get_contents($berkasJson), true); // fungsi buat ngambil data dari file json dan di ubah ke array
if (!is_array($db) || !isset($db['siswa'], $db['nilai'])) {   // ngecek kalau data json nya bukan array atau tidak ada data siswa dan nilai, maka akan di reset ke data standar
    $db = $dataStandar; // kalau data json nya tidak valid maka akan di reset ke data standar 
}

$cariIndeksSiswa = function (array $daftar, string $nis): int { // fungsi buat ngecek nis nya sudah ada atau belum di data siswa
    foreach ($daftar as $i => $baris) { // ngecek setiap baris data siswa
        if ($baris['nis'] === $nis) { // ngecek nis nya sudah ada atau belum
            return $i; // kalau sudah ada maka akan mengembalikan indeks baris data siswa
        }
    }
    return -1; // kalau belum ada maka akan mengembalikan -1
};

$pesanGagal = ''; // fungsi buat menampung pesan eror kalau ada kesalahan saat proses tambah, ubah, hapus, atau reset data
$statusAksi = $_GET['status'] ?? 'INFO';// fungsi buat menampung status aksi terakhir yang baru dilakukan, kalau tidak ada maka akan menampilkan INFO
$nisEdit = trim($_GET['edit'] ?? ''); // fungsi buat menampung nis siswa yang mau di edit, kalau tidak ada maka akan menampilkan kosong
$idxEdit = $nisEdit !== '' ? $cariIndeksSiswa($db['siswa'], $nisEdit) : -1; // fungsi buat menampung indeks baris data siswa yang mau di edit, kalau tidak ada maka akan menampilkan -1
$dataEdit = $idxEdit >= 0 ? $db['siswa'][$idxEdit] : null; // fungsi buat menampung data siswa yang mau di edit, kalau tidak ada maka akan menampilkan null

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // ngecek kalau request method nya POST, maka akan menjalankan proses tambah, ubah, hapus, atau reset data
    $aksi = $_POST['aksi'] ?? ''; // fungsi buat menampung aksi yang mau dilakukan, kalau tidak ada maka akan menampilkan kosong
    try { // ngecek kalau ada kesalahan saat proses tambah, ubah, hapus, atau reset data
        if ($aksi === 'tambah_siswa') { // ngecek kalau aksi nya tambah siswa
            $statusAksi = 'CREATE'; // menampung status aksi terakhir yang baru dilakukan
            $nis = trim($_POST['nis'] ?? ''); // fungsi buat menampung nis siswa yang mau di tambah, kalau tidak ada maka akan menampilkan kosong
            $nama = trim($_POST['nama'] ?? '');// fungsi buat menampung nama siswa yang mau di tambah, kalau tidak ada maka akan menampilkan kosong
            $jurusan = trim($_POST['jurusan'] ?? 'IPA'); // fungsi buat menampung jurusan siswa yang mau di tambah, kalau tidak ada maka akan menampilkan IPA
            if ($nis === '' || $nama === '') {// ngecek kalau nis atau nama nya kosong, maka akan menampilkan pesan eror
                throw new InvalidArgumentException("NIS dan Nama wajib diisi."); // kalau nis atau nama nya kosong maka akan menampilkan pesan eror
            }
            if ($cariIndeksSiswa($db['siswa'], $nis) >= 0) { // ngecek kalau nis nya sudah ada di data siswa, maka akan menampilkan pesan eror
                throw new InvalidArgumentException("NIS '$nis' sudah dipakai."); // kalau nis nya sudah ada maka akan menampilkan pesan eror
            }
            if (!isset(TampilanWarnaCrud::$jurusan[$jurusan])) { // ngecek kalau jurusan nya tidak valid, maka akan menampilkan pesan eror
                throw new InvalidArgumentException("Jurusan tidak valid."); // kalau jurusan nya tidak valid maka akan menampilkan pesan eror
            }

            $db['siswa'][] = [ // menambahkan data siswa baru ke array siswa
                'nis'        => $nis, 
                'nama'       => $nama,
                'jurusan'    => $jurusan,
                'status'     => trim($_POST['status'] ?? 'Reguler'),
                'keterangan' => trim($_POST['keterangan'] ?? ''),
            ];
        } elseif ($aksi === 'ubah_siswa') { // ngecek kalau aksi nya ubah siswa
            $statusAksi = 'UPDATE';
            $lama = trim($_POST['nis_lama'] ?? '');
            $baru = trim($_POST['nis_baru'] ?? '');
            $jurusan = trim($_POST['jurusan'] ?? 'RPL');
            $pos = $cariIndeksSiswa($db['siswa'], $lama);
            if ($pos < 0 || $baru === '') {
                throw new InvalidArgumentException("Data ubah siswa tidak valid."); // ngecek kalau nis lama nya tidak ada di data siswa atau nis baru nya kosong, maka akan menampilkan pesan eror
            }
            if ($lama !== $baru && $cariIndeksSiswa($db['siswa'], $baru) >= 0) { // ngecek kalau nis lama nya tidak sama dengan nis baru nya dan nis baru nya sudah ada di data siswa, maka akan menampilkan pesan eror
                throw new InvalidArgumentException("NIS '$baru' sudah dipakai."); // kalau nis baru nya sudah ada maka akan menampilkan pesan eror
            }

            $db['siswa'][$pos] = [ // mengubah data siswa yang ada di array siswa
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

<h1>TAMPILAN MAHSISWA  &amp; MENGGUNAKAN OOP &amp; CRUD</h1>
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
