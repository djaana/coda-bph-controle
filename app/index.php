<?php

require_once 'inc/page.inc.php';

const DEFAULT_MATCHES_AMOUNT = 21;
const CHOICES = [
  1,
  2,
  3
];

function generateMatchesString(int $amount): string {
  return str_repeat('| ', $amount);
};

function removeMatch(int $amount, int $remaining): int {
  $result = $remaining -= $amount;
  if ($result < 0) $result = 0;
  return $result;
}

function makeBotChoice(): int {
  return CHOICES[rand(0, count(CHOICES) - 1)];
}

$reset = $_POST['reset'] ?? '';
$take = $_POST['take'] ?? '';
$remaining = $_POST['remaining'] ?? DEFAULT_MATCHES_AMOUNT;
$historique = $_POST['historique'] ?? '';
$playerPlayed = false;
$botChoice = 0;
$winMessage = '';

if (!empty($reset)) {
  $remaining = DEFAULT_MATCHES_AMOUNT;
  $take = '';
  $historique = '';
}

if (!filter_var($take, FILTER_VALIDATE_INT)) $take = '';
if (!filter_var($remaining, FILTER_VALIDATE_INT)) $remaining = DEFAULT_MATCHES_AMOUNT;

if (!empty($take) && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $remaining = removeMatch($take, $remaining);
  $historique .= "Vous retirez $take allumettes<br>";
  $playerPlayed = true;
}

if ($playerPlayed && $remaining) {
  $botChoice = makeBotChoice();
  $historique .= "PHP retire $botChoice allumettes<br>";
  $remaining = removeMatch($botChoice, $remaining);
  $playerPlayed = false;
}

if (!$remaining) $winMessage = ($playerPlayed ? "Vous" : "PHP") . " a gagné la partie!";

$matchesString = generateMatchesString($remaining);

$page = new HTMLPage('Le jeu des allumettes');

$html = <<<HTML
<div>
  $matchesString<br>
  $remaining
</div>
<div>
  $historique<br>
  $winMessage
</div>
<form action="/" method="POST">
  <button name="take" value="1">1</button>
  <button name="take" value="2">2</button>
  <button name="take" value="3">3</button>
  <button name="reset" value="reset">Réinitialiser</button>
  <input type="hidden" name="remaining" value="{$remaining}">
  <input type="hidden" name="historique" value="{$historique}">
</form>
HTML;

$page->addContent($html);
echo $page->render();
