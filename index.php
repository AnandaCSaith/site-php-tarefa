<?php

$tarefas = [
    [
        "titulo" => "Estudar para a prova de Computação em Nuvem",
        "status" => "Pendente",
        "prioridade" => "Alta"
    ],
    [
        "titulo" => "Fazer atividade prática da AWS EC2",
        "status" => "Em andamento",
        "prioridade" => "Média"
    ],
    [
        "titulo" => "Enviar trabalho no Moodle",
        "status" => "Concluída",
        "prioridade" => "Alta"
    ],
    [
        "titulo" => "Revisar conteúdo de IaaS, PaaS e SaaS",
        "status" => "Pendente",
        "prioridade" => "Baixa"
    ],
    [
        "titulo" => "Organizar arquivos para entregar em ZIP",
        "status" => "Em andamento",
        "prioridade" => "Média"
    ]
];

function corStatus($status) {
    switch ($status) {
        case "Concluída":
            return "status-concluida";
        case "Em andamento":
            return "status-andamento";
        case "Pendente":
            return "status-pendente";
        default:
            return "status-desconhecido";
    }
}

function corPrioridade($prioridade) {
    switch ($prioridade) {
        case "Alta":
            return "prioridade-alta";
        case "Média":
            return "prioridade-media";
        case "Baixa":
            return "prioridade-baixa";
        default:
            return "prioridade-desconhecida";
    }
}

$total = count($tarefas);
$concluidas = 0;
$pendentes = 0;
$andamento = 0;

foreach ($tarefas as $tarefa) {
    if ($tarefa["status"] == "Concluída") $concluidas++;
    if ($tarefa["status"] == "Pendente") $pendentes++;
    if ($tarefa["status"] == "Em andamento") $andamento++;
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciador de Tarefas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        header {
            background: #2d3e50;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }

        h2 {
            margin-top: 0;
        }

        .resumo {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .card {
            flex: 1;
            min-width: 200px;
            background: #f0f0f0;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }

        .card strong {
            font-size: 22px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #2d3e50;
            color: white;
        }

        tr:hover {
            background: #f9f9f9;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            color: white;
            font-size: 13px;
            font-weight: bold;
            display: inline-block;
        }

        /* Status */
        .status-concluida { background: #2ecc71; }
        .status-pendente { background: #e74c3c; }
        .status-andamento { background: #f39c12; }
        .status-desconhecido { background: #7f8c8d; }

        /* Prioridade */
        .prioridade-alta { background: #c0392b; }
        .prioridade-media { background: #2980b9; }
        .prioridade-baixa { background: #27ae60; }
        .prioridade-desconhecida { background: #7f8c8d; }

        footer {
            text-align: center;
            padding: 15px;
            margin-top: 25px;
            font-size: 13px;
            color: #666;
        }
    </style>
</head>
<body>

<header>
    <h1>Lista de Tarefas</h1>
</header>

<div class="container">

    <h2>Resumo</h2>
    <div class="resumo">
        <div class="card">
            <p>Total de tarefas</p>
            <strong><?php echo $total; ?></strong>
        </div>

        <div class="card">
            <p>Concluídas</p>
            <strong><?php echo $concluidas; ?></strong>
        </div>

        <div class="card">
            <p>Em andamento</p>
            <strong><?php echo $andamento; ?></strong>
        </div>

        <div class="card">
            <p>Pendentes</p>
            <strong><?php echo $pendentes; ?></strong>
        </div>
    </div>

    <h2>Tarefas</h2>

    <table>
        <tr>
            <th>#</th>
            <th>Tarefa</th>
            <th>Status</th>
            <th>Prioridade</th>
        </tr>

        <?php foreach ($tarefas as $index => $tarefa): ?>
            <tr>
                <td><?php echo $index + 1; ?></td>
                <td><?php echo $tarefa["titulo"]; ?></td>

                <td>
                    <span class="badge <?php echo corStatus($tarefa["status"]); ?>">
                        <?php echo $tarefa["status"]; ?>
                    </span>
                </td>

                <td>
                    <span class="badge <?php echo corPrioridade($tarefa["prioridade"]); ?>">
                        <?php echo $tarefa["prioridade"]; ?>
                    </span>
                </td>
            </tr>
        <?php endforeach; ?>

    </table>

</div>


</body>
</html>