[Voltar](./../README.md)

# Resumo do Desenvolvimento do Projeto

Com base no pdf e csv fonecidos, aqui esta um resumo do desenvolvimento do projeto.

## Fase 1: Análise de Requisitos
- Com base no pdf, foram identificados os requisitos do desafio

<p align="center">
    <img src="images/image.png" width="100%">
</p>

## Fase 2: Planejamento

- Definição das tecnologias a serem utilizadas no projeto
- Criação do repositório no GitHub para controle de versão
- Linguagem utilizada php 8.4.10 e laravel 12.
- Banco de dados especifico nao foi mencionado, porem optei por utilizar mysql, por ser amplamente utilizado e suportado pelo laravel.
- Para testes automatizados, utilizei o pestphp, que é uma ferramenta moderna e simples para escrever testes em PHP baseado no PHPUnit.
- Utilização do Docker para criar um ambiente de desenvolvimento consistente e isolado.

## Fase 3: Preparação do Ambiente de Desenvolvimento

- Configuração inicial do ambiente de desenvolvimento com Docker utilizando supervisor para gerenciar os processos de fila e servidor web com swoole
    - Neste caso, eu poderia ter utilizado o server comum do artisan, porem optei por utilizar o swoole para melhorar a performance do servidor web, por ser assíncrono e suportar múltiplas conexões simultâneas. Alem de ser simples de configurar com o laravel octane. Faz sentido, ja iniciar o desenvolvimento por ele, pois la na frente, a mudança posterior, pode acarretar em mais trabalho. pois a forma como o laravel faz o boot dos containers, muda um pouco.
    - Reaproveitei um dos meus dockerfile que costumo utilizar em meus projetos laravel.
- Iniciado o projeto do laravel com a configuração básica, com pestphp ja pre configurado.
- Configurado algumas regras no pint para manter o padrão de código consistente que costumo utilizar nos meus projetos como apoio.

## Fase 4: Desenvolvimento das Funcionalidades
- Para a etapa de autenticação utilizando jwt utilizarei a biblioteca tymon/jwt-auth, que é uma das mais populares e bem suportadas na comunidade laravel.
- Para documentação da api, optei por utilizar o knuckleswtf/scribe, que é uma ferramenta poderosa para gerar documentação de APIs RESTful no laravel.
- Fiz alguns ajustes na organização dos arquivos de middlewares, routes, controllers e services para manter uma estrutura limpa e fácil de entender.
- Observando que o desafio girava em torno de colaboradores e por isso comecei com a modelagem do colaborador, criando migrations, models, factories, controllers e services relacionados.
    - Com o comando `php artisan make:model Collaborator -mfc` criei a model, migration, factory e controller de uma vez.
    - Criei o service para encapsular a lógica de negócio relacionada aos colaboradores, mantendo os controllers mais limpos e focados em lidar com as requisições HTTP.
- Com base no csv fornecido, criei as colunas na migration de colaboradores, os formRequest para validação dos dados de entrada (sim, criei também formRequest para index e show, mais pra frente vocês entenderão o porquê :D), os resources para formatar as respostas da API, e nao menos importante, os faker da factories para utilizar nos testes mais pra frente.
- Criei um script command no composer para rodar o pint com as regras pré-definidas, facilitando a padronização do código, e pela primeira vez, rodei o pint no projeto todo.
- Refinado um pouco as classes criadas, e criado o BaseService para abstrair algumas funcionalidades comuns entre os services.
- Mudando um pouco o foco, comecei a trabalhar na autenticação utilizando jwt.
    - Configurei a biblioteca tymon/jwt-auth no projeto.
    - Criei as rotas necessarias para login, logout e refresh token, e me.
    - Criei um seeder para popular o banco de dados com um usuário admin para facilitar os testes.
    - Habilitei uma validação que checa se o dominio do email existe, para evitar cadastros com emails inválidos.
- Configurei o scribe para gerar a documentação da api e com o comando `php artisan scribe:generate` gerei a documentação inicial.
- Voltando ao foco nos colaboradores, comecei a implementar as funcionalidades de CRUD.
- Adiantei a rota de importação do arquivo csv.
- Adicionei o repository pattern para abstrair as operações com csv, facilitando a manutenção e possíveis mudanças futuras. Um ponto interessante, eu nao julgo necessario utilizar repository para interação com o banco de dados no laravel, uma vez que o próprio eloquent já abstrai bem essas operações utilizando Active Record, porem para manipulação de arquivos csv ou qualquer outra comunicação externa a regra de negocio, acheo interessante essa abordagem.
- Na rota de importação do csv, como um dos requisitos do desafio era utilizar filas para processar o arquivo de forma assíncrona, melhorando a performance e a experiência do usuário, foi implementado, fiquei em duvida se utilizaria o processo de batch, mas achei que estaria exagerando muito e conforme foi orientado a evitar complexidades desnecessarias nao utilizei.
- Criei uma config para gerenciar importações, como regex de aceitação de validações, tamanho de chunk, entre outras coisas, facilitando futuras manutenções, sem a necessidade de alterar o código. Daria para ter criado mais validações, mas como exemplo, achei que era o suficiente.
- Tambem criei o arquivo lang, para demonstrar que eu tambem tenho conhecimento disso, mas nao coloquei muito esforço nisso, pois nao foi requisitado no desafio.
- Criado uma notification conforme solicitado no desafio, para notificar o usuário quando a importação for concluída. basta apenas configurar o email no env.
- Lembra do form request para index? ajustamos ele, e agora ele passa a validar scopes, paginação entre outros, o ceu é o limite. coloquei somente 2 exemplos para demonstrar.
- Realmente, vou parar por aqui, mas ainda faltam algumas funcionalidades, como scopes, testes com o pestphp, policys para autorização, gates, scopes globais, mas caso amanha eu tenha tempo e permitam, eu continuo o desafio, infelizmente trabalhando full time, fazendo freelas e estudando, o tempo anda curto rsrsrs.

## Fase 5: Segundo dia de Desenvolvimento
- Olha só quem voltou para continuar o desafio :D, reparei que o prazo era até dia 28/10 as 16:58 hrs, então vamos lá.
- Criei a fk do owner na migration de collaborators, e criei uma trait com scope global para ajudar a filtrar e no creating de colaboradores, atribuindo o owner automaticamente.
- Montado toda a infraestrutura de testes com pestphp, criando testes de unidade e integração para as principais funcionalidades do sistema. Com auxilio da ia para fazer o "grosso", e algumas adaptações minhas, consegui criar testes interessantes.
  - Ajustado o default do pest para utilizar o database transaction, para manter o banco limpo entre os testes.
  - Criei alguns testes simples de unidade para verificar se tem dd, dump ou die no código, para evitar que isso vá para produção.
  - Criei tambem um autenticador de testes, para facilitar a autenticação nos testes.
  - Por mais que ja havia criado um scope global para prevenir o acesso de colaboradores entre owners diferentes, tambem criei  algumas policies para reforçar a segurança.(a pedido do desafio)

## Fase 6: Finalização e Documentação
- Revisei todo o código, garantindo que estivesse limpo, bem estruturado e seguindo as melhores práticas de desenvolvimento.
- Gere a documentação da API utilizando o Scribe, garantindo que todas as rotas e funcionalidades estivessem bem documentadas para facilitar o uso e entendimento da API.
- Atualizei o README.md com instruções claras sobre como configurar, executar e testar a aplicação.
- Fiz um commit final com todas as alterações e enviei o código para o repositório no GitHub.

# Considerações Finais
- Agradeço pela oportunidade de participar deste desafio técnico. Foi uma experiência valiosa que me permitiu aplicar meus conhecimentos em desenvolvimento web utilizando Laravel e outras tecnologias relacionadas.
- Caso tenha esquecido de alguma coisa ou queira que eu aprofunde mais em algum ponto, estou à disposição para complementar as informações.


