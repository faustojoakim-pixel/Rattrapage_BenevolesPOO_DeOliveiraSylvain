<?php

class Controller
{
    // ----- Propriétés -----
    private Model $model;
    private View $view;

    // ----- Constructeur : reçoit un Model et une View -----
    public function __construct(Model $model, View $view)
    {
        $this->model = $model;
        $this->view = $view;
    }

    // ----- Getters / Setters -----
    public function getModel(): Model
    {
        return $this->model;
    }

    public function setModel(Model $newModel): Controller
    {
        $this->model = $newModel;
        return $this;
    }

    public function getView(): View
    {
        return $this->view;
    }

    public function setView(View $newView): Controller
    {
        $this->view = $newView;
        return $this;
    }

    // ----- Demande à la view de tout afficher -----
    public function render(): void
    {
        $this->getView()->displayAll();
    }
}