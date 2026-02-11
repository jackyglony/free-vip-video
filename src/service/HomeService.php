<?php

/**
 * 首页服务
 */

namespace src\service;

use src\utils\IpRegion;
use src\model\VideoModel;
use src\model\CommentModel;
use src\model\VisitModel;
use src\model\WebSiteModel;

class HomeService
{

private $visitModel;

public function __construct()
{
  $this->visitModel= new VisitModel();
}
  /**
   * 获取视频解析源
   */
  public function getVedioOption(): array
  {
    $videoModel = new VideoModel();
    return $videoModel->getVedioOption();
  }

  /**
   * 保存留言内容
   * @param string $comment 留言内容
   * @param string $userIP  客户ip
   * @param string $userAgent 客户设备信息
   */
  public function saveComment($comment): bool
  {
    $commentModel = new CommentModel();
    $userIP=IpRegion::getRealIp();
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    return $commentModel->saveComment($comment, $userIP, $userAgent);
  }

  /**
   * 保存访问量
   */
  public function countPV(): int
  {
    
    $userIP = IpRegion::getRealIp();
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    return $this->visitModel->saveVisit($userIP, $userAgent);
  }

  public function getTotalVisit()
  {
    return $this->visitModel->getTotalVisit();
  }

  /**
   * 获取系统配置
   * @return array|null 配置信息
   */
  public function getConfig()
  {
    $configModel = new WebSiteModel();
    return $configModel->getWebSiteConfig();
  }



}
