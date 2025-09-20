<?php  
/**
 * Class for handling Proposal-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Proposal extends Database {

    /**
     * Creates a new Proposal.
     * @param int $user_id The ID of the user who created the proposal.
     * @param string $description The proposal description.
     * @param string $image The uploaded image filename.
     * @param float $min_price Minimum price.
     * @param float $max_price Maximum price.
     * @param int|null $category_id Category ID.
     * @param int|null $subcategory_id Subcategory ID.
     * @return int Rows affected (1 if successful).
     */
    public function createProposal($user_id, $description, $image, $min_price, $max_price, $category_id = null, $subcategory_id = null) {
        $sql = "INSERT INTO Proposals (user_id, description, image, min_price, max_price, category_id, subcategory_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        return $this->executeNonQuery($sql, [
            $user_id, 
            $description, 
            $image, 
            $min_price, 
            $max_price, 
            $category_id, 
            $subcategory_id
        ]);
    }

    /**
     * Retrieves Proposals from the database.
     * @param int|null $id The Proposal ID to retrieve, or null for all Proposals.
     * @return array
     */
    public function getProposals($id = null) {
        if ($id) {
            $sql = "SELECT Proposals.*, fiverr_clone_users.*, 
                           Categories.category_name, Subcategories.subcategory_name,
                           Proposals.date_added AS proposals_date_added
                    FROM Proposals
                    LEFT JOIN fiverr_clone_users ON Proposals.user_id = fiverr_clone_users.user_id
                    LEFT JOIN Categories ON Proposals.category_id = Categories.category_id
                    LEFT JOIN Subcategories ON Proposals.subcategory_id = Subcategories.subcategory_id
                    WHERE Proposal_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }

        $sql = "SELECT Proposals.*, fiverr_clone_users.*, 
                       Categories.category_name, Subcategories.subcategory_name,
                       Proposals.date_added AS proposals_date_added
                FROM Proposals
                LEFT JOIN fiverr_clone_users ON Proposals.user_id = fiverr_clone_users.user_id
                LEFT JOIN Categories ON Proposals.category_id = Categories.category_id
                LEFT JOIN Subcategories ON Proposals.subcategory_id = Subcategories.subcategory_id
                ORDER BY Proposals.date_added DESC";
        return $this->executeQuery($sql);
    }

    /**
     * Retrieves all proposals for a specific user.
     * @param int $user_id
     * @return array
     */
    public function getProposalsByUserID($user_id) {
        $sql = "SELECT Proposals.*, fiverr_clone_users.*, 
                       Categories.category_name, Subcategories.subcategory_name,
                       Proposals.date_added AS proposals_date_added
                FROM Proposals
                LEFT JOIN fiverr_clone_users ON Proposals.user_id = fiverr_clone_users.user_id
                LEFT JOIN Categories ON Proposals.category_id = Categories.category_id
                LEFT JOIN Subcategories ON Proposals.subcategory_id = Subcategories.subcategory_id
                WHERE Proposals.user_id = ?
                ORDER BY Proposals.date_added DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    /**
     * Updates a Proposal.
     * @param string $description New description.
     * @param float $min_price New min price.
     * @param float $max_price New max price.
     * @param int $proposal_id Proposal ID.
     * @param string $image Optional new image.
     * @param int|null $category_id Optional new category.
     * @param int|null $subcategory_id Optional new subcategory.
     * @return int Rows affected.
     */
    public function updateProposal($description, $min_price, $max_price, $proposal_id, $image = "", $category_id = null, $subcategory_id = null) {
        if (!empty($image)) {
            $sql = "UPDATE Proposals 
                    SET description = ?, image = ?, min_price = ?, max_price = ?, category_id = ?, subcategory_id = ?
                    WHERE Proposal_id = ?";
            return $this->executeNonQuery($sql, [
                $description, $image, $min_price, $max_price, $category_id, $subcategory_id, $proposal_id
            ]);
        } else {
            $sql = "UPDATE Proposals 
                    SET description = ?, min_price = ?, max_price = ?, category_id = ?, subcategory_id = ?
                    WHERE Proposal_id = ?";
            return $this->executeNonQuery($sql, [
                $description, $min_price, $max_price, $category_id, $subcategory_id, $proposal_id
            ]);
        }
    }

    /**
     * Increments the view count of a Proposal.
     * @param int $proposal_id
     * @return int
     */
    public function addViewCount($proposal_id) {
        $sql = "UPDATE Proposals SET view_count = view_count + 1 WHERE Proposal_id = ?";
        return $this->executeNonQuery($sql, [$proposal_id]);
    }

    /**
     * Deletes a Proposal.
     * @param int $id
     * @return int
     */
    public function deleteProposal($id) {
        $sql = "DELETE FROM Proposals WHERE Proposal_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }
}
?>
