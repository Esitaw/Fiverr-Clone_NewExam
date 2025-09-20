<?php  
/**
 * Class for handling Proposal-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Proposal extends Database {

    /**
     * Creates a new Proposal.
     * Includes category and subcategory classification.
     */
    public function createProposal($user_id, $description, $image, $min_price, $max_price, $category_id = null, $subcategory_id = null) {
        $sql = "INSERT INTO proposals 
                   (user_id, description, image, min_price, max_price, category_id, subcategory_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        return $this->executeNonQuery($sql, [
            $user_id, $description, $image, $min_price, $max_price, $category_id, $subcategory_id
        ]);
    }

    /**
     * Retrieves proposals (all or one by ID).
     */
    public function getProposals($id = null) {
        if ($id) {
            $sql = "SELECT p.*, u.username, u.display_picture,
                           c.category_name, s.subcategory_name
                    FROM proposals p
                    JOIN fiverr_clone_users u ON p.user_id = u.user_id
                    LEFT JOIN categories c ON p.category_id = c.category_id
                    LEFT JOIN subcategories s ON p.subcategory_id = s.subcategory_id
                    WHERE p.proposal_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }

        $sql = "SELECT p.*, u.username, u.display_picture,
                       c.category_name, s.subcategory_name,
                       p.date_added AS proposals_date_added
                FROM proposals p
                JOIN fiverr_clone_users u ON p.user_id = u.user_id
                LEFT JOIN categories c ON p.category_id = c.category_id
                LEFT JOIN subcategories s ON p.subcategory_id = s.subcategory_id
                ORDER BY p.date_added DESC";
        return $this->executeQuery($sql);
    }

    /**
     * Get proposals created by a specific user.
     */
    public function getProposalsByUserID($user_id) {
        $sql = "SELECT p.*, u.username, u.display_picture,
                       c.category_name, s.subcategory_name,
                       p.date_added AS proposals_date_added
                FROM proposals p
                JOIN fiverr_clone_users u ON p.user_id = u.user_id
                LEFT JOIN categories c ON p.category_id = c.category_id
                LEFT JOIN subcategories s ON p.subcategory_id = s.subcategory_id
                WHERE p.user_id = ?
                ORDER BY p.date_added DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    /**
     * Get proposals filtered by category.
     */
    public function getProposalsByCategory($category_id) {
        $sql = "SELECT p.*, u.username, u.display_picture,
                       c.category_name, s.subcategory_name,
                       p.date_added AS proposals_date_added
                FROM proposals p
                JOIN fiverr_clone_users u ON p.user_id = u.user_id
                LEFT JOIN categories c ON p.category_id = c.category_id
                LEFT JOIN subcategories s ON p.subcategory_id = s.subcategory_id
                WHERE p.category_id = ?
                ORDER BY p.date_added DESC";
        return $this->executeQuery($sql, [$category_id]);
    }

    /**
     * Get proposals filtered by subcategory.
     */
    public function getProposalsBySubcategory($subcategory_id) {
        $sql = "SELECT p.*, u.username, u.display_picture,
                       c.category_name, s.subcategory_name,
                       p.date_added AS proposals_date_added
                FROM proposals p
                JOIN fiverr_clone_users u ON p.user_id = u.user_id
                LEFT JOIN categories c ON p.category_id = c.category_id
                LEFT JOIN subcategories s ON p.subcategory_id = s.subcategory_id
                WHERE p.subcategory_id = ?
                ORDER BY p.date_added DESC";
        return $this->executeQuery($sql, [$subcategory_id]);
    }

    /**
     * Updates an existing Proposal, including optional category/subcategory.
     */
    public function updateProposal($proposal_id, $description, $min_price, $max_price, $image = "", $category_id = null, $subcategory_id = null) {
        if (!empty($image)) {
            $sql = "UPDATE proposals 
                       SET description = ?, image = ?, min_price = ?, max_price = ?, 
                           category_id = ?, subcategory_id = ?
                     WHERE proposal_id = ?";
            return $this->executeNonQuery($sql, [
                $description, $image, $min_price, $max_price, $category_id, $subcategory_id, $proposal_id
            ]);
        } else {
            $sql = "UPDATE proposals 
                       SET description = ?, min_price = ?, max_price = ?, 
                           category_id = ?, subcategory_id = ?
                     WHERE proposal_id = ?";
            return $this->executeNonQuery($sql, [
                $description, $min_price, $max_price, $category_id, $subcategory_id, $proposal_id
            ]);
        }
    }

    /**
     * Increments the view count of a Proposal.
     */
    public function addViewCount($proposal_id) {
        $sql = "UPDATE proposals 
                   SET view_count = view_count + 1 
                 WHERE proposal_id = ?";
        return $this->executeNonQuery($sql, [$proposal_id]);
    }

    /**
     * Deletes a Proposal.
     */
    public function deleteProposal($id) {
        $sql = "DELETE FROM proposals WHERE proposal_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }
}
?>
