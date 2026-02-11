<?php
  require_once 'config.php';


/**
 * 封装sqlite插入、更新、删除和查询SQLite数据库的类
 */
class SQLiteDB extends \SQLite3
{

  public function __construct($filename)
  {
    // $this->db = new PDO('sqlite:' . $filename);
    // $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //parent::__construct($filename);
    try {
      //打开数据库文件
      $this->open($filename);
    } catch (\Exception $e) {
      die($e->getMessage());
    }
  }

  public function insert($table, $data)
  {
    $columns = array_keys($data);
    $placeholders = array_map(array($this, 'placeholder'), $columns);
    $sql = "INSERT INTO {$table} (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";
    return $this->query($sql);
  }

  public function update($table, $data, $where)
  {
    $sets = array_map(array($this, 'set'), $data);
    $sql = "UPDATE {$table} SET " . implode(', ', $sets) . " WHERE " . $where;
    return $this->query($sql);
  }

  public function delete($table, $where)
  {
    $sql = "DELETE FROM {$table} WHERE " . $where;
    return $this->query($sql);
  }

  public function select($table, $fields, $where = null)
  {
    $fields = is_array($fields) ? implode(', ', $fields) : $fields;
    $sql = "SELECT {$fields} FROM {$table}";
    if ($where) {
      $sql .= " WHERE " . $where;
    }
    return $this->query($sql);
  }

  private function placeholder($column)
  {
    return ':' . $column;
  }

  private function set($column)
  {
    return $column . ' = :' . $column;
  }
}


/**
 * 数据库操作类
 * 封装常用的增删改查操作
 * 使用单例模式，确保只有一个数据库连接实例
 * DBUtils::queryList("select * from ay_content where scode=$old_scode");
 * DBUtils::count("select * from ay_content where acode='en' and title='{$v['title']}'");
 * DBUtils::querySingle('select last_insert_rowid() from ay_content LIMIT 1');
 * DBUtils::queryRow("select * from ay_content_ext where contentid={$id} LIMIT 1");
 * DBUtils::execute(sql语句);
 */
class DBUtils
{

  private static $db;

  // 私有化构造方法，防止外部new（单例模式）
  private function __construct() {}
  // 私有化克隆方法，防止外部克隆（单例模式）
  private function __clone() {}

  /**
   * 单例获取数据库实例
   * @return \SQLite3|false 成功返回数据库实例，失败返回false
   */
  public static function instance()
  {
    // 检测SQLite3扩展是否启用（必做，否则直接失败）
    if (!class_exists('\SQLite3')) {
      trigger_error("SQLite3扩展未启用，请先在php.ini中开启", E_USER_ERROR);
      return false;
    }

    // 单例逻辑：仅在实例不存在时创建
    if (!self::$db) {
      $dbAbsolutePath = DB_PATH;
      // 确保数据库目录存在，不存在则创建（避免文件无法写入）
      $dbDir = dirname($dbAbsolutePath);
      if (!is_dir($dbDir)) {
        mkdir($dbDir, 0755, true); // 递归创建目录，权限755
      }
      // 3. 创建数据库连接实例
      self::$db = new SQLiteDB($dbAbsolutePath);
      // 4. 检测连接是否成功（SQLite3连接失败时实例会为false）
      if (self::$db === false) {
        trigger_error("数据库连接失败：无法创建/打开 " . $dbAbsolutePath, E_USER_ERROR);
        return false;
      }
    }

    //返回数据库实例
    return self::$db;
  }


  /**
   * 预处理SQL语句（支持?占位符，防止SQL注入）
   * @param string $sql 带?占位符的SQL语句
   * @return \SQLite3Stmt|false 预处理语句对象/失败返回false
   */
  public static function prepare(string $sql)
  {
    $dbInstance = self::instance();
    // 数据库实例获取失败，直接返回false
    if (!$dbInstance) return false;
    // 执行SQLite3原生prepare方法，返回预处理对象
    return $dbInstance->prepare($sql);
  }

  /**
   * 创建表
   * @param string $sql
   */
  public static function create($sql)
  {
    self::instance();
    $result = @self::$db->query($sql);
    if ($result) {
      return true;
    }
    return false;
  }


  public static function insert($sql)
  {
    self::instance();
    return @self::$db->execute($sql);
  }


  /**
   * 执行增删改操作
   * @param string $sql
   */
  public static function execute($sql)
  {
    self::instance();
    return @self::$db->exec($sql);
    $result = @self::$db->exec($sql);
    if ($result) {
      return true;
    }
    return false;
  }

  /**
   * 获取记录条数
   * @param string $sql
   * @return int
   */
  public static function count($sql)
  {
    self::instance();
    $result = @self::$db->querySingle($sql);
    return $result ? $result : 0;
  }

  /**
   * 查询单个字段
   * @param string $sql
   * @return void|string
   */
  public static function querySingle($sql)
  {
    self::instance();
    $result = @self::$db->querySingle($sql);
    return $result ? $result : '';
  }

  /**
   * 查询单条记录
   * @param string $sql
   * @return array
   */
  public static function queryRow($sql)
  {
    self::instance();
    $result = @self::$db->querySingle($sql, true);
    return $result;
  }

  /**
   * 获取插入id
   * @param $table
   * @return mixed
   */
  public static function getLastInsertId($table)
  {
    return self::$db->querySingle('select last_insert_rowid() from ' . $table . ' LIMIT 1');
  }

  /**
   * 查询多条记录
   * @param string $sql
   * @return array
   */
  public static function queryList(string $sql): array
  {
    $dbInstance = self::instance();
    if (!$dbInstance) return [];
    $result = $dbInstance->query($sql);
    $dataList = [];
    while ($row = $result->fetchArray(\SQLITE3_ASSOC)) {
      $dataList[] = $row;
    }
    return $dataList;
  }

  public static function exec(string $sql)
  {
    $dbInstance = self::instance();
    if (!$dbInstance) return false;
    return $dbInstance->exec($sql);
  }

  public static function lastInsertRowID()
  {
    $dbInstance = self::instance();
    if (!$dbInstance) return 0;
    return $dbInstance->lastInsertRowID();
  }
}


?>