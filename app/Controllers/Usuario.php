<?php
namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UsuarioModel;

class Usuario extends Controller
{
    public function index()
    {
        echo view('templates/Header');
        echo view('Login');
        echo view('templates/Footer');
    }

    public function login()
    {
        $model = new UsuarioModel();

        $user  = $this->request->getVar('user');
        $senha = $this->request->getVar('senha');
        $data['usuario'] = $model->getUsuario($user, $senha);
        $data['session'] = \Config\Services::session();

        if (empty($data['usuario'])) {
            return redirect('login');
        } else {
            $sessionData = [
                'user'      => $user,
                'logged_in' => TRUE,
                'nome'      => $data['usuario']['Nome']
            ];
            $data['session']->set($sessionData);

            if ($data['usuario']['Perfil'] == 1) {
                return redirect('principal');
            } else {
                return redirect('cliente');
            }
        }
    }
    public function logout(){
        $data['session'] = \Config\Services::session();
        $data['session']->destroy();
        return redirect('login');
    }
}
