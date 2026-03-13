<?php
namespace JdSdk\request;
class MiniappQrcodeImageCreateRequest
{


	private $apiParas = array();
	
	public function getApiMethodName(){
	  return "jingdong.miniapp.qrcode.image.create";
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
    private  $qrcodeReq;

    public function setQrcodeReq($qrcodeReq){
        $this->apiParas['qrcodeReq'] = $qrcodeReq;
    }
    public function getQrcodeReq(){
        return $this->apiParas['qrcodeReq'];
    }
}

?>