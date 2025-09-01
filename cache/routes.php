<?php $o = array();

// ** THIS IS AN AUTO GENERATED FILE. DO NOT EDIT MANUALLY ** 

//==================== v1 ====================

$o['v1'] = array();

//==== v1 resources/{s0} ====

$o['v1']['resources/{s0}'] = array (
    'GET' => 
    array (
        'url' => 'resources/{id}',
        'className' => 'Luracast\\Restler\\Resources',
        'path' => 'resources',
        'methodName' => 'get',
        'arguments' => 
        array (
            'id' => 0,
        ),
        'defaults' => 
        array (
            0 => '',
        ),
        'metadata' => 
        array (
            'description' => '',
            'longDescription' => '',
            'access' => 'hybrid',
            'param' => 
            array (
                0 => 
                array (
                    'type' => 'string',
                    'name' => 'id',
                    'label' => 'Id',
                    'default' => '',
                    'required' => false,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'path',
                    ),
                ),
            ),
            'throws' => 
            array (
                0 => 
                array (
                    'code' => 500,
                    'reason' => 'RestException',
                ),
            ),
            'return' => 
            array (
                'type' => 
                array (
                    0 => 'null',
                    1 => 'stdClass',
                ),
                'description' => '',
            ),
            'url' => 'GET {id}',
            'category' => 'Framework',
            'package' => 'Restler',
            'author' => 
            array (
                0 => 
                array (
                    'email' => 'arul@luracast.com',
                    'name' => 'R.Arul Kumaran',
                ),
            ),
            'copyright' => '2010 Luracast',
            'license' => 'http://www.opensource.org/licenses/lgpl-license.php LGPL',
            'link' => 
            array (
                0 => 'http://luracast.com/products/restler/',
            ),
            'version' => '3.0.0rc5',
            'scope' => 
            array (
                '*' => 'Luracast\\Restler\\',
                'String' => 'Luracast\\Restler\\Data\\String',
                'Scope' => 'Luracast\\Restler\\Scope',
                'stdClass' => 'stdClass',
            ),
            'resourcePath' => 'resources/',
            'classDescription' => 'API Class to create Swagger Spec 1.1 compatible id and operation listing',
        ),
        'accessLevel' => 1,
    ),
);

//==== v1 resources ====

$o['v1']['resources'] = array (
    'GET' => 
    array (
        'url' => 'resources',
        'className' => 'Luracast\\Restler\\Resources',
        'path' => 'resources',
        'methodName' => 'index',
        'arguments' => 
        array (
        ),
        'defaults' => 
        array (
        ),
        'metadata' => 
        array (
            'description' => '',
            'longDescription' => '',
            'access' => 'hybrid',
            'return' => 
            array (
                'type' => 'stdClass',
                'description' => '',
                'children' => 
                array (
                ),
            ),
            'category' => 'Framework',
            'package' => 'Restler',
            'author' => 
            array (
                0 => 
                array (
                    'email' => 'arul@luracast.com',
                    'name' => 'R.Arul Kumaran',
                ),
            ),
            'copyright' => '2010 Luracast',
            'license' => 'http://www.opensource.org/licenses/lgpl-license.php LGPL',
            'link' => 
            array (
                0 => 'http://luracast.com/products/restler/',
            ),
            'version' => '3.0.0rc5',
            'scope' => 
            array (
                '*' => 'Luracast\\Restler\\',
                'String' => 'Luracast\\Restler\\Data\\String',
                'Scope' => 'Luracast\\Restler\\Scope',
                'stdClass' => 'stdClass',
            ),
            'resourcePath' => 'resources/',
            'classDescription' => 'API Class to create Swagger Spec 1.1 compatible id and operation listing',
            'param' => 
            array (
            ),
        ),
        'accessLevel' => 1,
    ),
);

//==== v1 resources/index ====

$o['v1']['resources/index'] = array (
    'GET' => 
    array (
        'url' => 'resources',
        'className' => 'Luracast\\Restler\\Resources',
        'path' => 'resources',
        'methodName' => 'index',
        'arguments' => 
        array (
        ),
        'defaults' => 
        array (
        ),
        'metadata' => 
        array (
            'description' => '',
            'longDescription' => '',
            'access' => 'hybrid',
            'return' => 
            array (
                'type' => 'stdClass',
                'description' => '',
                'children' => 
                array (
                ),
            ),
            'category' => 'Framework',
            'package' => 'Restler',
            'author' => 
            array (
                0 => 
                array (
                    'email' => 'arul@luracast.com',
                    'name' => 'R.Arul Kumaran',
                ),
            ),
            'copyright' => '2010 Luracast',
            'license' => 'http://www.opensource.org/licenses/lgpl-license.php LGPL',
            'link' => 
            array (
                0 => 'http://luracast.com/products/restler/',
            ),
            'version' => '3.0.0rc5',
            'scope' => 
            array (
                '*' => 'Luracast\\Restler\\',
                'String' => 'Luracast\\Restler\\Data\\String',
                'Scope' => 'Luracast\\Restler\\Scope',
                'stdClass' => 'stdClass',
            ),
            'resourcePath' => 'resources/',
            'classDescription' => 'API Class to create Swagger Spec 1.1 compatible id and operation listing',
            'param' => 
            array (
            ),
        ),
        'accessLevel' => 1,
    ),
);

//==== v1 resources/verifyaccess ====

$o['v1']['resources/verifyaccess'] = array (
    'GET' => 
    array (
        'url' => 'resources/verifyaccess',
        'className' => 'Luracast\\Restler\\Resources',
        'path' => 'resources',
        'methodName' => 'verifyAccess',
        'arguments' => 
        array (
            'route' => 0,
        ),
        'defaults' => 
        array (
            0 => NULL,
        ),
        'metadata' => 
        array (
            'description' => 'Verifies that the requesting user is allowed to view the docs for this API',
            'longDescription' => '',
            'param' => 
            array (
                0 => 
                array (
                    'name' => 'route',
                    'type' => 'mixed',
                    'label' => 'Route',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                ),
            ),
            'return' => 
            array (
                'type' => 'boolean',
                'description' => 'True if the user should be able to view this API\'s docs',
            ),
            'category' => 'Framework',
            'package' => 'Restler',
            'author' => 
            array (
                0 => 
                array (
                    'email' => 'arul@luracast.com',
                    'name' => 'R.Arul Kumaran',
                ),
            ),
            'copyright' => '2010 Luracast',
            'license' => 'http://www.opensource.org/licenses/lgpl-license.php LGPL',
            'link' => 
            array (
                0 => 'http://luracast.com/products/restler/',
            ),
            'version' => '3.0.0rc5',
            'scope' => 
            array (
                '*' => 'Luracast\\Restler\\',
                'String' => 'Luracast\\Restler\\Data\\String',
                'Scope' => 'Luracast\\Restler\\Scope',
                'stdClass' => 'stdClass',
            ),
            'resourcePath' => 'resources/',
            'classDescription' => 'API Class to create Swagger Spec 1.1 compatible id and operation listing',
        ),
        'accessLevel' => 3,
    ),
);

//==== v1 naghi/makerslist ====

$o['v1']['naghi/makerslist'] = array (
    'GET' => 
    array (
        'url' => 'naghi/makerslist',
        'className' => 'Naghi',
        'path' => 'naghi',
        'methodName' => 'makersList',
        'arguments' => 
        array (
        ),
        'defaults' => 
        array (
        ),
        'metadata' => 
        array (
            'scope' => 
            array (
                '*' => '',
            ),
            'resourcePath' => 'naghi/',
            'param' => 
            array (
            ),
            'return' => 
            array (
                'type' => 'array',
            ),
        ),
        'accessLevel' => 0,
    ),
);

//==== v1 naghi/serieslist ====

$o['v1']['naghi/serieslist'] = array (
    'GET' => 
    array (
        'url' => 'naghi/serieslist',
        'className' => 'Naghi',
        'path' => 'naghi',
        'methodName' => 'seriesList',
        'arguments' => 
        array (
            'makerID' => 0,
        ),
        'defaults' => 
        array (
            0 => NULL,
        ),
        'metadata' => 
        array (
            'scope' => 
            array (
                '*' => '',
            ),
            'resourcePath' => 'naghi/',
            'param' => 
            array (
                0 => 
                array (
                    'name' => 'makerID',
                    'label' => 'Maker ID',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
            ),
            'return' => 
            array (
                'type' => 'array',
            ),
        ),
        'accessLevel' => 0,
    ),
);

//==== v1 naghi/modelslist ====

$o['v1']['naghi/modelslist'] = array (
    'GET' => 
    array (
        'url' => 'naghi/modelslist',
        'className' => 'Naghi',
        'path' => 'naghi',
        'methodName' => 'modelsList',
        'arguments' => 
        array (
            'seriesID' => 0,
        ),
        'defaults' => 
        array (
            0 => NULL,
        ),
        'metadata' => 
        array (
            'scope' => 
            array (
                '*' => '',
            ),
            'resourcePath' => 'naghi/',
            'param' => 
            array (
                0 => 
                array (
                    'name' => 'seriesID',
                    'label' => 'Series ID',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
            ),
            'return' => 
            array (
                'type' => 'array',
            ),
        ),
        'accessLevel' => 0,
    ),
);

//==== v1 naghi/modelyears ====

$o['v1']['naghi/modelyears'] = array (
    'GET' => 
    array (
        'url' => 'naghi/modelyears',
        'className' => 'Naghi',
        'path' => 'naghi',
        'methodName' => 'modelYears',
        'arguments' => 
        array (
            'seriesID' => 0,
            'modelNumber' => 1,
        ),
        'defaults' => 
        array (
            0 => NULL,
            1 => NULL,
        ),
        'metadata' => 
        array (
            'scope' => 
            array (
                '*' => '',
            ),
            'resourcePath' => 'naghi/',
            'param' => 
            array (
                0 => 
                array (
                    'name' => 'seriesID',
                    'label' => 'Series ID',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
                1 => 
                array (
                    'name' => 'modelNumber',
                    'label' => 'Model Number',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
            ),
            'return' => 
            array (
                'type' => 'array',
            ),
        ),
        'accessLevel' => 0,
    ),
);

//==== v1 naghi/cylinders ====

$o['v1']['naghi/cylinders'] = array (
    'GET' => 
    array (
        'url' => 'naghi/cylinders',
        'className' => 'Naghi',
        'path' => 'naghi',
        'methodName' => 'cylinders',
        'arguments' => 
        array (
            'seriesID' => 0,
            'modelNumber' => 1,
            'year' => 2,
        ),
        'defaults' => 
        array (
            0 => NULL,
            1 => NULL,
            2 => NULL,
        ),
        'metadata' => 
        array (
            'scope' => 
            array (
                '*' => '',
            ),
            'resourcePath' => 'naghi/',
            'param' => 
            array (
                0 => 
                array (
                    'name' => 'seriesID',
                    'label' => 'Series ID',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
                1 => 
                array (
                    'name' => 'modelNumber',
                    'label' => 'Model Number',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
                2 => 
                array (
                    'name' => 'year',
                    'label' => 'Year',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
            ),
            'return' => 
            array (
                'type' => 'array',
            ),
        ),
        'accessLevel' => 0,
    ),
);

//==== v1 naghi/mileagelist ====

$o['v1']['naghi/mileagelist'] = array (
    'GET' => 
    array (
        'url' => 'naghi/mileagelist',
        'className' => 'Naghi',
        'path' => 'naghi',
        'methodName' => 'mileageList',
        'arguments' => 
        array (
        ),
        'defaults' => 
        array (
        ),
        'metadata' => 
        array (
            'scope' => 
            array (
                '*' => '',
            ),
            'resourcePath' => 'naghi/',
            'param' => 
            array (
            ),
            'return' => 
            array (
                'type' => 'array',
            ),
        ),
        'accessLevel' => 0,
    ),
);

//==== v1 naghi/services ====

$o['v1']['naghi/services'] = array (
    'GET' => 
    array (
        'url' => 'naghi/services',
        'className' => 'Naghi',
        'path' => 'naghi',
        'methodName' => 'services',
        'arguments' => 
        array (
            'mileage' => 0,
        ),
        'defaults' => 
        array (
            0 => NULL,
        ),
        'metadata' => 
        array (
            'scope' => 
            array (
                '*' => '',
            ),
            'resourcePath' => 'naghi/',
            'param' => 
            array (
                0 => 
                array (
                    'name' => 'mileage',
                    'label' => 'Mileage',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
            ),
            'return' => 
            array (
                'type' => 'array',
            ),
        ),
        'accessLevel' => 0,
    ),
);

//==== v1 naghi/summary ====

$o['v1']['naghi/summary'] = array (
    'GET' => 
    array (
        'url' => 'naghi/summary',
        'className' => 'Naghi',
        'path' => 'naghi',
        'methodName' => 'summary',
        'arguments' => 
        array (
            'seriesID' => 0,
            'modelNumber' => 1,
            'modelYear' => 2,
            'cylinder' => 3,
            'scheduledMaintenanceID' => 4,
            'services_ids' => 5,
        ),
        'defaults' => 
        array (
            0 => NULL,
            1 => NULL,
            2 => NULL,
            3 => NULL,
            4 => NULL,
            5 => NULL,
        ),
        'metadata' => 
        array (
            'scope' => 
            array (
                '*' => '',
            ),
            'resourcePath' => 'naghi/',
            'param' => 
            array (
                0 => 
                array (
                    'name' => 'seriesID',
                    'label' => 'Series ID',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
                1 => 
                array (
                    'name' => 'modelNumber',
                    'label' => 'Model Number',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
                2 => 
                array (
                    'name' => 'modelYear',
                    'label' => 'Model Year',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
                3 => 
                array (
                    'name' => 'cylinder',
                    'label' => 'Cylinder',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
                4 => 
                array (
                    'name' => 'scheduledMaintenanceID',
                    'label' => 'Scheduled Maintenance ID',
                    'default' => NULL,
                    'required' => false,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
                5 => 
                array (
                    'name' => 'services_ids',
                    'label' => 'Services_ids',
                    'default' => NULL,
                    'required' => false,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
            ),
            'return' => 
            array (
                'type' => 'array',
            ),
        ),
        'accessLevel' => 0,
    ),
);

//==== v1 naghi/part ====

$o['v1']['naghi/part'] = array (
    'GET' => 
    array (
        'url' => 'naghi/part',
        'className' => 'Naghi',
        'path' => 'naghi',
        'methodName' => 'part',
        'arguments' => 
        array (
            'partNumber' => 0,
        ),
        'defaults' => 
        array (
            0 => NULL,
        ),
        'metadata' => 
        array (
            'scope' => 
            array (
                '*' => '',
            ),
            'resourcePath' => 'naghi/',
            'param' => 
            array (
                0 => 
                array (
                    'name' => 'partNumber',
                    'label' => 'Part Number',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
            ),
            'return' => 
            array (
                'type' => 'array',
            ),
        ),
        'accessLevel' => 0,
    ),
);

//==== v1 naghi/customer_info ====

$o['v1']['naghi/customer_info'] = array (
    'POST' => 
    array (
        'url' => 'naghi/customer_info',
        'className' => 'Naghi',
        'path' => 'naghi',
        'methodName' => 'postcustomer_info',
        'arguments' => 
        array (
            'f_name' => 0,
            'l_name' => 1,
            'city' => 2,
            'email' => 3,
            'phone' => 4,
            'series' => 5,
            'model' => 6,
            'year' => 7,
            'plate' => 8,
            'vin' => 9,
        ),
        'defaults' => 
        array (
            0 => NULL,
            1 => NULL,
            2 => NULL,
            3 => NULL,
            4 => NULL,
            5 => NULL,
            6 => NULL,
            7 => NULL,
            8 => NULL,
            9 => NULL,
        ),
        'metadata' => 
        array (
            'scope' => 
            array (
                '*' => '',
            ),
            'resourcePath' => 'naghi/',
            'param' => 
            array (
                0 => 
                array (
                    'name' => 'f_name',
                    'label' => 'F_name',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'body',
                    ),
                    'type' => 'string',
                ),
                1 => 
                array (
                    'name' => 'l_name',
                    'label' => 'L_name',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'body',
                    ),
                    'type' => 'string',
                ),
                2 => 
                array (
                    'name' => 'city',
                    'label' => 'City',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'body',
                    ),
                    'type' => 'string',
                ),
                3 => 
                array (
                    'name' => 'email',
                    'label' => 'Email',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'body',
                    ),
                    'type' => 'string',
                ),
                4 => 
                array (
                    'name' => 'phone',
                    'label' => 'Phone',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'body',
                    ),
                    'type' => 'string',
                ),
                5 => 
                array (
                    'name' => 'series',
                    'label' => 'Series',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'body',
                    ),
                    'type' => 'string',
                ),
                6 => 
                array (
                    'name' => 'model',
                    'label' => 'Model',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'body',
                    ),
                    'type' => 'string',
                ),
                7 => 
                array (
                    'name' => 'year',
                    'label' => 'Year',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'body',
                    ),
                    'type' => 'string',
                ),
                8 => 
                array (
                    'name' => 'plate',
                    'label' => 'Plate',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'body',
                    ),
                    'type' => 'string',
                ),
                9 => 
                array (
                    'name' => 'vin',
                    'label' => 'Vin',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'body',
                    ),
                    'type' => 'string',
                ),
            ),
            'return' => 
            array (
                'type' => 'array',
            ),
        ),
        'accessLevel' => 0,
    ),
);

//==== v1 naghi/email_summary ====

$o['v1']['naghi/email_summary'] = array (
    'GET' => 
    array (
        'url' => 'naghi/email_summary',
        'className' => 'Naghi',
        'path' => 'naghi',
        'methodName' => 'email_summary',
        'arguments' => 
        array (
            'seriesID' => 0,
            'modelNumber' => 1,
            'modelYear' => 2,
            'cylinder' => 3,
            'email' => 4,
            'scheduledMaintenanceID' => 5,
            'services_ids' => 6,
        ),
        'defaults' => 
        array (
            0 => NULL,
            1 => NULL,
            2 => NULL,
            3 => NULL,
            4 => NULL,
            5 => NULL,
            6 => NULL,
        ),
        'metadata' => 
        array (
            'scope' => 
            array (
                '*' => '',
            ),
            'resourcePath' => 'naghi/',
            'param' => 
            array (
                0 => 
                array (
                    'name' => 'seriesID',
                    'label' => 'Series ID',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
                1 => 
                array (
                    'name' => 'modelNumber',
                    'label' => 'Model Number',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
                2 => 
                array (
                    'name' => 'modelYear',
                    'label' => 'Model Year',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
                3 => 
                array (
                    'name' => 'cylinder',
                    'label' => 'Cylinder',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
                4 => 
                array (
                    'name' => 'email',
                    'label' => 'Email',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
                5 => 
                array (
                    'name' => 'scheduledMaintenanceID',
                    'label' => 'Scheduled Maintenance ID',
                    'default' => NULL,
                    'required' => false,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
                6 => 
                array (
                    'name' => 'services_ids',
                    'label' => 'Services_ids',
                    'default' => NULL,
                    'required' => false,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
            ),
            'return' => 
            array (
                'type' => 'array',
            ),
        ),
        'accessLevel' => 0,
    ),
);

//==== v1 naghi/email_parts ====

$o['v1']['naghi/email_parts'] = array (
    'GET' => 
    array (
        'url' => 'naghi/email_parts',
        'className' => 'Naghi',
        'path' => 'naghi',
        'methodName' => 'email_parts',
        'arguments' => 
        array (
            'partNumbers' => 0,
            'email' => 1,
        ),
        'defaults' => 
        array (
            0 => NULL,
            1 => NULL,
        ),
        'metadata' => 
        array (
            'scope' => 
            array (
                '*' => '',
            ),
            'resourcePath' => 'naghi/',
            'param' => 
            array (
                0 => 
                array (
                    'name' => 'partNumbers',
                    'label' => 'Part Numbers',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
                1 => 
                array (
                    'name' => 'email',
                    'label' => 'Email',
                    'default' => NULL,
                    'required' => true,
                    'children' => 
                    array (
                    ),
                    'properties' => 
                    array (
                        'from' => 'query',
                    ),
                    'type' => 'string',
                ),
            ),
            'return' => 
            array (
                'type' => 'array',
            ),
        ),
        'accessLevel' => 0,
    ),
);

//==================== apiVersionMap ====================

$o['apiVersionMap'] = array();

//==== apiVersionMap Luracast\Restler\Resources ====

$o['apiVersionMap']['Luracast\Restler\Resources'] = array (
    1 => 'Luracast\\Restler\\Resources',
);

//==== apiVersionMap Naghi ====

$o['apiVersionMap']['Naghi'] = array (
    1 => 'Naghi',
);
return $o;