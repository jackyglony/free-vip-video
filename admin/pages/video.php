<?php

require_once 'service.php';
// 是否需要重定向
$redirect = false; 
// 处理用户操作
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';

  switch ($action) {
    // 添加用户
    case 'add':
      $newVideo = [
        'name' => trim($_POST['name'] ?? ''),
        'url' => trim($_POST['url'] ?? ''),
        'remark' => trim($_POST['remark'] ?? ''),
        'status' => intval($_POST['status'] ?? 1),
        'sort' => intval($_POST['sort'] ?? 0)
      ];
      saveVideoParserInfor($newVideo);
      $success = '用户添加成功';
      $redirect = true;
      break;

    // 编辑用户
    case 'edit':
      $id = $_POST['id'];
      $newVideo = [
        'name' => trim($_POST['name'] ?? ''),
        'url' => trim($_POST['url'] ?? ''),
        'remark' => trim($_POST['remark'] ?? ''),
        'status' => intval($_POST['status'] ?? 1),
        'sort' => intval($_POST['sort'] ?? 0)
      ];
      updateVideoParse($id, $newVideo);
      $success = '用户编辑成功';
      $redirect = true;
      break;

    // 删除用户
    case 'delete':
      $id = $_POST['id'];
      deleteVideo($id);
      $success = '用户删除成功';
      $redirect = true;
      break;
  }
}


// 获取分页参数
$pagenum = $_GET['pagenum'] ?? 1;
$limit = $_GET['limit'] ?? 10;

// 获取分页数据
$pageData = getVideoParseListByPage($pagenum, $limit);

$videoInfo = null;
if (isset($_GET['edit'])) {
  //获取要编辑的用户
  $videoInfo = getParseById($_GET['edit']);
}

?>

<?php if ($redirect): ?>
  <script>
    // JS重定向，清除edit参数
    window.location.href = '?page=video';
  </script>
  <?php exit; // 停止后续输出 
  ?>
<?php endif; ?>

<div class="iframe-container">
  <div class="header-actions">
    <h2>视频解析地址管理</h2>
    <hr>
    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#userModal">
      <i class="bi bi-plus"></i> 视频解析地址
    </button>
  </div>

  <!-- 解析地址列表 -->
  <table class="table-list">
    <thead>
      <tr>
        <th>ID</th>
        <th>解析名称</th>
        <th>解析接口地址</th>
        <th>状态</th>
        <th>排序</th>
        <th>最后更新时间</th>
        <th>操作</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($pageData['list'])): ?>
        <?php foreach ($pageData['list'] as $item): ?>
          <tr>
            <td><?= $item['id'] ?></td>
            <td><?= $item['name'] ?></td>
            <td title="<?= $item['url'] ?>"><?= mb_substr($item['url'], 0, 50, 'utf-8') ?>...</td>
            <td><?= $item['status_text'] == '启用' ? '<span class="status-enabled">启用</span>' : '<span class="status-disabled">禁用</span>' ?></td>
            <td><?= $item['sort'] ?></td>
            <td><?= $item['update_time_format'] ?></td>
            <td>
              <a href="?page=video&edit=<?= $item['id'] ?>" class="btn btn-sm btn-outline-primary">编辑</a>
              <button class="btn btn-sm btn-outline-danger delete-btn" data-id="<?= $item['id'] ?>">删除</button>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="7" class="empty-tip">暂无解析地址数据</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>

  <!-- 分页控件 -->
  <?php if ($pageData['pagination']['total'] > 0): ?>
    <div class="pagination">
      <a href="?page=video&pagenum=<?= $pageData['pagination']['page'] - 1 ?>&limit=<?= $pageData['pagination']['limit'] ?>"
        <?= $pageData['pagination']['page'] <= 1 ? 'class="disabled" onclick="return false;"' : '' ?>>
        上一页
      </a>
      <?php for ($i = 1; $i <= $pageData['pagination']['totalPage']; $i++): ?>
        <?php if ($i == $pageData['pagination']['page']): ?>
          <span class="active"><?= $i ?></span>
        <?php else: ?>
          <a href="?page=video&pagenum=<?= $i ?>&limit=<?= $pageData['pagination']['limit'] ?>"><?= $i ?></a>
        <?php endif; ?>
      <?php endfor; ?>
      <a href="?page=video&pagenum=<?= $pageData['pagination']['page'] + 1 ?>&limit=<?= $pageData['pagination']['limit'] ?>"
        <?= $pageData['pagination']['page'] >= $pageData['pagination']['totalPage'] ? 'class="disabled" onclick="return false;"' : '' ?>>
        下一页
      </a>
      <span>共 <?= $pageData['pagination']['total'] ?> 条</span>
    </div>
  <?php endif; ?>
</div>

<!-- 用户添加/编辑模态框 -->
<div class="modal fade" id="userModal" tabindex="-1" role="dialog" aria-labelledby="userModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="userModalLabel">
          <?= $videoInfo ? '编辑' : '添加' ?>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="form-container">
        <form id="editForm" method="POST">
          <div class="modal-body">

            <input type="hidden" name="action" value="<?= $videoInfo ? 'edit' : 'add' ?>">
            <?php if ($videoInfo): ?>
              <input type="hidden" name="id" value="<?= $videoInfo['id'] ?>">
            <?php endif; ?>

            <div class="form-group">
              <label for="parse_name">解析名称 <span style="color: red;">*</span></label>
              <input type="text" id="name" name="name" value="<?= $videoInfo ? $videoInfo['name'] : '' ?>" placeholder="如：抖音解析、快手解析" required>
            </div>
            <div class="form-group">
              <label for="parse_url">解析接口地址 <span style="color: red;">*</span></label>
              <input type="url" id="url" name="url" value="<?= $videoInfo ? $videoInfo['url'] : '' ?>" placeholder="如：https://api.example.com/url=" required>
              <div class="form-tip">请输入有效的URL地址，如包含参数请在解析参数中填写</div>
            </div>
            <div class="form-group">
              <label for="parse_params">解析参数（JSON格式）</label>
              <textarea id="remark" name="remark" placeholder='示例：{"type":"douyin","timeout":10}'><?= $videoInfo ? $videoInfo['remark'] : '' ?></textarea>
              <div class="form-tip">选填，解析接口所需的额外参数，需为合法JSON格式</div>
            </div>
            <div class="form-group">
              <label for="status">状态</label>
              <select id="status" name="status">
                <option value="1" <?= $videoInfo && $videoInfo['status'] == 1 ? 'selected' : '' ?>>启用</option>
                <option value="0" <?= $videoInfo && $videoInfo['status'] == 0 ? 'selected' : '' ?>>禁用</option>
              </select>
            </div>
            <div class="form-group">
              <label for="sort">排序</label>
              <input type="number" id="sort" name="sort" value="<?= $videoInfo ? $videoInfo['sort'] : '' ?>" min="0">
              <div class="form-tip">数字越大，列表中排序越靠前</div>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="clearEditParam()">取消</button>
            <button type="submit" class="btn btn-primary">保存</button>
          </div>

        </form>
      </div>

    </div>
  </div>
</div>

<!-- 删除确认模态框 -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteModalLabel">确认删除</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        确定要删除该项吗？此操作不可恢复。
        <form id="deleteForm" method="POST">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" id="deleteId" value="">
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>
        <button type="button" class="btn btn-danger" id="confirmDelete">删除</button>
      </div>
    </div>
  </div>
</div>

<script>
  //清除edit参数的函数
  function clearEditParam() {
    // 获取当前URL，移除edit参数
    const url = new URL(window.location);
    url.searchParams.delete('edit');
    // 更新URL（无刷新）
    window.history.replaceState({}, document.title, url);
    // 重置编辑状态
    window.editUser = null;
  }

  // 删除用户逻辑
  document.addEventListener('DOMContentLoaded', function() {
    const deleteBtns = document.querySelectorAll('.delete-btn');
    const deleteModal = document.getElementById('deleteModal');
    const deleteIdInput = document.getElementById('deleteId');
    const confirmDeleteBtn = document.getElementById('confirmDelete');
    const deleteForm = document.getElementById('deleteForm');

    deleteBtns.forEach(btn => {
      btn.addEventListener('click', function() {
        const userId = this.getAttribute('data-id');
        deleteIdInput.value = userId;
        $('#deleteModal')?.modal("show");
      });
    });

    confirmDeleteBtn.addEventListener('click', function() {
      deleteForm.submit();
    });

    $('#userModal').on('hide.bs.modal', function() {
      console.log('[video:(247)]:: userModal hide event')
      clearEditParam();
    })

    // 如果是编辑模式，打开模态框
    <?php if ($videoInfo): ?>
      console.log("打开modal ");
      $("#userModal").modal('show')
    <?php endif; ?>
  });
</script>