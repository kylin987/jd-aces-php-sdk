<?php
namespace JdSdk\request;
class SecurityOrderinfoLogUploadRequest
{


	private $apiParas = array();
	
	public function getApiMethodName(){
	  return "jingdong.security.orderinfo.log.upload";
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
                                                        		                                    	                   			private $userIp;
    	                                                            
	public function setUserIp($userIp){
		$this->userIp = $userIp;
         $this->apiParas["user_ip"] = $userIp;
	}

	public function getUserIp(){
	  return $this->userIp;
	}

                        	                   			private $josAppKey;
    	                        
	public function setJosAppKey($josAppKey){
		$this->josAppKey = $josAppKey;
         $this->apiParas["josAppKey"] = $josAppKey;
	}

	public function getJosAppKey(){
	  return $this->josAppKey;
	}

                        	                   			private $jdId;
    	                                                            
	public function setJdId($jdId){
		$this->jdId = $jdId;
         $this->apiParas["jd_id"] = $jdId;
	}

	public function getJdId(){
	  return $this->jdId;
	}

                        	                   			private $deviceId;
    	                                                            
	public function setDeviceId($deviceId){
		$this->deviceId = $deviceId;
         $this->apiParas["device_id"] = $deviceId;
	}

	public function getDeviceId(){
	  return $this->deviceId;
	}

                        	                   			private $url;
    	                        
	public function setUrl($url){
		$this->url = $url;
         $this->apiParas["url"] = $url;
	}

	public function getUrl(){
	  return $this->url;
	}

                        	                   			private $appName;
    	                                                            
	public function setAppName($appName){
		$this->appName = $appName;
         $this->apiParas["app_name"] = $appName;
	}

	public function getAppName(){
	  return $this->appName;
	}

                        	                   			private $userId;
    	                                                            
	public function setUserId($userId){
		$this->userId = $userId;
         $this->apiParas["user_id"] = $userId;
	}

	public function getUserId(){
	  return $this->userId;
	}

                        	                   			private $fileMd5;
    	                                                            
	public function setFileMd5($fileMd5){
		$this->fileMd5 = $fileMd5;
         $this->apiParas["file_md5"] = $fileMd5;
	}

	public function getFileMd5(){
	  return $this->fileMd5;
	}

                                                 	                        	                                                                                                                                                                                                                                                                                                                                                                                private $receiverName;
                              public function setReceiverName($receiverName ){
                 $this->receiverName=$receiverName;
                 $this->apiParas["receiver_name"] = $receiverName;
              }

              public function getReceiverName(){
              	return $this->receiverName;
              }
                                                                                                                                                                                                                                                                                                                                                                                                               private $receiverPhone;
                              public function setReceiverPhone($receiverPhone ){
                 $this->receiverPhone=$receiverPhone;
                 $this->apiParas["receiver_phone"] = $receiverPhone;
              }

              public function getReceiverPhone(){
              	return $this->receiverPhone;
              }
                                                                                                                                                                                                                                                                                                                                                                                                               private $orderId;
                              public function setOrderId($orderId ){
                 $this->orderId=$orderId;
                 $this->apiParas["order_id"] = $orderId;
              }

              public function getOrderId(){
              	return $this->orderId;
              }
                                                                                                                                                                                                                                                                                                                                                                                                               private $receiverAddr;
                              public function setReceiverAddr($receiverAddr ){
                 $this->receiverAddr=$receiverAddr;
                 $this->apiParas["receiver_addr"] = $receiverAddr;
              }

              public function getReceiverAddr(){
              	return $this->receiverAddr;
              }
                                                                                                                                                                                                                                                                                                                       private $oaid;
                              public function setOaid($oaid ){
                 $this->oaid=$oaid;
                 $this->apiParas["oaid"] = $oaid;
              }

              public function getOaid(){
              	return $this->oaid;
              }
                                                                                                                                        	                        	                   			private $operation;
    	                        
	public function setOperation($operation){
		$this->operation = $operation;
         $this->apiParas["operation"] = $operation;
	}

	public function getOperation(){
	  return $this->operation;
	}

                        	                   			private $timestamp;
    	                        
	public function setTimestamp($timestamp){
		$this->timestamp = $timestamp;
         $this->apiParas["timestamp"] = $timestamp;
	}

	public function getTimestamp(){
	  return $this->timestamp;
	}

                            }





        
 

