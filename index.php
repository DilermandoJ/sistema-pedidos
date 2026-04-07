<?php

require_once 'Cliente.php';
require_once 'Produto.php';
require_once 'ItemPedido.php';
require_once 'Pedido.php';

// Dependência (uso de classes dentro de outra)
$cliente = new Cliente("Dilermando Lourenço", "dilermandolourencocanal@.com");

$produto1 = new Produto("Notebook", 3000);
$produto2 = new Produto("Mouse", 100);

// Pedido (associação com Cliente)
$pedido = new Pedido(1, date('Y-m-d'), $cliente);

// Composição (ItemPedido pertence ao Pedido)
$item1 = new ItemPedido($produto1, 1);
$item2 = new ItemPedido($produto2, 2);

$pedido->adicionarItem($item1);
$pedido->adicionarItem($item2);

// Exibir resultado
$pedido->exibirPedido();
