/* =================================
   MENU NAVIGASI
================================= */

const menuToggle = document.getElementById("menuToggle");
const navbar = document.getElementById("navbar");

if (menuToggle && navbar) {
    menuToggle.addEventListener("click", function () {
        navbar.classList.toggle("active");
    });
}

/* =================================
   PENGATURAN KUIS
================================= */

let tahapSekarang = 0;

const totalTahap = 4;
const soalPerTahap = 5;

const semuaSoal = document.querySelectorAll(".question");
const quizResult = document.getElementById("quizResult");
const stageInfo = document.getElementById("stageInfo");
const questionInfo = document.getElementById("questionInfo");

/* Hanya berjalan jika halaman kuis dibuka */
if (semuaSoal.length > 0) {

    /* =================================
       MENAMPILKAN SOAL
    ================================= */

    function tampilkanSoal(index) {
        semuaSoal.forEach(function (soal) {
            soal.classList.remove("active-question");
            soal.classList.add("hidden-question");
        });

        semuaSoal[index].classList.remove("hidden-question");
        semuaSoal[index].classList.add("active-question");

        // DIUBAH: nomor soal 1-20
        questionInfo.textContent =
            `Soal ${index + 1} dari ${semuaSoal.length}`;

        // DITAMBAH: label tahap ikut berubah otomatis (tanpa menghentikan kuis)
        tahapSekarang = Math.floor(index / soalPerTahap);
        stageInfo.textContent =
            `Tahap ${tahapSekarang + 1} dari ${totalTahap}`;
    }

    /* =================================
       MEMERIKSA JAWABAN
    ================================= */

    function periksaJawaban(input) {
        const question = input.closest(".question");

        // Cegah jawaban diperiksa lebih dari sekali
        if (question.dataset.answered === "true") {
            return;
        }

        const jawabanBenar = Number(question.dataset.answer);
        const jawabanDipilih = Number(input.value);

        const feedback = question.querySelector(".feedback");
        const tombolNext = question.querySelector(".next-button");

        question.dataset.answered = "true";

        // Kunci semua pilihan jawaban
        question.querySelectorAll('input[type="radio"]').forEach(function (pilihan) {
            pilihan.disabled = true;
        });

        // Periksa jawaban
        if (jawabanDipilih === jawabanBenar) {
            feedback.textContent = "Benar! Jawaban kamu tepat.";
            feedback.className = "feedback benar";
        } else {
            const jawaban = question.querySelector(
                `input[value="${jawabanBenar}"]`
            ).parentElement.textContent.trim();

            feedback.textContent =
                "Jawaban salah. Jawaban yang benar: " + jawaban;

            feedback.className = "feedback salah";
        }

        // Aktifkan tombol Next saja.
        // Soal TIDAK berpindah di bagian ini.
        tombolNext.disabled = false;
    }

    /* =================================
       TOMBOL NEXT / LIHAT HASIL
       (DIUBAH)
    ================================= */

    function lanjutSoal(tombol) {
        if (tombol.disabled) {
            return;
        }

        const question = tombol.closest(".question");
        const index = Array.from(semuaSoal).indexOf(question);

        // Soal terakhir -> tampilkan hasil
        if (index === semuaSoal.length - 1) {
            question.classList.remove("active-question");
            question.classList.add("hidden-question");
            tampilkanHasil();
            return;
        }

        // Soal lainnya -> pindah ke soal berikutnya
        tampilkanSoal(index + 1);
        window.scrollTo({ top: 0, behavior: "smooth" });
    }

    /* =================================
       MENGHITUNG NILAI AKHIR
    ================================= */

    function hitungNilaiAkhir() {
        let totalBenar = 0;

        semuaSoal.forEach(function (soal) {
            const pilihan = soal.querySelector("input:checked");

            if (
                pilihan &&
                Number(pilihan.value) === Number(soal.dataset.answer)
            ) {
                totalBenar++;
            }
        });

        return Math.round(
            (totalBenar / semuaSoal.length) * 100
        );
    }

    /* =================================
       MENAMPILKAN HASIL AKHIR
       (DITAMBAH: menggantikan periksaTahap & lanjutTahap)
    ================================= */

    function escapeHtml(teks) {
        const div = document.createElement("div");
        div.textContent = teks;
        return div.innerHTML;
    }

    function tampilkanHasil() {
        let totalBenar = 0;
        let daftarSalah = "";

        semuaSoal.forEach(function (soal) {
            const pilihan = soal.querySelector("input:checked");
            const jawabanBenar = Number(soal.dataset.answer);

            const teksSoal = soal.querySelector("h3").textContent.trim();
            const teksBenar = soal
                .querySelector(`input[value="${jawabanBenar}"]`)
                .parentElement.textContent.trim();

            if (pilihan && Number(pilihan.value) === jawabanBenar) {
                totalBenar++;
            } else {
                const teksDipilih = pilihan
                    ? pilihan.parentElement.textContent.trim()
                    : "Tidak dijawab";

                daftarSalah += `
                    <div class="review-item">
                        <p class="review-soal">${escapeHtml(teksSoal)}</p>
                        <p class="review-salah">Jawabanmu: ${escapeHtml(teksDipilih)}</p>
                        <p class="review-benar">Jawaban yang benar: ${escapeHtml(teksBenar)}</p>
                    </div>
                `;
            }
        });

        const totalSalah = semuaSoal.length - totalBenar;

        let bagianSalah;
        if (totalSalah === 0) {
            bagianSalah = `<p><strong>Hebat! Semua jawabanmu benar.</strong></p>`;
        } else {
            bagianSalah = `
                <h3 class="review-title">Soal yang Perlu Dipelajari Lagi (${totalSalah})</h3>
                ${daftarSalah}
            `;
        }

        quizResult.innerHTML = `
            <h2>Kuis Selesai!</h2>
            <h3>Nilai Akhir: ${hitungNilaiAkhir()}</h3>
            <p>Jawaban benar: ${totalBenar} dari ${semuaSoal.length} soal.</p>
            ${bagianSalah}
            <button class="btn" onclick="ulangKuis()">
                Ulangi Kuis
            </button>
        `;

        stageInfo.textContent = "Kuis Selesai";
        questionInfo.textContent = "";

        quizResult.style.display = "block";
        quizResult.scrollIntoView({
            behavior: "smooth",
            block: "start"
        });
    }

    /* =================================
       MENGULANG KUIS
    ================================= */

    function ulangKuis() {
        tahapSekarang = 0;

        semuaSoal.forEach(function (soal) {
            soal.dataset.answered = "false";

            soal.querySelectorAll("input").forEach(function (pilihan) {
                pilihan.checked = false;
                pilihan.disabled = false;
            });

            soal.querySelector(".feedback").textContent = "";
            soal.querySelector(".feedback").className = "feedback";

            soal.querySelector(".next-button").disabled = true;

            soal.classList.remove("active-question");
            soal.classList.add("hidden-question");
        });

        stageInfo.textContent = "Tahap 1 dari 4";

        quizResult.innerHTML = "";
        quizResult.style.display = "none";

        tampilkanSoal(0);
        window.scrollTo({ top: 0, behavior: "smooth" });
    }

    // Tampilkan soal pertama
    tampilkanSoal(0);
}