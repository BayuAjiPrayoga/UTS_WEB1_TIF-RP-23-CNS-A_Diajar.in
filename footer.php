<footer class="bg-dark text-white text-center p-3 mt-5 diajarin-section">
        <div class="container">
            <p class="mb-0">@Copyright by 23552011194_BAYU AJI PRAYOGA_TIF RP-23 CNS A</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
    // Fungsi ini akan dijalankan setelah halaman selesai dimuat
    document.addEventListener("DOMContentLoaded", function() {

        // Cek apakah elemen timer ada di halaman ini
        if (document.getElementById("countdown-detik")) {
            
            // Atur waktu akhir countdown (misal: 5 jam, 38 menit dari sekarang)
            // Anda bisa mengganti ini dengan tanggal target
            const targetDate = new Date().getTime() + (5 * 60 * 60 * 1000) + (38 * 60 * 1000) + (51 * 1000);

            // Ambil elemen span
            const elHari = document.getElementById("countdown-hari");
            const elJam = document.getElementById("countdown-jam");
            const elMenit = document.getElementById("countdown-menit");
            const elDetik = document.getElementById("countdown-detik");

            // Perbarui timer setiap 1 detik
            const timerInterval = setInterval(function() {
                // Dapatkan waktu sekarang
                const now = new Date().getTime();
                
                // Hitung sisa waktu
                const sisaWaktu = targetDate - now;
                
                // Hitung hari, jam, menit, detik
                const hari = Math.floor(sisaWaktu / (1000 * 60 * 60 * 24));
                const jam = Math.floor((sisaWaktu % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const menit = Math.floor((sisaWaktu % (1000 * 60 * 60)) / (1000 * 60));
                const detik = Math.floor((sisaWaktu % (1000 * 60)) / 1000);
                
                // Tampilkan hasilnya ke HTML
                elHari.innerHTML = hari;
                elJam.innerHTML = jam;
                elMenit.innerHTML = menit;
                elDetik.innerHTML = detik;
                
                // Jika waktu habis
                if (sisaWaktu < 0) {
                    clearInterval(timerInterval);
                    elHari.innerHTML = "0";
                    elJam.innerHTML = "0";
                    elMenit.innerHTML = "0";
                    elDetik.innerHTML = "0";
                }
            }, 1000); // 1000ms = 1 detik
        }
    });
    </script>
    </body>
</html>