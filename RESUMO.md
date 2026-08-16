# Resumo do Case Tecnico

## Tarefa 1 — Laravel

- CRUD de clientes.
- Implementado em PHP com Laravel.
- Estrutura MVC.
- Persistencia em MySQL.
- Views com Blade.
- Acesso ao banco com Eloquent ORM.
- Upload de foto usando storage do Laravel.
- Cadastro, listagem, edicao e exclusao testados.
- Miniatura da foto exibida na listagem.
- Interface simples para demonstracao.

MVC: Model `Customer`, Controller `CustomerController`, Views Blade.

## Tarefa 2 — Magento 2

- Modulo `Verano_StorePickup`.
- Testado em Magento Open Source 2.4.9.
- Metodo de entrega `Retirado na Loja`.
- Custo zero.
- Sem cotacao externa.
- Sem chamada para API.
- Aparece no checkout.
- Pode ser selecionado pelo cliente.
- Salvo normalmente no pedido.
- Aparece em Sales -> Orders.
- Coluna `Metodo de Entrega` no grid.
- Filtro do grid funcionando.

O modulo utiliza o sistema nativo de Shipping Carrier do Magento e implementa `collectRates()`.

## Validacao

Tarefa 1:

- CRUD testado localmente.
- Upload e exibicao de foto validados.
- Persistencia no MySQL validada.

Tarefa 2:

- Modulo instalado e testado em Magento 2.4.9 real.
- Checkout exibiu `Retirado na Loja — R$ 0,00`.
- Pedido foi finalizado com o metodo.
- Admin exibiu o pedido corretamente.
- Grid exibiu a coluna de metodo de entrega.
- Filtro do grid foi validado.

Entrega composta por uma aplicacao Laravel e um modulo Magento independente.
