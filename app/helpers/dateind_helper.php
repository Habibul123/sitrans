<?php defined('BASEPATH') or exit('No direct script access allowed');


function dateind($Var)
{
    if ($Var == 'Jan' or $Var == 1 or $Var == '01') {

        $Var = 'Januari';

        return $Var;
    } elseif ($Var == 'Feb' or $Var == 2 or $Var == '02') {

        $Var = 'Februari';

        return $Var;
    } elseif ($Var == 'Mar' or $Var == 3 or $Var == '03') {

        $Var = 'Maret';

        return $Var;
    } elseif ($Var == 'Apr' or $Var == 4 or $Var == '04') {

        $Var = 'April';

        return $Var;
    } elseif ($Var == 'May' or $Var == 5 or $Var == '05') {

        $Var = 'Mei';

        return $Var;
    } elseif ($Var == 'Jun' or $Var == 6 or $Var == '06') {

        $Var = 'Juni';

        return $Var;
    } elseif ($Var == 'Jul' or $Var == 7 or $Var == '07') {

        $Var = 'Juli';

        return $Var;
    } elseif ($Var == 'Aug' or $Var == 8 or $Var == '08') {

        $Var = 'Agustus';

        return $Var;
    } elseif ($Var == 'Sep' or $Var == 9 or $Var == '09') {

        $Var = 'September';

        return $Var;
    } elseif ($Var == 'Oct' or $Var == 10) {

        $Var = 'Oktober';

        return $Var;
    } elseif ($Var == 'Nov' or $Var == 11) {

        $Var = 'November';

        return $Var;
    } elseif ($Var == 'Dec' or $Var == 12) {

        $Var = 'Desember';

        return $Var;
    } else {

        $Var = 'Januari';

        return $Var;
    }
}
