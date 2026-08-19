<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Location Test</title>

    <style>
        body {
            font-family: Arial;
            background: #f2f4f7;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 350px;
            text-align: center;
            box-shadow: 0 5px 20px #0002;
        }

        button {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            background: #1677ff;
            color: white;
            cursor: pointer;
            font-size: 16px;
        }

        #status {
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="card">

    <h2>📍 Location Test</h2>

    <p>
        Klik tombol di bawah untuk menguji
        akses lokasi.
    </p>

    <button onclick="getLocation()">
        Izinkan Lokasi
    </button>

    <p id="status"></p>

</div>

<script>

function getLocation() {

    const status = document.getElementById("status");

    if (!navigator.geolocation) {
        status.innerText = "Browser tidak mendukung lokasi.";
        return;
    }

    status.innerText = "Meminta izin lokasi...";

    navigator.geolocation.getCurrentPosition(

        function(position) {

            const data = {
                latitude: position.coords.latitude,
                longitude: position.coords.longitude,
                accuracy: position.coords.accuracy
            };

            status.innerText = "📡 Mengirim data...";

            fetch("save.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify(data)
            })

            .then(response => response.json())

            .then(result => {

                if (result.success) {
                    status.innerText =
                        "✅ Lokasi berhasil disimpan!";
                } else {
                    status.innerText =
                        "❌ Gagal menyimpan lokasi.";
                }

            })

            .catch(error => {

                console.error(error);

                status.innerText =
                    "❌ Terjadi kesalahan.";

            });

        },

        function(error) {

            if (error.code === 1) {
                status.innerText =
                    "❌ Izin lokasi ditolak.";
            }

            else if (error.code === 2) {
                status.innerText =
                    "❌ Lokasi tidak tersedia.";
            }

            else if (error.code === 3) {
                status.innerText =
                    "❌ Permintaan lokasi timeout.";
            }

        },

        {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 0
        }

    );

}

</script>

</body>
</html>