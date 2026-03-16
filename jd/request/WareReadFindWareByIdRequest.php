<?php
namespace JdSdk\request;

class WareReadFindWareByIdRequest
{
    private $apiParas = array();
    
    public function getApiMethodName(){
        return "jingdong.ware.read.findWareById";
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
     * 商品 ID（必填）
     */
    private $wareId;
    
    public function setWareId($wareId){
        $this->wareId = $wareId;
        $this->apiParas["wareId"] = $wareId;
    }
    
    public function getWareId(){
        return $this->wareId;
    }
    
    /**
     * 可选的返回字段，一次最多传入 100 个
     * 例如：["itemNum", "barCode"]
     * @param array $field
     */
    private $field;
    
    public function setField($field){
        $this->field = $field;
        $this->apiParas["field"] = $field;
    }
    
    public function getField(){
        return $this->field;
    }
}
