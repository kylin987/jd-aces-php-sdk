<?php
namespace JdSdk\request\domain\MiniappOrderAfsQueryAfsServiceId;
class QueryAfsServiceIdRequest{

    private $params=array();

    function __construct(){
        $this->params["@type"]="com.jd.miniapp.client.domain.afs.QueryAfsServiceIdRequest";
    }
        
    private $userId;
    
    public function setUserId($userId){
        $this->params['userId'] = $userId;
    }

    public function getUserId(){
        return $this->userId;
    }
            
    private $orderId;
    
    public function setOrderId($orderId){
        $this->params['orderId'] = $orderId;
    }

    public function getOrderId(){
        return $this->orderId;
    }
            
    private $appKey;
    
    public function setAppKey($appKey){
        $this->params['appKey'] = $appKey;
    }

    public function getAppKey(){
        return $this->appKey;
    }
            
    private $afsApplyId;
    
    public function setAfsApplyId($afsApplyId){
        $this->params['afsApplyId'] = $afsApplyId;
    }

    public function getAfsApplyId(){
        return $this->afsApplyId;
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