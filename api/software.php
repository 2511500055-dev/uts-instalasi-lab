<?php

require_once "../config.php";
require_once "../helpers/response.php";

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {

    case 'GET':

        // GET by ID
        if (isset($_GET['id'])) {

            $id = (int) $_GET['id'];

            $stmt = mysqli_prepare(
                $koneksi,
                "SELECT * FROM software WHERE id_software = ?"
            );

            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $r = mysqli_stmt_get_result($stmt);

            if (!$r) {
                sendResponse(false, "Gagal mengambil data software", null, 500);
            }

            $data = mysqli_fetch_assoc($r);

            if (!$data) {
                sendResponse(false, "Software tidak ditemukan", null, 404);
            }

            sendResponse(true, "Berhasil", $data, 200);
        }

        // GET search
        if (isset($_GET['search'])) {

            $search = $_GET['search'] ?? "";
            $term = "%$search%";

            $stmt = mysqli_prepare(
                $koneksi,
                "SELECT * FROM software
                WHERE nama_software LIKE ?
                OR kd_software LIKE ?
                ORDER BY id_software DESC"
            );

            mysqli_stmt_bind_param($stmt, "ss", $term, $term);
            mysqli_stmt_execute($stmt);
            $r = mysqli_stmt_get_result($stmt);

            if (!$r) {
                sendResponse(false, "Gagal mencari data software", null, 500);
            }

            $data = [];

            while ($row = mysqli_fetch_assoc($r)) {
                $data[] = $row;
            }

            sendResponse(true, "Berhasil", $data, 200);
        }

        // GET pagination
        if (isset($_GET['page']) || isset($_GET['limit'])) {

            $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
            $limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 10;

            if ($page < 1) {
                $page = 1;
            }

            if ($limit < 1) {
                $limit = 10;
            }

            $offset = ($page - 1) * $limit;

            $stmt = mysqli_prepare(
                $koneksi,
                "SELECT * FROM software
                ORDER BY id_software DESC
                LIMIT ? OFFSET ?"
            );

            mysqli_stmt_bind_param($stmt, "ii", $limit, $offset);
            mysqli_stmt_execute($stmt);
            $r = mysqli_stmt_get_result($stmt);

            if (!$r) {
                sendResponse(false, "Gagal mengambil data software", null, 500);
            }

            $data = [];

            while ($row = mysqli_fetch_assoc($r)) {
                $data[] = $row;
            }

            sendResponse(true, "Berhasil", $data, 200);
        }

        // GET all
        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT * FROM software ORDER BY id_software DESC"
        );

        mysqli_stmt_execute($stmt);
        $r = mysqli_stmt_get_result($stmt);

        if (!$r) {
            sendResponse(false, "Gagal mengambil data software", null, 500);
        }

        $data = [];

        while ($row = mysqli_fetch_assoc($r)) {
            $data[] = $row;
        }

        sendResponse(true, "Berhasil", $data, 200);

        break;


    case 'POST':

        // POST
        $input = json_decode(file_get_contents("php://input"), true);

        if (
            !$input ||
            !isset($input['kd_software']) ||
            !isset($input['nama_software'])
        ) {
            sendResponse(false, "field kd_software dan nama_software wajib", null, 400);
        }

        $kd_software = $input['kd_software'];
        $nama_software = $input['nama_software'];

        // Cek kode software
        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT id_software FROM software WHERE kd_software = ?"
        );

        mysqli_stmt_bind_param($stmt, "s", $kd_software);
        mysqli_stmt_execute($stmt);
        $cekKode = mysqli_stmt_get_result($stmt);

        if (!$cekKode) {
            sendResponse(false, "Gagal memeriksa kode software", null, 500);
        }

        if (mysqli_num_rows($cekKode) > 0) {
            sendResponse(false, "Kode software sudah terdaftar", null, 409);
        }

        // Insert software
        $stmt = mysqli_prepare(
            $koneksi,
            "INSERT INTO software (kd_software, nama_software)
            VALUES (?, ?)"
        );

        mysqli_stmt_bind_param($stmt, "ss", $kd_software, $nama_software);

        if (mysqli_stmt_execute($stmt)) {
            sendResponse(
                true,
                "data tersimpan",
                ["id_software" => mysqli_insert_id($koneksi)],
                201
            );
        } else {
            sendResponse(false, "Gagal menambahkan data software", null, 500);
        }

        break;


    case 'PUT':

        // PUT
        $input = json_decode(file_get_contents("php://input"), true);

        if (
            !$input ||
            !isset($input['kd_software']) ||
            !isset($input['nama_software'])
        ) {
            sendResponse(false, "field kd_software dan nama_software wajib", null, 400);
        }

        if (!isset($_GET['id'])) {
            sendResponse(false, "ID software wajib diisi", null, 400);
        }

        $id = (int) $_GET['id'];
        $kd_software = $input['kd_software'];
        $nama_software = $input['nama_software'];

        // Cek ID software
        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT id_software FROM software WHERE id_software = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $cekSoftware = mysqli_stmt_get_result($stmt);

        if (!$cekSoftware) {
            sendResponse(false, "Gagal memeriksa data software", null, 500);
        }

        if (mysqli_num_rows($cekSoftware) == 0) {
            sendResponse(false, "Software tidak ditemukan", null, 404);
        }

        // Cek kode software
        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT id_software FROM software
            WHERE kd_software = ? AND id_software != ?"
        );

        mysqli_stmt_bind_param($stmt, "si", $kd_software, $id);
        mysqli_stmt_execute($stmt);
        $cekKode = mysqli_stmt_get_result($stmt);

        if (!$cekKode) {
            sendResponse(false, "Gagal memeriksa kode software", null, 500);
        }

        if (mysqli_num_rows($cekKode) > 0) {
            sendResponse(false, "Kode software sudah terdaftar", null, 409);
        }

        // Update software
        $stmt = mysqli_prepare(
            $koneksi,
            "UPDATE software
            SET kd_software = ?, nama_software = ?
            WHERE id_software = ?"
        );

        mysqli_stmt_bind_param($stmt, "ssi", $kd_software, $nama_software, $id);

        if (mysqli_stmt_execute($stmt)) {
            sendResponse(
                true,
                "data berhasil diperbarui",
                ["id_software" => $id],
                200
            );
        } else {
            sendResponse(false, "Gagal memperbarui data software", null, 500);
        }

        break;


    case 'DELETE':

        // DELETE
        if (!isset($_GET['id'])) {
            sendResponse(false, "ID software wajib diisi", null, 400);
        }

        $id = (int) $_GET['id'];

        // Cek ID software
        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT id_software FROM software WHERE id_software = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $cekSoftware = mysqli_stmt_get_result($stmt);

        if (!$cekSoftware) {
            sendResponse(false, "Gagal memeriksa data software", null, 500);
        }

        if (mysqli_num_rows($cekSoftware) == 0) {
            sendResponse(false, "Software tidak ditemukan", null, 404);
        }

        // Delete software
        $stmt = mysqli_prepare(
            $koneksi,
            "DELETE FROM software WHERE id_software = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            sendResponse(
                true,
                "data berhasil dihapus",
                ["id_software" => $id],
                200
            );
        } else {
            sendResponse(false, "Gagal menghapus data software", null, 500);
        }

        break;


    default:

        sendResponse(false, "method tidak diizinkan", null, 405);
        break;
}

?>
