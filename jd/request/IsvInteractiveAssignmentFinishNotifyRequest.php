<?php
namespace JdSdk\request;
class IsvInteractiveAssignmentFinishNotifyRequest
{


	private $apiParas = array();
	
	public function getApiMethodName(){
	  return "jingdong.isv.interactive.assignment.finish.notify";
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
    private  $interactiveAssignmentUploadParam;

    public function setInteractiveAssignmentUploadParam($interactiveAssignmentUploadParam){
        $this->apiParas['interactiveAssignmentUploadParam'] = $interactiveAssignmentUploadParam;
    }
    public function getInteractiveAssignmentUploadParam(){
        return $this->apiParas['interactiveAssignmentUploadParam'];
    }
}

?>