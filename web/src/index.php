<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Abacaxis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">CRUD BOILERPLATE</h2>
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title" id="tituloFormulario">Novo Abacaxi</h5>
            <form id="formAbacaxi" class="row g-3">
                <div class="col-md-5">
                    <label>Nome do Abacaxi</label>
                    <input type="text" id="nome" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label>CNPJ</label>
                    <input type="text" id="cnpj" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label>Status</label>
                    <select id="status" class="form-select">
                        <option value="Ativo">Ativo</option>
                        <option value="Inativo">Inativo</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary" id="btnSalvar">Cadastrar</button>
                    <button type="button" class="btn btn-secondary d-none" id="btnCancelar" onclick="cancelarEdicao()">Cancelar Edição</button>
                </div>
            </form>
        </div>
    </div>
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Abacaxis Cadastrados</h5>
            <table class="table table-striped mt-3">
                <thead>
                    <tr>
                        <th>ID</th><th>Nome</th><th>CNPJ</th><th>Status</th><th>Ações</th>
                    </tr>
                </thead>
                <tbody id="tabelaAbacaxis"></tbody>
            </table>
        </div>
    </div>  
</div>
<script>
    const API_URL = 'http://localhost:8000/abacaxis';
    
    //Variável de controle de estado: armazena o ID do abacaxi que está sendo editado
    let idEditando = null;

    async function carregarAbacaxis() {
        const resposta = await fetch(API_URL);
        const abacaxis = await resposta.json();
        const tbody = document.getElementById('tabelaAbacaxis');
        tbody.innerHTML = '';
        abacaxis.forEach(c => {
            //Evita que aspas simples no nome quebrem o argumento do onclick do botão editar
            const nomeSeguro = c.nome.replace(/'/g, "\\'");

            tbody.innerHTML += `
                <tr>
                    <td>${c.id}</td><td>${c.nome}</td><td>${c.cnpj}</td>
                    <td><span class="badge ${c.status === 'Ativo' ? 'bg-success' : 'bg-danger'}">${c.status}</span></td>
                    <td>
                        <button class="btn btn-sm btn-warning me-1" onclick="prepararEdicao(${c.id}, '${nomeSeguro}', '${c.cnpj}', '${c.status}')">Editar</button>
                        <button class="btn btn-sm btn-danger" onclick="deletarAbacaxi(${c.id})">Excluir</button>
                    </td>
                </tr>`;
        });
    }

    //Função que joga os dados da tabela de volta nos inputs e muda o comportamento do formulário
    function prepararEdicao(id, nome, cnpj, status) {
        idEditando = id;
        
        document.getElementById('nome').value = nome;
        document.getElementById('cnpj').value = cnpj;
        document.getElementById('status').value = status;
        
        document.getElementById('tituloFormulario').innerText = `Editar Abacaxi (ID: ${id})`;
        document.getElementById('btnSalvar').innerText = 'Atualizar';
        document.getElementById('btnSalvar').classList.replace('btn-primary', 'btn-warning');
        document.getElementById('btnCancelar').classList.remove('d-none');
        
        window.scrollTo(0, 0); //Sobe a página pro usuário ver o formulário preenchido
    }

    //Função que limpa o estado de edição e volta o formulário para o modo padrão "Cadastro"
    function cancelarEdicao() {
        idEditando = null;
        document.getElementById('formAbacaxi').reset();
        
        document.getElementById('tituloFormulario').innerText = 'Novo Abacaxi';
        document.getElementById('btnSalvar').innerText = 'Cadastrar';
        document.getElementById('btnSalvar').classList.replace('btn-warning', 'btn-primary');
        document.getElementById('btnCancelar').classList.add('d-none');
    }

    document.getElementById('formAbacaxi').addEventListener('submit', async (e) => {
        e.preventDefault();
        const dados = {
            nome: document.getElementById('nome').value,
            cnpj: document.getElementById('cnpj').value,
            status: document.getElementById('status').value
        };

        //Define dinamicamente o método HTTP e a URL com base no estado do sistema
        const metodoHTTP = idEditando ? 'PUT' : 'POST';
        const urlEndpoint = idEditando ? `${API_URL}/${idEditando}` : API_URL;

        const resposta = await fetch(urlEndpoint, {
            method: metodoHTTP,
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(dados)
        });

        if (resposta.ok) {
            cancelarEdicao(); //Limpa os campos e redefine o estado (idEditando vira null de novo)
            carregarAbacaxis();
        } else {
            alert("Erro ao salvar dados. Verifique se o CNPJ já existe.");
        }
    });

    async function deletarAbacaxi(id) {
        if(confirm("Tem certeza que deseja excluir este abacaxi?")) {
            await fetch(`${API_URL}/${id}`, { method: 'DELETE' });
            carregarAbacaxis();
        }
    }
    carregarAbacaxis();
</script>
</body>
</html>