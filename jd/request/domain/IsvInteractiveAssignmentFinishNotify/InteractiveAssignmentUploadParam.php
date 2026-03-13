<?php
namespace JdSdk\request\domain\IsvInteractiveAssignmentFinishNotify;
class InteractiveAssignmentUploadParam{

    private $params=array();

    function __construct(){
        $this->params["@type"]="com.jd.interactive.jsf.InteractiveAssignmentUploadParam";
    }
        
    private $assignmentToken;
    
    public function setAssignmentToken($assignmentToken){
        $this->params['assignmentToken'] = $assignmentToken;
    }

    public function getAssignmentToken(){
        return $this->assignmentToken;
    }
            
    private $actionType;
    
    public function setActionType($actionType){
        $this->params['actionType'] = $actionType;
    }

    public function getActionType(){
        return $this->actionType;
    }
            
    private $xid;
    
    public function setXid($xid){
        $this->params['xid'] = $xid;
    }

    public function getXid(){
        return $this->xid;
    }
            
    private $requestId;
    
    public function setRequestId($requestId){
        $this->params['requestId'] = $requestId;
    }

    public function getRequestId(){
        return $this->requestId;
    }
            
    private $encryptAssignmentId;
    
    public function setEncryptAssignmentId($encryptAssignmentId){
        $this->params['encryptAssignmentId'] = $encryptAssignmentId;
    }

    public function getEncryptAssignmentId(){
        return $this->encryptAssignmentId;
    }
            
    private $activityId;
    
    public function setActivityId($activityId){
        $this->params['activityId'] = $activityId;
    }

    public function getActivityId(){
        return $this->activityId;
    }
            
    private $score;
    
    public function setScore($score){
        $this->params['score'] = $score;
    }

    public function getScore(){
        return $this->score;
    }
            
    private $open_id_buyer;
    
    public function setOpen_id_buyer($open_id_buyer){
        $this->params['open_id_buyer'] = $open_id_buyer;
    }

    public function getOpen_id_buyer(){
        return $this->open_id_buyer;
    }
            
    private $xid_buyer;
    
    public function setXid_buyer($xid_buyer){
        $this->params['xid_buyer'] = $xid_buyer;
    }

    public function getXid_buyer(){
        return $this->xid_buyer;
    }
    
    function getInstance(){
        return $this->params;
    }

}

?>