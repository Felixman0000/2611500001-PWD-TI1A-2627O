const navToggle = document.getElementById("navToggle");
const navMenu = document.getElementById("navMenu");

if (navToggle && navMenu) {

    // Membuka dan menutup navigasi.
    navToggle.addEventListener("click", () => {

        const isOpen = navMenu.classList.toggle("nav-open");

        navToggle.setAttribute("aria-expanded", String(isOpen));

        navToggle.setAttribute(
            "aria-label",
            isOpen ? "Tutup navigasi" : "Buka navigasi"
        );

    });

    // Menutup navigasi setelah link dipilih.
    navMenu.querySelectorAll("a").forEach((link) => {

        link.addEventListener("click", () => {

            navMenu.classList.remove("nav-open");

            navToggle.setAttribute("aria-expanded", "false");

            navToggle.setAttribute("aria-label", "Buka navigasi");

        });

    });

    // Menutup navigasi menggunakan tombol Escape.
    document.addEventListener("keydown", (event) => {

        if (event.key === "Escape") {

            navMenu.classList.remove("nav-open");

            navToggle.setAttribute("aria-expanded", "false");

            navToggle.setAttribute("aria-label", "Buka navigasi");

        }

    });

}


// ========================================
// VALIDASI FORMULIR KONTAK
// ========================================

const contactForms = document.querySelectorAll(
    'form[data-validation="contact"]'
);

contactForms.forEach((contactForm) => {

    const formFeedback = contactForm.querySelector(
        "[data-form-feedback]"
    );

    // Mengambil elemen formulir.
    const ambilInput = (nama) => {
        return contactForm.elements.namedItem(nama);
    };

    // Menampilkan pesan kesalahan.
    const tampilkanKesalahan = (pesanKesalahan) => {

        if (formFeedback) {

            formFeedback.textContent = pesanKesalahan;

            formFeedback.className = "form-feedback-error";

        }

    };

    // Menghapus pesan kesalahan.
    const hapusKesalahan = () => {

        if (formFeedback) {

            formFeedback.textContent = "";

            formFeedback.className = "form-feedback";

        }

    };


    // ========================================
    // PROSES SUBMIT FORMULIR
    // ========================================

    contactForm.addEventListener("submit", (event) => {

        // Mencegah pengiriman sebelum validasi selesai.
        event.preventDefault();

        const namaInput = ambilInput("nama");
        const emailInput = ambilInput("email");
        const semesterInput = ambilInput("semester");
        const tanggalInput = ambilInput("tanggal");
        const prodiInput = ambilInput("prodi");
        const pesanInput = ambilInput("pesan");

        const jenisPesan = contactForm.querySelector(
            'input[name="jenis_pesan"]:checked'
        );

        const topikDipilih = contactForm.querySelectorAll(
            'input[name="minat[]"]:checked'
        );

        // Mengambil nilai input.
        const nama = namaInput.value.trim();
        const email = emailInput.value.trim();
        const semester = semesterInput.value.trim();
        const tanggal = tanggalInput.value;
        const prodi = prodiInput.value;
        const pesan = pesanInput.value.trim();

        hapusKesalahan();


        // Validasi nama.
        if (nama.length < 3 || nama.length > 50) {

            tampilkanKesalahan(
                "Nama lengkap harus diisi 3 sampai 50 karakter."
            );

            namaInput.focus();
            return;

        }


        // Validasi email.
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailPattern.test(email)) {

            tampilkanKesalahan(
                "Masukkan alamat email yang valid."
            );

            emailInput.focus();
            return;

        }


        // Validasi semester.
        const angkaSemester = Number(semester);

        if (
            semester === "" ||
            !/^-?\d+$/.test(semester) ||
            !Number.isInteger(angkaSemester) ||
            angkaSemester < 1 ||
            angkaSemester > 14
        ) {

            tampilkanKesalahan(
                "Semester harus diisi dengan angka 1 sampai 14."
            );

            semesterInput.focus();
            return;

        }


        // Validasi tanggal.
        if (tanggal === "") {

            tampilkanKesalahan(
                "Tanggal kunjungan harus diisi."
            );

            tanggalInput.focus();
            return;

        }

        const tanggalObj = new Date(tanggal + "T00:00:00");

        if (
            Number.isNaN(tanggalObj.getTime()) ||
            tanggalObj.toISOString().slice(0, 10) !== tanggal
        ) {

            tampilkanKesalahan(
                "Tanggal kunjungan tidak valid."
            );

            tanggalInput.focus();
            return;

        }


        // Validasi jenis pesan.
        if (!jenisPesan) {

            tampilkanKesalahan(
                "Pilih jenis pesan."
            );

            return;

        }


        // Validasi topik yang diminati.
        if (topikDipilih.length === 0) {

            tampilkanKesalahan(
                "Pilih minimal satu topik yang diminati."
            );

            return;

        }

        const minatValid = Array.from(topikDipilih).every(
            (input) => ["HTML", "CSS"].includes(input.value)
        );

        if (!minatValid) {

            tampilkanKesalahan(
                "Pilihan topik tidak valid."
            );

            return;

        }


        // Validasi program studi.
        if (!["SI", "TI"].includes(prodi)) {

            tampilkanKesalahan(
                "Pilih program studi yang valid."
            );

            prodiInput.focus();
            return;

        }


        // Validasi pesan.
        if (pesan.length === 0 || pesan.length > 300) {

            tampilkanKesalahan(
                "Pesan harus diisi dan maksimal 300 karakter."
            );

            pesanInput.focus();
            return;

        }


        // Semua validasi berhasil.
        // Formulir dikirim ke PHP untuk diproses.
        contactForm.submit();

    });


    // ========================================
    // RESET FORMULIR
    // ========================================

    contactForm.addEventListener("reset", () => {

        hapusKesalahan();

    });


    // ========================================
    // MENGHAPUS PESAN SAAT INPUT BERUBAH
    // ========================================

    contactForm.addEventListener("input", () => {

        hapusKesalahan();

    });

    contactForm.addEventListener("change", () => {

        hapusKesalahan();

    });

});
