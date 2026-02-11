<?php

namespace src\model;

use src\db\DBUtils;


/**
 * 网站配置信息
 */
class WebSiteModel
{

  /**
   * 获取website 配置信息
   * @return array|null 配置信息数组
   */
  public function getWebSiteConfig()
  {
    try {
      $sql = "SELECT * FROM v_website WHERE id = 1 LIMIT 1";
      $stmt = DBUtils::prepare($sql);
      $res = $stmt->execute();
      $config = $res->fetchArray(\SQLITE3_ASSOC);

      // 若无记录，初始化默认配置
      if (!$config) {
        $this->initDefaultConfig();
        return $this->getWebSiteConfig();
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
  public function updateConfig($data)
  {
    if (empty($data)) return false;

    $db = DBUtils::instance();
    $now =  date("Y-m-d H:i:s",time());

    // 构建更新SQL（仅更新传入的字段）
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

  /**
   * 初始化默认配置（备用）
   */
  private function initDefaultConfig()
  {
    $now =date("Y-m-d H:i:s", time());
    $sql = "INSERT INTO v_website (id, site_title, site_desc, update_time) 
                VALUES (1, '免费视频解析系统', '专业的视频解析工具', :update_time)";
    $stmt = DBUtils::prepare($sql);
    $stmt->bindValue(':update_time', $now, \SQLITE3_INTEGER);
    $stmt->execute();
  }
}
