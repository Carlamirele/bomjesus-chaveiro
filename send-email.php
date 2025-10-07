<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Recebendo e sanitizando os dados do formulário
    $name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
    $phone = isset($_POST['phone']) ? htmlspecialchars(trim($_POST['phone'])) : '';
    $service = isset($_POST['service']) ? htmlspecialchars(trim($_POST['service'])) : '';
    $message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';

    // Verifica se todos os campos estão preenchidos
    if (empty($name) || empty($phone) || empty($service) || empty($message)) {
        echo "error";
        exit;
    }

    // Email de destino
    $to = "bomjesuschaveiroo@gmail.com"; // coloque aqui o e-mail real que receberá as mensagens
    $subject = "Nova solicitação de orçamento - Bom Jesus Chaveiro";

    // Corpo do email
    $body = "Você recebeu uma nova mensagem do site:\n\n";
    $body .= "👤 Nome: $name\n";
    $body .= "📞 WhatsApp: $phone\n";
    $body .= "🔧 Serviço: $service\n\n";
    $body .= "📝 Descrição:\n$message\n";

    // Cabeçalhos do e-mail
    $headers = "From: no-reply@bomjesuschaveiro.com\r\n";
    $headers .= "Reply-To: $phone\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // Envio
    if (mail($to, $subject, $body, $headers)) {
        echo "success";
    } else {
        echo "error";
    }
} else {
    echo "invalid";
}
?>

