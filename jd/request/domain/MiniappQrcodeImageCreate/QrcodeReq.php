<?php
namespace JdSdk\request\domain\MiniappQrcodeImageCreate;
class QrcodeReq{

    private $params=array();

    function __construct(){
        $this->params["@type"]="com.jd.miniapp.console.qrcode.QRCodeReq";
    }
        
    private $param;
    
    public function setParam($param){
        $this->params['param'] = $param;
    }

    public function getParam(){
        return $this->param;
    }
            
    private $appKey;
    
    public function setAppKey($appKey){
        $this->params['appKey'] = $appKey;
    }

    public function getAppKey(){
        return $this->appKey;
    }
            
    private $length;
    
    public function setLength($length){
        $this->params['length'] = $length;
    }

    public function getLength(){
        return $this->length;
    }
            
    private $pagePath;
    
    public function setPagePath($pagePath){
        $this->params['pagePath'] = $pagePath;
    }

    public function getPagePath(){
        return $this->pagePath;
    }
    
    function getInstance(){
        return $this->params;
    }

}

?>