
<?php

// Safely display submitted data
function clean($data) {
    return htmlspecialchars(trim($data ?? ""), ENT_QUOTES, "UTF-8");
}

// Generate a unique registration reference
function generateReference() {
    return "FEST" . date("Ymd") . strtoupper(bin2hex(random_bytes(3)));
}

// Display multiple selected values
function displayList($items) {

    if (empty($items) || !is_array($items)) {
        return "Not Applicable";
    }

    $safeItems = array_map("clean", $items);

    return implode(", ", $safeItems);
}

?>
