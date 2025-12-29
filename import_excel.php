<?php
session_start();
include("connection.php");
// mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

require 'php-spreadsheet/vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

if (isset($_POST["import"])) {
    $file_name = $_FILES["import_file"]["name"];
    $file_tmp = $_FILES["import_file"]["tmp_name"];

    if (!empty($file_name)) {
        $file_divided = explode(".", $file_name);
        $file_ext = strtolower(end($file_divided));
        $allowed = array("xls", "csv", "xlsx");

        if (in_array($file_ext, $allowed)) {
            $inputFileName = $file_tmp;

            try {
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($inputFileName);
                $data = $spreadsheet->getActiveSheet()->toArray();
                $count = 0;

                foreach ($data as $row) {
                    if ($count > 0) {
                        $A_NAME = $row[0];
                        $CATEGORY = $row[1];
                        $LOCATION = $row[2];
                        $STATUS = $row[3];
                        $PURCHASED_DATE = $row[4];
                        $USER_REGISTER = $row[5];
                        // $PHOTO = $row[6]; // PHOTO column waa optional, haddii la rabo waa lagu dari karaa

                        $insert = "INSERT INTO asset (A_NAME, CATEGORY, LOCATION, STATUS, PURCHASED_DATE, USER_REGISTER)
                                   VALUES (?, ?, ?, ?, ?, ?)";
                        $stmt = mysqli_stmt_init($conn);

                        if (mysqli_stmt_prepare($stmt, $insert)) {
                            mysqli_stmt_bind_param($stmt, "ssssss", $A_NAME, $CATEGORY, $LOCATION, $STATUS, $PURCHASED_DATE, $USER_REGISTER);
                            mysqli_stmt_execute($stmt);
                            $success = true;
                        }
                    } else {
                        $count = "1"; 
                    }
                }

                if (!empty($success)) {
                    $_SESSION["SUCCESS"] = true;
                    header("location:asset.php");
                    exit();
                }

            } catch (Exception $e) {
                $_SESSION["SQL_ERROR"] = "Fadlan hubi faylka: Waxaa jira khalad xogta la gelinayo";
                header("location:asset.php");
                exit();
            }

        } else {
            $_SESSION["ERROR"] = "Invalid file type";
            header("location:asset.php");
            exit();
        }
    } else {
        $_SESSION["ERROR"] = "Please upload an Excel file";
        header("location:asset.php");
        exit();
    }
}
?>
