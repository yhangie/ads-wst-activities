<?php
/*
====================================================================
TASK 1: Hash Generation & Salt Observation Log
====================================================================
-- Observation on reloading three times:
   Every time you refresh this page, the output string (always 60 characters long) 
   changes completely, even though the source password string ("student123") is identical.

-- Why this happens:
   `password_hash()` automatically generates a cryptographically secure random salt 
   under the hood and embeds it into the resulting hash string. This salt ensures 
   that even if two users have the exact same password, their stored hashes will look 
   completely different, successfully protecting against rainbow table and precomputed hash attacks.
*/

$password = "student123";
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<p><strong>Password:</strong> " . htmlspecialchars($password, ENT_QUOTES, 'UTF-8') . "</p>";
echo "<p><strong>Generated Hash:</strong> " . htmlspecialchars($hash, ENT_QUOTES, 'UTF-8') . "</p>";
echo "<p><em>Refresh the page to see the hash string change!</em></p>";