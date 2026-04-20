<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    echo "Задания выполняються в консоле по порядку (CLI)." . PHP_EOL;
    exit(1);
}

function red(string $text): string
{
    return "\033[31m{$text}\033[0m";
}

function ask(string $question): string
{
    $input = readline($question);
    return trim($input);
}

echo "Задание № 1" . PHP_EOL;
$i = 0;
while ($i <= 100) {
    if ($i % 3 === 0) {
        echo $i . ' ';
    }
    $i++;
}
echo PHP_EOL . PHP_EOL;

echo "Задание № 2" . PHP_EOL;
do {
    $ageInput = ask("Введите возраст (0-100): ");
    $age = filter_var($ageInput, FILTER_VALIDATE_INT);

    $isValidAge = $age !== false && $age >= 0 && $age <= 100;
    if (!$isValidAge) {
        echo red("Ошибка: возраст должен быть целым числом от 0 до 100.") . PHP_EOL;
    }
} while (!$isValidAge);

echo "Возраст принят: {$age}" . PHP_EOL . PHP_EOL;

echo "Задание № 3" . PHP_EOL;
do {
    $nInput = ask("Введите n (0-15): ");
    $n = filter_var($nInput, FILTER_VALIDATE_INT);

    $isValidN = $n !== false && $n >= 0 && $n <= 15;
    if (!$isValidN) {
        echo red("Ошибка: n должен быть целым числом от 0 до 15.") . PHP_EOL;
    }
} while (!$isValidN);

switch ($n) {
    case 0:  echo '0 ';
    case 1:  echo '1 ';
    case 2:  echo '2 ';
    case 3:  echo '3 ';
    case 4:  echo '4 ';
    case 5:  echo '5 ';
    case 6:  echo '6 ';
    case 7:  echo '7 ';
    case 8:  echo '8 ';
    case 9:  echo '9 ';
    case 10: echo '10 ';
    case 11: echo '11 ';
    case 12: echo '12 ';
    case 13: echo '13 ';
    case 14: echo '14 ';
    case 15: echo '15';
}
echo PHP_EOL . PHP_EOL;

echo "Задание № 4" . PHP_EOL;
echo "Викторина: Сколько будет 2 + 2?" . PHP_EOL;
echo "Варианты: 2, 3, 4" . PHP_EOL;

$options = ['2', '3', '4'];
$correctAnswer = '4';

do {
    $answer = ask("Ваш ответ: ");

    $isKnownOption = in_array($answer, $options, true);
    if (!$isKnownOption) {
        echo red("Ошибка: введите только один из вариантов: 2, 3, 4.") . PHP_EOL;
        continue;
    }

    echo $answer === $correctAnswer
        ? "Поздравляю, правильный ответ!" . PHP_EOL
        : "Не верно!" . PHP_EOL;
    break;
} while (true);
