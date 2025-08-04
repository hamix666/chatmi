<?php
# Source by a
# About Me: https://zil.ink/gold
# Tg Pv: @Gold
# Tg Ch: @
# Copy & Rights @2024
#-----------------------------------
namespace gold;

class Zarinpal {
    
    public $apikey;
	
	function __construct($apikey){
		$this->apikey = $apikey;
	}
	
	public function PaymentRequest($amount,$callback, $desc = ""){

		$data = [
		    "merchant_id" => $this->apikey,
            "amount" => $amount,
            "callback_url" => $callback,
            "description" => $desc
        ];
        $jsonData = json_encode($data);
        $ch = curl_init('https://api.zarinpal.com/pg/v4/payment/request.json');
        curl_setopt($ch, CURLOPT_USERAGENT, 'ZarinPal Rest Api v1');
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Content-Length: ' . strlen($jsonData)
        ));
        $result = curl_exec($ch);
        $err = curl_error($ch);
        $result = json_decode($result);
        curl_close($ch);
        return $result;
		
		/*
			{
			  "data": {
				"code": 100,
				"message": "Success",
				"authority": "A0000000000000000000000000000wwOGYpd",
				"fee_type": "Merchant",
				"fee": 100
			  },
			  "errors": []
			}
			
			link: https://www.zarinpal.com/pg/StartPay/  $authority  
		*/
        
	}
	
	public function zarinpalVerify($amount,$Authority){
		
		$data = [
            'merchant_id' => $this->apikey,
            'amount' => $amount,
            'authority' => $Authority
        ];
		$curl = curl_init();
		$jsonData = json_encode($data);
        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://api.zarinpal.com/pg/v4/payment/verify.json',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => $jsonData,
          CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'Accept: application/json'
          ),
        ));
        $response = curl_exec($curl);
        $result = json_decode($response);
        curl_close($curl);
        return $result;
		
		/*
		{
		  "data": {
			"code": 100,
			"message": "Verified",
			"card_hash": "1EBE3EBEBE35C7EC0F8D6EE4F2F859107A87822CA179BC9528767EA7B5489B69",
			"card_pan": "502229******5995",
			"ref_id": 201,
			"fee_type": "Merchant",
			"fee": 0
		  },
		  "errors": []
		}
		*/
		
	}
	
}

