<?php
namespace JdSdk\request;
class MiniappOrderSourceIdDecodeRequest
{


	private $apiParas = array();
	
	public function getApiMethodName(){
	  return "jingdong.miniapp.order.sourceId.decode";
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
    private  $sourceId;

    public function setSourceId($sourceId){
        $this->apiParas['sourceId'] = $sourceId;
    }
    public function getSourceId(){
        return $this->apiParas['sourceId'];
    }
}

?>