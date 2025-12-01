<?php
// condicionales_web.php
// Versión web del test de condicionales en PHP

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

function h($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $score = 0;
    $answers = [];
    for ($i = 0; $i < $total; $i++) {
        $key = 'q' . $i;
        $given = isset($_POST[$key]) ? strtoupper(trim($_POST[$key])) : '';
        $answers[$i] = $given;
        if ($given !== '' && $given === $questions[$i]['answer']) {
            $score++;
        }
    }
    $percent = round(($score / $total) * 100);
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Test de Condicionales - PHP</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; margin: 24px; }
        .question { margin-bottom: 16px; padding:12px; border:1px solid #ddd; border-radius:6px; }
        .options label { display:block; margin:4px 0; }
        .result { background:#f6f9f6; padding:12px; border:1px solid #cfe9cf; margin-bottom:16px; }
        .explain { color:#333; font-size:0.95em; }
    </style>
</head>
<body>
    <h1>Test de Condicionales en PHP</h1>
    <?php if (isset($score)): ?>
        <div class="result">
            <strong>Resultado:</strong>
            <p>Has obtenido <?php echo $score; ?> de <?php echo $total; ?> (<?php echo $percent; ?>%).</p>
            <p>
                <?php if ($percent >= 90): ?>Calificación: Excelente
                <?php elseif ($percent >= 75): ?>Calificación: Bien
                <?php elseif ($percent >= 50): ?>Calificación: Necesita mejorar
                <?php else: ?>Calificación: Insuficiente
                <?php endif; ?>
            </p>
            <form method="get">
                <button type="submit">Volver a intentar</button>
            </form>
        </div>
        <h2>Explicaciones</h2>
        <?php foreach ($questions as $i => $item): ?>
            <div class="question">
                <strong>Pregunta <?php echo $i+1; ?>:</strong>
                <div class="explain"><?php echo h($item['explain']); ?></div>
                <p>Respuesta correcta: <strong><?php echo h($item['answer']); ?></strong>
                <?php if (!empty($answers[$i])): ?> — Tu respuesta: <strong><?php echo h($answers[$i]); ?></strong><?php endif; ?></p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <form method="post">
            <?php foreach ($questions as $i => $item): ?>
                <div class="question">
                    <div><strong>Pregunta <?php echo $i+1; ?>:</strong> <?php echo h($item['q']); ?></div>
                    <div class="options">
                        <?php foreach ($item['options'] as $key => $text): ?>
                            <label>
                                <input type="radio" name="q<?php echo $i; ?>" value="<?php echo h($key); ?>"> <?php echo h($key . ') ' . $text); ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
            <button type="submit">Enviar respuestas</button>
        </form>
    <?php endif; ?>
    <hr>
    <p>Ejecuta con el servidor embebido de PHP: <code>php -S localhost:8000</code> y abre <code>http://localhost:8000/condicionales_web.php</code></p>
</body>
</html>
