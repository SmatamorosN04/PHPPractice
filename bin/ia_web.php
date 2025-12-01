<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../bootstrap.php';

use App\OpenAIService;
use Smalot\PdfParser\Parser;
use PhpOffice\PhpWord\IOFactory;

$response = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $question = $_POST['question'] ?? '';
    $fileInfo = $_FILES['file'] ?? null;

    $fileText = '';
    $isImage = false;
    $filePath = null;

    if ($fileInfo && $fileInfo['error'] === UPLOAD_ERR_OK) {

        $tmpName = $fileInfo['tmp_name'];
        $name = basename($fileInfo['name']);
        $uploadDir = __DIR__ . '/../uploads/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $filePath = $uploadDir . $name;
        move_uploaded_file($fileInfo['tmp_name'], $filePath);

        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
            $response = $aiService->getImageResponse($question ?: "Describe esta imagen", $filePath);
        }
        else {
            if ($ext === 'txt') {
                $fileText = file_get_contents($filePath);
            } elseif ($ext === 'pdf') {
                $parser = new Parser();
                $pdf = $parser->parseFile($filePath);
                $fileText = $pdf->getText();
            } elseif ($ext === 'docx') {
                $phpWord = IOFactory::load($filePath);
                $writer = IOFactory::createWriter($phpWord, 'HTML');
                ob_start();
                $writer->save('php://output');
                $html = ob_get_clean();
                $fileText = strip_tags($html);
            }
        }
    }

    $ai = new OpenAIService();

    if ($isImage && $filePath) {
        $response = $ai->getImageResponse($question ?: "Describe esta imagen", $filePath);
    } 
    elseif (!empty($fileText)) {
        $response = $ai->getResponse("Contenido del archivo:\n\n" . $fileText);
    } 
    else {
        $response = $ai->getResponse($question);
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IA con ChatGPT 5.1</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="header-title-container">
            <h1>
            AI With ChatGPT 5.1
        </h1> 
        </div>
        
    </header>
   <main>
    <section class="main-chat">
        <?php if(!empty($_POST['question'])): ?>
            <article class="message user-message">
                <div class="avatar user-avatar"><span class="user-avatar">U</span></div>
                <div class="message-content">
                    <p><?= htmlspecialchars($_POST['question']) ?></p>
                </div>
            </article>
        <?php endif; ?>
            
        <?php if (!empty($response)): ?>
            <article class="message ai-message">
                <div class="avatar ai-avatar">IA</div>
                <div class="message-content">
                    <p><?= htmlspecialchars($response) ?></p>
                </div>
            </article>
        <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
            <article class="message ai-message">
                <div class="avatar ai-avatar">IA</div>
                <div class="message-content">
                    <p>Procesando tu solicitud...</p>
                </div>
            </article>
        <?php else: ?>
            <article class="message ai-message">
                <div class="avatar ai-avatar">IA</div>
                <div class="message-content">
                    <p>Helou pai, escribe tu primera pregunta.</p>
                </div>
            </article>
        <?php endif; ?>
    </section>
    
    <section class="form-input--container">
        <form method="POST" action="ia_web.php" enctype="multipart/form-data">
            <div class="input-container">
                <textarea 
                    name="question" 
                    class="text-input" 
                    placeholder="Enviar un mensaje a la IA..." 
                    
                ></textarea>
            </div>
            
            <div class="form-controls">
                <div class="file-upload">
                    <label for="file" class="file-label">📎</label>
                    <input type="file" name="file" id="file" class="file-input">
                    <span id="file-name" class="file-name"></span>
                </div>
                <button class="submit-button" type="submit">Enviar</button>
            </div>
            <script>
document.getElementById('file').addEventListener('change', function() {
    const fileNameSpan = document.getElementById('file-name');
    if (this.files.length > 0) {
        fileNameSpan.textContent = this.files[0].name;
    } else {
        fileNameSpan.textContent = '';
    }
});
</script>
        </form>
    </section>
</main>
    <footer>
        
    </footer>
</body>
</html>