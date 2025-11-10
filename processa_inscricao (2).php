<?php
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Captura e limpa os dados do formulário
    $nome = filter_var(trim($_POST["nome"]), FILTER_SANITIZE_STRING);
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $instituicao = filter_var(trim($_POST["instituicao"]), FILTER_SANITIZE_STRING);
    $municipio = filter_var(trim($_POST["municipio"]), FILTER_SANITIZE_STRING); // Novo campo
    $data_inscricao = date("d/m/Y H:i:s");
    
    // Validação dos campos obrigatórios
    if (empty($nome) || empty($email) || empty($municipio)) { // Adiciona validação do município
        http_response_code(400); 
        echo json_encode(['message' => 'Nome, E-mail e Município são obrigatórios.']);
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['message' => 'E-mail inválido.']);
        exit;
    }
    
    // Salva no arquivo CSV
    $arquivo = 'inscricoes.csv';
    // Se o arquivo não existe, cria com o novo cabeçalho
    if (!file_exists($arquivo)) {
        $cabecalho = "Nome Completo,Email,Instituicao/Empresa,Municipio,Data da Inscricao\n";
        file_put_contents($arquivo, $cabecalho);
    }
    
    // Prepara a linha para salvar no CSV
    $nome_csv = str_replace(',', ';', $nome);
    $instituicao_csv = str_replace(',', ';', $instituicao);
    $municipio_csv = str_replace(',', ';', $municipio); // Prepara o novo campo
    $linha = "{$nome_csv},{$email},{$instituicao_csv},{$municipio_csv},{$data_inscricao}\n";
    
    // Adiciona a linha ao arquivo
    file_put_contents($arquivo, $linha, FILE_APPEND | LOCK_EX);
    
    // Configuração do e-mail de confirmação
    $para = $email;
    $assunto = "=?UTF-8?B?" . base64_encode("Inscrição Confirmada - XV ENEOESTE 2025") . "?=";
    
    $mensagem = "Olá, {$nome}!\n\n";
    $mensagem .= "Sua inscrição para o XV Encontro dos Economistas do Centro Oeste (ENEOESTE) 2025 foi recebida com sucesso!\n\n";
    $mensagem .= "Detalhes do Evento:\n";
    $mensagem .= "- Data: 30 e 31 de Outubro de 2025\n";
    $mensagem .= "- Local: Centro de Convenções Dr. José Roberto Tadros (SENAC HUB), Campo Grande - MS\n\n";
    $mensagem .= "Este é um e-mail automático, por favor, não responda.\n\n";
    $mensagem .= "Atenciosamente,\n\n";
    $mensagem .= "Comissão Organizadora\nCORECON-MS";
    
    $headers = "From: CORECON-MS <nao-responda@coreconms.org.br>\r\n";
    $headers .= "Reply-To: coreconms.secretaria@gmail.com\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    
    // Tenta enviar o e-mail
    $enviado = @mail($para, $assunto, $mensagem, $headers);
    
    if ($enviado) {
        http_response_code(200);
        echo json_encode(['message' => 'Inscrição realizada com sucesso. Verifique seu e-mail!']);
    } else {
        error_log("Falha ao enviar e-mail para: {$email}");
        http_response_code(200);
        echo json_encode(['message' => 'Inscrição realizada, mas houve um problema ao enviar o e-mail de confirmação.']);
    }
    
    exit;
    
} else {
    http_response_code(405);
    echo json_encode(['message' => 'Método não permitido.']);
    exit;
}
?>