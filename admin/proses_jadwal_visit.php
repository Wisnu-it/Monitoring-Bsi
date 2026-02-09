<?php
session_start();
include '../config/koneksi.php';

if(isset($_POST['kirim_visit'])){
    $id_nasabah = $_POST['id_nasabah'];
    $tgl_visit  = $_POST['tgl_visit'];
    $jam_visit  = $_POST['jam_visit'];
    $petugas    = $_POST['nama_petugas'];
    // Amankan inputan user juga
    $tujuan     = mysqli_real_escape_string($koneksi, $_POST['tujuan']);

    // GENERATE ISI PESAN
    // Perhatikan: Assalamu'alaikum punya tanda petik yang bikin error
    $judul_pesan = "Pemberitahuan Kunjungan Petugas";
    $isi_pesan   = "Assalamu'alaikum Wr. Wb.\n\nYth. Bapak/Ibu Nasabah,\nMelalui pesan ini kami informasikan bahwa petugas kami ($petugas) akan melakukan kunjungan silaturahmi pada:\n\nTanggal: $tgl_visit\nPukul: $jam_visit WITA\nKeperluan: $tujuan\n\nMohon kesediaan waktunya. Terima kasih.";

    // SOLUSI UTAMA: MENGAMANKAN STRING (ESCAPE STRING)
    // Fungsi ini akan mengubah tanda (') menjadi (\') agar aman masuk database
    $isi_pesan_aman = mysqli_real_escape_string($koneksi, $isi_pesan);
    $judul_aman     = mysqli_real_escape_string($koneksi, $judul_pesan);

    // 1. KIRIM KE KOTAK MASUK NASABAH (TABEL PESAN)
    // Pastikan tabel Anda punya kolom: status (enum 'dibaca','belum') dan tanggal (datetime)
    $query_pesan = "INSERT INTO pesan (id_nasabah, pengirim, judul, isi_pesan, status, tanggal) 
                    VALUES ('$id_nasabah', 'Admin Collection', '$judul_aman', '$isi_pesan_aman', 'belum_dibaca', NOW())";

    if(mysqli_query($koneksi, $query_pesan)){
        
        // 2. CATAT JUGA DI RIWAYAT FOLLOW UP (TABEL FOLLOW_UP)
        // Kita butuh ID Pembiayaan nasabah ini
        $q_pem = mysqli_query($koneksi, "SELECT id_pembiayaan FROM pembiayaan WHERE id_nasabah='$id_nasabah' LIMIT 1");
        
        if(mysqli_num_rows($q_pem) > 0){
            $d_pem = mysqli_fetch_assoc($q_pem);
            $id_pembiayaan = $d_pem['id_pembiayaan'];
            $id_pegawai    = $_SESSION['id_pegawai']; // ID Admin yang login
            
            $log_aktivitas = "Menjadwalkan Visit: $tgl_visit ($jam_visit)";
            
            // Masukkan ke log monitoring
            $query_log = "INSERT INTO follow_up (id_pembiayaan, id_pegawai, metode_hubungi, hasil_respon, status_janji, tanggal_dihubungi) 
                          VALUES ('$id_pembiayaan', '$id_pegawai', 'Kunjungan', '$log_aktivitas', 'Menunggu', NOW())";
            
            mysqli_query($koneksi, $query_log);
        }

        // Berhasil
        header("location:monitoring.php?pesan=Jadwal kunjungan berhasil dikirim ke nasabah.");
    
    } else {
        // Jika masih error, tampilkan detailnya
        echo "Gagal mengirim pesan: " . mysqli_error($koneksi);
    }
}
?>