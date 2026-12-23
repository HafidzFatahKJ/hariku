// obfuscate.js: mengacak kode JS hasil build supaya sulit dibaca orang lain (Praktikum 7).
// Di praktikum, kode disalin ke situs obfuscator.io lalu hasilnya ditempel kembali.
// Di sini langkahnya sama, tetapi dikerjakan otomatis dengan library dari pembuat situs itu.
// Cara menjalankan (setelah npm run build): npm run obfuscate
import fs from 'fs';                                  // fs: membaca dan menulis file
import JavaScriptObfuscator from 'javascript-obfuscator';

let folder = "dist/assets/";

// Memeriksa setiap file di folder dist/assets
for (let nama of fs.readdirSync(folder)) {
    // Hanya file .js yang diacak. File .css dan font dilewati
    if (nama.endsWith(".js")) {
        let kodeAsli = fs.readFileSync(folder + nama, "utf8");

        // Tanpa pengaturan tambahan = pilihan "Default" seperti di praktikum
        let hasil = JavaScriptObfuscator.obfuscate(kodeAsli);

        // Menimpa file asli dengan kode yang sudah diacak
        fs.writeFileSync(folder + nama, hasil.getObfuscatedCode());
        console.log("Selesai diacak: " + nama);
    }
}
