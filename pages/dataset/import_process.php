<?php
include '../../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Validasi file upload
        if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("File tidak berhasil diupload!");
        }

        $file = $_FILES['csv_file'];
        $replace_data = isset($_POST['replace_data']);

        // Validasi ekstensi file
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($file_extension !== 'csv') {
            throw new Exception("File harus berformat CSV!");
        }

        // Validasi ukuran file (10MB max)
        if ($file['size'] > 10 * 1024 * 1024) {
            throw new Exception("File terlalu besar! Maksimal 10MB.");
        }

        // Baca file CSV langsung dari temporary upload
        if (($handle = fopen($file['tmp_name'], "r")) === FALSE) {
            throw new Exception("Gagal membuka file CSV!");
        }

        // Baca header
        $header = fgetcsv($handle);
        if ($header === FALSE) {
            fclose($handle);
            throw new Exception("File CSV kosong atau rusak!");
        }

        // Clean header dan validasi
        $header = array_map('trim', $header);
        $expected_headers = ['tanggal_lengkap', 'tanggal', 'bulan', 'tahun', 'jumlah_pasien', 'periode'];
        
        if ($header !== $expected_headers) {
            fclose($handle);
            throw new Exception("Header CSV tidak sesuai! Expected: " . implode(', ', $expected_headers) . ". Found: " . implode(', ', $header));
        }

        // Mulai transaksi database
        mysqli_autocommit($koneksi, false);

        // Jika replace data, hapus semua data lama
        if ($replace_data) {
            $delete_result = mysqli_query($koneksi, "DELETE FROM tbl_dataset");
            if (!$delete_result) {
                fclose($handle);
                throw new Exception("Gagal menghapus data lama: " . mysqli_error($koneksi));
            }
        }

        $success_count = 0;
        $error_count = 0;
        $duplicate_count = 0;
        $errors = [];
        $row_number = 1; // Mulai dari 1 karena header sudah dibaca

        // Baca data baris per baris
        while (($row = fgetcsv($handle)) !== FALSE) {
            $row_number++;
            
            try {
                // Skip baris kosong
                if (empty(array_filter($row))) {
                    continue;
                }

                // Validasi jumlah kolom
                if (count($row) < 6) {
                    $error_count++;
                    $errors[] = "Baris $row_number: Kolom tidak lengkap (hanya " . count($row) . " kolom)";
                    continue;
                }

                // Bersihkan dan validasi data
                $tanggal_lengkap = trim($row[0]);
                $tanggal = (int)trim($row[1]);
                $bulan = trim($row[2]);
                $tahun = (int)trim($row[3]);
                $jumlah_pasien = (int)trim($row[4]);
                $periode = trim($row[5]);

                // Normalize bulan ke format yang benar (capitalize first letter)
                $bulan = ucfirst(strtolower($bulan));

                // Validasi tanggal lengkap (lebih fleksibel untuk format string)
                if (empty($tanggal_lengkap)) {
                    $error_count++;
                    $errors[] = "Baris $row_number: Tanggal lengkap tidak boleh kosong";
                    continue;
                }

                // Validasi tanggal
                if ($tanggal < 1 || $tanggal > 31) {
                    $error_count++;
                    $errors[] = "Baris $row_number: Tanggal tidak valid ($tanggal)";
                    continue;
                }

                // Validasi tahun (range yang lebih luas)
                if ($tahun < 2000 || $tahun > 2050) {
                    $error_count++;
                    $errors[] = "Baris $row_number: Tahun tidak valid ($tahun)";
                    continue;
                }

                // Validasi bulan
                $valid_months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                if (!in_array($bulan, $valid_months)) {
                    $error_count++;
                    $errors[] = "Baris $row_number: Bulan tidak valid ($bulan)";
                    continue;
                }

                // Validasi jumlah pasien (harus >= 0)
                if ($jumlah_pasien < 0) {
                    $error_count++;
                    $errors[] = "Baris $row_number: Jumlah pasien tidak boleh negatif ($jumlah_pasien)";
                    continue;
                }

                // Validasi periode tidak kosong
                if (empty($periode)) {
                    $error_count++;
                    $errors[] = "Baris $row_number: Periode tidak boleh kosong";
                    continue;
                }

                // Escape data untuk query
                $tanggal_lengkap_escaped = mysqli_real_escape_string($koneksi, $tanggal_lengkap);
                $bulan_escaped = mysqli_real_escape_string($koneksi, $bulan);
                $periode_escaped = mysqli_real_escape_string($koneksi, $periode);

                // Cek duplikasi jika tidak replace
                if (!$replace_data) {
                    $check_duplicate = mysqli_query($koneksi, 
                        "SELECT id FROM tbl_dataset WHERE tanggal_lengkap = '$tanggal_lengkap_escaped'");
                    
                    if (mysqli_num_rows($check_duplicate) > 0) {
                        // Jika duplikasi, update data yang sudah ada
                        $update_query = "UPDATE tbl_dataset SET 
                                        tanggal = $tanggal,
                                        bulan = '$bulan_escaped',
                                        tahun = $tahun,
                                        jumlah_pasien = $jumlah_pasien,
                                        periode = '$periode_escaped',
                                        updated_at = CURRENT_TIMESTAMP
                                        WHERE tanggal_lengkap = '$tanggal_lengkap_escaped'";
                        
                        $result = mysqli_query($koneksi, $update_query);
                        
                        if ($result) {
                            $duplicate_count++;
                        } else {
                            $error_count++;
                            $errors[] = "Baris $row_number: Gagal update data - " . mysqli_error($koneksi);
                        }
                        continue;
                    }
                }

                // Insert data baru
                $insert_query = "INSERT INTO tbl_dataset (tanggal_lengkap, tanggal, bulan, tahun, jumlah_pasien, periode) 
                                VALUES ('$tanggal_lengkap_escaped', $tanggal, '$bulan_escaped', $tahun, $jumlah_pasien, '$periode_escaped')";
                
                $result = mysqli_query($koneksi, $insert_query);
                
                if ($result) {
                    $success_count++;
                } else {
                    $error_count++;
                    $errors[] = "Baris $row_number: " . mysqli_error($koneksi);
                }

            } catch (Exception $e) {
                $error_count++;
                $errors[] = "Baris $row_number: " . $e->getMessage();
            }
        }

        // Tutup file handle
        fclose($handle);

        // Commit transaksi jika ada data yang berhasil atau diupdate
        if ($success_count > 0 || $duplicate_count > 0) {
            mysqli_commit($koneksi);
            
            // Buat pesan sukses
            $success_message = "Import berhasil! ";
            
            if ($success_count > 0) {
                $success_message .= "$success_count data baru berhasil diimport. ";
            }
            
            if ($duplicate_count > 0) {
                $success_message .= "$duplicate_count data existing berhasil diupdate. ";
            }
            
            if ($error_count > 0) {
                $success_message .= "$error_count data gagal diproses.";
            }

            // Log untuk audit
            error_log("Patient Visit Prediction System - CSV Import: $success_count berhasil, $duplicate_count update, $error_count gagal pada " . date('Y-m-d H:i:s'));

            header("Location: index.php?alert=import&success=" . urlencode($success_message));
            
        } else {
            // Rollback jika tidak ada data yang berhasil
            mysqli_rollback($koneksi);
            $error_details = !empty($errors) ? ' Errors: ' . implode('; ', array_slice($errors, 0, 3)) : '';
            throw new Exception("Tidak ada data yang berhasil diimport!" . $error_details);
        }

    } catch (Exception $e) {
        // Rollback pada error
        if (isset($handle) && is_resource($handle)) {
            fclose($handle);
        }
        mysqli_rollback($koneksi);
        
        error_log("Patient Visit Prediction System - CSV Import Error: " . $e->getMessage());
        
        $error_message = $e->getMessage();
        header("Location: import.php?error=" . urlencode($error_message));
    } finally {
        // Restore autocommit
        mysqli_autocommit($koneksi, true);
    }

} else {
    // Redirect jika bukan POST
    header("Location: import.php?error=" . urlencode("Akses tidak valid!"));
}

exit();
?>