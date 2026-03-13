<?php
namespace JdSdk\request;
class MiniappIsvCommitMiniAppDevVersionRequest
{


	private $apiParas = array();
	
	public function getApiMethodName(){
	  return "jingdong.miniapp.isv.commitMiniAppDevVersion";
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
                                                        		                                    	                   			private $IsvAppId;
    	                        
	public function setIsvAppId($IsvAppId){
		$this->IsvAppId = $IsvAppId;
         $this->apiParas["IsvAppId"] = $IsvAppId;
	}

	public function getIsvAppId(){
	  return $this->IsvAppId;
	}

                        	                   			private $appId;
    	                        
	public function setAppId($appId){
		$this->appId = $appId;
         $this->apiParas["appId"] = $appId;
	}

	public function getAppId(){
	  return $this->appId;
	}

                        	                   			private $packageId;
    	                        
	public function setPackageId($packageId){
		$this->packageId = $packageId;
         $this->apiParas["packageId"] = $packageId;
	}

	public function getPackageId(){
	  return $this->packageId;
	}

                        	                   			private $description;
    	                        
	public function setDescription($description){
		$this->description = $description;
         $this->apiParas["description"] = $description;
	}

	public function getDescription(){
	  return $this->description;
	}

                        	                   			private $versionName;
    	                        
	public function setVersionName($versionName){
		$this->versionName = $versionName;
         $this->apiParas["versionName"] = $versionName;
	}

	public function getVersionName(){
	  return $this->versionName;
	}

                            }





        
 

