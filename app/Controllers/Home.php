<?php 
namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\DoceriaModel;

class Home extends Controller
{
    public function principal()
    {
        $model = new DoceriaModel();
        $data = [
            'Doceria' => $model->getBolos(),
            'session' => \Config\Services::session()
        ];

        if (!$data['session']->get('logged_in')) {
            return redirect('login');
        }

        echo view('templates/Header');
        echo view('pages/Home', $data);
        echo view('templates/Footer');
    }

    public function cliente()
    {
        $model = new DoceriaModel();
        $data = [
            'Doceria' => $model->getBolos(),
            'session' => \Config\Services::session()
        ];

        if (!$data['session']->get('logged_in')) {
            return redirect('login');
        }

        echo view('templates/Header');
        echo view('pages/Home', $data);
        echo view('templates/Footer');
    }

    public function item($id = NULL)
    {
        $model = new DoceriaModel();
        $data = [
            'Doceria' => $model->getBolosItem($id), // ✔ agora está certo
            'session' => \Config\Services::session()
        ];

        if (!$data['session']->get('logged_in')) {
            return redirect('login');
        }

        echo view('templates/Header');
        echo view('pages/BolosItem', $data);
        echo view('templates/Footer');
    }

    public function inserir()
    {
        $session = \Config\Services::session();

        if (!$session->get('logged_in')) {
            return redirect('login');
        }

        helper('form'); // CORREÇÃO AQUI

        echo view('templates/Header');
        echo view('pages/BolosGravar');
        echo view('templates/Footer');
    }

    public function gravar()
    {
        helper('form');
        $model = new DoceriaModel();
        $session = \Config\Services::session();

        if (!$session->get('logged_in')) {
            return redirect('login');
        }

        if ($this->validate([
            'Nome'  => ['label' => 'Nome do Bolo', 'rules' => 'required|min_length[3]|max_length[100]'],
            'Sabor' => ['label' => 'Sabor', 'rules' => 'required|min_length[3]|max_length[100]'],
            'Peso'  => ['label' => 'Peso',  'rules' => 'required|decimal'],
            'Preco' => ['label' => 'Preço', 'rules' => 'required|decimal']
        ])) {

            $id_bolo = $this->request->getVar('id'); // deve bater com hidden na view
            $nome = $this->request->getVar('Nome');
            $sabor = $this->request->getVar('Sabor');
            $peso = $this->request->getVar('Peso');
            $preco = $this->request->getVar('Preco');
            $imagem = $this->request->getFile('imagem');

            if (!$imagem->isValid()) {

                $model->save([
                    'ID_Bolo' => $id_bolo,
                    'Nome'     => $nome,
                    'Sabor'    => $sabor,
                    'Peso'     => $peso,
                    'Preco'    => $preco
                ]);

                return redirect('principal');
            }

            // Valida imagem
            $validaImagem = $this->validate([
                'imagem' => [
                    'uploaded[imagem]',
                    'mime_in[imagem,image/jpg,image/jpeg,image/gif,image/png]',
                    'max_size[imagem,4096]'
                ]
            ]);

            if($validaImagem) {

                $novoNome = $imagem->getRandomName();
                $imagem->move('imagem/bolos', $novoNome);

                $model->save([
                    'ID_Bolo' => $id_bolo,
                    'Nome'     => $nome,
                    'Sabor'    => $sabor,
                    'Peso'     => $peso,
                    'Preco'    => $preco,
                    'Imagem'   => $novoNome
                ]);

                return redirect('principal');

            } else {
                echo view('templates/Header');
                echo view('pages/BolosGravar');
                echo view('templates/Footer');
            }

        } else {
            echo view('templates/Header');
            echo view('pages/BolosGravar');
            echo view('templates/Footer');
        }
    }

    public function editar($id = NULL)
    {
        $model = new DoceriaModel();

    // aqui carregamos o bolo correto para edição
        $data = [
           'bolo' => $model->getBolosItem($id), // <-- AGORA O NOME ESTÁ CERTO
           'session' => \Config\Services::session()
        ];

        if (!$data['session']->get('logged_in')) {
            return redirect('login');
        }

        helper('form');

        echo view('templates/Header');
        echo view('pages/BolosGravar', $data); // envia o $bolo para a view
        echo view('templates/Footer');
    }


    public function excluir($id = NULL)
    {
        $session = \Config\Services::session();

        if (!$session->get('logged_in')) {
            return redirect('login');
        }

        $model = new DoceriaModel();
        $model->delete($id);

        return redirect('principal');
    }
}
?>
