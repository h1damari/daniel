<?php

/*
require_once("util/Conexao.php");

//Testar a conexão com o banco de dados
$conexao = Conexao::getConexao();
print_r($conexao);
*/

require_once("modelo/Cliente.php");
require_once("modelo/ClientePF.php");
require_once("modelo/ClientePJ.php");
require_once("dao/ClienteDAO.php");

$clienteDAO = new ClienteDAO();

do{
    echo "\n\n...CADASTRO DE CLIENTELA...\n\n";
    echo "1 - Inserri Cliente PF\n";
    echo "2 - Inserrri Cliente PJ\n";
    echo "3 - Listar\n";
    echo "4 - Buscar\n";
    echo "5 - Excluir\n";
    echo "0 - Sair\n";

    $opcao = readline("Informe a opção: ");

    switch($opcao){
        case 1:
            //Inserir
            $clientePF = new ClientePF();
            $clientePF->setNomeCompleto(readline("Informe o nome completo: "));
            $clientePF->setNomeSocial(readline("Informe seu nome social: "));
            $clientePF->setCpf(readline("Informe seu CPF: "));
            $clientePF->setEmail(readline("Informe seu e-mail: "));

            $clienteDAO->inserir($clientePF);
        break;

        case 2:
            $clientePJ = new ClientePJ();
            $clientePJ->setRazaoSocial(readline("Informe a razão social: "));
            $clientePJ->setNomeSocial(readline("Informe seu nome social: "));
            $clientePJ->setCnpj(readline("Informe seu CNPJ: "));
            $clientePJ->setEmail(readline("Informe seu e-mail: "));

            $clienteDAO->inserir($clientePJ);
            break;

        case 3:
            //Listar
            $clientes = $clienteDAO->listar();
            foreach($clientes as $c){
                echo $c . "\n";
            }
            break;

        case 4:
            //Buscar
            //1 - Ler o ID do cliente a ser buscado
            $buscaID = readline("Informe o ID do cliente a ser buscado: ");
            
            //2 - Buscar o cliente no banco de dados pelo ID ()
            $clientes = $clienteDAO->buscarPorID($buscaID);
            //3 - Exibir os dados do cliente encontrado
            echo $clientes;
            //3.1 - OU mensagem que nenhum cliente foi encontrado
            if($clientes == null)
                echo "\nCliente não encontrado";
            break;

        case 5:
            //1 - Ler o ID do cliente a ser excluido
            $delete = readline("Qual o índice da pessoa a ser removida? ");

            //2 - Validar se o cliente existe (chamar o buscar do DAO)
            if($clienteDAO->buscarPorID($delete) == null){
                echo "\nID não encontrado.";
            }
            //3 - Excluir o cliente do banco de dados
            else{
                $clienteDAO->excluirPorID($delete);
                echo "\nCliente removido com sucesso!";
            }

            break;

        case 0:
            echo "Saindo";
            sleep(1); echo "."; sleep(1); echo "."; sleep(1); echo "."; sleep(1);
            break;

        default:
            echo "Opção inválida!";
            break;
    }
}while($opcao != 0);