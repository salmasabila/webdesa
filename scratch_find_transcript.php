<?php
$lines = file('C:/Users/user/.gemini/antigravity-ide/brain/802dc16e-68cd-4570-ab0a-1344c4fb2eb8/.system_generated/logs/transcript.jsonl');
$last_match = '';
foreach ($lines as $line) {
    if (strpos($line, 'profil.php') !== false) {
        $last_match = $line;
    }
}
file_put_contents('scratch_last_match.txt', $last_match);
echo "Done";
?>
