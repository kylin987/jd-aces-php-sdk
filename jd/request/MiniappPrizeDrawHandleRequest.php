<?php
namespace JdSdk\request;
class MiniappPrizeDrawHandleRequest
{


	private $apiParas = array();
	
	public function getApiMethodName(){
	  return "jingdong.miniapp.prize.draw.handle";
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
    private  $gameDrawParam;

    public function setGameDrawParam($gameDrawParam){
        $this->apiParas['gameDrawParam'] = $gameDrawParam;
    }
    public function getGameDrawParam(){
        return $this->apiParas['gameDrawParam'];
    }
}

?>