<?php 
namespace App\Models;

use CodeIgniter\Model;

class PersonneModel extends Model {
    protected $table = 'personnes';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nom', 'age'];
}
