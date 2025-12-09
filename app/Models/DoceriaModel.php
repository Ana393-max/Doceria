<?php
namespace App\Models;
use CodeIgniter\Model;

class DoceriaModel extends Model {
    protected $table = 'bolos';
    protected $primaryKey = 'ID_Bolo';
    protected $allowedFields = ['Nome', 'Sabor', 'Peso', 'Preco', 'Imagem'];

    public function getBolos() {
        return $this->findAll();
    }

    public function getBolosItem($id){
        return $this->asArray()->where(['ID_Bolo' => $id])->first();
    }
}
?>


