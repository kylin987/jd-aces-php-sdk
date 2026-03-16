<?php
namespace JdSdk\request;

class PopOrderGetRequest
{
    private $apiParas = array();
    
    public function getApiMethodName(){
        return "jingdong.pop.order.get";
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
     * 订单 ID（必填）
     */
    private $orderId;
    
    public function setOrderId($orderId){
        $this->orderId = $orderId;
        $this->apiParas["order_id"] = $orderId;
    }
    
    public function getOrderId(){
        return $this->orderId;
    }
    
    /**
     * 可选字段，指定需要返回的额外字段（必填）
     * 可选值：orderInfo 结构体中的所有字段，字段之间用,分隔
     * 示例：venderId,orderType,payType
     * 注意：如果需要 open_id_buyer/xid_buyer，必须同时包含 pin
     */
    private $optionalFields;
    
    public function setOptionalFields($optionalFields){
        $this->optionalFields = $optionalFields;
        $this->apiParas["optional_fields"] = $optionalFields;
    }
    
    public function getOptionalFields(){
        return $this->optionalFields;
    }
    
    /**
     * 订单状态（可选）
     * 枚举值：
     * - NOT_PAY 未付款
     * - WAIT_SELLER_STOCK_OUT/DengDaiChuKu 等待出库
     * - WAIT_GOODS_RECEIVE_CONFIRM/DengDaiQueRenShouHuo 等待确认收货
     * - WAIT_SELLER_DELIVERY/DengDaiFaHuo 等待发货（海外购商家）
     * - POP_ORDER_PAUSE/ZanTing 暂停
     * - FINISHED_L/WanCheng 完成
     * - TRADE_CANCELED 取消
     * - LOCKED 已锁定
     * - PAUSE/ZanTing 暂停（等待出库之前的状态）
     * - DELIVERY_RETURN/PeiSongTuiHuo 配送退货
     */
    private $orderState;
    
    public function setOrderState($orderState){
        $this->orderState = $orderState;
        $this->apiParas["order_state"] = $orderState;
    }
    
    public function getOrderState(){
        return $this->orderState;
    }
    
    /**
     * 买家明文 PIN 账号信息（可选）
     * 明文 PIN 转 xid 可使用接口 jingdong.jos.oauth.rpc.xid.pin2Xid
     */
    private $realPin;
    
    public function setRealPin($realPin){
        $this->realPin = $realPin;
        $this->apiParas["realPin"] = $realPin;
    }
    
    public function getRealPin(){
        return $this->realPin;
    }
    
    /**
     * 买家账号 openId（可选）
     */
    private $openIdBuyer;
    
    public function setOpenIdBuyer($openIdBuyer){
        $this->openIdBuyer = $openIdBuyer;
        $this->apiParas["open_id_buyer"] = $openIdBuyer;
    }
    
    public function getOpenIdBuyer(){
        return $this->openIdBuyer;
    }
    
    /**
     * 买家账号 xid（可选）
     */
    private $xidBuyer;
    
    public function setXidBuyer($xidBuyer){
        $this->xidBuyer = $xidBuyer;
        $this->apiParas["xid_buyer"] = $xidBuyer;
    }
    
    public function getXidBuyer(){
        return $this->xidBuyer;
    }
}
