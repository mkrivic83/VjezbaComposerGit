<?php

require 'vendor/autoload.php';

use Carbon\Carbon;

// Današnji datum
$now = Carbon::now();

// Formatirani datum
$formatted = $now->format('d.m.Y H:i:s');

// Naziv današnjeg dana
$dayName = $now->translatedFormat('l');

// Prvi dan ove godine
$startOfYear = Carbon::create($now->year, 1, 1);

// Razlika u danima
$daysPassed = $startOfYear->diffInDays($now);

echo "<h2>Carbon primjer</h2>";

echo "Današnji datum i vrijeme: $formatted <br>";
echo "Naziv dana: $dayName <br>";
echo "Prošlo dana od 01.01." . $now->year . ": $daysPassed dana <br>";
