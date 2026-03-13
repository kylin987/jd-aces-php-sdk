<?php
namespace JdSdk\request;
class MiniappPrizeRiskCheckRequest
{


	private $apiParas = array();
	
	public function getApiMethodName(){
	  return "jingdong.miniapp.prize.risk.check";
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
    private  $gameRiskParam;

    public function setGameRiskParam($gameRiskParam){
        $this->apiParas['gameRiskParam'] = $gameRiskParam;
    }
    public function getGameRiskParam(){
        return $this->apiParas['gameRiskParam'];
    }
}

?>