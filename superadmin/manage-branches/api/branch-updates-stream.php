<?php
require_once('../../include/db_connect.php');

header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');

while (true) {
    try {
        // Check for new branch events
        $sql = "SELECT * FROM branch_events 
                WHERE processed = 0 
                ORDER BY created_at ASC
                LIMIT 10";
        
        $result = $conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            while ($event = $result->fetch_assoc()) {
                // Format the event data
                $data = [
                    'type' => $event['event_type'],
                    'branchId' => $event['branch_id'],
                    'status' => $event['status'],
                    'staffCount' => $event['staff_count'],
                    'propertyCount' => $event['property_count']
                ];
                
                // Send the event
                echo "data: " . json_encode($data) . "\n\n";
                
                // Mark event as processed
                $update_sql = "UPDATE branch_events 
                             SET processed = 1, 
                                 processed_at = NOW() 
                             WHERE id = " . $event['id'];
                $conn->query($update_sql);
            }
        }
        
        // Flush the output buffer to ensure data is sent immediately
        ob_flush();
        flush();
        
        // Wait for a short period before checking again
        sleep(2);
    } catch (Exception $e) {
        // Log error and continue
        error_log("Branch updates stream error: " . $e->getMessage());
        sleep(5); // Wait longer on error before retrying
    }
}