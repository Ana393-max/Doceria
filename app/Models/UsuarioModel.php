<?php 
namespace App\Models;
use CodeIgniter\Model;

class UsuarioModel extends Model{
    protected $table = 'usuario';
    protected $primaryKey = 'ID_Usuario';
    protected $allowedFields = ['Nome', 'User', 'Senha'];
    public function getUsuario($user, $senha){
        return $this->asArray()->where(['User'=>$user, 'Senha'=>md5($senha)])->first();
    }
}
?>