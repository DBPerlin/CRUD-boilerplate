from fastapi import FastAPI, HTTPException
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel
import psycopg2
from psycopg2.extras import RealDictCursor
import os

app = FastAPI(title="API CRUD")

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

DB_URL = os.getenv("DATABASE_URL", "postgresql://admin:senha_padrao@db:5432/crud_db")

def obter_conexao():
    return psycopg2.connect(DB_URL, cursor_factory=RealDictCursor)

class AbacaxiCreate(BaseModel):
    nome: str
    cnpj: str
    status: str = "Ativo"

@app.get("/abacaxis")
def listar_abacaxis():
    conn = obter_conexao()
    cur = conn.cursor()
    cur.execute("SELECT * FROM abacaxis ORDER BY id DESC;")
    abacaxis = cur.fetchall()
    cur.close()
    conn.close()
    return abacaxis

@app.post("/abacaxis")
def criar_abacaxi(abacaxi: AbacaxiCreate):
    conn = obter_conexao()
    cur = conn.cursor()
    try:
        cur.execute(
            "INSERT INTO abacaxis (nome, cnpj, status) VALUES (%s, %s, %s) RETURNING id;",
            (abacaxi.nome, abacaxi.cnpj, abacaxi.status)
        )
        novo_id = cur.fetchone()['id']
        conn.commit()
        return {"message": "Abacaxi cadastrado", "id": novo_id}
    except Exception as e:
        conn.rollback()
        raise HTTPException(status_code=400, detail="Erro ao cadastrar. CNPJ duplicado.")
    finally:
        cur.close()
        conn.close()

@app.delete("/abacaxis/{id}")
def deletar_abacaxi(id: int):
    conn = obter_conexao()
    cur = conn.cursor()
    cur.execute("DELETE FROM abacaxis WHERE id = %s RETURNING id;", (id,))
    deletado = cur.fetchone()
    conn.commit()
    cur.close()
    conn.close()
    if not deletado:
        raise HTTPException(status_code=404, detail="Abacaxi não encontrado")
    return {"message": "Abacaxi deletado"}

@app.put("/abacaxis/{id}")
def atualizar_abacaxi(id: int, abacaxi: AbacaxiCreate):
    conn = obter_conexao()
    cur = conn.cursor()
    cur.execute(
        "UPDATE abacaxis SET nome = %s, cnpj = %s, status = %s WHERE id = %s RETURNING id;",
        (abacaxi.nome, abacaxi.cnpj, abacaxi.status, id))
    atualizado = cur.fetchone()
    conn.commit()
    cur.close()
    conn.close()
    if not atualizado:
        raise HTTPException(status_code=404, detail="Registro não encontrado")
    return {"message": "Registro atualizado com sucesso"}