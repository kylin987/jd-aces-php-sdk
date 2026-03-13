<?php
namespace JdSdk\request;
class MiniappOrderAfsQueryRequest
{


	private $apiParas = array();
	
	public function getApiMethodName(){
	  return "jingdong.miniapp.order.afs.query";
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
    private  $queryAfsDetailRequest;

    public function setQueryAfsDetailRequest($queryAfsDetailRequest){
        $this->apiParas['queryAfsDetailRequest'] = $queryAfsDetailRequest;
    }
    public function getQueryAfsDetailRequest(){
        return $this->apiParas['queryAfsDetailRequest'];
    }
}

?>