<?php
require_once '../config/config.php';
require_once '../classes/Proposal.php';

requireRole('client');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $proposalId = intval($_POST['proposal_id'] ?? 0);
    
    if ($proposalId > 0) {
        $proposal = new Proposal();
        $result = $proposal->updateStatus($proposalId, 'rejected');
        
        if ($result) {
            redirect('dashboard/client.php?message=proposal_rejected');
        } else {
            redirect('dashboard/client.php?error=Failed to reject proposal');
        }
    }
}

redirect('dashboard/client.php');
?>
