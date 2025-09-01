<?php

error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);


require_once 'DAL/DBConnection.php';
include_once dirname(__FILE__) . '/php_excel/PHPExcel/IOFactory.php';
include_once dirname(__FILE__) . '/php_excel/PHPExcel.php';

class UploadSaveData {

    private $dbCon; //data base connection
    private $objPHPExcel;
    private $arrSiteSheet = array();     //array of 'Site' sheet
    private $arrInfoSheet = array();       //array of 'Info' sheet
    private $arrIntervalsSheet = array();       //array of 'Intervals' sheet

    public function __construct() {
        $this->dbCon = new DBconnection();  //open connection
//        $this->dbCon->importModelImages();
//        $this->dbCon->importSerieslImages();
//        $this->dbCon->getDrives();
//        exit;
    }

    function uploadSheet($sheetArr) {
        set_time_limit(0);
        if ($sheetArr['name']) {
            if (!$sheetArr['error']) {
                //now is the time to modify the future file name and validate the file
                $new_file_name = strtolower($sheetArr['name']); //rename file
                if ($sheetArr['size'] < (1024000 * 50)) { //can't be larger than 50 MB
                    if (move_uploaded_file($sheetArr['tmp_name'], 'uploads/' . $new_file_name)) {
                        return $this->readfile($new_file_name);
                    }
                }
            }
        }
        return false;
    }

    private function readFile($file_name) {
        $inputFileName = 'uploads/' . $file_name;
        try {
            $inputFileType = PHPExcel_IOFactory::identify($inputFileName);
            $objReader = PHPExcel_IOFactory::createReader($inputFileType);
            $objReader->getReadDataOnly(true);
            $objPHPExcel = $objReader->load($inputFileName);
        } catch (Exception $e) {
            die('Error loading file "' . pathinfo($inputFileName, PATHINFO_BASENAME) . '": ' . $e->getMessage());
        }
        //get array of sheets names
        $worksheetNames = $objPHPExcel->getSheetNames();
        $this->objPHPExcel = $objPHPExcel;
        $this->arrSiteSheet = $this->getArrOfSheet($objPHPExcel, 'SITE', 'A1');
        $this->arrInfoSheet = $this->getArrOfSheet($objPHPExcel, 'Info', 'A2');
        $this->arrIntervalsSheet = $this->getArrOfSheet($objPHPExcel, 'Intervals', 'A1', 'X');

        //save the makers
        $this->saveMakers();
        $this->addMakersIdsToSiteSheetArr();       //set the maker_id to each row in the SITE array
        //save the series
        $this->saveSeries();
        $this->addSeriesIdsToSiteSheetArr();       //set the series_id to each row in the SITE array
        //save models
        $this->saveModels();
        $this->addModelIdsToSiteSheetArr();       //set the model_id to each row in the SITE array
        //save services
        $this->saveServices();
        $this->replaceServiceIdInsteadOfArName();       //set the service_id Instead the arabic name in the SITE array
        $this->addServiceIdsToIntervalsSheetArr();       //set the service_id Instead the arabic name in the SITE array
        //save models_services and get array of it
        $this->saveModelsServices();
        //save packages
        $this->savePackages();
        $this->addPackagesIdsToIntervalsSheetArr();       //set the package_id to in [ids] row in the Intervals array
        //save packages
        $this->saveServicesPackages();
        //sane Service Needs
        $this->saveServiceNeeds();
        //sane Service Needs
        $this->saveParts();

        return true;
    }

    ///////////Makers////////////////
    private function saveMakers() {
        $str_saved_makers = array();
        foreach ($this->arrSiteSheet as $k => $one_row) {
            if ($k < 6 || in_array($one_row[4], $str_saved_makers) || $one_row[4] == '') {
                continue;
            }
            if (!$this->dbCon->getMakerIdByName($one_row[4])) {  //save if not saved before
                $this->dbCon->addMaker($one_row[4]);
                $str_saved_makers[] = $one_row[4];
            }
        }
    }

    private function addMakersIdsToSiteSheetArr() {
        $makers_list = $this->dbCon->getMakersList();
        foreach ($this->arrSiteSheet as $k => $row) {
            if ($k < 6) {
                continue;
            }
            $maker_name = trim($row[4]);
            foreach ($makers_list as $id => $name) {
                if ($name == $maker_name) {
                    $this->arrSiteSheet[$k]['maker_id'] = $id;
                    break;
                }
            }
        }
    }

    /////////////////////////////////
    /////////////Series//////////////
    private function saveSeries() {
        $arr_saved_series = array();
        foreach ($this->arrSiteSheet as $k => $one_row) {
            $str_uniqe = $one_row[4] . '_' . $one_row[6];  //makerId_seriesName
            if ($k < 6 || in_array($str_uniqe, $arr_saved_series) || $one_row[6] == '') {
                continue;
            }
            if (!$this->dbCon->checkSeriesFound($one_row[6], $one_row['maker_id'])) {  //check if the series not saved before
                $seri_details['description_en'] = $one_row[6];
                $seri_details['description_ar'] = $this->getSeriesArabicName($one_row[1]);
                $seri_details['maker_id'] = $one_row['maker_id'];

                $this->dbCon->addSeries($seri_details);
                $arr_saved_series[] = $str_uniqe;
            }
        }
    }

    private function getSeriesArabicName($Rcode) {
        foreach ($this->arrInfoSheet as $k => $one_row) {
            if ($one_row[0] == $Rcode) {
                return $one_row[3];
            }
        }
        return '';
    }

    private function addSeriesIdsToSiteSheetArr() {
        foreach ($this->arrSiteSheet as $k => $one_row) {
            if ($k >= 6 && @$one_row['maker_id']) {
                $series_id = $this->dbCon->getSeriesIdByNameAndMakerId($one_row[6], $one_row['maker_id']);
                $this->arrSiteSheet[$k]['series_id'] = $series_id;
            }
        }
    }

    /////////////////////////////////
    ///////////////////Models////////
    private function saveModels() {
        $arr_saved_models = array();
        foreach ($this->arrSiteSheet as $k => $one_row) {
            $model_names = $this->getModelNamesFromInfoArr($one_row[1]);   //$code
            //makerName_seriesName_modelName_cylinders_yearFrom_yearTo
            $str_uniqe = $one_row[4] . '_' . $one_row[6] . '_' . trim($model_names['name_en']) . '_' . $model_names['cylinders'] . '_' . $one_row[9] . '_' . $one_row[10];
            if ($k < 6 || in_array($str_uniqe, $arr_saved_models) || $one_row[7] == '') {
                continue;
            }

            $model_details['code_s'] = $one_row[1];   //$code
            $model_details['model_name'] = trim($model_names['name_en']);
            $model_details['model_name_ar'] = trim($model_names['name_ar']);
            $model_details['drive'] = trim($model_names['drive']);
            $model_details['series_id'] = $one_row['series_id'];
            $model_details['cylinders'] = $model_names['cylinders'];
            $model_details['year_from'] = $one_row[9];
            $model_details['year_to'] = $one_row[10];
            if (!$this->dbCon->checkModelFound($model_details['code_s'])) {     //check if the model not saved before
                $this->dbCon->addModel($model_details);     //add
                $arr_saved_models[] = $str_uniqe;
            } else {
                $this->dbCon->updateModel($model_details);     //update
                $arr_saved_models[] = $str_uniqe;
            }
        }
    }

    private function getModelNamesFromInfoArr($code) {
        foreach ($this->arrInfoSheet as $k => $one_row) {
            if ($one_row[0] == $code) {
                return array('name_en' => $one_row[4], 'name_ar' => $one_row[5], 'drive' => $one_row[2], 'cylinders' => $one_row[6]);
            }
        }
        return array('name_en' => 0, 'name_ar' => 0, 'drive' => 0, 'cylinders' => 0);
    }

    private function addModelIdsToSiteSheetArr() {
        foreach ($this->arrSiteSheet as $k => $one_row) {
            if ($k >= 6 && @$one_row['series_id']) {
                /* foreach ($this->arrInfoSheet as $one_name) {
                  if ($one_name[0] == @$one_row[1]) {
                  $model_details['series_id'] = $one_row['series_id'];
                  $model_details['model_name'] = trim($one_name[14]);
                  $model_details['cylinders'] = $one_name[16];
                  $model_details['year_from'] = $one_name[18];
                  $model_details['year_to'] = $one_name[19];
                  break;
                  }
                  }
                  $model_id = $this->dbCon->getModelIdByDetails($model_details); */
                $model_id = $this->dbCon->getModelIdByCodeS(@$one_row[1]);
                $this->arrSiteSheet[$k]['model_id'] = $model_id;
            }
        }
    }

    /////////////////////////////////
    ///////////////////Services////////
    private function saveServices() {
        $arr_services = $this->collect_services_from_site_sheet();  //collect array of services and its mseries
        foreach ($arr_services as $one_service) {
            if (!$this->dbCon->checkServiceFound($one_service['exl_file_code'])) {  //check if the service not saved before
                $this->dbCon->addService($one_service);
            }
        }
    }

    private function collect_services_from_site_sheet() {
        $arr_final = array();
        $exl_file_code_row = $this->arrSiteSheet[1];
        $c = 0;
        foreach ($exl_file_code_row as $sk => $one_serv_code) {
            $one_serv_code = trim($one_serv_code);
            if (!empty($one_serv_code)) {
                $arr_final[$c]['exl_file_code'] = $one_serv_code;
                $arr_final[$c]['name_en'] = $this->arrSiteSheet[3][$sk];     //the english name
                $arr_final[$c]['name_ar'] = $this->arrSiteSheet[2][$sk];     //the arabic name
                $c++;
            }
        }
        return $arr_final;
    }

    private function replaceServiceIdInsteadOfArName() {
        $exl_file_code_row = $this->arrSiteSheet[1];
        foreach ($exl_file_code_row as $sk => $one_serv_code) {
            $exl_code = trim($one_serv_code);
            $service_id = $this->dbCon->getServiceIdByExlCode($exl_code);
            $this->arrSiteSheet[2][$sk] = $service_id;     //the english name
        }
    }

    private function addServiceIdsToIntervalsSheetArr() {
        foreach ($this->arrIntervalsSheet as $k => $row) {
            if (in_array($k, array(0, 1, 13, 14)))
                continue;
            $exl_code = trim($row[3]);
            $service_id = $this->dbCon->getServiceIdByExlCode($exl_code);
            $this->arrIntervalsSheet[$k]['service_id'] = $service_id;
        }
    }

    /////////////////////////////////
    ///////////////////ModelsServices////////
    private function saveModelsServices() {
        $arr_services_models_totals = $this->collectServicesModelsTotals();   //collect the array of all services and models and totals
        if (!empty($arr_services_models_totals)) {
            foreach ($arr_services_models_totals as $k => $one_element) {
                $saved_id = $this->dbCon->checkModelServiceTotalFound($one_element['code_s'], $one_element['service_id'], $one_element['model_id']);
                if ($saved_id >= 1) {  //check if the ModelServiceTotal not saved before
                    //update
                    $this->dbCon->updateModelServiceTotal($saved_id, $one_element['parts_total'], $one_element['labour_total'], $one_element['total_price']);
                } else {
                    //add
                    $this->dbCon->addModelServiceTotal($one_element['code_s'], $one_element['service_id'], $one_element['model_id'], $one_element['parts_total'], $one_element['labour_total'], $one_element['total_price']);
                }
            }
        }
    }

    private function collectServicesModelsTotals() {
        $arr_services_models_totals = array();
        $services_ids_row = $this->arrSiteSheet[2];

        $counter = 0;
        foreach ($this->arrSiteSheet as $k => $one_row) {
            if ($k < 6 || $one_row[1] == '0')
                continue;
            foreach ($services_ids_row as $k_s => $service_id) {
                if (!empty($service_id)) {
                    $arr_services_models_totals[$counter]['code_s'] = $one_row[1];          //code_s
                    $arr_services_models_totals[$counter]['model_id'] = $one_row['model_id'];
                    $arr_services_models_totals[$counter]['service_id'] = $service_id;
                    $arr_services_models_totals[$counter]['service_name'] = $this->arrSiteSheet[3][$k_s];
                    $arr_services_models_totals[$counter]['parts_total'] = $one_row[$k_s];
                    $arr_services_models_totals[$counter]['labour_total'] = $one_row[$k_s + 1];
                    $arr_services_models_totals[$counter]['total_price'] = $one_row[$k_s + 2];
                    $counter++;
                }
            }
        }
        return $arr_services_models_totals;
    }

    /////////////////////////////////////////
    ///////////////////Packages////////
    private function savePackages() {
        $names_row = $this->arrIntervalsSheet[0]; //array names_row
        $mileage_row = $this->arrIntervalsSheet[1]; //array mileage row
        foreach ($names_row as $k => $p_name) {
            if ($k < 5)
                continue;
            if ($k == 15)
                break;
            $name = trim($p_name);
            $mileage = trim($mileage_row[$k]);

            if (!$this->dbCon->checkPackageFound($name, $mileage)) {  //check if the Packages not saved before
                $this->dbCon->addPackages($name, $mileage);
            }
        }
    }

    private function addPackagesIdsToIntervalsSheetArr() {
        $names_row = $this->arrIntervalsSheet[0]; //array names_row
        $mileage_row = $this->arrIntervalsSheet[1]; //array mileage row
        foreach ($names_row as $k => $p_name) {
            if ($k < 5)
                continue;
            if ($k == 15)
                break;
            $name = trim($p_name);
            $mileage = trim($mileage_row[$k]);
            $package_id = $this->dbCon->getPackageIdByNameMileage($name, $mileage);
            $this->arrIntervalsSheet['ids'][$k] = $package_id;
        }
    }

    /////////////////////////////////////////
    ///////////////////ServicesPackages////////
    private function saveServicesPackages() {
        $arr_services_packages = $this->collectServicesPackages();   //collect the array of all services and packages
        if (!empty($arr_services_packages)) {
            foreach ($arr_services_packages as $k => $one_element) {
                if (!$this->dbCon->checkServicePackageFound($one_element)) {  //check if the ServicePackage not saved before
                    $this->dbCon->addServicePackage($one_element);
                }
            }
        }
    }

    private function collectServicesPackages() {
        $arr_services_packages = array();
        $packages_ids_row = $this->arrIntervalsSheet['ids'];

        $counter = 1;
        foreach ($this->arrIntervalsSheet as $k => $one_row) {
            if (in_array($k, array(0, 1, 13, 14)))
                continue;
            foreach ($packages_ids_row as $k_p => $package_id) {
                if (!empty($package_id) && !empty($one_row['service_id'])) {
                    if ($one_row[$k_p] == 1) {
                        $arr_services_packages[$counter]['package_id'] = $package_id;
                        $arr_services_packages[$counter]['service_id'] = $one_row['service_id'];
                        if (!empty($one_row[2])) {
                            $arr_services_packages[$counter]['m'] = 1;
                        } else {
                            $arr_services_packages[$counter]['m'] = 0;
                        }
                        $counter++;
                    }
                }
            }
        }
        return $arr_services_packages;
    }

    /////////////////////////////////////////
    ///////////////////ServiceNeeds//////////
    private function saveServiceNeeds() {
        $str_saved_needs = array();
        foreach ($this->arrIntervalsSheet as $k => $one_row) {
            if ($k < 1 || in_array($one_row[18], $str_saved_needs) || $one_row[18] == '' || $one_row[20] == '') {
                continue;
            }
            $details['service_option'] = $one_row[18];
            $details['service_option_ar'] = $one_row[19];
            $details['description_en'] = $one_row[20];
            $details['description_ar'] = $one_row[21];
            $details['fru'] = $one_row[22];
            $details['cost'] = $one_row[23];
            if (!$this->dbCon->checkServiceNeedFound($details)) {  //save if not saved before
                $this->dbCon->addServiceNeed($details);
                $str_saved_needs[] = $one_row[18];
            }
        }
    }

    /////////////////////////////////////////
    ///////////////////Parts/////////////////
    private function saveParts() {
        $arrPartsSheet = $this->getArrOfSheet($this->objPHPExcel, 'Parts', 'A1', 'D');

        $str_saved_parts = array();
        foreach ($arrPartsSheet as $k => $one_row) {
            if ($k < 1 || in_array($one_row[0], $str_saved_parts) || $one_row[0] == '' || $one_row[1] == '' || $one_row[3] == '') {
                continue;
            }
            $details['part_number'] = $one_row[0];
            $details['description_en'] = $one_row[1];
            $details['description_ar'] = $one_row[2];
            $details['price'] = $one_row[3];

            if (!$this->dbCon->checkPartFound($details)) {  //save if not saved before
                $this->dbCon->addPart($details);
                $str_saved_parts[] = $one_row[0];
            }
        }

        unset($arrPartsSheet);
    }

    /////////////////////////////////////////

    private function getArrOfSheet($objPHPExcel, $sheetName, $cell_start = 'A1', $max_col = null, $max_row = null) {
        $objPHPExcel->setActiveSheetIndexByName($sheetName);   //set the current active worksheet to be $sheetName
        $objSheet = $objPHPExcel->getActiveSheet();     //get object of the $sheetName sheet
        $maxRowAndCell = $objSheet->getHighestRowAndColumn();
        if ($max_col == null) {
            $max_col = $maxRowAndCell['column'];
        }
        if ($max_row == null) {
            $max_row = $maxRowAndCell['row'];
        }
        return $objSheet->rangeToArray($cell_start . ':' . $max_col . $max_row);
    }
    
    
    
    
    
}

?>