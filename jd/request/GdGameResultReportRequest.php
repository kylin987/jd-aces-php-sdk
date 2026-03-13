<?php
namespace JdSdk\request;
class GdGameResultReportRequest
{


	private $apiParas = array();
	
	public function getApiMethodName(){
	  return "jingdong.gd.game.result.report";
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

                        	                   			private $cardTableId;
    	                        
	public function setCardTableId($cardTableId){
		$this->cardTableId = $cardTableId;
         $this->apiParas["cardTableId"] = $cardTableId;
	}

	public function getCardTableId(){
	  return $this->cardTableId;
	}

                        	                   			private $firstTour;
    	                        
	public function setFirstTour($firstTour){
		$this->firstTour = $firstTour;
         $this->apiParas["firstTour"] = $firstTour;
	}

	public function getFirstTour(){
	  return $this->firstTour;
	}

                        	                   			private $gameResult;
    	                        
	public function setGameResult($gameResult){
		$this->gameResult = $gameResult;
         $this->apiParas["gameResult"] = $gameResult;
	}

	public function getGameResult(){
	  return $this->gameResult;
	}

                        	                        	                   			private $hosting;
    	                        
	public function setHosting($hosting){
		$this->hosting = $hosting;
         $this->apiParas["hosting"] = $hosting;
	}

	public function getHosting(){
	  return $this->hosting;
	}

                            }





        
 

