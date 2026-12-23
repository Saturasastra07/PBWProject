<?php
function upload_foto(array $File)
{
    $uploadOk = 1;
    $hasil = array();
    $message = "";

    $FileName = $File["name"];
    $TmpLocation = $File["tmp_name"];
    $FileSize = $File["size"];

    if ($File["error"] !== UPLOAD_ERR_OK) {
        $hasil["status"] = false;
        $hasil["message"] = "Sorry, your file was not uploaded.";
        return $hasil;
    }

    $FileExt = explode(".", $FileName);
    $FileExt = strtolower(end($FileExt));

    $Allowed = array("jpg", "png", "gif", "jpeg", "webp");

    if ($FileSize > 5000000) {
        $message .= "Sorry, your file is too large, max 500KB. ";
        $uploadOk = 0;
    }

    if (!in_array($FileExt, $Allowed)) {
        $message .= "Sorry, only JPG, JPEG, PNG & GIF files are allowed. ";
        $uploadOk = 0;
    } elseif (getimagesize($TmpLocation) === false) {
        $message .= "Sorry, the file is not a valid image. ";
        $uploadOk = 0;
    }

    if ($uploadOk == 0) {
        $message .= "Your file was not uploaded.";
        $hasil["status"] = false;
    } else {
        $NewName = date("YmdHis") . "_" . mt_rand(100, 999) . "." . $FileExt;
        $UploadDestination = "img/" . $NewName;

        if (move_uploaded_file($TmpLocation, $UploadDestination)) {
            $message = $NewName;
            $hasil["status"] = true;
        } else {
            $message .= "Sorry, there was an error uploading your file.";
            $hasil["status"] = false;
        }
    }

    $hasil["message"] = $message;
    return $hasil;
}
?>