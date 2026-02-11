<style>
  .player-extras {
    display: flex;
    flex-direction: column;
    gap: 1rem;
  }

  .player-hints {
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 1rem;
    align-items: center;
    padding: 1rem;
    margin-bottom: 0.5rem;
    background: #f6f7fb;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
  }

  .hint-group {
    display: flex;
    flex-direction: column;
    gap: 0.35rem;
  }

  .hint-title {
    font-weight: 600;
    color: #111827;
  }

  .hint-list {
    margin: 0;
    padding-left: 1rem;
    color: #374151;
    font-size: 0.95rem;
    display: grid;
    gap: 0.25rem;
  }

  .hint-actions {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
    justify-content: flex-end;
  }

  .hint-badge {
    padding: 0.35rem 0.75rem;
    background: #e8f0fe;
    color: #1d4ed8;
    border-radius: 999px;
    border: 1px solid #c7d2fe;
    font-size: 0.9rem;
  }

  .video-platforms {
    border-radius: 10px;
    padding: 1rem;
    margin: 0.5rem;
    background: #f6f7fb;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
  }


  @media (max-width: 768px) {
    .player-hints {
      grid-template-columns: 1fr;
    }

    .hint-actions {
      justify-content: flex-start;
    }

    .video-platforms {
      padding: 0.75rem;
    }
  }
</style>
<?php
$videoSites = [
  ['label' => '优酷', 'url' => 'https://www.youku.com/', 'logo' => "asset.php/img/youkulogo.png"],
  ['label' => '爱奇艺', 'url' => 'https://www.iqiyi.com/', 'logo' => 'asset.php/img/iqiyilogo.png'],
  ['label' => '腾讯视频', 'url' => 'https://v.qq.com/', 'logo' => 'asset.php/img/qqlogo.png'],
  ['label' => '芒果TV', 'url' => 'https://www.mgtv.com/', 'logo' => 'asset.php/img/hunantvlogo.png'],
  ['label' => '哔哩哔哩', 'url' => 'https://www.bilibili.com/', 'logo' => 'asset.php/img/bilibili.png'],
  ['label' => '搜狐视频', 'url' => 'https://tv.sohu.com/', 'logo' => 'asset.php/img/sohulogo.png'],
  ['label' => '乐视视频', 'url' => 'http://www.le.com/', 'logo' => 'asset.php/img/letvlogo.png'],
  ['label' => 'PPTV', 'url' => 'http://www.pptv.com/', 'logo' => 'asset.php/img/pptv.png'],
  ['label' => '风行视频', 'url' => 'http://www.fun.tv/', 'logo' => 'asset.php/img/fengxing.png']
];
?>
<div class="player-extras">
  <div class="player-hints">
    <div class="hint-group">
      <div class="hint-title">播放小贴士</div>
      <ul class="hint-list">
        <li>优先选择“推荐线路”，解析更稳定。</li>
        <li>b23 短链接请换成浏览器地址栏完整链接。</li>
        <li>播放异常时，可尝试切换线路或重新检测。</li>
      </ul>
    </div>
  </div>

  <div class="video-platforms">
    <div class="hint-title">支持平台：</div>
    <div class="flex-line " style="gap: 15px; flex-wrap: wrap;">
      <?php foreach ($videoSites as $site): ?>
        <span class="video-platforms" onclick="window.open('<?php echo $site['url']; ?>', '_blank')"> 
          <img src="<?php echo $site['logo']; ?>" alt="<?php echo $site['label']; ?>" 
               style="height:32px; vertical-align: middle; margin-left: 4px;" />
        </span>
      <?php endforeach; ?>
    </div>
  </div>
</div>