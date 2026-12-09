<?php 

require_once("modelo/Participantes.php");
require_once("modelo/Equipe.php");
require_once("modelo/Piloto.php");
require_once("util/Conexao.php");

//DAO = Data Access Object

class ParticipantesDAO{
    public function inserir(Participantes $participante){
        //TODO = Persistir o objeto $participante no banco de dados
        $sql = "INSERT INTO participantes 
                (nome, patrocinio, cargo, nroPiloto, idade, nacionalidade, diretor, carro, cor)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

                $conexao = Conexao::getConexao();
                $stm = $conexao->prepare($sql);

                if($participante instanceof Piloto){
                    $stm->execute(array(
                        $participante->getNome(),
                        $participante->getPatrocinio(),
                        $participante->getCargo(),
                        $participante->getNroPiloto(),
                        $participante->getIdade(),
                        $participante->getNacionalidade(),
                        null,
                        null,
                        null
                    ));
                } else if($participante instanceof Equipe){
                    $stm->execute(array(
                        $participante->getNome(),
                        $participante->getPatrocinio(),
                        $participante->getCargo(),
                        null,
                        null,
                        null,
                        $participante->getDiretor(),
                        $participante->getCarro(),
                        $participante->getCor()
                    ));
                }
    }

    public function listar(){
        $sql = "SELECT * FROM participantes";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();

        $participante = $this->mapear($dados);
        return $participante;
    }

    public function buscarPorID($id){
        //Retornar:
        //1 - Objeto do participante encontrado
        //2 - OU NULL (caso não encontre um participante)

        $sql = "SELECT * FROM participantes WHERE id = '$id'";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();

        $participante = $this->mapear($dados);

        if(count($participante) > 0) 
            return $participante[0];
        else
            return null;
    }

    public function excluirPorID($delete){

        $sql = "DELETE FROM participantes WHERE id = '$delete'";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
    }

    //Transformar dados do array associativo retornado pelo BD para objetos
    private function mapear(array $dados): array{
        $participantes = array();

        foreach($dados as $d){
            $cargo = $d['cargo'];
            $participante = null;

            if($cargo == "P"){
                $participante = new piloto();
                $participante->setNroPiloto($d["nroPiloto"]);
                $participante->setIdade($d["idade"]);
                $participante->setNacionalidade($d["nacionalidade"]);
                $participante->setPontos((int)$d["pontos"]);
            } 
            else if($cargo == "E"){
                $participante = new equipe();
                $participante->setDiretor($d["diretor"]);
                $participante->setCor($d["cor"]);
                $participante->setCarro($d["carro"]);
            } 
            else
                continue;
            
            $participante->setId($d['id']);
            $participante->setNome($d["nome"]);
            $participante->setPatrocinio($d["patrocinio"]);

            array_push($participantes, $participante);
        }
        return $participantes;
    }

    public function adicionarPontoPiloto(int $id): ?Piloto{
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare(
            "UPDATE participantes
             SET pontos = pontos + 1
             WHERE id = ? AND cargo = 'P' AND pontos < 5"
        );
        $stm->execute(array($id));

        $participante = $this->buscarPorID($id);
        return $participante instanceof Piloto ? $participante : null;
    }

    public function buscarPilotoCampeao(): ?Piloto{
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare(
            "SELECT * FROM participantes
             WHERE cargo = 'P' AND pontos >= 5
             ORDER BY id LIMIT 1"
        );
        $stm->execute();

        $participantes = $this->mapear($stm->fetchAll());
        if(count($participantes) > 0) 
            return $participantes[0];
        else
            return null;
    }

    public function corridaFoda(){
        $sql = "SELECT * FROM participantes WHERE cargo = 'P' ORDER BY RAND() LIMIT 1";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();

        $participante = $this->mapear($dados);

        if(count($participante) > 0) 
            return $participante[0];
        else
            return null;
    }


}