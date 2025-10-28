[Voltar](./../README.md)

## Testes Automatizados

Os testes automatizados foram desenvolvidos utilizando o PestPHP, uma ferramenta moderna e simples para escrever testes em PHP baseado no PHPUnit. A seguir, estão os principais aspectos dos testes implementados:

- **Cobertura de Testes**: Foram criados testes para as principais funcionalidades da aplicação, incluindo testes de unidade para serviços e modelos, bem como testes de integração para as rotas da API.

- **Factories e Seeders**: Utilizei factories para gerar dados de teste realistas, facilitando a criação de cenários variados para os testes. Seeders foram utilizados para popular o banco de dados com dados iniciais necessários para os testes.

- **Execução dos Testes**: Os testes podem ser executados facilmente dentro do ambiente Docker configurado para o projeto. Basta acessar o container da aplicação e rodar o comando do PestPHP.

## Como Executar os Testes

Para executar os testes automatizados, siga os passos abaixo:

1. Acesse o container da aplicação:

```bash
docker-compose exec desafio-convenia bash
```
2. Antes de rodar os testes, certifique-se de que o banco de dados de teste está configurado corretamente no arquivo `.env.testing` e que as migrations foram executadas:

```bash
php artisan migrate --database=sqlite
```

3. Execute o comando do PestPHP para rodar os testes:

```bash
./vendor/bin/pest
```
ou
```bash
php artisan test
```
