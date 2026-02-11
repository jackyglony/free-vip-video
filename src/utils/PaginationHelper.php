<?php

/**
 * 分页工具类
 * 功能：处理分页参数、计算偏移量、封装分页返回数据
 */

namespace src\utils;

class PaginationHelper
{
  /**
   * 处理分页参数（默认值+合法性校验）
   * @param int $page 当前页（默认1）
   * @param int $limit 每页条数（默认10，最大50）
   * @return array [page, limit, offset]
   */
  public static function handleParams($page = 1, $limit = 10):array
  {
    // 类型转换+默认值
    $page = intval($page) ?: 1;
    $limit = intval($limit) ?: 10;

    // 合法性校验（防止参数异常）
    $page = $page < 1 ? 1 : $page;
    $limit = $limit < 1 ? 10 : ($limit > 50 ? 50 : $limit);

    // 计算偏移量（SQLite分页用）
    $offset = ($page - 1) * $limit;

    //printf('page = %d , limit =%d , offset = %d ',$page,$limit,$offset);
    return [$page, $limit, $offset];
  }

  /**
   * 封装分页返回数据
   * @param array $list 当前页数据列表
   * @param int $total 总条数
   * @param int $page 当前页
   * @param int $limit 每页条数
   * @return array 分页数据
   */
  public static function wrapData($list, $total, $page, $limit)
  {
    // 计算总页数
    $totalPage = ceil($total / $limit);

    return [
      'list' => $list, // 当前页数据
      'pagination' => [
        'total' => $total, // 总条数
        'page' => $page, // 当前页
        'limit' => $limit, // 每页条数
        'totalPage' => $totalPage // 总页数
      ]
    ];
  }
}
