<?php
require_once "db.php";
require_once "PaginationHelper.php";

/**
 *根据userName 查询用户
 */
function queryUserByName($username)
{
  $querySql = "SELECT * FROM v_user WHERE user_name ='$username' LIMIT 1";
  $result = DBUtils::queryRow($querySql);
  return $result;
}

/**
 * 统计访问量
 */
function queryTotalVisit(): int
{
  $sql = "SELECT COUNT(*) as total FROM v_visit";
  $data = DBUtils::queryList($sql);
  return $data[0]['total'] ?? 0;
}

/**
 * 查询当天访问量
 */
function queryVisitByTimeRange($start, $end)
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
function queryVisitListByPage($page = 1, $limit = 10)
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

/**
 * 分页查询解析地址列表
 * @param int $page 当前页
 * @param int $limit 每页条数
 * @return array 分页数据（list + pagination）
 */
function queryVideoParseListByPage($page = 1, $limit = 10)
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
function queryVideoParseById($id)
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
function addVideoParse($data)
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
function updateVideoParse($id, $data)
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
 * 删除解析地址
 * @param int $id 解析地址ID
 * @return bool 是否删除成功
 */
function deleteVideoParse($id)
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


/**
 * 初始化默认配置（备用）
 */
function initDefaultConfig()
{
  $now = date("Y-m-d H:i:s", time());
  $sql = "INSERT INTO v_website (id, site_title, site_desc, update_time) 
                VALUES (1, '免费视频解析系统', '专业的视频解析工具', :update_time)";
  $stmt = DBUtils::prepare($sql);
  $stmt->bindValue(':update_time', $now, \SQLITE3_INTEGER);
  $stmt->execute();
}

/**
 * 获取website 配置信息
 * @return array|null 配置信息数组
 */
function queryWebSiteConfig()
{
  try {
    $sql = "SELECT * FROM v_website WHERE id = 1 LIMIT 1";
    $stmt = DBUtils::prepare($sql);
    $res = $stmt->execute();
    $config = $res->fetchArray(\SQLITE3_ASSOC);
    // 若无记录，初始化默认配置
    if (!$config) {
      initDefaultConfig();
      return queryWebSiteConfig();
    }
    return $config;
  } catch (\Exception $e) {
    error_log("获取系统配置失败：" . $e->getMessage());
    return null;
  }
}

  /**
   * 更新系统配置
   * @param array $data 要更新的配置数据（site_title、site_desc等）
   * @return bool 是否更新成功
   */
  function updateWebSiteConfig($data)
  {
    if (empty($data)) return false;

    $db = DBUtils::instance();
    $now =  date("Y-m-d H:i:s",time());

    // 构建更新SQL
    $updateFields = [];
    $params = [':update_time' => $now, ':id' => 1];

    // 支持更新的字段列表（防止注入）
    $allowFields = ['site_title', 'site_desc', 'site_keywords', 'site_ico'];
    foreach ($allowFields as $field) {
      if (isset($data[$field])) {
        $updateFields[] = "{$field} = :{$field}";
        $params[":{$field}"] = $data[$field];
      }
    }

    if (empty($updateFields)) return false;

    $sql = "UPDATE v_website SET " . implode(', ', $updateFields) . ", update_time = :update_time WHERE id = :id";

    try {
      $stmt = $db->prepare($sql);
      // 绑定参数
      foreach ($params as $key => $value) {
        $type = is_int($value) ? \SQLITE3_INTEGER : \SQLITE3_TEXT;
        $stmt->bindValue($key, $value, $type);
      }
      $stmt->execute();
      return $db->changes() > 0;
    } catch (\Exception $e) {
      error_log("更新系统配置失败：" . $e->getMessage());
      return false;
    }
  }