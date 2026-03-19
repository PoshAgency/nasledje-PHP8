<?php
if (!function_exists("is_konkurs_active")) {
    function is_konkurs_active($konkurs)
    {
        if(isset($konkurs['second_round']) AND $konkurs['second_round'] != '' AND strtotime($konkurs['second_round']) > time()){
            return TRUE;
        }else if(isset($konkurs['first_round']) AND $konkurs['first_round'] != '' AND strtotime($konkurs['first_round']) > time()){
            return TRUE;
        }else{
            return FALSE;
        }
    }
}
if (!function_exists("konkurs_users")) {
    function konkurs_users($konkurs_id = 0)
    {
        if($konkurs_id == 0){
            return [];
        }
        $KonkursiModel = model('KonkursiModel');
        $data['applied_users'] = $KonkursiModel->query("SELECT subscribers.*, konkursi_assignee.id as assign_id, 
                                                            konkursi_assignee.created_at as applied_date, konkursi_assignee.status as user_konkurs_status, 
                                                            konkursi_assignee.application_doc as application_doc, 
                                                            konkursi_assignee.additional_doc as additional_doc
                                                            FROM subscribers
                                                            JOIN konkursi_assignee ON subscribers.id = konkursi_assignee.user_id
                                                            WHERE konkursi_assignee.konkurs_id = " . $konkurs_id . "
                                                            ORDER BY konkursi_assignee.status DESC"
                                                        )->getResultArray();

        return $data['applied_users'];
    }
}
if (!function_exists("my_konkursi")) {
    function my_konkursi($start = 0, $limit = 0, $search_term = NULL, $order = "konkursi.sort, konkursi.created_at desc")
    {
        $KonkursiModel = model('KonkursiModel');
        $limit_size = ($limit != 0) ? " LIMIT $start, $limit" : "";
        $search = ($search_term != NULL) ? "AND konkursi.title LIKE '%$search_term%'" : "";
        $data = $KonkursiModel->query("SELECT 
                            konkursi.id, konkursi.title as konkursi_title,
                            IF(CURDATE() > IF(konkursi.second_round IS NOT NULL, konkursi.second_round, konkursi.first_round), 1, 0) as is_closed, 
                            GROUP_CONCAT(konkursi_assignee.user_id) as konkurs_users, 
                            " . (session('user_id') != NULL ? session('user_id') : 0) . " as user
                            FROM konkursi
                            LEFT JOIN subscribers ON subscribers.id = " . (session('user_id') != NULL ? session('user_id') : 0) . "
                            LEFT JOIN konkursi_assignee ON konkursi_assignee.konkurs_id = konkursi.id AND subscribers.id = konkursi_assignee.user_id
                            WHERE konkursi.deleted_at IS NULL
                            AND CURDATE() <= IF(konkursi.second_round IS NOT NULL, konkursi.second_round, konkursi.first_round)
                            GROUP BY konkursi.id
                            HAVING user IN(konkurs_users)
                            AND is_closed = 0
                            ORDER BY " . $order . "
                            " . $limit_size . "
                        ")->getResultArray();

        return $data;
    }
}
if (!function_exists("konkurs_izvestaji")) {
    function konkurs_izvestaji($user_id = 0, $konkurs_id = 0)
    {
        if($konkurs_id == 0){
            return [];
        }
        $KonkursiIzvestajiModel = model('KonkursiIzvestajiModel');
        $data['applied_users'] = $KonkursiIzvestajiModel->query("SELECT konkursi_izvestaji.*, konkursi_izvestaji.id as assign_id, 
                                                                    konkursi_izvestaji.created_at as applied_date, konkursi_izvestaji.status as user_konkurs_status
                                                                    FROM konkursi_izvestaji
                                                                    JOIN konkursi ON konkursi.id = konkursi_izvestaji.user_id
                                                                    WHERE konkursi_izvestaji.konkurs_id = " . $konkurs_id . "
                                                                    ORDER BY konkursi_izvestaji.status DESC"
                                                                )->getResultArray();

        return $data['applied_users'];
    }
}
if (!function_exists("slugify")) {
    function slugify($text = '')
    {
        // replace non letter or digits by -
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        // transliterate
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        // remove unwanted characters
        $text = preg_replace('~[^-\w]+~', '', $text);
        // trim
        $text = trim($text, '-');
        // remove duplicate -
        $text = preg_replace('~-+~', '-', $text);
        // lowercase
        $text = strtolower($text);
        if (empty($text)) {
            return 'n-a';
        }
        return $text;
    }
}
if (!function_exists("duration")) {
    function duration($time = 0)
    {
        if($time < 60){
            $time_formated = gmdate("s\"", $time);
        }else if($time > 59 && $time < 3600){
            $time_formated = gmdate("i\' s\"", $time);
        }else if($time > 3599){
            $time_formated = substr(gmdate("H\h i\'", $time),1);
        }
        return $time_formated;
    }
}
if (!function_exists("duration_standard")) {
    function duration_standard($time = 0)
    {
        if($time < 60){
            $time_formated = '00:' . gmdate("s", $time);
        }else if($time > 59 && $time < 3600){
            $time_formated = gmdate("i:s", $time);
        }else if($time > 3599){
            $time_formated = substr(gmdate("H:i", $time),1);
        }
        return $time_formated;
    }
}
if (!function_exists("duration_standard2")) {
    function duration_standard2($time = 0)
    {
        if($time < 60){
            $time_formated = '00:' . gmdate("s", $time);
        }else if($time > 59 && $time < 3600){
            $time_formated = gmdate("i:s", $time);
        }else if($time > 3599){
            $time_formated = substr(gmdate("H:i:s", $time),1);
        }
        return $time_formated;
    }
}
if (!function_exists("base64_to_jpeg")) {
    function base64_to_jpeg($base64_string, $output_file) {
        // open the output file for writing
        $ifp = fopen($output_file, 'wb');

        // split the string on commas
        // $data[ 0 ] == "data:image/png;base64"
        // $data[ 1 ] == <actual base64 string>
        $data = explode(',', $base64_string);

        // we could add validation here with ensuring count( $data ) > 1
        fwrite($ifp, base64_decode($data[1]));

        // clean up the file resource
        fclose($ifp);

        return $output_file;
    }
}
if (!function_exists("is_base64_encoded")) {
    function is_base64_encoded($data)
    {
        if (strpos($data, 'data:image/png') !== false OR strpos($data, 'data:image/jpg') !== false) {
            return TRUE;
        } else {
            return FALSE;
        }
    };
}
if (!function_exists("only_minutes")) {
    function only_minutes($time = 0)
    {
        if($time < 60){
            $time_formated = 1;
        }else if($time > 59 && $time < 3600){
            $time_formated = gmdate("i:s", $time);
        }else if($time > 3599){
            $hours = $time / 3600;
            $minutes = (($time - (3600 * round($hours))) / 60);
            $seconds = (($time - (3600 * round($hours)) - (60 * round($minutes))) / 60);
            $time_formated = round($hours) . 'h ' . round($minutes);
        }
        return $time_formated;
    }
}
if(!function_exists('check_field')) {
    function check_field($table = NULL, $field = NULL) {
        // Check if column exists in table, if not - create column
        $db = \Config\Database::connect();
        if ($db->tableExists($table)) {
            if(!$db->fieldExists($field, $table)) {
                if($db->simpleQuery("ALTER TABLE $table ADD `$field` VARCHAR(255) NOT NULL;")) {
                    $result['created'] = TRUE;
                    $result['error'] = 'No error';
                }else{
                    $result['created'] = FALSE;
                    $result['error'] = $db->error();
                }
            }else{
                $result['created'] = FALSE;
                $result['error'] = 'Field elready exists';
            }
        }else{
            $result['created'] = FALSE;
            $result['error'] = 'Table does not exist';
        }
        return $result;
    }
}
if(!function_exists('add_fields')) {
    function add_fields($table = '', $post = array())
    {
        $db = db_connect();

        $table_fields = $db->getFieldNames($table);
        $post_fields = array_keys($post);
        $new_fields = array_diff($post_fields, $table_fields);

        $error = 0;
        $errors = [];
        foreach ($new_fields as $key => $one_field) {
            $check = check_field($table, $one_field);
            if($check['created'] == FALSE){
                $errors[$one_field] = $check['error'];
                $error++;
            }
        }

        // echo '<pre>';
        // echo '<br>ERRORS    <br>';
        // print_r($errors);
        // die();
        if($error > 0){
            return FALSE;
        }else{
            return TRUE;
        }
    }
}
