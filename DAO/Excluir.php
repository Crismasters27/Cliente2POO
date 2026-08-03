<?php
    namespace Projeto\ti23t\Dao;
    require_once('Conexao.php');
    use Projeto\ti23t\DAO\Conexao;

    Class Excluir{
        function excluirCliente(int $codigo){
            try
            {
                $conn = $conexao->conectar();
                $sql = "delete form clienteti23t where codigo = '$codigo";
                $result = mysqli_query($conn, $sql);
                mysqli_close($conn);

                if($result){
                    return "<br><br>Excluido com sucesso!";
                }
                return "<br><br>Não excluído!";

        }catch (Exception $erro){
            echo $erro;
        }
    }
}//fim da classe



?>