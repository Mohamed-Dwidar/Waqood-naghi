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

class APIdb {

    private $conn;
	private $baseURL = 'http://waqood.pro/Naghi/naghi/upload/';
	private $makersImgPath = 'maker/';
	private $seriesImagePath = 'series/';
	private $modelsImagePath = 'models/';
	private $dbHost = 'localhost';
    private $dbUser = 'moayad';
    private $dbPassword = 'B8AZ6jRFXFpvPg';
    private $dbName = 'naghi';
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
            $series->mobile_image = $this->baseURL . $this->seriesImagePath . $row['img_mobile'];
            $series->monitor_image = $this->baseURL . $this->seriesImagePath . $row['img_monitor'];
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
        $sqlCommand = "SELECT model_name, model_name_ar, img, drive, year_to, web_img_border, mobile_img_border, monitor_img_border, img_monitor, img_mobile
						FROM
						(
							SELECT model_name, model_name_ar, img, drive, year_to, web_img_border, mobile_img_border, monitor_img_border,
							img_monitor,img_mobile 
							FROM model 
							WHERE series_id = $seriesID 
							ORDER BY year_to DESC
						) t
					   GROUP BY  model_name";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());

        $models = array();
        while ($row = mysqli_fetch_array($query)) {
            $model = new stdClass();
            $model->model_name = $row['model_name'];
            $model->model_name_ar = $row['model_name_ar'];
            $model->img = $this->baseURL . $this->modelsImagePath . $row['img'];
            $model->mobile_img = $this->baseURL . $this->modelsImagePath . $row['img_mobile'];
            $model->monitor_img = $this->baseURL . $this->modelsImagePath . $row['img_monitor'];
            $model->drive = $row['drive'];
            $model->web_img_border =$row['web_minicooper_border'];
            $model->mobile_img_border =$row['mobile_minicooper_border'];
            $model->monitor_img_border =$row['monitor_minicooper_border'];
            $model->year_to =$row['year_to'];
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
	 * service list V2
	 *
	 *
	 *
	 */
	 
	 
	 public function getServiceListV2($mileage, $seriesID, $modelNumber, $modelYear, $cylinder)
	 {
		//$service_list = array();
		$model_id = $this->getModelID($seriesID, $modelNumber, $modelYear,$cylinder);
		$package_id = $this->getPackageID($mileage);
		$service_needs = $this->getServiceNeeds();
		$scheduled_maintenance_list = $this->getScheduledMaintenanceV2($seriesID, $model_id, $package_id);
		$service_list->service_needs = $service_needs;
		$service_list->scheduled_maintenance = $scheduled_maintenance_list;
		return $service_list;
		
		  
	 }

    /*
     * parameter: model Number, model Year, scheduled Maintenance ID ,  services ids
     * returns summary which contains one or both of the following:
     * 1) services (option, arabic description, english description and cost) for services ids passed in parameter
     * 2) scheduled Maintenance: array of services (arabic name, english name,cost) 
     * 	 using the model number, model year and  scheduled Maintenance ID parameters
     */

    function getSummary($seriesID, $modelNumber, $modelYear,$cylinder, $scheduledMaintenanceID, $services_ids) {
        //check paramters if empty or not
        $model_id = $this->getModelID($seriesID, $modelNumber, $modelYear,$cylinder);
        if (!empty($services_ids))
            $servicesNeeds = $this->getServiceNeed($services_ids);
        if (!empty($scheduledMaintenanceID))
            $scheduledMaintenance = $this->getScheduledMaintenance($seriesID,$model_id, $scheduledMaintenanceID);
		//build result object
        $result = new stdClass();
        $result-> scheduledMaintenance = 0;
        $result->services = 0;
	    $result-> labourTotal = 0;
	    $result-> subtotal = 0;
        if (!empty( $scheduledMaintenance))
        {
	        $result-> scheduledMaintenance =  $scheduledMaintenance->scheduledMaintenance;
	        $result-> labourTotal = $scheduledMaintenance->labourTotal;
	        for($i=0; $i < count($scheduledMaintenance->scheduledMaintenance); $i++)
	        {
		        $result->subtotal += $scheduledMaintenance->scheduledMaintenance[$i]->cost;
	        }
	        

        }     
        if (!empty($servicesNeeds))
        {
	        $result->services = $servicesNeeds;
	        for($i=0; $i < count($servicesNeeds); $i++)
	        {
		        $result->subtotal += $servicesNeeds[$i]->cost;
	        }
        } 
		$result->grandTotal = $result-> labourTotal + $result-> subtotal;
		$result->summaryImage = $this->getModelSummaryImg($model_id);
        return $result;
    }

    /*
     * parameter: model Number , series ID
     * returns year range for model number & series ID passed in the parameter
     */

    public function getYears($seriesID,$modelNumber) {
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
    public function getCylinders($seriesID,$modelNumber, $year)
    {
	    $sqlCommand = "Select cylinders from model where series_id = $seriesID AND model_name= '$modelNumber' AND $year between year_from AND year_to";
        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());

        $cylinders = array();
        while ($row = mysqli_fetch_array($query))
        {
            $cylinder = new stdClass();
            $cylinder->value = $row['cylinders'];
            $cylinders[] = $cylinder;
        }
        return $cylinders;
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
/******************************** private functions that will be used inside this class****************************************************
	***************************************************************************************************************************************
	***************************************************************************************************************************************
	***************************************************************************************************************************************
	***************************************************************************************************************************************/


    /*
     * parameter: series ID, model number, model year
     * returns model id of series ID, model number & year passed in the parameter
     */
    private function getModelID($seriesID, $modelNumber, $modelYear,$cylinder) {
        $sqlCommand = "SELECT id from model where series_id = $seriesID AND model_name = '$modelNumber'  AND cylinders = '$cylinder' AND $modelYear BETWEEN year_from AND year_to ";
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

        $summaryImg = $this->baseURL . $this->modelsImagePath . $row['summary_img'];
        return $summaryImg;
    }
    
    /* returns package id using mileage parameter
	 *
	 *
	 */
    private function getPackageID($mileage)
    {
	    //get package id using the mileage entered
        $sqlCommand = "SELECT id from packages where  $mileage <= mileage order by mileage asc limit 1";
        $query = mysqli_query($this->conn, $sqlCommand);
        if ($row = mysqli_fetch_array($query)) 
        {
            $id = $row['id'];
            return $id;
        }
        if (empty($package->id))
            throw new RestException(400, "$mileage km Is Not Valid");  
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
	 *	returns all service needs available in the database
	 *
	 *
	 */
	 
	 private function getServiceNeeds()
	 {
		$serviceNeeds = array();
        $sqlCommand = "SELECT service_option, service_option_ar, cost from service_needs";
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

    private function getScheduledMaintenance($seriesID, $modelID, $scheduledMaintenanceID) {
        //check for M series first
        $sqlCommand = "Select * from series Where id = $seriesID and description_en = 'm'";
        $seriesCheck = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
        $numberOfRows = mysqli_num_rows($seriesCheck);
        if ($numberOfRows >= 1)
        {
	        $services = array();
	        $sqlCommand = "SELECT models_services.parts_total, models_services.labour_total, models_services.total_price, services.name_ar, services.name_en, services_packages.m
				 				FROM models_services
				 				INNER JOIN services
				 					On models_services.service_id = services.id
				 				INNER JOIN services_packages
				 					on services_packages.service_id = services.id
				 					WHERE models_services.model_id = $modelID and services_packages.package_id =$scheduledMaintenanceID and services_packages.m = 1";
	        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
	        $labourTotal = 0;
	        $summaryImg = 0;
	        while ($row = mysqli_fetch_array($query)) 
	        {
	            $service = new stdClass();
	            $service->nameArabic = $row['name_ar'];
	            $service->nameEnglish = $row['name_en'];
	            $service->cost = $row['parts_total'];
	            $services[] = $service;
	            $labourTotal += $row['labour_total'];
	        }
        }
        else
        {
		    $services = array();
	        $sqlCommand = "SELECT models_services.parts_total, models_services.labour_total, models_services.total_price, services.name_ar, services.name_en, services_packages.m
				 				FROM models_services
				 				INNER JOIN services
				 					On models_services.service_id = services.id
				 				INNER JOIN services_packages
				 					on services_packages.service_id = services.id
				 					WHERE models_services.model_id = $modelID and services_packages.package_id =$scheduledMaintenanceID and services_packages.m = 0";
	        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
	        $labourTotal = 0;
	        $summaryImg = 0;
	        while ($row = mysqli_fetch_array($query)) 
	        {
	            $service = new stdClass();
	            $service->nameArabic = $row['name_ar'];
	            $service->nameEnglish = $row['name_en'];
	            $service->cost = $row['parts_total'];
	            $service->labour = $row['labour_total'];
	            $services[] = $service;
	            $labourTotal += $row['labour_total'];
	        }

        }
        $result = new stdClass();
        $result->scheduledMaintenance = $services;
        $result->labourTotal = $labourTotal;
        if (!empty($result)) {
            return $result;
        } else {
            return null;
        }
    }
     private function getScheduledMaintenanceV2($seriesID, $modelID, $scheduledMaintenanceID) {
        //check for M series first
        $sqlCommand = "Select * from series Where id = $seriesID and description_en = 'm'";
        $seriesCheck = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
        $numberOfRows = mysqli_num_rows($seriesCheck);
        if ($numberOfRows >= 1)
        {
	        $services = array();
	        $sqlCommand = "SELECT models_services.parts_total, models_services.labour_total, models_services.total_price, services.name_ar, services.name_en, services_packages.m
				 				FROM models_services
				 				INNER JOIN services
				 					On models_services.service_id = services.id
				 				INNER JOIN services_packages
				 					on services_packages.service_id = services.id
				 					WHERE models_services.model_id = $modelID and services_packages.package_id =$scheduledMaintenanceID and services_packages.m = 1";
	        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
	        $labourTotal = 0;
	        $summaryImg = 0;
	        while ($row = mysqli_fetch_array($query)) 
	        {
	            $service = new stdClass();
	            $service->nameArabic = $row['name_ar'];
	            $service->nameEnglish = $row['name_en'];
	            $service->cost = $row['parts_total'];
	            $services[] = $service;
	            $labourTotal += $row['labour_total'];
	        }
        }
        else
        {
		    $services = array();
	        $sqlCommand = "SELECT models_services.parts_total, models_services.labour_total, models_services.total_price, services.name_ar, services.name_en, services_packages.m
				 				FROM models_services
				 				INNER JOIN services
				 					On models_services.service_id = services.id
				 				INNER JOIN services_packages
				 					on services_packages.service_id = services.id
				 					WHERE models_services.model_id = $modelID and services_packages.package_id =$scheduledMaintenanceID and services_packages.m = 0";
	        $query = mysqli_query($this->conn, $sqlCommand) or die(mysql_error());
	        $labourTotal = 0;
	        $summaryImg = 0;
	        while ($row = mysqli_fetch_array($query)) 
	        {
	            $service = new stdClass();
	            $service->nameArabic = $row['name_ar'];
	            $service->nameEnglish = $row['name_en'];
	            $service->cost = $row['parts_total'];
	            $service->labour = $row['labour_total'];
	            $services[] = $service;
	            $labourTotal += $row['labour_total'];
	        }

        }
        //$result = new stdClass();
        $result = $services;
        //$result->labourTotal = $labourTotal;
        if (!empty($result)) {
            return $result;
        } else {
            return null;
        }
    }
    

}

?>