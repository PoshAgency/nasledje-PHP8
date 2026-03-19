<?php
if (!function_exists("active_round")) {
    function active_round($konkurs)
    {
        if(isset($konkurs['first_round']) AND $konkurs['first_round'] != '' AND time() <= strtotime($konkurs['first_round'])){
            return 'first_round';
        }else if(isset($konkurs['second_round']) AND $konkurs['second_round'] != '' AND time() <= strtotime($konkurs['second_round'])){
            return 'second_round';
        }else{
            return 'third_round';
        }
    }
}
if (!function_exists("is_granted")) {
    function is_granted($konkurs = [], $user_id = 0)
    {
        $KonkursiAssigneeModel = model('KonkursiAssigneeModel');
        if($konkurs == []){
            return FALSE;
        }
        if($user_id == 0){
            return FALSE;
        }
        $konkurs_asignee = $KonkursiAssigneeModel->where('konkurs_id', $konkurs['id'])->where('user_id', $user_id)->first();
        if(isset($konkurs_asignee['status']) AND $konkurs_asignee['status'] == 2){
            return TRUE;
        }else{
            return FALSE;
        }
    }
}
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
                            konkursi.*, 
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
    function konkurs_izvestaji_submited($user_id = 0, $konkurs_id = 0)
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
if ( ! function_exists('srb_date')){
    function srb_date($date = '')
    {
        $dates = [
            'January'   => 'Jануар',
            'February'  => 'Фебруар',
            'March'     => 'Март',
            'April'     => 'Април',
            'May'       => 'Мај',
            'June'      => 'Jун',
            'July'      => 'Jул',
            'August'    => 'Август',
            'September' => 'Септембар',
            'October'   => 'Октобар',
            'November'  => 'Новембар',
            'December'  => 'Децембар'
        ];

        $datee = date('d.', strtotime($date));
        $datee .= ' ' . $dates[date('F', strtotime($date))] . ' ';
        $datee .= date('Y', strtotime($date));

        return $datee;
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
            $time_formated = substr(gmdate("H:i:s", $time),1);
        }
        return $time_formated;
    }
}
if (!function_exists("only_minutes")) {
    function only_minutes($time = 0)
    {
        if($time < 60){
            $time_formated = 1;
        }else if($time > 59 && $time < 3600){
            $time_formated = round($time / 60);
        }else if($time > 3599){
            $hours = $time / 3600;
            $minutes = (($time - (3600 * floor($hours))) / 60);
            $seconds = (($time - (3600 * floor($hours)) - (60 * floor($minutes))) / 60);
            $time_formated = floor($hours) . 'h ' . floor($minutes);
        }
        return $time_formated;
    }
}
if (!function_exists("rentTimeDifference")) {
    function rentTimeDifference($start){
        $diff = strtotime($start . " + 1 day") - strtotime('now');
        $fullHours   = floor($diff/(60*60));
        $fullMinutes = floor(($diff-($fullHours*60*60))/60);
        $fullSeconds = floor($diff-($fullHours*60*60)-($fullMinutes*60));

        return sprintf("%02d",$fullHours) . ":" . sprintf("%02d",$fullMinutes) . ":" . sprintf("%02d",$fullSeconds);
    }
}
if (!function_exists('create_session_nums')){
	function create_session_nums(){
        $result['broj1'] = rand(5,25);
        $result['broj2'] = rand(5,25);
        session()->set("broj1", $result['broj1']);
        session()->set("broj2", $result['broj2']);

        return $result;
	}
}
