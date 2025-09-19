<?php

require_once 'Database.php';

class Category extends Database
{
    public function getCategories()
    {
        $sql = "SELECT category_id, name FROM categories ORDER BY name ASC";
        return $this->executeQuery($sql);
    }
}

