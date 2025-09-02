<?php
/**class Project {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    public function createProject($proposal_id, $client_id, $freelancer_id, $job_id) {
        $stmt = $this->db->prepare("
            INSERT INTO projects (proposal_id, client_id, freelancer_id, job_id, status, created_at) 
            VALUES (?, ?, ?, ?, 'active', NOW())
        ");
        return $stmt->execute([$proposal_id, $client_id, $freelancer_id, $job_id]);
    }
    
    public function getProjectsByUser($user_id, $role) {
        $column = ($role === 'client') ? 'client_id' : 'freelancer_id';
        $stmt = $this->db->prepare("
            SELECT p.*, j.title, j.budget_max, j.description,
                   c.first_name as client_name, c.last_name as client_lastname,
                   f.first_name as freelancer_name, f.last_name as freelancer_lastname
            FROM projects p
            JOIN jobs j ON p.job_id = j.id
            JOIN users c ON p.client_id = c.id
            JOIN users f ON p.freelancer_id = f.id
            WHERE p.$column = ?
            ORDER BY p.created_at DESC
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getProjectById($project_id, $user_id) {
        $stmt = $this->db->prepare("
            SELECT p.*, j.title, j.budget_max, j.description, j.category,
                   c.first_name as client_name, c.last_name as client_lastname, c.email as client_email,
                   f.first_name as freelancer_name, f.last_name as freelancer_lastname, f.email as freelancer_email
            FROM projects p
            JOIN jobs j ON p.job_id = j.id
            JOIN users c ON p.client_id = c.id
            JOIN users f ON p.freelancer_id = f.id
            WHERE p.id = ? AND (p.client_id = ? OR p.freelancer_id = ?)
        ");
        $stmt->execute([$project_id, $user_id, $user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function updateProjectStatus($project_id, $status, $user_id) {
        $stmt = $this->db->prepare("
            UPDATE projects 
            SET status = ?, updated_at = NOW() 
            WHERE id = ? AND (client_id = ? OR freelancer_id = ?)
        ");
        return $stmt->execute([$status, $project_id, $user_id, $user_id]);
    }
    
    public function addMilestone($project_id, $title, $description, $due_date, $amount) {
        $stmt = $this->db->prepare("
            INSERT INTO project_milestones (project_id, title, description, due_date, amount, status, created_at) 
            VALUES (?, ?, ?, ?, ?, 'pending', NOW())
        ");
        return $stmt->execute([$project_id, $title, $description, $due_date, $amount]);
    }
    
    public function getMilestones($project_id) {
        $stmt = $this->db->prepare("
            SELECT * FROM project_milestones 
            WHERE project_id = ? 
            ORDER BY due_date ASC
        ");
        $stmt->execute([$project_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>**/

class Project {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    // Create new project
    public function createProject($proposal_id, $client_id, $freelancer_id, $job_id) {
        $stmt = $this->db->prepare("
            INSERT INTO projects (proposal_id, client_id, freelancer_id, job_id, status, created_at) 
            VALUES (?, ?, ?, ?, 'active', NOW())
        ");
        return $stmt->execute([$proposal_id, $client_id, $freelancer_id, $job_id]);
    }

    // Get all projects for a client or freelancer
    public function getProjectsByUser($profile_id, $role) {
        $column = ($role === 'client') ? 'p.client_id' : 'p.freelancer_id';

        $stmt = $this->db->prepare("
            SELECT p.*, j.title, j.budget_max, j.description,
                   cp.first_name AS client_first_name, cp.last_name AS client_last_name,
                   fp.first_name AS freelancer_first_name, fp.last_name AS freelancer_last_name
            FROM projects p
            JOIN jobs j ON p.job_id = j.id
            JOIN client_profiles cp ON p.client_id = cp.id
            JOIN freelancer_profiles fp ON p.freelancer_id = fp.id
            WHERE $column = ?
            ORDER BY p.created_at DESC
        ");
        $stmt->execute([$profile_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get a single project details
    public function getProjectById($project_id, $profile_id) {
        $stmt = $this->db->prepare("
            SELECT p.*, j.title, j.budget_max, j.description, j.category,
                   cp.first_name AS client_first_name, cp.last_name AS client_last_name, u1.email AS client_email,
                   fp.first_name AS freelancer_first_name, fp.last_name AS freelancer_last_name, u2.email AS freelancer_email
            FROM projects p
            JOIN jobs j ON p.job_id = j.id
            JOIN client_profiles cp ON p.client_id = cp.id
            JOIN users u1 ON cp.user_id = u1.id
            JOIN freelancer_profiles fp ON p.freelancer_id = fp.id
            JOIN users u2 ON fp.user_id = u2.id
            WHERE p.id = ? AND (p.client_id = ? OR p.freelancer_id = ?)
        ");
        $stmt->execute([$project_id, $profile_id, $profile_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update project status
    public function updateProjectStatus($project_id, $status, $profile_id) {
        $stmt = $this->db->prepare("
            UPDATE projects 
            SET status = ?, updated_at = NOW() 
            WHERE id = ? AND (client_id = ? OR freelancer_id = ?)
        ");
        return $stmt->execute([$status, $project_id, $profile_id, $profile_id]);
    }

    // Add milestone
    public function addMilestone($project_id, $title, $description, $due_date, $amount) {
        $stmt = $this->db->prepare("
            INSERT INTO project_milestones (project_id, title, description, due_date, amount, status, created_at) 
            VALUES (?, ?, ?, ?, ?, 'pending', NOW())
        ");
        return $stmt->execute([$project_id, $title, $description, $due_date, $amount]);
    }

    // Get milestones for a project
    public function getMilestones($project_id) {
        $stmt = $this->db->prepare("
            SELECT * FROM project_milestones 
            WHERE project_id = ? 
            ORDER BY due_date ASC
        ");
        $stmt->execute([$project_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
