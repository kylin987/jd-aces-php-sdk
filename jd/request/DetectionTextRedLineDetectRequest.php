<?php
namespace JdSdk\request;

class DetectionTextRedLineDetectRequest
{
    private $apiParas = array();
    
    public function getApiMethodName(){
        return "jingdong.detection.textRedLineDetect";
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
    
    /**
     * 要检测的文本（必填）
     */
    private $text;
    
    public function setText($text){
        $this->text = $text;
        $this->apiParas["text"] = $text;
    }
    
    public function getText(){
        return $this->text;
    }
}
