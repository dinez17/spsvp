<?php
$page_id = 999;
include("../controller_db/controller_db.php");
include '../check_token.php';

switch ($_POST['rcquerytype']) {
    case 'insert':
       $rc_code = $_POST['rc_code'];
$rc_type = $_POST['rc_type'];
$rc_c_id = $_POST['rc_c_id'];
$f_min_1 = $_POST['f_min_1'];
$f_min_2 = $_POST['f_min_2'];
$f_min_3 = $_POST['f_min_3'];
$f_min_4 = $_POST['f_min_4'];
$f_min_5 = $_POST['f_min_5'];
$f_min_6 = $_POST['f_min_6'];
$f_min_7 = $_POST['f_min_7'];
$f_min_8 = $_POST['f_min_8'];
$f_min_9 = $_POST['f_min_9'];
$f_min_10 = $_POST['f_min_10'];
$f_min_11 = $_POST['f_min_11'];
$f_min_12 = $_POST['f_min_12'];
$f_min_13 = $_POST['f_min_13'];
$f_min_14 = $_POST['f_min_14'];
$f_min_15 = $_POST['f_min_15'];
$f_max_1 = $_POST['f_max_1'];
$f_max_2 = $_POST['f_max_2'];
$f_max_3 = $_POST['f_max_3'];
$f_max_4 = $_POST['f_max_4'];
$f_max_5 = $_POST['f_max_5'];
$f_max_6 = $_POST['f_max_6'];
$f_max_7 = $_POST['f_max_7'];
$f_max_8 = $_POST['f_max_8'];
$f_max_9 = $_POST['f_max_9'];
$f_max_10 = $_POST['f_max_10'];
$f_max_11 = $_POST['f_max_11'];
$f_max_12 = $_POST['f_max_12'];
$f_max_13 = $_POST['f_max_13'];
$f_max_14 = $_POST['f_max_14'];
$f_max_15 = $_POST['f_max_15'];
$snf_min_1 = $_POST['snf_min_1'];
$snf_min_2 = $_POST['snf_min_2'];
$snf_min_3 = $_POST['snf_min_3'];
$snf_min_4 = $_POST['snf_min_4'];
$snf_min_5 = $_POST['snf_min_5'];
$snf_min_6 = $_POST['snf_min_6'];
$snf_min_7 = $_POST['snf_min_7'];
$snf_min_8 = $_POST['snf_min_8'];
$snf_min_9 = $_POST['snf_min_9'];
$snf_min_10 = $_POST['snf_min_10'];
$snf_min_11 = $_POST['snf_min_11'];
$snf_min_12 = $_POST['snf_min_12'];
$snf_min_13 = $_POST['snf_min_13'];
$snf_min_14 = $_POST['snf_min_14'];
$snf_min_15 = $_POST['snf_min_15'];
$snf_max_1 = $_POST['snf_max_1'];
$snf_max_2 = $_POST['snf_max_2'];
$snf_max_3 = $_POST['snf_max_3'];
$snf_max_4 = $_POST['snf_max_4'];
$snf_max_5 = $_POST['snf_max_5'];
$snf_max_6 = $_POST['snf_max_6'];
$snf_max_7 = $_POST['snf_max_7'];
$snf_max_8 = $_POST['snf_max_8'];
$snf_max_9 = $_POST['snf_max_9'];
$snf_max_10 = $_POST['snf_max_10'];
$snf_max_11 = $_POST['snf_max_11'];
$snf_max_12 = $_POST['snf_max_12'];
$snf_max_13 = $_POST['snf_max_13'];
$snf_max_14 = $_POST['snf_max_14'];
$snf_max_15 = $_POST['snf_max_15'];
$rc_rate_1 = $_POST['rc_rate_1'];
$rc_rate_2 = $_POST['rc_rate_2'];
$rc_rate_3 = $_POST['rc_rate_3'];
$rc_rate_4 = $_POST['rc_rate_4'];
$rc_rate_5 = $_POST['rc_rate_5'];
$rc_rate_6 = $_POST['rc_rate_6'];
$rc_rate_7 = $_POST['rc_rate_7'];
$rc_rate_8 = $_POST['rc_rate_8'];
$rc_rate_9 = $_POST['rc_rate_9'];
$rc_rate_10 = $_POST['rc_rate_10'];
$rc_rate_11 = $_POST['rc_rate_11'];
$rc_rate_12 = $_POST['rc_rate_12'];
$rc_rate_13 = $_POST['rc_rate_13'];
$rc_rate_14 = $_POST['rc_rate_14'];
$rc_rate_15 = $_POST['rc_rate_15'];
$ts_min_1 = $_POST['ts_min_1'];
$ts_min_2 = $_POST['ts_min_2'];
$ts_min_3 = $_POST['ts_min_3'];
$ts_min_4 = $_POST['ts_min_4'];
$ts_min_5 = $_POST['ts_min_5'];
$ts_min_6 = $_POST['ts_min_6'];
$ts_min_7 = $_POST['ts_min_7'];
$ts_min_8 = $_POST['ts_min_8'];
$ts_min_9 = $_POST['ts_min_9'];
$ts_min_10 = $_POST['ts_min_10'];
$ts_min_11 = $_POST['ts_min_11'];
$ts_min_12 = $_POST['ts_min_12'];
$ts_min_13 = $_POST['ts_min_13'];
$ts_min_14 = $_POST['ts_min_14'];
$ts_min_15 = $_POST['ts_min_15'];
$ts_max_1 = $_POST['ts_max_1'];
$ts_max_2 = $_POST['ts_max_2'];
$ts_max_3 = $_POST['ts_max_3'];
$ts_max_4 = $_POST['ts_max_4'];
$ts_max_5 = $_POST['ts_max_5'];
$ts_max_6 = $_POST['ts_max_6'];
$ts_max_7 = $_POST['ts_max_7'];
$ts_max_8 = $_POST['ts_max_8'];
$ts_max_9 = $_POST['ts_max_9'];
$ts_max_10 = $_POST['ts_max_10'];
$ts_max_11 = $_POST['ts_max_11'];
$ts_max_12 = $_POST['ts_max_12'];
$ts_max_13 = $_POST['ts_max_13'];
$ts_max_14 = $_POST['ts_max_14'];
$ts_max_15 = $_POST['ts_max_15'];
$bm_rate = $_POST['bm_rate'];
$sm_rate = $_POST['sm_rate'];
$cm_inc = $_POST['cm_inc'];
$bm_inc = $_POST['bm_inc'];

$rc_insert = "INSERT INTO center_ratechart_details
            (rc_code
            ,rc_type
            ,rc_date
            ,fat_min1
,fat_min2
,fat_min3
,fat_min4
,fat_min5
,fat_min6
,fat_min7
,fat_min8
,fat_min9
,fat_min10
,fat_min11
,fat_min12
,fat_min13
,fat_min14
,fat_min15
,fat_max1
,fat_max2
,fat_max3
,fat_max4
,fat_max5
,fat_max6
,fat_max7
,fat_max8
,fat_max9
,fat_max10
,fat_max11
,fat_max12
,fat_max13
,fat_max14
,fat_max15
,snf_min1
,snf_min2
,snf_min3
,snf_min4
,snf_min5
,snf_min6
,snf_min7
,snf_min8
,snf_min9
,snf_min10
,snf_min11
,snf_min12
,snf_min13
,snf_min14
,snf_min15
,snf_max1
,snf_max2
,snf_max3
,snf_max4
,snf_max5
,snf_max6
,snf_max7
,snf_max8
,snf_max9
,snf_max10
,snf_max11
,snf_max12
,snf_max13
,snf_max14
,snf_max15
,rate1
,rate2
,rate3
,rate4
,rate5
,rate6
,rate7
,rate8
,rate9
,rate10
,rate11
,rate12
,rate13
,rate14
,rate15
,ts_min1
,ts_min2
,ts_min3
,ts_min4
,ts_min5
,ts_min6
,ts_min7
,ts_min8
,ts_min9
,ts_min10
,ts_min11
,ts_min12
,ts_min13
,ts_min14
,ts_min15
,ts_max1
,ts_max2
,ts_max3
,ts_max4
,ts_max5
,ts_max6
,ts_max7
,ts_max8
,ts_max9
,ts_max10
,ts_max11
,ts_max12
,ts_max13
,ts_max14
,ts_max15
            ,bm_rate
            ,sm_rate
            ,cm_inc
            ,bm_inc
           ,rc_center_code
           ,rc_comp_code
           )
     VALUES
           (
           '$rc_code',
            $rc_type,
            '$today_date',
            '$f_min_1',
'$f_min_2',
'$f_min_3',
'$f_min_4',
'$f_min_5',
'$f_min_6',
'$f_min_7',
'$f_min_8',
'$f_min_9',
'$f_min_10',
'$f_min_11',
'$f_min_12',
'$f_min_13',
'$f_min_14',
'$f_min_15',
'$f_max_1',
'$f_max_2',
'$f_max_3',
'$f_max_4',
'$f_max_5',
'$f_max_6',
'$f_max_7',
'$f_max_8',
'$f_max_9',
'$f_max_10',
'$f_max_11',
'$f_max_12',
'$f_max_13',
'$f_max_14',
'$f_max_15',
'$snf_min_1',
'$snf_min_2',
'$snf_min_3',
'$snf_min_4',
'$snf_min_5',
'$snf_min_6',
'$snf_min_7',
'$snf_min_8',
'$snf_min_9',
'$snf_min_10',
'$snf_min_11',
'$snf_min_12',
'$snf_min_13',
'$snf_min_14',
'$snf_min_15',
'$snf_max_1',
'$snf_max_2',
'$snf_max_3',
'$snf_max_4',
'$snf_max_5',
'$snf_max_6',
'$snf_max_7',
'$snf_max_8',
'$snf_max_9',
'$snf_max_10',
'$snf_max_11',
'$snf_max_12',
'$snf_max_13',
'$snf_max_14',
'$snf_max_15',
'$rc_rate_1',
'$rc_rate_2',
'$rc_rate_3',
'$rc_rate_4',
'$rc_rate_5',
'$rc_rate_6',
'$rc_rate_7',
'$rc_rate_8',
'$rc_rate_9',
'$rc_rate_10',
'$rc_rate_11',
'$rc_rate_12',
'$rc_rate_13',
'$rc_rate_14',
'$rc_rate_15',
'$ts_min_1',
'$ts_min_2',
'$ts_min_3',
'$ts_min_4',
'$ts_min_5',
'$ts_min_6',
'$ts_min_7',
'$ts_min_8',
'$ts_min_9',
'$ts_min_10',
'$ts_min_11',
'$ts_min_12',
'$ts_min_13',
'$ts_min_14',
'$ts_min_15',
'$ts_max_1',
'$ts_max_2',
'$ts_max_3',
'$ts_max_4',
'$ts_max_5',
'$ts_max_6',
'$ts_max_7',
'$ts_max_8',
'$ts_max_9',
'$ts_max_10',
'$ts_max_11',
'$ts_max_12',
'$ts_max_13',
'$ts_max_14',
'$ts_max_15',
            '$bm_rate',
            '$sm_rate',
            '$cm_inc',
            '$bm_inc',
            $rc_c_id,
            ".$_SESSION['mp_usercomp'].")";

$rc_insert_result = $mysqli->query($rc_insert);

        break;
        case 'set_default':
            $e_rc_id = $_POST['e_rc_id'];
            $e_rc_c_id = $_POST['e_rc_c_id'];

            $rc_update = "UPDATE center_ratechart_details SET rc_default = 0";
$rc_update_result = $mysqli->query($rc_update);
$rc_update1 = "UPDATE center_ratechart_details SET rc_default = 1 WHERE rc_id =$e_rc_id AND rc_center_code = $e_rc_c_id AND rc_comp_code =".$_SESSION['mp_usercomp'];
$rc_update_result1 = $mysqli->query($rc_update1);

        break;
    
}

?>