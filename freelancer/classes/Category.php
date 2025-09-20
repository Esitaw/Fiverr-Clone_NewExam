<?php
/**
 * Category class for managing categories and subcategories
 * for the freelancer side of the platform.
 * Inherits CRUD operations from the Database class.
 */
class Category extends Database {

    /**
     * Get all categories
     * @return array List of categories
     */
    public function getCategories() {
        $sql = "SELECT * FROM categories ORDER BY category_name ASC";
        return $this->executeQuery($sql);
    }

    /**
     * Get all subcategories for a specific category
     * @param int $category_id
     * @return array List of subcategories
     */
    public function getSubcategories($category_id) {
        $sql = "SELECT * FROM subcategories WHERE category_id = ? ORDER BY subcategory_name ASC";
        return $this->executeQuery($sql, [$category_id]);
    }

    /**
     * Get a single category by ID
     * @param int $category_id
     * @return array|null Category data or null if not found
     */
    public function getCategoryById($category_id) {
        $sql = "SELECT * FROM categories WHERE category_id = ?";
        return $this->executeQuerySingle($sql, [$category_id]);
    }

    /**
     * Get a single subcategory by ID
     * @param int $subcategory_id
     * @return array|null Subcategory data or null if not found
     */
    public function getSubcategoryById($subcategory_id) {
        $sql = "SELECT * FROM subcategories WHERE subcategory_id = ?";
        return $this->executeQuerySingle($sql, [$subcategory_id]);
    }

    /**
     * Add a new category
     * @param string $category_name
     * @return int Rows affected
     */
    public function addCategory($category_name) {
        $sql = "INSERT INTO categories (category_name) VALUES (?)";
        return $this->executeNonQuery($sql, [$category_name]);
    }

    /**
     * Add a new subcategory
     * @param int $category_id
     * @param string $subcategory_name
     * @return int Rows affected
     */
    public function addSubcategory($category_id, $subcategory_name) {
        $sql = "INSERT INTO subcategories (category_id, subcategory_name) VALUES (?, ?)";
        return $this->executeNonQuery($sql, [$category_id, $subcategory_name]);
    }
    
    /**
     * Delete a category
     * @param int $category_id
     * @return int Rows affected
     */
    public function deleteCategory($category_id) {
        $sql = "DELETE FROM categories WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$category_id]);
    }

    /**
     * Delete a subcategory
     * @param int $subcategory_id
     * @return int Rows affected
     */
    public function deleteSubcategory($subcategory_id) {
        $sql = "DELETE FROM subcategories WHERE subcategory_id = ?";
        return $this->executeNonQuery($sql, [$subcategory_id]);
    }
}
?>
