<?php

/**
 * 首页控制器
 * 处理首页相关请求，整合用户列表数据
 */

namespace src\controller;

use src\service\HomeService;
use src\utils\Response;

class HomeController
{
  private $homeService;


  public function __construct()
  {
    $this->homeService = new HomeService();
  }

  /**
   * 首页展示方法（整合用户列表数据）
   */
  public function index()
  {
    error_log("首页控制类-->");
    $webSiteInfo = $this->homeService -> getConfig();
    // 调用用户服务，获取处理后的用户列表数据
    $videoParserList = $this->homeService->getVedioOption();

    $totalNum = $this->homeService->getTotalVisit();

    // 渲染首页视图，传递用户列表数据
    $viewFile = __DIR__ . '/../view/home/index.php';
    if (file_exists($viewFile)) {
      // 把变量暴露给视图（视图中可直接使用$videoParserList）
      require $viewFile;
    } else {
      header("HTTP/1.1 500 Internal Server Error");
      echo "<h1>500 - 首页视图文件不存在</h1>";
      return;
    }

    // 切断前端响应，后续代码后台异步执行（关键！）
    // fastcgi_finish_request：PHP专属，立即返回响应给浏览器，结束页面渲染
    if (function_exists('fastcgi_finish_request')) {
      fastcgi_finish_request();
    }

    // 异步执行：保存访问量（后台运行，不影响前端）
    try {
      $this->homeService->countPV();
    } catch (\Exception $e) {
      // 异步执行，忽略所有异常（不影响主流程，可日志记录）
      error_log("访问量统计失败：" . $e->getMessage());
    }
  }

  public function submitComment()
  {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
      Response::error('不支持请求类型',500);
      return;
    }
    $comment = $_POST['comment'] ?? ''; // 或者使用更安全的方式如 filter_input()
    // 4. 调用服务层处理数据（例如保存到数据库）
    $result = $this->homeService->saveComment($comment);

    // 5. 返回响应（可以根据结果返回成功或失败页面）
    if ($result) {
      Response::success1('提交成功');
    } else {
      Response::error1();
    }
  }
}
