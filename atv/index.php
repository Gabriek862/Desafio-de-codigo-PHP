<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscricão</title>
</head>
<body>
    <h1>Inscricão para evento</h1>

    
    <form action="processar.php" method="POST">
        <div>
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required>
        </div>
        
        <div>
            <label for="idade">Idade:</label>
            <input type="number" id="idade" name="idade" required>
        </div>

        <div>
            <label for="interesse">Tem interesse em participar?</label>
            
            <select id="interesse" name="interesse" required>
                <option value="positivo">Sim</option>
                <option value="negativo">Não</option>
            </select>
        </div>
        
        <button type="submit">
            Enviar Inscrição
        </button>
    </form>
</body>
</html>
