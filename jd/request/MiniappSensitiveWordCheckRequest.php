<?php
namespace JdSdk\request;
class MiniappSensitiveWordCheckRequest
{


	private $apiParas = array();
	
	public function getApiMethodName(){
	  return "jingdong.miniapp.sensitive.word.check";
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
    private  $sensitiveWord;

    public function setSensitiveWord($sensitiveWord){
        $this->apiParas['sensitiveWord'] = $sensitiveWord;
    }
    public function getSensitiveWord(){
        return $this->apiParas['sensitiveWord'];
    }
}

?>