<?php
namespace JdSdk\request;
class MiniappOrderAfsApplyRequest
{


	private $apiParas = array();
	
	public function getApiMethodName(){
	  return "jingdong.miniapp.order.afs.apply";
	}
	
	public function getApiParas(){
        if(empty($this->apiParas)){
	        return "{}";
	    }
		return $this->apiParas;
	}
	
	public function check(){
		
	}
	
    public function putOtherTextParam($key, $value){
		$this->apiParas[$key] = $value;
		$this->$key = $value;
	}

    private $version;

    public function setVersion($version){
        $this->version = $version;
    }

    public function getVersion(){
        return $this->version;
    }
    private  $afsRequest;

    public function setAfsRequest($afsRequest){
        $this->apiParas['afsRequest'] = $afsRequest;
    }
    public function getAfsRequest(){
        return $this->apiParas['afsRequest'];
    }
}

?>