<?php
session_start();
// Se o usuário não estiver logado, manda de volta para a tela de login
if (!isset($_SESSION['logado'])) {
    header("Location: index.html");
    exit;
}

// Conectar ao banco para buscar as entregas
require 'conexa.php'; 
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Entregas</title>
        <style>
        /* Base e Reset */
        * { box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 10px; /* Margem menor para aproveitar mais a tela do celular */
        }
        .container {
            width: 100%;
            max-width: 500px; /* Mantém o formato de celular mesmo se aberto no PC */
            margin: 0 auto;
            background: #fff;
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        h2 { 
            border-bottom: 2px solid #0066cc; 
            padding-bottom: 8px; 
            font-size: 18px; 
            color: #333; 
            margin-top: 5px;
        }

        /* Formulário Otimizado para Mobile */
        .form-group { margin-bottom: 15px; display: flex; flex-direction: column; }
        
        /* Removemos o display: flex do .form-row para os itens ficarem um embaixo do outro no celular */
        .form-row { display: block; } 
        
        label { font-weight: 500; font-size: 14px; color: #555; }
        
        /* Inputs maiores e mais confortáveis para digitar */
        input[type="text"], input[type="number"], select, textarea { 
            width: 100%;
            padding: 12px; 
            border: 1px solid #ccc; 
            border-radius: 8px; 
            margin-top: 5px; 
            font-size: 16px; /* 16px previne zoom no iOS */
            background-color: #fafafa;
        }
        
        .radio-group { display: flex; gap: 15px; margin-top: 10px; }
        .radio-group label { display: flex; align-items: center; font-size: 16px; }
        .radio-group input[type="radio"] { width: 20px; height: 20px; margin-right: 8px; }

        /* Botões Mobile First */
        .btn-salvar { 
            width: 100%;
            background-color: #28a745; 
            color: white; 
            padding: 16px; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer; 
            font-size: 18px; 
            font-weight: bold;
            margin-top: 10px;
        }
        
        /* Área de Entregas e Mapa */
        .entregas-dia { margin-top: 30px; }
        .entrega-card { 
            border: 1px solid #e0e0e0; 
            padding: 15px; 
            border-radius: 10px; 
            margin-bottom: 15px; 
            background: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .entrega-card h3 { margin-top: 0; font-size: 16px; color: #0066cc; margin-bottom: 10px; }
        .entrega-card p { margin: 6px 0; font-size: 14px; color: #444; line-height: 1.4; }
        
        .botoes-acao { display: flex; flex-direction: column; gap: 10px; margin-top: 15px; }

        .btn-maps { 
            background-color: #0066cc; 
            color: white; 
            padding: 14px; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer; 
            text-decoration: none; 
            display: block; 
            text-align: center;
            font-weight: bold;
        }
        
        .btn-rota-mestre {
            background-color: #17a2b8;
            margin-bottom: 20px;
        }

        .btn-status { 
            width: 100%;
            background-color: #ffc107; 
            color: #333; 
            padding: 14px; 
            border: none; 
            border-radius: 8px; 
            font-weight: bold;
            font-size: 16px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Cadastrar Nova Entrega</h2>
    <form action="salvar_entrega.php" method="POST">
        <div class="form-row">
            <div class="form-group">
                <label>Nome do Recebedor:</label>
                <input type="text" name="nome" placeholder="Ex: João Silva" required>
            </div>
            <div class="form-group">
                <label>Telefone de Contato:</label>
                <input type="text" name="telefone_contato" placeholder="(51) 99999-9999" required>
            </div>
        </div>

        <div class="form-group">
            <label>Endereço Completo (Rua e Número):</label>
            <input type="text" name="endereco" placeholder="Ex: Av. Feitoria, 1000" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Município (RS):</label>
                <input type="text" name="municipio" placeholder="São Leopoldo" value="São Leopoldo" required>
            </div>
            <div class="form-group">
                <label>Preço a Cobrar (R$):</label>
                <input type="number" step="0.01" name="preco" placeholder="0.00">
            </div>
            <div class="form-group">
                <label>Meio de Pagamento:</label>
                <select name="pagamento">
                    <option value="PIX">PIX</option>
                    <option value="Dinheiro">Dinheiro</option>
                    <option value="Cartão">Cartão</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Tipo de Residência:</label>
                <div class="radio-group">
                    <label><input type="radio" name="residencia" value="Casa" checked> Casa</label>
                    <label><input type="radio" name="residencia" value="Apartamento"> Apartamento</label>
                </div>
            </div>
            <div class="form-group">
                <label>Ligar antes?</label>
                <div class="radio-group">
                    <label><input type="radio" name="ligar" value="Sim"> Sim</label>
                    <label><input type="radio" name="ligar" value="Não" checked> Não</label>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Itens a serem entregues:</label>
            <input type="text" name="itens" placeholder="Ex: 2 Caixas, 1 Envelope grande">
        </div>

        <div class="form-group">
            <label>Observação:</label>
            <textarea name="observacao" rows="2" placeholder="Ex: Deixar na portaria..."></textarea>
        </div>

        <button type="submit" class="btn-salvar">Cadastrar Frete</button>
    </form>

    <div class="entregas-dia">
        <h2>Entregas Pendentes</h2>
        
        <?php
        // Busca apenas as entregas que faltam ser feitas
        $sql = "SELECT * FROM entregas WHERE status_entrega = 'Falta Entregar'";
        $resultado = $conexao->query($sql);

        $enderecos_rota = []; // Array para guardar os endereços e criar a rota

        if ($resultado->num_rows > 0) {
            
            // Loop para criar as rotas e os cards html
            $cards_html = "";
            while($row = $resultado->fetch_assoc()) {
                
                // Formata o endereço para o Google Maps entender perfeitamente
                $endereco_formatado = $row['endereco'] . ", " . $row['municipio'] . " - RS";
                $enderecos_rota[] = urlencode($endereco_formatado);

                // Organizando os dados para a tela
                $id = $row['id'];
                $nome = htmlspecialchars($row['nome_cliente']);
                $end = htmlspecialchars($row['endereco']);
                $mun = htmlspecialchars($row['municipio']);
                $tipo = htmlspecialchars($row['tipo_residencia']);
                $preco = number_format($row['preco'], 2, ',', '.');
                $pag = htmlspecialchars($row['meio_pagamento']);
                $ligar = $row['ligar_antes'] == 'Sim' ? 'Sim 📞' : 'Não';
                $tel = htmlspecialchars($row['telefone_contato']);
                $itens = htmlspecialchars($row['itens_entrega']);
                $obs = htmlspecialchars($row['observacao']);

                // Card de cada entrega
                $cards_html .= "
                <div class='entrega-card'>
                    <h3>Cliente: $nome</h3>
                    <p><strong>Endereço:</strong> $end - $tipo - $mun, RS</p>
                    <p><strong>Itens:</strong> $itens | <strong>Cobrar:</strong> R$ $preco ($pag)</p>
                    <p><strong>Ligar antes:</strong> $ligar $tel</p>
                    <p><strong>Obs:</strong> $obs</p>
                    
                    <div class='botoes-acao'>
                        <form action='atualizar_status.php' method='POST' style='margin:0;'>
                            <input type='hidden' name='id' value='$id'>
                            <button type='submit' class='btn-status'>Marcar como Entregue ✅</button>
                        </form>
                        <a href='https://www.google.com/maps/search/?api=1&query=" . urlencode($endereco_formatado) . "' target='_blank' class='btn-maps'>📍 Ver no Mapa</a>
                    </div>
                </div>";
            }

            // Cria o link Mestre da rota do Google
            $link_rota = "https://www.google.com/maps/dir/" . implode("/", $enderecos_rota);

            // Imprime o botão de Roteiro e depois os cards
            echo "<a href='$link_rota' target='_blank' class='btn-maps btn-rota-mestre'>🗺️ Gerar Roteiro do Dia (Maps)</a>";
            echo $cards_html;

        } else {
            echo "<p>Nenhuma entrega pendente! Bom trabalho!</p>";
        }
        ?>
    </div>
</div>

</body>
</html>