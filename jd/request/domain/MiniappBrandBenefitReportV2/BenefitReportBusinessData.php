<?php
namespace JdSdk\request\domain\MiniappBrandBenefitReportV2;
class BenefitReportBusinessData{

    private $params=array();

    function __construct(){
        $this->params["@type"]="com.jd.miniapp.client.domain.v2.BenefitReportBusinessData";
    }
        
    private $change_time;
    
    public function setChange_time($change_time){
        $this->params['change_time'] = $change_time;
    }

    public function getChange_time(){
        return $this->change_time;
    }
            
    private $business_no;
    
    public function setBusiness_no($business_no){
        $this->params['business_no'] = $business_no;
    }

    public function getBusiness_no(){
        return $this->business_no;
    }
            
    private $ben_no;
    
    public function setBen_no($ben_no){
        $this->params['ben_no'] = $ben_no;
    }

    public function getBen_no(){
        return $this->ben_no;
    }
            
    private $activity_no;
    
    public function setActivity_no($activity_no){
        $this->params['activity_no'] = $activity_no;
    }

    public function getActivity_no(){
        return $this->activity_no;
    }
            
    private $uuid;
    
    public function setUuid($uuid){
        $this->params['uuid'] = $uuid;
    }

    public function getUuid(){
        return $this->uuid;
    }
    
    function getInstance(){
        return $this->params;
    }

}

?>