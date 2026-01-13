<?php defined('BASEPATH') or exit('No direct script access allowed');


function view($string = '')
{
    return htmlentities($string, ENT_QUOTES, 'UTF-8');
}
