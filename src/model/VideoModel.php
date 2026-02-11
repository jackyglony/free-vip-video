<?php

/**
 * 视频解析模型
 * 负责数据的封装和数据来源的对接（数据库/缓存等）
 */


namespace src\model;

require_once __DIR__ . '../../db/DBUtils.php';

use src\db\DBUtils;
use src\utils\PaginationHelper;

class VideoModel
{


  /**
   * 查询视频解析选项
   * @return array
   */
  public function getVedioOption(): array
  {
    $options = [];
    $parserList = DBUtils::queryList("select id,name,url from v_source where status=1 order by sort asc");
    if (!empty($parserList)) {
      foreach ($parserList as $item) {
        $options[] = [
          'id' => $item['id'],
          'name' => $item['name'],
          'url' => $item['url']
        ];
      }
    }
    return $options;
  }

  /**
   * 分页查询解析地址列表
   * @param int $page 当前页
   * @param int $limit 每页条数
   * @return array 分页数据（list + pagination）
   */
  public function getParseListByPage($page = 1, $limit = 10)
  {
    // 处理分页参数（注意：此处handleParams需返回索引数组）
    [$page, $limit, $offset] = PaginationHelper::handleParams($page, $limit);

    try {
      // 查询当前页数据（按sort倒序、update_time倒序）
      $sql = "SELECT * FROM v_source ORDER BY sort ASC, update_time DESC LIMIT :limit OFFSET :offset";

      $stmt = DBUtils::prepare($sql);
      $stmt->bindValue(':limit', $limit, \SQLITE3_INTEGER);
      $stmt->bindValue(':offset', $offset, \SQLITE3_INTEGER);
      $res = $stmt->execute();

      $list = [];
      while ($row = $res->fetchArray(\SQLITE3_ASSOC)) {
        // 格式化时间、状态文本
        $row['status_text'] = $row['status'] == 1 ? '启用' : '禁用';
        $row['create_time_format'] = $row['create_time']; //date('Y-m-d H:i:s', $row['create_time']);
        $row['update_time_format'] = $row['update_time']; //date('Y-m-d H:i:s', $row['update_time']);      
        $list[] = $row;
      }

      // 查询总条数
      $totalSql = "SELECT COUNT(*) as total FROM v_source";
      $totalRes = DBUtils::queryList($totalSql);
      $total = $totalRes[0]['total'] ?? 0;

      // 封装分页数据
      return PaginationHelper::wrapData($list, $total, $page, $limit);
    } catch (\Exception $e) {
      error_log("视频解析地址分页查询失败：" . $e->getMessage());
      return PaginationHelper::wrapData([], 0, $page, $limit);
    }
  }

  /**
   * 根据ID查询解析地址
   * @param int $id 解析地址ID
   * @return array|null 解析地址信息
   */
  public function getParseById($id)
  {
    $id = intval($id);
    if ($id < 1) return null;

    $sql = "SELECT * FROM v_source WHERE id = :id";
    $stmt = DBUtils::prepare($sql);
    $stmt->bindValue(':id', $id, \SQLITE3_INTEGER);
    $res = $stmt->execute();
    $list = [];
    while ($row = $res->fetchArray(\SQLITE3_ASSOC)) {
      // 格式化时间、状态文本
      $row['status_text'] = $row['status'] == 1 ? '启用' : '禁用';
      $row['create_time_format'] = $row['create_time']; //date('Y-m-d H:i:s', $row['create_time']);
      $row['update_time_format'] = $row['update_time']; //date('Y-m-d H:i:s', $row['update_time']);      
      $list[] = $row;
    }
    return $list;
  }

  /**
   * 添加解析地址
   * @param array $data 解析地址数据
   * @return bool 是否添加成功
   */
  public function addParse($data)
  {
    $now = date('Y-m-d H:i:s', time());
    $sql = "INSERT INTO v_source (
              name, url, remark, status, sort, create_time, update_time
        ) VALUES (
            :name, :url, :remark, :status, :sort, :create_time, :update_time
        )";

    $stmt = DBUtils::prepare($sql);
    $stmt->bindValue(':name', $data['name'], \SQLITE3_TEXT);
    $stmt->bindValue(':url', $data['url'], \SQLITE3_TEXT);
    $stmt->bindValue(':remark', $data['remark'] ?? '', \SQLITE3_TEXT);
    $stmt->bindValue(':status', intval($data['status'] ?? 1), \SQLITE3_INTEGER);
    $stmt->bindValue(':sort', intval($data['sort'] ?? 0), \SQLITE3_INTEGER);
    $stmt->bindValue(':create_time', $now, \SQLITE3_INTEGER);
    $stmt->bindValue(':update_time', $now, \SQLITE3_INTEGER);

    try {
      $stmt->execute();
      return true;
    } catch (\Exception $e) {
      error_log("添加解析地址失败：" . $e->getMessage());
      return false;
    }
  }

  /**
   * 修改解析地址
   * @param int $id 解析地址ID
   * @param array $data 要修改的数据
   * @return bool 是否修改成功
   */
  public function updateParse($id, $data)
  {
    $id = intval($id);
    if ($id < 1) return false;

    $now =  date('Y-m-d H:i:s', time());
    $sql = "UPDATE v_source SET
            name = :name,
            url = :url,
            remark = :remark,
            status = :status,
            sort = :sort,
            update_time = :update_time
            WHERE id = :id";
    $db = DBUtils::instance();
    $stmt = DBUtils::prepare($sql);
    $stmt->bindValue(':name', $data['name'], \SQLITE3_TEXT);
    $stmt->bindValue(':url', $data['url'], \SQLITE3_TEXT);
    $stmt->bindValue(':remark', $data['remark'] ?? '', \SQLITE3_TEXT);
    $stmt->bindValue(':status', intval($data['status'] ?? 1), \SQLITE3_INTEGER);
    $stmt->bindValue(':sort', intval($data['sort'] ?? 0), \SQLITE3_INTEGER);
    $stmt->bindValue(':update_time', $now, \SQLITE3_INTEGER);
    $stmt->bindValue(':id', $id, \SQLITE3_INTEGER);

    try {
      $stmt->execute();
      return $db->changes() > 0; // 判断是否有数据更新
    } catch (\Exception $e) {
      error_log("修改解析地址失败：" . $e->getMessage());
      return false;
    }
  }


  /**
   * 修改解析url 状态
   * @param int $id 解析地址ID
   * @param int $status 要修改的数据状态 0,1
   * @return bool 是否修改成功
   */
  public function updateUrlStatus($id, $status)
  {
    $id = intval($id);
    if ($id < 1) return false;
    if ($status != 0 || $status != 1) {
      return false;
    }

    $now = time();
    $sql = "UPDATE v_source SET
            status = :status
            WHERE id = :id";
    $db = DBUtils::instance();
    $stmt = DBUtils::prepare($sql);
    $stmt->bindValue(':status', $status, \SQLITE3_INTEGER);
    $stmt->bindValue(':id', $id, \SQLITE3_INTEGER);
    try {
      $stmt->execute();
      return $db->changes() > 0; // 判断是否有数据更新
    } catch (\Exception $e) {
      error_log("修改解析地址失败：" . $e->getMessage());
      return false;
    }
  }

  /**
   * 删除解析地址
   * @param int $id 解析地址ID
   * @return bool 是否删除成功
   */
  public function deleteParse($id)
  {
    $id = intval($id);
    if ($id < 1) return false;

    $sql = "DELETE FROM v_source WHERE id = :id";
    $db = DBUtils::instance();
    $stmt = DBUtils::prepare($sql);
    $stmt->bindValue(':id', $id, \SQLITE3_INTEGER);

    try {
      $stmt->execute();
      return $db->changes() > 0;
    } catch (\Exception $e) {
      error_log("删除解析地址失败：" . $e->getMessage());
      return false;
    }
  }
}
