<form action="home.php" method="post">
    <label>Valor da Parcela 1:</label><br>
    <input type="number" name="parcela1"><br>
    <label>Valor da Parcela 2:</label><br>
    <input type="number" name="parcela2"><br>

    <input type="radio"  name="operacao" value="soma" checked> <label for="soma">Soma</label><br>

    <input type="radio"  name="operacao" value="subtracao"> <label for="sub">Subtração</label><br>

    <input type="radio"  name="operacao" value="multiplicacao"> <label for="mult">Multiplicação</label><br>

    <input type="submit" value="Calcular">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $parcela1 = $_POST["parcela1"];
    $parcela2 = $_POST["parcela2"];
    $operacao = $_POST["operacao"];

    if ($operacao == "subtracao") {
        $total = $parcela1 - $parcela2;
       
    }else if ($operacao == "soma") {

        $total = $parcela1 + $parcela2;

    } else if ($operacao == "multiplicacao") {

        $total = $parcela1 * $parcela2;
    }  

    echo "O valor total é: " . $total;
}
   
   

?>