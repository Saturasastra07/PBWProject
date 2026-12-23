<?php
session_start();

if (!isset($_SESSION["username"])) {
    http_response_code(403);
    exit;
}

include "koneksi.php";

function sorot($teks, $keyword)
{
    if ($keyword == "") {
        return htmlspecialchars($teks);
    }

    $bagian = preg_split("/(" . preg_quote($keyword, "/") . ")/iu", $teks, -1, PREG_SPLIT_DELIM_CAPTURE);

    if ($bagian === false) {
        return htmlspecialchars($teks);
    }

    $hasil = "";
    foreach ($bagian as $i => $b) {
        if ($i % 2 == 1) {
            $hasil .= '<span class="bg-danger-subtle">' . htmlspecialchars($b) . '</span>';
        } else {
            $hasil .= htmlspecialchars($b);
        }
    }

    return $hasil;
}

$keyword = trim($_POST["keyword"] ?? "");

$sql = "SELECT * FROM article
        WHERE judul LIKE ? OR isi LIKE ? OR tanggal LIKE ? OR username LIKE ?
        ORDER BY tanggal DESC, id DESC";

$stmt = $conn->prepare($sql);
$search = "%" . addcslashes($keyword, "%_\\") . "%";
$stmt->bind_param("ssss", $search, $search, $search, $search);
$stmt->execute();

$hasil = $stmt->get_result();

if ($hasil->num_rows == 0) {
?>
<tr>
  <td colspan="5" class="text-center text-body-secondary">
    <?= $keyword == "" ? "Belum ada article" : "Article tidak ditemukan" ?>
  </td>
</tr>
<?php
}

$no = 1;
while ($row = $hasil->fetch_assoc()) {
?>
<tr>
  <td><?= $no++ ?></td>
  <td>
    <strong><?= sorot($row["judul"], $keyword) ?></strong>
    <br />pada : <?= sorot($row["tanggal"], $keyword) ?>
    <br />oleh : <?= sorot($row["username"], $keyword) ?>
  </td>
  <td><?= nl2br(sorot($row["isi"], $keyword)) ?></td>
  <td>
    <?php if (!empty($row["gambar"]) && is_file("img/" . basename($row["gambar"]))) { ?>
      <img src="img/<?= htmlspecialchars(basename($row["gambar"])) ?>" class="img-fluid rounded" style="max-width: 120px" alt="Gambar article" />
    <?php } ?>
  </td>
  <td class="text-nowrap">
    <a
      href="#"
      title="edit"
      class="btn btn-success btn-sm"
      data-bs-toggle="modal"
      data-bs-target="#modalEdit<?= $row["id"] ?>"
    ><i class="bi bi-pencil"></i></a>
    <a
      href="#"
      title="delete"
      class="btn btn-danger btn-sm"
      data-bs-toggle="modal"
      data-bs-target="#modalHapus<?= $row["id"] ?>"
    ><i class="bi bi-trash"></i></a>

    <div
      class="modal fade text-start"
      id="modalEdit<?= $row["id"] ?>"
      tabindex="-1"
      aria-labelledby="modalEditLabel<?= $row["id"] ?>"
      aria-hidden="true"
      data-bs-backdrop="static"
      data-bs-keyboard="false"
    >
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-5" id="modalEditLabel<?= $row["id"] ?>">Edit Article</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form method="post" action="admin.php?page=article" enctype="multipart/form-data">
            <div class="modal-body">
              <div class="mb-3">
                <label for="judul<?= $row["id"] ?>" class="form-label">Judul</label>
                <input type="hidden" name="id" value="<?= $row["id"] ?>" />
                <input
                  type="text"
                  class="form-control"
                  id="judul<?= $row["id"] ?>"
                  name="judul"
                  placeholder="Tuliskan Judul Artikel"
                  value="<?= htmlspecialchars($row["judul"]) ?>"
                  required
                />
              </div>
              <div class="mb-3">
                <label for="isi<?= $row["id"] ?>" class="form-label">Isi</label>
                <textarea
                  class="form-control"
                  id="isi<?= $row["id"] ?>"
                  name="isi"
                  rows="4"
                  placeholder="Tuliskan Isi Artikel"
                  required
                ><?= htmlspecialchars($row["isi"]) ?></textarea>
              </div>
              <div class="mb-3">
                <label for="gambar<?= $row["id"] ?>" class="form-label">Ganti Gambar</label>
                <input type="file" class="form-control" id="gambar<?= $row["id"] ?>" name="gambar" accept="image/*" />
              </div>
              <div class="mb-3">
                <label class="form-label d-block">Gambar Lama</label>
                <?php if (!empty($row["gambar"]) && is_file("img/" . basename($row["gambar"]))) { ?>
                  <img src="img/<?= htmlspecialchars(basename($row["gambar"])) ?>" class="img-fluid rounded" style="max-width: 160px" alt="Gambar lama" />
                <?php } else { ?>
                  <span class="text-body-secondary">Belum ada gambar</span>
                <?php } ?>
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

    <div
      class="modal fade text-start"
      id="modalHapus<?= $row["id"] ?>"
      tabindex="-1"
      aria-labelledby="modalHapusLabel<?= $row["id"] ?>"
      aria-hidden="true"
    >
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-5" id="modalHapusLabel<?= $row["id"] ?>">Konfirmasi Hapus Article</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form method="post" action="admin.php?page=article">
            <div class="modal-body">
              Anda yakin ingin menghapus article "<strong><?= htmlspecialchars($row["judul"]) ?></strong>"?
              <input type="hidden" name="id" value="<?= $row["id"] ?>" />
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
              <input type="submit" value="hapus" name="hapus" class="btn btn-danger" />
            </div>
          </form>
        </div>
      </div>
    </div>
  </td>
</tr>
<?php
}

$stmt->close();
?>