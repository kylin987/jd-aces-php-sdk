<?php
namespace JdSdk\request\domain\MiniappBrandBenefitReportV2;
class BenefitReportRequest{

    private $params=array();

    function __construct(){
        $this->params["@type"]="com.jd.miniapp.client.domain.v2.BenefitReportRequest";
    }
        
    private $ben_state;
    
    public function setBen_state($ben_state){
        $this->params['ben_state'] = $ben_state;
    }

    public function getBen_state(){
        return $this->ben_state;
    }
            
    private $datas;
                                        
    public function setDatas($datas){
        $size = count($datas);
        for ($i=0; $i<$size; $i++){
            $datas [$i] = $datas [$i] ->getInstance();
        }
        $this->params['datas'] = $datas;
    }
                                    
            
    private $mobile;
    
    public function setMobile($mobile){
        $this->params['mobile'] = $mobile;
    }

    public function getMobile(){
        return $this->mobile;
    }
            
    private $appKey;
    
    public function setAppKey($appKey){
        $this->params['appKey'] = $appKey;
    }

    public function getAppKey(){
        return $this->appKey;
    }
            
    private $report_no;
    
    public function setReport_no($report_no){
        $this->params['report_no'] = $report_no;
    }

    public function getReport_no(){
        return $this->report_no;
    }
            
    private $report_time;
    
    public function setReport_time($report_time){
        $this->params['report_time'] = $report_time;
    }

    public function getReport_time(){
        return $this->report_time;
    }
            
    private $openId_source;
    
    public function setOpenId_source($openId_source){
        $this->params['openId_source'] = $openId_source;
    }

    public function getOpenId_source(){
        return $this->openId_source;
    }
            
    private $openId;
    
    public function setOpenId($openId){
        $this->params['openId'] = $openId;
    }

    public function getOpenId(){
        return $this->openId;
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