<?php
namespace JdSdk\request;
class SubmitMultiSkuOrderRequest
{


	private $apiParas = array();
	
	public function getApiMethodName(){
	  return "jingdong.submitMultiSkuOrder";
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
                                                        		                                                             	                        	                                                                                                                                                                                                                                                                                                               private $amount;
                              public function setAmount($amount ){
                 $this->amount=$amount;
                 $this->apiParas["amount"] = $amount;
              }

              public function getAmount(){
              	return $this->amount;
              }
                                                                                                                                                                                                                                                                                                                                              private $quantity;
                              public function setQuantity($quantity ){
                 $this->quantity=$quantity;
                 $this->apiParas["quantity"] = $quantity;
              }

              public function getQuantity(){
              	return $this->quantity;
              }
                                                                                                                                                                                                                                                                                                                                              private $sku;
                              public function setSku($sku ){
                 $this->sku=$sku;
                 $this->apiParas["sku"] = $sku;
              }

              public function getSku(){
              	return $this->sku;
              }
                                                                                                                                        	                   			private $callBackUrl;
    	                        
	public function setCallBackUrl($callBackUrl){
		$this->callBackUrl = $callBackUrl;
         $this->apiParas["callBackUrl"] = $callBackUrl;
	}

	public function getCallBackUrl(){
	  return $this->callBackUrl;
	}

                        	                   			private $trackerId;
    	                        
	public function setTrackerId($trackerId){
		$this->trackerId = $trackerId;
         $this->apiParas["trackerId"] = $trackerId;
	}

	public function getTrackerId(){
	  return $this->trackerId;
	}

                        	                   			private $totalFee;
    	                        
	public function setTotalFee($totalFee){
		$this->totalFee = $totalFee;
         $this->apiParas["totalFee"] = $totalFee;
	}

	public function getTotalFee(){
	  return $this->totalFee;
	}

                        	                   			private $userpin;
    	                        
	public function setUserpin($userpin){
		$this->userpin = $userpin;
         $this->apiParas["userpin"] = $userpin;
	}

	public function getUserpin(){
	  return $this->userpin;
	}

                        	                        	                   			private $businessType;
    	                        
	public function setBusinessType($businessType){
		$this->businessType = $businessType;
         $this->apiParas["businessType"] = $businessType;
	}

	public function getBusinessType(){
	  return $this->businessType;
	}

                        	                   			private $giftGivingReceiverChooseAddress;
    	                        
	public function setGiftGivingReceiverChooseAddress($giftGivingReceiverChooseAddress){
		$this->giftGivingReceiverChooseAddress = $giftGivingReceiverChooseAddress;
         $this->apiParas["giftGivingReceiverChooseAddress"] = $giftGivingReceiverChooseAddress;
	}

	public function getGiftGivingReceiverChooseAddress(){
	  return $this->giftGivingReceiverChooseAddress;
	}

                                            		                                    	                   			private $id;
    	                        
	public function setId($id){
		$this->id = $id;
         $this->apiParas["id"] = $id;
	}

	public function getId(){
	  return $this->id;
	}

                                                    	                   			private $onlineFee;
    	                        
	public function setOnlineFee($onlineFee){
		$this->onlineFee = $onlineFee;
         $this->apiParas["onlineFee"] = $onlineFee;
	}

	public function getOnlineFee(){
	  return $this->onlineFee;
	}

                        	                   			private $couponOrgType;
    	                        
	public function setCouponOrgType($couponOrgType){
		$this->couponOrgType = $couponOrgType;
         $this->apiParas["couponOrgType"] = $couponOrgType;
	}

	public function getCouponOrgType(){
	  return $this->couponOrgType;
	}

                        	                   			private $couponFee;
    	                        
	public function setCouponFee($couponFee){
		$this->couponFee = $couponFee;
         $this->apiParas["couponFee"] = $couponFee;
	}

	public function getCouponFee(){
	  return $this->couponFee;
	}

                                                 	                        	                                                                                                                                                                                                                                                                                                               private $couponId;
                              public function setCouponId($couponId ){
                 $this->couponId=$couponId;
                 $this->apiParas["couponId"] = $couponId;
              }

              public function getCouponId(){
              	return $this->couponId;
              }
                                                                                                                                        	                   			private $autoCancelTime;
    	                        
	public function setAutoCancelTime($autoCancelTime){
		$this->autoCancelTime = $autoCancelTime;
         $this->apiParas["autoCancelTime"] = $autoCancelTime;
	}

	public function getAutoCancelTime(){
	  return $this->autoCancelTime;
	}

                        	                   			private $openIdBuyer;
    	                                                                        
	public function setOpenIdBuyer($openIdBuyer){
		$this->openIdBuyer = $openIdBuyer;
         $this->apiParas["open_id_buyer"] = $openIdBuyer;
	}

	public function getOpenIdBuyer(){
	  return $this->openIdBuyer;
	}

                        	                   			private $xidBuyer;
    	                                                            
	public function setXidBuyer($xidBuyer){
		$this->xidBuyer = $xidBuyer;
         $this->apiParas["xid_buyer"] = $xidBuyer;
	}

	public function getXidBuyer(){
	  return $this->xidBuyer;
	}

                            }





        
 

