<?php
namespace JdSdk\request;
class AgentSubmitRequest
{


	private $apiParas = array();
	
	public function getApiMethodName(){
	  return "jingdong.agentSubmit";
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
                                                        		                                    	                   			private $xid;
    	                        
	public function setXid($xid){
		$this->xid = $xid;
         $this->apiParas["xid"] = $xid;
	}

	public function getXid(){
	  return $this->xid;
	}

                        	                   			private $totalAmount;
    	                        
	public function setTotalAmount($totalAmount){
		$this->totalAmount = $totalAmount;
         $this->apiParas["totalAmount"] = $totalAmount;
	}

	public function getTotalAmount(){
	  return $this->totalAmount;
	}

                        	                   			private $agentId;
    	                        
	public function setAgentId($agentId){
		$this->agentId = $agentId;
         $this->apiParas["agentId"] = $agentId;
	}

	public function getAgentId(){
	  return $this->agentId;
	}

                        	                   			private $ip;
    	                        
	public function setIp($ip){
		$this->ip = $ip;
         $this->apiParas["ip"] = $ip;
	}

	public function getIp(){
	  return $this->ip;
	}

                                                 	                        	                                                                                                                                                                                                                                                                                                               private $goodsTotalAmount;
                              public function setGoodsTotalAmount($goodsTotalAmount ){
                 $this->goodsTotalAmount=$goodsTotalAmount;
                 $this->apiParas["goodsTotalAmount"] = $goodsTotalAmount;
              }

              public function getGoodsTotalAmount(){
              	return $this->goodsTotalAmount;
              }
                                                                                                                                                                                                                                                                                                                                              private $singleAmount;
                              public function setSingleAmount($singleAmount ){
                 $this->singleAmount=$singleAmount;
                 $this->apiParas["singleAmount"] = $singleAmount;
              }

              public function getSingleAmount(){
              	return $this->singleAmount;
              }
                                                                                                                                                                                                                                                                                                                                              private $goodsName;
                              public function setGoodsName($goodsName ){
                 $this->goodsName=$goodsName;
                 $this->apiParas["goodsName"] = $goodsName;
              }

              public function getGoodsName(){
              	return $this->goodsName;
              }
                                                                                                                                                                                                                                                                                                                                              private $goodsNum;
                              public function setGoodsNum($goodsNum ){
                 $this->goodsNum=$goodsNum;
                 $this->apiParas["goodsNum"] = $goodsNum;
              }

              public function getGoodsNum(){
              	return $this->goodsNum;
              }
                                                                                                                                                                                                                                                                                                                                              private $skuId;
                              public function setSkuId($skuId ){
                 $this->skuId=$skuId;
                 $this->apiParas["skuId"] = $skuId;
              }

              public function getSkuId(){
              	return $this->skuId;
              }
                                                                                                                                                                 	                        	                                                                                                                                                                                                                                                                                                               private $payType;
                              public function setPayType($payType ){
                 $this->payType=$payType;
                 $this->apiParas["payType"] = $payType;
              }

              public function getPayType(){
              	return $this->payType;
              }
                                                                                                                                                                                                                                                                                                                                              private $payAmount;
                              public function setPayAmount($payAmount ){
                 $this->payAmount=$payAmount;
                 $this->apiParas["payAmount"] = $payAmount;
              }

              public function getPayAmount(){
              	return $this->payAmount;
              }
                                                                                                                                        	                   			private $phoneNum;
    	                        
	public function setPhoneNum($phoneNum){
		$this->phoneNum = $phoneNum;
         $this->apiParas["phoneNum"] = $phoneNum;
	}

	public function getPhoneNum(){
	  return $this->phoneNum;
	}

                        	                   			private $source;
    	                        
	public function setSource($source){
		$this->source = $source;
         $this->apiParas["source"] = $source;
	}

	public function getSource(){
	  return $this->source;
	}

                        	                   			private $requestNo;
    	                        
	public function setRequestNo($requestNo){
		$this->requestNo = $requestNo;
         $this->apiParas["requestNo"] = $requestNo;
	}

	public function getRequestNo(){
	  return $this->requestNo;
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





        
 

