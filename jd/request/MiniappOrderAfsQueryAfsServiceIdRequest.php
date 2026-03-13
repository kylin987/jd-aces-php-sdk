<?php
namespace JdSdk\request;
class MiniappOrderAfsQueryAfsServiceIdRequest
{


	private $apiParas = array();
	
	public function getApiMethodName(){
	  return "jingdong.miniapp.order.afs.queryAfsServiceId";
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
    private  $queryAfsServiceIdRequest;

    public function setQueryAfsServiceIdRequest($queryAfsServiceIdRequest){
        $this->apiParas['queryAfsServiceIdRequest'] = $queryAfsServiceIdRequest;
    }
    public function getQueryAfsServiceIdRequest(){
        return $this->apiParas['queryAfsServiceIdRequest'];
    }
}

?>