<?php
namespace JdSdk\request\domain\MiniappIsvOnlineMiniAppRelVersion;
class RequestVO{

    private $params=array();

    function __construct(){
        $this->params["@type"]="com.jd.miniapp.console.isv.OnlineMiniAppVersionVO";
    }
        
    private $IsvAppId;
    
    public function setIsvAppId($IsvAppId){
        $this->params['IsvAppId'] = $IsvAppId;
    }

    public function getIsvAppId(){
        return $this->IsvAppId;
    }
            
    private $appId;
    
    public function setAppId($appId){
        $this->params['appId'] = $appId;
    }

    public function getAppId(){
        return $this->appId;
    }
    
    function getInstance(){
        return $this->params;
    }

}

?>