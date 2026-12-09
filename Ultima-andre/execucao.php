<?php


require_once("modelo/Participantes.php");
require_once("modelo/Equipe.php");
require_once("modelo/Piloto.php");
require_once("dao/ParticipantesDAO.php");

$participanteDAO = new ParticipantesDAO();

do{
    echo "\n\n...FIA FORMULA 1...\n\n";
    echo "1 - Inserir Equipe\n";
    echo "2 - Inserir Piloto\n";
    echo "3 - Listar\n";
    echo "4 - Buscar\n";
    echo "5 - Excluir\n";
    echo "6 - Corrida Foda\n";
    echo "0 - Sair\n";

    $opcao = readline("Informe a opção: ");

    switch($opcao){
        case 1:
            //Inserir
            $participanteE = new Equipe();
            $participanteE->setNome(readline("Informe o nome da equipe: "));
            $participanteE->setPatrocinio(readline("Informe o patrocinador: "));
            $participanteE->setDiretor(readline("Informe o nome do diretor: "));
            $participanteE->setCarro(readline("Informe o carro da equipe: "));
            $participanteE->setCor(readline("Informe a cor da equipe: "));

            $participanteDAO->inserir($participanteE);
        break;

        case 2:
            $participanteP = new Piloto();
            $participanteP->setNome(readline("Informe o nome do piloto: "));
            $participanteP->setPatrocinio(readline("Informe o patrocinador: "));
            $participanteP->setNroPiloto(readline("Informe o número do piloto: "));
            $participanteP->setIdade(readline("Informe a idade do piloto: "));
            $participanteP->setNacionalidade(readline("Informe a nacionalidade: "));

            $participanteDAO->inserir($participanteP);
            break;

        case 3:
            //Listar
            $participantes = $participanteDAO->listar();
            foreach($participantes as $p){
                echo $p . "\n";
            }
            break;

        case 4:
            //Buscar
            //1 - Ler o ID do participante a ser buscado
            $buscaID = readline("Informe o ID do participante a ser buscado: ");
            
            //2 - Buscar o participante no banco de dados pelo ID ()
            $participantes = $participanteDAO->buscarPorID($buscaID);
            //3 - Exibir os dados do participante encontrado
            echo $participantes;
            //3.1 - OU mensagem que nenhum participante foi encontrado
            if($participantes == null)
                echo "\nparticipante não encontrado";
            break;

        case 5:
            //1 - Ler o ID do participante a ser excluido
            $delete = readline("Qual o índice do participante a ser removido? ");

            //2 - Validar se o participante existe (chamar o buscar do DAO)
            if($participanteDAO->buscarPorID($delete) == null){
                echo "\nID não encontrado.";
            }
            //3 - Excluir o participante do banco de dados
            else{
                $participanteDAO->excluirPorID($delete);
                echo "\nparticipante removido com sucesso!\n";
            }

            break;

        case 6:
            echo "\nCorrida Foda\n";
            $campeao = $participanteDAO->buscarPilotoCampeao();
            if($campeao){
                echo "O piloto " . $campeao->getNome() . " venceu o campeonato com 5 pontos!\n";
                break;
            }

            $piloto = $participanteDAO->corridaFoda();
            if(!$piloto){
                echo "Nenhum piloto cadastrado. Cadastre pelo menos um piloto para iniciar a corrida.\n";
                break;
            }

            echo "Corrida em andamento...\n";
            sleep(5);

            $piloto = $participanteDAO->adicionarPontoPiloto($piloto->getId());
            if(!$piloto){
                echo "Não foi possível registrar o ponto do piloto.\n";
                break;
            }

            echo "Vencedor: " . $piloto->getNome() . " (" . $piloto->getPontos() . " ponto(s))\n";
            if($piloto->getPontos() >= 5){
                echo "O piloto " . $piloto->getNome() . " venceu o campeonato!\n";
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