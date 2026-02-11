<?php
require_once "config.php";
require_once "model.php";


function login($username, $password)
{
  $user = queryUserByName($username, $password);
  if (!empty($user)) {
    $newPwd =  md5($password . SALT);
    if ($user['password'] !== $newPwd) {
      return false;
    }
    return $user;
  }
  return false;
}

/**
 * 获取总访问量和当天访问量
 */
function getTotalVisit()
{
  $total = queryTotalVisit();
  $todayStart = strtotime(date('Y-m-d 00:00:00'));
  $todayTotal = queryVisitByTimeRange($todayStart, time());
  return $stats = [
    'totalVisit' => $total,
    'todayVisit' => $todayTotal
  ];
}

/**
 * 获取分页访问量
 */
function getVisitListByPage($page = 1, $limit = 10)
{
  return queryVisitListByPage($page, $limit);
}

/**
 * 获取解析视频列表
 */
function getVideoParseListByPage($page = 1, $limit = 10)
{
  return queryVideoParseListByPage($page, $limit);
}


/**
 * 根据ID查询解析地址
 * @param int $id 解析地址ID
 * @return array|null 解析地址信息
 */
function getParseById($id)
{
  $result = queryVideoParseById($id);
  if (isset($result) && !empty($result)) {
    return $result[0];
  }
  return null;
}


function saveVideoParserInfor($data)
{
  return addVideoParse($data);
}

function updateVideoParserInfor($id, $data)
{
  return updateVideoParse($id, $data);
}

function deleteVideo($id)
{
  return deleteVideoParse($id);
}


function getWebSiteConfig(){
  return queryWebSiteConfig();
}


function updateSiteConfig($webSiteInfor){
  return updateWebSiteConfig($webSiteInfor);
}