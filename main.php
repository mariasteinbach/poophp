<?php
class Pessoa{
  public $nome;
  public $idade;

  public function __construct($nome, $idade){
    $this->nome = $nome;
    $this->idade = $idade;
  }

  public function apresentar(){
    return "Olá, meu nome é $this->nome e eu tenho $this->idade anos de idade!\n";
  }

  public function verificaIdade(){
    // if($this->idade >= 18){
    //   return "$this->nome é maior de idade!\n";
    // }else{
    //   return "$this->nome é menor de idade!\n";
    // }

    return($this->idade >=18) ? "$this->nome é maior de idade!\n" : "$this->nome é menor de idade!\n";
  }
}

// $Ana = new Pessoa("Ana", 28);
// $Bruno = new Pessoa("Bruno", 16);
// $Carla = new Pessoa("Carla", 21);
// $Diego = new Pessoa("Diego", 14);
// $Eduarda = new Pessoa("Eduarda", 21);

// echo $Ana->apresentar();
// echo $Bruno->apresentar();
// echo $Carla->apresentar();
// echo $Diego->apresentar();
// echo $Eduarda->apresentar();

// echo $Ana->verificaIdade();
// echo $Bruno->verificaIdade();
// echo $Carla->verificaIdade();
// echo $Diego->verificaIdade();
// echo $Eduarda->verificaIdade();
//echo "$Ana->apresentar()";

$nomes = ["Ana", "Bruno", "Carla", "Diego", "Eduarda"];
$idades = [28, 16, 21, 14, 21];

for($i = 0; $i <= 4; $i++){
  ${$nomes[$i]} = new Pessoa($nomes[$i], $idades[$i]);
}


?>