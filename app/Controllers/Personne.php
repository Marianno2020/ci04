<?php
namespace App\Controllers;

use App\Models\PersonneModel;

class Personne extends BaseController {
    public function index() {
        $model = new PersonneModel();
        $data['personnes'] = $model->findAll();
        return view('personne/index', $data);
    }

    public function create() {
        return view('personne/create');
    }

    public function store() {
        $model = new PersonneModel();
        $model->save([
            'nom' => $this->request->getPost('nom'),
            'age' => $this->request->getPost('age')
        ]);
        return redirect()->to('/personne');
    }

    public function edit($id) {
        $model = new PersonneModel();
        $data['personne'] = $model->find($id);
        return view('personne/edit', $data);
    }

    public function update($id) {
        $model = new PersonneModel();
        $model->update($id, [
            'nom' => $this->request->getPost('nom'),
            'age' => $this->request->getPost('age')
        ]);
        return redirect()->to('/personne');
    }

    public function delete($id) {
        $model = new PersonneModel();
        $model->delete($id);
        return redirect()->to('/personne');
    }
}
