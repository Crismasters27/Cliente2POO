<?php
    namespace Projeto\ti23t\Control;//Conectar os Arquivos
    require_once('../Model/Cliente.php');//Acessar o conteúdo do arquivo
    use Projeto\ti23t\Model\Cliente;//Acessar e indicar a classe e seus métodos
 

    class Control{
        private Cliente $cliente;
 
        public function __construct(Cliente $cliente)
        {
            $this->cliente = $cliente;//Cadastrar Cliente
        }//Fim do Construtor
 
        //Consultar
        public function consultarCliente():string{
            return "<br>Código: "               .$this->cliente->codigo     .
                    "<br>Nome: "                .$this->cliente->nome       .
                    "<br>Telefone: "            .$this->cliente->telefone   .
                    "<br>Endereço: "            .$this->cliente->endereco   .
                    "<br>Data de Nascimento: "  .$this->cliente->dataDeNascimento;
 
        }//Fim do método
 
        public function atualizarNome(string $nome):string
        {
            $this->cliente->nome = $nome;
            return "$nome, atualizado com sucesso!";
        }
   
        public function atualizarEndereco(string $endereco):string
        {
            $this->cliente->endereco = $endereco;
            return "$endereco, atualizado com sucesso!";
        }

 
        public function atualizarTelefone(string $telefone):string
        {
            $this->cliente->telefone = $telefone;
            return "Telefone atualizado com sucesso!";
        }

 
        public function atualizarData(string $data):string
        {
                $this->cliente->dataDeNascimento = $data;
                return "Data de Nascimento atualizado com sucesso!";
           
        }//Fim do atualizarData
 
        public function excluir():int
        {
                $cod = $this->cliente;
                $this->cliente->codigo           = 0;
                $this->cliente->nome             = "";
                $this->cliente->telefone         = "";
                $this->cliente->endereco         = "";
                $this->cliente->dataDeNascimento = "";
                return 1;
        }//Fim do excluir
 
 
 
 
 
    }//Fim da classe Control
 
 
?>