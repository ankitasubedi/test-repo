<?php
require_once '../config/config.php';
require_once '../classes/Proposal.php';

requireRole('client');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $proposalId = intval($_POST['proposal_id'] ?? 0);
    
    if ($proposalId > 0) {
        $proposal = new Proposal();
        $result = $proposal->accept($proposalId);
        
        if ($result['success']) {
            redirect('dashboard/client.php?message=proposal_accepted');
        } else {
            redirect('dashboard/client.php?error=' . urlencode($result['message']));
        }
    }
}

redirect('dashboard/client.php');
?>
