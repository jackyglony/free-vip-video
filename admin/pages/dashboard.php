<?php
require_once 'service.php';

$stats = getTotalVisit();

// 获取访问量分页数据
// 接收分页参数（GET请求，默认page=1，limit=10）
$page = $_GET['visit_page'] ?? 1; // 用visit_page区分其他分页参数，避免冲突
$limit = $_GET['visit_limit'] ?? 10;
// 查询访问量分页数据
$visitPageData = getVisitListByPage($page, $limit);

?>

<div class="iframe-container">
  <h2>仪表盘</h2>
  <hr>
  <!-- 统计卡片 -->
  <div class="stats-box">
    <div class="stat-item">
      <span class="label">总访问量</span>
      <span class="value"><?= $stats['totalVisit'] ?></span>
    </div>
    <div class="stat-item">
      <span class="label">今日访问量</span>
      <span class="value"><?= $stats['todayVisit'] ?></span>
    </div>
  </div>

  <!-- 新增：访问量分页列表模块 -->
  <div class="visit-module">
    <h3>最近访问记录</h3>
    <!-- 访问量列表 -->
    <table class="table-list">
      <thead>
        <tr>
          <th>ID</th>
          <th>访问IP</th>
          <th>访问设备/浏览器</th>
          <th>访问时间</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($visitPageData['list'])): ?>
          <?php foreach ($visitPageData['list'] as $item): ?>
            <tr>
              <td><?= $item['id'] ?></td>
              <td><?= $item['user_ip'] ?></td>
              <td title="<?= $item['user_agent'] ?>"><?= $item['user_agent'] ?></td>
              <td><?= $item['visit_time_format'] ?></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="4" class="empty-tip">暂无访问量数据</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>

    <!-- 访问量分页控件 -->
    <?php if ($visitPageData['pagination']['total'] > 0): ?>
      <div class="pagination">
        <!-- 上一页：参数用visit_page/visit_limit，避免冲突 -->
        <a href="?visit_page=<?= $visitPageData['pagination']['page'] - 1 ?>&visit_limit=<?= $visitPageData['pagination']['limit'] ?>"
          <?= $visitPageData['pagination']['page'] <= 1 ? 'class="disabled" onclick="return false;"' : '' ?>>
          上一页
        </a>

        <!-- 页码 -->
        <?php for ($i = 1; $i <= $visitPageData['pagination']['totalPage']; $i++): ?>
          <?php if ($i == $visitPageData['pagination']['page']): ?>
            <span class="active"><?= $i ?></span>
          <?php else: ?>
            <a href="?visit_page=<?= $i ?>&visit_limit=<?= $visitPageData['pagination']['limit'] ?>"><?= $i ?></a>
          <?php endif; ?>
        <?php endfor; ?>

        <!-- 下一页 -->
        <a href="?visit_page=<?= $visitPageData['pagination']['page'] + 1 ?>&visit_limit=<?= $visitPageData['pagination']['limit'] ?>"
          <?= $visitPageData['pagination']['page'] >= $visitPageData['pagination']['totalPage'] ? 'class="disabled" onclick="return false;"' : '' ?>>
          下一页
        </a>

        <!-- 统计信息 -->
        <span>共 <?= $visitPageData['pagination']['total'] ?> 条</span>
      </div>
    <?php endif; ?>
  </div>
</div>