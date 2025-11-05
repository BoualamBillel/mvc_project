<?php 

$commandName = $argv[1] ?? null;    // make-controller ou make-model
$controllerName = $argv[2] ?? null; // Le nom du controller à créer, par exemple Admin ou Home
$modelName = $argv[2] ?? null; // Le nom du model à controller à créer

if($commandName == null){
    echo "Vous devez préciser une commande\n";
    exit;
}

switch ($commandName) {
    case 'make-controller':
        echo "Création du controller : $controllerName\n";
        createController($controllerName);
        break;

    case 'make-model':
        echo "Création du model : $controllerName\n";
        createModel($controllerName);
        break;

    default:
        echo "Commande inconnue\n";
        break;
}

function createController(string $controllerName){
    // Récupération du template de controller
    $template = file_get_contents(__DIR__ . "/TemplateController.php");
    // Remplacement du nom par default du template controller par $controllerName
    $template = str_replace('CONTROLLER_NAME', $controllerName, $template);
    // Crée le fichier controller dans app/controllers
    file_put_contents(__DIR__ . "/../app/controllers/$controllerName" . "Controller.php", $template);
}

function createModel(string $modelName){
     // Récupération du template de model
    $template = file_get_contents(__DIR__ . "/ModelController.php");
    // Remplacement du nom par default du template model par $modelName
    $template = str_replace('MODEL_NAME', $modelName, $template);
    // Crée le fichier controller dans app/models
    file_put_contents(__DIR__ . "/../app/models/$modelName" . "Model.php", $template);
}