<?php
if (!isset($conn)) {
    header("location:admin.php?page=article");
    exit;
}

include "upload_foto.php";

function kembali($pesan)
{
    echo "<script>alert(" . json_encode($pesan) . "); document.location='admin.php?page=article';</script>";
    exit;
}

function ambil_gambar($conn, $id)
{
    $stmt = $conn->prepare("SELECT gambar FROM article WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row["gambar"] ?? "";
}

function hapus_gambar($nama)
{
    $nama = basename((string) $nama);
    if (preg_match('/^\d{14}_\d{3}\.(jpg|jpeg|png|gif)$/', $nama) && is_file("img/" . $nama)) {
        unlink("img/" . $nama);
    }
}

if (isset($_POST["simpan"])) {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");
    $tanggal = date("Y-m-d H:i:s");
    $username = $_SESSION["username"];

    if ($judul == "" || $isi == "") {
        kembali("Judul dan isi wajib diisi");
    }

    $gambar_baru = "";
    if (($_FILES["gambar"]["name"] ?? "") != "") {
        $cek_upload = upload_foto($_FILES["gambar"]);
        if (!$cek_upload["status"]) {
            kembali($cek_upload["message"]);
        }
        $gambar_baru = $cek_upload["message"];
    }

    if (isset($_POST["id"])) {
        $id = (int) $_POST["id"];
        $gambar_lama = ambil_gambar($conn, $id);
        $gambar = $gambar_baru != "" ? $gambar_baru : $gambar_lama;

        $stmt = $conn->prepare("UPDATE article SET judul=?, isi=?, gambar=?, tanggal=?, username=? WHERE id=?");
        $stmt->bind_param("sssssi", $judul, $isi, $gambar, $tanggal, $username, $id);
        $simpan = $stmt->execute();

        if ($simpan && $gambar_baru != "") {
            hapus_gambar($gambar_lama);
        }
    } else {
        $stmt = $conn->prepare("INSERT INTO article (judul, isi, gambar, tanggal, username) VALUES (?,?,?,?,?)");
        $stmt->bind_param("sssss", $judul, $isi, $gambar_baru, $tanggal, $username);
        $simpan = $stmt->execute();
    }

    $stmt->close();

    if (!$simpan && $gambar_baru != "") {
        hapus_gambar($gambar_baru);
    }

    if ($simpan) {
        kembali("Simpan data sukses");
    } else {
        kembali("Simpan data gagal");
    }
}

if (isset($_POST["hapus"])) {
    $id = (int) ($_POST["id"] ?? 0);
    $gambar = ambil_gambar($conn, $id);

    $stmt = $conn->prepare("DELETE FROM article WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $hapus = $stmt->affected_rows > 0;
    $stmt->close();

    if ($hapus) {
        hapus_gambar($gambar);
        kembali("Hapus data sukses");
    } else {
        kembali("Hapus data gagal");
    }
}

?>
<h4 class="mb-3">Article Page</h4>

<div class="row mb-2">
  <div class="col-md-6">
    <button
      type="button"
      class="btn btn-secondary btn-sm mb-2"
      data-bs-toggle="modal"
      data-bs-target="#modalTambah"
    >
      <i class="bi bi-plus-lg"></i> Add Article
    </button>
  </div>
  <div class="col-md-6">
    <div class="input-group">
      <input
        type="text"
        id="search"
        class="form-control"
        placeholder="Ketikkan minimal 3 karakter untuk pencarian..."
        autocomplete="off"
      />
      <span class="input-group-text"><i class="bi bi-search"></i></span>
    </div>
  </div>
</div>

<div class="table-responsive">
  <table class="table table-hover align-middle">
    <thead class="table-primary">
      <tr>
        <th class="text-nowrap">No</th>
        <th class="text-nowrap">Judul</th>
        <th class="text-nowrap">Isi</th>
        <th class="text-nowrap">Gambar</th>
        <th class="text-nowrap">Aksi</th>
      </tr>
    </thead>
    <tbody id="result">
    </tbody>
  </table>
</div>

<div
  class="modal fade"
  id="modalTambah"
  tabindex="-1"
  aria-labelledby="modalTambahLabel"
  aria-hidden="true"
  data-bs-backdrop="static"
  data-bs-keyboard="false"
>
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="modalTambahLabel">Tambah Article</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="post" action="" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="mb-3">
            <label for="judul" class="form-label">Judul</label>
            <input
              type="text"
              class="form-control"
              id="judul"
              name="judul"
              placeholder="Tuliskan Judul Artikel"
              required
            />
          </div>
          <div class="mb-3">
            <label for="isi" class="form-label">Isi</label>
            <textarea
              class="form-control"
              id="isi"
              name="isi"
              rows="4"
              placeholder="Tuliskan Isi Artikel"
              required
            ></textarea>
          </div>
          <div class="mb-3">
            <label for="gambar" class="form-label">Gambar</label>
            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*" />
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <input type="submit" value="simpan" name="simpan" class="btn btn-primary" />
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  let permintaan = null;

  function loadData(keyword = "") {
    if (permintaan) {
      permintaan.abort();
    }

    permintaan = $.ajax({
      url: "article_search.php",
      type: "POST",
      data: {
        keyword: keyword,
      },
      success: function (data) {
        $("#result").html(data);
      },
    });
  }

  loadData();

  $("#search").on("keyup", function () {
    let keyword = $(this).val().trim();

    if (keyword.length >= 3 || keyword.length === 0) {
      loadData(keyword);
    }
  });
</script>