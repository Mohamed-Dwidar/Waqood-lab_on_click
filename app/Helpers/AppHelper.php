<?php

namespace App\Helpers;

class AppHelper
{
      public static function reFormatValidationErr($validation_obj)
      {
            $response = [];
            $arr_errors = $validation_obj->toArray();
            if (count($arr_errors) > 0) {
                  foreach ($arr_errors as $errs) {
                        foreach ($errs as $one_err_msg) {
                              $response[] = $one_err_msg;
                        }
                  }
            }
            return ['errors' => $response];
      }
}
