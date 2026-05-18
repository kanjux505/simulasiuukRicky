<html>
<head>
    <title>apk absen</title>
</head>
<body>

    <center>
        <h1>selamat datang di apk absen</h1>
        <p>klik tombol ini buat absen</p>
        
        <!-- Kolom input nama sederhana -->
        <input type="text" id="inputNama" placeholder="Masukkan Nama Kamu">
        <br><br>

        <!-- Tombol Absen bawaan kamu -->
        <button class="btn-absen" onclick="absenSekarang()">Absen Sekarang</button>

        <br><br>
        <h3>Daftar Orang Yang Sudah Absen:</h3>
        <!-- Tempat nampilin hasil absen -->
        <div id="tempatHasil"></div>
    </center>

    <style>
        /* CSS bawaan kamu kemarin */
        .btn-absen {
            background-color: #4CAF50; /* hijau */
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-absen:hover {
            background-color: #45a049; /* hijau lebih gelap saat hover */
        }

        /* Tambahan CSS simpel biar gak terlalu polos */
        #inputNama {
            padding: 8px;
            font-size: 14px;
        }
        #tempatHasil {
            font-family: sans-serif;
            font-size: 18px;
            color: blue;
        }
    </style>

    <script>
        // Fungsi JS paling standar buat anak SMK
        function absenSekarang() {
            // Ambil teks dari inputan nama
            var nama = document.getElementById("inputNama").value;

            // Cek kalau namanya kosong
            if (nama == "") {
                alert("Nama tidak boleh kosong!");
            } else {
                // Ambil jam saat ini
                var dt = new Date();
                var jam = dt.getHours() + ":" + dt.getMinutes();

                // Tampilkan hasil di bawah tombol
                // Pakai += biar kalau ada yang absen lagi, namanya nambah di bawahnya
                document.getElementById("tempatHasil").innerHTML += nama + " berhasil absen pada jam " + jam + "<br>";
                
                // Kosongkan lagi inputannya setelah klik
                document.getElementById("inputNama").value = "";
                
                alert("Absen Sukses!");
            }
        }
    </script>

</body>
</html>