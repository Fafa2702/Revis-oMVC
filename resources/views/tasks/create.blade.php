<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Criar tarefa</title>
</head>
<body>
    <h1>Criar Nova Tarefa</h1>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li style="color: red;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/tasks" method="POST">
        @csrf

        <label>Título:<br>
            <input type="text" name="title" required>
        </label>
        <br><br>

        <label>Descrição:<br>
            <textarea name="description"></textarea>
        </label>
        <br><br>

        <label>Status:<br>
            <select name="status">
                <option value="pendente">Pendente</option>
                <option value="em progresso">Em Progresso</option>
                <option value="concluída">Concluída</option>
            </select>
        </label>
        <br><br>

        <button type="submit">Salvar</button>
        <a href="{{ route('tasks.index') }}">Voltar</a>
    </form>
</body>
</html>
