<?php
   $score = 85; 
   $attendance = 90;

   if ($score >= 80){
    if ($attendance >= 85) {
        echo " passed with honors";
    } else {
        echo "passed but need to improve attendance";
    }
   } else {
    echo "failed";
   }
?>