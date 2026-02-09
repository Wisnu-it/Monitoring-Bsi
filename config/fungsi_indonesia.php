<?php
function tgl_indo($tanggal){
    // 1. CEK: Jika tanggal kosong, null, atau format default database (0000-00-00)
    // Langsung kembalikan tanda strip "-" agar tidak error
    if($tanggal == "" || $tanggal == null || $tanggal == "0000-00-00"){
        return "-";
    }

	$bulan = array (
		1 =>   'Januari',
		'Februari',
		'Maret',
		'April',
		'Mei',
		'Juni',
		'Juli',
		'Agustus',
		'September',
		'Oktober',
		'November',
		'Desember'
	);
	
	$pecahkan = explode('-', $tanggal);
	
	// 2. CEK STRUKTUR: Pastikan formatnya benar YYYY-MM-DD (Ada 3 bagian)
	// Jika tidak ada 3 bagian, kembalikan teks aslinya saja (Safe Mode)
	if(count($pecahkan) < 3) {
	    return $tanggal; 
	}
 
	return $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
}

function hari_indo($tanggal){
    if($tanggal == "" || $tanggal == "0000-00-00") return "-";
    
    $hari = array ( 1 =>    'Senin',
                'Selasa',
                'Rabu',
                'Kamis',
                'Jumat',
                'Sabtu',
                'Minggu'
            );
    $num = date('N', strtotime($tanggal));
    return $hari[$num];
}
?>