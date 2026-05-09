<?php

require_once("../resources/Config.php");


    // Sanitize and convert ID to integer
    $userId = base64_decode($_GET['id']);
    try {
        $stmt = $pdo->prepare("DELETE FROM users WHERE ID = :userid");
        $stmt->bindParam(':userid', $userId, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $_SESSION['msg'] = "<div style='color: green; font-weight: bold;'>✅ User deleted successfully.</div>";
        } else {
            $_SESSION['msg'] = "<div style='color: orange; font-weight: bold;'>⚠️ No user found with that ID.</div>";
        }

        // ✅ Redirect after delete (optional)
        header("Location: export-reports");
        exit;

    } catch (PDOException $e) {
        // Log or display PDO error
        $_SESSION['msg'] = "<div style='color: red; font-weight: bold;'>❌ Database Error: " . htmlspecialchars($e->getMessage()) . "</div>";
        header("Location: export-reports");
        exit;
    }

