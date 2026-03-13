<?php
namespace JdSdk\request;
class MiniappIsvCancelMiniAppExperVersionRequest
{


	private $apiParas = array();
	
	public function getApiMethodName(){
	  return "jingdong.miniapp.isv.cancelMiniAppExperVersion";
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

                        	}





        
 

