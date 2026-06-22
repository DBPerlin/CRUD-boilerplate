# 🍍 CRUD Boilerplate (PHP + FastAPI + PostgreSQL)

## 📝 Descrição do projeto
Este projeto é um **template base de arquitetura** (*boilerplate*) para CRUD. A ideia é facilitar meu trabalho inicial no desenvolvimento de um novo projeto!

---

## 🚀 Tecnologias utilizadas

* **Frontend:** PHP 8.2, HTML5, Vanilla JavaScript (Fetch API) e Bootstrap 5.
* **Backend:** Python 3.10, FastAPI e Psycopg2.
* **Banco de Dados:** PostgreSQL 15.
* **Infraestrutura:** Docker e Docker Compose.

---

## 📂 Estrutura do projeto

```text
crud-boilerplate/
├── backend/            # API RESTful em FastAPI
│   ├── app/            # Código fonte da API (main.py)
│   ├── Dockerfile      # Configuração da imagem do backend
│   └── requirements.txt# Dependências do Python
├── db/                 # Banco de Dados
│   └── init.sql        # Script de inicialização
├── web/                # Interface do Usuário
│   ├── src/            # Páginas web (index.php)
│   ├── apache-template.conf # Configurações do Apache
│   └── Dockerfile      # Configuração da imagem do frontend
├── docker-compose.yml  # Orquestração dos contêineres
└── .env.example        # Template de variáveis de ambiente
```

## 🛠️ Como rodar o projeto localmente
### Pré-requisitos
São necessários o Docker e o Docker Compose instalados na sua máquina.

### 1° Clone este repositório:
```
git clone https://github.com/DBPerlin/CRUD-boilerplate.git
cd CRUD-boilerplate
```

### 2° Configure as Variáveis de Ambiente:
```
cp .env.example .env
```

### 3° Inicie os Contêineres:
```
docker compose up -d --build
```

### Acesso
Para acessar a aplicação:
- Web (Interface): http://localhost:8080
- Documentação da API (Swagger): http://localhost:8000/docs

## 📡 Endpoints da API

| Método | Endpoint       | Descrição|
|--------|----------------|----------|
| GET    | /abacaxis      | Retorna a lista de todos os registros.|
| POST   | /abacaxis      | Cria um novo registro.|
| PUT    | /abacaxis/{id} | Atualiza os dados de um registro pelo ID.|
| DELETE | /abacaxis/{id} | Remove um registro específico pelo ID.|

> Desenvolvido por: Manuella Perlin