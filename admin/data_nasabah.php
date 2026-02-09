<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
    /* Styling khusus untuk Peta di dalam Modal agar responsif */
    #mapPickerTambah, #mapPickerEdit {
        height: 300px;
        width: 100%;
        border-radius: 8px;
        margin-top: 10px;
        border: 1px solid #ccc;
    }
    .tabel-kyc th { 
        background-color: #343a40; 
        color: white; 
        text-align: center; 
        vertical-align: middle; 
    }
</style>

<nav aria-label="breadcrumb" class="mt-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Data Nasabah (KYC)</li>
  </ol>
</nav>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Master Data Nasabah</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="cetak_nasabah.php" target="_blank" class="btn btn-sm btn-success me-2">
            <i class="fas fa-print me-1"></i> Cetak Laporan
        </a>
        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus me-1"></i> Tambah Nasabah Baru
        </button>
    </div>
</div>

<?php if(isset($_GET['pesan'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Notifikasi:</strong> <?php echo $_GET['pesan']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-striped table-bordered table-hover align-middle tabel-kyc">
        <thead>
            <tr>
                <th>No</th>
                <th>Identitas (CIF/NIK)</th>
                <th>No. Rekening</th>
                <th>Biodata & Pekerjaan</th>
                <th>Alamat & Lokasi Map</th>
                <th>Status KYC</th>
                <th width="12%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include '../config/koneksi.php';
            $no = 1;
            $query = mysqli_query($koneksi, "SELECT * FROM nasabah ORDER BY id_nasabah DESC");
            while($row = mysqli_fetch_assoc($query)) :
            ?>
            <tr>
                <td class="text-center"><?php echo $no++; ?></td>
                <td>
                    <strong>CIF: <?php echo $row['cif']; ?></strong><br>
                    <small class="text-primary">NIK: <?php echo !empty($row['nik']) ? $row['nik'] : '-'; ?></small>
                </td>
                <td class="text-center">
                    <span class="badge bg-light text-dark border"><?php echo !empty($row['no_rekening']) ? $row['no_rekening'] : '-'; ?></span>
                </td>
                <td>
                    <b><?php echo $row['nama_lengkap']; ?></b><br>
                    <small class="text-muted">
                        <?php echo $row['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?> | 
                        <?php echo !empty($row['pekerjaan']) ? $row['pekerjaan'] : '-'; ?>
                    </small>
                </td>
                <td>
                    <small><i class="fas fa-map-marker-alt text-danger"></i> <?php echo $row['alamat']; ?></small>
                    <?php if(!empty($row['latitude'])): ?>
                        <br><span class="badge bg-info text-dark mt-1" style="font-size: 0.7rem;">
                            <i class="fas fa-satellite-dish me-1"></i>Koordinat Terkunci
                        </span>
                    <?php endif; ?>
                </td>
                <td class="text-center">
                    <span class="badge <?php echo $row['status_kyc'] == 'valid' ? 'bg-success' : 'bg-warning text-dark'; ?>">
                        <?php echo strtoupper($row['status_kyc']); ?>
                    </span>
                </td>
                <td class="text-center">
                    <div class="btn-group">
                        <button type="button" class="btn btn-warning btn-sm text-white" 
                            title="Edit Data" data-bs-toggle="modal" data-bs-target="#modalEdit"
                            onclick="isiEdit(
                                '<?php echo $row['id_nasabah']; ?>', '<?php echo $row['cif']; ?>', '<?php echo $row['nik']; ?>',
                                '<?php echo $row['no_rekening']; ?>', '<?php echo $row['nama_lengkap']; ?>', '<?php echo $row['tempat_lahir']; ?>',
                                '<?php echo $row['tanggal_lahir']; ?>', '<?php echo $row['jenis_kelamin']; ?>', '<?php echo $row['status_perkawinan']; ?>',
                                '<?php echo $row['pekerjaan']; ?>', '<?php echo $row['nama_ibu_kandung']; ?>', '<?php echo $row['no_hp']; ?>',
                                '<?php echo $row['alamat']; ?>', '<?php echo $row['alamat_aktif']; ?>', '<?php echo $row['status_kyc']; ?>',
                                '<?php echo $row['latitude']; ?>', '<?php echo $row['longitude']; ?>'
                            )">
                            <i class="fas fa-edit"></i>
                        </button>
                        <a href="proses_nasabah.php?hapus=<?php echo $row['id_nasabah']; ?>" 
                           class="btn btn-danger btn-sm" onclick="return confirm('Hapus nasabah ini?')">
                           <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Registrasi Nasabah & Mapping Lokasi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="proses_nasabah.php" method="POST">
          <div class="modal-body">
            <div class="row">
                <div class="col-md-6 border-end">
                    <h6 class="text-primary fw-bold">1. Data Identitas</h6>
                    <div class="mb-2"><label>NIK (KTP)</label><input type="number" name="nik" class="form-control" required></div>
                    <div class="mb-2"><label>Nomor CIF</label><input type="text" name="cif" class="form-control" required></div>
                    <div class="mb-2"><label>Nama Lengkap</label><input type="text" name="nama_lengkap" class="form-control" required></div>
                    <div class="row">
                        <div class="col-6 mb-2"><label>Tempat Lahir</label><input type="text" name="tempat_lahir" class="form-control"></div>
                        <div class="col-6 mb-2"><label>Tgl Lahir</label><input type="date" name="tanggal_lahir" class="form-control"></div>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-2">
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select">
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-6 mb-2">
                            <label>Status Nikah</label>
                            <select name="status_perkawinan" class="form-select">
                                <option value="Belum Menikah">Belum Menikah</option>
                                <option value="Menikah">Menikah</option>
                                <option value="Cerai">Cerai</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-2"><label>Pekerjaan</label><input type="text" name="pekerjaan" class="form-control"></div>
                    <div class="mb-2"><label>Nama Ibu Kandung</label><input type="text" name="nama_ibu" class="form-control" required></div>
                </div>
                
                <div class="col-md-6">
                    <h6 class="text-primary fw-bold">2. Alamat & Titik Koordinat</h6>
                    <div class="mb-2"><label>No HP (WhatsApp)</label><input type="text" name="no_hp" class="form-control" required></div>
                    <div class="mb-2"><label>No Rekening BSI</label><input type="text" name="no_rekening" class="form-control"></div>
                    
                    <label>Alamat (Sesuai KTP)</label>
                    <div class="input-group mb-2">
                        <input type="text" name="alamat" id="alamat_tambah" class="form-control" placeholder="Cari lokasi..." required>
                        <button class="btn btn-outline-primary" type="button" onclick="cariDiPeta('tambah')">
                            <i class="fas fa-search-location"></i>
                        </button>
                    </div>

                    <div id="mapPickerTambah"></div>
                    <div class="row mt-2">
                        <div class="col-6"><input type="text" name="latitude" id="lat_tambah" class="form-control form-control-sm" placeholder="Latitude" readonly></div>
                        <div class="col-6"><input type="text" name="longitude" id="long_tambah" class="form-control form-control-sm" placeholder="Longitude" readonly></div>
                    </div>
                </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" name="simpan_nasabah" class="btn btn-primary w-100">Simpan Data Nasabah</button>
          </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title">Update Data Nasabah</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="proses_nasabah.php" method="POST">
          <div class="modal-body">
            <input type="hidden" name="id_nasabah" id="edit_id">
            <div class="row">
                <div class="col-md-6 border-end">
                    <div class="mb-2"><label>NIK</label><input type="number" name="nik" id="edit_nik" class="form-control"></div>
                    <div class="mb-2"><label>Nomor CIF</label><input type="text" name="cif" id="edit_cif" class="form-control" readonly style="background:#eee;"></div>
                    <div class="mb-2"><label>Nama Lengkap</label><input type="text" name="nama_lengkap" id="edit_nama" class="form-control" required></div>
                    <div class="row">
                        <div class="col-6 mb-2"><label>Tempat Lahir</label><input type="text" name="tempat_lahir" id="edit_tmpl" class="form-control"></div>
                        <div class="col-6 mb-2"><label>Tgl Lahir</label><input type="date" name="tanggal_lahir" id="edit_tgll" class="form-control"></div>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-2">
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" id="edit_jk" class="form-select">
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-6 mb-2">
                            <label>Status Nikah</label>
                            <select name="status_perkawinan" id="edit_status_nikah" class="form-select">
                                <option value="Belum Menikah">Belum Menikah</option>
                                <option value="Menikah">Menikah</option>
                                <option value="Cerai">Cerai</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-2"><label>Nama Ibu Kandung</label><input type="text" name="nama_ibu" id="edit_ibu" class="form-control"></div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-2"><label>No Rekening</label><input type="text" name="no_rekening" id="edit_rek" class="form-control"></div>
                    <div class="mb-2"><label>Status KYC</label>
                        <select name="status_kyc" id="edit_status_kyc" class="form-select">
                            <option value="valid">Valid</option>
                            <option value="invalid">Invalid</option>
                        </select>
                    </div>
                    <label>Update Alamat</label>
                    <div class="input-group mb-2">
                        <input type="text" name="alamat" id="edit_alamat" class="form-control">
                        <button class="btn btn-outline-dark" type="button" onclick="cariDiPeta('edit')"><i class="fas fa-search"></i></button>
                    </div>
                    <div id="mapPickerEdit"></div>
                    <div class="row mt-2">
                        <div class="col-6"><input type="text" name="latitude" id="edit_lat" class="form-control form-control-sm" readonly></div>
                        <div class="col-6"><input type="text" name="longitude" id="edit_long" class="form-control form-control-sm" readonly></div>
                    </div>
                </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" name="update_nasabah" class="btn btn-warning w-100">Simpan Perubahan</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
var mapTambah, markerTambah, mapEdit, markerEdit;

// Fungsi untuk mentransfer data dari Tabel ke Modal Edit secara dinamis
function isiEdit(id, cif, nik, rek, nama, tmpl, tgll, jk, status_p, job, ibu, hp, alamat, domisili, status_k, lat, long) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_cif').value = cif;
    document.getElementById('edit_nik').value = nik;
    document.getElementById('edit_rek').value = rek;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_tmpl').value = tmpl;
    document.getElementById('edit_tgll').value = tgll;
    document.getElementById('edit_jk').value = jk;
    document.getElementById('edit_status_nikah').value = status_p;
    document.getElementById('edit_ibu').value = ibu;
    document.getElementById('edit_hp').value = hp;
    document.getElementById('edit_job').value = job;
    document.getElementById('edit_alamat').value = alamat;
    document.getElementById('edit_status_kyc').value = status_k;
    document.getElementById('edit_lat').value = lat;
    document.getElementById('edit_long').value = long;
    
    // Simpan koordinat ke variabel window agar peta bisa memusatkan view saat modal terbuka
    window.tempLatEdit = lat;
    window.tempLongEdit = long;
}

// Logika Inisialisasi Peta pada Modal Tambah
document.getElementById('modalTambah').addEventListener('shown.bs.modal', function () {
    if (!mapTambah) {
        mapTambah = L.map('mapPickerTambah').setView([-3.3194, 114.5908], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(mapTambah);
        mapTambah.on('click', function(e) {
            if (markerTambah) { markerTambah.setLatLng(e.latlng); } 
            else { markerTambah = L.marker(e.latlng).addTo(mapTambah); }
            document.getElementById('lat_tambah').value = e.latlng.lat;
            document.getElementById('long_tambah').value = e.latlng.lng;
        });
    }
    mapTambah.invalidateSize();
});

// Logika Inisialisasi Peta pada Modal Edit
document.getElementById('modalEdit').addEventListener('shown.bs.modal', function () {
    if (!mapEdit) {
        mapEdit = L.map('mapPickerEdit').setView([-3.3194, 114.5908], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(mapEdit);
        mapEdit.on('click', function(e) {
            if (markerEdit) { markerEdit.setLatLng(e.latlng); } 
            else { markerEdit = L.marker(e.latlng).addTo(mapEdit); }
            document.getElementById('edit_lat').value = e.latlng.lat;
            document.getElementById('edit_long').value = e.latlng.lng;
        });
    }
    // Set view ke lokasi nasabah jika koordinat tersedia
    if(window.tempLatEdit && window.tempLongEdit) {
        var loc = [window.tempLatEdit, window.tempLongEdit];
        mapEdit.setView(loc, 15);
        if (markerEdit) { markerEdit.setLatLng(loc); } else { markerEdit = L.marker(loc).addTo(mapEdit); }
    }
    mapEdit.invalidateSize();
});

// Fungsi Geocoding (Mencari koordinat berdasarkan input alamat teks)
function cariDiPeta(tipe) {
    var alamat = tipe == 'tambah' ? document.getElementById('alamat_tambah').value : document.getElementById('edit_alamat').value;
    var mapObj = tipe == 'tambah' ? mapTambah : mapEdit;
    var latId = tipe == 'tambah' ? 'lat_tambah' : 'edit_lat';
    var longId = tipe == 'tambah' ? 'long_tambah' : 'edit_long';

    fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${alamat} Banjarmasin`)
    .then(res => res.json())
    .then(data => {
        if(data.length > 0) {
            var loc = [data[0].lat, data[0].lon];
            mapObj.setView(loc, 16);
            if(tipe == 'tambah'){
                if (markerTambah) markerTambah.setLatLng(loc); else markerTambah = L.marker(loc).addTo(mapObj);
            } else {
                if (markerEdit) markerEdit.setLatLng(loc); else markerEdit = L.marker(loc).addTo(mapObj);
            }
            document.getElementById(latId).value = data[0].lat;
            document.getElementById(longId).value = data[0].lon;
        } else {
            alert("Lokasi tidak ditemukan. Silakan tentukan titik secara manual pada peta.");
        }
    });
}
</script>

<?php include 'footer.php'; ?>