<?php

require_once __DIR__ . '/Model/ModelBenevole.php';
require_once __DIR__ . '/View/ViewHome.php';
require_once __DIR__ . '/Controller/ControllerHome.php';

$controllerHome = new ControllerHome(new ModelBenevole(), new ViewHome());

$controllerHome->registerBenevole();
$controllerHome->displayBenevoles();
$controllerHome->render();