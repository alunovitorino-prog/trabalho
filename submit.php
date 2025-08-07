<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $interest = htmlspecialchars($_POST['interest']);
    $difficulty = htmlspecialchars($_POST['difficulty']);
    $newsletter = htmlspecialchars($_POST['newsletter']);

    // Aqui você pode armazenar os dados em uma planilha ou banco de dados.

    // Envio de e-mail de agradecimento
    $to = $email;
    $subject = "Obrigado pelo seu cadastro!";
    $message = "Olá $name,\n\nObrigado por se conectar conosco! Em breve, entraremos em contato.\n\nAtenciosamente,\nSua Empresa";
    $headers = "From: no-reply@seuwebsite.com";

    mail($to, $subject, $message, $headers);

    // Redirecionar para uma página de agradecimento
    header("Location: thank_you.html");
    exit();
}
?>
