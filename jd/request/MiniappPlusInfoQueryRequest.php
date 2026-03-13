<?php
namespace JdSdk\request;
class MiniappPlusInfoQueryRequest
{


	private $apiParas = array();
	
	public function getApiMethodName(){
	  return "jingdong.miniapp.plus.info.query";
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
    private  $xid_buyer;

    public function setXid_buyer($xid_buyer){
        $this->apiParas['xid_buyer'] = $xid_buyer;
    }
    public function getXid_buyer(){
        return $this->apiParas['xid_buyer'];
    }
}

?>