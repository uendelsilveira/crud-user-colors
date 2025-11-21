<?php

namespace src\Controllers;

require_once __DIR__ . '/../Models/Color.php';

use src\Models\Color;

class ColorController
{
    private $colorModel;

    public function __construct()
    {
        $this->colorModel = new Color();
    }

    public function list()
    {
        $colors = $this->colorModel->all();
        view('colors/list.php', ['colors' => $colors]);
    }

    public function create()
    {
        view('colors/create.php');
    }

    public function store()
    {
        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            $_SESSION['error'] = 'Nome da cor é obrigatório';
            redirect('index.php?action=create_color');
        }
        $this->colorModel->create($name);
        redirect('index.php?action=list_colors');
    }

    public function edit()
    {
        $id = intval($_GET['id'] ?? 0);
        $color = $this->colorModel->find($id);
        if (!$color) {
            redirect('index.php?action=list_colors');
        }
        view('colors/edit.php', ['color' => $color]);
    }

    public function update()
    {
        $id = intval($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            $_SESSION['error'] = 'Nome da cor é obrigatório';
            redirect('index.php?action=edit_color&id=' . $id);
        }
        $this->colorModel->update($id, $name);
        redirect('index.php?action=list_colors');
    }

    public function delete()
    {
        $id = intval($_GET['id'] ?? 0);
        $this->colorModel->delete($id);
        redirect('index.php?action=list_colors');
    }
}
