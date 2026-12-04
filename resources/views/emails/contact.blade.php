<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Nova Mensagem de Contacto — Casa Cortina</title>
</head>
<body style="font-family: Arial, sans-serif; color: #2c2623; line-height: 1.6;">
    <h2 style="color: #8b2635;">Nova Mensagem de Contacto — Casa Cortina</h2>
    <p><strong>Nome:</strong> {{ $dados['name'] }}</p>
    <p><strong>Email:</strong> {{ $dados['email'] }}</p>
    <p><strong>Assunto:</strong> {{ $dados['subject'] }}</p>
    <hr>
    <p><strong>Mensagem:</strong></p>
    <p>{!! nl2br(e($dados['message'])) !!}</p>
    <hr>
    <p style="color: #666; font-size: 12px;">
        Recebido em: {{ now()->format('d/m/Y H:i') }}
    </p>
</body>
</html>
