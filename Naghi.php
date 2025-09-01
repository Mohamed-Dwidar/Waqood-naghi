    <?php

require_once 'DAL/APIdb.php';
class Naghi {

	
    
    function makersList() {
        $dbCon = new APIdb(); //open connection
        $makers = $dbCon->getMakers();
        $dbCon = null;      //destruct object ((close connection))

        return $makers;
    }

    function seriesList($makerID) {
        $dbCon = new APIdb(); //open connection
        $series = $dbCon->getSeriesToMaker($makerID);
        $dbCon = null;     //destruct object ((close connection))
        return $series;
    }

    function modelsList($seriesID) {

        $dbCon = new APIdb(); //open connection
        $models = $dbCon->getModelsList($seriesID);
        $dbCon = null;     //destruct object ((close connection))
        return $models;
    }

    function modelYears($seriesID,$modelNumber) {
        $dbCon = new APIdb();
        $years = $dbCon->getYears($seriesID,$modelNumber);
        $dbCon = null;
		return $years;
    }

    function cylinders($seriesID, $modelNumber, $year)
    {
	    $dbCon = new APIdb();
        $cylinders = $dbCon->getCylinders($seriesID,$modelNumber, $year);
        $dbCon = null;
		return $cylinders;
    }


    function mileageList() {
        $dbCon = new APIdb();
        $mileageList = $dbCon->getMileageList();
        $dbCon = null;

        return $mileageList;
    }

    function services($mileage) {
        $dbCon = new APIdb();
        $services = $dbCon->getServicesList($mileage);
        $dbCon = null;

        return $services;
    }
    function servicesV2($mileage, $seriesID, $modelNumber, $modelYear, $cylinder)
    {
	    $dbCon = new APIdb();
        $services = $dbCon->getServiceListV2($mileage, $seriesID, $modelNumber, $modelYear, $cylinder);
        $dbCon = null;

        return $services;
    }

    function summary($seriesID, $modelNumber, $modelYear,$cylinder, $scheduledMaintenanceID = null, $services_ids = null) {
        if (is_null($scheduledMaintenanceID) && is_null($services_ids))
            throw new RestException(400, 'scheduledMaintenanceID and services_ids cant be empty at the same time');
        $dbCon = new APIdb();
        $summary = $dbCon->getSummary($seriesID, $modelNumber, $modelYear,$cylinder, $scheduledMaintenanceID, $services_ids);
        $dbCon = null;
        return $summary;
    }

    function part($partNumber) {
        $dbCon = new APIdb();
        $part = $dbCon->getPart($partNumber);
        $dbCon = null;
        return $part;
    }
    
    function postcustomer_info($f_name, $l_name, $city, $email, $phone, $series, $model, $year, $plate, $vin)
    {
	    $dbCon = new APIdb();
	    $response = $dbCon->addCustomer($f_name, $l_name, $city, $email, $phone, $series, $model, $year, $plate, $vin);
	    $dbCon = null;
	    
	    return $response;
    }
    function email_summary($seriesID, $modelNumber, $modelYear,$cylinder, $email, $scheduledMaintenanceID = null, $services_ids = null)
    {
	    $summary_arr = $this->summary($seriesID,$modelNumber, $modelYear,$cylinder, $scheduledMaintenanceID,$services_ids);
	     
	    $to = $email;
	    $email_html_content = '<div class="col-md-8 mailed-content"><h3>'.$modelYear.' ' .$modelNumber.'</h3><div class="row"><div class="form-group col-md-6 border_summary"><p class="subtitle">Parts<span style="float: right;padding-right: 27px;">Price</span></p>';
		if(isset($summary_arr->scheduledMaintenance)&&count($summary_arr->scheduledMaintenance) && $summary_arr->scheduledMaintenance!="0"){
			$email_html_content .= '<p style="background: #eee;padding: 5px;"><strong>Scheduled Maintenance</strong></p>';
			foreach($summary_arr->scheduledMaintenance as $return){
				$email_html_content .= '<p class="ser_option">&nbsp;&nbsp;&nbsp;'.$return->nameEnglish.'<span style="float: right;padding-right: 27px;">'.$return->cost.' SR</span></p>';
			}}
			if(isset($summary_arr->services)&&count($summary_arr->services)){
				$email_html_content .= '<p style="background: #eee;padding: 5px;"><strong>Services</strong></p>';
				foreach($summary_arr->services as $return){
					$email_html_content .= '<p class="ser_option">&nbsp;&nbsp;&nbsp;'.$return->service_option.'<span style="float: right;padding-right: 27px;">'.$return->cost.' SR</span></p>';
				}}
				$email_html_content .= '</div><div class=" col-md-6"><p><strong>Sub-Total</strong><span style="float: right;padding-right: 27px;">'.$summary_arr->subtotal.' SR</span></p><p><strong>Labor Handling</strong><span style="float: right;padding-right: 27px;">'.$summary_arr->labourTotal.' SR</span></p>	<div style="font-size: 25px;color:#0990ca"><strong>Grand Total:</strong><spanstyle="float: right;padding-right: 27px;"><strong>'.$summary_arr->grandTotal.' SR</strong></span></div></div></div></div>';
	   
	    
	    $subject = "Service Summary";
		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
		
		// More headers
		$headers .= 'From: <noreply@naghi.com>' . "\r\n";
		
		mail($to,$subject,$email_html_content,$headers);
    }
    function email_parts($partNumbers, $email)
    {
	    $partNumbers_arr = explode(',', $partNumbers);
	    $total_price = 0;
	    
	    $email_html_content = '<table style="width: 100%" class="parts_table" border="1" ><tr><th class="bold">#</th><th class="bold">Description</th><th class="bold">Number</th><th class="bold">Price</th></tr>';
	    
	    foreach($partNumbers_arr as $part_number_val){
		    $part = array();
		    $part = $this->part($part_number_val);
		    $total_price += $part->price;
		    $email_html_content .= '<tr><td>'.$part->id.'</td><td>'.$part->description_en.'</td><td>'.$part->part_number.'</td><td>'.$part->price.'</td></tr>';
	    }
	    
	    $email_html_content .= '</table><div class="total_price">Grand Total<spanstyle="float: right;padding-right: 27px;"><strong>'.$total_price.' SR</strong></span></div>';
	    
	    $to = $email;
	   
				
		$subject = "Details for Auto Parts";
		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
		
		// More headers
		$headers .= 'From: <noreply@naghi.com>' . "\r\n";
		
		mail($to,$subject,$email_html_content,$headers);
    }





//********************************************************************************************
//********************************************************************************************
//    function postImportData($request_data = NULL) {
//        include_once 'upload_data.php';
//        $uploadData = new UploadData();
//        
//        $return = 5555;
//        if ($new_file_name = $uploadData->uploadSheet($request_data['sheet'])) {
//            return $new_file_name;
////            return $uploadData->readFile($new_file_name);
//        } else {
//            return 'Ooops! Could not upload the file';
//        }
//    }
//
//    private function uploadSheet($sheetArr) {
//        if ($sheetArr['name']) {
//            if (!$sheetArr['error']) {
//                //now is the time to modify the future file name and validate the file
//                $new_file_name = strtolower($sheetArr['name']); //rename file
//                if ($sheetArr['size'] < (1024000 * 50)) { //can't be larger than 50 MB
//                    if (move_uploaded_file($sheetArr['tmp_name'], 'uploads/' . $new_file_name)) {
//                        return $new_file_name;
//                    }
//                }
//            }
//        }
//        return false;
//    }
//
//    private function readFile($file_name) {
////        return $file_name ;
//        $inputFileName = 'uploads/01simple.xlsx';
//    
////        include_once 'php_excel/PHPExcel/IOFactory.php';
////
//////  Read your Excel workbook
////        try {
////            $inputFileType = PHPExcel_IOFactory::identify($inputFileName);
////            $objReader = PHPExcel_IOFactory::createReader($inputFileType);
////            $objPHPExcel = $objReader->load($inputFileName);
////        } catch (Exception $e) {
////            die('Error loading file "' . pathinfo($inputFileName, PATHINFO_BASENAME) . '": ' . $e->getMessage());
////        }
////
//////  Get worksheet dimensions
////        $sheet = $objPHPExcel->getSheet(0);
////        $highestRow = $sheet->getHighestRow();
////        $highestColumn = $sheet->getHighestColumn();
////
//////  Loop through each row of the worksheet in turn
////        for ($row = 1; $row <= $highestRow; $row++) {
////            //  Read a row of data into an array
////            $rowData = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $row, NULL, TRUE, FALSE);
////            //  Insert row data array into your database of choice here
////        }
//
//
//
//
////        require_once 'php_excel/PHPExcel/IOFactory.php';
////        $fileName = 'uploads/01simple.xlsx';
////        $excelReader = PHPExcel_IOFactory::createReaderForFile($fileName);
////        print_r($excelReader);
////        exit;
////        $excelReader->setReadDataOnly();
////        $excelReader->setLoadAllSheets();
////        $excelObj = $excelReader->load($fileName);
////        $worksheetNames = $excelObj->getSheetNames($fileName);
////
////        $return = array();
////        foreach ($worksheetNames as $key => $sheetName) {
////            $excelObj->setActiveSheetIndexByName($sheetName);   //set the current active worksheet by name
////            $return[$sheetName] = $excelObj->getActiveSheet()->toArray(null, true, true, true);     //create an assoc array with the sheet name as key and the sheet contents array as value
////        }
////        print_r($return);
//
//        $return = 3333;
//
////        $return = 2222;
//        return $return;
//        if (file_exists($file_name)) {
//            return 3333;
//        } else {
//            return 4444;
//        }
//    }

}

?>