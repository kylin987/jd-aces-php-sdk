<?php
namespace JdSdk\request;

class WareReadSearchWare4ValidRequest
{
    private $apiParas = array();
    
    public function getApiMethodName(){
        return "jingdong.ware.read.searchWare4Valid";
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
     * 商品 ID 列表，最多 20 个
     * @param array $wareId 例如：[455654454,4554544]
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
     * 商品搜索关键词，需要配合 searchField 使用
     */
    private $searchKey;
    
    public function setSearchKey($searchKey){
        $this->searchKey = $searchKey;
        $this->apiParas["searchKey"] = $searchKey;
    }
    
    public function getSearchKey(){
        return $this->searchKey;
    }
    
    /**
     * 商品搜索域范围，默认是商品名称，目前值范围 [title]，建议最多不超过 10 个
     * @param array $searchField 例如：["title"]
     */
    private $searchField;
    
    public function setSearchField($searchField){
        $this->searchField = $searchField;
        $this->apiParas["searchField"] = $searchField;
    }
    
    public function getSearchField(){
        return $this->searchField;
    }
    
    /**
     * 商品 3 级类目，来源于类目系统
     */
    private $categoryId;
    
    public function setCategoryId($categoryId){
        $this->categoryId = $categoryId;
        $this->apiParas["categoryId"] = $categoryId;
    }
    
    public function getCategoryId(){
        return $this->categoryId;
    }
    
    /**
     * 店内分类的父 ID，如果店内分类只设置了一级，传 0 或不传
     */
    private $shopCategoryIdLevel1;
    
    public function setShopCategoryIdLevel1($shopCategoryIdLevel1){
        $this->shopCategoryIdLevel1 = $shopCategoryIdLevel1;
        $this->apiParas["shopCategoryIdLevel1"] = $shopCategoryIdLevel1;
    }
    
    public function getShopCategoryIdLevel1(){
        return $this->shopCategoryIdLevel1;
    }
    
    /**
     * 店内分类子 ID，来源于店铺接口返回
     */
    private $shopCategoryIdLevel2;
    
    public function setShopCategoryIdLevel2($shopCategoryIdLevel2){
        $this->shopCategoryIdLevel2 = $shopCategoryIdLevel2;
        $this->apiParas["shopCategoryIdLevel2"] = $shopCategoryIdLevel2;
    }
    
    public function getShopCategoryIdLevel2(){
        return $this->shopCategoryIdLevel2;
    }
    
    /**
     * 关联版式 ID，通过接口 jingdong.template.read.findTemplatesByVenderId 获取
     */
    private $templateId;
    
    public function setTemplateId($templateId){
        $this->templateId = $templateId;
        $this->apiParas["templateId"] = $templateId;
    }
    
    public function getTemplateId(){
        return $this->templateId;
    }
    
    /**
     * 时效模板 ID，来源于时效系统
     */
    private $promiseId;
    
    public function setPromiseId($promiseId){
        $this->promiseId = $promiseId;
        $this->apiParas["promiseId"] = $promiseId;
    }
    
    public function getPromiseId(){
        return $this->promiseId;
    }
    
    /**
     * 已经授权过的品牌 ID (通过商家授权类目接口获取)
     */
    private $brandId;
    
    public function setBrandId($brandId){
        $this->brandId = $brandId;
        $this->apiParas["brandId"] = $brandId;
    }
    
    public function getBrandId(){
        return $this->brandId;
    }
    
    /**
     * 商品的特殊属性 key，建议最大不超过 5 个
     * @param array $featureKey 例如：["isTest"]
     */
    private $featureKey;
    
    public function setFeatureKey($featureKey){
        $this->featureKey = $featureKey;
        $this->apiParas["featureKey"] = $featureKey;
    }
    
    public function getFeatureKey(){
        return $this->featureKey;
    }
    
    /**
     * 商品的特殊属性 value，建议最大不超过 5 个
     * @param array $featureValue 例如：["1"]
     */
    private $featureValue;
    
    public function setFeatureValue($featureValue){
        $this->featureValue = $featureValue;
        $this->apiParas["featureValue"] = $featureValue;
    }
    
    public function getFeatureValue(){
        return $this->featureValue;
    }
    
    /**
     * 商品状态，多个值属于 [或] 操作
     * 1:从未上架 2:自主下架 4:系统下架 8:上架 513:从未上架待审 514:自主下架待审 516:系统下架待审 520:上架待审核 1028:系统下架审核失败
     * 建议最大不超 10 个
     * @param array $wareStatusValue 例如：[2,4]
     */
    private $wareStatusValue;
    
    public function setWareStatusValue($wareStatusValue){
        $this->wareStatusValue = $wareStatusValue;
        $this->apiParas["wareStatusValue"] = $wareStatusValue;
    }
    
    public function getWareStatusValue(){
        return $this->wareStatusValue;
    }
    
    /**
     * 商品货号
     */
    private $itemNum;
    
    public function setItemNum($itemNum){
        $this->itemNum = $itemNum;
        $this->apiParas["itemNum"] = $itemNum;
    }
    
    public function getItemNum(){
        return $this->itemNum;
    }
    
    /**
     * 商品的条形码、UPC 码、SN 码、PLU 码统称为条形码，固定码
     */
    private $barCode;
    
    public function setBarCode($barCode){
        $this->barCode = $barCode;
        $this->apiParas["barCode"] = $barCode;
    }
    
    public function getBarCode(){
        return $this->barCode;
    }
    
    /**
     * 合作类型，商家接口获取
     */
    private $colType;
    
    public function setColType($colType){
        $this->colType = $colType;
        $this->apiParas["colType"] = $colType;
    }
    
    public function getColType(){
        return $this->colType;
    }
    
    /**
     * 开始创建时间 格式：2019-01-01 01:01:01
     */
    private $startCreatedTime;
    
    public function setStartCreatedTime($startCreatedTime){
        $this->startCreatedTime = $startCreatedTime;
        $this->apiParas["startCreatedTime"] = $startCreatedTime;
    }
    
    public function getStartCreatedTime(){
        return $this->startCreatedTime;
    }
    
    /**
     * 结束创建时间 格式：2019-01-01 01:01:01
     */
    private $endCreatedTime;
    
    public function setEndCreatedTime($endCreatedTime){
        $this->endCreatedTime = $endCreatedTime;
        $this->apiParas["endCreatedTime"] = $endCreatedTime;
    }
    
    public function getEndCreatedTime(){
        return $this->endCreatedTime;
    }
    
    /**
     * 开始京东价
     */
    private $startJdPrice;
    
    public function setStartJdPrice($startJdPrice){
        $this->startJdPrice = $startJdPrice;
        $this->apiParas["startJdPrice"] = $startJdPrice;
    }
    
    public function getStartJdPrice(){
        return $this->startJdPrice;
    }
    
    /**
     * 结束京东价
     */
    private $endJdPrice;
    
    public function setEndJdPrice($endJdPrice){
        $this->endJdPrice = $endJdPrice;
        $this->apiParas["endJdPrice"] = $endJdPrice;
    }
    
    public function getEndJdPrice(){
        return $this->endJdPrice;
    }
    
    /**
     * 开始上架时间 格式：2019-01-01 01:01:01
     */
    private $startOnlineTime;
    
    public function setStartOnlineTime($startOnlineTime){
        $this->startOnlineTime = $startOnlineTime;
        $this->apiParas["startOnlineTime"] = $startOnlineTime;
    }
    
    public function getStartOnlineTime(){
        return $this->startOnlineTime;
    }
    
    /**
     * 结束上架时间 格式：2019-01-01 01:01:01
     */
    private $endOnlineTime;
    
    public function setEndOnlineTime($endOnlineTime){
        $this->endOnlineTime = $endOnlineTime;
        $this->apiParas["endOnlineTime"] = $endOnlineTime;
    }
    
    public function getEndOnlineTime(){
        return $this->endOnlineTime;
    }
    
    /**
     * 开始修改时间 格式：2019-01-01 01:01:01
     */
    private $startModifiedTime;
    
    public function setStartModifiedTime($startModifiedTime){
        $this->startModifiedTime = $startModifiedTime;
        $this->apiParas["startModifiedTime"] = $startModifiedTime;
    }
    
    public function getStartModifiedTime(){
        return $this->startModifiedTime;
    }
    
    /**
     * 结束修改时间 格式：2019-01-01 01:01:01
     */
    private $endModifiedTime;
    
    public function setEndModifiedTime($endModifiedTime){
        $this->endModifiedTime = $endModifiedTime;
        $this->apiParas["endModifiedTime"] = $endModifiedTime;
    }
    
    public function getEndModifiedTime(){
        return $this->endModifiedTime;
    }
    
    /**
     * 开始下架时间 格式：2019-01-01 01:01:01
     */
    private $startOfflineTime;
    
    public function setStartOfflineTime($startOfflineTime){
        $this->startOfflineTime = $startOfflineTime;
        $this->apiParas["startOfflineTime"] = $startOfflineTime;
    }
    
    public function getStartOfflineTime(){
        return $this->startOfflineTime;
    }
    
    /**
     * 结束下架时间 格式：2019-01-01 01:01:01
     */
    private $endOfflineTime;
    
    public function setEndOfflineTime($endOfflineTime){
        $this->endOfflineTime = $endOfflineTime;
        $this->apiParas["endOfflineTime"] = $endOfflineTime;
    }
    
    public function getEndOfflineTime(){
        return $this->endOfflineTime;
    }
    
    /**
     * 开始商品库存
     */
    private $startStockNum;
    
    public function setStartStockNum($startStockNum){
        $this->startStockNum = $startStockNum;
        $this->apiParas["startStockNum"] = $startStockNum;
    }
    
    public function getStartStockNum(){
        return $this->startStockNum;
    }
    
    /**
     * 结束商品库存
     */
    private $endStockNum;
    
    public function setEndStockNum($endStockNum){
        $this->endStockNum = $endStockNum;
        $this->apiParas["endStockNum"] = $endStockNum;
    }
    
    public function getEndStockNum(){
        return $this->endStockNum;
    }
    
    /**
     * 排序字段，值范围 [wareId offlineTime onlineTime stockNum jdPrice modified]，最大建议不超过 3 个
     * @param array $orderField 例如：["wareId"]
     */
    private $orderField;
    
    public function setOrderField($orderField){
        $this->orderField = $orderField;
        $this->apiParas["orderField"] = $orderField;
    }
    
    public function getOrderField(){
        return $this->orderField;
    }
    
    /**
     * 排序方式，值范围 [asc desc]，最大不超过 2 个
     * @param array $orderType 例如：["desc"]
     */
    private $orderType;
    
    public function setOrderType($orderType){
        $this->orderType = $orderType;
        $this->apiParas["orderType"] = $orderType;
    }
    
    public function getOrderType(){
        return $this->orderType;
    }
    
    /**
     * 页码，第一页开始（最多查询 10 万条数据）
     */
    private $pageNo;
    
    public function setPageNo($pageNo){
        $this->pageNo = $pageNo;
        $this->apiParas["pageNo"] = $pageNo;
    }
    
    public function getPageNo(){
        return $this->pageNo;
    }
    
    /**
     * 每页条数，最大值为 50
     */
    private $pageSize;
    
    public function setPageSize($pageSize){
        $this->pageSize = $pageSize;
        $this->apiParas["pageSize"] = $pageSize;
    }
    
    public function getPageSize(){
        return $this->pageSize;
    }
    
    /**
     * 运费模板 ID，来源于运费系统
     */
    private $transportId;
    
    public function setTransportId($transportId){
        $this->transportId = $transportId;
        $this->apiParas["transportId"] = $transportId;
    }
    
    public function getTransportId(){
        return $this->transportId;
    }
    
    /**
     * 是否认领
     */
    private $claim;
    
    public function setClaim($claim){
        $this->claim = $claim;
        $this->apiParas["claim"] = $claim;
    }
    
    public function getClaim(){
        return $this->claim;
    }
    
    /**
     * 分组 ID(供销)，来源于供销平台
     */
    private $groupId;
    
    public function setGroupId($groupId){
        $this->groupId = $groupId;
        $this->apiParas["groupId"] = $groupId;
    }
    
    public function getGroupId(){
        return $this->groupId;
    }
    
    /**
     * 末级类目 ID，来源于类目接口返回
     */
    private $multiCategoryId;
    
    public function setMultiCategoryId($multiCategoryId){
        $this->multiCategoryId = $multiCategoryId;
        $this->apiParas["multiCategoryId"] = $multiCategoryId;
    }
    
    public function getMultiCategoryId(){
        return $this->multiCategoryId;
    }
    
    /**
     * 商品的类目属性 key，人工分配
     */
    private $warePropKey;
    
    public function setWarePropKey($warePropKey){
        $this->warePropKey = $warePropKey;
        $this->apiParas["warePropKey"] = $warePropKey;
    }
    
    public function getWarePropKey(){
        return $this->warePropKey;
    }
    
    /**
     * 商品的类目属性 value
     * @param array $warePropValue 例如：["1"]
     */
    private $warePropValue;
    
    public function setWarePropValue($warePropValue){
        $this->warePropValue = $warePropValue;
        $this->apiParas["warePropValue"] = $warePropValue;
    }
    
    public function getWarePropValue(){
        return $this->warePropValue;
    }
    
    /**
     * 可选的返回字段，如：[wareId offlineTime onlineTime stockNum jdPrice modified]
     * @param array $field 例如：["wareId"]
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
