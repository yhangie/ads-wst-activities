<?php
/*
WAY 1: Missing Semicolon

-- Reproduced code:
   $msg = "Hello"
   echo $msg;

-- Exact error message recorded:
   Parse error: syntax error, unexpected token "echo", expecting "," or ";" in C:\xampp\htdocs\week7\errors.php on line 20

-- Observation on blame vs mistake:
   PHP blamed line 20 (where the `echo` statement begins), but the actual mistake 
   was on the preceding line (line 19) because it missed the closing semicolon `;`. 
   PHP only realizes something is wrong when it reads the next token and finds 
   an unexpected statement.

-- Fix applied: Added the missing semicolon to line 19.
*/
$msg = "Hello";
echo $msg;


/*
WAY 2: Undefined Variable & display_errors

-- Reproduced code (with display_errors off / disabled):
   // ini_set('display_errors', 0);
   // echo $nonExistentVariable;
   
-- Exact difference noticed:
   When display_errors is OFF, the page loads completely blank (or outputs nothing 
   where the variable was supposed to be) because PHP hides warning logs from the user interface 
   (though it logs them in the server error logs).
   When display_errors is ON (e.g., ini_set('display_errors', 1)), PHP displays:
   "Warning: Undefined variable \$nonExistentVariable in C:\xampp\htdocs\week7\errors.php on line ..."

-- Fix applied: Wrapped or handled safely, or turned display_errors off for production.
*/
ini_set('display_errors', 1);
// Safe echo using null coalescing operator to prevent warnings:
echo "<p>Undefined variable test: " . ($nonExistentVariable ?? "Default Value") . "</p>";


/*
WAY 3: Raw Echo vs htmlspecialchars()

-- Reproduced code:
   $badInput = "<b>Hi</b>";
   echo $badInput;            // Raw echo
   echo htmlspecialchars($badInput); // Wrapped echo

-- Difference & Security Importance:
   Echoing raw HTML/JS tags causes the browser to interpret them as active markup 
   (rendering bold text or executing scripts), whereas wrapping input in htmlspecialchars() 
   converts special characters into safe HTML entities (&lt;b&gt;Hi&lt;b&gt;), rendering them 
   literally as text on the screen. This is crucial for security because it neutralizes Cross-Site 
   Scripting (XSS) attacks where malicious users try to inject executable scripts into your pages.
*/

$badInput = "<b>Hi, this is bold raw text</b>";
echo "<p>Raw: " . $badInput . "</p>";
echo "<p>Safe: " . htmlspecialchars($badInput, ENT_QUOTES, 'UTF-8') . "</p>";
?>