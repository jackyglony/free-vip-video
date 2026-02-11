<?php

namespace src\model;

use src\db\DBUtils;

/**
 * 用户留言板信息
 */
class CommentModel
{

  /**
   * 留言内容
   * @param string $comment 留言内容
   * @param string $userIp 用户IP
   * @param string $userAgent 用户设备信息
   * @return bool
   */
  public function saveComment($comment, $userIp, $userAgent): bool
  {
    try {
      //
      $insertSql = "INSERT INTO v_comment (user_ip, user_agent, comment, create_time) VALUES (?, ?, ?, ?)";
      // 执行预处理，添加调试：若prepare失败，打印SQL错误
      $stmt = DBUtils::prepare($insertSql);
      if ($stmt === false) {
        //$db = DBUtils::instance();
        //echo "SQL预处理失败！错误信息：" . $db->lastErrorMsg();
        return false;
      }

      // 过滤评论内容（替代序列化），IP/Agent简单过滤
      $userIp = addslashes(trim($userIp));
      $userAgent = addslashes(trim(substr($userAgent, 0, 255)));// 截断过长UA，避免存储冗余
      $handleComment = addslashes(trim($comment));
      $createTime = date("Y-m-d H:i:s");
      //echo "createTime = ". $createTime;
      // 执行预处理语句，添加调试  sqlite3 不支持直接传参
      $stmt->bindValue(1, $userIp, \SQLITE3_TEXT);
      $stmt->bindValue(2, $userAgent, \SQLITE3_TEXT);
      $stmt->bindValue(3, $handleComment, \SQLITE3_TEXT);
      $stmt->bindValue(4, $createTime, \SQLITE3_INTEGER);
      $result = $stmt->execute();
      if ($result === false) {
        //$db = DBUtils::instance();
        //echo "SQL执行失败！错误信息：" . $db->lastErrorMsg();;
        return false;
      }
      return true;
    } catch (\Exception $e) {
      // 捕获所有异常，打印错误信息
      //echo "保存评论异常：" . $e->getMessage();
      return false;
    }
  }
}
