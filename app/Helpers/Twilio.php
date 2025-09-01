<?php

namespace App\Helpers;

// Get the PHP helper library from twilio.com/docs/php/install
use Twilio\Jwt\AccessToken;
use Twilio\Jwt\Grants\VideoGrant;
use Twilio\Jwt\Grants\ChatGrant;
use Twilio\Rest\Client;

class Twilio
{
    public static function genToken($roomName = '', $identity = '')
    {
        // Required for all Twilio access tokens
        $twilioAccountSid =  config('app.twilio')['TWILIO_ACCOUNT_SID'];          //AC49dc85b1ad5b968c90a46f7cb4f8c3ba
        $twilioApiKey = config('app.twilio')['TWILIO_AUTH_TOKEN'];              //SKb3a40d94d06314f795b9f1c1c62fffdf
        $twilioApiSecret = config('app.twilio')['TWILIO_SECRET'];           //C3E9xcOJilHGUxIEpNT2aSZZDAKTqd1y

        // $configurationProfileSid = Configure::read('conf_profile_sid');   //VSb4f3f849d66e16dbaaadb663939ad8f7
        //        $identity = "john_doe";
        // Create access token, which we will serialize and send to the client
        $token = new AccessToken($twilioAccountSid, $twilioApiKey, $twilioApiSecret, 3600, $identity);
        $videoGrant = new VideoGrant();
        $videoGrant->setRoom($roomName);
        //$grant->setConfigurationProfileSid($configurationProfileSid);
        $token->addGrant($videoGrant);
        return $token->toJWT();
    }

    public static function genChatToken($identity = '')
    {
        // Required for all Twilio access tokens
        $twilioAccountSid = Configure::read('twilio_sid');          //AC49dc85b1ad5b968c90a46f7cb4f8c3ba
        $twilioApiKey = Configure::read('twilio_key');              //SKb3a40d94d06314f795b9f1c1c62fffdf
        $twilioApiSecret = Configure::read('twilio_secret');           //C3E9xcOJilHGUxIEpNT2aSZZDAKTqd1y

        $twilioChatServicetSid =  Configure::read('twilio_chat_sid');        //IS4e9a78fea08849b68a9616b06a1dd41a 
        // Create access token, which we will serialize and send to the client
        $token = new AccessToken($twilioAccountSid, $twilioApiKey, $twilioApiSecret, 3600, $identity);
        $token->setIdentity($identity);

        $chatGrant = new ChatGrant();
        $chatGrant->setServiceSid($twilioChatServicetSid);
        $token->addGrant($chatGrant);

        return $token->toJWT();
    }


    public static function genChatHistory($channel_unique_name = '')
    {
        // Required for all Twilio access tokens
        $TWILIO_ACCOUNT_SID =  config('app.twilio')['TWILIO_ACCOUNT_SID'];          //AC49dc85b1ad5b968c90a46f7cb4f8c3ba
        $TWILIO_AUTH_TOKEN = config('app.twilio')['TWILIO_AUTH_TOKEN'];              //SKb3a40d94d06314f795b9f1c1c62fffdf
        $TWILIO_CHAT_SERVICE_SID = config('app.twilio')['TWILIO_CHAT_SERVICE_SID'];

        $twilio = new Client($TWILIO_ACCOUNT_SID, $TWILIO_AUTH_TOKEN);

        $messages = $twilio->chat->v2->services($TWILIO_CHAT_SERVICE_SID)
            ->channels($channel_unique_name);

        $arr_messages = [];
        if (!empty($messages)) {
            $messages = $messages->messages->read(array(), 20);
            foreach ($messages as $record) {
                $msg_arr = $record->toArray();
                $msg_arr['media_url'] = [];
                if ($record->type === 'media') {
                    ///get media info
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, 'https://mcs.us1.twilio.com/v1/Services/' . $TWILIO_CHAT_SERVICE_SID . '/Media/' . $record->media['sid']);
                    curl_setopt($ch, CURLOPT_USERPWD, $TWILIO_ACCOUNT_SID . ":" . $TWILIO_AUTH_TOKEN);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json', 'Content-Type: application/json']);
                    curl_setopt($ch, CURLOPT_HEADER, 0);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $response = curl_exec($ch);
                    curl_close($ch);
                    $arr_media = json_decode($response, false);
                    ///////
                    $msg_arr['media_url'] = $arr_media->links->content_direct_temporary ;
                }
                $arr_messages[] = $msg_arr;
            }
        }
        return $arr_messages;
    }
}
