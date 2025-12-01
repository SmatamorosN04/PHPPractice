<?php
// condicionales.php
// Test interactivo de condicionales en PHP (CLI)

$questions = [
	[
		'q' => '¿Cuál es el operador que compara tanto valor como tipo en PHP?',
		'options' => ['A' => '==', 'B' => '===', 'C' => '=', 'D' => '!='],
		'answer' => 'B',
		'explain' => '=== compara valor y tipo; == compara sólo el valor.'
	],
	[
		'q' => '¿Qué resultado produce la expresión (0 == false) en PHP?',
		'options' => ['A' => 'true','B' => 'false','C' => 'Error','D' => 'null'],
		'answer' => 'A',
		'explain' => 'En comparación no estricta, 0 se considera igual a false.'
	],
	[
		'q' => '¿Cuál sentencia se usa para manejar múltiples casos de una misma variable?',
		'options' => ['A' => 'if/else','B' => 'for','C' => 'switch','D' => 'while'],
		'answer' => 'C',
		'explain' => 'switch se utiliza para comparar una variable contra varios valores.'
	],
	[
		'q' => '¿Cuál es el operador ternario en PHP?',
		'options' => ['A' => '?:','B' => '->','C' => '?: y ??','D' => '??'],
		'answer' => 'A',
		'explain' => 'El operador ternario clásico es (condicion) ? valor1 : valor2.'
	],
	[
		'q' => '¿Qué operador lógico representa «y» (AND) con mayor precedencia que &&?',
		'options' => ['A' => 'and','B' => '&&','C' => '&','D' => '||'],
		'answer' => 'B',
		'explain' => '&& tiene mayor precedencia que la palabra clave "and"; ambos representan AND lógico.'
	],
	[
		'q' => 'Si $a = null; ¿qué devuelve ($a ?? "def")? (operador null coalescing)',
		'options' => ['A' => 'null','B' => '"def"','C' => 'Error','D' => '0'],
		'answer' => 'B',
		'explain' => 'El operador ?? devuelve el operando derecho si el izquierdo es null o no está definido.'
	],
	[
		'q' => '¿Cuál es la forma correcta de escribir un else-if en PHP?',
		'options' => ['A' => 'elseif','B' => 'else if','C' => 'ambas son válidas','D' => 'elseif no existe'],
		'answer' => 'C',
		'explain' => 'PHP acepta tanto "elseif" como "else if" (ligera diferencia en precedencia).'
	],
	[
		'q' => '¿Qué devuelve la comparación ("10" === 10)?',
		'options' => ['A' => 'true','B' => 'false','C' => '1','D' => 'null'],
		'answer' => 'B',
		'explain' => '=== compara tipo y valor: string "10" no es idéntico al int 10.'
	],
	[
		'q' => '¿Cuál operador se usa para negación lógica?',
		'options' => ['A' => '!','B' => '~','C' => 'not','D' => 'A y C'],
		'answer' => 'D',
		'explain' => '"!" y la palabra clave "not" realizan negación lógica; "!" es más usada.'
	],
	[
		'q' => '¿Qué instrucción permite ejecutar un bloque de código cuando la condición no se cumple?',
		'options' => ['A' => 'if','B' => 'else','C' => 'elseif','D' => 'switch'],
		'answer' => 'B',
		'explain' => 'else se ejecuta cuando la condición del if (y elseif) no se cumple.'
	],
];

$total = count($questions);
$score = 0;

echo "Test de Condicionales en PHP\n";
echo "Responde con la letra de la opción (A, B, C, D).\n";
echo "---\n";

foreach ($questions as $i => $item) {
	$num = $i + 1;
	echo "Pregunta $num/$total:\n";
	echo $item['q'] . "\n";
	foreach ($item['options'] as $key => $text) {
		echo "  $key) $text\n";
	}
	echo "Respuesta: ";
	$handle = fopen('php://stdin', 'r');
	$line = fgets($handle);
	$ans = strtoupper(trim($line));
	if ($ans === $item['answer']) {
		echo "Correcto!\n";
		$score++;
	} else {
		if ($ans === '') {
			echo "No respondió.\n";
		} else {
			echo "Incorrecto.\n";
		}
		echo "  Explicación: " . $item['explain'] . "\n";
	}
	echo "---\n";
}

$percent = round(($score / $total) * 100);
echo "Has obtenido $score de $total respuestas correctas. ($percent%)\n";
if ($percent >= 90) {
	echo "Calificación: Excelente\n";
} elseif ($percent >= 75) {
	echo "Calificación: Bien\n";
} elseif ($percent >= 50) {
	echo "Calificación: Necesita mejorar\n";
} else {
	echo "Calificación: Insuficiente\n";
}

echo "\nExplicaciones rápidas:\n";
foreach ($questions as $i => $item) {
	$num = $i + 1;
	echo "$num) " . $item['explain'] . "\n";
}

exit(0);

