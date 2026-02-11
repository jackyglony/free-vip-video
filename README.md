## Free Video 

[演示地址](http://vip88.ccccocccc.cc/?i=1)

### 环境配置
 + PHP 7.0 及以上版本（支持命名空间、spl_autoload_register()）
 + 安装 Web 服务器（Apache 或 Nginx）
 + 根目录指向项目的public目录

```
free-video/  # 项目根目录
├── public/               # 公开访问目录
├── src/                  # 核心业务代码目录
│   ├── controller/       # 控制器层（接收请求、返回响应）
│   │   └── UserController.php
│   │   └── AdminController.php
│   ├── service/          # 服务层（处理核心业务逻辑）
│   │   └── UserService.php
│   │   └── AdminService.php
│   ├── model/            # 模型层（数据模型，此处简化为模拟数据）
│   │   └── UserModel.php
│   └── view/             # 视图层（前端界面模板）
│       ├── user/
│       │     └── list.php  # 用户列表视图
│       ├── home/
│       │   └── index.php       # 新增：首页视图
│       └── admin/
│           └── index.php       # 新增：管理界面视图
├── assets/               # 资源文件
│    ├── img
│    ├── js
├── data/                 # 数据文件
│    ├── data.db3         # sqlite 数据文件
│    ├── test.db3         # 测试数据文件,salt="57423" 后端登录账户密码admin/123456
└── autoload.php          # 自动加载文件（无需手动require，简化引入）
└── index.php             # 入口文件（唯一入口）
```


配合nginx / apache 实现public/index.php ,访问：http://localhost/admin
```php
<?php
/**
 * 项目入口文件
 * 新增：通过URL路径判断是否进入管理界面
 */

// 引入自动加载文件
require __DIR__ . '/../autoload.php';

// 获取当前访问的URL路径（去除域名和查询参数）
$requestUri = $_SERVER['REQUEST_URI'];
// 去除查询参数（?后面的内容）
$path = strtok($requestUri, '?');
// 规范化路径（去除首尾斜杠）
$path = trim($path, '/');

// 核心判断：路径是否包含admin
if (strpos($path, 'admin') === 0) {
    // 进入管理界面
    $controllerFullName = 'src\\controller\\AdminController';
    $actionName = 'index';
} else {
    // 进入首页
    $viewFile = __DIR__ . '/../src/view/home/index.php';
    if (file_exists($viewFile)) {
        require $viewFile;
        exit;
    } else {
        $controllerFullName = 'src\\controller\\UserController';
        $actionName = 'list';
    }
}

// 执行控制器方法
if (class_exists($controllerFullName) && method_exists($controllerFullName, $actionName)) {
    $controller = new $controllerFullName();
    $controller->$actionName();
} else {
    header("HTTP/1.1 404 Not Found");
    echo "<h1>404 - 控制器或方法不存在</h1>";
}
```

-- 配置 Web 服务器（实现 URL 重写，隐藏 index.php）
Apache 服务器：在public目录下新建 .htaccess 文件，内容如下：
```xml
<IfModule mod_rewrite.c>
    # 开启URL重写
    RewriteEngine On
    # 设定网站根目录
    RewriteBase /
    # 如果请求的文件或目录不存在，转发到index.php
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php/$1 [L,QSA]
</IfModule>
```
Nginx 配置文件中（nginx.conf 或站点配置）添加如下配置
```nginx
location / {
    root   你的项目public目录路径;
    index  index.php index.html index.htm;
    # URL重写规则
    if (!-e $request_filename) {
        rewrite ^(.*)$ /index.php/$1 last;
        break;
    }
}

# PHP解析配置
location ~ \.php$ {
    fastcgi_pass   127.0.0.1:9000;
    fastcgi_index  index.php;
    fastcgi_param  SCRIPT_FILENAME  $document_root$fastcgi_script_name;
    include        fastcgi_params;
}
```