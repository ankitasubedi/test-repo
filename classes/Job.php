<?php
require_once '../config/config.php';

class Job {
    private $conn;
    private $table = 'jobs';
    
    public $id;
    public $client_id;
    public $title;
    public $description;
    public $category;
    public $budget_type;
    public $budget_min;
    public $budget_max;
    public $duration;
    public $experience_level;
    public $status;
    public $deadline;
    public $created_at;
    public $updated_at;
    
    public function __construct() {
        $this->conn = getDB();
    }
    
    // Create new job
    public function create($data) {
        try {
            $query = "INSERT INTO " . $this->table . " 
                     (client_id, title, description, category, budget_type, budget_min, budget_max, 
                      duration, experience_level, deadline) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([
                $data['client_id'],
                $data['title'],
                $data['description'],
                $data['category'],
                $data['budget_type'],
                $data['budget_min'],
                $data['budget_max'],
                $data['duration'],
                $data['experience_level'],
                $data['deadline']
            ]);
            
            if ($result) {
                $jobId = $this->conn->lastInsertId();
                
                // Add job skills if provided
                if (!empty($data['skills'])) {
                    $this->addJobSkills($jobId, $data['skills']);
                }
                
                return ['success' => true, 'message' => 'Job posted successfully', 'job_id' => $jobId];
            } else {
                return ['success' => false, 'message' => 'Failed to post job'];
            }
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    // Get jobs by client
    public function getByClient($clientId, $limit = 10, $offset = 0) {
        $limit=(int)$limit;
        $offset=(int)$offset;

        $query = "SELECT j.*, 
                         (SELECT COUNT(*) FROM proposals p WHERE p.job_id = j.id) as proposal_count
                  FROM " . $this->table . " j 
                  WHERE j.client_id = ? 
                  ORDER BY j.created_at DESC 
                  LIMIT $limit OFFSET $offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$clientId]);
        return $stmt->fetchAll();
    }
    
    // Get job by ID
    public function getById($id) {
        $query = "SELECT j.*, cp.company_name, cp.first_name, cp.last_name,
                         (SELECT COUNT(*) FROM proposals p WHERE p.job_id = j.id) as proposal_count
                  FROM " . $this->table . " j
                  LEFT JOIN client_profiles cp ON j.client_id = cp.id
                  WHERE j.id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Get all jobs with filters
    public function getAll($filters = [], $limit = 10, $offset = 0) {
        $where = ["j.status = 'open'"];
        $params = [];
        
        if (!empty($filters['category'])) {
            $where[] = "j.category = ?";
            $params[] = $filters['category'];
        }
        
        if (!empty($filters['budget_min'])) {
            $where[] = "j.budget_min >= ?";
            $params[] = $filters['budget_min'];
        }
        
        if (!empty($filters['budget_max'])) {
            $where[] = "j.budget_max <= ?";
            $params[] = $filters['budget_max'];
        }
        
        if (!empty($filters['experience_level'])) {
            $where[] = "j.experience_level = ?";
            $params[] = $filters['experience_level'];
        }
        
        if (!empty($filters['search'])) {
            $where[] = "(j.title LIKE ? OR j.description LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $whereClause = implode(' AND ', $where);

        $limit = (int)$limit;
           $offset = (int)$offset;
        
        $query = "SELECT j.*, cp.company_name, cp.first_name, cp.last_name,
                         (SELECT COUNT(*) FROM proposals p WHERE p.job_id = j.id) as proposal_count
                  FROM " . $this->table . " j
                  LEFT JOIN client_profiles cp ON j.client_id = cp.id
                  WHERE $whereClause
                  ORDER BY j.created_at DESC 
                  LIMIT $limit OFFSET $offset";
        
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // Update job
    public function update($id, $data) {
        try {
            $query = "UPDATE " . $this->table . " 
                     SET title = ?, description = ?, category = ?, budget_type = ?, 
                         budget_min = ?, budget_max = ?, duration = ?, experience_level = ?, 
                         deadline = ?, updated_at = CURRENT_TIMESTAMP
                     WHERE id = ?";
            
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([
                $data['title'],
                $data['description'],
                $data['category'],
                $data['budget_type'],
                $data['budget_min'],
                $data['budget_max'],
                $data['duration'],
                $data['experience_level'],
                $data['deadline'],
                $id
            ]);
            
            if ($result) {
                return ['success' => true, 'message' => 'Job updated successfully'];
            } else {
                return ['success' => false, 'message' => 'Failed to update job'];
            }
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    // Update job status
    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table . " SET status = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$status, $id]);
    }
    
    // Delete job
    public function delete($id) {
        try {
            // Check if job has proposals
            $query = "SELECT COUNT(*) as count FROM proposals WHERE job_id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$id]);
            $result = $stmt->fetch();
            
            if ($result['count'] > 0) {
                return ['success' => false, 'message' => 'Cannot delete job with existing proposals'];
            }
            
            $query = "DELETE FROM " . $this->table . " WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            
            if ($stmt->execute([$id])) {
                return ['success' => true, 'message' => 'Job deleted successfully'];
            } else {
                return ['success' => false, 'message' => 'Failed to delete job'];
            }
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    // Add job skills
    private function addJobSkills($jobId, $skills) {
        $query = "INSERT INTO job_skills (job_id, skill_id) VALUES (?, ?)";
        $stmt = $this->conn->prepare($query);
        
        foreach ($skills as $skillId) {
            $stmt->execute([$jobId, $skillId]);
        }
    }
    
    // Get job skills
    public function getJobSkills($jobId) {
        $query = "SELECT s.* FROM skills s 
                  JOIN job_skills js ON s.id = js.skill_id 
                  WHERE js.job_id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$jobId]);
        return $stmt->fetchAll();
    }
    
    // Get client statistics
    public function getClientStats($clientId) {
        $stats = [];
        
        // Total jobs posted
        $query = "SELECT COUNT(*) as count FROM " . $this->table . " WHERE client_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$clientId]);
        $stats['total_jobs'] = $stmt->fetch()['count'];
        
        // Active jobs
        $query = "SELECT COUNT(*) as count FROM " . $this->table . " WHERE client_id = ? AND status = 'open'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$clientId]);
        $stats['active_jobs'] = $stmt->fetch()['count'];
        
        // Total proposals received
        $query = "SELECT COUNT(*) as count FROM proposals p 
                  JOIN " . $this->table . " j ON p.job_id = j.id 
                  WHERE j.client_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$clientId]);
        $stats['total_proposals'] = $stmt->fetch()['count'];
        
        // Active projects
        $query = "SELECT COUNT(*) as count FROM projects pr 
                  WHERE pr.client_id = ? AND pr.status = 'active'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$clientId]);
        $stats['active_projects'] = $stmt->fetch()['count'];
        
        return $stats;
    }
    
    // Get categories
    public function getCategories() {
        return [
            'web-development' => 'Web Development',
            'mobile-development' => 'Mobile Development',
            'design' => 'Design & Creative',
            'writing' => 'Writing & Content',
            'marketing' => 'Marketing & SEO',
            'data-entry' => 'Data Entry',
            'virtual-assistant' => 'Virtual Assistant',
            'translation' => 'Translation',
            'video-editing' => 'Video & Animation',
            'other' => 'Other'
        ];
    }
}
?>