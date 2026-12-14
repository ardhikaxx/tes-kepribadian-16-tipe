/**
 * Tipekamu | Perhitungan 4 kelompok, masing-masing 15 pasang pernyataan.
 *
 * A = pernyataan pertama, B = pernyataan kedua pada naskah asli.
 * Pemetaan huruf di bawah merupakan asumsi berdasarkan urutan pernyataan.
 * Cocokkan dengan kunci yang digunakan sebelum menerbitkan tes.
 * Persentase menyatakan proporsi jawaban dalam setiap kelompok.
 *
 * Di halaman web, muat <script src="tipekamu-mbti.js"></script> lebih dahulu.
 * Di Node.js, gunakan const TipekamuMBTI = require("./tipekamu-mbti.js").
 *
 * Contoh 1 — bila jumlah jawaban untuk kedelapan huruf sudah tersedia
 * const hasil = TipekamuMBTI.dariSkor({
 *   E: 10, I: 5, S: 6, N: 9, T: 8, F: 7, J: 11, P: 4
 * });
 * console.log(hasil.tipe);           // "ENTJ"
 * console.log(hasil.persentase.E);   // 67
 * console.log(hasil.persentase.I);   // 33
 *
 * Contoh 2 — bila formulir mengirim 60 jawaban "A" atau "B"
 * const contoh = ["AAAAAAAAAABBBBB", "AAAAAABBBBBBBBB",
 *                 "AAAAAAAABBBBBBB", "AAAAAAAAAAABBBB"].join("").split("");
 * const hasilTes = TipekamuMBTI.dariJawaban(contoh);
 * console.log(hasilTes.skor.E, hasilTes.tipe); // 10 "ENTJ"
 *
 * Gunakan satu grup radio per nomor. Pertahankan 60 posisi sesuai urutan
 * asli, termasuk posisi yang belum diisi. Jika urutan tampilan diacak,
 * kembalikan jawaban ke urutan dan kode aslinya sebelum menghitung.
 * Bila data tidak lengkap atau tidak valid, tangkap galat dengan try/catch,
 * tampilkan pesan galat, lalu minta peserta melengkapi jawaban.
 */
const TipekamuMBTI = (() => {
  "use strict";
  const jumlah = 15;
  const pasangan = [
    ["E", "I"], // Kelompok 1, nomor  1–15
    ["S", "N"], // Kelompok 2, nomor 16–30
    ["T", "F"], // Kelompok 3, nomor 31–45
    ["J", "P"]  // Kelompok 4, nomor 46–60
  ];

  function dariSkor(data) {
    if (!data || typeof data !== "object" || Array.isArray(data)) {
      throw new TypeError("Masukkan jumlah jawaban untuk kedelapan huruf.");
    }
    const skor = {};
    const persentase = {};
    let tipe = "";

    for (const [a, b] of pasangan) {
      const x = data[a];
      const y = data[b];
      if (!Number.isInteger(x) || !Number.isInteger(y) ||
          x < 0 || y < 0 || x + y !== jumlah) {
        throw new RangeError(
          "Skor " + a + " dan " + b + " harus berupa bilangan bulat 0–15 dengan total 15."
        );
      }
      skor[a] = x;
      skor[b] = y;
      persentase[a] = Math.round((x / jumlah) * 100);
      persentase[b] = 100 - persentase[a];
      // Jumlah ganjil, sehingga skor tidak bisa seri jika data lengkap.
      tipe += x > y ? a : b;
    }
    return { tipe, skor, persentase };
  }

  function dariJawaban(jawaban) {
    if (!Array.isArray(jawaban) || jawaban.length !== jumlah * pasangan.length) {
      throw new RangeError("Lengkapi seluruh 60 soal sebelum melihat hasil.");
    }
    const skor = {};
    for (const [indeks, [a, b]] of pasangan.entries()) {
      skor[a] = 0;
      skor[b] = 0;
      for (let i = 0; i < jumlah; i++) {
        const pilihan = jawaban[indeks * jumlah + i];
        if (pilihan !== "A" && pilihan !== "B") {
          throw new TypeError(
            "Pilih A atau B pada kelompok " + (indeks + 1) + ", soal " + (i + 1) + "."
          );
        }
        skor[pilihan === "A" ? a : b]++;
      }
    }
    return dariSkor(skor);
  }

  return Object.freeze({ dariSkor, dariJawaban });
})();

if (typeof module !== "undefined" && module.exports) {
  module.exports = TipekamuMBTI;
}
