<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>
<?php include '../config/koneksi.php'; ?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    .map-container { height: 80vh; width: 100%; border-radius: 12px; z-index: 1; }
    
    .nasabah-list {
        height: 80vh; 
        overflow-y: auto; 
        padding-right: 5px;
    }
    
    .nasabah-item {
        cursor: pointer;
        transition: all 0.2s;
        border-left: 4px solid transparent;
    }
    
    .nasabah-item:hover {
        background-color: #f8f9fa;
        border-left: 4px solid var(--bsi-teal);
    }

    .nasabah-item.active {
        background-color: #e0f7fa;
        border-left: 4px solid var(--bsi-teal);
    }

    /* CSS UNTUK LEGENDA PETA */
    .legend {
        background: white;
        padding: 10px;
        line-height: 1.5;
        color: #555;
        border-radius: 5px;
        box-shadow: 0 0 15px rgba(0,0,0,0.2);
        font-size: 12px;
    }
    .legend i {
        width: 18px;
        height: 18px;
        float: left;
        margin-right: 8px;
        opacity: 0.7;
        border-radius: 50%;
    }
    /* Warna Legenda */
    .leg-kantor { background: #0d6efd; border: 2px solid white; } /* Biru */
    .leg-lancar { background: #198754; } /* Hijau */
    .leg-macet { background: #dc3545; } /* Merah */
</style>

<nav aria-label="breadcrumb" class="mt-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
    <li class="breadcrumb-item active">Peta Sebaran Nasabah</li>
  </ol>
</nav>

<div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Peta Sebaran Nasabah</h1>
    <button onclick="location.reload();" class="btn btn-sm btn-outline-secondary"><i class="fas fa-sync-alt"></i> Refresh Peta</button>
</div>

<div class="row">
    
    <div class="col-md-3">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white">
                <input type="text" id="cariNasabah" class="form-control form-control-sm" placeholder="🔍 Cari nama nasabah...">
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush nasabah-list" id="listContainer">
                    
                    <?php
                    // Ambil Data Nasabah Berkoordinat
                    $query = "SELECT nasabah.*, pembiayaan.kolektibilitas 
                              FROM nasabah 
                              LEFT JOIN pembiayaan ON nasabah.id_nasabah = pembiayaan.id_nasabah 
                              WHERE nasabah.latitude != '' AND nasabah.longitude != '' 
                              GROUP BY nasabah.id_nasabah"; 
                    
                    $result = mysqli_query($koneksi, $query);
                    $data_lokasi = []; 

                    if(mysqli_num_rows($result) > 0){
                        while($row = mysqli_fetch_assoc($result)){
                            $data_lokasi[] = $row;
                            
                            $bg_badge = ($row['kolektibilitas'] == 'Lancar') ? 'success' : 'danger';
                            $txt_status = ($row['kolektibilitas'] == '') ? 'Tidak Ada Akad' : $row['kolektibilitas'];
                    ?>
                        <div class="list-group-item nasabah-item p-3" 
                             onclick="fokusKePeta(<?php echo $row['latitude']; ?>, <?php echo $row['longitude']; ?>, '<?php echo $row['id_nasabah']; ?>')">
                            
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1 fw-bold text-dark"><?php echo $row['nama_lengkap']; ?></h6>
                                <span class="badge bg-<?php echo $bg_badge; ?>"><?php echo $txt_status; ?></span>
                            </div>
                            <small class="text-muted d-block text-truncate" style="max-width: 200px;">
                                <i class="fas fa-map-marker-alt me-1 text-danger"></i> <?php echo $row['alamat']; ?>
                            </small>
                        </div>

                    <?php 
                        }
                    } else {
                        echo "<div class='p-3 text-center text-muted'>Belum ada nasabah yang memiliki data koordinat.</div>";
                    }
                    ?>

                </div>
            </div>
        </div>
    </div>

    <div class="col-md-9">
        <div class="card shadow-sm">
            <div class="card-body p-1 position-relative">
                <div id="map" class="map-container"></div>
            </div>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // 1. Inisialisasi Peta (Default Lokasi Tengah: Kertak Hanyar)
    // Koordinat Pusat diarahkan ke sekitar Kertak Hanyar
    var map = L.map('map').setView([-3.348574, 114.625693], 14);

    // 2. Tile Layer (OpenStreetMap)
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // =========================================================
    // FITUR 1: MARKER KANTOR BSI (STATIC)
    // =========================================================
    // Kita buat icon khusus (Warna Biru / Icon Gedung)
    var bsiIcon = L.divIcon({
        className: 'custom-div-icon',
        html: "<div style='background-color:#0d6efd; width:30px; height:30px; border-radius:50%; border:3px solid white; box-shadow:0 0 5px black; display:flex; justify-content:center; align-items:center; color:white;'><i class='fas fa-building'></i></div>",
        iconSize: [30, 30],
        iconAnchor: [15, 15]
    });

    var bsiMarker = L.marker([-3.358316933571272, 114.63295673781283], {icon: bsiIcon}).addTo(map);
    bsiMarker.bindPopup("<b>KANTOR BSI KCP KERTAK HANYAR</b><br>Jl. A. Yani Km. 7.5 (Samping Gg. Jingga)<br>Pusat Operasional").openPopup();


    // =========================================================
    // FITUR 2: MARKER NASABAH (DYNAMIC FROM DB)
    // =========================================================
    var dataNasabah = <?php echo json_encode($data_lokasi); ?>;
    var markers = {}; 

    dataNasabah.forEach(function(n) {
        
        // Warna Marker berdasarkan Status Macet/Lancar
        var color = (n.kolektibilitas == 'Lancar') ? '#198754' : '#dc3545'; // Hijau : Merah
        
        // Custom Icon Bulat Sederhana
        var customIcon = L.divIcon({
            className: 'custom-div-icon',
            html: `<div style='background-color:${color}; width:20px; height:20px; border-radius:50%; border:2px solid white; box-shadow:0 0 3px black;'></div>`,
            iconSize: [20, 20],
            iconAnchor: [10, 10]
        });

        // Konten Popup
        var popupContent = `
            <div style="min-width: 200px;">
                <h6 class="fw-bold mb-1">${n.nama_lengkap}</h6>
                <span class="badge bg-${(n.kolektibilitas == 'Lancar' ? 'success' : 'danger')} mb-2">${n.kolektibilitas}</span><br>
                <small><i class="fas fa-home me-1"></i> ${n.alamat}</small><br>
                <hr class="my-1">
                <a href="https://www.google.com/maps/dir/?api=1&destination=${n.latitude},${n.longitude}" target="_blank" class="btn btn-sm btn-primary w-100 mt-1">
                    <i class="fas fa-directions me-1"></i> Rute ke Lokasi
                </a>
            </div>
        `;

        var marker = L.marker([n.latitude, n.longitude], {icon: customIcon}).addTo(map);
        marker.bindPopup(popupContent);
        markers[n.id_nasabah] = marker;
    });

    // =========================================================
    // FITUR 3: KOTAK LEGENDA (POJOK KANAN BAWAH)
    // =========================================================
    var legend = L.control({position: 'bottomright'});

    legend.onAdd = function (map) {
        var div = L.DomUtil.create('div', 'legend');
        div.innerHTML += "<strong>Keterangan Simbol</strong><br>";
        div.innerHTML += '<i class="leg-kantor"></i> Kantor BSI<br>';
        div.innerHTML += '<i class="leg-lancar"></i> Nasabah Lancar<br>';
        div.innerHTML += '<i class="leg-macet"></i> Nasabah Macet<br>';
        return div;
    };

    legend.addTo(map);


    // =========================================================
    // FITUR 4: INTERAKSI
    // =========================================================
    function fokusKePeta(lat, lng, id) {
        map.flyTo([lat, lng], 17, { animate: true, duration: 1.5 });
        if (markers[id]) {
            setTimeout(function() { markers[id].openPopup(); }, 1500);
        }
    }

    document.getElementById('cariNasabah').addEventListener('keyup', function() {
        var value = this.value.toLowerCase();
        document.querySelectorAll('.nasabah-item').forEach(function(item) {
            item.style.display = item.innerText.toLowerCase().includes(value) ? "" : "none";
        });
    });
</script>