<?php
session_start();
include 'fungsi.php';
include 'koneksi.php';

// P11: Mengambil seluruh data kontak dari tabel MySQL.
$daftarKontak = [];
$pesanDatabase = "";
$sqlKontak = "SELECT id, nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan
              FROM tbl_kontak_2611500001
              ORDER BY id ASC";
$isEditMode = array_key_exists("id", $_GET);
$editContact = null;
$editError = "";

if ($hasilKontak = mysqli_query($koneksi, $sqlKontak)) {
	while ($barisKontak = mysqli_fetch_assoc($hasilKontak)) {
		$daftarKontak[] = $barisKontak;
	}
	mysqli_free_result($hasilKontak);
} else {
	$pesanDatabase = "Data kontak tidak dapat diambil dari basis data.";
}

// P13: Memilih satu data kontak berdasarkan ID untuk mengisi formulir edit.
if ($isEditMode) {
	$editId = is_string($_GET["id"])
		? filter_var($_GET["id"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]])
		: false;

	if ($editId === false) {
		$editError = "ID data kontak tidak valid.";
	} else {
		$sqlEdit = "SELECT id, nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan
		            FROM tbl_kontak_2611500001
		            WHERE id = ?
		            LIMIT 1";
		$stmtEdit = mysqli_prepare($koneksi, $sqlEdit);

		if (!$stmtEdit) {
			$editError = "Data kontak tidak dapat dimuat untuk diedit.";
			error_log("Gagal menyiapkan kueri data edit: " . mysqli_error($koneksi));
		} else {
			$editId = (int) $editId;
			if (!mysqli_stmt_bind_param($stmtEdit, "i", $editId) || !mysqli_stmt_execute($stmtEdit)) {
				$editError = "Data kontak tidak dapat dimuat untuk diedit.";
				error_log("Gagal menjalankan kueri data edit: " . mysqli_stmt_error($stmtEdit));
			} elseif (!mysqli_stmt_bind_result(
				$stmtEdit,
				$loadedId,
				$loadedNama,
				$loadedEmail,
				$loadedSemester,
				$loadedTanggal,
				$loadedJenisPesan,
				$loadedMinat,
				$loadedProdi,
				$loadedPesan
			)) {
				$editError = "Data kontak tidak dapat dimuat untuk diedit.";
				error_log("Gagal membaca hasil kueri data edit: " . mysqli_stmt_error($stmtEdit));
			} else {
				$fetchStatus = mysqli_stmt_fetch($stmtEdit);
				if ($fetchStatus === true) {
					$minatEdit = [];
					foreach (explode(",", (string) $loadedMinat) as $topikEdit) {
						$topikEdit = trim($topikEdit);
						if (in_array($topikEdit, ["HTML", "CSS"], true)) {
							$minatEdit[] = $topikEdit;
						}
					}

					$editContact = [
						"id" => $loadedId,
						"nama" => $loadedNama,
						"email" => $loadedEmail,
						"semester" => $loadedSemester,
						"tanggal" => $loadedTanggal,
						"jenis_pesan" => $loadedJenisPesan,
						"minat" => $minatEdit,
						"prodi" => $loadedProdi,
						"pesan" => $loadedPesan,
					];
				} elseif ($fetchStatus === null) {
					$editError = "Data kontak dengan ID tersebut tidak ditemukan.";
				} else {
					$editError = "Data kontak tidak dapat dimuat untuk diedit.";
					error_log("Gagal mengambil data edit: " . mysqli_stmt_error($stmtEdit));
				}
			}
			mysqli_stmt_close($stmtEdit);
		}
	}
}

// P7: Memproses formulir kontak dan menyimpan data valid ke basis data.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
	if ($isEditMode || ($_POST["form_mode"] ?? "") === "edit") {
		$postedEditId = filter_var(
			$_POST["contact_id"] ?? ($_GET["id"] ?? ""),
			FILTER_VALIDATE_INT,
			["options" => ["min_range" => 1]]
		);
		$_SESSION["contact_form_status"] = "P13 hanya menampilkan data pada formulir edit. Penyimpanan perubahan dibahas di P14.";
		header("Location: index.php" . ($postedEditId === false ? "" : "?id=" . $postedEditId) . "#contact");
		exit;
	}

	$nama = trim((string) ($_POST["nama"] ?? ""));
	$email = trim((string) ($_POST["email"] ?? ""));
	$semesterForm = trim((string) ($_POST["semester"] ?? ""));
	$tanggal = trim((string) ($_POST["tanggal"] ?? ""));
	$jenisPesan = trim((string) ($_POST["jenis_pesan"] ?? ""));
	$minatInput = $_POST["minat"] ?? [];
	$prodi = trim((string) ($_POST["prodi"] ?? ""));
	$pesan = trim((string) ($_POST["pesan"] ?? ""));

	$minat = [];
	if (is_array($minatInput)) {
		foreach ($minatInput as $topik) {
			if (is_string($topik) && in_array($topik, ["HTML", "CSS"], true)) {
				$minat[] = $topik;
			}
		}
	}

	$contactFormData = [
		"nama" => $nama,
		"email" => $email,
		"semester" => $semesterForm,
		"tanggal" => $tanggal,
		"jenis_pesan" => $jenisPesan,
		"minat" => $minat,
		"prodi" => $prodi,
		"pesan" => $pesan,
	];
	$contactErrors = [];
	$semesterNumber = filter_var($semesterForm, FILTER_VALIDATE_INT);
	$date = preg_match('/\A\d{4}-\d{2}-\d{2}\z/', $tanggal)
		? DateTimeImmutable::createFromFormat("!Y-m-d", $tanggal)
		: false;

	if (mb_strlen($nama) < 3 || mb_strlen($nama) > 50) {
		$contactErrors["nama"] = "Nama lengkap harus diisi 3 sampai 50 karakter.";
	}
	if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255) {
		$contactErrors["email"] = "Masukkan alamat email yang valid.";
	}
	if ($semesterNumber === false || $semesterNumber < 1 || $semesterNumber > 14) {
		$contactErrors["semester"] = "Semester harus diisi dengan angka 1 sampai 14.";
	}
	if (!$date || $date->format("Y-m-d") !== $tanggal) {
		$contactErrors["tanggal"] = "Tanggal kunjungan harus diisi dengan tanggal yang valid.";
	}
	if (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) {
		$contactErrors["jenis_pesan"] = "Pilih jenis pesan.";
	}
	if ($minat === []) {
		$contactErrors["minat"] = "Pilih minimal satu topik yang diminati.";
	}
	if (!in_array($prodi, ["SI", "TI"], true)) {
		$contactErrors["prodi"] = "Pilih program studi.";
	}
	if (mb_strlen($pesan) < 1 || mb_strlen($pesan) > 300) {
		$contactErrors["pesan"] = "Pesan harus diisi dan maksimal 300 karakter.";
	}

	if ($contactErrors !== []) {
		$_SESSION["contact_form_errors"] = $contactErrors;
		$_SESSION["contact_form_old"] = $contactFormData;
	} else {
		$minatText = implode(", ", $minat);
		$sqlInsert = "INSERT INTO tbl_kontak_2611500001
			(nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
			VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
		$stmt = mysqli_prepare($koneksi, $sqlInsert);
		$insertError = "";
		$inserted = false;

		if (!$stmt) {
			$insertError = mysqli_error($koneksi) ?: "Prepare statement failed.";
		} elseif (!mysqli_stmt_bind_param(
			$stmt,
			"ssisssss",
			$nama,
			$email,
			$semesterNumber,
			$tanggal,
			$jenisPesan,
			$minatText,
			$prodi,
			$pesan
		)) {
			$insertError = mysqli_stmt_error($stmt) ?: "Binding insert values failed.";
		} elseif (!mysqli_stmt_execute($stmt)) {
			$insertError = mysqli_stmt_error($stmt) ?: "Executing insert statement failed.";
		} else {
			$inserted = true;
		}

		if ($stmt) {
			mysqli_stmt_close($stmt);
		}

		if (!$inserted) {
			error_log("Gagal menyimpan data kontak: " . $insertError);
			$_SESSION["contact_form_status"] = "Data kontak gagal disimpan ke basis data. Silakan coba lagi.";
			$_SESSION["contact_form_old"] = $contactFormData;
		} else {
			$_SESSION["form_data"] = $contactFormData;
			$_SESSION["contact_form_status"] = "Data kontak berhasil disimpan.";
			unset($_SESSION["contact_form_old"], $_SESSION["contact_form_errors"]);
		}
	}

	// PRG: mencegah pengiriman POST berulang ketika halaman dimuat ulang.
	header("Location: index.php#contact");
	exit;
}

$contactFormData = $isEditMode
	? ($editContact ?? [])
	: ($_SESSION["contact_form_old"] ?? []);
$contactErrors = $_SESSION["contact_form_errors"] ?? [];
$contactFormStatus = $_SESSION["contact_form_status"] ?? "";
unset(
	$_SESSION["contact_form_old"],
	$_SESSION["contact_form_errors"],
	$_SESSION["contact_form_status"]
);
$contactData = $_SESSION["form_data"] ?? [];
$contactLabels = [
	"nama" => "Nama Lengkap",
	"email" => "Email",
	"semester" => "Semester",
	"tanggal" => "Tanggal Kunjungan",
	"jenis_pesan" => "Jenis Pesan",
	"minat" => "Topik yang Diminati",
	"prodi" => "Program Studi",
	"pesan" => "Pesan",
];
if (!is_array($contactData)) {
	$contactData = [];
}
// Mengamankan data sebelum ditampilkan kembali ke halaman HTML.
// P6: PHP dasar dan pemrograman sisi peladen
// Bagian 1: Variabel dan konstanta
$nim = "2611500001";
$namaMahasiswa = "Felix Sebastian";
$programStudi = "TI";
$tahunAkademik = "2026/2027";
$semester = 1;
$ipk = 0.00;
$statusAktif = true;
$catatanTambahan = null;

const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const PROFIL_GITHUB = "Felixman0000";

// Bagian 2: Operator
$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;
$semesterValid = $semester >= 1 && $semester <= $batasSemester;
$statusSemester = ($semesterValid && $statusAktif) ? "Sesuai rentang" : "Perlu diperiksa";

// Bagian 3: Percabangan if-elseif-else
if ($semester < 3) {
	$keteranganSemester = "Semester awal";
} elseif ($semester <= 6) {
	$keteranganSemester = "Semester menengah";
} else {
	$keteranganSemester = "Semester akhir";
}

$namaProdi = ($programStudi == "SI") ? "Sistem Informasi" : (($programStudi == "TI") ? "Teknik Informatika" : "Lainnya");

// Bagian 4: Percabangan switch-case-default
switch ($programStudi) {
	case "SI":
		$fokusProgramStudi = "Sistem informasi dan proses bisnis";
		break;
	case "TI":
		$fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
		break;
	default:
		$fokusProgramStudi = "Belum ditentukan";
}
?>
<!doctype html>
<html lang="id">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Profil Mahasiswa</title>
	<link rel="stylesheet" href="style.css" />
</head>

<body>
	<header>
		<div class="header-top">
			<h1>Profil Mahasiswa</h1>

			<button
				class="nav-toggle"
				id="navToggle"
				type="button"
				aria-label="Buka navigasi"
				aria-controls="navMenu"
				aria-expanded="false">
				&#9776;
			</button>
		</div>

		<nav>
			<ul id="navMenu">
				<li><a href="#home">Beranda</a></li>
				<li><a href="#about">Tentang</a></li>
				<li><a href="#contact">Kontak</a></li>
			</ul>
		</nav>
	</header>

	<main>
		<section id="home">
			<h2>Selamat Datang</h2>
			<p>Halo, saya <strong><?php echo $namaMahasiswa; ?></strong>. Saya sedang mempelajari matakuliah <strong><?php print NAMA_MATA_KULIAH; ?></strong> pada tahun akademik <?php echo $tahunAkademik; ?>.</p>

			<img src="img/foto-profil.jpg" alt="Foto profil Nama Mahasiswa" />
		</section>

		<section id="about">
			<h2>Tentang Saya</h2>

			<article>
				<h3>Profil Singkat</h3>
				<p>Program Studi: <?php echo $namaProdi . " (" . $programStudi . ")"; ?></p>
				<p>Fokus program studi: <?php echo $fokusProgramStudi; ?></p>
				<p>Status mahasiswa: <?php echo $statusAktif ? "Aktif" : "Tidak aktif"; ?></p>
				<p>Semester: <?php echo $semester . " (" . $keteranganSemester . ")"; ?></p>
				<p>Sisa semester hingga batas: <?php echo $sisaSemester; ?></p>
				<p>Pemeriksaan rentang semester: <?php echo $statusSemester; ?></p>
				<p>IPK: <?php echo number_format($ipk, 2, ',', '.'); ?></p>
				<p>Catatan tambahan: <?php echo $catatanTambahan === null ? "Belum ada" : $catatanTambahan; ?></p>

				<h3>Target Belajar (Perulangan for)</h3>
				<ol>
					<?php
					// Perulangan for tanpa array; materi larik dibahas pada P9.
					for ($i = 1; $i <= 5; $i++) {
						echo "<li>Target belajar ke-" . $i . ": ";
						switch ($i) {
							case 1:
								echo "Memahami sintaks dasar PHP.";
								break;
							case 2:
								echo "Menggunakan variabel dan konstanta.";
								break;
							case 3:
								echo "Menerapkan operator dan percabangan.";
								break;
							case 4:
								echo "Menggunakan perulangan for dan while.";
								break;
							default:
								echo "Belum dipetakan";
								break;
						}
						echo "</li>";
					}
					?>
				</ol>

				<h3>Semester (Perulangan while):</h3>
				<ol>
					<?php
					$nomorSemester = 1;
					while ($nomorSemester <= 3) {
						echo "<li>Semester " . $nomorSemester . "</li>";
						$nomorSemester++; // operator penugasan
					}
					?>
				</ol>
			</article>
		</section>

		<section id="contact">
			<h2>Kontak</h2>

			<p>
				Kunjungi
				<a target="_blank" href="https://github.com/<?= PROFIL_GITHUB ?>">profil GitHub saya</a>.
			</p>

			<form id="contactForm" class="js-contact-form" data-validation="contact" action="index.php<?= $editContact !== null ? "?id=" . (int) $editContact["id"] : "" ?>" method="post" novalidate>
				<?php if ($isEditMode): ?>
					<input type="hidden" name="form_mode" value="edit" />
					<input type="hidden" name="contact_id" value="<?= bersihkan((string) ($editContact["id"] ?? (is_string($_GET["id"] ?? null) ? $_GET["id"] : ""))) ?>" />
					<?php if ($editContact !== null): ?>
						<p role="status">Data kontak ID <?= bersihkan((string) $editContact["id"]) ?> dimuat ke formulir. P13 belum menyimpan perubahan.</p>
					<?php else: ?>
						<p class="form-feedback-error" role="alert"><?= bersihkan($editError) ?></p>
					<?php endif; ?>
				<?php endif; ?>
				<?php if ($contactFormStatus !== ""): ?>
					<p class="<?= strpos($contactFormStatus, "berhasil") !== false ? "form-feedback-success" : "form-feedback-error" ?>" role="status"><?= bersihkan($contactFormStatus) ?></p>
				<?php endif; ?>
				<?php if ($contactErrors !== []): ?>
					<ul class="form-feedback-error" role="alert">
						<?php foreach ($contactErrors as $error): ?>
							<li><?= bersihkan($error) ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<div class="form-group">
					<label for="nama">Nama Lengkap</label><br />

					<input
						class="input-form"
						type="text"
						id="nama"
						name="nama"
						placeholder="Masukkan nama lengkap"
						minlength="3"
						maxlength="50"
						value="<?= bersihkan($contactFormData["nama"] ?? "") ?>"
						required />
				</div>

				<div class="form-group">
					<label for="email">Email</label><br />

					<input class="input-form" type="email" id="email" name="email" placeholder="nama@email.com" value="<?= bersihkan($contactFormData["email"] ?? "") ?>" required />
				</div>

				<div class="form-group">
					<label for="semester">Semester</label><br />

					<input class="input-form" type="number" id="semester" name="semester" min="1" max="14" value="<?= bersihkan($contactFormData["semester"] ?? "") ?>" required />
				</div>

				<div class="form-group">
					<label for="tanggal">Tanggal Kunjungan</label><br />

					<input class="input-form" type="date" id="tanggal" name="tanggal" value="<?= bersihkan($contactFormData["tanggal"] ?? "") ?>" required />
				</div>

				<div class="form-group">
					<p>Jenis Pesan</p>

					<input type="radio" id="pertanyaan" name="jenis_pesan" value="pertanyaan" <?= ($contactFormData["jenis_pesan"] ?? "") === "pertanyaan" ? "checked" : "" ?> required />
					<label for="pertanyaan">Pertanyaan</label>

					<input type="radio" id="saran" name="jenis_pesan" value="saran" <?= ($contactFormData["jenis_pesan"] ?? "") === "saran" ? "checked" : "" ?> />
					<label for="saran">Saran</label>
				</div>

				<div class="form-group">
					<p>Topik yang Diminati</p>

					<input type="checkbox" id="minat-html" name="minat[]" value="HTML" <?= in_array("HTML", $contactFormData["minat"] ?? [], true) ? "checked" : "" ?> />
					<label for="minat-html">HTML</label>

					<input type="checkbox" id="minat-css" name="minat[]" value="CSS" <?= in_array("CSS", $contactFormData["minat"] ?? [], true) ? "checked" : "" ?> />
					<label for="minat-css">CSS</label>
				</div>

				<div class="form-group">
					<label for="prodi">Program Studi</label><br />

					<select class="input-form" id="prodi" name="prodi" required>
						<option value="">-- Pilih Program Studi --</option>
						<option value="SI" <?= ($contactFormData["prodi"] ?? "") === "SI" ? "selected" : "" ?>>Sistem Informasi</option>
						<option value="TI" <?= ($contactFormData["prodi"] ?? "") === "TI" ? "selected" : "" ?>>Teknik Informatika</option>
					</select>
				</div>

				<div class="form-group">
					<label for="pesan">Pesan</label><br />

					<textarea
						class="input-form"
						id="pesan"
						name="pesan"
						maxlength="300"
						placeholder="Tulis pesan Anda"
						required><?= bersihkan($contactFormData["pesan"] ?? "") ?></textarea>
				</div>

				<?php if ($isEditMode): ?>
					<button type="submit" disabled>Simpan perubahan (materi P14)</button>
					<a href="index.php#contact">Batal edit</a>
				<?php else: ?>
					<button type="submit">Kirim</button>
					<button type="reset">Batal</button>
				<?php endif; ?>
				<p class="form-feedback" data-form-feedback aria-live="polite"></p>
			</form>

			<?php if ($contactData !== []): ?>
				<article id="hasilKontak" class="submission-result" aria-live="polite">
					<h3>Data Formulir yang Dikirim</h3>
					<?php foreach ($contactLabels as $key => $label): ?>
						<?php
						$value = $contactData[$key] ?? "";
						if ($key === "minat" && is_array($value)) {
							$value = implode(", ", $value);
						}
						$displayValue = bersihkan((string) $value);
						if ($key === "pesan") {
							$displayValue = nl2br($displayValue);
						}
						?>
						<p><?= tebal($label . ":") ?> <?= $displayValue ?></p>
					<?php endforeach; ?>
				</article>
			<?php endif; ?>

			<article class="database-contacts" aria-live="polite">
				<h3>Daftar Kontak dari Basis Data</h3>

				<?php if ($pesanDatabase !== ""): ?>
					<p class="form-feedback-error" role="alert"><?= bersihkan($pesanDatabase) ?></p>
				<?php elseif ($daftarKontak === []): ?>
					<p>Belum ada data kontak yang tersedia.</p>
				<?php else: ?>
					<div class="contact-list">
						<?php foreach ($daftarKontak as $kontak): ?>
							<article class="contact-card">
								<h4><?= bersihkan((string) ($kontak["nama"] ?? "")) ?></h4>
								<p><strong>ID:</strong> <?= bersihkan((string) ($kontak["id"] ?? "")) ?></p>
								<p><a href="index.php?id=<?= bersihkan((string) ($kontak["id"] ?? "")) ?>#contact">Edit</a></p>
								<p><strong>Email:</strong> <?= bersihkan((string) ($kontak["email"] ?? "")) ?></p>
								<p><strong>Semester:</strong> <?= bersihkan((string) ($kontak["semester"] ?? "")) ?></p>
								<p><strong>Tanggal:</strong> <?= bersihkan((string) ($kontak["tanggal"] ?? "")) ?></p>
								<p><strong>Jenis Pesan:</strong> <?= bersihkan((string) ($kontak["jenis_pesan"] ?? "")) ?></p>
								<p><strong>Minat:</strong> <?= bersihkan((string) ($kontak["minat"] ?? "")) ?></p>
								<p><strong>Program Studi:</strong> <?= bersihkan((string) ($kontak["prodi"] ?? "")) ?></p>
								<p><strong>Pesan:</strong> <?= nl2br(bersihkan((string) ($kontak["pesan"] ?? ""))) ?></p>
							</article>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</article>
		</section>

		<section id="data-kontak">
			<h2>Data Kontak</h2>

			<?php if ($pesanDatabase !== ""): ?>
				<p class="form-feedback-error" role="alert"><?= bersihkan($pesanDatabase) ?></p>
			<?php endif; ?>

			<table>
				<thead>
					<tr>
						<th>ID</th>
						<th>Nama</th>
						<th>Email</th>
						<th>Semester</th>
						<th>Tanggal</th>
						<th>Jenis Pesan</th>
						<th>Minat</th>
						<th>Program Studi</th>
						<th>Pesan</th>
						<th>Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php if ($daftarKontak === []): ?>
						<tr>
							<td colspan="10">Tidak ada data kontak yang tersedia.</td>
						</tr>
					<?php else: ?>
						<?php foreach ($daftarKontak as $kontak): ?>
							<tr>
								<td><?= bersihkan($kontak["id"]) ?></td>
								<td><?= bersihkan($kontak["nama"]) ?></td>
								<td><?= bersihkan($kontak["email"]) ?></td>
								<td><?= bersihkan($kontak["semester"]) ?></td>
								<td><?= bersihkan($kontak["tanggal"]) ?></td>
								<td><?= bersihkan($kontak["jenis_pesan"]) ?></td>
								<td><?= bersihkan($kontak["minat"]) ?></td>
								<td><?= bersihkan($kontak["prodi"]) ?></td>
								<td><?= bersihkan($kontak["pesan"]) ?></td>
								<td><a href="index.php?id=<?= rawurlencode((string) $kontak["id"]) ?>#contact">Edit</a></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</section>
	</main>

	<footer>
		<p>&copy; <?= date("Y") ?> <?php echo $namaMahasiswa; ?> [<?= $nim ?>]</p>
	</footer>
	<script src="script.js"></script>
</body>

</html>