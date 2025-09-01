<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

require_once 'DAL/DBConnection.php';
include_once dirname(__FILE__) . '/php_excel/PHPExcel/IOFactory.php';
include_once dirname(__FILE__) . '/php_excel/PHPExcel.php';
include_once dirname(__FILE__) . '/php_excel/PHPExcel/Writer/Excel2007.php';

$SendClientsInfo = new SendClientsInfo();
if ($SendClientsInfo->saveExcelData()) {
    if ($SendClientsInfo->sendNotificationEmail()) {
        $SendClientsInfo->setAllSent();
        echo "Email have been sent succsefully";
    } else {
        echo "Email not send";
    }
} else {
    echo 'No new customers';
}

class SendClientsInfo {

    private $dbCon;        //data base connection

    public function __construct() {
        $this->dbCon = new DBconnection();  //open connection      
    }

    function saveExcelData() {
        $not_sent_customers = $this->dbCon->getNotSentCustomers();

        if (!empty($not_sent_customers)) {
            $objPHPExcel = new PHPExcel();  // Create new PHPExcel object

            $objPHPExcel->setActiveSheetIndex(0);
            $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'First Name');
            $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Last Name');
            $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'City');
            $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Email');
            $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Phone Number');
            $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Series');
            $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Model');
            $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Model Year');
            $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Plate Number');
            $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Vin Number');

            foreach ($not_sent_customers as $k => $customer_info) {
                $row_nu = $k + 2;
                $objPHPExcel->getActiveSheet()->SetCellValue('A' . $row_nu, $customer_info->f_name);
                $objPHPExcel->getActiveSheet()->SetCellValue('B' . $row_nu, $customer_info->l_name);
                $objPHPExcel->getActiveSheet()->SetCellValue('C' . $row_nu, $customer_info->city);
                $objPHPExcel->getActiveSheet()->SetCellValue('D' . $row_nu, $customer_info->email);
                $objPHPExcel->getActiveSheet()->SetCellValue('E' . $row_nu, $customer_info->phone_number);
                $objPHPExcel->getActiveSheet()->SetCellValue('F' . $row_nu, $customer_info->series);
                $objPHPExcel->getActiveSheet()->SetCellValue('G' . $row_nu, $customer_info->model);
                $objPHPExcel->getActiveSheet()->SetCellValue('H' . $row_nu, $customer_info->model_year);
                $objPHPExcel->getActiveSheet()->SetCellValue('I' . $row_nu, $customer_info->plate_number);
                $objPHPExcel->getActiveSheet()->SetCellValue('J' . $row_nu, $customer_info->vin_number);
            }
//            print_r(dirname(__FILE__));
//            exit;

            $objPHPExcel->getActiveSheet()->setTitle('Customers');     // Rename sheet
            // Save Excel file
            $file_name = 'ClientsInfo__' . date('d_m_Y__H_i') . '.xlsx';
            $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
            $objWriter->save(dirname(__FILE__) . '/uploads/clients/' . $file_name);
            return true;
        }else{
            return false;
        }
    }

    function sendNotificationEmail() {
        $to = 'mdwidar84@gmail.com';
        $subject = 'the subject';
        $message = 'hello';
        $headers = 'From: mdwidar@waqood.sa' . "\r\n" .
            "MIME-Version: 1.0" . "\r\n" .
            "Content-type: text/html; charset=UTF-8" . "\r\n";
        if (mail($to, $subject, $message, $headers)) {
            return true;
        } else {
            return false;
        }
    }

    function setAllSent() {
        $this->dbCon->setAllSent();
    }

}

?>