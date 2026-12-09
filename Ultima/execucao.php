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
    echo "7 - Listar Pontos Corrida Foda\n";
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
            $selecao = readline("Deseja buscar PARTICIPANTE por ID ou PILOTO por NÚMERO do Piloto? (id/n) ");

                if($selecao == 'id'){
                    $buscaID = readline("Informe o ID do participante a ser buscado: \n");
                    $participantes = $participanteDAO->buscarPorID($buscaID);
                } 
                if($selecao == 'n'){
                    $buscaNro = readline("Informe o Número do PILOTO a ser buscado: \n");
                    $participantes = $participanteDAO->buscarPorNro($buscaNro);
                }
                else
                    echo "Opção Inválida, tente novamente.\n";
            
            echo $participantes;
            //3.1 - OU mensagem que nenhum participante foi encontrado
            if($participantes == null)
                echo "\nParticipante não encontrado";
            break;

        case 5:
            $selecao = readline("Deseja excluir PARTICIPANTE por ID ou PILOTO por NÚMERO do Piloto? (id/n) ");

            //3 - Excluir o participante do banco de dados
            if($selecao == 'id'){
                $delete = readline("Qual o índice do PARTICIPANTE a ser removido? ");
                    if($participanteDAO->buscarPorID($delete) == null){
                    echo "\nID não encontrado.";
                    }

                $participanteDAO->excluirPorID($delete);
                echo "\nPARTICIPANTE removido com sucesso!\n";
            }
            if($selecao == 'n'){
                $delete = readline("Qual o número do PILOTO a ser removido? ");
                    if($participanteDAO->buscarPorNro($delete) == null){
                    echo "\nNúmero não encontrado.";
                    }

                $participanteDAO->excluirPorNro($delete);
                echo "\nPILOTO removido com sucesso!\n";
            }
            else
                echo "Opção Inválida, tente novamente.\n";
            
            break;

        case 6:
            echo "\nCorrida Foda\n";
            $campeao = $participanteDAO->buscarPilotoCampeao();
            if($campeao){
                echo "O piloto " . $campeao->getNome() . " venceu o campeonato com 5 pontos!\n";

                $reinicio = readline("Deseja reiniciar o campeonato? (s/n)      ");
                    if($reinicio == 's')
                        $participanteDAO->reiniciarCampeonato();
                    if($reinicio == 'n')
                        return "Temporada finalizada";
                    else
                        echo "Opção Inválida, tente novamente.\n";

                break;
            }

            $piloto = $participanteDAO->corridaFoda();
            if(!$piloto){
                echo "Nenhum piloto cadastrado. Cadastre pelo menos um piloto para iniciar a corrida.\n";
                break;
            }

            echo "Corrida em andamento";
            $piloto = $piloto->disputarCorrida($participanteDAO);
            if(!$piloto){
                echo "Não foi possível registrar o ponto do piloto.\n";
                break;
            }

            echo "\nVencedor: " . $piloto->getNome() . "(" . $piloto->getPontos() . " pontos)\n";
            if($piloto->getPontos() >= 5){
                echo "O piloto " . $piloto->getNome() . " venceu o campeonato!\n";
            }
            break;

        case 7:
            $participantes = $participanteDAO->listarPontos();
            foreach($participantes as $p){
                echo $p . "\n";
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