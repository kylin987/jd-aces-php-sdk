<?php
namespace JdSdk\request;
class DdzGameResultReportRequest
{


	private $apiParas = array();
	
	public function getApiMethodName(){
	  return "jingdong.ddz.game.result.report";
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
                                                        		                                    	                   			private $userPin;
    	                        
	public function setUserPin($userPin){
		$this->userPin = $userPin;
         $this->apiParas["userPin"] = $userPin;
	}

	public function getUserPin(){
	  return $this->userPin;
	}

                        	                   			private $gameType;
    	                        
	public function setGameType($gameType){
		$this->gameType = $gameType;
         $this->apiParas["gameType"] = $gameType;
	}

	public function getGameType(){
	  return $this->gameType;
	}

                        	                   			private $titleType;
    	                        
	public function setTitleType($titleType){
		$this->titleType = $titleType;
         $this->apiParas["titleType"] = $titleType;
	}

	public function getTitleType(){
	  return $this->titleType;
	}

                        	                   			private $gameDuration;
    	                        
	public function setGameDuration($gameDuration){
		$this->gameDuration = $gameDuration;
         $this->apiParas["gameDuration"] = $gameDuration;
	}

	public function getGameDuration(){
	  return $this->gameDuration;
	}

                        	                   			private $hosting;
    	                        
	public function setHosting($hosting){
		$this->hosting = $hosting;
         $this->apiParas["hosting"] = $hosting;
	}

	public function getHosting(){
	  return $this->hosting;
	}

                        	                   			private $uniq;
    	                        
	public function setUniq($uniq){
		$this->uniq = $uniq;
         $this->apiParas["uniq"] = $uniq;
	}

	public function getUniq(){
	  return $this->uniq;
	}

                        	                   			private $gameResult;
    	                        
	public function setGameResult($gameResult){
		$this->gameResult = $gameResult;
         $this->apiParas["gameResult"] = $gameResult;
	}

	public function getGameResult(){
	  return $this->gameResult;
	}

                        	                            }





        
 

