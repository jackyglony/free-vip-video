/**
 * Toast 轻提示方法
 * @param {string} msg 提示文本
 * @param {string} type 类型：success/error/info（默认info）
 * @param {number} duration 显示时长（毫秒，默认2000）
 */
function showToast(msg, type = 'info', duration = 2000) {
  // 移除已存在的 Toast（避免重复）
  const oldToast = document.querySelector('.toast-container');
  if (oldToast) {
    document.body.removeChild(oldToast);
  }

  // 创建 Toast 容器
  const container = document.createElement('div');
  container.className = 'toast-container';

  // 创建 Toast 元素
  const toast = document.createElement('div');
  toast.className = `toast ${type}`;
  toast.innerText = msg;
  container.appendChild(toast);

  // 添加到页面
  document.body.appendChild(container);

  // 显示 Toast（触发过渡动画）
  setTimeout(() => {
    toast.classList.add('show');
  }, 10);

  // 自动隐藏
  setTimeout(() => {
    toast.classList.remove('show');
    // 动画结束后移除元素
    setTimeout(() => {
      document.body.removeChild(container);
    }, 300);
  }, duration);
}

// 简化调用
function showSuccessToast(msg, duration = 2000) {
  showToast(msg, 'success', duration);
}
function showErrorToast(msg, duration = 2000) {
  showToast(msg, 'error', duration);
}
function showInfoToast(msg, duration = 2000) {
  showToast(msg, 'info', duration);
}


/**
 * 自定义确认弹窗
 * @param {string} msg 确认提示文本
 * @param {function} confirmCallback 确认回调函数
 * @param {function} cancelCallback 取消回调函数（可选）
 * @param {string} title 弹窗标题（可选，默认"提示"）
 */
function showConfirm(msg, confirmCallback, cancelCallback = null, title = '提示') {
    // 移除已存在的确认弹窗（避免重复）
    const oldMask = document.querySelector('.confirm-mask');
    const oldConfirm = document.querySelector('.confirm-container');
    if (oldMask) document.body.removeChild(oldMask);
    if (oldConfirm) document.body.removeChild(oldConfirm);

    // 创建遮罩层
    const mask = document.createElement('div');
    mask.className = 'confirm-mask';
    document.body.appendChild(mask);

    // 创建确认弹窗容器
    const container = document.createElement('div');
    container.className = 'confirm-container';

    // 弹窗头部
    const header = document.createElement('div');
    header.className = 'confirm-header';
    header.innerText = title;
    container.appendChild(header);

    // 弹窗内容
    const content = document.createElement('div');
    content.className = 'confirm-content';
    content.innerText = msg;
    container.appendChild(content);

    // 弹窗底部按钮
    const footer = document.createElement('div');
    footer.className = 'confirm-footer';

    // 取消按钮
    const cancelBtn = document.createElement('button');
    cancelBtn.className = 'confirm-btn cancel';
    cancelBtn.innerText = '取消';
    cancelBtn.onclick = function() {
        // 隐藏弹窗
        mask.classList.remove('show');
        container.classList.remove('show');
        // 延迟移除元素（避免动画卡顿）
        setTimeout(() => {
            document.body.removeChild(mask);
            document.body.removeChild(container);
        }, 300);
        // 执行取消回调
        if (typeof cancelCallback === 'function') {
            cancelCallback();
        }
    };
    footer.appendChild(cancelBtn);

    // 确认按钮
    const confirmBtn = document.createElement('button');
    confirmBtn.className = 'confirm-btn confirm';
    confirmBtn.innerText = '确认';
    confirmBtn.onclick = function() {
        // 隐藏弹窗
        mask.classList.remove('show');
        container.classList.remove('show');
        setTimeout(() => {
            document.body.removeChild(mask);
            document.body.removeChild(container);
        }, 300);
        // 执行确认回调
        if (typeof confirmCallback === 'function') {
            confirmCallback();
        }
    };
    footer.appendChild(confirmBtn);

    container.appendChild(footer);
    document.body.appendChild(container);

    // 显示弹窗（触发动画）
    setTimeout(() => {
        mask.classList.add('show');
        container.classList.add('show');
    }, 10);

    // 点击遮罩层关闭弹窗（可选）
    mask.onclick = function(e) {
        if (e.target === mask) {
            cancelBtn.click();
        }
    };
}