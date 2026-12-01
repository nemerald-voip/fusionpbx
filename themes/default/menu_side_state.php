<?php

require_once dirname(__DIR__, 2).'/resources/check_auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'XMLHttpRequest') {
    http_response_code(403);
    exit;
}

$state = $_POST['state'] ?? null;
if (!in_array($state, ['expanded', 'contracted', 'delete'], true)) {
    http_response_code(422);
    exit;
}

$user = $_SESSION['user_uuid'];
$domain = $_SESSION['domain_uuid'];
$database = new database;
$database->connect();
$db = $database->db;
try {
    $db->beginTransaction();

    // Serialize pin changes from different sessions of the same user.
    $lock = $db->prepare('SELECT user_uuid FROM v_users WHERE user_uuid = ? FOR UPDATE');
    $lock->execute([$user]);
    if (!$lock->fetchColumn()) {
        $db->rollBack();
        http_response_code(403);
        exit;
    }

    $where = "WHERE user_uuid = ? AND domain_uuid = ? AND user_setting_category = 'theme'
              AND user_setting_subcategory = 'menu_side_state' AND user_setting_name = 'text'";
    if ($state === 'delete') {
        $db->prepare("DELETE FROM v_user_settings $where")->execute([$user, $domain]);
    } else {
        $update = $db->prepare("UPDATE v_user_settings SET user_setting_value = ?, user_setting_enabled = true,
            update_date = CURRENT_TIMESTAMP, update_user = ? $where");
        $update->execute([$state, $user, $user, $domain]);
        if ($update->rowCount() === 0) {
            $db->prepare("INSERT INTO v_user_settings
                (user_setting_uuid, user_uuid, domain_uuid, user_setting_category, user_setting_subcategory, user_setting_name,
                 user_setting_value, user_setting_enabled, insert_date, insert_user)
                VALUES (?, ?, ?, 'theme', 'menu_side_state', 'text', ?, true, CURRENT_TIMESTAMP, ?)")
                ->execute([uuid(), $user, $domain, $state, $user]);
        }
    }
    $db->commit();
} catch (PDOException $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    error_log('Saving sidebar preference failed: '.$e->getMessage());
    http_response_code(500);
    exit;
}

if ($state === 'delete') {
    (new domains)->set();
    echo 'deleted';
} else {
    $_SESSION['theme']['menu_side_state']['text'] = $state;
    echo 'true';
}
