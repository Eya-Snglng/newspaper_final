<?php

require_once 'Database.php';

class Category extends Database
{
    /**
     * Returns all categories ordered by name.
     * @return array
     */
    public function getCategories()
    {
        $sql = "SELECT category_id, name, description, created_at FROM categories ORDER BY name ASC";
        return $this->executeQuery($sql);
    }

    /**
     * Returns one category by id.
     */
    public function getCategoryById($category_id)
    {
        $sql = "SELECT category_id, name, description, created_at FROM categories WHERE category_id = ?";
        return $this->executeQuerySingle($sql, [$category_id]);
    }

    /**
     * Checks if a category name already exists (case-insensitive).
     */
    public function categoryNameExists($name)
    {
        $sql = "SELECT COUNT(*) as cnt FROM categories WHERE LOWER(name) = LOWER(?)";
        $row = $this->executeQuerySingle($sql, [$name]);
        return isset($row['cnt']) ? ((int)$row['cnt'] > 0) : false;
    }

    /**
     * Creates a new category.
     */
    public function createCategory($name, $description = null)
    {
        $sql = "INSERT INTO categories (name, description) VALUES (?, ?)";
        return $this->executeNonQuery($sql, [$name, $description]);
    }

    /**
     * Updates an existing category.
     */
    public function updateCategory($category_id, $name, $description = null)
    {
        $sql = "UPDATE categories SET name = ?, description = ? WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$name, $description, $category_id]);
    }

    /**
     * Deletes a category (articles retain NULL category).
     */
    public function deleteCategory($category_id)
    {
        $sql = "DELETE FROM categories WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$category_id]);
    }
}

