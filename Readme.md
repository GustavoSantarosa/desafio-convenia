# Desenvolvimento do Desafio Técnico da Convenia

- [Historia](./docs/History.md)
- [Início](./docs/Start.md)
- [Documentação da API](http://localhost:8000/docs) (após subir a aplicação)
- [Postman Collection](http://localhost:8000/docs.postman)
- [OpenAPI Spec](http://localhost:8000/docs.openapi)


...

## Tecnologias Utilizadas

- PHP 8.4.10

  ### Extensões Utilizadas

  - **libzip-dev**: Necessária para manipulação de arquivos ZIP, utilizada em funcionalidades como compactação e descompactação.
  - **unzip**: Ferramenta para descompactar arquivos ZIP, essencial para gerenciar pacotes e dependências.
  - **git**: Sistema de controle de versão distribuído, usado para gerenciar o código-fonte do projeto.
  - **curl**: Biblioteca para transferências de dados com suporte a diversos protocolos, como HTTP e FTP.
  - **libpng-dev**: Biblioteca para manipulação de imagens no formato PNG, útil em funcionalidades gráficas.
  - **libonig-dev**: Biblioteca para suporte a expressões regulares, necessária para o funcionamento do PHP mbstring.
  - **libxml2-dev**: Biblioteca para manipulação de XML, usada em funcionalidades que envolvem processamento de dados estruturados.
  - **libbrotli-dev**: Biblioteca para compressão Brotli, utilizada para otimizar o desempenho de transferências de dados.
  - **pkg-config**: Ferramenta para gerenciar bibliotecas e suas dependências durante a compilação.
  - **pdo** e **pdo_mysql**: Extensões do PHP para conexão e manipulação de bancos de dados MySQL.
  - **zip**: Extensão do PHP para manipulação de arquivos ZIP diretamente no código.
  - **mbstring**: Extensão do PHP para manipulação de strings multibyte, essencial para suporte a diferentes codificações de caracteres.
  - **exif**: Extensão do PHP para leitura de metadados de imagens, como informações de câmeras.
  - **pcntl**: Extensão do PHP para manipulação de processos, usada em tarefas assíncronas e filas.
  - **bcmath**: Extensão do PHP para operações matemáticas de precisão arbitrária, útil em cálculos financeiros.

- Laravel 12
- MySQL
- Docker
- PestPHP
- Laravel Octane com Swoole
- Supervisor
- Laravel Queues

# Bibliotecas Utilizadas
- [tymon/jwt-auth](https://jwt-auth.readthedocs.io/en/develop/): Biblioteca para autenticação via JWT (JSON Web Tokens) no Laravel.
- [knuckleswtf/scribe](https://scribe.knuckles.wtf/laravel/): Ferramenta para geração automática de documentação de APIs RESTful no Laravel.
