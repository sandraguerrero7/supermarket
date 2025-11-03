<?php

namespace App\Controllers;
use App\Models\CategoryModel;

class Category extends BaseController
{
    public function index(): string
    {
        $category_model = new CategoryModel();
        $data = $category_model->findAll();
        return view('categories/list', ['categories' => $data]);
    }

    public function createForm(){
        return view('categories/addForm'); 
    }

    
    // Agregar categoría
    public function create(){
        $category_model = new CategoryModel();
        $data = [
            'category_id' => $this->request->getPost('category_id'),
            'category_name' => $this->request->getPost('category_name'),
            'category_description' => $this->request->getPost('category_description')
        ];

        $category_model->insert($data);
        return redirect()->to(site_url('categories'));

    }

    // Formulario de actualización
    public function editForm($id){
        $category_model = new CategoryModel();
        $data['category'] = $category_model->find($id); // obtiene la categoría por ID

        if (!$data['category']) {
            // Si no encuentra la categoría, redirige a la lista
            return redirect()->to(site_url('categories'));
        }

        return view('categories/editForm', $data);
    }

    // Actualizar categoría
    public function edit($id){
        $category_model = new CategoryModel();
        $data = [
            'category_name' => $this->request->getPost('category_name'),
            'category_description' => $this->request->getPost('category_description')
        ];

        $category_model->update($id, $data); // actualiza la categoría
        return redirect()->to(site_url('categories'));
    }

    // Eliminar categoría
    public function delete($id){
        $category_model = new CategoryModel();
        $category_model->delete($id); // elimina por ID
        return redirect()->to(site_url('categories'));
    }

}
