<?php

namespace src\model;

use src\db\DBUtils;
use src\utils\PaginationHelper;

/**
 * 访问统计
 */
class VisitModel
{
  /**
   * 保存访问量（异步执行，轻量高效）
   * @param string $userIp 访客IP
   * @param string $userAgent 访客UA
   * @return bool 成功返回true，失败返回false
   */
  public function saveVisit($userIp, $userAgent): bool
  {
    try {
      // 过滤参数，防止特殊字符
      $userIp = trim($userIp);
      $userAgent = trim(substr($userAgent, 0, 255));
      $visitTime = time();
      //$update_time =date("Y-m-d H:i:s");
      $minute = floor($visitTime / 60); // 按分钟取整，实现「同IP1分钟内只统计1次」
      // 先查询是否1小时内已统计过该IP，防重复
      $checkSql  = " SELECT id,visit_time FROM v_visit WHERE user_ip=? AND CAST(visit_time / 60 AS INTEGER) = ? LIMIT 1";
      $stmt = DBUtils::prepare($checkSql);
      $stmt->bindValue(1, $userIp, \SQLITE3_TEXT);
      $stmt->bindValue(2, $minute, \SQLITE3_INTEGER);
      $checkRes = $stmt->execute();
      if ($checkRes->fetchArray()) {
        return true; // 已统计过，直接返回成功，不重复插入
      }
      // 未统计过，插入新访问记录
      $insertSql = "INSERT INTO v_visit (user_ip, user_agent, visit_time) VALUES (?, ?, ?)";
      $stmt = DBUtils::prepare($insertSql);
      $stmt->bindValue(1, $userIp, \SQLITE3_TEXT);
      $stmt->bindValue(2, $userAgent, \SQLITE3_TEXT);
      $stmt->bindValue(3, $visitTime, \SQLITE3_INTEGER);
      $result = $stmt->execute();
      return $result !== false;
    } catch (\Exception $e) {
      // 异步执行，忽略异常（不影响主流程）
      return false;
    }
  }

  /**
   * 获取总访问量
   * @return int 总访问次数
   */
  public function getTotalVisit(): int
  {
    $sql = "SELECT COUNT(*) as total FROM v_visit";
    $data = DBUtils::queryList($sql);
    return $data[0]['total'] ?? 0;
  }

  /**
   * 时间范围内访问量
   */
  public function getVisitByTimeRange($start, $end)
  {
    $sql = "SELECT COUNT(*) as total FROM v_visit WHERE visit_time BETWEEN ? AND ?";
    $stmt = DBUtils::prepare($sql);
    $stmt->bindValue(1, $start, \SQLITE3_INTEGER);
    $stmt->bindValue(2, $end, \SQLITE3_INTEGER);
    $res = $stmt->execute();
    $data = $res->fetchArray(\SQLITE3_ASSOC);
    return $data['total'] ?? 0;
  }


  /**
   * 分页查询访问量数据
   * @param int $page 当前页
   * @param int $limit 每页条数
   * @return array 分页数据（list + pagination）
   */
  public function getVisitListByPage($page = 1, $limit = 10)
  {
    // 处理分页参数
    [$page, $limit, $offset] = PaginationHelper::handleParams($page, $limit);

    try {
      // 查询当前页数据（按访问时间倒序）
      $sql = "SELECT id, user_ip, user_agent, visit_time 
                    FROM v_visit 
                    ORDER BY visit_time DESC 
                    LIMIT :limit OFFSET :offset";

      $stmt = DBUtils::prepare($sql);
      $stmt->bindValue(':limit', $limit, \SQLITE3_INTEGER);
      $stmt->bindValue(':offset', $offset, \SQLITE3_INTEGER);
      $res = $stmt->execute();

      $list = [];
      while ($row = $res->fetchArray(\SQLITE3_ASSOC)) {
        // 时间戳转格式化时间，方便前端展示
        $row['visit_time_format'] = date('Y-m-d H:i:s', $row['visit_time']);
        // 截断过长的user_agent，避免展示错乱
        //$row['user_agent_short'] = mb_substr($row['user_agent'], 0, 50, 'utf-8') . '...';
        $list[] = $row;
      }

      // 查询总条数（用于计算总页数）
      $totalSql = "SELECT COUNT(*) as total FROM v_visit";
      $totalRes = DBUtils::queryList($totalSql);
      $total = $totalRes[0]['total'] ?? 0;

      //封装分页数据
      return PaginationHelper::wrapData($list, $total, $page, $limit);
    } catch (\Exception $e) {
      error_log("访问量分页查询失败：" . $e->getMessage());
      // 异常时返回空数据
      return PaginationHelper::wrapData([], 0, $page, $limit);
    }
  }
}
