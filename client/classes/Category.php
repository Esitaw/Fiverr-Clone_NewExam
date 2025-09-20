<?php
/**
 * Class for handling Categories, Subcategories, and linking them with Proposals.
 */
class Category extends Database {

    /** Add a new category */
    public function addCategory($name) {
        // Prevent duplicate category
        $existing = $this->executeQuerySingle("SELECT * FROM categories WHERE category_name = ?", [$name]);
        if ($existing) {
            return false; // already exists
        }
        $sql = "INSERT INTO categories (category_name) VALUES (?)";
        return $this->executeNonQuery($sql, [$name]);
    }

    /** Add a new subcategory */
    public function addSubcategory($category_id, $name) {
        // Prevent duplicate subcategory in same category
        $existing = $this->executeQuerySingle("SELECT * FROM subcategories WHERE category_id = ? AND subcategory_name = ?", [$category_id, $name]);
        if ($existing) {
            return false; // already exists
        }
        $sql = "INSERT INTO subcategories (category_id, subcategory_name) VALUES (?, ?)";
        return $this->executeNonQuery($sql, [$category_id, $name]);
    }

    /** Get all categories */
    public function getCategories() {
        $sql = "SELECT * FROM categories ORDER BY category_name ASC";
        return $this->executeQuery($sql);
    }

    /** Get single category by ID */
    public function getCategoryById($category_id) {
        $sql = "SELECT * FROM categories WHERE category_id = ?";
        return $this->executeQuerySingle($sql, [$category_id]);
    }

    /** Get subcategories by category */
    public function getSubcategories($category_id) {
        $sql = "SELECT * FROM subcategories WHERE category_id = ? ORDER BY subcategory_name ASC";
        return $this->executeQuery($sql, [$category_id]);
    }

    /** Get single subcategory by ID */
    public function getSubcategoryById($subcategory_id) {
        $sql = "SELECT * FROM subcategories WHERE subcategory_id = ?";
        return $this->executeQuerySingle($sql, [$subcategory_id]);
    }

    /** Get all categories with subcategories (for dropdown menus) */
    public function getCategoriesWithSubcategories() {
        $sql = "SELECT c.category_id, c.category_name, s.subcategory_id, s.subcategory_name
                FROM categories c
                LEFT JOIN subcategories s ON c.category_id = s.category_id
                ORDER BY c.category_name ASC, s.subcategory_name ASC";

        $rows = $this->executeQuery($sql);
        $data = [];

        foreach ($rows as $row) {
            $cid = $row['category_id'];
            if (!isset($data[$cid])) {
                $data[$cid] = [
                    'category_id' => $cid,
                    'category_name' => $row['category_name'],
                    'subcategories' => []
                ];
            }
            if (!empty($row['subcategory_id'])) {
                $data[$cid]['subcategories'][] = [
                    'subcategory_id' => $row['subcategory_id'],
                    'subcategory_name' => $row['subcategory_name']
                ];
            }
        }
        return $data;
    }

    /** Update category */
    public function updateCategory($category_id, $name) {
        $sql = "UPDATE categories SET category_name = ? WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$name, $category_id]);
    }

    /** Update subcategory */
    public function updateSubcategory($subcategory_id, $name) {
        $sql = "UPDATE subcategories SET subcategory_name = ? WHERE subcategory_id = ?";
        return $this->executeNonQuery($sql, [$name, $subcategory_id]);
    }

    /** Delete category (cascade deletes subcategories + proposals if FK is ON) */
    public function deleteCategory($category_id) {
        $sql = "DELETE FROM categories WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$category_id]);
    }

    /** Delete subcategory */
    public function deleteSubcategory($subcategory_id) {
        $sql = "DELETE FROM subcategories WHERE subcategory_id = ?";
        return $this->executeNonQuery($sql, [$subcategory_id]);
    }

    /** Assign category & subcategory to a proposal */
    public function assignToProposal($proposal_id, $category_id, $subcategory_id = null) {
        $sql = "UPDATE proposals SET category_id = ?, subcategory_id = ? WHERE proposal_id = ?";
        return $this->executeNonQuery($sql, [$category_id, $subcategory_id, $proposal_id]);
    }

    /** Get proposals by category */
    public function getProposalsByCategory($category_id) {
        $sql = "SELECT p.*, c.category_name, s.subcategory_name
                FROM proposals p
                LEFT JOIN categories c ON p.category_id = c.category_id
                LEFT JOIN subcategories s ON p.subcategory_id = s.subcategory_id
                WHERE p.category_id = ?";
        return $this->executeQuery($sql, [$category_id]);
    }

    /** Get proposals by subcategory */
    public function getProposalsBySubcategory($subcategory_id) {
        $sql = "SELECT p.*, c.category_name, s.subcategory_name
                FROM proposals p
                LEFT JOIN categories c ON p.category_id = c.category_id
                LEFT JOIN subcategories s ON p.subcategory_id = s.subcategory_id
                WHERE p.subcategory_id = ?";
        return $this->executeQuery($sql, [$subcategory_id]);
    }
}
?>
