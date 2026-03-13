<?php
namespace JdSdk\request;
class MiniappIsvCreatedMiniAppExperVersionRequest
{


	private $apiParas = array();
	
	public function getApiMethodName(){
	  return "jingdong.miniapp.isv.createdMiniAppExperVersion";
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
                                    	                   			private $miniAppId;
    	                        
	public function setMiniAppId($miniAppId){
		$this->miniAppId = $miniAppId;
         $this->apiParas["miniAppId"] = $miniAppId;
	}

	public function getMiniAppId(){
	  return $this->miniAppId;
	}

                        	                   			private $devId;
    	                        
	public function setDevId($devId){
		$this->devId = $devId;
         $this->apiParas["devId"] = $devId;
	}

	public function getDevId(){
	  return $this->devId;
	}

                        	}





        
 

