"""API Flask do projeto Meu Mundo.

Usa o MESMO banco MySQL do projeto (banco/banco.sql, tabela `mensagens`).

Rotas:
    GET  /mensagens  -> lista todas as mensagens (mais recentes primeiro)
    POST /mensagens  -> cadastra uma nova mensagem (JSON)
"""
import re

import pymysql
from flask import Flask, jsonify, request
from flask_cors import CORS

app = Flask(__name__)

# CORS ativado: permite que a página HTML (outra origem) acesse esta API.
CORS(app)

DB_CONFIG = {
    "host": "localhost",
    "user": "root",
    "password": "",
    "database": "meu_mundo",
    "charset": "utf8mb4",
    "cursorclass": pymysql.cursors.DictCursor,
}

EMAIL_REGEX = re.compile(r"^[^@\s]+@[^@\s]+\.[^@\s]+$")


def get_connection():
    return pymysql.connect(**DB_CONFIG)


@app.get("/mensagens")
def listar_mensagens():
    try:
        conexao = get_connection()
        try:
            with conexao.cursor() as cursor:
                cursor.execute(
                    "SELECT id, nome, email, mensagem, data_envio "
                    "FROM mensagens ORDER BY id DESC"
                )
                registros = cursor.fetchall()
        finally:
            conexao.close()
    except pymysql.MySQLError as erro:
        return jsonify({"erro": f"Erro no banco de dados: {erro}"}), 500

    for registro in registros:
        # datetime não é serializável em JSON: converte para texto
        registro["data_envio"] = str(registro["data_envio"])

    return jsonify(registros), 200


@app.post("/mensagens")
def cadastrar_mensagem():
    dados = request.get_json(silent=True)

    if not isinstance(dados, dict):
        return jsonify({"erro": "Envie um corpo JSON válido "
                                "(Content-Type: application/json)."}), 400

    nome = str(dados.get("nome", "")).strip()
    email = str(dados.get("email", "")).strip()
    mensagem = str(dados.get("mensagem", "")).strip()

    if not nome or not email or not mensagem:
        return jsonify({"erro": "Preencha todos os campos."}), 400

    if len(nome) > 100 or len(email) > 150:
        return jsonify({"erro": "Nome (máx. 100) ou e-mail (máx. 150) "
                                "muito longo."}), 400

    if not EMAIL_REGEX.match(email):
        return jsonify({"erro": "E-mail inválido."}), 400

    try:
        conexao = get_connection()
        try:
            with conexao.cursor() as cursor:
                cursor.execute(
                    "INSERT INTO mensagens (nome, email, mensagem) "
                    "VALUES (%s, %s, %s)",
                    (nome, email, mensagem),
                )
                novo_id = cursor.lastrowid
            conexao.commit()
        finally:
            conexao.close()
    except pymysql.MySQLError as erro:
        return jsonify({"erro": f"Erro no banco de dados: {erro}"}), 500

    return jsonify({
        "id": novo_id,
        "mensagem": "Mensagem cadastrada com sucesso!",
    }), 201


if __name__ == "__main__":
    app.run(host="127.0.0.1", port=5000, debug=True)
