<?php
namespace JdSdk\request\domain\MiniappOrderAfsApply;
class Sku{

    private $params=array();

    function __construct(){
        $this->params["@type"]="com.jd.miniapp.client.domain.MiniAppSkuInfo";
    }
        
    private $sku;
    
    public function setSku($sku){
        $this->params['sku'] = $sku;
    }

    public function getSku(){
        return $this->sku;
    }
            
    private $quantity;
    
    public function setQuantity($quantity){
        $this->params['quantity'] = $quantity;
    }

    public function getQuantity(){
        return $this->quantity;
    }
    
    function getInstance(){
        return $this->params;
    }

}

?>