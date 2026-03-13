<?php
namespace JdSdk\request;
class MiniappBrandBenefitReportV2Request
{


	private $apiParas = array();
	
	public function getApiMethodName(){
	  return "jingdong.miniapp.brand.benefit.reportV2";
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
    private  $benefitReportRequest;

    public function setBenefitReportRequest($benefitReportRequest){
        $this->apiParas['benefitReportRequest'] = $benefitReportRequest;
    }
    public function getBenefitReportRequest(){
        return $this->apiParas['benefitReportRequest'];
    }
}

?>