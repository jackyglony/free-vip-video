<style>
  .control-panel {
      display: grid;
      grid-template-columns: 1fr minmax(160px, auto) minmax(220px, auto);
      gap: 0.75rem;
      align-items: center;
      margin: 2rem 0;
      padding: 1rem;
      background: #f8f9fa;
      border-radius: 8px;
    }

    .parser-select {
      min-width: 130px;
      width: 100%;
    }

    .url-input {
      width: 100%;
    }

    .control-buttons {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
      width: 100%;
    }

    .control-button {
      flex: 1;
      min-width: 80px;
    }

    @media (max-width: 768px) {
      .control-panel {
        grid-template-columns: 1fr;
      }

      .control-buttons {
        justify-content: center;
      }

      .control-button {
        flex: 1 1 auto;
        min-width: 120px;
      }
    }

    @media (max-width: 480px) {
      .control-panel {
        padding: 0.5rem;
      }

      .control-button {
        min-width: 100%;
      }
    }
</style>
<div class="control-panel">
    <div class="url-input">
      <input type="text" class="form-control" id="videoUrlId" placeholder="请输入视频链接">
    </div>
    <div class="parser-select">
      <select class="form-control" id="pareserSelId">
        <?php
        if (!empty($videoParserList)) {
          foreach ($videoParserList as $item) {
            echo "<option value='{$item['url']}'>{$item['name']}</option>";
          }
        } else {
          // 无数据时的默认占位选项
          echo "<option value='' disabled selected>暂无可用解析接口</option>";
        }
        ?>
      </select>
    </div>
    <div class="control-buttons">
      <button type="button" class="btn btn-primary" onclick="onPlay()">播放</button>
      <button type="button" class="btn btn-info" onclick="onClear()">清空</button>
      <!-- <button type="button" class="btn btn-success" onclick="onOpenChecker()">接口检测</button> -->
    </div>
  </div>

  <script>
  
    function onPlay() {
      console.log('Play button clicked');
      const inputValue = document.getElementById('videoUrlId').value;
      if (inputValue.trim() === '') {
        Notify.message('请输入视频链接');
        return;
      }
      const selectElement = document.getElementById('pareserSelId');
      const selectedValue = selectElement.options[selectElement.selectedIndex].value;
      if (selectedValue.trim() === '') {
        Notify.message('请选择解析接口');
        return;
      }
      console.log('[controll:(120)]:: ', selectedValue);
      const playUrl = selectedValue + encodeURIComponent(inputValue);
      // 更新iframe窗口
      const iframeView = document.getElementById('frameId');
      if (iframeView) {
        iframeView.src = playUrl;
      }
    }

    function onClear() {
      document.getElementById('videoUrlId').value = "";
    }
  </script>
