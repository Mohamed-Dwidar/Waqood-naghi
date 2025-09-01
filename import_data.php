<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);
$err = '';

/*require_once 'DAL/DBConnection.php';
$dbCon = new DBconnection();  //open connection
exit;*/

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_FILES["sheet"]["name"])) {
        $err = "Please choose the file";
    } else {
        $arr_file = explode('.', $_FILES['sheet']['name']);
        $extension = strtolower(end($arr_file));       //get the file extension
        if ($extension == 'csv' || $extension == 'xls' || $extension == 'xlsx') {
            require_once 'upload_save_data.php';
            $uploadData = new UploadSaveData();
            if ($sheets_arr = $uploadData->uploadSheet($_FILES['sheet'])) {
                $success = "File have been uploaded successfully";
            } else {
                $err = 'Ooops! Could not upload the file';
            }
        } else {
            $err = "File not execl sheet";
        }
    }
}
?>

<html>
    <head>
        <title>Naghi | Import Data</title>
        <style type="text/css">
            .swagger-ui-wrap {max-width: 960px;margin-left: auto;margin-right: auto;text-align: center;}
            .icon-btn {cursor: pointer;}
            #message-bar {min-height: 30px;text-align: center;padding-top: 10px;}
            .message-success {color: #89BF04;}
            .message-fail {color: #cc0000;}
        </style>


        <script src="http://code.jquery.com/jquery-latest.min.js" type="text/javascript"></script>
        <script type="text/Javascript">
            $(document).ready(function() {
            $('.loading').hide();

            $('#uploadForm').submit(function(){
            $('.frmDiv').hide();
            $('.loading').show();

            });
            });
        </script>
    </head>

    <body>
        <div class="frmDiv">
            <?php
            if (!empty($err)) {
                ?>
                <div class="swagger-ui-wrap message-fail error"><?php echo $err; ?></div>
                <?php
            } elseif (!empty($success)) {
                ?>
                <div class="swagger-ui-wrap message-success success"><?php echo $success; ?></div>
                <?php
            }
            ?>
            <div class="swagger-ui-wrap">
                <form action="import_data.php" method="post" enctype="multipart/form-data" id="uploadForm">
                    <br />
                    Choose the data file: <input type="file" name="sheet"  />
                    <input type="submit" name="submit" value="Submit" />
                </form>
            </div>
        </div>
        <div class="swagger-ui-wrap loading">
            <img src="loading.gif" />
            <br />
            Uploading...
        </div>
    </body>
</html>
