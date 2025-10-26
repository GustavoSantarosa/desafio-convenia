[Voltar](./../README.md)

# Subindo a aplicação

Para subir a aplicação, siga os passos abaixo:

1. Certifique-se de ter o Docker e o Docker Compose instalados em sua máquina.
2. No terminal, navegue até o diretório raiz do projeto.
3. Execute o comando abaixo para construir e iniciar os containers:

```bash
docker-compose up -d --build
```

4. Acesse o container da aplicação:

```bash
docker-compose exec app bash
```

5. Execute as migrations para criar as tabelas no banco de dados:

```bash
php artisan migrate
```

6. (Opcional) Execute os seeders para popular o banco de dados com dados iniciais:

```bash
php artisan db:seed
```

7. A aplicação estará disponível em `http://localhost:8000`.

# Parando a aplicação

Para parar a aplicação, execute o comando abaixo no terminal:

```bash
docker-compose down
```

# Executando os testes

Para executar os testes automatizados, siga os passos abaixo:

1. Acesse o container da aplicação:

```bash
docker-compose exec app bash
```

2. Execute o comando abaixo para rodar os testes com PestPHP:

```bash
./vendor/bin/pest
```

# Estrutura do Projeto

A estrutura do projeto segue as convenções do Laravel, com algumas pastas e arquivos importantes destacados abaixo:

- `app/`: Contém o código-fonte da aplicação, incluindo modelos, controladores e serviços.
- `database/migrations/`: Contém os arquivos de migração para criar e modificar as tabelas do banco de dados.
- `database/seeders/`: Contém os seeders para popular o banco de dados com dados iniciais.
- `tests/`: Contém os testes automatizados escritos com PestPHP.

# Configuração do Ambiente

As configurações do ambiente estão definidas no arquivo `.env`, onde você pode ajustar as variáveis conforme necessário, como as credenciais do banco de dados.
Certifique-se de revisar e ajustar essas configurações antes de iniciar a aplicação.

# Considerações Finais

Sinta-se à vontade para explorar o código-fonte, adicionar novas funcionalidades e melhorar o projeto conforme necessário. Caso tenha dúvidas ou sugestões, fique à vontade para abrir uma issue no repositório do GitHub.
