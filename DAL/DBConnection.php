<?php

/*
 * developer: Moayad Alsowayegh
 * Date Created: 26/Nov/2015
 * Descreption:
 * this class is made to create connection with database and make queries
 * notes:
 * if any change in db name,host or credintials please change the construct function
 * destructor is available to close connection with database
 */

class DBConnection {

    private $conn;
    private $baseURL = 'http://waqood.pro/Naghi/naghi/upload/';
    private $makersImgPath = 'maker/';
    private $seriesImagePath = 'series/';
    private $modelsImagePath = 'models/';
    private $dbUser = 'moayad';
    private $dbPassword = 'B8AZ6jRFXFpvPg';
    private $dbName = 'naghi';

//    private $dbUser = 'root';
//    private $dbPassword = '123';
//    private $dbName = 'waqood_naghi_upload';

    public function __construct() {
        $this->conn = new MySQLi($this->dbHost, $this->dbUser, $this->dbPassword, $this->dbName);
        $this->conn->set_charset("utf8");
    }

    public function __destruct() {
        mysqli_close($this->conn);
    }

    public function runQuery($query) {
        $result = mysqli_query($this->conn, $query);
        while ($row = mysqli_fetch_array($result)) {
            return $row;
        }
        return '';
    }

//******************************** specific functions for API use only****************************************

    public function addCustomer($f_name, $l_name, $city, $email, $phone, $series, $model, $year, $plate, $vin) {
        $sqlCommand = "INSERT INTO customer_info (f_name, l_name, city, email, phone_number, series, model, 								model_year, plate_number, vin_number) 
					VALUES ('$f_name', '$l_name', '$city', '$email', '$phone', '$series', '$model', '$year', '$plate', '$vin')";
        if (mysqli_query($this->conn, $sqlCommand)) {
            $response = 'record has been added';
            return $response;
        } else {
            $response = 'failed to add record';
            return $response;
        }
    }

    /*
     * no parameters
     * returns array of all makers in database	
     */

    public function getMakers() {
        $sqlCommand = "SELECT * FROM makers";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());

        $makers = array();
        while ($row = mysqli_fetch_array($query)) {
            $maker = new stdClass();
            $maker->id = $row['id'];
            $maker->name = $row['name'];
            $maker->img = $this->baseURL . $this->makersImgPath . $row['img'];


            $makers[] = $maker;
        }
        return $makers;
    }

    /*
     * parameter: maker id
     * returns array of all series with specific maker id	
     */

    public function getSeriesToMaker($makerID) {
        $sqlCommand = "SELECT * from series where maker_id = $makerID";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());

        $seriesList = array();
        while ($row = mysqli_fetch_array($query)) {
            $series = new stdClass();
            $series->id = $row['id'];
            $series->img = $this->baseURL . $this->seriesImagePath . $row['img'];
            $series->description_ar = $row['description_ar'];
            $series->description_en = $row['description_en'];
            $seriesList[] = $series;
        }
        if (empty($seriesList))
            throw new RestException(404, "No Series Found with Maker id: $makerID");
        return $seriesList;
    }

    /*
     * parameter: series id
     * returns array of newest models(based on year_to in database, this is done to show the newes images only) with specific series id	
     */

    public function getModelsList($seriesID) {
        $sqlCommand = "SELECT model_name, img, drive,  max(year_to) from model where series_id = $seriesID group by model_name";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());

        $models = array();
        while ($row = mysqli_fetch_array($query)) {
            $model = new stdClass();
            $model->model_name = $row['model_name'];
            $model->img = $this->baseURL . $this->modelsImagePath . $row['img'];
            $model->drive = $row['drive'];
            $models[] = $model;
        }
        if (empty($models))
            throw new RestException(404, "No Models Found with  Series id: $seriesID");
        return $models;
    }

    /*
     * parameter: part number
     * returns part object(id, number, arabic description, english descreption and price) for the part number in parameter
     */

    public function getPart($partNumber) {
        $sqlCommand = "SELECT * from parts where part_number = '$partNumber' ";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
        $row = mysqli_fetch_array($query);

        $part = new stdClass();
        $part->id = $row['id'];
        $part->part_number = $row['part_number'];
        $part->description_ar = $row['description_ar'];
        $part->description_en = $row['description_en'];
        $part->price = $row['price'];
        if (empty($part->id))
            throw new RestException(404, "part number: $partNumber Not Found");
        return $part;
    }

    /*
     * parameter: mileage      example: 120000
     * returns 2 results
     * 1) array of all service needs 
     * 2) package id for the mileage entered
     */

    public function getServicesList($mileage) {
        //get service needs first
        $sqlCommand = "SELECT id, service_option, service_option_ar from service_needs";
        $query = mysqli_query($this->conn, $sqlCommand);
        $service_needs = array();
        while ($row = mysqli_fetch_array($query)) {
            $service = new stdClass();
            $service->id = $row['id'];
            $service->option = $row['service_option'];
            $service->option_ar = $row['service_option_ar'];
            $services[] = $service;
        }

        //get package id using the mileage entered
        $sqlCommand = "SELECT id from packages where  $mileage <= mileage order by mileage asc limit 1";
        $query = mysqli_query($this->conn, $sqlCommand);
        $package = new stdClass();
        if ($row = mysqli_fetch_array($query)) {
            $package->id = $row['id'];
        }
        if (empty($package->id))
            throw new RestException(400, "$mileage km Is Not Valid");
        $result = new stdClass();
        $result->services = $services;
        $result->scheduledMaintenance = $package;

        return $result;
    }

    /*
     * parameter: model Number, model Year, scheduled Maintenance ID ,  services ids
     * returns summary which contains one or both of the following:
     * 1) services (option, arabic description, english description and cost) for services ids passed in parameter
     * 2) scheduled Maintenance: array of services (arabic name, english name,cost) 
     * 	 using the model number, model year and  scheduled Maintenance ID parameters
     */

    function getSummary($seriesID, $modelNumber, $modelYear, $scheduledMaintenanceID, $services_ids) {
        //check paramters if empty or not
        if (!empty($services_ids))
            $servicesNeeds = $this->getServiceNeed($services_ids);
        if (!empty($scheduledMaintenanceID))
            $scheduledMaintenance = $this->getScheduledMaintenance($seriesID, $modelNumber, $modelYear, $scheduledMaintenanceID);
        //build result object
        $result = new stdClass();
        $result->scheduledMaintenance = 0;
        $result->services = 0;
        $result->labourTotal = 0;
        $result->subtotal = 0;
        $result->summaryImage = 0;
        if (!empty($scheduledMaintenance)) {
            $result->scheduledMaintenance = $scheduledMaintenance->scheduledMaintenance;
            $result->labourTotal = $scheduledMaintenance->labourTotal;
            $result->summaryImage = $scheduledMaintenance->summaryImage;
            for ($i = 0; $i < count($scheduledMaintenance->scheduledMaintenance); $i++) {
                $result->subtotal += $scheduledMaintenance->scheduledMaintenance[$i]->cost;
            }
        }
        if (!empty($servicesNeeds)) {
            $result->services = $servicesNeeds;
            for ($i = 0; $i < count($servicesNeeds); $i++) {
                $result->subtotal += $servicesNeeds[$i]->cost;
            }
        }
        $result->grandTotal = $result->labourTotal + $result->subtotal;
        return $result;
    }

    /*
     * parameter: model Number , series ID
     * returns year range for model number & series ID passed in the parameter
     */

    public function getYears($seriesID, $modelNumber) {
        $sqlCommand = "SELECT year_from, year_to from model where series_id = $seriesID AND model_name = '$modelNumber' order by year_from";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());

        $years = array();
        while ($row = mysqli_fetch_array($query)) {
            $year = new stdClass();
            $year->from = $row['year_from'];
            $year->to = $row['year_to'];
            $years[] = $year;
        }
        return $years;
    }

    /*
     * parameter: none
     * returns array of mileages available in the database
     */

    public function getMileageList() {
        $sqlCommand = "SELECT mileage from packages";
        $query = mysqli_query($this->conn, $sqlCommand);
        $mileages = array();
        while ($row = mysqli_fetch_array($query)) {
            $mileage = new stdClass();
            $mileage->mileage = $row['mileage'];
            $mileages[] = $mileage;
        }
        return $mileages;
    }

    /*     * ****************************** private functions that will be used inside this class****************************************************
     * **************************************************************************************************************************************
     * **************************************************************************************************************************************
     * **************************************************************************************************************************************
     * ************************************************************************************************************************************* */


    /*
     * parameter: series ID, model number, model year
     * returns model id of series ID, model number & year passed in the parameter
     */

    private function getModelID($seriesID, $modelNumber, $modelYear) {
        $sqlCommand = "SELECT id from model where series_id = $seriesID AND model_name = '$modelNumber' AND  $modelYear BETWEEN year_from AND year_to";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
        $row = mysqli_fetch_array($query);

        $modelID = $row['id'];
        return $modelID;
    }

    /*
     * parameter: model number, model year
     * returns model id of model number & year passed in the parameter
     */

    private function getModelSummaryImg($modelID) {
        $sqlCommand = "SELECT summary_img from model where id = $modelID";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
        $row = mysqli_fetch_array($query);

        $summaryImg = $row['summary_img'];
        return $summaryImg;
    }

    /*
     * parameter: array of service needs ids
     * returns array of services needs (option, english description, arabic description, cost) for the given ids
     */

    private function getServiceNeed($services_ids) {
        $serviceNeeds = array();
        $sqlCommand = "SELECT service_option, service_option_ar, cost from service_needs where id in ($services_ids)";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
        while ($row = mysqli_fetch_array($query)) {
            $serviceNeed = new stdClass();
            $serviceNeed->service_option = $row['service_option'];
            $serviceNeed->service_option_ar = $row['service_option_ar'];
            $serviceNeed->cost = $row['cost'];
            $serviceNeeds[] = $serviceNeed;
        }
        if (!empty($serviceNeeds)) {
            return $serviceNeeds;
        } else {
            return null;
        }
    }

    /*
     * parameter: model number, model year, package id
     * returns array of services(name arabic & english, parts total, labour total and total prics)
     * for the package id & model id (using getModelID function will get model id using the model number and year)  passed in the parameter
     */

    private function getScheduledMaintenance($seriesID, $modelNumber, $modelYear, $scheduledMaintenanceID) {
        $modelID = $this->getModelID($seriesID, $modelNumber, $modelYear);
        //get service routine related to package id + model number
        $services = array();
        $sqlCommand = "SELECT models_services.parts_total, models_services.labour_total, 
			 					models_services.total_price, services.name_ar, services.name_en,
              (SELECT summary_img FROM model WHERE id =$modelID) AS model_summary_img
			 				FROM models_services
			 				INNER JOIN services
			 					On models_services.service_id = services.id
			 				INNER JOIN services_packages
			 					on services_packages.service_id = services.id
			 					WHERE models_services.model_id = $modelID and services_packages.package_id = $scheduledMaintenanceID";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
        $labourTotal = 0;
        $summaryImg = 0;
        while ($row = mysqli_fetch_array($query)) {
            $service = new stdClass();
            $service->nameArabic = $row['name_ar'];
            $service->nameEnglish = $row['name_en'];
            $service->cost = $row['parts_total'];
            $services[] = $service;
            $labourTotal += $row['labour_total'];
            $summaryImg = $this->baseURL . $this->modelsImagePath . $row['model_summary_img'];
        }
        $result = new stdClass();
        $result->scheduledMaintenance = $services;
        $result->labourTotal = $labourTotal;
        $result->summaryImage = $summaryImg;
        if (!empty($result)) {
            return $result;
        } else {
            return null;
        }
    }

    /*     * ****************************** functions for import use only****************************************************************************
     * **************************************************************************************************************************************
     * **************************************************************************************************************************************
     * **************************************************************************************************************************************
     * **************************************************************************************************************************************
     * **************************************************************************************************************************************
     * **************************************************************************************************************************************
     * **************************************************************************************************************************************
     * **************************************************************************************************************************************
     * **************************************************************************************************************************************
     * ************************************************************************************************************************************* */

//    public function getDrives() {
//        $sqlCommand = "SELECT id,drive FROM model WHERE drive !='' ";
//        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
//
//        $drives = array();
//        while ($row = mysqli_fetch_array($query)) {
//            echo "UPDATE `model` SET `drive` = '" . $row['drive'] . "' WHERE `model`.`id` =" . $row['id'] . "; <br>";
//        }
//        return $drives;
//    }

    /*
     * parameter: $name  Maker name
     * returns boolean true/false
     */

    public function addMaker($name) {
        $sqlCommand = "INSERT INTO makers (name)value('" . $name . "')";
        return mysqli_query($this->conn, $sqlCommand);
    }

    /*
     * no parameters
     * returns array of all makers in database listed as id=>name	
     */

    public function getMakersList() {
        $sqlCommand = "SELECT * FROM makers";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());

        $makers = array();
        while ($row = mysqli_fetch_array($query)) {
            $makers[$row['id']] = $row['name'];
        }
        return $makers;
    }

    /*
     * parameter: maker en name
     * returns maker id of maker name
     */

    function getMakerIdByName($name) {
        $sqlCommand = "SELECT id FROM makers where name = '" . $name . "'";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
        $row = mysqli_fetch_array($query);

        $makerID = $row['id'];
        return $makerID;
    }

    /*
     * parameter: $seriesDetails  Array of series details
     * returns boolean true/false
     */
    /*
     * parameters: model_details 
     * returns int model_id
     */

    public function addSeries($seriesDetails) {
        if ($seriesDetails['maker_id'] == 0) {
            $sqlCommand = "INSERT INTO series (description_en,description_ar,maker_id)value('" . $seriesDetails['description_en'] . "','" . $seriesDetails['description_ar'] . "',NULL)";
        } else {
            $sqlCommand = "INSERT INTO series (description_en,description_ar,maker_id)value('" . $seriesDetails['description_en'] . "','" . $seriesDetails['description_ar'] . "','" . $seriesDetails['maker_id'] . "')";
        }
        return mysqli_query($this->conn, $sqlCommand);
    }

    /*
     * no parameters
     * returns array of all serieses in database	
     */

    public function getSerieses() {
        $sqlCommand = "SELECT * FROM series";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());

        $seriesList = array();
        while ($row = mysqli_fetch_array($query)) {
            $series = new stdClass();
            $series->id = $row['id'];
            $series->img = $row['img'];
            $series->name = $row['description_ar'];
            $series->img = $row['description_en'];
            $seriesList[] = $series;
        }
        return $seriesList;
    }

    /*
     * parameter: series_id
     * returns int maker_id
     */

    public function getMakerIdToSeries($seriesId) {
        $sqlCommand = "SELECT maker_id from series where id = '" . $seriesId . "'";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());

        while ($row = mysqli_fetch_array($query)) {
            return $row['maker_id'];
        }
        return '';
    }

    /*
     * parameter: series_name
     * returns int series_id
     */

    public function getSeriesIdByName($seriesName) {
        $sqlCommand = "SELECT id from series where description_en = '" . $seriesName . "'";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());

        while ($row = mysqli_fetch_array($query)) {
            return $row['id'];
        }
        return '';
    }

    /*
     * parameter: series_name, maker_id
     * returns int series_id
     */

    public function getSeriesIdByNameAndMakerId($seriesName, $maker_id) {
        $sqlCommand = "SELECT id from series where description_en = '" . $seriesName . "' AND maker_id = '" . $maker_id . "'";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());

        while ($row = mysqli_fetch_array($query)) {
            return $row['id'];
        }
        return '';
    }

    /*
     * no parameters
     * returns array of all makers in database listed as id=>name	
     */

    public function getSeriesList() {
        $sqlCommand = "SELECT * FROM series";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());

        $series = array();
        while ($row = mysqli_fetch_array($query)) {
            $series[$row['id']] = $row['description_en'];
        }
        return $series;
    }

    /*
     * parameter: series_name
     * returns int series_id
     */

    public function checkSeriesFound($description_en, $maker_id) {
        $sqlCommand = "SELECT id from series where description_en = '" . $description_en . "' and  maker_id = '" . $maker_id . "'";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
        $row = mysqli_fetch_array($query);
        if (empty($row['id'])) {
            return false;
        }
        return true;
    }

    /*
     * parameter: $modelDetails  Array of model details
     * returns boolean true/false
     */

    public function getModel_($seriesName) {
        $sqlCommand = "SELECT id from series where description_en = '" . $seriesName . "'";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());

        while ($row = mysqli_fetch_array($query)) {
            return $row['id'];
        }
        return '';
    }

    public function addModel($modelDetails) {
        $sqlCommand = "INSERT INTO model (code_s,model_name,model_name_ar,drive,series_id,cylinders,year_from,year_to)value('" . $modelDetails['code_s'] . "','" . $modelDetails['model_name'] . "','" . $modelDetails['model_name_ar'] . "','" . $modelDetails['drive'] . "','" . $modelDetails['series_id'] . "','" . $modelDetails['cylinders'] . "','" . $modelDetails['year_from'] . "','" . $modelDetails['year_to'] . "')";
        return mysqli_query($this->conn, $sqlCommand);
    }

    public function updateModel($modelDetails) {
        $sqlCommand = "UPDATE model SET  model_name='" . $modelDetails['model_name'] . "', model_name_ar='" . $modelDetails['model_name_ar'] . "', drive='" . $modelDetails['drive'] . "', series_id='" . $modelDetails['series_id'] . "', cylinders='" . $modelDetails['cylinders'] . "', year_from='" . $modelDetails['year_from'] . "', year_to='" . $modelDetails['year_to'] . "' WHERE code_s = '" . $modelDetails['code_s'] . "'";
//        $sqlCommand = "INSERT INTO model (code_s,model_name,model_name_ar,drive,series_id,cylinders,year_from,year_to)value('" . $modelDetails['code_s'] . "','" . $modelDetails['model_name'] . "','" . $modelDetails['model_name_ar'] . "','" . $modelDetails['drive'] . "','" . $modelDetails['series_id'] . "','" . $modelDetails['cylinders'] . "','" . $modelDetails['year_from'] . "','" . $modelDetails['year_to'] . "')";
        return mysqli_query($this->conn, $sqlCommand);
    }

    /*
     * no parameters
     * returns array of all models in database	
     */

    public function getModels() {
        $sqlCommand = "SELECT * FROM model";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());

        $modelList = array();
        while ($row = mysqli_fetch_array($query)) {
            $model = new stdClass();
            $model->id = $row['id'];
            $model->model_name = $row['model_name'];
            $model->series_id = $row['series_id'];
            $model->cylinders = $row['cylinders'];
            $model->year_from = $row['year_from'];
            $model->year_to = $row['year_to'];
            $model->img = $row['img'];
            $modelList[] = $model;
        }
        return $modelList;
    }

    /*
     * parameter: array model_details
     * returns boolean true/false
     */

    public function checkModelFound($code_s) {
//        $sqlCommand = "SELECT id from model where model_name = '" . $model_details['model_name'] . "' and  series_id = '" . $model_details['series_id'] . "' and  cylinders = '" . $model_details['cylinders'] . "' and  year_from = '" . $model_details['year_from'] . "' and  year_to = '" . $model_details['year_to'] . "'";
        $sqlCommand = "SELECT id from model where code_s = '" . $code_s . "'";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
        $row = mysqli_fetch_array($query);
        if (empty($row['id'])) {
            return false;
        }
        return true;
    }

    /*
     * parameter: array model_details
     * returns int model_id
     */

    public function getModelIdByDetails($model_details) {
        $sqlCommand = "SELECT id from model where model_name = '" . $model_details['model_name'] . "' and  series_id = '" . $model_details['series_id'] . "' and  cylinders = '" . $model_details['cylinders'] . "' and  year_from = '" . $model_details['year_from'] . "' and  year_to = '" . $model_details['year_to'] . "'";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());

        while ($row = mysqli_fetch_array($query)) {
            return $row['id'];
        }
        return '';
    }

    /*
     * parameter: code_s
     * returns int model_id
     */

    public function getModelIdByCodeS($code_s) {
        $sqlCommand = "SELECT id from model where code_s = '" . $code_s . "'";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());

        while ($row = mysqli_fetch_array($query)) {
            return $row['id'];
        }
        return '';
    }

    /*
     * parameter: $serviceDetails  Array of srvice details
     * returns boolean true/false
     */

    public function addService($serviceDetails) {
        $sqlCommand = "INSERT INTO services (name_ar,name_en,exl_file_code)value('" . $serviceDetails['name_ar'] . "','" . $serviceDetails['name_en'] . "','" . $serviceDetails['exl_file_code'] . "')";
        return mysqli_query($this->conn, $sqlCommand);
    }

    /*
     * no parameters
     * returns array of all services in database	
     */

    public function getServices() {
        $sqlCommand = "SELECT * FROM services";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());

        $servicesList = array();
        while ($row = mysqli_fetch_array($query)) {
            $service = new stdClass();
            $service->id = $row['id'];
            $service->name_ar = $row['name_ar'];
            $service->name_en = $row['name_en'];
            $service->exl_file_code = $row['exl_file_code'];
            $servicesList[] = $service;
        }
        return $servicesList;
    }

    /*
     * parameter: service en name
     * returns service id
     */

    function getServiceIdByName($name) {
        $sqlCommand = "SELECT id FROM services where name_en = '" . $name . "'";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
        $row = mysqli_fetch_array($query);

        $serviceID = $row['id'];
        return $serviceID;
    }

    /*
     * parameter: exl_file_code
     * returns service id
     */

    function getServiceIdByExlCode($exl_file_code) {
        $sqlCommand = "SELECT id FROM services where exl_file_code = '" . $exl_file_code . "'";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
        $row = mysqli_fetch_array($query);

        $serviceID = $row['id'];
        return $serviceID;
    }

    /*
     * parameter: exl_file_code
     * returns int service_id
     */

    public function checkServiceFound($exl_file_code) {
        $sqlCommand = "SELECT id from services where exl_file_code = '" . $exl_file_code . "'";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
        $row = mysqli_fetch_array($query);
        if (empty($row['id'])) {
            return false;
        }
        return true;
    }

    /*
     * parameter: $serviceDetails  Array of srvice details
     * returns boolean true/false
     */

    public function addModelServiceTotal($code_s, $service_id, $model_id, $parts_total, $labour_total, $total_price) {
        $sqlCommand = "INSERT INTO models_services (code_s,model_id,service_id,parts_total,labour_total,total_price)value('" . $code_s . "'," . $model_id . "," . $service_id . ",'" . $parts_total . "','" . $labour_total . "','" . $total_price . "')";
        return mysqli_query($this->conn, $sqlCommand);
    }

    public function updateModelServiceTotal($id, $parts_total, $labour_total, $total_price) {
        $sqlCommand = "UPDATE models_services SET  parts_total='" . $parts_total . "', labour_total='" . $labour_total . "', total_price='" . $total_price . "' WHERE id = '" . $id . "'";
//        $sqlCommand = "INSERT INTO models_services (code_s,model_id,service_id,parts_total,labour_total,total_price)value('" . $code_s . "'," . $model_id . "," . $service_id . ",'" . $parts_total . "','" . $labour_total . "','" . $total_price . "')";
        return mysqli_query($this->conn, $sqlCommand);
    }

    public function checkModelServiceTotalFound($code_s, $service_id, $model_id) {
        $sqlCommand = "SELECT id from models_services where code_s = '" . $code_s . "' and  model_id = '" . $model_id . "' and  service_id = '" . $service_id . "'";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
        $row = mysqli_fetch_array($query);
        if (empty($row['id'])) {
            return 0;
        }
        return $row['id'];
    }

    /*
     * parameter: $name  Maker name
     * returns boolean true/false
     */

    public function addPackages($name, $mileage) {
        $sqlCommand = "INSERT INTO packages (name_en,mileage)value('" . $name . "','" . $mileage . "')";
        return mysqli_query($this->conn, $sqlCommand);
    }

    public function checkPackageFound($name, $mileage) {
        $sqlCommand = "SELECT id from packages where name_en = '" . $name . "' and  mileage = '" . $mileage . "'";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
        $row = mysqli_fetch_array($query);
        if (empty($row['id'])) {
            return false;
        }
        return true;
    }

    /*
     * parameter: $name  Maker name
     * returns boolean true/false
     */

    public function addServicePackage($details) {
        $sqlCommand = "INSERT INTO services_packages (package_id,service_id,m)value('" . $details['package_id'] . "','" . $details['service_id'] . "','" . $details['m'] . "')";
        return mysqli_query($this->conn, $sqlCommand);
    }

    public function checkServicePackageFound($details) {
        $sqlCommand = "SELECT id from services_packages where package_id = '" . $details['package_id'] . "' and  service_id = '" . $details['service_id'] . "' and  m = '" . $details['m'] . "'";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
        $row = mysqli_fetch_array($query);
        if (empty($row['id'])) {
            return false;
        }
        return true;
    }

    /*
     * parameter: name, mileage
     * returns package id
     */

    function getPackageIdByNameMileage($name, $mileage) {
        $sqlCommand = "SELECT id FROM packages where name_en = '" . $name . "' and  mileage = '" . $mileage . "'";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
        $row = mysqli_fetch_array($query);

        $packageID = $row['id'];
        return $packageID;
    }

    /*
     * parameter: array ServiceNeed details
     * returns boolean true/false
     */

    public function addServiceNeed($details) {
        $sqlCommand = "INSERT INTO service_needs (service_option,service_option_ar,description_en,description_ar,fru,cost)value('" . $details['service_option'] . "','" . $details['service_option_ar'] . "','" . $details['description_en'] . "','" . $details['description_ar'] . "','" . $details['fru'] . "','" . $details['cost'] . "')";
        return mysqli_query($this->conn, $sqlCommand);
    }

    public function checkServiceNeedFound($details) {
        $sqlCommand = "SELECT id from service_needs where service_option = '" . $details['service_option'] . "'";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
        $row = mysqli_fetch_array($query);
        if (empty($row['id'])) {
            return false;
        }
        return true;
    }

    /*
     * parameter: array Part details
     * returns boolean true/false
     */

    public function addPart($details) {
        $sqlCommand = "INSERT INTO parts (part_number,description_en,description_ar,price)value('" . $details['part_number'] . "','" . $details['description_en'] . "','" . $details['description_ar'] . "','" . $details['price'] . "')";
        return mysqli_query($this->conn, $sqlCommand);
    }

    public function checkPartFound($details) {
        $sqlCommand = "SELECT id from parts where part_number = '" . $details['part_number'] . "'";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
        $row = mysqli_fetch_array($query);
        if (empty($row['id'])) {
            return false;
        }
        return true;
    }

    public function importModelImages() {
        $sqlCommand = "SELECT * FROM model2";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());

        while ($row = mysqli_fetch_array($query)) {
            $sqlq = "UPDATE model SET  img='" . $row['img'] . "', summary_img='" . $row['summary_img'] . "', web_img_border='" . $row['web_img_border'] . "', mobile_img_border='" . $row['mobile_img_border'] . "', monitor_img_border='" . $row['monitor_img_border'] . "', img_mobile='" . $row['img_mobile'] . "', img_monitor='" . $row['img_monitor'] . "' WHERE id = '" . $row['id'] . "'";
            mysqli_query($this->conn, $sqlq) or die(mysql_error());
        }
    }

    public function importSerieslImages() {
        $sqlCommand = "SELECT * FROM series2";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());

        while ($row = mysqli_fetch_array($query)) {
            $sqlq = "UPDATE series SET  img='" . $row['img'] . "', img_mobile='" . $row['img_mobile'] . "', img_monitor='" . $row['img_monitor'] . "'  WHERE id = '" . $row['id'] . "'";
            mysqli_query($this->conn, $sqlq) or die(mysql_error());
        }
    }

//********************************functions will be used for customers (backend) **********************************************************
    function getNotSentCustomers() {
        $sqlCommand = "SELECT * FROM customer_info WHERE is_sent=0";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());

        $customersArr = array();
        while ($row = mysqli_fetch_array($query)) {
            $customer = new stdClass();
            $customer->id = $row['id'];
            $customer->f_name = $row['f_name'];
            $customer->l_name = $row['l_name'];
            $customer->city = $row['city'];
            $customer->email = $row['email'];
            $customer->phone_number = $row['phone_number'];
            $customer->series = $row['series'];
            $customer->model = $row['model'];
            $customer->model_year = $row['model_year'];
            $customer->plate_number = $row['plate_number'];
            $customer->vin_number = $row['vin_number'];
            $customer->is_sent = $row['is_sent'];
            $customersArr[] = $customer;
        }
        return $customersArr;
    }

    function setAllSent() {
        $sqlCommand = "UPDATE customer_info SET is_sent=1";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
    }

}

?>
