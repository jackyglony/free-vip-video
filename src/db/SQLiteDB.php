<?php

  namespace src\db;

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
