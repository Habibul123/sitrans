<?php defined('BASEPATH') or exit('No direct script access allowed');

function terbilang($Var)
{
    $Array = array('', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas');

    if ($Var == 0) {

        return '';
    } elseif ($Var < 12 & $Var != 0) {

        return '' . $Array[$Var];
    } elseif ($Var < 20) {

        return terbilang($Var - 10) . ' Belas ';
    } elseif ($Var < 100) {

        return terbilang($Var / 10) . ' Puluh ' . terbilang($Var % 10);
    } elseif ($Var < 200) {

        return ' Seratus ' . terbilang($Var - 100);
    } elseif ($Var < 1000) {

        return terbilang($Var / 100) . ' Ratus ' . terbilang($Var % 100);
    } elseif ($Var < 2000) {

        return ' Seribu ' . terbilang($Var - 1000);
    } elseif ($Var < 1000000) {

        return terbilang($Var / 1000) . ' Ribu ' . terbilang($Var % 1000);
    } elseif ($Var < 1000000000) {

        return terbilang($Var / 1000000) . ' Juta ' . terbilang($Var % 1000000);
    } elseif ($Var < 1000000000000) {

        return terbilang($Var / 1000000000) . ' Milyar ' . terbilang($Var % 1000000000);
    } elseif ($Var < 100000000000000) {

        return terbilang($Var / 1000000000000) . ' Trilyun ' . terbilang($Var % 1000000000000);
    } elseif ($Var <= 100000000000000) {

        return false;
    }
}
