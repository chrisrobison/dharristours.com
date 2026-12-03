<?php
    // print_r($_REQUEST);
    $in = $_REQUEST;

    $pickup = date("Y-m-d H:i:s", strtotime($in['pickUpDate'] . ' ' . $in['pickUpTime']));
    $return = date("Y-m-d H:i:s", strtotime($in['returnDate'] . ' ' . $in['returnTime']));

    // Recipient mailboxes live in a local, untracked config.php (see config.example.php).
    $config = file_exists(__DIR__ . '/config.php') ? include __DIR__ . '/config.php' : [];
    $to  = $config['to']  ?? '';
    $bcc = $config['bcc'] ?? '';
    if ($to === '') {
        error_log('request.php: site/config.php is missing or has no "to" address');
    }

    $email = "To: $to\n";
    if ($bcc !== '') {
        $email .= "Bcc: $bcc\n";
    }
    $email .= "Subject: Bus Request for {$in['userName']} on $pickup\n\n";

    $body = "\n\n";
    foreach ($in as $key=>$val) {
        $body .= $key . ': ' . $val . "\n";
    }
    $body .= "\n";

    $email .= $body;

    $iso = date("YmdHis");
    // requests/ holds customer data at runtime: it is gitignored and should be kept
    // out of the public web root or denied by web-server config.
    if (!is_dir(__DIR__ . "/requests")) { mkdir(__DIR__ . "/requests", 0750, true); }
    file_put_contents(__DIR__ . "/requests/$iso.txt", $email);

?>
