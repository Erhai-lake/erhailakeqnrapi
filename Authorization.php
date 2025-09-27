<?php
error_reporting(0);

function Authorization($RequestMethod, $RequestMethodDemand, $Authorization, $Users)
{
    if ($RequestMethod != $RequestMethodDemand) {
        return false;
    } else {
        if (!isset($Authorization) || empty($Authorization)) {
            return false;
        } else {
            if (strpos($Authorization, 'Basic ') === 0) {
                $Authorization = substr($Authorization, 6);
                $Authorization = base64_decode($Authorization);
                $Authorization = urldecode($Authorization);
                $Parts = explode("||", $Authorization);
                if (count($Parts) !== 3) {
                    return false;
                } else {
                    $Time1 = (int)$Parts[0] / 1000;
                    $Time2 = (int)$Parts[2] / 1000;
                    $Time3 =  time();
                    $Difference1 = $Time3 - $Time1;
                    $Difference2 = $Time3 - $Time2;
                    if ($Difference1 >= 3 || $Difference2 >= 86400) {
                        return false;
                    } else {
                        if ($Users) {
                            if (in_array('admin', explode(',', $Parts[1]))) {
                                return true;
                            } else {
                                return false;
                            }
                        } else {
                            return true;
                        }
                    }
                }
            } else {
                return false;
            }
        }
    }
}
