<?php
namespace JdSdk\request\domain\MiniappPrizeRiskCheck;
class GameRiskParam{

    private $params=array();

    function __construct(){
        $this->params["@type"]="com.jd.miniapp.client.model.draw.GameRiskParam";
    }
        
    private $referer;
    
    public function setReferer($referer){
        $this->params['referer'] = $referer;
    }

    public function getReferer(){
        return $this->referer;
    }
            
    private $agent;
    
    public function setAgent($agent){
        $this->params['agent'] = $agent;
    }

    public function getAgent(){
        return $this->agent;
    }
            
    private $linkId;
    
    public function setLinkId($linkId){
        $this->params['linkId'] = $linkId;
    }

    public function getLinkId(){
        return $this->linkId;
    }
            
    private $remoteIp;
    
    public function setRemoteIp($remoteIp){
        $this->params['remoteIp'] = $remoteIp;
    }

    public function getRemoteIp(){
        return $this->remoteIp;
    }
            
    private $pin;
    
    public function setPin($pin){
        $this->params['pin'] = $pin;
    }

    public function getPin(){
        return $this->pin;
    }
            
    private $appKey;
    
    public function setAppKey($appKey){
        $this->params['appKey'] = $appKey;
    }

    public function getAppKey(){
        return $this->appKey;
    }
            
    private $riskId;
    
    public function setRiskId($riskId){
        $this->params['riskId'] = $riskId;
    }

    public function getRiskId(){
        return $this->riskId;
    }
            
    private $open_id_buyer;
    
    public function setOpen_id_buyer($open_id_buyer){
        $this->params['open_id_buyer'] = $open_id_buyer;
    }

    public function getOpen_id_buyer(){
        return $this->open_id_buyer;
    }
            
    private $xid_buyer;
    
    public function setXid_buyer($xid_buyer){
        $this->params['xid_buyer'] = $xid_buyer;
    }

    public function getXid_buyer(){
        return $this->xid_buyer;
    }
    
    function getInstance(){
        return $this->params;
    }

}

?>