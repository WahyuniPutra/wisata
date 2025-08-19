<?php 
class Produk 
{
    public $username;       
    public $apiKey;

    public function __construct() {
      $this->username = 'ruxotegkOrjg';
      $this->apiKey = '507a5af6-2dfa-5d6d-acb2-1b08d3f5c0e2';
    }
    public function getProduk($sku) {
        $username = $this->username;
        $apiKey = $this->apiKey;

        $data = json_encode(array( 
        'cmd' => 'prepaid',
        'username' => $username, // konstan
        'code' => $sku,
        'sign' => md5("$username$apiKey" . "pricelist")
        ));
        $header = array(
        'Content-Type: application/json',
        );
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.digiflazz.com/v1/price-list');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $result = curl_exec($ch);
        $elements    = json_decode($result,TRUE);

        


        return $elements;
    }
}
class Pulsa 
{
    public $username;       
    public $apiKey;

    public function __construct() {
      $this->username = 'ruxotegkOrjg';
      $this->apiKey = '507a5af6-2dfa-5d6d-acb2-1b08d3f5c0e2';
    }
    public function _searchArray($array,$key,$value){
        $search = $value;
        $found = array_filter($array,function($v,$k) use ($search,$key){
        return $v["$key"] == $search;
        },ARRAY_FILTER_USE_BOTH); // With latest PHP third parameter is optional.. Available Values:- ARRAY_FILTER_USE_BOTH OR ARRAY_FILTER_USE_KEY  

        return array_values($found);
    }
    public function getPulsa($brand="all") {
        $username = $this->username;
        $apiKey = $this->apiKey;

        $data = json_encode(array( 
        'cmd' => 'prepaid',
        'username' => $username, // konstan
        'sign' => md5("$username$apiKey" . "pricelist")
        ));
        $header = array(
        'Content-Type: application/json',
        );
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.digiflazz.com/v1/price-list');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $result = curl_exec($ch);
        $elements    = json_decode($result,TRUE);
        $product_active = $this->_searchArray($elements['data'],'buyer_product_status',1);
        // $keys =  print_r(array_keys($found)); 
        if($brand=="all"){
            return $this->_searchArray($product_active,'category',"Pulsa"); 
        }else{
            $aa = $this->_searchArray($product_active,'category',"Pulsa");
            return $this->_searchArray($aa,"brand",$brand); 
        }
        
        // return $this->username;  
    }
}
// class Data 
// {
//     public $username;       
//     public $apiKey;
//     public function __construct() {
//       $this->username = 'ruxotegkOrjg';
//       $this->apiKey = '507a5af6-2dfa-5d6d-acb2-1b08d3f5c0e2';
//     }
//     public function _searchArray($array,$key,$value){
//         $search = $value;
//         $found = array_filter($array,function($v,$k) use ($search,$key){
//         return $v["$key"] == $search;
//         },ARRAY_FILTER_USE_BOTH); // With latest PHP third parameter is optional.. Available Values:- ARRAY_FILTER_USE_BOTH OR ARRAY_FILTER_USE_KEY  
//         return array_values($found);
//     }
//     public function getData($brand="all") {
//         $username = $this->username;
//         $apiKey = $this->apiKey;

//         $data = json_encode(array( 
//         'cmd' => 'prepaid',
//         'username' => $username, // konstan
//         'sign' => md5("$username$apiKey" . "pricelist")
//         ));
//         $header = array(
//         'Content-Type: application/json',
//         );
//         $ch = curl_init();
//         curl_setopt($ch, CURLOPT_URL, 'https://api.digiflazz.com/v1/price-list');
//         curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
//         curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
//         curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
//         curl_setopt($ch, CURLOPT_POST, 1);
//         curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
//         $result = curl_exec($ch);
//         $elements    = json_decode($result,TRUE);
//         $product_active = $this->_searchArray($elements['data'],'buyer_product_status',1);
//         // $keys =  print_r(array_keys($found)); 
//         if($brand=="all"){
//             return $this->_searchArray($product_active,'category',"Data"); 
//         }else{
//             $aa = $this->_searchArray($product_active,'category',"Data");
//             return $this->_searchArray($aa,"brand",$brand); 
//         }
        
//         // return $this->username;  
//     }
// }
class Tlpsms 
{
    public $username;       
    public $apiKey;
    public function __construct() {
      $this->username = 'ruxotegkOrjg';
      $this->apiKey = '507a5af6-2dfa-5d6d-acb2-1b08d3f5c0e2';
    }
    public function _searchArray($array,$key,$value){
        $search = $value;
        $found = array_filter($array,function($v,$k) use ($search,$key){
        return $v["$key"] == $search;
        },ARRAY_FILTER_USE_BOTH); // With latest PHP third parameter is optional.. Available Values:- ARRAY_FILTER_USE_BOTH OR ARRAY_FILTER_USE_KEY  
        return array_values($found);
    }
    public function getTlpsms($brand="all") {
        $username = $this->username;
        $apiKey = $this->apiKey;

        $data = json_encode(array( 
        'cmd' => 'prepaid',
        'username' => $username, // konstan
        'sign' => md5("$username$apiKey" . "pricelist")
        ));
        $header = array(
        'Content-Type: application/json',
        );
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.digiflazz.com/v1/price-list');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $result = curl_exec($ch);
        $elements    = json_decode($result,TRUE);
        $product_active = $this->_searchArray($elements['data'],'buyer_product_status',1);
        // $keys =  print_r(array_keys($found)); 
        if($brand=="all"){
            return $this->_searchArray($product_active,'category',"Paket SMS & Telpon"); 
        }else{
            $aa = $this->_searchArray($product_active,'category',"Paket SMS & Telpon");
            return $this->_searchArray($aa,"brand",$brand); 
        }
        
        // return $this->username;  
    }
}
class Listrik 
{
    public $username;       
    public $apiKey;
    public function __construct() {
      $this->username = 'ruxotegkOrjg';
      $this->apiKey = '507a5af6-2dfa-5d6d-acb2-1b08d3f5c0e2';
    }
    public function _searchArray($array,$key,$value){
        $search = $value;
        $found = array_filter($array,function($v,$k) use ($search,$key){
        return $v["$key"] == $search;
        },ARRAY_FILTER_USE_BOTH); // With latest PHP third parameter is optional.. Available Values:- ARRAY_FILTER_USE_BOTH OR ARRAY_FILTER_USE_KEY  
        return array_values($found);
    }
    public function getListrik() {
        $username = $this->username;
        $apiKey = $this->apiKey;

        $data = json_encode(array( 
        'cmd' => 'prepaid',
        'username' => $username, // konstan
        'sign' => md5("$username$apiKey" . "pricelist")
        ));
        $header = array(
        'Content-Type: application/json',
        );
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.digiflazz.com/v1/price-list');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $result = curl_exec($ch);
        $elements    = json_decode($result,TRUE);
        $product_active = $this->_searchArray($elements['data'],'buyer_product_status',1);
        // $keys =  print_r(array_keys($found)); 
        // if($brand=="all"){
        //     return $this->_searchArray($product_active,'category',"PLN"); 
        // }else{
            return $this->_searchArray($product_active,'category',"PLN");
            // return $this->_searchArray($aa,"brand",$brand); 
        // }
        
        // return $this->username;  
    }
    public function getNameListrik($dpl) {
      
        $token = "";
        $codeAlphabet= "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $codeAlphabet.= "0123456789";
        $alp = strlen($codeAlphabet) - 1;
        for ($i=0; $i < 8; $i++) {
            $token .= $codeAlphabet[mt_rand(0, $alp)];
        }
        $ref_id = date("Ymd").$token;

        // // $apiKey = $this->apiKey;
        $username = "ruxotegkOrjg";
        $apiKey = "507a5af6-2dfa-5d6d-acb2-1b08d3f5c0e2";

        $sign = md5($username.$apiKey . $ref_id);
        $data = json_encode(array(
            'username' => $username, // konstan
            "buyer_sku_code"=> "CKPLN",
            "customer_no"=> $dpl,
            "ref_id"=> $ref_id,
            'sign' => md5($username.$apiKey . "$ref_id")
        ));
            
        $header = array(
        'Content-Type: application/json',
        );
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.digiflazz.com/v1/transaction');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $result = curl_exec($ch);
        $d=json_decode($result,TRUE)['data'];
        // return $d['sn'];
        return $d;
        // return true;
    }
}
class TagihanListrik 
{
    public $username;       
    public $apiKey;
    public function __construct() {
      $this->username = 'ruxotegkOrjg';
      $this->apiKey = '507a5af6-2dfa-5d6d-acb2-1b08d3f5c0e2';
    }
    public function getTagihanListrik($dpl,$ref_id) {
        $username = "ruxotegkOrjg";
        $apiKey = "507a5af6-2dfa-5d6d-acb2-1b08d3f5c0e2";
        // $apiKey = "dev-2c1e28d0-6bf9-11ee-a2b8-23192f7c1781";
        $sign = md5($username.$apiKey . $ref_id);
        $data = json_encode(array( 
            'commands' => 'inq-pasca',
            'username' => $username, // konstan
            // 'username' => "username",
            "buyer_sku_code"=> "PLNPASCA",
            "customer_no"=> $dpl,
            "ref_id"=> $ref_id,
            // "testing"=> true,
            'sign' => $sign
            // 'sign' => "740b00a1b8784e028cc8078edf66d12b"
        ));


        $header = array(
        'Content-Type: application/json',
        );
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.digiflazz.com/v1/transaction');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $result = curl_exec($ch);
        
        // print_r($result);

        // print_r($result);
        $d=json_decode($result,TRUE)['data'];
        return $d;

    }
}