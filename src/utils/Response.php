<?php

namespace src\utils;

class Response
{


  /**
   * 格式化输出JSON并终止脚本运行
   * @param mixed $data 要编码的数据
   */
  public static function ajaxResult($data)
  {
    return self::jsonResponse(200, "操作成功", $data);
  }

  /**
   * 请求成功
   * @param string $message 提示信息
   */
  public static function success1($message)
  {
    return self::jsonResponse(200, $message, null);
  }

  /**
   * 请求成功
   * @param string $message 提示信息
   * @param array|object $data 响应数据
   */
  public static function success($message, $data)
  {
    return self::jsonResponse(200, $message, $data);
  }

  public static function error1(){
    return self::jsonResponse(500,"操作失败",null);
  }
  
  /**
   * 请求失败
   * @param string $message 提示信息
   * @param array|object $data 响应数据
   */
  public static function error($message,$code = 400)
  {
    return self::jsonResponse($code, $message, null);
  }

  /**
   * API请求：统一JSON格式响应（核心，接口开发必备）
   * @param int $code 状态码（200=成功，400=参数错误，404=接口不存在，500=服务器错误）
   * @param string $msg 提示信息
   * @param array $data 响应数据
   */
  public static function jsonResponse($code = 200, $msg = 'success', $data = null)
  {
    // 发送JSON响应头，告诉浏览器返回的是JSON数据
    header('Content-Type: application/json; charset=utf-8');
    // 发送HTTP状态码
    http_response_code($code);
    // 组装响应数组并转为JSON字符串输出
    $response = [
      'code' => $code,
      'msg' => $msg,
      'data' => $data,
      'timestamp' => time() // 时间戳
    ];
    // 中文不转义
    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit();
  }
}
