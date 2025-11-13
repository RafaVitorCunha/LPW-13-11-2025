<?php 
    require_once(__DIR__ . "/../model/Turma.php");

    //Capturar os dados do formulário.
    $ano = is_numeric($_POST['ano']) ? $_POST['ano'] : NULL;
    $idCurso = is_numeric($_POST['idCurso']) ? $_POST['idCurso'] : NULL;
    $idDisc = is_numeric($_POST['idDisc']) ? $_POST['idDisc'] : NULL;

    //Criar o objeto.
    $turma = new Turma();
    $turma->setAno($ano);
    $turma->setDisciplina(new Disciplina($idDisc));

    print_r($turma);