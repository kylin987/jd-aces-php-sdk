<?php
namespace JdSdk\request;
class MiniappIsvOnlineMiniAppRelVersionRequest
{


	private $apiParas = array();
	
	public function getApiMethodName(){
	  return "jingdong.miniapp.isv.onlineMiniAppRelVersion";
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
    private  $requestVO;

    public function setRequestVO($requestVO){
        $this->apiParas['requestVO'] = $requestVO;
    }
    public function getRequestVO(){
        return $this->apiParas['requestVO'];
    }
}

?>