# Case Tecnico

Este repositorio contem duas tarefas independentes do desafio tecnico:

- Tarefa 1: CRUD de clientes usando PHP, Laravel e MVC.
- Tarefa 2: modulo Magento 2 com o metodo de entrega `Retirado na Loja`.

## Estrutura do projeto

- `case_tecnico_essentia/`
- `teste-essentia/`
- `desafio-magento/Verano/StorePickup/`

`teste-essentia` e a aplicacao Laravel completa da Tarefa 1.

`desafio-magento/Verano/StorePickup` contem somente o modulo Magento solicitado na Tarefa 2.

A instalacao completa do Magento usada durante os testes locais nao faz parte da entrega.

# Tarefa 1 - Laravel

Foi desenvolvido um CRUD de clientes contendo:

- cadastro;
- listagem;
- edicao;
- exclusao;
- nome;
- e-mail;
- telefone;
- foto;
- persistencia em MySQL;
- miniatura da foto na listagem.

Tecnologias utilizadas:

- PHP;
- Laravel;
- Blade;
- Eloquent ORM;
- MySQL;
- MVC;
- Composer.

Organizacao MVC no projeto:

- Model: `app/Models/Customer.php`
- Controller: `app/Http/Controllers/CustomerController.php`
- Views: `resources/views/customers/`
- Rotas: `routes/web.php`
- Migration: `database/migrations/2026_08_14_000000_create_customers_table.php`

## Requisitos locais da Tarefa 1

Para executar a aplicacao Laravel, sao necessarios:

- PHP compativel;
- Composer;
- MySQL.

O ambiente usado durante o desenvolvimento e teste utilizou:

- Ubuntu via WSL2;
- PHP 8.5;
- Composer 2.9;
- MySQL 8.4 via Docker.

Docker nao e obrigatorio para a aplicacao Laravel; ele foi utilizado localmente apenas para disponibilizar o MySQL.

## Configuracao da Tarefa 1

Entre na pasta da aplicacao:

- `cd teste-essentia`

Instale as dependencias:

- `composer install`

Crie o arquivo de ambiente:

- `cp .env.example .env`

Gere a chave da aplicacao:

- `php artisan key:generate`

Configure o banco no `.env`:

- `DB_CONNECTION=mysql`
- `DB_HOST=127.0.0.1`
- `DB_PORT=3306`
- `DB_DATABASE=<banco>`
- `DB_USERNAME=<usuario>`
- `DB_PASSWORD=<senha>`

Depois execute:

- `php artisan config:clear`
- `php artisan migrate`
- `php artisan storage:link`
- `php artisan serve`

A aplicacao normalmente ficara disponivel em `http://127.0.0.1:8000`.

O comando `php artisan storage:link` e necessario para que as fotos armazenadas no storage publico possam ser exibidas no navegador.

## Banco usado nos testes da Tarefa 1

Durante os testes foi utilizado MySQL 8.4 em Docker.

Exemplo generico e opcional para ambiente local:

- `docker run --name mysql-local -e MYSQL_ROOT_PASSWORD=<senha> -e MYSQL_DATABASE=<banco> -p 3306:3306 -d mysql:8.4`

Esse exemplo nao e obrigatorio; qualquer MySQL compativel configurado no `.env` pode ser utilizado.

## Funcionalidades validadas da Tarefa 1

Foram testados manualmente:

- cadastro de cliente;
- upload da foto;
- miniatura da foto;
- listagem;
- edicao;
- exclusao;
- persistencia no MySQL.

A interface foi mantida propositalmente simples, pois o foco era demonstrar a implementacao do CRUD e o padrao MVC.

# Tarefa 2 - Magento 2

Foi criado o modulo Magento `Verano_StorePickup`.

Objetivo: adicionar o metodo de entrega `Retirado na Loja`.

Caracteristicas:

- metodo de entrega customizado;
- custo zero;
- nenhuma chamada para API externa;
- nenhuma cotacao de transportadora;
- disponivel no checkout;
- salvo normalmente no pedido;
- exibido no Admin;
- exibido no grid de pedidos;
- filtro textual no grid.

## Estrutura do modulo Magento

- `desafio-magento/Verano/StorePickup/registration.php`
- `desafio-magento/Verano/StorePickup/composer.json`
- `desafio-magento/Verano/StorePickup/etc/module.xml`
- `desafio-magento/Verano/StorePickup/etc/config.xml`
- `desafio-magento/Verano/StorePickup/etc/adminhtml/system.xml`
- `desafio-magento/Verano/StorePickup/Model/Carrier/StorePickup.php`
- `desafio-magento/Verano/StorePickup/view/adminhtml/ui_component/sales_order_grid.xml`

Resumo dos arquivos:

- `registration.php`: registra o modulo no Magento.
- `module.xml`: declara o modulo.
- `config.xml`: configura o carrier e valores padrao.
- `system.xml`: disponibiliza configuracao no Admin.
- `StorePickup.php`: implementa o Carrier e `collectRates()`.
- `sales_order_grid.xml`: configura a coluna do metodo de entrega e filtro no grid.

## Versao utilizada no teste Magento

O modulo foi efetivamente instalado e testado em:

- Magento Open Source 2.4.9;
- PHP 8.5;
- MySQL 8.4;
- OpenSearch 3.x;
- Nginx;
- PHP-FPM 8.5;
- Composer;
- Ubuntu / WSL2.

## Instalacao do modulo em uma loja Magento existente

A entrega contem somente o modulo.

Copie `desafio-magento/Verano/StorePickup` para `app/code/Verano/StorePickup`.

Depois execute na raiz da instalacao Magento:

- `php bin/magento module:enable Verano_StorePickup`
- `php bin/magento setup:upgrade`
- `php bin/magento cache:flush`

Em ambiente que utilize compilacao, pode ser necessario executar:

- `php bin/magento setup:di:compile`

## Configuracao no Admin

Apos a instalacao, acesse:

- Stores
- Configuration
- Sales
- Delivery Methods

Deve aparecer `Retirado na Loja`.

O metodo pode ser habilitado e configurado nessa tela.

## Funcionamento

Fluxo resumido:

- checkout;
- Magento solicita os metodos de entrega;
- `Verano_StorePickup` responde atraves de `collectRates()`;
- retorna `Retirado na Loja`;
- custo 0;
- cliente seleciona;
- metodo fica associado ao pedido.

## Validacao realizada

Foi testado em uma instalacao real do Magento Open Source 2.4.9:

- Magento reconheceu `Verano_StorePickup`;
- modulo foi habilitado;
- `setup:upgrade` executou corretamente;
- `setup:di:compile` executou corretamente;
- metodo apareceu no Admin;
- metodo apareceu no checkout;
- metodo pode ser selecionado;
- valor do frete ficou em R$ 0,00;
- pedido foi finalizado;
- pedido foi exibido em Sales -> Orders;
- coluna `Metodo de Entrega` apareceu no grid;
- valor `Retirado na Loja - Retirado na Loja` apareceu no pedido;
- filtro por metodo de entrega funcionou.

Durante o teste foi identificado e corrigido um problema de validacao do XML do UI Component: o `sortOrder` da coluna precisava ser atributo de `<column>` em vez de elemento dentro de `<settings>` para ser valido no Magento 2.4.9.

# Ambiente Magento utilizado para teste

A instalacao completa do Magento foi criada somente para validacao local do modulo e nao faz parte deste repositorio.

## Magento via Composer

A instalacao Magento Open Source foi criada com Composer:

- `composer create-project --repository-url=https://repo.magento.com/ magento/project-community-edition .`

O `repo.magento.com` exige Magento Marketplace Access Keys:

- Public Key: usada como Username do Composer.
- Private Key: usada como Password do Composer.

Nenhuma chave real deve ser versionada.

## Extensoes PHP necessarias encontradas durante a instalacao

Durante a instalacao, foi necessario habilitar extensoes PHP como:

- bcmath;
- gd;
- soap.

Exemplos utilizados:

- `sudo apt install php8.5-bcmath`
- `sudo apt install php8.5-gd`
- `sudo apt install php8.5-soap`

Outras extensoes exigidas pelo Magento devem estar disponiveis conforme a versao utilizada.

## MySQL local para Magento

Foi utilizado MySQL 8.4 via Docker.

O banco Magento rodou em porta diferente do banco usado nos testes Laravel.

Exemplo generico e opcional para desenvolvimento local:

- `docker run --name mysql-magento -e MYSQL_ROOT_PASSWORD=<senha> -e MYSQL_DATABASE=<banco> -p <porta>:3306 -d mysql:8.4`

Durante os testes, o MySQL com binary logging impediu a criacao de triggers do Magento. No ambiente local foi necessario habilitar:

- `SET GLOBAL log_bin_trust_function_creators = 1;`

Esse ajuste foi usado apenas no ambiente local de desenvolvimento/teste e nao e uma recomendacao de producao.

## OpenSearch

Magento 2.4.9 foi testado com OpenSearch 3.x em Docker.

O servico ficou disponivel localmente na porta `9200`.

No ambiente local de desenvolvimento, a seguranca do OpenSearch foi desativada para simplificar os testes. O container utilizou conceitos equivalentes a:

- `discovery.type=single-node`
- `DISABLE_SECURITY_PLUGIN=true`

Isso foi somente para ambiente local.

## Instalacao Magento

Foi utilizado `php bin/magento setup:install` configurando:

- base URL;
- MySQL;
- usuario Admin;
- idioma;
- moeda;
- timezone;
- OpenSearch.

Exemplo com placeholders:

- `php bin/magento setup:install --base-url=<base_url> --db-host=<db_host> --db-name=<db_name> --db-user=<db_user> --db-password=<db_password> --admin-user=<usuario_admin> --admin-password=<senha_admin> --admin-email=<email_admin> --admin-firstname=<nome> --admin-lastname=<sobrenome> --language=pt_BR --currency=BRL --timezone=America/Sao_Paulo --search-engine=opensearch --opensearch-host=127.0.0.1 --opensearch-port=9200`

## Arquivos estaticos

Durante a configuracao local, foram utilizados:

- `php bin/magento deploy:mode:set developer`
- `php bin/magento setup:static-content:deploy -f pt_BR en_US`
- `php bin/magento cache:flush`

Isso ajudou a disponibilizar corretamente CSS e JS no ambiente local.

## Nginx e PHP-FPM

Inicialmente, o servidor interno do PHP nao serviu corretamente os assets do Magento.

Por isso, o ambiente final utilizou:

- Nginx;
- PHP-FPM 8.5.

Foram instalados:

- `sudo apt install nginx`
- `sudo apt install php8.5-fpm`

O Nginx utilizou o `nginx.conf.sample` que acompanha o Magento.

O root efetivo fica em `<MAGENTO_ROOT>/pub`.

## Permissoes

Nginx/PHP-FPM precisam conseguir:

- ler os arquivos da aplicacao;
- escrever em `var`;
- escrever em `generated`;
- escrever em `pub/static`;
- escrever em `pub/media`.

As permissoes devem ser configuradas corretamente para o usuario/grupo do servidor web. No Ubuntu, normalmente Nginx/PHP-FPM utilizam `www-data`.

## Sessoes PHP

Durante o teste houve problema de permissao em `/var/lib/php/sessions`.

O PHP-FPM precisava ter acesso ao diretorio de sessoes. Esse item foi tratado como troubleshooting do ambiente local, nao como passo obrigatorio para todo ambiente.

## Two-Factor Authentication

O Magento Admin possui 2FA habilitado por padrao.

No ambiente exclusivamente local de desenvolvimento, ele foi desabilitado para facilitar o teste administrativo.

Modulos envolvidos:

- `Magento_AdminAdobeImsTwoFactorAuth`;
- `Magento_TwoFactorAuth`.

Isso foi feito apenas para ambiente local de teste. Nao e recomendado desabilitar 2FA em producao.

## Codigo gerado / Interceptors

Apos alteracoes de modulos, foi necessario regenerar codigo:

- `php bin/magento setup:di:compile`

Tambem foi utilizado:

- `php bin/magento cache:flush`

Quando necessario, foi feita limpeza de `generated/` no ambiente local para regeneracao das classes/interceptors.

## Fluxo usado para testar o modulo

1. Instalar Magento.
2. Instalar e habilitar `Verano_StorePickup`.
3. Abrir Admin.
4. Confirmar metodo em Delivery Methods.
5. Criar produto simples.
6. Reindexar.
7. Adicionar produto ao carrinho.
8. Abrir checkout.
9. Preencher endereco.
10. Selecionar `Retirado na Loja`.
11. Confirmar frete R$ 0,00.
12. Finalizar pedido.
13. Abrir Sales -> Orders.
14. Confirmar coluna Metodo de Entrega.
15. Testar filtro.

Comandos usados durante o fluxo:

- `php bin/magento indexer:reindex`
- `php bin/magento cache:flush`

# Observacoes finais

As solucoes foram mantidas simples e focadas nos requisitos do case. No Laravel, nao foram adicionadas camadas desnecessarias. No Magento, nao foi alterado core e o modulo utiliza mecanismos nativos da plataforma.
