<?php

namespace App\Helpers;

use App\Setting;

class UnifonicHelper
{
      public static function sendSMS($Recipient, $Body)
      {
            $AppSid = Setting::where('id', 1)->first()->unifonic_sid;
            $str_data = "AppSid=" . $AppSid . "&Recipient=" . $Recipient . "&Body=" . $Body;

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://api.unifonic.com/rest/Messages/Send");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_HEADER, FALSE);
            curl_setopt($ch, CURLOPT_POST, TRUE);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $str_data);

            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                  "Content-Type: application/x-www-form-urlencoded"
            ));

            $response = curl_exec($ch);
            curl_close($ch);
            return $response;
      }
}
