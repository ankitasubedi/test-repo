<?php
require_once '../config/config.php';

class Proposal {
    private $conn;
    private $table = 'proposals';
    
    public function __construct() {
        $this->conn = getDB();
    }
    
    // Create new proposal
    public function create($data) {
        try {
            $query = "INSERT INTO " . $this->table . " 
                     (job_id, freelancer_id, cover_letter, proposed_rate, estimated_duration) 
                     VALUES (?, ?, ?, ?, ?)";
            
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([
                $data['job_id'],
                $data['freelancer_id'],
                $data['cover_letter'],
                $data['proposed_rate'],
                $data['estimated_duration']
            ]);
            
            if ($result) {
                return ['success' => true, 'message' => 'Proposal submitted successfully'];
            } else {
                return ['success' => false, 'message' => 'Failed to submit proposal'];
            }
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    // Get proposals for a job
    public function getByJob($jobId) {
        $query = "SELECT p.*, fp.first_name, fp.last_name, fp.title, fp.hourly_rate, 
                         fp.average_rating, fp.total_jobs_completed
                  FROM " . $this->table . " p
                  JOIN freelancer_profiles fp ON p.freelancer_id = fp.id
                  WHERE p.job_id = ?
                  ORDER BY p.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$jobId]);
        return $stmt->fetchAll();
    }
    
    // Get proposals by freelancer
    public function getByFreelancer($freelancerId) {
        $query = "SELECT p.*, j.title as job_title, j.budget_min, j.budget_max, j.status as job_status
                  FROM " . $this->table . " p
                  JOIN jobs j ON p.job_id = j.id
                  WHERE p.freelancer_id = ?
                  ORDER BY p.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$freelancerId]);
        return $stmt->fetchAll();
    }
    
    // Update proposal status
    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table . " SET status = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$status, $id]);
    }
    
    // Accept proposal (creates project)
    public function accept($proposalId) {
        try {
            $this->conn->beginTransaction();
            
            // Get proposal details
            $query = "SELECT * FROM " . $this->table . " WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$proposalId]);
            $proposal = $stmt->fetch();
            
            if (!$proposal) {
                throw new Exception('Proposal not found');
            }
            
            // Update proposal status
            $this->updateStatus($proposalId, 'accepted');
            
            // Reject other proposals for this job
            $query = "UPDATE " . $this->table . " SET status = 'rejected' 
                     WHERE job_id = ? AND id != ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$proposal['job_id'], $proposalId]);
            
            // Update job status
            $query = "UPDATE jobs SET status = 'in_progress' WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$proposal['job_id']]);
            
            // Create project
            $query = "INSERT INTO projects (job_id, client_id, freelancer_id, proposal_id, start_date) 
                     SELECT j.client_id, j.client_id, p.freelancer_id, p.id, CURDATE()
                     FROM proposals p 
                     JOIN jobs j ON p.job_id = j.id 
                     WHERE p.id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$proposalId]);
            
            $this->conn->commit();
            return ['success' => true, 'message' => 'Proposal accepted and project created'];
            
        } catch (Exception $e) {
            $this->conn->rollBack();
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
}
?>
